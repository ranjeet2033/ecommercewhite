<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Collection;
use App\Models\Tag;
use App\Models\ProductImage;
use App\Models\ProductQuestion;
use App\Models\Review;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use App\Models\AdminActivityLog;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $section = \App\Support\StoreGender::adminCurrent();

        if ($request->ajax()) {
            $query = Product::with(['category', 'brand'])->select('products.*');

            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }
            $effectiveGender = $request->has('gender') ? $request->gender : ($section !== 'all' ? $section : null);
            if (!empty($effectiveGender) && in_array($effectiveGender, ['men', 'women'], true)) {
                $query->where('gender', $effectiveGender);
            }
            if ($request->filled('status')) {
                $query->where('is_active', $request->status === 'active');
            }
            if ($request->filled('approval')) {
                $query->where('is_approved', $request->approval === 'approved');
            }

            return DataTables::of($query)
                ->addColumn('gender', function($row) {
                    $g = $row->gender === 'women' ? 'Women' : 'Men';
                    $cls = $row->gender === 'women' ? 'bg-danger bg-opacity-75' : 'bg-primary bg-opacity-75';
                    return '<span class="badge ' . $cls . '">' . $g . '</span>';
                })
                ->addColumn('category', function($row) {
                    return $row->category->name ?? '<span class="text-muted">Uncategorized</span>';
                })
                ->addColumn('brand', function($row) {
                    return $row->brand->name ?? '<span class="text-muted">N/A</span>';
                })
                ->addColumn('price', function($row) {
                    return '₹' . number_format($row->price, 2);
                })
                ->addColumn('status', function($row) {
                    $class = $row->is_active ? 'bg-success' : 'bg-secondary';
                    $text = $row->is_active ? 'Active' : 'Inactive';
                    return '<span class="badge ' . $class . '">' . $text . '</span>';
                })
                ->addColumn('approved', function($row) {
                    $class = $row->is_approved ? 'bg-info' : 'bg-warning';
                    $text = $row->is_approved ? 'Approved' : 'Pending';
                    return '<span class="badge ' . $class . '">' . $text . '</span>';
                })
                ->addColumn('action', function($row) {
                    $editBtn = '<a href="' . route('admin.products.edit', $row->id) . '" class="btn btn-sm btn-light me-1 rounded-circle"><i class="fas fa-edit text-warning"></i></a>';
                    $deleteBtn = '<button class="btn btn-sm btn-light rounded-circle delete-product" data-id="' . $row->id . '"><i class="fas fa-trash text-danger"></i></button>';
                    return $editBtn . $deleteBtn;
                })
                ->rawColumns(['gender', 'category', 'brand', 'status', 'approved', 'action'])
                ->make(true);
        }

        $categories = Category::when($section !== 'all', fn($q) => $q->where('gender', $section))->get();
        $prodBase = Product::when($section !== 'all', fn($q) => $q->where('gender', $section));
        $totalProducts = (clone $prodBase)->count();
        $pendingApproval = (clone $prodBase)->where('is_approved', false)->count();
        $activeProducts = (clone $prodBase)->where('is_active', true)->count();
        $selectedGender = $section !== 'all' ? $section : '';
        
        return view('admin.products.index', compact('categories', 'totalProducts', 'pendingApproval', 'activeProducts', 'selectedGender'));
    }

    private function getFormLookups(): array
    {
        $sizeOrder = ['Free Size', 'XS', 'S', 'M', 'L', 'XL', 'XXL'];

        $categories = Category::orderBy('gender')->orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $collections = Collection::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        $knownMaterials = Product::whereNotNull('material')->where('material', '!=', '')
            ->distinct()->pluck('material')
            ->merge(['240 GSM Combed Cotton', 'French Terry', 'Linen Blend', 'Heavy Denim', 'Cargo Ripstop', 'Cotton'])
            ->unique()->values();

        $knownOccasions = Product::whereNotNull('occasion')->where('occasion', '!=', '')
            ->distinct()->pluck('occasion')
            ->merge(['Street', 'Campus', 'Night-Out', 'Party', 'Casual', 'Lounge'])
            ->unique()->values();

        $knownColors = ProductVariant::whereNotNull('color')->where('color', '!=', '')
            ->whereRaw('LOWER(color) != ?', ['default'])
            ->distinct()->pluck('color')
            ->merge(['Black', 'White', 'Charcoal', 'Olive', 'Navy', 'Cherry', 'Blush', 'Sky'])
            ->unique()->values();

        $knownSizes = ProductVariant::whereNotNull('size')->where('size', '!=', '')
            ->distinct()->pluck('size')
            ->merge($sizeOrder)
            ->unique()
            ->sortBy(fn($s) => ($pos = array_search(strtoupper($s), array_map('strtoupper', $sizeOrder), true)) === false ? 99 : $pos)
            ->values();

        $defaultGst = (float) \App\Models\Setting::getVal('tax_rate', 5);
        $defaultDispatch = \App\Models\Setting::getVal('default_dispatch_time', '24 Hours Studio Dispatch');
        $defaultDelivery = \App\Models\Setting::getVal('default_delivery_time', '3-5 Business Days');

        return compact(
            'categories', 'brands', 'collections', 'tags',
            'knownMaterials', 'knownOccasions', 'knownColors', 'knownSizes',
            'defaultGst', 'defaultDispatch', 'defaultDelivery'
        );
    }

    public function create()
    {
        $section = \App\Support\StoreGender::adminCurrent();
        $defaultGender = $section === 'women' ? 'women' : 'men';
        return view('admin.products.create', array_merge($this->getFormLookups(), compact('defaultGender')));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:1000',
            'gender' => 'nullable|in:men,women',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lte:price',
            'cost_price' => 'nullable|numeric|min:0',
            'rating' => 'nullable|numeric|min:1|max:5',
            'reviews_count' => 'nullable|integer|min:0',
            'gst_rate' => 'nullable|numeric|min:0|max:100',
            'sku' => 'nullable|string|unique:products,sku',
            'barcode' => 'nullable|string|max:1000',
            'material' => 'nullable|string|max:2000',
            'occasion' => 'nullable|string|max:2000',
            'summary' => 'nullable|string',
            'general_desc' => 'nullable|string',
            'fabric' => 'nullable|string|max:2000',
            'work' => 'nullable|string|max:2000',
            'size' => 'nullable|string|max:2000',
            'weight' => 'nullable|string|max:2000',
            'blouse' => 'nullable|string|max:2000',
            'lehenga' => 'nullable|string|max:2000',
            'dupatta' => 'nullable|string|max:2000',
            'whats_included' => 'nullable|string|max:2000',
            'dispatch_time' => 'nullable|string|max:2000',
            'delivery_time' => 'nullable|string|max:2000',
            'meta_title' => 'nullable|string|max:1000',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'is_active' => 'boolean',
            'is_approved' => 'boolean',
            'is_featured' => 'boolean',
            'is_trending' => 'boolean',
            'is_new_arrival' => 'boolean',
            'is_best_seller' => 'boolean',
            'collections' => 'nullable|array',
            'collections.*' => 'exists:collections,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'variants' => 'nullable|array',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'name.required' => 'Product name is required.',
            'category_id.required' => 'Please select a valid category.',
            'category_id.exists' => 'The selected category is invalid.',
            'price.required' => 'Base price is required.',
            'price.numeric' => 'Base price must be a valid number.',
            'price.min' => 'Base price must be 0 or greater.',
            'sale_price.lte' => 'Sale price cannot be greater than the Base Price.',
            'sku.unique' => 'This SKU code is already in use by another product.',
            'images.required' => 'Please upload at least one product image.',
            'images.min' => 'Please upload at least one product image.',
            'images.*.image' => 'Uploaded files must be valid images.',
            'images.*.mimes' => 'Allowed image formats are JPEG, PNG, JPG, and WEBP.',
            'images.*.max' => 'Each image size must not exceed 5MB.',
        ]);

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        try {
            DB::transaction(function() use ($request, $slug) {
                $descData = [
                    'general_desc' => $request->input('general_desc'),
                    'fabric' => $request->input('material') ?: $request->input('fabric'),
                    'work' => $request->input('work'),
                    'size' => $request->input('size'),
                    'weight' => $request->input('weight'),
                    'blouse' => $request->input('blouse'),
                    'lehenga' => $request->input('lehenga'),
                    'dupatta' => $request->input('dupatta'),
                    'whats_included' => $request->input('whats_included'),
                    'dispatch_time' => $request->input('dispatch_time'),
                    'delivery_time' => $request->input('delivery_time'),
                ];
                $descriptionJson = json_encode($descData);

                $productData = $request->only([
                    'name', 'category_id', 'brand_id', 'price', 'sale_price',
                    'rating', 'reviews_count', 'material', 'occasion', 'summary',
                    'meta_title', 'meta_description', 'meta_keywords', 'sku', 'barcode'
                ]);

                $product = Product::create(array_merge($productData, [
                    'slug' => $slug,
                    'description' => $descriptionJson,
                    'gender' => $request->input('gender', 'men'),
                    'is_active' => $request->has('is_active'),
                    'is_approved' => $request->has('is_approved'),
                    'is_featured' => $request->has('is_featured'),
                    'is_trending' => $request->has('is_trending'),
                    'is_new_arrival' => $request->has('is_new_arrival'),
                    'is_best_seller' => $request->has('is_best_seller'),
                    'gst_rate' => $request->input('gst_rate', 0),
                ]));

                // Sync tags/collections
                if ($request->has('collections')) {
                    $product->collections()->sync($request->collections);
                }
                if ($request->has('tags')) {
                    $product->tags()->sync($request->tags);
                }

                // Process selected size options & variants
                $sizesToSave = [];
                if ($request->has('selected_sizes')) {
                    $sizesToSave = array_merge($sizesToSave, (array)$request->selected_sizes);
                }
                if ($request->filled('custom_sizes_text')) {
                    $extra = array_map('trim', explode(',', $request->custom_sizes_text));
                    $sizesToSave = array_merge($sizesToSave, array_filter($extra));
                }
                if ($request->has('variants')) {
                    $variantSizes = collect((array) $request->variants)->pluck('size')->filter()->all();
                    $sizesToSave = array_merge($sizesToSave, $variantSizes);
                }
                $sizesToSave = array_map(function($sz) {
                    return strtolower(trim($sz)) === 'free size' ? 'Free Size' : trim($sz);
                }, $sizesToSave);
                $sizesToSave = array_values(array_unique(array_filter($sizesToSave)));

                $explicitVariants = collect((array) $request->variants)
                    ->filter(fn($v) => !empty($v['color']) || !empty($v['size']));

                $coveredSizes = [];
                foreach ($explicitVariants as $variant) {
                    $sz = $variant['size'] ?? null;
                    if ($sz) $coveredSizes[] = strtoupper(trim($sz));
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'color' => $variant['color'] ?? null,
                        'size' => $sz,
                        'fabric' => $variant['fabric'] ?? null,
                        'sku' => !empty($variant['sku']) ? $variant['sku'] : ($product->sku ? ($product->sku . '-' . Str::slug(($variant['color'] ?? '') . '-' . ($sz ?? ''))) : strtoupper(Str::random(8))),
                        'stock' => isset($variant['stock']) ? (int)$variant['stock'] : (int)($request->stock ?? 10),
                        'price' => isset($variant['price']) && $variant['price'] !== '' ? (float)$variant['price'] : $product->price,
                    ]);
                }

                $missingSizes = array_filter($sizesToSave, fn($sz) => !in_array(strtoupper(trim($sz)), $coveredSizes, true));
                foreach ($missingSizes as $sz) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'size' => $sz,
                        'sku' => $product->sku ? ($product->sku . '-' . Str::slug($sz)) : strtoupper(Str::random(8)),
                        'price' => $product->price,
                        'sale_price' => $product->sale_price,
                        'stock' => (int)($request->stock ?? 10),
                    ]);
                }

                if ($explicitVariants->isEmpty() && empty($sizesToSave)) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'sku' => $product->sku ?: strtoupper(Str::random(8)),
                        'size' => 'Free Size',
                        'price' => $product->price,
                        'sale_price' => $product->sale_price,
                        'stock' => (int)($request->stock ?? 10),
                    ]);
                }

                // Handle images upload
                if ($request->hasFile('images')) {
                    $primaryChoice = $request->input('primary_image_choice', 'new_0');
                    $primaryIndex = 0;
                    if (strpos($primaryChoice, 'new_') === 0) {
                        $primaryIndex = (int) substr($primaryChoice, 4);
                    }

                    foreach ($request->file('images') as $index => $file) {
                        $filePath = \App\Services\ImageOptimizerService::compressAndStore($file, 'products', 1600, 2400, 88);
                        ProductImage::create([
                            'product_id' => $product->id,
                            'file_path' => $filePath,
                            'type' => 'image',
                            'is_primary' => $index === $primaryIndex,
                            'sort_order' => $index,
                        ]);
                    }
                }

                // Ensure there is at least one primary image
                if (!$product->images()->where('is_primary', true)->exists()) {
                    $firstImg = $product->images()->first();
                    if ($firstImg) {
                        $firstImg->update(['is_primary' => true]);
                    }
                }

                AdminActivityLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'create_product',
                    'details' => "Created product: {$product->name} (SKU: {$product->sku})",
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Product creation error: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()
                ->withInput()
                ->withErrors(['general' => 'Server Error while saving product: ' . $e->getMessage()]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $product->load(['category', 'brand', 'collections', 'tags', 'variants', 'images', 'questions']);

        $selectedCollections = $product->collections->pluck('id')->toArray();
        $selectedTags = $product->tags->pluck('id')->toArray();

        return view('admin.products.edit', array_merge(
            $this->getFormLookups(),
            compact('product', 'selectedCollections', 'selectedTags')
        ));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:1000',
            'gender' => 'nullable|in:men,women',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lte:price',
            'rating' => 'nullable|numeric|min:1|max:5',
            'reviews_count' => 'nullable|integer|min:0',
            'gst_rate' => 'nullable|numeric|min:0|max:100',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
            'barcode' => 'nullable|string|max:1000',
            'material' => 'nullable|string|max:2000',
            'occasion' => 'nullable|string|max:2000',
            'summary' => 'nullable|string',
            'general_desc' => 'nullable|string',
            'fabric' => 'nullable|string|max:2000',
            'work' => 'nullable|string|max:2000',
            'size' => 'nullable|string|max:2000',
            'weight' => 'nullable|string|max:2000',
            'blouse' => 'nullable|string|max:2000',
            'lehenga' => 'nullable|string|max:2000',
            'dupatta' => 'nullable|string|max:2000',
            'whats_included' => 'nullable|string|max:2000',
            'dispatch_time' => 'nullable|string|max:2000',
            'delivery_time' => 'nullable|string|max:2000',
            'meta_title' => 'nullable|string|max:1000',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'collections' => 'nullable|array',
            'collections.*' => 'exists:collections,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'variants' => 'nullable|array',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'name.required' => 'Product name is required.',
            'category_id.required' => 'Please select a valid category.',
            'category_id.exists' => 'The selected category is invalid.',
            'price.required' => 'Base price is required.',
            'price.numeric' => 'Base price must be a valid number.',
            'price.min' => 'Base price must be 0 or greater.',
            'sale_price.lte' => 'Sale price cannot be greater than the Base Price.',
            'sku.unique' => 'This SKU code is already in use by another product.',
            'images.*.image' => 'Uploaded files must be valid images.',
            'images.*.mimes' => 'Allowed image formats are JPEG, PNG, JPG, and WEBP.',
            'images.*.max' => 'Each image size must not exceed 5MB.',
        ]);

        try {
            DB::transaction(function() use ($request, $product) {
                $descData = [
                    'general_desc' => $request->input('general_desc'),
                    'fabric' => $request->input('material') ?: $request->input('fabric'),
                    'work' => $request->input('work'),
                    'size' => $request->input('size'),
                    'weight' => $request->input('weight'),
                    'blouse' => $request->input('blouse'),
                    'lehenga' => $request->input('lehenga'),
                    'dupatta' => $request->input('dupatta'),
                    'whats_included' => $request->input('whats_included'),
                    'dispatch_time' => $request->input('dispatch_time'),
                    'delivery_time' => $request->input('delivery_time'),
                ];
                $descriptionJson = json_encode($descData);

                $productData = $request->only([
                    'name', 'category_id', 'brand_id', 'price', 'sale_price',
                    'rating', 'reviews_count', 'material', 'occasion', 'summary',
                    'meta_title', 'meta_description', 'meta_keywords', 'sku', 'barcode'
                ]);

                $product->update(array_merge($productData, [
                    'description' => $descriptionJson,
                    'gender' => $request->input('gender', $product->gender ?: 'men'),
                    'is_active' => $request->has('is_active'),
                    'is_approved' => $request->has('is_approved'),
                    'is_featured' => $request->has('is_featured'),
                    'is_trending' => $request->has('is_trending'),
                    'is_new_arrival' => $request->has('is_new_arrival'),
                    'is_best_seller' => $request->has('is_best_seller'),
                    'gst_rate' => $request->input('gst_rate', 0),
                ]));

                // Sync tags/collections
                $product->collections()->sync($request->collections ?? []);
                $product->tags()->sync($request->tags ?? []);

                // Sync selected size options & variants
                $sizesToSave = [];
                if ($request->has('selected_sizes')) {
                    $sizesToSave = array_merge($sizesToSave, (array)$request->selected_sizes);
                }
                if ($request->filled('custom_sizes_text')) {
                    $extra = array_map('trim', explode(',', $request->custom_sizes_text));
                    $sizesToSave = array_merge($sizesToSave, array_filter($extra));
                }
                if ($request->has('variants')) {
                    $variantSizes = collect((array) $request->variants)->pluck('size')->filter()->all();
                    $sizesToSave = array_merge($sizesToSave, $variantSizes);
                }
                $sizesToSave = array_map(function($sz) {
                    return strtolower(trim($sz)) === 'free size' ? 'Free Size' : trim($sz);
                }, $sizesToSave);
                $sizesToSave = array_values(array_unique(array_filter($sizesToSave)));

                if ($request->has('selected_sizes') || $request->filled('custom_sizes_text')) {
                    $product->variants()->whereNotIn('size', $sizesToSave)->delete();

                    foreach ($sizesToSave as $sz) {
                        if (!$product->variants()->where('size', $sz)->exists()) {
                            ProductVariant::create([
                                'product_id' => $product->id,
                                'size' => $sz,
                                'sku' => $product->sku ? ($product->sku . '-' . Str::slug($sz)) : strtoupper(Str::random(8)),
                                'price' => $product->price,
                                'sale_price' => $product->sale_price,
                                'stock' => 10,
                            ]);
                        }
                    }
                }

                // Update variants table if rows passed
                if ($request->has('variants')) {
                    $incomingIds = collect($request->variants)->pluck('id')->filter()->toArray();
                    if (!empty($incomingIds)) {
                        $product->variants()->whereNotIn('id', $incomingIds)->delete();
                    }

                    foreach ($request->variants as $variant) {
                        if (isset($variant['id'])) {
                            ProductVariant::where('id', $variant['id'])->update([
                                'color' => $variant['color'] ?? null,
                                'size' => $variant['size'] ?? null,
                                'fabric' => $variant['fabric'] ?? null,
                                'sku' => !empty($variant['sku']) ? $variant['sku'] : strtoupper(Str::random(8)),
                                'stock' => isset($variant['stock']) ? (int)($variant['stock'] ?? 0) : 10,
                                'price' => isset($variant['price']) ? (float)$variant['price'] : null,
                            ]);
                        } else {
                            if (!empty($variant['color']) || !empty($variant['size'])) {
                                ProductVariant::create([
                                    'product_id' => $product->id,
                                    'color' => $variant['color'] ?? null,
                                    'size' => $variant['size'] ?? null,
                                    'fabric' => $variant['fabric'] ?? null,
                                    'sku' => !empty($variant['sku']) ? $variant['sku'] : strtoupper(Str::random(8)),
                                    'stock' => isset($variant['stock']) ? (int)($variant['stock'] ?? 0) : 10,
                                    'price' => isset($variant['price']) ? (float)$variant['price'] : null,
                                ]);
                            }
                        }
                    }
                }

                $primaryChoice = $request->input('primary_image_choice');

                if ($primaryChoice) {
                    if (strpos($primaryChoice, 'existing_') === 0) {
                        $primaryImageId = (int) substr($primaryChoice, 9);
                        $product->images()->update(['is_primary' => false]);
                        $product->images()->where('id', $primaryImageId)->update(['is_primary' => true]);
                    } elseif (strpos($primaryChoice, 'new_') === 0) {
                        $product->images()->update(['is_primary' => false]);
                    }
                }

                // Handle extra uploaded images
                if ($request->hasFile('images')) {
                    $lastOrder = $product->images()->max('sort_order') ?? 0;
                    $primaryIndex = -1;
                    if ($primaryChoice && strpos($primaryChoice, 'new_') === 0) {
                        $primaryIndex = (int) substr($primaryChoice, 4);
                    }

                    foreach ($request->file('images') as $index => $file) {
                        $filePath = \App\Services\ImageOptimizerService::compressAndStore($file, 'products', 1600, 2400, 88);
                        ProductImage::create([
                            'product_id' => $product->id,
                            'file_path' => $filePath,
                            'type' => 'image',
                            'is_primary' => ($index === $primaryIndex),
                            'sort_order' => ++$lastOrder,
                        ]);
                    }
                }

                // Ensure at least one primary image exists
                if (!$product->images()->where('is_primary', true)->exists()) {
                    $firstImg = $product->images()->first();
                    if ($firstImg) {
                        $firstImg->update(['is_primary' => true]);
                    }
                }

                AdminActivityLog::create([
                    'user_id' => auth()->id(),
                    'action' => 'update_product',
                    'details' => "Updated product: {$product->name} (SKU: {$product->sku})",
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Product update error: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->back()
                ->withInput()
                ->withErrors(['general' => 'Server Error while updating product: ' . $e->getMessage()]);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Request $request, Product $product)
    {
        AdminActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'delete_product',
            'details' => "Deleted product: {$product->name} (SKU: {$product->sku})",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        $product->delete();

        return response()->json(['success' => true, 'message' => 'Product deleted successfully.']);
    }

    // Categories CRUD
    public function categoriesIndex()
    {
        $section = \App\Support\StoreGender::adminCurrent();
        $categories = Category::when($section !== 'all', fn($q) => $q->where('gender', $section))
            ->withCount('products')
            ->orderBy('gender')
            ->orderBy('id')
            ->get();
        $defaultGender = $section === 'women' ? 'women' : 'men';
        return view('admin.products.categories', compact('categories', 'defaultGender'));
    }

    public function categoriesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = \App\Services\ImageOptimizerService::compressAndStore($request->file('image'), 'categories', 800, 800, 85);
        }

        $gender = $request->input('gender', 'men');
        $baseSlug = Str::slug($request->name);
        $slug = Category::where('slug', $baseSlug)->exists() ? ($gender . '-' . $baseSlug) : $baseSlug;

        Category::create([
            'name' => $request->name,
            'slug' => $slug,
            'parent_id' => $request->parent_id,
            'description' => $request->description,
            'gender' => $gender,
            'image' => $imagePath,
            'is_active' => true,
        ]);

        return back()->with('success', 'Category created successfully.');
    }

    public function categoriesUpdate(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
        ]);

        if ($request->parent_id == $category->id) {
            return back()->withErrors(['parent' => 'A category cannot be its own parent.']);
        }

        $gender = $request->input('gender', $category->gender ?: 'men');
        $baseSlug = \Illuminate\Support\Str::slug($request->name);
        $slug = Category::where('slug', $baseSlug)->where('id', '!=', $category->id)->exists() ? ($gender . '-' . $baseSlug) : $baseSlug;

        $data = [
            'name' => $request->name,
            'slug' => $slug,
            'parent_id' => $request->parent_id,
            'description' => $request->description,
            'gender' => $gender,
        ];

        if ($request->hasFile('image')) {
            if ($category->image && file_exists(public_path($category->image))) {
                @unlink(public_path($category->image));
            }
            $data['image'] = \App\Services\ImageOptimizerService::compressAndStore($request->file('image'), 'categories', 800, 800, 85);
        }

        $category->update($data);

        return back()->with('success', 'Category updated successfully.');
    }

    public function categoriesDestroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->withErrors(['category' => 'Cannot delete category with products associated.']);
        }

        $category->delete();
        return back()->with('success', 'Category deleted successfully.');
    }

    // Q&A Approve / Answer
    public function answerQuestion(Request $request, ProductQuestion $question)
    {
        $request->validate([
            'answer_text' => 'required|string',
        ]);

        $question->update([
            'answer_text' => $request->answer_text,
            'replied_by' => auth()->id(),
            'is_approved' => true,
        ]);

        return back()->with('success', 'Question answered and approved successfully.');
    }

    public function approveQuestion(ProductQuestion $question)
    {
        $question->update(['is_approved' => true]);
        return back()->with('success', 'Question approved successfully.');
    }

    public function destroyQuestion(ProductQuestion $question)
    {
        $question->delete();
        return back()->with('success', 'Question deleted successfully.');
    }

    public function destroyImage(ProductImage $image)
    {
        $image->delete();
        return response()->json(['success' => true, 'message' => 'Gallery image deleted successfully.']);
    }
}
