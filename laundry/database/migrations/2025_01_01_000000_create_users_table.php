<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('users', function(Blueprint $table){
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->nullable();
            $table->string('phone');
            $table->string('password');
            $table->enum('role',['owner','admin','employee','customer'])->default('customer');
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('users'); }
};
