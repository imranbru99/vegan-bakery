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

        return back()->with('success', 'Thanks! Bloomcrumb will follow up within one business day.');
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
            'vegan-croissant' => [
                'title' => 'Vegan Croissants',
                'summary' => 'Laminated plant-based croissants for counter and cafes.',
                'body' => 'Bloomcrumb logs fold schedules so croissant flakiness stays consistent without butter.',
                'image' => 'https://images.unsplash.com/photo-1517433367423-c1e6922f2547?auto=format&fit=crop&w=1600&q=80',
            ],
            'cookie-box' => [
                'title' => 'Cookie Box',
                'summary' => 'Assorted vegan cookie boxes for gifting and offices.',
                'body' => 'Boxes list allergen notes for nuts and soy when recipes include them.',
                'image' => 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=1600&q=80',
            ],
            'celebration-cake' => [
                'title' => 'Celebration Cake',
                'summary' => 'Custom vegan cakes for birthdays and weddings.',
                'body' => 'Cake consults lock frosting style and Capitol Hill pickup windows.',
                'image' => 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?auto=format&fit=crop&w=1600&q=80',
            ],
            'cinnamon-roll' => [
                'title' => 'Cinnamon Rolls',
                'summary' => 'Overnight rolls with plant-based icing.',
                'body' => 'Rolls bake on reserved morning slots for counter and wholesale trays.',
                'image' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=1600&q=80',
            ],
            'cafe-wholesale' => [
                'title' => 'Cafe Wholesale Trays',
                'summary' => 'Morning pastry trays for Seattle cafes.',
                'body' => 'Wholesale tickets include SKU mix and dock contacts.',
                'image' => 'https://images.unsplash.com/photo-1464349095439-e5a9af89a5a4?auto=format&fit=crop&w=1600&q=80',
            ],
            'sweet-box-sub' => [
                'title' => 'Sweet Box Subscription',
                'summary' => 'Rotating vegan sweet boxes held for pickup.',
                'body' => 'Subscriptions stabilize bake planning for regulars.',
                'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
