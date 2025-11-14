<?php
namespace App\Http\Controllers;

use App\Models\TasbihCategory;

class TasbihClientController extends Controller
{
    public function index()
    {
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
}
