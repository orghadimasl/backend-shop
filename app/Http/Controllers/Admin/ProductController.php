<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = $request->q;

        $products = Product::latest()->when($q, function ($query) use ($q) {
            $query->where('name', 'LIKE', '%' . $q . '%');
        })->paginate(10);

        confirmDelete('Delete Product', 'Apakah kamu yakin menghapus ini?');
        return view('admin.product.index', compact('products'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::latest()->get();
        return view('admin.product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image'         => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            'title'         => 'required|unique:products',
            'category_id'   => 'required',
            'weight'        => 'required',
            'description'   => 'required',
            'price'         => 'required',
            'stock'         => 'required',
            'discount'      => 'nullable',
        ]);

        $image = $request->file('image');
        $image->storeAs('product', $image->hashName(), 'public');

        $product = Product::create([
            'image'         => $image->hashName(),
            'title'         => $request->title,
            'category_id'   => $request->category_id,
            'slug'          => Str::slug($request->title, '-'),
            'weight'        => $request->weight,
            'description'   => $request->description,
            'price'         => $request->price,
            'stock'         => $request->stock,
            'discount'      => $request->discount,
        ]);

        if (!$product) {
            Alert::success('Created Failed', 'Produk Gagal Disimpan');
            return redirect()->route('admin.product.index');
        }

        Alert::success('Created Successfully', 'Product Berhasil Disimpan');
        return redirect()->route('admin.product.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::latest()->get();
        return view('admin.product.edit', compact('categories', 'product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'title'          => 'required|unique:products,title,' . $product->id,
            'category_id'    => 'required',
            'description'    => 'required',
            'weight'         => 'required',
            'stock'          => 'required',
            'price'          => 'required',
            'discount'       => 'required',
        ]);

        if ($request->file('image') == '') {

            $product = Product::findOrFail($product->id);
            $product->update([
                'title'          => $request->title,
                'slug'           => Str::slug($request->title, '-'),
                'category_id'    => $request->category_id,
                'description'    => $request->description,
                'weight'         => $request->weight,
                'price'          => $request->price,
                'stock'          => $request->stock,
                'discount'       => $request->discount,
            ]);
        } else {

            Storage::disk('public')->delete('products/' . basename($product->image));

            $image = $request->file('image');
            $image->storeAs('products', $image->hashName(), 'public');

            $product = Product::findOrFail($product->id);
            $product->update([
                'image'          => $image->hashName(),
                'title'          => $request->title,
                'slug'           => Str::slug($request->title, '-'),
                'category_id'    => $request->category_id,
                'description'    => $request->description,
                'weight'         => $request->weight,
                'price'          => $request->price,
                'stock'          => $request->stock,
                'discount'       => $request->discount,
            ]);
        }

        if (!$product) {
            Alert::error('Updated Failed', 'Data Gagal Diupdate!');
            return redirect()->route('admin.product.index');
        }

        Alert::success('Updated Successfully', 'Data Berhasil Diupdate!');
        return redirect()->route('admin.product.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if (!$product) {
            Alert::error('Delete Failed', 'Produk gagal dihapus');
            return redirect()->route('admin.product.index');
        }
        Storage::disk('public')->delete('product/' . basename($product->image));
        $product->delete();

        Alert::success('Deleted Succesfully', 'Produk berhasil di hapus');
        return redirect()->route('admin.product.index');
    }
}
