<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Profile pictures (customers and admins).
 *
 * Pictures are saved in public/avatars for now. Vercel can't keep uploaded files,
 * so in the Vercel step only the three methods below change (to cloud storage);
 * nothing else in the site needs to be touched.
 */
class Avatars
{
    private const DIR = 'avatars';

    /** Save an uploaded picture and return its (random) file name. */
    public static function store(UploadedFile $file): string
    {
        $name = Str::random(24) . '.' . $file->extension();
        $file->move(public_path(self::DIR), $name);

        return $name;
    }

    /** Delete a saved picture. Safe to call with null or a missing file. */
    public static function delete(?string $name): void
    {
        if ($name) {
            File::delete(public_path(self::DIR . '/' . basename($name)));
        }
    }

    /** The web address of a picture, or null when there is none. */
    public static function url(?string $name): ?string
    {
        return $name ? asset(self::DIR . '/' . basename($name)) : null;
    }
}
