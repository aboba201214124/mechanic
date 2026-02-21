<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\CarModel;
use App\Models\Part;
use App\Models\Product;
use App\Models\ProductBrand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use function PHPUnit\Framework\isEmpty;

class MainController extends Controller
{
    public function index()
    {
        $brands = Brand::all();
        $parts = Part::where('parent_id', 0)->get();
        return view('index', [
            'brands' => $brands,
            'parts' => $parts
        ]);
    }
    public function catalog() {
        $parts = Part::where('parent_id', 0)->get();
        $products = Product::all();
        return view('catalog', [
            'parts' => $parts,
            'products' => $products,
        ]);
    }
    public function catalogchild(Part $part) {
        $parts = Part::where('parent_id', $part->id)->get();
        $productBrands = ProductBrand::all();
        if($parts->Isempty() == true ) {
            $products = Product::where('part_id', $part->id)->get();
            return view('catalogproduct', [
                'products' => $products,
                'part' => $part,
                'productBrands' => $productBrands
            ]);
        } else {
            return view('catalogpart', [
                'parts' => $parts,
            ]);
        }

    }
    public function products(Part $part) {
        $parts = Part::whereNot('parent_id', 0)->get();
        $products = Product::where('part_id', $part->id)->get();
        return view('products', [
            'parts' => $parts,
            'products' => $products
        ]);
    }
    public function show(Product $product) {
        return view('show', [
            'product' => $product
        ]);
    }
    public function search(Request $request) {
        $products = Product::where('article', $request->article)->get();
        $productBrands = ProductBrand::all();
        return view('catalogproduct', [
            'products' => $products,
            'productBrands' => $productBrands,
        ]);
    }
    public function logout() {
        Auth::logout();
        return redirect('/');
    }
}
