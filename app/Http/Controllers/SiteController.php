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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Retail Control Panel',
                'category' => 'Retail',
                'blurb' => 'Counter, SKU, Aisle, Owner, Opened, External reference',
                'body' => 'Driftworks records Retail Control Panel for Retail Control Panel in Addis Ababa.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Retail Control Panel',
                'category' => 'Retail',
                'blurb' => 'Shopper, Loyalty code, Visits, Opted in, Contact, Renewal',
                'body' => 'Driftworks records Accounts · Retail Control Panel for Retail Control Panel in Addis Ababa.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Driftworks',
                'category' => 'Retail',
                'blurb' => 'Money record, Issued, Method, Money state, Currency, Late fee',
                'body' => 'Driftworks records Money · Driftworks for Retail Control Panel in Addis Ababa.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Addis Ababa',
                'category' => 'Retail',
                'blurb' => 'Person, Hourly rate, Phone, Hired, Station, Badge',
                'body' => 'Driftworks records Crew · Addis Ababa for Retail Control Panel in Addis Ababa.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Retail Control Panel',
                'category' => 'Retail',
                'blurb' => 'Supplier, Pack quantity, Last cost, Contract until, Ships from, Currency',
                'body' => 'Driftworks records Suppliers · Retail Control Panel for Retail Control Panel in Addis Ababa.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Driftworks',
                'category' => 'Retail',
                'blurb' => 'Entry, Owner, Follow up, Cost impact, Visible to the team, Extra note',
                'body' => 'Driftworks records Diary · Driftworks for Retail Control Panel in Addis Ababa.',
                'image' => '',
            ],
        ];
    }
}
