<?php
namespace App\View\Composers;

use Illuminate\View\View;
use App\Models\Category;

class CategoriesComposer
{
    public function compose(View $view)
    {
        // Esto inyecta la variable $allCategories en las vistas
        $view->with('allCategories', Category::all());
    }
}