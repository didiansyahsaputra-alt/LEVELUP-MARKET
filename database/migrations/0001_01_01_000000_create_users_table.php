<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {function up():void{Schema::create('users',function(Blueprint $t){$t->id();$t->string('name',80);$t->string('email')->unique();$t->timestamp('email_verified_at')->nullable();$t->string('password');$t->enum('role',['buyer','seller','super_admin'])->default('buyer');$t->rememberToken();$t->timestamps();});}function down():void{Schema::dropIfExists('users');}};
