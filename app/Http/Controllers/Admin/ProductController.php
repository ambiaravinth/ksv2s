<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products', [
            'products' => Product::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->paginate(15)
                ->withQueryString(),
            'activeProductCount' => Product::query()->where('is_active', true)->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), [], ['color' => 'category']);

        if ($validator->fails()) {
            return redirect()
                ->route('admin.products')
                ->withErrors($validator, 'createProduct')
                ->withInput($this->productInput($request));
        }

        $data = $validator->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['image_path'] = $image instanceof UploadedFile ? $this->storeImage($image) : null;

        Product::create($data);

        return redirect()->route('admin.products')->with('status', 'Product added to the catalog.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validator = Validator::make($request->all(), $this->rules(), [], ['color' => 'category']);
        $errorBag = 'product-'.$product->id;

        if ($validator->fails()) {
            return redirect()
                ->route('admin.products')
                ->withErrors($validator, $errorBag)
                ->withInput(['product' => [$product->id => $this->productInput($request)]]);
        }

        $data = $validator->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $oldImagePath = $product->image_path;
        $newImagePath = $image instanceof UploadedFile ? $this->storeImage($image) : $oldImagePath;

        $product->fill($data);
        $product->image_path = $newImagePath;
        $product->saveOrFail();

        if ($newImagePath !== $oldImagePath) {
            $this->deleteUploadedImage($oldImagePath);
        }

        return redirect()->route('admin.products')->with('status', 'Product details updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $imagePath = $product->image_path;
        $product->delete();
        $this->deleteUploadedImage($imagePath);

        return redirect()->route('admin.products')->with('status', 'Product removed from the catalog.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'brand' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:2000'],
            'pack_size' => ['required', 'string', 'max:40'],
            'price' => ['required', 'numeric', 'min:0.01', 'max:9999999.99'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return list<string>
     */
    private function inputFields(): array
    {
        return ['name', 'brand', 'color', 'description', 'pack_size', 'price', 'sort_order', 'is_active'];
    }

    /**
     * @return array<string, mixed>
     */
    private function productInput(Request $request): array
    {
        $input = $request->only($this->inputFields());
        $input['is_active'] = $request->boolean('is_active');

        return $input;
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->storePublicly('products', 'public');

        if (! \is_string($path)) {
            throw new RuntimeException('The product image could not be saved.');
        }

        return $path;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path !== null && Str::startsWith($path, 'products/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
