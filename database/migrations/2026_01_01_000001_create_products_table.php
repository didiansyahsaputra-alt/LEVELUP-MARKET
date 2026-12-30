<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {function up():void{Schema::create('products',function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->string('game',80);$t->string('title',120);$t->text('description');$t->decimal('price',12,2);$t->string('rank_label',80)->nullable();$t->longText('private_notes')->nullable();$t->boolean('is_active')->default(true);$t->timestamps();});}function down():void{Schema::dropIfExists('products');}};
