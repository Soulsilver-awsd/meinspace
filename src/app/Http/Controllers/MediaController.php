<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class MediaController extends Controller
{
    /**
     * Sirve un objeto público (avatar o fondo) desde MinIO a través de la app.
     *
     * Así MinIO no publica puertos al host: el único punto de entrada es el
     * puerto HTTP de la aplicación. Solo se exponen los dos discos públicos.
     */
    public function __invoke(Request $request, string $disk, string $path): Response
    {
        abort_unless(in_array($disk, ['avatars', 'backgrounds'], true), 404);

        $storage = Storage::disk($disk);
        abort_unless($storage->exists($path), 404);

        return $storage->response($path, null, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
