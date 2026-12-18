<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    // Panel kiri kontak mengambil teksnya dari pengaturan; yang sudah diisi tidak ditimpa.
    public function up(): void
    {
        if (! $setting = Setting::first()) {
            return;
        }

        $data = $setting->data;
        $contact = $data['contact'] ?? [];
        if (($contact['intro'] ?? null) === 'Provide brief details to introduce your project.') {
            $contact['intro'] = "A few details are enough. We'll ask the rest on the call.";
        }
        $data['contact'] = [...Setting::CONTACT_EXTRA, ...$contact];
        $setting->update(['data' => $data]);
    }
};
