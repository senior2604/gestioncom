<?php
// app/Http/Controllers/ImportController.php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Magasin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ImportController extends Controller
{
    /**
     * Formulaire d'import
     */
    public function showImportForm()
    {
        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isStockManager()) {
            abort(403, 'Vous n\'êtes pas autorisé à importer des produits.');
        }

        $magasins = Magasin::where('entity_id', $user->entity_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('stock.imports.products', compact('magasins'));
    }

    /**
     * Télécharger le modèle CSV
     */
    public function downloadTemplate()
    {
        $data = [
            ['reference', 'name', 'category_name', 'magasin_code', 'unit', 'purchase_price', 'sale_price_gros', 'sale_price_detail', 'stock_qty', 'min_stock', 'description'],
            ['EX: APSONIC-50', 'Apsonic City 50cc', 'Scooters', 'ENT001', 'unité', '300000', '350000', '400000', '100', '20', 'Description du produit'],
        ];

        return response()->streamDownload(function () use ($data) {
            $output = fopen('php://output', 'w');
            foreach ($data as $row) {
                fputcsv($output, $row, ';');
            }
            fclose($output);
        }, 'modele_import_produits.csv', [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="modele_import_produits.csv"',
        ]);
    }

    /**
     * Import : détecte le format (Excel ou CSV) et traite les lignes
     */
    public function import(Request $request)
    {
        $user = auth()->user();

        if (!$user->isAdmin() && !$user->isStockManager()) {
            abort(403, 'Vous n\'êtes pas autorisé à importer des produits.');
        }

        $validated = $request->validate([
            'file'       => 'required|file|mimes:xlsx,xls,csv,ods|max:10240',
            'magasin_id' => 'nullable|exists:magasins,id',
        ]);

        $file            = $request->file('file');
        $targetMagasinId = $validated['magasin_id'] ?? $user->magasin_id;
        $extension       = strtolower($file->getClientOriginalExtension());

        $results = ['total' => 0, 'imported' => 0, 'updated' => 0, 'errors' => []];

        DB::beginTransaction();

        try {
            // ── Lecture selon le format ──────────────────────────────────────
            $rows = in_array($extension, ['xlsx', 'xls', 'ods'])
                ? $this->readExcel($file->getRealPath())
                : $this->readCsv($file->getRealPath());

            if (empty($rows)) {
                throw new \Exception("Le fichier semble vide ou mal formaté.");
            }

            // ── Traitement ligne par ligne ───────────────────────────────────
            foreach ($rows as $rowIndex => $row) {
                $rowNumber = $rowIndex + 2; // +2 : ligne 1 = en-têtes, index commence à 0
                $results['total']++;

                try {
                    $row = array_map('trim', $row);

                    if (empty($row['reference']) || empty($row['name'])) {
                        throw new \Exception('Les champs "Reference" et "Name" sont obligatoires.');
                    }

                    // Catégorie : créer si elle n'existe pas
                    $category = null;
                    if (!empty($row['category_name'])) {
                        $category = Category::firstOrCreate(
                            ['entity_id' => $user->entity_id, 'name' => $row['category_name']],
                            ['code' => 'CAT-' . strtoupper(substr(md5($row['category_name']), 0, 6)), 'is_active' => true]
                        );
                    }

                    // Données produit
                    $productData = [
                        'entity_id'         => $user->entity_id,
                        'category_id'       => $category?->id,
                        'magasin_id'        => $targetMagasinId,
                        'reference'         => $row['reference'],
                        'name'              => $row['name'],
                        'description'       => $row['description'] ?? null,
                        'unit'              => $row['unit'] ?? 'unité',
                        'purchase_price'    => $this->parsePrice($row['purchase_price'] ?? 0),
                        'sale_price_gros'   => $this->parsePrice($row['sale_price_gros'] ?? 0),
                        'sale_price_detail' => $this->parsePrice($row['sale_price_detail'] ?? 0),
                        'stock_qty'         => intval($row['stock_qty'] ?? 0),
                        'min_stock'         => intval($row['min_stock'] ?? 10),
                        'is_active'         => true,
                    ];

                    $product = Product::updateOrCreate(
                        ['entity_id' => $user->entity_id, 'reference' => $productData['reference']],
                        $productData
                    );

                    // Table pivot product_magasin (stock par magasin)
                    $stockQty = intval($row['stock_qty'] ?? 0);
                    $minStock = intval($row['min_stock'] ?? 10);

                    $existingPivot = DB::table('product_magasin')
                        ->where('product_id', $product->id)
                        ->where('magasin_id', $targetMagasinId)
                        ->first();

                    if ($existingPivot) {
                        DB::table('product_magasin')
                            ->where('id', $existingPivot->id)
                            ->update(['stock' => $stockQty, 'seuil_alerte' => $minStock, 'updated_at' => now()]);
                    } else {
                        DB::table('product_magasin')->insert([
                            'product_id'   => $product->id,
                            'magasin_id'   => $targetMagasinId,
                            'stock'        => $stockQty,
                            'seuil_alerte' => $minStock,
                            'created_at'   => now(),
                            'updated_at'   => now(),
                        ]);
                    }

                    if ($product->wasRecentlyCreated) {
                        $results['imported']++;
                        Log::info('Product imported', ['reference' => $product->reference, 'magasin_id' => $targetMagasinId, 'format' => $extension, 'by' => $user->id]);
                    } else {
                        $results['updated']++;
                        Log::info('Product updated', ['reference' => $product->reference, 'magasin_id' => $targetMagasinId, 'format' => $extension, 'by' => $user->id]);
                    }

                } catch (\Exception $e) {
                    $results['errors'][] = "Ligne <strong>{$rowNumber}</strong> : " . $e->getMessage();
                    Log::warning("Import error row {$rowNumber}", ['error' => $e->getMessage(), 'data' => $row ?? null]);
                }
            }

            DB::commit();

            Log::info('Import completed', [
                'user_id'      => $user->id,
                'file'         => $file->getClientOriginalName(),
                'format'       => $extension,
                'total'        => $results['total'],
                'imported'     => $results['imported'],
                'updated'      => $results['updated'],
                'errors_count' => count($results['errors']),
                'magasin_id'   => $targetMagasinId,
            ]);

            $message = "Import terminé : {$results['imported']} créés, {$results['updated']} mis à jour.";
            if (count($results['errors']) > 0) {
                $message .= ' ' . count($results['errors']) . ' erreur(s).';
            }

            return back()->with(['success' => $message, 'import_results' => $results]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Import failed', ['error' => $e->getMessage(), 'file' => $file->getClientOriginalName(), 'format' => $extension]);
            return back()->withErrors(['file' => 'Erreur critique : ' . $e->getMessage()]);
        }
    }

    // ── Helpers de lecture ───────────────────────────────────────────────────

    /**
     * Lit un fichier Excel (.xlsx, .xls, .ods) via PhpSpreadsheet.
     * Retourne un tableau de lignes associatives (clé = nom de colonne).
     */
    private function readExcel(string $path): array
    {
        if (!class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class)) {
            throw new \Exception('PhpSpreadsheet non installé. Exécutez : composer require phpoffice/phpspreadsheet');
        }

        $sheet   = \PhpOffice\PhpSpreadsheet\IOFactory::load($path)->getActiveSheet();
        $rawRows = $sheet->toArray(null, true, true, false); // false = index numérique (0, 1, 2…)

        if (empty($rawRows)) {
            return [];
        }

        // Première ligne = en-têtes
        $headers = array_map('trim', array_map('strval', array_shift($rawRows)));

        $rows = [];
        foreach ($rawRows as $rawRow) {
            $rawRow = array_map('strval', $rawRow);

            // Ignorer les lignes entièrement vides
            if (empty(array_filter($rawRow, fn($v) => trim($v) !== ''))) {
                continue;
            }

            // Aligner le nombre de colonnes sur les en-têtes
            if (count($rawRow) !== count($headers)) {
                $rawRow = array_slice(array_pad($rawRow, count($headers), ''), 0, count($headers));
            }

            // ✅ Clé = nom de colonne (reference, name, etc.)
            $rows[] = array_combine($headers, $rawRow);
        }

        return $rows;
    }

    /**
     * Lit un fichier CSV avec détection automatique du séparateur (; ou ,).
     * Retourne un tableau de lignes associatives (clé = nom de colonne).
     */
    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'r');

        // Détection du séparateur sur la première ligne
        $firstLine = fgets($handle);
        rewind($handle);
        $separator = (strpos($firstLine, ';') !== false) ? ';' : ',';

        // En-têtes
        $headers = fgetcsv($handle, 1000, $separator);
        if (!$headers || count(array_filter($headers)) < 2) {
            fclose($handle);
            throw new \Exception("Le fichier CSV semble vide ou mal formaté.");
        }
        $headers = array_map('trim', $headers);

        $rows = [];
        while (($data = fgetcsv($handle, 1000, $separator)) !== false) {
            // Ignorer les lignes vides
            if (empty(array_filter($data, fn($v) => trim($v) !== ''))) {
                continue;
            }

            // Aligner le nombre de colonnes
            if (count($data) !== count($headers)) {
                $data = array_slice(array_pad($data, count($headers), ''), 0, count($headers));
            }

            $rows[] = array_combine($headers, array_map('trim', $data));
        }

        fclose($handle);
        return $rows;
    }

    /**
     * Parse un prix : gère espaces, virgules décimales, etc.
     */
    private function parsePrice($value): float
    {
        if (is_numeric($value)) {
            return floatval($value);
        }
        $cleaned = str_replace([' ', ','], ['', '.'], trim((string) $value));
        return floatval($cleaned);
    }

    // ── Export ───────────────────────────────────────────────────────────────

    public function export(Request $request)
    {
        $user  = auth()->user();
        $query = Product::where('entity_id', $user->entity_id)->with(['category', 'magasin']);

        if ($request->filled('magasin_id'))  $query->where('magasin_id', $request->magasin_id);
        if ($request->filled('category_id')) $query->where('category_id', $request->category_id);

        $products = $query->get();

        return response()->streamDownload(function () use ($products) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['reference', 'name', 'category', 'magasin', 'unit', 'purchase_price', 'sale_price_gros', 'sale_price_detail', 'stock_qty', 'min_stock', 'description'], ';');
            foreach ($products as $p) {
                fputcsv($output, [
                    $p->reference, $p->name,
                    $p->category?->name ?? '', $p->magasin?->name ?? '',
                    $p->unit, $p->purchase_price, $p->sale_price_gros,
                    $p->sale_price_detail, $p->stock_qty, $p->min_stock, $p->description,
                ], ';');
            }
            fclose($output);
        }, 'export_produits_' . date('Y-m-d') . '.csv', [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="export_produits_' . date('Y-m-d') . '.csv"',
        ]);
    }
}