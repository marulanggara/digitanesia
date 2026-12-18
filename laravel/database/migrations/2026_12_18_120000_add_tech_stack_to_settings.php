<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    // Situs yang sudah punya baris pengaturan tidak mendapat tech stack dari seeder.
    public function up(): void
    {
        if ($setting = Setting::first()) {
            $setting->update(['data' => [...$setting->data, 'tech' => $setting->data['tech'] ?? Setting::TECH_DEFAULT]]);
        }
    }
};
