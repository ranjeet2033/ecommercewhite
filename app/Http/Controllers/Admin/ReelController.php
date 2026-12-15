<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Reel;
use App\Services\ImageOptimizerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ReelController extends Controller
{
    public function index()
    {
        $section = \App\Support\StoreGender::adminCurrent();
        $reels = Reel::with(['product.images'])
            ->when($section !== 'all', fn($q) => $q->whereIn('gender', [$section, 'all']))
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        $products = Product::where('is_active', true)
            ->when($section !== 'all', fn($q) => $q->where('gender', $section))
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'gender', 'price', 'slug']);

        $defaultGender = $section === 'women' ? 'women' : 'men';

        return view('admin.reels.index', compact('reels', 'products', 'defaultGender'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:150',
            'caption'    => 'nullable|string|max:255',
            'video_file' => 'nullable|file|mimes:mp4,webm,mov,m4v,ogg|max:51200',
            'video_url'  => 'nullable|string|max:500',
            'poster'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'product_id' => 'nullable|exists:products,id',
            'gender'     => 'required|in:men,women,all',
            'badge_text' => 'nullable|string|max:40',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ]);

        if (!$request->hasFile('video_file') && !$request->filled('video_url')) {
            return back()
                ->withErrors(['video_url' => 'Please upload a reel video file (.mp4/.webm/.mov) or provide a Video / Shorts / Reel URL.'])
                ->withInput();
        }

        $videoPath = trim((string) $request->input('video_url'));
        if ($request->hasFile('video_file')) {
            $videoPath = $this->storeVideoFile($request->file('video_file'));
        }

        $posterPath = null;
        if ($request->hasFile('poster')) {
            $posterPath = ImageOptimizerService::compressAndStore($request->file('poster'), 'reels', 900, 1600, 84);
        }

        $maxSort = (int) (Reel::max('sort_order') ?? 0);

        Reel::create([
            'title'      => $request->title,
            'caption'    => $request->caption,
            'video_path' => $videoPath,
            'poster_path'=> $posterPath,
            'product_id' => $request->input('product_id') ?: null,
            'gender'     => $request->input('gender', 'men'),
            'badge_text' => $request->input('badge_text') ?: 'REEL DROP',
            'sort_order' => $request->filled('sort_order') ? (int) $request->sort_order : ($maxSort + 1),
            'is_active'  => $request->has('is_active'),
        ]);

        return redirect()->route('admin.reels.index')->with('success', 'Video Reel added to homepage scroll showcase.');
    }

    public function update(Request $request, Reel $reel)
    {
        $request->validate([
            'title'      => 'required|string|max:150',
            'caption'    => 'nullable|string|max:255',
            'video_file' => 'nullable|file|mimes:mp4,webm,mov,m4v,ogg|max:51200',
            'video_url'  => 'nullable|string|max:500',
            'poster'     => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'product_id' => 'nullable|exists:products,id',
            'gender'     => 'required|in:men,women,all',
            'badge_text' => 'nullable|string|max:40',
            'sort_order' => 'nullable|integer|min:0',
            'is_active'  => 'nullable|boolean',
        ]);

        $data = [
            'title'      => $request->title,
            'caption'    => $request->caption,
            'product_id' => $request->input('product_id') ?: null,
            'gender'     => $request->input('gender', 'men'),
            'badge_text' => $request->input('badge_text') ?: 'REEL DROP',
            'sort_order' => $request->filled('sort_order') ? (int) $request->sort_order : $reel->sort_order,
            'is_active'  => $request->has('is_active'),
        ];

        if ($request->hasFile('video_file')) {
            $this->deleteLocalUpload($reel->video_path);
            $data['video_path'] = $this->storeVideoFile($request->file('video_file'));
        } elseif ($request->filled('video_url')) {
            $newUrl = trim((string) $request->input('video_url'));
            if ($newUrl !== $reel->video_path && str_starts_with((string) $reel->video_path, '/uploads/')) {
                $this->deleteLocalUpload($reel->video_path);
            }
            $data['video_path'] = $newUrl;
        }

        if ($request->hasFile('poster')) {
            $this->deleteLocalUpload($reel->poster_path);
            $data['poster_path'] = ImageOptimizerService::compressAndStore($request->file('poster'), 'reels', 900, 1600, 84);
        }

        $reel->update($data);

        return redirect()->route('admin.reels.index')->with('success', 'Video Reel updated successfully.');
    }

    public function toggleStatus(Reel $reel)
    {
        $reel->is_active = !$reel->is_active;
        $reel->save();

        return redirect()->route('admin.reels.index')->with('success', 'Reel visibility updated.');
    }

    public function destroy(Reel $reel)
    {
        $this->deleteLocalUpload($reel->video_path);
        $this->deleteLocalUpload($reel->poster_path);
        $reel->delete();

        return redirect()->route('admin.reels.index')->with('success', 'Video Reel deleted.');
    }

    protected function storeVideoFile($file): string
    {
        $dir = public_path('uploads/reels/videos');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'mp4');
        $filename = 'reel_' . time() . '_' . uniqid() . '.' . $ext;
        $file->move($dir, $filename);

        return '/uploads/reels/videos/' . $filename;
    }

    protected function deleteLocalUpload(?string $path): void
    {
        if ($path && str_starts_with($path, '/uploads/')) {
            $full = public_path(ltrim($path, '/'));
            if (File::exists($full)) {
                File::delete($full);
            }
        }
    }
}
