<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortfolioController extends Controller
{
    public function home(): View
    {
        $locale = App::getLocale();
        $data = config('portfolio');

        return view('portfolio.home', [
            'locale' => $locale,
            'profile' => $data['profile'],
            'skills' => $data['skills'],
            'experiences' => $data['experiences'],
            'educations' => $data['educations'],
            'projects' => collect($data['projects'])->where('is_featured', true)->values()->all(),
            'achievements' => $data['achievements'],
            'organizations' => $data['organizations'],
        ]);
    }

    public function projects(Request $request): View
    {
        $locale = App::getLocale();
        $data = config('portfolio');
        $category = $request->query('kategori');

        $projects = collect($data['projects']);
        if (in_array($category, ['web', 'mobile'], true)) {
            $projects = $projects->where('category', $category);
        }

        return view('portfolio.projects', [
            'locale' => $locale,
            'profile' => $data['profile'],
            'projects' => $projects->values()->all(),
            'activeCategory' => $category,
        ]);
    }

    public function projectDetail(string $slug): View
    {
        $locale = App::getLocale();
        $data = config('portfolio');

        $project = collect($data['projects'])->firstWhere('slug', $slug);
        abort_if($project === null, 404);

        $related = collect($data['projects'])
            ->where('slug', '!=', $slug)
            ->take(2)
            ->values()
            ->all();

        return view('portfolio.project-detail', [
            'locale' => $locale,
            'profile' => $data['profile'],
            'project' => $project,
            'related' => $related,
        ]);
    }

    public function downloadCv(): BinaryFileResponse
    {
        $relativePath = config('portfolio.profile.cv_file', 'files/cv-dodipratama-krois.pdf');
        $fullPath = public_path($relativePath);

        abort_unless(file_exists($fullPath), 404);

        return response()->download($fullPath, 'CV-Dodipratama-Krois.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function sendContact(ContactRequest $request): RedirectResponse
    {
        $throttleKey = 'contact-form:'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return back()
                ->withInput()
                ->withErrors(['contact_limit' => __('portfolio.contact.rate_limited')]);
        }

        RateLimiter::hit($throttleKey, 300);

        $validated = $request->validated();
        $recipient = config('portfolio.profile.email');

        Mail::to($recipient)->send(new ContactMessageMail([
            'name' => strip_tags($validated['name']),
            'email' => $validated['email'],
            'subject' => strip_tags($validated['subject']),
            'message' => strip_tags($validated['message']),
        ]));

        return redirect(route('home').'#kontak')
            ->with('contact_success', __('portfolio.contact.success'));
    }

    public function switchLocale(Request $request, string $locale): RedirectResponse
    {
        if (in_array($locale, SetLocale::SUPPORTED_LOCALES, true)) {
            $request->session()->put('locale', $locale);
        }

        return back(fallback: route('home'));
    }

    public function sitemap(): Response
    {
        $projects = config('portfolio.projects', []);

        return response()
            ->view('portfolio.sitemap', ['projects' => $projects])
            ->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nSitemap: ".route('sitemap')."\n";

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }
}
