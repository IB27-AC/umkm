<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    //
     use hasfactory;
    
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $fillable = [*];
}
