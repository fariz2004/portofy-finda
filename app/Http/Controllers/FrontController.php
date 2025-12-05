<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogComment;
use App\Models\PortfolioItem;
use App\Models\Profile;
use App\Models\Role;
use App\Models\Service;
use App\Models\Experience;
use App\Models\Stat;
use App\Models\Education;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class frontController extends Controller
{
    public function home()
    {
        $profile     = Profile::first();
        $roles       = Role::all();
        $services    = Service::all();
        $experiences = Experience::all();
        $stats       = Stat::all();
        $educations  = Education::all();
        $projects    = PortfolioItem::where('is_active', true)->get();
        $blogPosts   = BlogPost::where('is_published', true)
            ->orderByDesc('published_at')
            ->take(6)
            ->get();

        return view('front.index', compact(
            'profile',
            'roles',
            'services',
            'experiences',
            'stats',
            'educations',
            'projects',
            'blogPosts'
        ));
    }

    public function showBlog(string $slug)
    {
        $profile = Profile::first();

        $post = BlogPost::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $comments = BlogComment::where('blog_post_id', $post->id)
            ->orderByDesc('created_at')
            ->get();

        return view('front.single-blog', compact('profile', 'post', 'comments'));
    }

    public function storeBlogComment(Request $request, string $slug)
    {
        $post = BlogPost::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        BlogComment::create([
            'blog_post_id' => $post->id,
            'name'         => $data['name'],
            'email'        => $data['email'],
            'message'      => $data['message'],
        ]);

        return back()->with('success', 'Your comment has been submitted.');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $profileId = Profile::query()->oldest('id')->value('id');

        ContactMessage::create([
            'profile_id' => $profileId,
            'name'       => $data['name'],
            'email'      => $data['email'],
            'subject'    => $data['subject'],
            'message'    => $data['message'],
            'status'     => 'new',
        ]);

        return back()->with('success', 'Your message has been sent.');
    }

    public function blogIndex()
    {
        $profile = Profile::first();
    
        $posts = BlogPost::where('is_published', true)
            ->orderByDesc('published_at')   // terbaru duluan
            ->paginate(4);                 // tampilkan 4 per halaman
    
        return view('front.blog-index', compact('profile', 'posts'));
    }
}
