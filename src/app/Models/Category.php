<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // Permite asignación masiva
    protected $fillable = ['name', 'description'];

    // Relación 1:N con productos
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
