<?php

namespace App\Models;

use App\Enums\GaDocumentType;
use Database\Factories\GaLogEntryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['document_number', 'document_type', 'subject', 'related_party', 'entry_date', 'notes', 'attachment_path', 'created_by'])]
class GaLogEntry extends Model
{
    /** @use HasFactory<GaLogEntryFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'document_type' => GaDocumentType::class,
            'entry_date' => 'date',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
