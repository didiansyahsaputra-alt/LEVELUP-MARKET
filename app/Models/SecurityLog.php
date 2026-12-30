<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SecurityLog extends Model {
 protected $fillable=['user_id','event','ip_address','details'];
 protected function casts():array{return ['details'=>'encrypted'];}
}
