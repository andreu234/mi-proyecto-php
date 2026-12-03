<?php

use App\Models\Recurso;
use Illuminate\Database\Eloquent\Model;
class User extends Model
{
    
public function recursos()
    
{
        
return $this->hasMany(Recurso::class);
    
}
}
