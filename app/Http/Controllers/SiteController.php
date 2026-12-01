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

        return back()->with('success', 'Thanks! Scoretide will follow up within one business day.');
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
            'toefl-coaching-intake' => [
                'title' => 'TOEFL Coaching Intake',
                'summary' => 'TOEFL Coaching Intake intake with ERP tracking.',
                'body' => 'Scoretide toefl coaching intake desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80',
            ],
            'score-track-programs' => [
                'title' => 'Score Track Programs',
                'summary' => 'Score Track Programs intake with ERP tracking.',
                'body' => 'Scoretide score track programs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1516321498254-5e30c1c0b68e?auto=format&fit=crop&w=1600&q=80',
            ],
            'speaking-practice-labs' => [
                'title' => 'Speaking Practice Labs',
                'summary' => 'Speaking Practice Labs intake with ERP tracking.',
                'body' => 'Scoretide speaking practice labs desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1546412044-7ccd61174075?auto=format&fit=crop&w=1600&q=80',
            ],
            'integrated-essay-review-desk' => [
                'title' => 'Integrated Essay Review Desk',
                'summary' => 'Integrated Essay Review Desk intake with ERP tracking.',
                'body' => 'Scoretide integrated essay review desk desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1503676262908-1c51fdaa9353?auto=format&fit=crop&w=1600&q=80',
            ],
            'coaching-desk-registrar' => [
                'title' => 'Coaching Desk & Registrar',
                'summary' => 'Coaching Desk & Registrar intake with ERP tracking.',
                'body' => 'Scoretide coaching desk & registrar desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1600&q=80',
            ],
            'continuing-toefl-prep' => [
                'title' => 'Continuing TOEFL Prep',
                'summary' => 'Continuing TOEFL Prep intake with ERP tracking.',
                'body' => 'Scoretide continuing toefl prep desks log prerequisites, adviser notes, and billing codes on one student record.',
                'image' => 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
