<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

/** Ambil nilai pengaturan situs. */
function setting(?string $key = null, mixed $default = null): mixed
{
    return Setting::get($key, $default);
}

/** URL gambar dari disk public (upload Filament / hasil seeder). */
function media(?string $path): ?string
{
    return match (true) {
        ! $path => null,
        str_starts_with($path, 'http') => $path,
        default => Storage::disk('public')->url($path),
    };
}
