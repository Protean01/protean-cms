<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMediaRequest;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::latest();

        if ($request->filled('type')) {
            $query->where('file_type', $request->type);
        }

        if ($request->filled('search')) {
            $query->where('file_name', 'like', '%' . $request->search . '%');
        }

        $media = $query->paginate(24)->withQueryString();

        return view('admin.media.index', compact('media'));
    }

    public function store(StoreMediaRequest $request)
    {
        foreach ($request->file('files') as $file) {
            $path = $file->store('media', 'public');
            $type = str_starts_with($file->getMimeType(), 'image/') ? 'image'
                : (str_starts_with($file->getMimeType(), 'video/') ? 'video' : 'document');

            Media::create([
                'file_path'  => $path,
                'file_name'  => $file->getClientOriginalName(),
                'file_type'  => $type,
                'mime_type'  => $file->getMimeType(),
                'size'       => $file->getSize(),
                'alt_text'   => $request->input('alt_text'),
                'category'   => $request->input('category'),
            ]);
        }

        return back()->with('success', count($request->file('files')) . ' file(s) uploaded.');
    }

    public function update(Request $request, Media $media)
    {
        $media->update($request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
            'caption'  => ['nullable', 'string', 'max:500'],
            'category' => ['nullable', 'string', 'max:100'],
        ]));

        return back()->with('success', 'Media updated.');
    }

    public function destroy(Media $media)
    {
        Storage::disk('public')->delete($media->file_path);
        $media->delete();
        return back()->with('success', 'File deleted.');
    }
}
