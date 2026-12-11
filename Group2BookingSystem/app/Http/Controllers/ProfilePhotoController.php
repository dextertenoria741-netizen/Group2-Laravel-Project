<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class ProfilePhotoController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.max' => 'The photo must be 2 MB or smaller.',
            'photo.image' => 'Please choose an image file (JPG, PNG or WEBP).',
        ]);

        $user = $request->user();

        $this->deleteOld($user->profile_photo_path);

        $dir = public_path('storage/profile-photos');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $file = $request->file('photo');
        $name = Str::uuid() . '.' . $file->extension();
        $file->move($dir, $name);

        $user->profile_photo_path = 'profile-photos/' . $name;
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'photo-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        $this->deleteOld($user->profile_photo_path);
        $user->profile_photo_path = null;
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'photo-removed');
    }

    private function deleteOld(?string $path): void
    {
        if ($path) {
            $file = public_path('storage/' . $path);
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }
}