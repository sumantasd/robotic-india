<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'uploaded_by',
        'title',
        'file_name',
        'file_path',
        'webp_path',
        'disk',
        'mime_type',
        'size_bytes',
        'width',
        'height',
        'folder',
        'alt_text',
    ];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function publicUrl(): string
    {
        $path = $this->webp_path ?: $this->file_path;

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('storage/'.$path);
    }
}
