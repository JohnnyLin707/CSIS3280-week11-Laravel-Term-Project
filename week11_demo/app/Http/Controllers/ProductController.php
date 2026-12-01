<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //

    public function index(){
        // get and display all products
        $viewData =[];
        $viewData["title"] = 'Products - CSIS 3280 Online Store Demo';
        $viewData["subtitle"] = 'List of Products - CSIS 3280 Online Store Demo';
        $viewData["products"] = Product::all();
        return view('product.index')->with("viewData",$viewData);
    }

    public function show($id){
        // get and display a specific product
        $product = Product::findOrFail($id);
        $viewData["title"] = $product->getName() . " - CSIS 3280 Online Store Demo";
        $viewData["subtitle"] = $product->getName() . " - CSIS 3280 Online Store Demo";
        $viewData["product"] = $product;
        return view('product.show')->with("viewData",$viewData);
    }

}
