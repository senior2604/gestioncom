<?php
// app/Models/Traits/EntityScoped.php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait EntityScoped
{
    protected static function bootEntityScoped()
    {
        // Scope global : filtre automatiquement par entity_id
        // Guard ajouté : on vérifie que le modèle n'est PAS User
        // pour éviter toute récursion lors de l'authentification
        static::addGlobalScope('entity', function (Builder $builder) {
            // Sécurité : ne jamais appliquer sur le modèle User (boucle infinie)
            if (is_a($builder->getModel(), \App\Models\User::class)) {
                return;
            }

            if (auth()->check()) {
                $entityId = auth()->user()?->entity_id;
                if ($entityId) {
                    $builder->where(
                        $builder->getModel()->getTable() . '.entity_id',
                        $entityId
                    );
                }
            }
        });

        // Auto-remplir entity_id à la création
        static::creating(function ($model) {
            // Sécurité : ne pas appliquer sur User
            if ($model instanceof \App\Models\User) {
                return;
            }

            if (auth()->check()) {
                $entityId = auth()->user()?->entity_id;
                if ($entityId && empty($model->entity_id)) {
                    $model->entity_id = $entityId;
                }
            }
        });
    }

    // Désactiver le scope (super-admin ou requêtes cross-entity)
    public function scopeWithoutEntityScope(Builder $query): Builder
    {
        return $query->withoutGlobalScope('entity');
    }
}