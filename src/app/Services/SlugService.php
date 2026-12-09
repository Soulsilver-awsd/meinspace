<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Str;

class SlugService
{
    /**
     * Genera un slug único a partir de un nombre: minúsculas, [a-z0-9] y
     * guiones simples, 3–30 caracteres, nunca reservado. Ante colisión o
     * reserva anexa -2, -3, … (ver docs/02-reglas-de-negocio.md §3.7).
     */
    public function generateForName(string $name, ?int $ignoreUserId = null): string
    {
        $base = Str::slug($name);
        $base = rtrim(Str::limit($base, 30, ''), '-');

        if (strlen($base) < 3) {
            $base = 'user';
        }

        $candidate = $base;
        $suffix = 2;

        while ($this->isUnavailable($candidate, $ignoreUserId)) {
            $tail = '-'.$suffix;
            $candidate = rtrim(Str::limit($base, 30 - strlen($tail), ''), '-').$tail;
            $suffix++;
        }

        return $candidate;
    }

    public function isReserved(string $slug): bool
    {
        return in_array(
            Str::lower($slug),
            config('meinspace.reserved_slugs', []),
            true
        );
    }

    private function isUnavailable(string $slug, ?int $ignoreUserId): bool
    {
        if ($this->isReserved($slug)) {
            return true;
        }

        return User::query()
            ->where('slug', $slug)
            ->when($ignoreUserId !== null, fn ($query) => $query->whereKeyNot($ignoreUserId))
            ->exists();
    }
}
