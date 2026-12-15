<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Services\ImageOptimizerService;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    public function index()
    {
        $section = \App\Support\StoreGender::adminCurrent();
        $banners = Banner::when($section !== 'all', fn($q) => $q->where('gender', $section))
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();
        $defaultGender = $section === 'women' ? 'women' : 'men';
        return view('admin.banners.index', compact('banners', 'defaultGender'));
    }

    public function create()
    {
        $section = \App\Support\StoreGender::adminCurrent();
        $defaultGender = $section === 'women' ? 'women' : 'men';
        return view('admin.banners.create', compact('defaultGender'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'mobile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'btn_text' => 'nullable|string|max:100',
            'btn_link' => 'nullable|string|max:500',
            'gender' => 'nullable|in:men,women',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $imagePath = ImageOptimizerService::compressAndStore($request->file('image'), 'banners', 1920, 1080, 85);

        $mobileImagePath = null;
        if ($request->hasFile('mobile_image')) {
            $mobileImagePath = ImageOptimizerService::compressAndStore($request->file('mobile_image'), 'banners', 800, 1000, 85);
        }

        $maxSort = Banner::max('sort_order') ?? 0;

        Banner::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image_path' => $imagePath,
            'mobile_image_path' => $mobileImagePath,
            'btn_text' => $request->btn_text,
            'btn_link' => $request->btn_link,
            'gender' => $request->input('gender', 'men'),
            'sort_order' => $request->filled('sort_order') ? $request->sort_order : ($maxSort + 1),
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Banner created and uploaded successfully.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'mobile_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'btn_text' => 'nullable|string|max:100',
            'btn_link' => 'nullable|string|max:500',
            'gender' => 'nullable|in:men,women',
            'sort_order' => 'nullable|integer',
        ]);

        $data = [
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'btn_text' => $request->btn_text,
            'btn_link' => $request->btn_link,
            'gender' => $request->input('gender', $banner->gender ?: 'men'),
            'sort_order' => $request->filled('sort_order') ? $request->sort_order : $banner->sort_order,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('image')) {
            // Remove old file if stored under uploads
            if ($banner->image_path && str_starts_with($banner->image_path, '/uploads/')) {
                $oldPath = public_path(ltrim($banner->image_path, '/'));
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }
            $data['image_path'] = ImageOptimizerService::compressAndStore($request->file('image'), 'banners', 1920, 1080, 85);
        }

        if ($request->has('remove_mobile_image')) {
            if ($banner->mobile_image_path && str_starts_with($banner->mobile_image_path, '/uploads/')) {
                $oldMobilePath = public_path(ltrim($banner->mobile_image_path, '/'));
                if (File::exists($oldMobilePath)) {
                    File::delete($oldMobilePath);
                }
            }
            $data['mobile_image_path'] = null;
        } elseif ($request->hasFile('mobile_image')) {
            if ($banner->mobile_image_path && str_starts_with($banner->mobile_image_path, '/uploads/')) {
                $oldMobilePath = public_path(ltrim($banner->mobile_image_path, '/'));
                if (File::exists($oldMobilePath)) {
                    File::delete($oldMobilePath);
                }
            }
            $data['mobile_image_path'] = ImageOptimizerService::compressAndStore($request->file('mobile_image'), 'banners', 800, 1000, 85);
        }

        $banner->update($data);

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated successfully.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->image_path && str_starts_with($banner->image_path, '/uploads/')) {
            $path = public_path(ltrim($banner->image_path, '/'));
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        if ($banner->mobile_image_path && str_starts_with($banner->mobile_image_path, '/uploads/')) {
            $mobilePath = public_path(ltrim($banner->mobile_image_path, '/'));
            if (File::exists($mobilePath)) {
                File::delete($mobilePath);
            }
        }

        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted successfully.');
    }

    public function toggleStatus(Banner $banner)
    {
        $banner->update(['is_active' => !$banner->is_active]);
        return back()->with('success', 'Banner status updated successfully.');
    }
}
