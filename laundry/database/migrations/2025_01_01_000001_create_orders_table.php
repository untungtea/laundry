<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('orders', function(Blueprint $table){
            $table->id();
            $table->string('order_code')->unique();
            $table->foreignId('user_id')->constrained();
            $table->enum('service_type',['kg','item']);
            $table->decimal('weight',8,2)->nullable();
            $table->decimal('price',12,2)->default(0);
            $table->enum('status',['pending','processing','ready','delivered','completed','cancelled'])->default('pending');
            $table->enum('payment_status',['unpaid','paid','partial'])->default('unpaid');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('orders'); }
};
