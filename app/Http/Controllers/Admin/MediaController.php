<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\HeroSlide;
use App\Models\Media;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Media::with('uploader')->latest();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('file_name', 'like', "%{$search}%")
                    ->orWhere('alt_text', 'like', "%{$search}%");
            });
        }

        if ($folder = $request->string('folder')->trim()->toString()) {
            $query->where('folder', $folder);
        }

        $mediaItems = $query->paginate(24)->withQueryString();
        $folders = Media::select('folder')->distinct()->pluck('folder');

        return view('admin.media.index', compact('mediaItems', 'folders'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'title' => ['nullable', 'string', 'max:160'],
            'folder' => ['nullable', 'string', 'max:60'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $file = $request->file('file');
        $folder = Str::slug($validated['folder'] ?? 'general') ?: 'general';
        $storedPath = $file->store('media/'.$folder, 'public');

        $dimensions = @getimagesize($file->getRealPath());
        $webpPath = $this->generateWebpVariant($storedPath, $file->getMimeType());

        $media = Media::create([
            'uploaded_by' => $request->user()?->id,
            'title' => $validated['title'] ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $storedPath,
            'webp_path' => $webpPath,
            'disk' => 'public',
            'mime_type' => $file->getMimeType() ?: 'image/jpeg',
            'size_bytes' => $file->getSize(),
            'width' => $dimensions[0] ?? null,
            'height' => $dimensions[1] ?? null,
            'folder' => $folder,
            'alt_text' => $validated['alt_text'] ?? null,
        ]);

        ActivityLog::record('media.uploaded', 'Uploaded media file: '.$media->file_name, $media);

        return redirect()->route('admin.media.index')->with('success', 'Media uploaded successfully.');
    }

    public function destroy(Media $media): RedirectResponse
    {
        $candidates = array_filter([
            $media->file_path,
            'storage/'.$media->file_path,
            $media->webp_path,
            $media->webp_path ? 'storage/'.$media->webp_path : null,
        ]);

        $inUse = Product::whereIn('main_image', $candidates)->orWhereIn('main_image_fallback', $candidates)->exists()
            || ProductImage::whereIn('image_path', $candidates)->exists()
            || ProductCategory::whereIn('image', $candidates)->exists()
            || HeroSlide::whereIn('desktop_image', $candidates)->orWhereIn('mobile_image', $candidates)->exists();

        if ($inUse) {
            return back()->with('error', 'Cannot delete media file because it is currently referenced by a product, category, or hero slide.');
        }

        Storage::disk($media->disk)->delete($media->file_path);
        if ($media->webp_path) {
            Storage::disk($media->disk)->delete($media->webp_path);
        }

        $name = $media->file_name;
        $media->delete();

        ActivityLog::record('media.deleted', 'Deleted media file: '.$name);

        return redirect()->route('admin.media.index')->with('success', 'Media deleted safely.');
    }

    private function generateWebpVariant(string $storedPath, ?string $mimeType): ?string
    {
        if (! function_exists('imagewebp')) {
            return null;
        }

        $fullPath = Storage::disk('public')->path($storedPath);
        $im = match ($mimeType) {
            'image/jpeg' => @imagecreatefromjpeg($fullPath),
            'image/png' => @imagecreatefrompng($fullPath),
            default => null,
        };

        if (! $im) {
            return null;
        }

        $webpRelPath = preg_replace('/\.[^.]+$/', '.webp', $storedPath);
        $webpFullPath = Storage::disk('public')->path($webpRelPath);
        imagewebp($im, $webpFullPath, 88);
        imagedestroy($im);

        return $webpRelPath;
    }
}
