<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\CustomDesignRequest;
use App\Models\Customer;
use App\Models\BridalPackage;
use App\Support\StoreGender;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    private function applyFilters($query, Request $request)
    {
        if ($request->filled('types') && is_array($request->types)) {
            $query->where(function ($q) use ($request) {
                foreach ($request->types as $type) {
                    $q->orWhere('name', 'like', '%' . $type . '%')
                      ->orWhere('description', 'like', '%' . $type . '%');
                }
            });
        }

        if ($request->filled('occasions') && is_array($request->occasions)) {
            $query->where(function ($q) use ($request) {
                foreach ($request->occasions as $occ) {
                    $q->orWhere('description', 'like', '%' . $occ . '%')
                      ->orWhere('name', 'like', '%' . $occ . '%')
                      ->orWhere('occasion', 'like', '%' . $occ . '%');
                }
            });
        }

        if ($request->filled('colors') && is_array($request->colors)) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('variants', function ($qv) use ($request) {
                    $qv->whereIn('color', $request->colors);
                });
                foreach ($request->colors as $col) {
                    $q->orWhere('name', 'like', '%' . $col . '%')
                      ->orWhere('description', 'like', '%' . $col . '%');
                }
            });
        }

        if ($request->filled('fabrics') && is_array($request->fabrics)) {
            $query->where(function ($q) use ($request) {
                $q->whereIn('material', $request->fabrics)
                  ->orWhereHas('variants', function ($qv) use ($request) {
                      $qv->whereIn('fabric', $request->fabrics);
                  });
                foreach ($request->fabrics as $fab) {
                    $q->orWhere('name', 'like', '%' . $fab . '%')
                      ->orWhere('description', 'like', '%' . $fab . '%');
                }
            });
        }

        if ($request->filled('sizes') && is_array($request->sizes)) {
            $query->whereHas('variants', function ($q) use ($request) {
                $q->whereIn('size', $request->sizes);
            });
        }

        if ($request->filled('price')) {
            $priceRange = $request->price;
            if ($priceRange === 'under_1000') {
                $query->where('price', '<', 1000);
            } elseif ($priceRange === '1000_2000') {
                $query->whereBetween('price', [1000, 2000]);
            } elseif ($priceRange === '2000_3500') {
                $query->whereBetween('price', [2000, 3500]);
            } elseif ($priceRange === 'above_3500') {
                $query->where('price', '>', 3500);
            } elseif ($priceRange === 'under_5000') {
                $query->where('price', '<', 5000);
            } elseif ($priceRange === '5000_15000') {
                $query->whereBetween('price', [5000, 15000]);
            } elseif ($priceRange === 'above_15000') {
                $query->where('price', '>', 15000);
            }
        }

        if ($request->filled('sort_by')) {
            $sortBy = $request->sort_by;
            if ($sortBy === 'price_low_high') {
                $query->orderBy('price', 'asc');
            } elseif ($sortBy === 'price_high_low') {
                $query->orderBy('price', 'desc');
            } elseif ($sortBy === 'newest') {
                $query->orderByDesc('is_new_arrival')->orderBy('updated_at', 'desc')->orderBy('id', 'desc');
            } elseif ($sortBy === 'popular') {
                $query->orderByDesc('is_trending')->orderByDesc('is_best_seller')->orderBy('updated_at', 'desc');
            }
        } else {
            $query->orderBy('updated_at', 'desc')->orderBy('id', 'desc');
        }

        return $query;
    }

    private function getDynamicFilterOptions(): array
    {
        $gender = StoreGender::current();
        $sizeOrder = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        $sizes = \App\Models\ProductVariant::whereHas('product', fn($q) => $q->where('is_active', true)->where('gender', $gender))
            ->pluck('size')->filter()->unique()
            ->sortBy(fn($s) => ($pos = array_search(strtoupper($s), $sizeOrder, true)) === false ? 99 : $pos)
            ->values();
        if ($sizes->isEmpty()) {
            $sizes = collect($sizeOrder);
        }

        $fabrics = Product::where('is_active', true)->forGender($gender)->whereNotNull('material')->pluck('material')->filter()->unique()->values();
        if ($fabrics->isEmpty()) {
            $fabrics = collect(['Cotton', 'French Terry', 'Linen', 'Denim', 'Ripstop']);
        }

        $occasions = Product::where('is_active', true)->forGender($gender)->whereNotNull('occasion')->pluck('occasion')->filter()->unique()->values();
        if ($occasions->isEmpty()) {
            $occasions = collect(['Street', 'Campus', 'Party', 'Casual']);
        }

        $colors = \App\Models\ProductVariant::whereHas('product', fn($q) => $q->where('is_active', true)->where('gender', $gender))
            ->pluck('color')->filter(fn($c) => !empty($c) && strtolower($c) !== 'default')->unique()->values();
        if ($colors->isEmpty()) {
            $colors = collect(['Black', 'White', 'Charcoal', 'Navy', 'Olive']);
        }

        $filterCategories = Category::where('is_active', true)->forGender($gender)->orderBy('id', 'asc')->get();

        return compact('sizes', 'fabrics', 'occasions', 'colors', 'filterCategories');
    }

    private function paginateProductsResponse($query, Request $request, array $extraViewData = [])
    {
        $products = $query->paginate(8)->withQueryString();

        if ($request->ajax() || $request->boolean('ajax') || $request->wantsJson()) {
            $html = '';
            foreach ($products as $product) {
                $html .= view('partials.product_card', compact('product'))->render();
            }

            return response()->json([
                'html' => $html,
                'has_more' => $products->hasMorePages(),
                'next_page' => $products->currentPage() + 1,
            ]);
        }

        return view('product', array_merge(compact('products'), $extraViewData, $this->getDynamicFilterOptions()));
    }

    private function loadCategoryProducts(string $slug, Request $request)
    {
        $gender = StoreGender::current();
        $womenSlugMap = [
            'oversized-tees' => 'women-oversized-tees',
            'shirts' => 'women-tops-shirts',
            'hoodies' => 'women-hoodies',
            'cargos' => 'women-cargos',
        ];
        $targetSlug = ($gender === 'women' && isset($womenSlugMap[$slug])) ? $womenSlugMap[$slug] : $slug;

        $category = Category::where('slug', $targetSlug)->forGender($gender)->first()
            ?: Category::where('is_active', true)->forGender($gender)->where('slug', 'like', '%' . $slug . '%')->first()
            ?: Category::where('slug', $targetSlug)->first();

        if (!$category) {
            $emptyQuery = Product::whereRaw('1 = 0');
            return $this->paginateProductsResponse($emptyQuery, $request, compact('category'));
        }

        $query = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->where('is_approved', true)
            ->forGender($gender)
            ->with(['images', 'variants', 'category']);
        $query = $this->applyFilters($query, $request);

        return $this->paginateProductsResponse($query, $request, compact('category'));
    }

    public function oversizedTees(Request $request)
    {
        return $this->loadCategoryProducts('oversized-tees', $request);
    }

    public function shirts(Request $request)
    {
        return $this->loadCategoryProducts('shirts', $request);
    }

    public function hoodies(Request $request)
    {
        return $this->loadCategoryProducts('hoodies', $request);
    }

    public function cargos(Request $request)
    {
        return $this->loadCategoryProducts('cargos', $request);
    }

    public function shop(Request $request)
    {
        $gender = StoreGender::current();
        $query = Product::where('is_active', true)->where('is_approved', true)->forGender($gender)->with(['images', 'variants', 'category']);
        $query = $this->applyFilters($query, $request);

        $searchQuery = $request->filled('sizes')
            ? StoreGender::label($gender) . ' · Size ' . implode(', ', (array) $request->sizes)
            : StoreGender::label($gender) . ' Gen-Z Drops';

        return $this->paginateProductsResponse($query, $request, compact('searchQuery'));
    }

    public function search(Request $request)
    {
        $searchQuery = trim((string) $request->input('q', ''));
        if ($searchQuery === '') {
            return redirect()->route('home');
        }

        $gender = StoreGender::current();
        $query = Product::where('is_active', true)
            ->where('is_approved', true)
            ->forGender($gender)
            ->where(function ($q) use ($searchQuery) {
                $like = '%' . $searchQuery . '%';
                $q->where('name', 'like', $like)
                  ->orWhere('summary', 'like', $like)
                  ->orWhere('description', 'like', $like)
                  ->orWhere('sku', 'like', $like)
                  ->orWhere('material', 'like', $like)
                  ->orWhere('occasion', 'like', $like)
                  ->orWhereHas('category', function ($qc) use ($like) {
                      $qc->where('name', 'like', $like);
                  })
                  ->orWhereHas('brand', function ($qb) use ($like) {
                      $qb->where('name', 'like', $like);
                  })
                  ->orWhereHas('variants', function ($qv) use ($like) {
                      $qv->where('sku', 'like', $like)
                         ->orWhere('color', 'like', $like)
                         ->orWhere('fabric', 'like', $like);
                  });
            })
            ->with(['images', 'variants', 'category']);

        $query = $this->applyFilters($query, $request);

        return $this->paginateProductsResponse($query, $request, compact('searchQuery'));
    }

    public function categoryBySlug($slug, Request $request)
    {
        $gender = StoreGender::current();
        $category = Category::where('slug', $slug)->first()
            ?: Category::whereRaw('LOWER(slug) = ?', [strtolower($slug)])->first();

        if (!$category) {
            abort(404);
        }

        if ($category->gender && $category->gender !== $gender) {
            StoreGender::set($category->gender);
            \Illuminate\Support\Facades\View::share('currentGender', $category->gender);
            $gender = $category->gender;
        }

        $query = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->where('is_approved', true)
            ->forGender($gender)
            ->with(['images', 'variants', 'category']);
        $query = $this->applyFilters($query, $request);

        return $this->paginateProductsResponse($query, $request, compact('category'));
    }

    public function showProduct($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->where('is_approved', true)
            ->with(['images', 'category', 'brand', 'variants', 'reviews.customer', 'questions' => function ($q) {
                $q->where('is_approved', true)->with('customer')->orderBy('created_at', 'desc');
            }])
            ->firstOrFail();

        if ($product->gender && $product->gender !== StoreGender::current()) {
            StoreGender::set($product->gender);
            \Illuminate\Support\Facades\View::share('currentGender', $product->gender);
        }

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('gender', $product->gender ?? StoreGender::current())
            ->where('is_active', true)
            ->where('is_approved', true)
            ->with(['images', 'variants', 'category'])
            ->limit(4)
            ->get();

        return view('product-details', compact('product', 'relatedProducts'));
    }

    public function submitQuestion(Request $request, $id)
    {
        $request->validate([
            'question_text' => 'required|string|max:1000',
        ]);

        if (!Auth::check()) {
            return back()->withErrors(['question_text' => 'Please log in to ask a question.']);
        }

        $customer = Auth::user()->customer;
        if (!$customer) {
            $names = explode(' ', Auth::user()->name, 2);
            $customer = Customer::create([
                'user_id' => Auth::user()->id,
                'first_name' => $names[0] ?? 'User',
                'last_name' => $names[1] ?? 'Customer',
                'email' => Auth::user()->email,
                'status' => 'active'
            ]);
        }

        \App\Models\ProductQuestion::create([
            'product_id' => $id,
            'customer_id' => $customer->id,
            'question_text' => $request->question_text,
            'is_approved' => false,
        ]);

        return back()->with('success', 'Your question has been submitted! It will appear once approved.');
    }

    public function customDrip()
    {
        return view('custom-drip');
    }

    public function submitCustomDrip(Request $request)
    {
        $request->validate([
            'fabric_preference' => ['nullable', 'string', 'max:255'],
            'budget_range' => ['nullable', 'string', 'max:255'],
            'design_details' => ['required', 'string', 'max:5000'],
            'design_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'guest_name' => ['required_if:is_guest,1', 'nullable', 'string', 'max:255'],
            'guest_email' => ['required_if:is_guest,1', 'nullable', 'email', 'max:255'],
            'guest_phone' => ['required_if:is_guest,1', 'nullable', 'string', 'max:20'],
        ]);

        if (Auth::check()) {
            $user = Auth::user();
            if (!$user->customer) {
                $names = explode(' ', $user->name, 2);
                $customer = Customer::create([
                    'user_id' => $user->id,
                    'first_name' => $names[0] ?? 'User',
                    'last_name' => $names[1] ?? 'Customer',
                    'email' => $user->email,
                    'status' => 'active'
                ]);
            } else {
                $customer = $user->customer;
            }
            $customerId = $customer->id;
        } else {
            $email = $request->guest_email;
            $customer = Customer::where('email', $email)->first();

            if (!$customer) {
                $names = explode(' ', $request->guest_name, 2);
                $customer = Customer::create([
                    'first_name' => $names[0] ?? 'Guest',
                    'last_name' => $names[1] ?? 'Customer',
                    'email' => $email,
                    'phone' => $request->guest_phone,
                    'status' => 'active'
                ]);
            }
            $customerId = $customer->id;
        }

        $imagePath = null;
        if ($request->hasFile('design_image')) {
            $imagePath = \App\Services\ImageOptimizerService::compressAndStore($request->file('design_image'), 'designs', 1200, 1600, 82);
        }

        CustomDesignRequest::create([
            'customer_id' => $customerId,
            'fabric_preference' => $request->fabric_preference,
            'budget_range' => $request->budget_range,
            'design_details' => $request->design_details,
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Your custom streetwear design request has been logged! Our studio team will hit you up with a mockup and quote.');
    }

    public function gallery(Request $request)
    {
        $gender = StoreGender::current();
        $galleriesQuery = \App\Models\Gallery::where('is_active', true)
            ->forGender($gender)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc');

        $galleries = $galleriesQuery->paginate(8)->withQueryString();

        if ($request->ajax() || $request->boolean('ajax') || $request->wantsJson()) {
            $html = view('partials.gallery_items', compact('galleries'))->render();
            return response()->json([
                'html' => $html,
                'has_more' => $galleries->hasMorePages(),
                'next_page' => $galleries->currentPage() + 1,
            ]);
        }

        $galleryCategories = \App\Models\Gallery::where('is_active', true)
            ->forGender($gender)
            ->pluck('category')
            ->filter()
            ->unique()
            ->values();
        $hasGalleryVideos = \App\Models\Gallery::where('is_active', true)
            ->forGender($gender)
            ->where('is_video', true)
            ->exists();

        return view('gallery', compact('galleries', 'galleryCategories', 'hasGalleryVideos'));
    }

    public function dropPacks(Request $request)
    {
        $gender = StoreGender::current();
        $packages = BridalPackage::where('is_active', true)->forGender($gender)->get();
        $featuredDrops = Product::where('is_active', true)
            ->forGender($gender)
            ->with(['images', 'category', 'variants'])
            ->orderByDesc('is_best_seller')
            ->latest()
            ->paginate(4)
            ->withQueryString();

        if ($request->ajax() || $request->boolean('ajax') || $request->wantsJson()) {
            $html = '';
            foreach ($featuredDrops as $product) {
                $html .= view('partials.product_card', compact('product'))->render();
            }
            return response()->json([
                'html' => $html,
                'has_more' => $featuredDrops->hasMorePages(),
                'next_page' => $featuredDrops->currentPage() + 1,
            ]);
        }

        return view('drop-packs', compact('packages', 'featuredDrops'));
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        \App\Models\ContactInquiry::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'unread',
        ]);

        return back()->with('success', 'Yo ' . $request->name . '! Your message is in. Our ' . \App\Support\Brand::name() . ' crew will reply shortly.');
    }

    public function apiProducts(Request $request)
    {
        $gender = StoreGender::current();
        $page = (int) $request->get('page', 1);
        $perPage = min(12, max(4, (int) $request->get('per_page', 8)));

        $query = Product::where('is_active', true)
            ->where('is_approved', true)
            ->forGender($gender)
            ->with(['images', 'variants', 'category']);

        if ($request->get('section') === 'new_arrivals' && (clone $query)->where('is_new_arrival', true)->exists()) {
            $query->where('is_new_arrival', true);
        }

        $products = $query
            ->latest('updated_at')
            ->latest('id')
            ->paginate($perPage, ['*'], 'page', $page);

        $html = '';
        foreach ($products as $product) {
            $html .= view('partials.product_card', compact('product'))->render();
        }

        return response()->json([
            'html' => $html,
            'has_more' => $products->hasMorePages(),
            'next_page' => $products->currentPage() + 1
        ]);
    }
}
