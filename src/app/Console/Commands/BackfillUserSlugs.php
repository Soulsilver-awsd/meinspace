<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\SlugService;
use Illuminate\Console\Command;

class BackfillUserSlugs extends Command
{
    protected $signature = 'users:backfill-slugs';

    protected $description = 'Genera el slug para los usuarios que todavía no tienen uno';

    public function handle(SlugService $slugs): int
    {
        $count = 0;

        User::query()
            ->whereNull('slug')
            ->orderBy('id')
            ->each(function (User $user) use ($slugs, &$count): void {
                $user->slug = $slugs->generateForName($user->name, $user->id);
                $user->save();
                $count++;
            });

        $this->info("Slugs generados: {$count}");

        return self::SUCCESS;
    }
}
