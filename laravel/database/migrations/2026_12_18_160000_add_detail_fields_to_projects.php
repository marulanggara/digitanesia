<?php

use App\Models\Project;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Halaman detail: alamat (slug), daftar fitur, dan beberapa gambar per project.
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $t) {
            $t->string('slug')->nullable()->unique()->after('title');
            $t->json('features')->nullable();
            $t->json('gallery')->nullable();
        });

        Project::all()->each->save(); // hook saving mengisi slug
    }
};
