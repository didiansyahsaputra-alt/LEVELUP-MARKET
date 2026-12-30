<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;use App\Models\User;use App\Models\Product;
class DatabaseSeeder extends Seeder {function run():void{
 $admin=User::firstOrCreate(['email'=>'admin@levelup.test'],['name'=>'Super Admin Demo','password'=>'GantiPassword!2026','role'=>'super_admin']);
 $seller=User::firstOrCreate(['email'=>'seller@levelup.test'],['name'=>'Seller Demo','password'=>'GantiPassword!2026','role'=>'seller']);
 Product::firstOrCreate(['title'=>'Akun Mythic - Koleksi Hero'],['user_id'=>$seller->id,'game'=>'Mobile Legends','description'=>'Listing contoh untuk demonstrasi marketplace.','price'=>750000,'rank_label'=>'Mythic']);
}}
