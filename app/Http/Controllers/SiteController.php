<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Everlearn will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'ce-program-admissions' => [
                'title' => 'CE Program Admissions',
                'summary' => 'CE Program Admissions intake with ERP tracking.',
                'body' => 'Everlearn ce program admissions desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80',
            ],
            'professional-certificate-tracks' => [
                'title' => 'Professional Certificate Tracks',
                'summary' => 'Professional Certificate Tracks intake with ERP tracking.',
                'body' => 'Everlearn professional certificate tracks desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80',
            ],
            'evening-module-labs' => [
                'title' => 'Evening Module Labs',
                'summary' => 'Evening Module Labs intake with ERP tracking.',
                'body' => 'Everlearn evening module labs desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1516321318823-688fb6bea4d6?auto=format&fit=crop&w=1600&q=80',
            ],
            'credential-review-desk' => [
                'title' => 'Credential Review Desk',
                'summary' => 'Credential Review Desk intake with ERP tracking.',
                'body' => 'Everlearn credential review desk desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80',
            ],
            'classroom-registrar' => [
                'title' => 'Classroom & Registrar',
                'summary' => 'Classroom & Registrar intake with ERP tracking.',
                'body' => 'Everlearn classroom & registrar desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80',
            ],
            'stackable-micro-credentials' => [
                'title' => 'Stackable Micro-Credentials',
                'summary' => 'Stackable Micro-Credentials intake with ERP tracking.',
                'body' => 'Everlearn stackable micro-credentials desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
