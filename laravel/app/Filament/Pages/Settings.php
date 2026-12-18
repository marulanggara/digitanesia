<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

/** Pengaturan situs: satu baris JSON di tabel settings. */
class Settings extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $title = 'Pengaturan Situs';

    protected static ?int $navigationSort = 99;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Setting::get());
    }

    public function form(Schema $schema): Schema
    {
        $t = fn (string $name, string $label) => TextInput::make($name)->label($label);
        $a = fn (string $name, string $label) => Textarea::make($name)->label($label)->rows(3);
        $img = fn (string $name, string $label) => FileUpload::make($name)->label($label)->image()->disk('public')->directory('settings');

        return $schema->statePath('data')->components([
            Tabs::make()->tabs([
                Tab::make('Umum')->schema([
                    $t('site.name', 'Nama situs')->required(),
                    $t('site.title', 'Judul tab browser'),
                    $a('site.description', 'Deskripsi (meta & footer)'),
                    $img('site.logo', 'Logo'),
                    $img('site.favicon', 'Favicon (ikon tab browser)')->helperText('Persegi, SVG atau PNG. Kosong = ikon bawaan.'),
                ]),
                Tab::make('Hero')->schema([
                    $t('hero.title', 'Judul'), $t('hero.accent', 'Judul (warna aksen)'),
                    $t('hero.subtitle', 'Subjudul'), $img('hero.image', 'Gambar'), $t('hero.image_alt', 'Teks alternatif gambar'),
                    Repeater::make('capabilities')->label('What we build')->schema([$t('title', 'Judul'), $t('subtitle', 'Subjudul')])->columns(2)->maxItems(3),
                ]),
                Tab::make('Tentang')->schema([
                    $t('about.title', 'Judul'), $a('about.text_1', 'Paragraf 1'), $a('about.text_2', 'Paragraf 2'),
                    TagsInput::make('about.points')->label('Poin unggulan'),
                ]),
                Tab::make('Tech Stack')->schema([
                    $t('tech.title', 'Judul'), $t('tech.subtitle', 'Subjudul'),
                    Repeater::make('tech.groups')->label('Bidang')->schema([$t('area', 'Bidang')->required(), Repeater::make('items')->label('Teknologi')->schema([$t('name', 'Nama')->required(), FileUpload::make('image')->label('Gambar (opsional)')->image()->disk('public')->directory('tech')])->itemLabel(fn (array $state) => $state['name'] ?? null)->addActionLabel('Tambah teknologi')->columnSpanFull()])->addActionLabel('Tambah bidang'),
                ]),
                Tab::make('Judul Section')->columns(2)->schema([
                    $t('projects.title', 'Portofolio: judul'),
                    $t('contact.title', 'Kontak: judul'), $t('contact.heading', 'Kontak: judul form'),
                    $t('contact.intro', 'Kontak: keterangan form')->columnSpanFull(),
                    $a('contact.lead', 'Kontak: kalimat pengantar')->columnSpanFull(),
                    Repeater::make('contact.steps')->label('Kontak: langkah selanjutnya')->schema([$t('title', 'Judul')->required(), $t('text', 'Keterangan')])->columns(2)->columnSpanFull()->maxItems(4)->addActionLabel('Tambah langkah'),
                    $t('contact.note', 'Kontak: catatan di samping tombol')->columnSpanFull(),
                ]),
                Tab::make('Kontak & Sosmed')->columns(2)->schema([
                    $t('contact.phone', 'Telepon'), $t('contact.email', 'Email')->email(),
                    $t('contact.address', 'Alamat'), $t('contact.hours', 'Jam kerja'),
                    ...collect(Setting::SOCIAL)->map(fn ($label, $k) => $t("social.$k", $label)->url()->placeholder('https://')->helperText($k === 'whatsapp' ? 'Contoh: https://wa.me/628123456789' : null))->values()->all(),
                ]),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])->id('form')->livewireSubmitHandler('save')
                ->footer([Actions::make([Action::make('save')->label('Simpan')->submit('save')])]),
        ]);
    }

    public function save(): void
    {
        Setting::updateOrCreate(['id' => 1], ['data' => $this->form->getState()]);
        Notification::make()->success()->title('Pengaturan disimpan')->send();
    }
}
