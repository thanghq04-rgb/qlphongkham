<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityNews;
use Illuminate\Http\Request;

class ActivityNewsController extends Controller
{
    public function index()
    {
        $news = ActivityNews::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.activity-news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.activity-news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        if ($validated['status'] === 'published' && !$validated['published_at']) {
            $validated['published_at'] = now();
        }

        ActivityNews::create($validated);

        return redirect()->route('admin.activity-news.index')
            ->with('success', 'Tin hoạt động đã được tạo thành công.');
    }

    public function show(ActivityNews $activityNews)
    {
        return view('admin.activity-news.show', compact('activityNews'));
    }

    public function edit(ActivityNews $activityNews)
    {
        return view('admin.activity-news.edit', compact('activityNews'));
    }

    public function update(Request $request, ActivityNews $activityNews)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('image')) {
            if ($activityNews->image) {
                \Storage::disk('public')->delete($activityNews->image);
            }
            $validated['image'] = $request->file('image')->store('news', 'public');
        }

        if ($validated['status'] === 'published' && !$validated['published_at']) {
            $validated['published_at'] = now();
        }

        $activityNews->update($validated);

        return redirect()->route('admin.activity-news.index')
            ->with('success', 'Tin hoạt động đã được cập nhật thành công.');
    }

    public function destroy(ActivityNews $activityNews)
    {
        if ($activityNews->image) {
            \Storage::disk('public')->delete($activityNews->image);
        }
        $activityNews->delete();

        return redirect()->route('admin.activity-news.index')
            ->with('success', 'Tin hoạt động đã được xóa thành công.');
    }
}

