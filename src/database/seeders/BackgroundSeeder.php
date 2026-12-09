<?php

namespace Database\Seeders;

use App\Models\Background;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class BackgroundSeeder extends Seeder
{
    /**
     * Catálogo inicial de fondos (docs/03-modelo-de-datos.md §4): 3 sólidos/degradé y
     * 3 con patrón, de Unsplash (licencia libre). Los archivos semilla viven en
     * resources/seed/backgrounds/ y se suben al bucket de MinIO (disco
     * `backgrounds`); la landing sirve la URL pública de ese bucket.
     * Idempotente: re-ejecutar re-sube los objetos y actualiza los registros.
     *
     * @var array<int, array{name: string, file: string}>
     */
    protected array $catalog = [
        ['name' => 'Violeta sólido', 'file' => 'violeta-solido.jpg'],
        ['name' => 'Pastel degradé', 'file' => 'pastel-solido.jpg'],
        ['name' => 'Claro 3D', 'file' => 'claro-3d.jpg'],
        ['name' => 'Patrón azul', 'file' => 'patron-azul.jpg'],
        ['name' => 'Patrón fluido', 'file' => 'patron-fluido.jpg'],
        ['name' => 'Patrón olas', 'file' => 'patron-olas.jpg'],
    ];

    public function run(): void
    {
        $disk = Storage::disk(config('meinspace.background_disk', 'backgrounds'));

        foreach ($this->catalog as $item) {
            $source = resource_path('seed/backgrounds/'.$item['file']);

            $disk->put($item['file'], file_get_contents($source), 'public');

            Background::updateOrCreate(
                ['name' => $item['name']],
                ['path' => $item['file']],
            );
        }
    }
}
