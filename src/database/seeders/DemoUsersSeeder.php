<?php

namespace Database\Seeders;

use App\Models\Background;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DemoUsersSeeder extends Seeder
{
    /**
     * Diez usuarios demo, cada uno con su propia landing pública (`/{slug}`),
     * su foto de perfil y entre 3 y 7 elementos. Todos comparten la contraseña
     * de desarrollo `password` (solo local, ver README). Requiere que
     * `BackgroundSeeder` haya corrido antes (DatabaseSeeder lo garantiza).
     *
     * Las fotos son imágenes de stock de Unsplash (licencia libre) guardadas
     * en `resources/seed/avatars/{slug}.jpg`; al sembrar se suben al bucket
     * de MinIO (disco `avatars`) y se asignan como `avatar_path`.
     *
     * Idempotente: actualiza por email/slug y recrea los elementos, así
     * re-ejecutar `db:seed` no duplica usuarios ni elementos.
     *
     * @var array<int, array{name: string, slug: string, email: string, bio: string, background: string, elements: array<int, array{type: string, title: ?string, url: string, clicks: int}>}>
     */
    protected array $users = [
        [
            'name' => 'Sofia Ramirez',
            'slug' => 'sofia-ramirez',
            'email' => 'sofia@meinspace.demo',
            'bio' => 'Product designer crafting calm interfaces. Based in Buenos Aires.',
            'background' => 'Pastel degradé',
            'elements' => [
                ['type' => 'instagram', 'title' => null, 'url' => 'https://www.instagram.com/sofiaramirez.design', 'clicks' => 42],
                ['type' => 'linkedin', 'title' => null, 'url' => 'https://www.linkedin.com/in/sofiaramirez', 'clicks' => 18],
                ['type' => 'generic', 'title' => 'My portfolio', 'url' => 'https://example.com/sofia/portfolio', 'clicks' => 97],
                ['type' => 'email', 'title' => null, 'url' => 'mailto:sofia@meinspace.demo', 'clicks' => 7],
            ],
        ],
        [
            'name' => 'Diego Torres',
            'slug' => 'diego-torres',
            'email' => 'diego@meinspace.demo',
            'bio' => 'Backend developer · Laravel & PostgreSQL · open-source contributor.',
            'background' => 'Patrón azul',
            'elements' => [
                ['type' => 'github', 'title' => null, 'url' => 'https://github.com/diegotorres-dev', 'clicks' => 61],
                ['type' => 'linkedin', 'title' => null, 'url' => 'https://www.linkedin.com/in/diegotorres', 'clicks' => 23],
                ['type' => 'generic', 'title' => 'Latest blog post', 'url' => 'https://example.com/diego/queues-in-laravel', 'clicks' => 35],
            ],
        ],
        [
            'name' => 'Valentina Cruz',
            'slug' => 'valentina-cruz',
            'email' => 'valentina@meinspace.demo',
            'bio' => 'Travel photographer. Chasing light in Patagonia and beyond.',
            'background' => 'Patrón olas',
            'elements' => [
                ['type' => 'instagram', 'title' => null, 'url' => 'https://www.instagram.com/valentina.cruz.foto', 'clicks' => 128],
                ['type' => 'youtube', 'title' => null, 'url' => 'https://www.youtube.com/@valentinacruz', 'clicks' => 54],
                ['type' => 'generic', 'title' => 'Book a photo session', 'url' => 'https://example.com/valentina/book', 'clicks' => 19],
                ['type' => 'facebook', 'title' => null, 'url' => 'https://www.facebook.com/valentinacruzfoto', 'clicks' => 11],
            ],
        ],
        [
            'name' => 'Martín Aguirre',
            'slug' => 'martin-aguirre',
            'email' => 'martin@meinspace.demo',
            'bio' => 'Indie musician & producer. New single out now.',
            'background' => 'Violeta sólido',
            'elements' => [
                ['type' => 'youtube', 'title' => null, 'url' => 'https://www.youtube.com/@martinaguirre', 'clicks' => 210],
                ['type' => 'instagram', 'title' => null, 'url' => 'https://www.instagram.com/martin.aguirre.music', 'clicks' => 86],
                ['type' => 'tiktok', 'title' => null, 'url' => 'https://www.tiktok.com/@martinaguirre', 'clicks' => 64],
                ['type' => 'generic', 'title' => 'Listen on streaming', 'url' => 'https://example.com/martin/streaming', 'clicks' => 143],
                ['type' => 'email', 'title' => null, 'url' => 'mailto:martin@meinspace.demo', 'clicks' => 9],
            ],
        ],
        [
            'name' => 'Camila Duarte',
            'slug' => 'camila-duarte',
            'email' => 'camila@meinspace.demo',
            'bio' => 'Chef & recipe creator. Vegetarian food, real flavor.',
            'background' => 'Claro 3D',
            'elements' => [
                ['type' => 'instagram', 'title' => null, 'url' => 'https://www.instagram.com/camila.cocina', 'clicks' => 177],
                ['type' => 'tiktok', 'title' => null, 'url' => 'https://www.tiktok.com/@camiladuarte', 'clicks' => 92],
                ['type' => 'youtube', 'title' => null, 'url' => 'https://www.youtube.com/@camilacocina', 'clicks' => 71],
                ['type' => 'generic', 'title' => 'My cookbook', 'url' => 'https://example.com/camila/cookbook', 'clicks' => 38],
            ],
        ],
        [
            'name' => 'Lucas Fernandez',
            'slug' => 'lucas-fernandez',
            'email' => 'lucas@meinspace.demo',
            'bio' => 'Frontend developer building design systems with Tailwind.',
            'background' => 'Patrón fluido',
            'elements' => [
                ['type' => 'github', 'title' => null, 'url' => 'https://github.com/lucasfernandez', 'clicks' => 44],
                ['type' => 'linkedin', 'title' => null, 'url' => 'https://www.linkedin.com/in/lucasfernandez', 'clicks' => 29],
                ['type' => 'instagram', 'title' => null, 'url' => 'https://www.instagram.com/lucas.fernandez.dev', 'clicks' => 13],
            ],
        ],
        [
            'name' => 'Emma Schwartz',
            'slug' => 'emma-schwartz',
            'email' => 'emma@meinspace.demo',
            'bio' => 'Illustrator & art director. Commissions open.',
            'background' => 'Pastel degradé',
            'elements' => [
                ['type' => 'instagram', 'title' => null, 'url' => 'https://www.instagram.com/emma.schwartz.art', 'clicks' => 96],
                ['type' => 'generic', 'title' => 'Art shop', 'url' => 'https://example.com/emma/shop', 'clicks' => 57],
                ['type' => 'facebook', 'title' => null, 'url' => 'https://www.facebook.com/emmaschwartzart', 'clicks' => 16],
                ['type' => 'email', 'title' => null, 'url' => 'mailto:emma@meinspace.demo', 'clicks' => 21],
            ],
        ],
        [
            'name' => 'Tomas Rios',
            'slug' => 'tomas-rios',
            'email' => 'tomas@meinspace.demo',
            'bio' => 'Trail runner & coach. Training plans for all levels.',
            'background' => 'Patrón azul',
            'elements' => [
                ['type' => 'instagram', 'title' => null, 'url' => 'https://www.instagram.com/tomas.rios.run', 'clicks' => 73],
                ['type' => 'youtube', 'title' => null, 'url' => 'https://www.youtube.com/@tomasrios', 'clicks' => 48],
                ['type' => 'generic', 'title' => 'Training plans', 'url' => 'https://example.com/tomas/plans', 'clicks' => 31],
                ['type' => 'generic', 'title' => 'My race calendar', 'url' => 'https://example.com/tomas/races', 'clicks' => 12],
            ],
        ],
        [
            'name' => 'Ana Paula Mendes',
            'slug' => 'ana-mendes',
            'email' => 'ana@meinspace.demo',
            'bio' => 'Tech writer & speaker. Laravel, Docker and clean architecture.',
            'background' => 'Violeta sólido',
            'elements' => [
                ['type' => 'github', 'title' => null, 'url' => 'https://github.com/anapaulamendes', 'clicks' => 58],
                ['type' => 'linkedin', 'title' => null, 'url' => 'https://www.linkedin.com/in/anapaulamendes', 'clicks' => 39],
                ['type' => 'youtube', 'title' => null, 'url' => 'https://www.youtube.com/@anapaulamendes', 'clicks' => 26],
                ['type' => 'generic', 'title' => 'Talks & slides', 'url' => 'https://example.com/ana/talks', 'clicks' => 17],
                ['type' => 'email', 'title' => null, 'url' => 'mailto:ana@meinspace.demo', 'clicks' => 8],
            ],
        ],
        [
            'name' => 'Julio Pereyra',
            'slug' => 'julio-pereyra',
            'email' => 'julio@meinspace.demo',
            'bio' => 'Street photographer. Buenos Aires, tango nights and city light.',
            'background' => 'Patrón olas',
            'elements' => [
                ['type' => 'instagram', 'title' => null, 'url' => 'https://www.instagram.com/julio.pereyra.foto', 'clicks' => 104],
                ['type' => 'facebook', 'title' => null, 'url' => 'https://www.facebook.com/juliopereyrafoto', 'clicks' => 22],
                ['type' => 'generic', 'title' => 'Photo prints', 'url' => 'https://example.com/julio/prints', 'clicks' => 33],
            ],
        ],
    ];

    public function run(): void
    {
        $password = Hash::make('password');
        $avatarDisk = Storage::disk(config('meinspace.avatar_disk', 'avatars'));

        foreach ($this->users as $data) {
            $background = Background::query()->where('name', $data['background'])->first();

            $avatarFile = $data['slug'].'.jpg';
            $avatarDisk->put(
                $avatarFile,
                file_get_contents(resource_path('seed/avatars/'.$avatarFile)),
                'public',
            );

            $user = User::query()->updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'slug' => $data['slug'],
                    'bio' => $data['bio'],
                    'avatar_path' => $avatarFile,
                    'background_id' => $background?->id,
                    'email_verified_at' => now(),
                    'password' => $password,
                ],
            );

            // Recrear los elementos en orden: idempotente y sin duplicados.
            $user->elements()->delete();

            foreach ($data['elements'] as $position => $element) {
                $model = $user->elements()->make([
                    'type' => $element['type'],
                    'title' => $element['title'],
                    'url' => $element['url'],
                    'position' => $position + 1,
                ]);
                // `clicks` no es fillable (no debe llegar del formulario): se fuerza solo acá.
                $model->forceFill(['clicks' => $element['clicks']]);
                $model->save();
            }
        }
    }
}
