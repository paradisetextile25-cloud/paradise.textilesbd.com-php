<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images'])->latest();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products   = $query->paginate(15)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'category_id'    => ['required', 'exists:categories,id'],
            'description'    => ['nullable', 'string'],
            'price'          => ['required', 'numeric', 'min:0'],
            'sale_price'     => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'sku'            => ['nullable', 'string', 'unique:products,sku'],
            'is_active'      => ['boolean'],
            'is_featured'    => ['boolean'],
            'images.*'       => ['nullable', 'image', 'max:5120'],
        ]);

        $product = Product::create([
            'category_id'    => $validated['category_id'],
            'name'           => $validated['name'],
            'slug'           => Str::slug($validated['name']),
            'description'    => $validated['description'] ?? null,
            'price'          => $validated['price'],
            'sale_price'     => $validated['sale_price'] ?? null,
            'stock_quantity' => $validated['stock_quantity'],
            'sku'            => $validated['sku'] ?? null,
            'is_active'      => $request->boolean('is_active'),
            'is_featured'    => $request->boolean('is_featured'),
        ]);

        $this->handleImageUploads($request, $product);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(int $id)
    {
        $product    = Product::with('images')->findOrFail($id);
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'category_id'    => ['required', 'exists:categories,id'],
            'description'    => ['nullable', 'string'],
            'price'          => ['required', 'numeric', 'min:0'],
            'sale_price'     => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'sku'            => ['nullable', 'string', 'unique:products,sku,' . $id],
            'images.*'       => ['nullable', 'image', 'max:5120'],
        ]);

        $product->update([
            'category_id'    => $validated['category_id'],
            'name'           => $validated['name'],
            'slug'           => Str::slug($validated['name']),
            'description'    => $validated['description'] ?? null,
            'price'          => $validated['price'],
            'sale_price'     => $validated['sale_price'] ?? null,
            'stock_quantity' => $validated['stock_quantity'],
            'sku'            => $validated['sku'] ?? null,
            'is_active'      => $request->boolean('is_active'),
            'is_featured'    => $request->boolean('is_featured'),
        ]);

        $this->handleImageUploads($request, $product);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(int $id)
    {
        $product = Product::findOrFail($id);

        // Delete images from storage
        foreach ($product->images as $image) {
            \Storage::disk('public')->delete($image->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function uploadImage(Request $request, int $id)
    {
        $product = Product::findOrFail($id);
        $request->validate(['image' => ['required', 'image', 'max:5120']]);

        $path = $request->file('image')->store('products', 'public');
        $isPrimary = $product->images()->count() === 0;

        $image = ProductImage::create([
            'product_id' => $product->id,
            'image_path' => $path,
            'is_primary' => $isPrimary,
            'sort_order' => $product->images()->count(),
        ]);

        return response()->json([
            'success' => true,
            'image'   => [
                'id'  => $image->id,
                'url' => asset('storage/' . $path),
            ],
        ]);
    }

    public function deleteImage(int $id, int $imageId)
    {
        $image = ProductImage::where('product_id', $id)->findOrFail($imageId);
        \Storage::disk('public')->delete($image->image_path);
        $image->delete();

        // Set new primary if needed
        $product = Product::find($id);
        if (!$product->images()->where('is_primary', true)->exists()) {
            $product->images()->first()?->update(['is_primary' => true]);
        }

        return response()->json(['success' => true]);
    }

    private function handleImageUploads(Request $request, Product $product): void
    {
        if ($request->hasFile('images')) {
            $isPrimary = $product->images()->count() === 0;
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => $isPrimary && $index === 0,
                    'sort_order' => $product->images()->count() + $index,
                ]);
            }
        }
    }
}
