<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {function up():void{Schema::create('orders',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->constrained()->restrictOnDelete();$t->decimal('amount',12,2);$t->string('status')->default('menunggu_verifikasi');$t->string('reference',30)->unique();$t->timestamps();});}function down():void{Schema::dropIfExists('orders');}};
