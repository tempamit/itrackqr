<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BulkImport extends Model
{
    use HasFactory;

    protected $fillable = [
        'original_filename',
        'total_rows',
        'valid_rows',
        'invalid_rows',
        'generated_rows',
        'status',
        'error_summary',
    ];

    public function rows(): HasMany
    {
        return $this->hasMany(BulkImportRow::class);
    }
}