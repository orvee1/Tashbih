<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TasbihCategory;
use App\Models\TasbihDua;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCategories = TasbihCategory::count();
        $activeCategories = TasbihCategory::where('is_active', true)->count();
        $totalDuas = TasbihDua::count();
        $activeDuas = TasbihDua::where('is_active', true)->count();

        return view('admin.dashboard.index', compact(
            'totalCategories',
            'activeCategories',
            'totalDuas',
            'activeDuas'
        ));

    }
}
