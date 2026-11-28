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

        return back()->with('success', 'Thanks! Loomfresh will follow up within one business day.');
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
            'hot-water-extraction' => [
                'title' => 'Hot-Water Extraction',
                'summary' => 'Pre-spray, agitation, and rinse extraction with moisture notes.',
                'body' => 'Loomfresh logs soil level and dry-time guidance on every Phoenix job.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'low-moisture-encapsulation' => [
                'title' => 'Low-Moisture Encapsulation',
                'summary' => 'Fast-dry encapsulation for occupied offices and apartments.',
                'body' => 'Encapsulation routes store chemistry and return-to-use windows.',
                'image' => 'https://images.unsplash.com/photo-1584622781867-64310d512cd4?auto=format&fit=crop&w=1600&q=80',
            ],
            'pet-odor-treatment' => [
                'title' => 'Pet Odor Treatment',
                'summary' => 'Enzyme protocols for urine and odor with fiber-safe steps.',
                'body' => 'Pet jobs include mapped zones and follow-up notes.',
                'image' => 'https://images.unsplash.com/photo-1600210492493-0946911123ea?auto=format&fit=crop&w=1600&q=80',
            ],
            'upholstery-clean' => [
                'title' => 'Upholstery Clean',
                'summary' => 'Fabric-safe cleaning for sofas and chairs.',
                'body' => 'Upholstery packages note fabric codes and dry times.',
                'image' => 'https://images.unsplash.com/photo-1600121848594-d8644e57abab?auto=format&fit=crop&w=1600&q=80',
            ],
            'area-rug-care' => [
                'title' => 'Area Rug Care',
                'summary' => 'In-home or pickup-aware rug cleaning with fringe care notes.',
                'body' => 'Rug jobs store fiber type and fringe condition.',
                'image' => 'https://images.unsplash.com/photo-1616137466211-f939a420be84?auto=format&fit=crop&w=1600&q=80',
            ],
            'commercial-route' => [
                'title' => 'Commercial Route',
                'summary' => 'Night and weekend routes for offices and multifamily.',
                'body' => 'Commercial routes keep stop order and invoice cadence on one record.',
                'image' => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
