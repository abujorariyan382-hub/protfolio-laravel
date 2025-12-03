<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientPage extends Model
{
    protected $fillable=[
        'profile_image','description','title','sub_title'
      ];
}
