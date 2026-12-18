<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Filament\Resources\TeamMembers\TeamMemberResource;
use App\Filament\Resources\Testimonials\TestimonialResource;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SiteStats extends StatsOverviewWidget
{
    protected static ?int $sort = 5;

    protected static bool $isLazy = false;

    protected int|array|null $columns = ['default' => 1, 'sm' => 2, 'lg' => 3, 'xl' => 5];

    protected function getStats(): array
    {
        $unread = ContactMessage::whereNull('read_at')->count();

        return [
            Stat::make('Pesan belum dibaca', $unread)->description(ContactMessage::count().' pesan total')
                ->color($unread ? 'warning' : 'success')->url(ContactMessageResource::getUrl()),
            Stat::make('Project tampil', Project::active()->count())->description(Project::count().' project total')
                ->url(ProjectResource::getUrl()),
            Stat::make('Layanan tampil', Service::active()->count())->description(Service::count().' layanan total')
                ->url(ServiceResource::getUrl()),
            Stat::make('Testimoni tampil', Testimonial::active()->count())->description(Testimonial::count().' testimoni total')
                ->url(TestimonialResource::getUrl()),
            Stat::make('Anggota tim tampil', TeamMember::active()->count())->description(TeamMember::count().' anggota total')
                ->url(TeamMemberResource::getUrl()),
        ];
    }
}
