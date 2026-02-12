<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Models\SubCategory;
use App\Models\Company;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class DatalistController extends Controller
{
    //cataegory data for api retrive data
    public function data()
    {
        try {
            $categories = ProductCategory::with('subCategories')
                ->orderBy('id', 'desc')
                ->get();

            $response = $categories->map(function ($category) {
                return [
                    'id'          => $category->id,
                    'name'        => ucwords($category->name),
                    'code'        => $category->code,
                    'image'       => $category->image
                        ? asset('product/category/' . $category->image)
                        : null,
                    'is_active'   => (bool) $category->is_active,
                    'description' => $category->description,
                    'created_at' => $category->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $category->updated_at->format('Y-m-d H:i:s'),

                    // 👇 SUB CATEGORIES
                    'sub_categories' => $category->subCategories->map(function ($sub) {
                        return [
                            'id'          => $sub->id,
                            'name'        => ucwords($sub->name),
                            'code'        => $sub->code,
                            'image'       => $sub->image
                                ? asset('product/sub-category/' . $sub->image)
                                : null,
                            'is_active'   => (bool) $sub->is_active,
                            'description' => $sub->description,
                            'created_at' => $sub->created_at->format('Y-m-d H:i:s'),
                            'updated_at' => $sub->updated_at->format('Y-m-d H:i:s'),
                        ];
                    })
                ];
            });

            return response()->json([
                'success' => true,
                'data'    => $response
            ], 200);
        } catch (\Exception $e) {
            Log::error('Category data error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Internal server error'
            ], 500);
        }
    }

    // GET all companies
    public function companydata()
    {
        try {
            $companies = Company::orderBy('id', 'desc')->get();

            $response = $companies->map(function ($company) {
                return [
                    'id' => $company->id,
                    'name' => $company->name,
                    'image' => $company->image ? asset('company/' . $company->image) : null,
                    'is_active' => (bool)$company->is_active,
                    'description' => $company->description,
                    'created_at' => $company->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $company->updated_at->format('Y-m-d H:i:s'),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $response,
                'count' => $companies->count()
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch companies',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    // GET all subcategories
    public function subcategorydata()
    {
        try {
            $sub_categories = SubCategory::orderBy('id', 'desc')->get();

            $response = $sub_categories->map(function ($company) {
                return [
                    'id' => $company->id,
                    'name' => $company->name,
                    'image' => $company->image ? asset('sub-category/' . $company->image) : null,
                    'is_active' => (bool)$company->is_active,
                    'description' => $company->description,
                    'created_at' => $company->created_at->format('Y-m-d H:i:s'),
                    'updated_at' => $company->updated_at->format('Y-m-d H:i:s'),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $response,
                'count' => $sub_categories->count()
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch sub_categories',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    // ✅ All products list with images
    public function getProduct()
    {
        $products = Product::with([
            'images',
            'company',
            'category',
            'subCategory',
            'saltComposition',
            'power',
            'unit'
        ])->get();

        return response()->json([
            'success' => true,
            'data' => $products->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'generic_name' => $product->generic_name,

                    // ✅ ID + Name format
                    'company' => $product->company ? [
                        'id' => $product->company->id,
                        'name' => $product->company->name,
                    ] : 'NA',

                    'category' => $product->category ? [
                        'id' => $product->category->id,
                        'name' => $product->category->name,
                    ] : 'NA',

                    'sub_category' => $product->subCategory ? [
                        'id' => $product->subCategory->id,
                        'name' => $product->subCategory->name,
                    ] : 'NA',

                    'salt_composition' => $product->saltComposition ? [
                        'id' => $product->saltComposition->id,
                        'name' => $product->saltComposition->name,
                    ] : 'NA',

                    'power' => $product->power ? [
                        'id' => $product->power->id,
                        'name' => $product->power->name,
                    ] : 'NA',

                    'unit' => $product->unit ? [
                        'id' => $product->unit->id,
                        'name' => $product->unit->name,
                    ] : 'NA',

                    // ✅ Other fields
                    'hsn_code' => $product->hsn_code ?? 'NA',
                    'gst_percentage' => $product->gst_percentage ?? 'NA',
                    'description' => $product->description ?? 'NA',
                    'side_effects' => $product->side_effects ?? 'NA',
                    'storage_instructions' => $product->storage_instructions ?? 'NA',
                    'is_prescription_required' => $product->is_prescription_required ?? 'NA',
                    'is_active' => $product->is_active ?? 'NA',
                    'attributes' => $product->attributes ?? 'NA',

                    // ✅ Images
                    'images' => $product->images->map(function ($img) {
                        return asset('uploads/products/' . $img->images);
                    }),
                ];
            })
        ], 200);
    }

    // ✅ Single product by ID with images
   public function show($id)
{
    $product = Product::with([
        'images',
        'company',
        'category',
        'subCategory',
        'saltComposition',
        'power',
        'unit'
    ])->find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => [
            'id' => $product->id,
            'name' => $product->name,
            'generic_name' => $product->generic_name,

            // ✅ ID + Name
            'company' => $product->company ? [
                'id' => $product->company->id,
                'name' => $product->company->name,
            ] : null,

            'category' => $product->category ? [
                'id' => $product->category->id,
                'name' => $product->category->name,
            ] : null,

            'sub_category' => $product->subCategory ? [
                'id' => $product->subCategory->id,
                'name' => $product->subCategory->name,
            ] : null,

            'salt_composition' => $product->saltComposition ? [
                'id' => $product->saltComposition->id,
                'name' => $product->saltComposition->name,
            ] : null,

            'power' => $product->power ? [
                'id' => $product->power->id,
                'name' => $product->power->name,
            ] : null,

            'unit' => $product->unit ? [
                'id' => $product->unit->id,
                'name' => $product->unit->name,
            ] : null,

            // ✅ Other fields with defaults
            'hsn_code' => $product->hsn_code ?? 'NA',
            'gst_percentage' => $product->gst_percentage ?? 0,
            'description' => $product->description ?? '',
            'side_effects' => $product->side_effects ?? '',
            'storage_instructions' => $product->storage_instructions ?? '',
            'is_prescription_required' => (bool) $product->is_prescription_required,
            'is_active' => (bool) $product->is_active,
            'attributes' => $product->attributes ?? [],

            // ✅ Images
            'images' => $product->images->map(function ($img) {
                return asset('uploads/products/' . $img->images);
            }),
        ]
    ], 200);
}
  
  public function latestProducts(Request $request)
{
    $limit = $request->query('limit', 10); // default 10

    $products = Product::with([
        'category',
        'subCategory',
        'company',
        'saltComposition',
        'power',
        'unit',
        'activeVendorProducts'
    ])
    ->active()
    ->latest()
    ->take($limit)
    ->get();

    return response()->json([
        'status' => true,
        'count' => $products->count(),
        'data' => $products
    ]);
}

  
  public function searchProducts(Request $request)
{
    $query = Product::with([
        'category',
        'subCategory',
        'company',
        'saltComposition',
        'power',
        'unit',
        'activeVendorProducts'
    ])->active();

    if ($request->filled('q')) {

        $search = trim($request->q);

        $query->where(function ($q) use ($search) {

            // Search inside product table
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('generic_name', 'LIKE', "%{$search}%")

              // Search inside category
              ->orWhereHas('category', function ($sub) use ($search) {
                  $sub->where('name', 'LIKE', "%{$search}%");
              })

              // Subcategory
              ->orWhereHas('subCategory', function ($sub) use ($search) {
                  $sub->where('name', 'LIKE', "%{$search}%");
              })

              // Company
              ->orWhereHas('company', function ($sub) use ($search) {
                  $sub->where('name', 'LIKE', "%{$search}%");
              })

              // Salt
              ->orWhereHas('saltComposition', function ($sub) use ($search) {
                  $sub->where('name', 'LIKE', "%{$search}%");
              })

              // Power
              ->orWhereHas('power', function ($sub) use ($search) {
                  $sub->where('name', 'LIKE', "%{$search}%");
              })

              // Unit
              ->orWhereHas('unit', function ($sub) use ($search) {
                  $sub->where('name', 'LIKE', "%{$search}%");
              });
        });
    }

    $limit = $request->query('limit', 20);

    $products = $query->paginate($limit);

    return response()->json([
        'status' => true,
        'data' => $products
    ]);
}

  
  public function suggestions(Request $request)
{
    $search = $request->query('q');

    // If user typed something
    if ($search) {

        $products = Product::active()
            ->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                      ->orWhere('generic_name', 'LIKE', "%{$search}%");
            })
            ->select('id', 'name', 'generic_name')
            ->limit(8)
            ->get();

        return response()->json([
            'type' => 'search_suggestions',
            'data' => $products
        ]);
    }

    // If search box is empty → show popular searches
$popular = Product::active()
    ->withCount('vendorProducts')
    ->orderByDesc('vendor_products_count')
    ->limit(8)
    ->get(['id', 'name', 'generic_name']);


    return response()->json([
        'type' => 'popular_searches',
        'data' => $popular
    ]);
}

  
  
  

}
