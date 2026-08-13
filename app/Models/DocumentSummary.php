<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Uuids;

class DocumentSummary extends Model
{
    use HasFactory, Uuids;

    protected $table = 'document_summaries';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'document_id',
        'user_id',
        'overview',
        'key_points',
        'warnings',
        'action_items'
    ];

    public function document()
    {
        return $this->belongsTo(Documents::class, 'document_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
