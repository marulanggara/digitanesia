<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class PageView extends Model
{
    use MassPrunable;

    public $timestamps = false;

    protected $guarded = [];

    public function prunable(): Builder
    {
        return static::where('created_at', '<', now()->subDays(400));
    }

    /** Pengunjung unik per hari (hash harian, jadi orang yang sama di hari berbeda dihitung lagi). */
    public static function visitorsPerDay(Carbon $from): array
    {
        return static::where('created_at', '>=', $from)->selectRaw('date(created_at) as d, count(distinct visitor) as c')
            ->groupBy('d')->pluck('c', 'd')->all();
    }
}
