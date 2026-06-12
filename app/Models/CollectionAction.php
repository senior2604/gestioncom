<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CollectionAction extends Model
{
    protected $fillable = ['receivable_id', 'user_id', 'type', 'amount', 'description'];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function receivable() { return $this->belongsTo(Receivable::class); }
    public function user() { return $this->belongsTo(User::class); }

    // Labels pour l'affichage
    public function getTypeLabel(): string {
        return match($this->type) {
            'call' => '📞 Appel',
            'sms' => '💬 SMS',
            'email' => '📧 Email',
            'visit' => '🚶 Visite',
            'payment' => '💰 Paiement',
            'note' => '📝 Note',
            'promise' => '🤝 Promesse',
            default => $this->type,
        };
    }

    public function getTypeColor(): string {
        return match($this->type) {
            'payment' => 'bg-green-100 text-green-800',
            'promise' => 'bg-amber-100 text-amber-800',
            'call', 'sms', 'email', 'visit' => 'bg-indigo-100 text-indigo-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}