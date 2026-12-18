<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public const SOCIAL = [
        'instagram' => 'Instagram', 'facebook' => 'Facebook', 'threads' => 'Threads', 'x' => 'X', 'linkedin' => 'LinkedIn',
        'youtube' => 'YouTube', 'tiktok' => 'TikTok', 'github' => 'GitHub', 'whatsapp' => 'WhatsApp',
    ];

    /** Isi awal tech stack: teknologi yang dipakai di proyek ini; ganti lewat Pengaturan Situs. */
    public const TECH_DEFAULT = [
        'title' => 'Tech stack',
        'subtitle' => 'Technologies we can use to build your website or application.',
        'groups' => [
            ['area' => 'Front end', 'items' => [['name' => 'HTML'], ['name' => 'CSS'], ['name' => 'JavaScript']]],
            ['area' => 'Back end', 'items' => [['name' => 'PHP'], ['name' => 'Laravel']]],
            ['area' => 'Admin panel', 'items' => [['name' => 'Filament']]],
            ['area' => 'Database', 'items' => [['name' => 'MySQL']]],
        ],
    ];

    /** Isi panel kiri bagian kontak; ganti lewat Pengaturan Situs. */
    public const CONTACT_EXTRA = [
        'lead' => 'Web apps, mobile apps and internal systems, built around how your team actually works.',
        'steps' => [
            ['title' => 'We reply within 1 business day', 'text' => 'A real person reads every message.'],
            ['title' => 'Free discovery call', 'text' => '30 minutes to understand your goals.'],
            ['title' => 'Proposal & estimate', 'text' => 'Clear scope, timeline and cost.'],
        ],
        'note' => 'We reply within 1 business day',
    ];

    protected $guarded = [];

    protected $casts = ['data' => 'array'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('settings'));
    }

    public static function get(?string $key = null, mixed $default = null): mixed
    {
        $data = Cache::rememberForever('settings', fn () => static::first()?->data ?? []);

        return $key ? Arr::get($data, $key, $default) : $data;
    }
}
