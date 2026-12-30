<?php
use Illuminate\Database\Migrations\Migration;use Illuminate\Database\Schema\Blueprint;use Illuminate\Support\Facades\Schema;
return new class extends Migration {function up():void{Schema::create('security_logs',function(Blueprint $t){$t->id();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->string('event',80);$t->string('ip_address',45)->nullable();$t->longText('details')->nullable();$t->timestamps();});}function down():void{Schema::dropIfExists('security_logs');}};
