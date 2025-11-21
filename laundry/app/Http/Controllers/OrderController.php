<?php
namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class OrderController extends Controller {
    public function index(){
        $user = Auth::user();
        if($user->role==='customer'){
            $orders = Order::where('user_id',$user->id)->get();
        } else {
            $orders = Order::with('user')->get();
        }
        return view('orders.index', compact('orders'));
    }
    public function create(){ return view('orders.create'); }
    public function store(Request $r){
        $order = Order::create([
            'order_code'=>'LND-'.time(),
            'user_id'=>Auth::id(),
            'service_type'=>$r->service_type,
            'weight'=>$r->weight ?: null,
            'price'=>$r->price,
            'status'=>'pending',
            'payment_status'=>'unpaid'
        ]);
        // send WA notification via service
        app('\App\Services\WhatsappService')->send(Auth::user()->phone, "Pesanan diterima: {$order->order_code}");
        return redirect()->route('orders.index');
    }
    public function show($id){ $order = Order::findOrFail($id); return view('orders.show', compact('order')); }
    public function invoice($id){ $order = Order::with('user')->findOrFail($id); $pdf = PDF::loadView('invoices.order', compact('order')); return $pdf->download('invoice-'.$order->order_code.'.pdf'); }
}
