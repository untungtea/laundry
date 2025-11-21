<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model {
    protected $fillable = ['order_code','user_id','service_type','weight','price','status','payment_status','note'];
    public function user(){ return $this->belongsTo(User::class); }
}
