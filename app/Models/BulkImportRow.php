<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BulkImportRow extends Model
{
    use HasFactory;

    protected $fillable = [
        'bulk_import_id',
        'row_number',
        'first_name',
        'last_name',
        'title',
        'company_short_name',
        'email',
        'mobile',
        'status',
        'validation_errors',
        'contact_id',
        'qr_code_id',
    ];

    public function bulkImport(): BelongsTo
    {
        return $this->belongsTo(BulkImport::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function qrCode(): BelongsTo
    {
        return $this->belongsTo(QrCode::class);
    }
}