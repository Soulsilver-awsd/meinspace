<?php

namespace App\Models;

use App\Enums\ElementType;
use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Element extends Model
{
    use BelongsToUser;

    protected $fillable = [
        'type',
        'title',
        'url',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'type' => ElementType::class,
            'position' => 'integer',
            'clicks' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function displayTitle(): string
    {
        return $this->type === ElementType::Generic
            ? (string) $this->title
            : $this->type->label();
    }
}
