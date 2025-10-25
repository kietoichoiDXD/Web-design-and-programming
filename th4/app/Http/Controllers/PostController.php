<?php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
	public function index()
	{
		$posts = Post::all();
		return view('admin.posts.index', compact('posts'));
	}

	public function create()
	{
		return view('admin.posts.create');
	}

	public function store(Request $request)
	{
		$data = $request->validate([
			'title' => 'required',
			'content' => 'required',
			'status' => 'required|in:draft,published',
			'published_at' => 'nullable|date'
		]);

		$slug = Str::slug($data['title']);
		$count = Post::where('slug', $slug)->count();
		if ($count > 0) {
			$slug .= '-' . ($count + 1);
		}
		$data['slug'] = $slug;

		if ($data['status'] === 'published' && empty($data['published_at'])) {
			$data['published_at'] = now();
		}

		Post::create($data);
		return redirect('/admin/posts');
	}

	public function show($slug)
	{
		$post = Post::where('slug', $slug)->firstOrFail();
		$post->increment('view_count');
		return view('posts.show', compact('post'));
	}
}