<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    // Teknologi berubah dari teks biasa menjadi {name, image}, supaya bisa diberi gambar.
    public function up(): void
    {
        $setting = Setting::first();
        if (! $setting || ! isset($setting->data['tech']['groups'])) {
            return;
        }

        $data = $setting->data;
        foreach ($data['tech']['groups'] as &$group) {
            $group['items'] = array_map(fn ($i) => is_string($i) ? ['name' => $i] : $i, $group['items'] ?? []);
        }
        $setting->update(['data' => $data]);
    }
};
