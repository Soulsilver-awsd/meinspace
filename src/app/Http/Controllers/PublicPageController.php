<?php

namespace App\Http\Controllers;

use App\Models\Element;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->attributes->get('publicUser');

        $elements = Element::withoutGlobalScope('user')
            ->where('user_id', $user->id)
            ->orderBy('position')
            ->get();

        $backgroundDisk = Storage::disk(config('meinspace.background_disk', 'backgrounds'));
        $avatarDisk = Storage::disk(config('meinspace.avatar_disk', 'avatars'));

        return view('landing.show', [
            'user' => $user,
            'elements' => $elements,
            'backgroundUrl' => $user->background
                ? $backgroundDisk->url($user->background->path)
                : null,
            'avatarUrl' => $user->avatar_path
                ? $avatarDisk->url($user->avatar_path)
                : null,
        ]);
    }
}
