<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;



class FrontController extends Controller

{
    // Page d'accueil avec la liste des restaurants
    public function home()
    {
        $restaurant = Restaurant::all();
        return view('home',['restaurant' => $restaurant]);
    }
    public function welcome()
    {
        $restaurant = Restaurant::all();
        return view('welcome', ['restaurant' => $restaurant]);
    }
    public function about()
    {
        $restaurant = Restaurant::all();
        return view('about', ['restaurant' => $restaurant]);
    }
    public function contact()
    {
        $restaurant = Restaurant::all();
        return view('contact', ['restaurant' => $restaurant]);
    }
    public function faq()
    {
        $restaurant = Restaurant::all();
        return view('faq', ['restaurant' => $restaurant]);
    }


     public function index()
    {
        $restaurant = Restaurant::all();
        return view('home', ['restaurant' => $restaurant]);
    }
    // Page d'un restaurant avec ses produits
 
    public function showRestaurant($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        return view('show-restaurant', compact('restaurant'));
    }
        public function restaurants($id)
        {
            $restaurant = Restaurant::with('products')->findOrFail($id);
            return view('restaurant', ['restaurant' => $restaurant]);
        }
    // Page du panier
    public function cart()
    {
        return view('cart');
    }

    // Ajouter un produit au panier
    public function addToCart($id)
    {
        // Logique pour ajouter le produit au panier
    }

    // Page de paiement
    public function checkout()
    {
        return view('checkout');
    }

    // Placer une commande
    public function placeOrder(Request $request)
    {
        // Logique pour placer la commande
    }
public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('product', compact('product'));
    }
    
    // Suivi de commande
    public function tracking($id)
    {
        // Logique pour suivre la commande
    }
}