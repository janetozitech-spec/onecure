<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class ProductController extends Controller {
    public function index() {
        $pageTitle    = 'Manage Product';
        $products     = Product::paginate(getPaginate());
        $emptyMessage = 'Product not found';
        return view('admin.product.index', compact('pageTitle', 'products', 'emptyMessage'));
    }

    public function active() {
        $pageTitle    = 'Manage Active Product';
        $products     = Product::where('status', 1)->paginate(getPaginate());
        $emptyMessage = 'Product not found';
        return view('admin.product.index', compact('pageTitle', 'products', 'emptyMessage'));
    }

    public function inactive() {
        $pageTitle    = 'Manage Active Product';
        $products     = Product::where('status', 0)->paginate(getPaginate());
        $emptyMessage = 'Product not found';
        return view('admin.product.index', compact('pageTitle', 'products', 'emptyMessage'));
    }

    public function create($id = 0) {
        $product = null;
        if ($id) {
            $pageTitle = "Update Product";
            $product   = Product::findOrFail($id);
        } else {
            $pageTitle = "Create Product";
        }
        return view('admin.product.create', compact('pageTitle', 'product'));
    }

    public function store(Request $request, $id = 0) {
        $imageRequired = $id ? 'nullable' : 'required';
        $request->validate([
            'name'                 => 'required|string',
            'price'                => 'required|numeric|gte:0',
            'bv'                   => 'required|numeric|gte:0',
            'stockiest_commission' => 'required|numeric|gte:0',
            'description'          => 'required',
            'image'                => [$imageRequired, 'image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ]);

        if ($id) {
            $product = Product::findOrFail($id);
            $message = "Product updated successfully";
        } else {
            $product = new Product();
            $message = "Product created successfully";
        }

        if ($request->hasFile('image')) {
            try {
                $old            = $product->image ?: null;
                $productImage   = fileManager()->product();
                $product->image = fileUploader($request->image, $productImage->path, $productImage->size, $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Image could not be uploaded.'];
                return back()->withNotify($notify);
            }
        }

        $product->name                 = $request->name;
        $product->price                = $request->price;
        $product->bv                   = $request->bv;
        $product->stockiest_commission = $request->stockiest_commission;
        $product->description          = $request->description;
        $product->save();

        $notify[] = ['success', $message];
        return back()->withNotify($notify);
    }

    public function status($id) {
        $product         = Product::findOrFail($id);
        $product->status = $product->status == 1 ? 0 : 1;
        $product->save();

        $notify[] = ['success', "Status updated successfully"];

        return back()->withNotify($notify);
    }
}
