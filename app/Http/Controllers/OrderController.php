<?php
namespace App\Http\Controllers;
use App\Models\{Product,Order,SecurityLog}; use Illuminate\Http\Request; use Illuminate\Support\Str;
class OrderController extends Controller {
 function index(Request $r){$orders=Order::with('product')->where('user_id',$r->user()->id)->latest()->paginate(10);return view('orders.index',compact('orders'));}
 function store(Request $r,Product $product){
  abort_unless($product->is_active,404);abort_if($product->user_id===$r->user()->id,403);
  $o=Order::create(['user_id'=>$r->user()->id,'product_id'=>$product->id,'amount'=>$product->price,'status'=>'menunggu_verifikasi','reference'=>'LU-'.Str::upper(Str::random(10))]);
  SecurityLog::create(['user_id'=>$r->user()->id,'event'=>'order_created','ip_address'=>$r->ip(),'details'=>'Pesanan '.$o->reference]);
  return redirect()->route('orders.index')->with('success','Pesanan simulasi berhasil dibuat.');
 }
}
