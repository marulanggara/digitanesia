<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/** Isi awal = konten situs lama (digitanesia.netlify.app). */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if ($email = env('ADMIN_EMAIL')) {
            User::updateOrCreate(['email' => $email], ['name' => 'Admin', 'password' => env('ADMIN_PASSWORD') ?: throw new \RuntimeException('Isi ADMIN_PASSWORD di .env sebelum seeding.')]);
        }

        Setting::updateOrCreate(['id' => 1], ['data' => [
            'site' => [
                'name' => 'Digitanesia',
                'title' => 'Digitanesia: websites, apps and business systems',
                'description' => 'Websites, apps and business systems, from first consultation to ongoing support.',
                'logo' => $this->img('img/logo/12-blok-logo-nama-warna.svg'),
            ],
            'hero' => [
                'title' => 'Make digital', 'accent' => 'work better.',
                'subtitle' => 'We design and build websites, apps and business systems.',
                'image' => $this->img('img/mascot/digimasc-scene.png'),
                'image_alt' => 'Digimasc, the Digitanesia mascot, sits on a stack of teal and dark green blocks typing on a laptop, next to a browser window, a phone and a bar chart built from the same blocks.',
            ],
            'capabilities' => [
                ['title' => 'Websites', 'subtitle' => 'Marketing sites & platforms'],
                ['title' => 'Apps', 'subtitle' => 'Mobile & web applications'],
                ['title' => 'Business systems', 'subtitle' => 'Tools, workflows & automation'],
            ],
            'about' => [
                'title' => 'A studio that ships software your team can rely on.',
                'text_1' => 'Digitanesia focuses on digital technology and IT solutions to support business growth. We provide website and application development, information systems, and UI/UX design focused on quality and user experience.',
                'text_2' => 'By combining creativity, technology, and a deep understanding of business needs, we help our clients transform their ideas into digital solutions that deliver added value.',
                'points' => ['Business first, technology second', 'Direct contact, no account managers', 'Support after launch'],
            ],
            'tech' => Setting::TECH_DEFAULT,
            'projects' => ['title' => 'Our projects'],
            'contact' => [
                'title' => 'Tell us what you need built', 'heading' => "Let's start a conversation.",
                'intro' => "A few details are enough. We'll ask the rest on the call.",
                'phone' => '+62 8953 9507 0385', 'email' => 'hello@digitanesia.com',
                'address' => 'Jl. Contoh No. 12, Bandung', 'hours' => 'Mon–Fri, 09.00–18.00',
                ...Setting::CONTACT_EXTRA,
            ],
            'social' => ['instagram' => 'https://www.instagram.com/', 'linkedin' => 'https://www.linkedin.com/', 'x' => 'https://x.com/'],
        ]]);

        $this->fill(Service::class, [
            ['title' => 'Web development', 'description' => 'Company websites, custom web applications and online stores.'],
            ['title' => 'Software development', 'description' => 'Custom software, enterprise systems and business applications, such as Rentra.', 'image' => 'img/mascot/digimasc-sm.png'],
            ['title' => 'UI/UX design', 'description' => 'Interface design, user experience and clickable prototypes.', 'image' => 'img/mascot/digimasc-sit-sm.png'],
            ['title' => 'Mobile app development', 'description' => 'We design and build mobile apps.', 'image' => 'img/mascot/digimasc-wave-sm.png'],
            ['title' => 'IT solutions and support', 'description' => 'IT consulting, maintenance and technical support, and help moving manual work into software.', 'image' => 'img/mascot/digimasc-scene-sm.png'],
        ]);

        $this->fill(Project::class, [[
            'title' => 'Rentra',
            'meta' => 'Web app · Rental and point of sale · 2026',
            'description' => 'A cashier and rental system for businesses that rent out units or sell services by the session, such as futsal courts, PlayStation rooms and barbershops.',
            'tags' => ['Cashier', 'Units and timer', 'Booking and queue', 'Members and promos', 'Reports'],
            'image' => $this->img('img/projects/rentra/kasir.PNG'),
            'image_alt' => 'Rentra cashier screen: a catalogue of rentals, timed units, services and products next to the current sale.',
            'features' => array_map(fn ($t) => ['title' => $t], ['Cashier', 'Units and timer', 'Booking and queue', 'Members and promos', 'Reports']),
            'gallery' => array_map(fn ($g) => ['image' => $this->img("img/projects/rentra/$g[0]"), 'caption' => $g[1]], [
                ['kasir.PNG', 'Cashier'], ['dash.PNG', 'Dashboard'], ['sewa.PNG', 'Rentals'], ['unit-timer.PNG', 'Units and timer'],
                ['booking.PNG', 'Booking and queue'], ['promo-member.PNG', 'Members and promos'], ['laporan.PNG', 'Reports'],
                ['invoice.PNG', 'Invoice'], ['login.PNG', 'Login'],
            ]),
        ]]);

    }

    /** Isi tabel sekali saja (aman dijalankan ulang). */
    private function fill(string $model, array $rows, ?callable $map = null): void
    {
        if ($model::exists()) {
            return;
        }
        foreach ($rows as $i => $r) {
            $model::create([...($map ? $map($r) : $r), 'sort' => $i + 1]);
        }
    }

    /** Salin gambar lama dari public/img ke storage public agar bisa diganti lewat Filament. */
    private function img(?string $path): ?string
    {
        if (! $path || ! is_file($src = public_path($path))) {
            return null;
        }
        Storage::disk('public')->put($path, file_get_contents($src));

        return $path;
    }
}
