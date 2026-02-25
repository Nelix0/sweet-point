<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;



class WebController extends Controller
{
    public function index(){
        $cake_wed = DB::table('products')->where('type_id', '=', 2)->where('category_id', '=', 3)->limit(1)->get();
        return view('index', compact('cake_wed'));
    }
    public function desserts(Request $request){
        $query = DB::table('products')->where('type_id', '=',2);

        if($request->category){
            $query->where('category_id', $request->category);
        };

        if($request->price_from){
            $query->where('price','>=', $request->price_from);
        };

        if($request->price_to){
            $query->where('price','<=', $request->price_to);
        };

        if($request->flavor){
            $query->where('flavor_id', $request->flavor);
        };

        $array = $query->get();

        $categoryIds = DB::table('products')->where('type_id', '=',2)->pluck('category_id')->unique();
        $categories = DB::table('category')->whereIn('id', $categoryIds)->get();
        $flavorIds = DB::table('products')->where('type_id', '=',2)->pluck('flavor_id')->unique();
        $flavors = DB::table('flavor')->whereIn('id', $flavorIds)->get();
        return view('desserts', compact('array','categories','flavors','flavorIds'));

    }
    public function cakes(Request $request){
        $query = DB::table('products')->where('type_id', '=',1);

        if($request->category){
            $query->where('category_id', $request->category);
        };

        if($request->price_from){
            $query->where('price','>=', $request->price_from);
        };

        if($request->price_to){
            $query->where('price','<=', $request->price_to);
        };

        if($request->flavor){
            $query->where('flavor_id', $request->flavor);
        };

        $array = $query->get();

        $categoryIds = DB::table('products')->where('type_id', '=',1)->pluck('category_id')->unique();
        $categories = DB::table('category')->whereIn('id', $categoryIds)->get();
        $flavorIds = DB::table('products')->where('type_id', '=',1)->pluck('flavor_id')->unique();
        $flavors = DB::table('flavor')->whereIn('id', $flavorIds)->get();
        return view('cakes', compact('array','categories','flavors','flavorIds'));
    }



    public function addToCart(Request $request)
    {
        DB::table('orders')->insert([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'created_at' => now()
        ]);

        return redirect()->route('cart');
    }


    public function cart()
    {
        $userId = Auth::id();


        $orders = DB::table('orders')->where('user_id', $userId)->orderBy('created_at', 'desc')->get();


        $products = [];
        foreach ($orders as $order) {
            $products[] = DB::table('products')->where('id', $order->product_id)->first();
        }

        return view('cart', compact('products'));
    }


    public function removeFromCart(Request $request)
    {
        DB::table('orders')
            ->where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->delete();

        return redirect()->route('cart');
    }




    public function contacts(){
        return view('contacts');
    }
    public function pastries(Request $request){
        $query = DB::table('products')->where('type_id', '=',3);

        if($request->category){
            $query->where('category_id', $request->category);
        };

        if($request->price_from){
            $query->where('price','>=', $request->price_from);
        };

        if($request->price_to){
            $query->where('price','<=', $request->price_to);
        };

        if($request->flavor){
            $query->where('flavor_id', $request->flavor);
        };

        $array = $query->get();

        $categoryIds = DB::table('products')->where('type_id', '=',3)->pluck('category_id')->unique();
        $categories = DB::table('category')->whereIn('id', $categoryIds)->get();
        $flavorIds = DB::table('products')->where('type_id', '=',3)->pluck('flavor_id')->unique();
        $flavors = DB::table('flavor')->whereIn('id', $flavorIds)->get();
        return view('pastries', compact('array','categories','flavors','flavorIds', 'categoryIds'));
    }
    public function card($id){
        $card = DB :: table('products')->where('id','=', $id)->first();
//        $flavor = DB::table('flavor')->where('product_id','=', $id)->first();
        return view('card', compact('card'));
    }
    public function account(){
        $user = Auth::user();

        $orders = DB::table('orders')
            ->where('user_id', $user->id)->orderBy('created_at', 'desc')->get();


        $products = [];
        foreach ($orders as $order) {
            $product = DB::table('products')->where('id', $order->product_id)->first();
            if ($product) {
                $products[] = $product;
            }

        }

        return view('account', compact('user', 'products'));
    }







//продукты

    public function adminProducts()
{
    $products = DB::table('products')->get();
    return view('admin.products', compact('products'));
}

    public function addProduct(Request $request)
    {
        DB::table('products')->insert([
            'titile' => $request->titile,
            'description' => $request->description,
            'price' => $request->price,
            'img' => $request->img,
            'category_id' => $request->category_id ?? null,
            'flavor_id' => $request->flavor_id ?? null,
            'type_id' => $request->type_id ?? null

        ]);

        return back();
    }

    public function updateProduct(Request $request, $id)
    {
        DB::table('products')->where('id', $id)->update([
            'titile' => $request->titile,
            'price' => $request->price,
            'img' => $request->img
        ]);

        return back();
    }

    public function deleteProduct($id)
    {
        DB::table('products')->where('id', $id)->delete();
        return back();
    }


    // категории

    public function adminCategories()
    {
        $categories = DB::table('category')->get();
        return view('admin.categories', compact('categories'));
    }

    public function addCategory(Request $request)
    {
        DB::table('category')->insert([
            'name' => $request->name
        ]);

        return back();
    }

    public function updateCategory(Request $request, $id)
    {
        DB::table('category')->where('id', $id)->update([
            'name' => $request->name
        ]);

        return back();
    }

    public function deleteCategory($id)
    {
        DB::table('category')->where('id', $id)->delete();
        return back();
    }


//    начинка

    public function adminTastes()
    {
        $tastes = DB::table('flavor')->get();
        return view('admin.tastes', compact('tastes'));
    }

    public function addTaste(Request $request)
    {
        DB::table('flavor')->insert([
            'name' => $request->name
        ]);

        return back();
    }

    public function updateTaste(Request $request, $id)
    {
        DB::table('flavor')->where('id', $id)->update([
            'name' => $request->name
        ]);

        return back();
    }

    public function deleteTaste($id)
    {
        DB::table('flavor')->where('id', $id)->delete();
        return back();
    }


    //обратная связь

    public function adminContacts()
    {
        $contacts = DB::table('contacts')
            ->orderBy('id', 'desc')->get();

        return view('admin.contacts', compact('contacts'));
    }


    public function sendContact(Request $request) {
        DB::table('contacts')->insert([
            'name' => $request->name,
            'number' => $request->number,
            'email' => $request->email,
            'message' => $request->message,

        ]);
        return back();
    }

}
