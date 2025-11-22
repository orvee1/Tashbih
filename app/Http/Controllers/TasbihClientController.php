<?php
namespace App\Http\Controllers;

use App\Models\TasbihCategory;
use App\Models\TasbihDua;
use App\Models\TasbihStat;

class TasbihClientController extends Controller
{
    public function index()
    {
        TasbihStat::incrementVisits();

        $categories = TasbihCategory::with(['duas' => function ($q) {
            $q->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id');
        }])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('client.home', compact('categories'));
    }

      public function showCategory(string $slug)
    {
        $category = TasbihCategory::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $duas = TasbihDua::where('tasbih_category_id', $category->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('client.category', compact('category', 'duas'));
    }
}
