<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;

class DashboardController extends Controller {
    public function index(){
        $totalOrders = Order::count();
        $revenue = Order::sum('price');
        $pending = Order::where('status','pending')->count();
        return view('dashboard.index', compact('totalOrders','revenue','pending'));
    }
}
