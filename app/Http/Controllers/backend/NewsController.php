<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('author')->orderBy('created_at', 'DESC')->paginate(15);
        return view('backend.admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('backend.admin.news.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'required|string',
            'category' => 'required|in:events,promotions,community',
            'status' => 'required|in:draft,published,archived',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'published_at' => 'nullable|date'
        ]);

        $data = $request->only(['title', 'summary', 'content', 'category', 'status', 'published_at']);

        // Generate slug
        $data['slug'] = Str::slug($request->title);

        // Check slug uniqueness
        $originalSlug = $data['slug'];
        $counter = 1;
        while (News::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('backend/img/news/'), $imageName);
            $data['image'] = $imageName;
            // $imagePath = $request->file('image')->store('news', 'public');
            // $data['image'] = $imagePath;
        }

        // Set user_id
        $data['user_id'] = Auth::id();

        // Handle published_at
        if ($request->status === 'published' && !$request->published_at) {
            $data['published_at'] = now();
        }

        News::create($data);

        return redirect()->route('news.index')->with('success', 'Tin tức đã được tạo thành công!');
    }

    public function show(News $news)
    {
        return view('backend.admin.news.show', compact('news'));
    }

    public function edit(News $news)
    {
        return view('backend.admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'content' => 'required|string',
            'category' => 'required|in:events,promotions,community',
            'status' => 'required|in:draft,published,archived',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'published_at' => 'nullable|date'
        ]);

        $data = $request->only(['title', 'summary', 'content', 'category', 'status', 'published_at']);

        // Generate slug if title changed
        if ($news->title !== $request->title) {
            $data['slug'] = Str::slug($request->title);

            // Check slug uniqueness
            $originalSlug = $data['slug'];
            $counter = 1;
            while (News::where('slug', $data['slug'])->where('id', '!=', $news->id)->exists()) {
                $data['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($news->image) {
                Storage::disk('public')->delete($news->image);
            }

            $imagePath = $request->file('image')->store('news', 'public');
            $data['image'] = $imagePath;
        }

        // Handle published_at
        if ($request->status === 'published' && !$request->published_at && !$news->published_at) {
            $data['published_at'] = now();
        }

        $news->update($data);

        return redirect()->route('news.index')->with('success', 'Tin tức đã được cập nhật thành công!');
    }

    public function destroy(News $news)
    {
        $imagePublicPath = public_path('backend/img/news/' . $news->image);
        $imageStoragePath = $news->image; // Trường hợp lưu bằng Storage::disk('public')->put('news', ...)

        if ($news->forceDelete()) {
            // Xóa ảnh nếu có
            if ($news->image) {
                // Nếu file tồn tại ở public/backend/img/news thì xóa bằng unlink
                if (file_exists($imagePublicPath)) {
                    unlink($imagePublicPath);
                }
                // Nếu file tồn tại ở storage/public/news thì xóa bằng Storage
                elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($imageStoragePath)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($imageStoragePath);
                }
            }
            return redirect()
                ->route('news.index')
                ->with('success', 'Tin tức đã được xóa thành công!');
        }
        return redirect()
            ->route('news.index')
            ->with('error', 'Không thể xóa được tin tức này!');
    }
}
