<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'services' => Service::active()->get(),
            'projects' => Project::active()->get(),
            'testimonials' => Testimonial::active()->get(),
            'team' => TeamMember::active()->get(),
        ]);
    }

    public function project(string $slug)
    {
        return view('project', ['project' => Project::active()->where('slug', $slug)->firstOrFail()]);
    }

    public function sitemap()
    {
        $urls = collect([['loc' => url('/'), 'lastmod' => null]])->concat(
            Project::active()->get()->map(fn ($p) => ['loc' => route('projects.show', $p->slug), 'lastmod' => $p->updated_at])
        );

        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            $xml .= '<url><loc>'.e($u['loc']).'</loc>'.($u['lastmod'] ? '<lastmod>'.$u['lastmod']->toAtomString().'</lastmod>' : '').'</url>';
        }

        return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml']);
    }

    public function contact(Request $request)
    {
        if ($request->filled('website')) { // honeypot anti-spam
            return back()->with('sent', true);
        }

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'company_name' => 'nullable|string|max:150',
            'timeline' => ['nullable', Rule::in(ContactMessage::TIMELINES)],
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:30',
            'message' => 'required|string|max:5000',
        ]);

        ContactMessage::create($data);

        // Pesan sudah tersimpan; gagal kirim email tidak boleh membuat form error.
        try {
            Mail::raw(collect($data)->map(fn ($v, $k) => "$k: $v")->implode("\n"), fn ($m) => $m
                ->to('hello@digitanesia.com')->replyTo($data['email'], $data['name'])
                ->subject('New contact message from '.$data['name']));
        } catch (\Throwable $e) {
            report($e);
        }

        return redirect(url('/').'#contact')->with('sent', true);
    }
}
