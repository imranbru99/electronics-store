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

        return back()->with('success', 'Thanks! Voltline will follow up within one business day.');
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
            'device-sale' => [
                'title' => 'Device Sale',
                'summary' => 'Phones, laptops, and tablets with serial capture.',
                'body' => 'Voltline logs serials at checkout so warranty and repair start from a clean record.',
                'image' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=1600&q=80',
            ],
            'accessory-bundle' => [
                'title' => 'Accessory Bundle',
                'summary' => 'Cases, chargers, and audio matched to your device.',
                'body' => 'Bundles stay on one ticket for simpler returns and inventory.',
                'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80',
            ],
            'repair-intake' => [
                'title' => 'Repair Intake',
                'summary' => 'Bench drop-off with symptom notes and ETA slots.',
                'body' => 'Intake tickets queue against technician capacity — not wishful same-day promises.',
                'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=1600&q=80',
            ],
            'trade-in-assessment' => [
                'title' => 'Trade-In Assessment',
                'summary' => 'Condition notes and credit offers on file.',
                'body' => 'Assessments are saved so the floor and manager share the same number.',
                'image' => 'https://images.unsplash.com/photo-1588508065123-287b28e013da?auto=format&fit=crop&w=1600&q=80',
            ],
            'protection-plan' => [
                'title' => 'Protection Plan',
                'summary' => 'Optional protection attach at sale.',
                'body' => 'Protection SKUs link to the device serial on the order.',
                'image' => 'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?auto=format&fit=crop&w=1600&q=80',
            ],
            'business-bulk-order' => [
                'title' => 'Business Bulk Order',
                'summary' => 'Multi-unit orders with staged pickup or delivery.',
                'body' => 'Bulk tickets track deposits, serials, and handoff appointments.',
                'image' => 'https://images.unsplash.com/photo-1468495244123-6c6c332eeace?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
