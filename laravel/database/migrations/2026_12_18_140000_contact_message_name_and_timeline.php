<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Form kontak memakai satu kolom "Full name" dan pilihan timeline; pesan lama digabung, tidak dibuang.
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $t) {
            $t->string('name')->nullable()->after('id');
            $t->string('timeline', 30)->nullable()->after('phone');
        });

        DB::table('contact_messages')->get()->each(fn ($r) => DB::table('contact_messages')->where('id', $r->id)
            ->update(['name' => trim("$r->first_name $r->last_name")]));

        Schema::table('contact_messages', fn (Blueprint $t) => $t->dropColumn(['first_name', 'last_name']));
    }
};
