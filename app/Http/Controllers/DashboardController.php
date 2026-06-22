<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index(){
        $stokMenipis = Product::whereColumn('stok', "<=", 'stok_minimum')->get();
        return view('pages.dashboard', compact('stokMenipis'));
    }
}
