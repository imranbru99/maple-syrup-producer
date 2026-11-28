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

        return back()->with('success', 'Thanks! Sapstone will follow up within one business day.');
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
            'sugarbush-tapping' => [
                'title' => 'Sugarbush Tapping',
                'summary' => 'Seasonal tap plans with stand maps and line maintenance notes.',
                'body' => 'Sapstone schedules tapping windows by stand health and freeze-thaw forecasts so lines start clean and vacuum stays honest.',
                'image' => 'https://images.unsplash.com/photo-1418065460487-3e41a6c84dc5?auto=format&fit=crop&w=1600&q=80',
            ],
            'sap-collection' => [
                'title' => 'Sap Collection',
                'summary' => 'Gravity and vacuum collection with daily volume logs.',
                'body' => 'Collection days log gallons and brix so the evaporator crew knows what the night will demand.',
                'image' => 'https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?auto=format&fit=crop&w=1600&q=80',
            ],
            'boiling-grading' => [
                'title' => 'Boiling & Grading',
                'summary' => 'Evaporator runs with density checks and grade tasting notes.',
                'body' => 'We boil with documented fuel and draw times, then grade against Vermont standards before anything hits a jug.',
                'image' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=1600&q=80',
            ],
            'bottling-run' => [
                'title' => 'Bottling Run',
                'summary' => 'Hot-pack bottling with lot codes tied to boil days.',
                'body' => 'Bottling runs attach lot codes to case counts so retailers can trace amber back to the sugarhouse day.',
                'image' => 'https://images.unsplash.com/photo-1527482797697-8795b05a13fe?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-fulfillment' => [
                'title' => 'Wholesale Fulfillment',
                'summary' => 'Case picks, delivery routes, and invoice-matched receiving lists.',
                'body' => 'Wholesale buyers get case manifests and grade sheets with every delivery so receiving stays calm.',
                'image' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1600&q=80',
            ],
            'farm-shop-retail' => [
                'title' => 'Farm Shop Retail',
                'summary' => 'Seasonal farm-shop hours with tasting notes for current grades.',
                'body' => 'Visitors taste current draws, buy gift packs, and leave with lot stickers that match the ERP inventory.',
                'image' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
