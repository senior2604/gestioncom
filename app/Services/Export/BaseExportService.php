<?php
// app/Services/Export/BaseExportService.php

namespace App\Services\Export;

abstract class BaseExportService
{
    protected $entity;
    protected $data;
    protected $filename;

    public function __construct($entity = null)
    {
        $this->entity = $entity ?? auth()->user()->entity;
    }

    abstract public function toPdf(): string;
    abstract public function toExcel(): \Maatwebsite\Excel\Concerns\FromCollection;
    abstract public function downloadPdf($filename = null);
    abstract public function downloadExcel($filename = null);

    protected function getLogoPath(): ?string
    {
        return $this->entity->logo_path 
            ? public_path('storage/' . $this->entity->logo_path) 
            : null;
    }

    protected function getCompanyHeader(): array
    {
        return [
            'name' => $this->entity->name,
            'address' => $this->entity->address,
            'phone' => $this->entity->phone,
            'email' => $this->entity->email,
            'logo' => $this->getLogoPath(),
        ];
    }

    protected function generateFilename($prefix): string
    {
        return $prefix . '_' . date('Y-m-d_His') . '_' . substr(uniqid(), -6);
    }
}