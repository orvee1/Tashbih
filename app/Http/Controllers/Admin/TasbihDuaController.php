<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TasbihCategory;
use App\Models\TasbihDua;
use Illuminate\Http\Request;

class TasbihDuaController extends Controller
{
    public function index(Request $request)
    {
        $categories = TasbihCategory::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $query = TasbihDua::with('category')
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($request->filled('category_id')) {
            $query->where('tasbih_category_id', $request->category_id);
        }

        $duas = $query->paginate(20);

        return view('admin.duas.index', compact('duas', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tasbih_category_id' => ['required', 'exists:tasbih_categories,id'],
            'title_dua'          => ['required', 'string', 'max:255'],
            'target_count'       => ['nullable', 'integer', 'min:0'],
            'fajilot'            => ['nullable', 'string'],
            'arabic_dua'         => ['required', 'string'],
            'bangla_translation' => ['nullable', 'string'],
            'reference'          => ['nullable', 'string', 'max:255'],
            'sort_order'         => ['nullable', 'integer', 'min:0'],
            'is_active'          => ['nullable', 'boolean'],
        ]);

        $data['target_count'] = $data['target_count'] ?? 1;
        $data['sort_order']   = $data['sort_order'] ?? 0;
        $data['is_active']    = $request->boolean('is_active');

        TasbihDua::create($data);

        return redirect()
            ->route('admin.duas.index', ['category_id' => $data['tasbih_category_id']])
            ->with('success', 'Dua created successfully.');
    }

    public function update(Request $request, TasbihDua $dua)
    {
        $data = $request->validate([
            'tasbih_category_id' => ['required', 'exists:tasbih_categories,id'],
            'title_dua'          => ['required', 'string', 'max:255'],
            'target_count'       => ['nullable', 'integer', 'min:0'],
            'fajilot'            => ['nullable', 'string'],
            'arabic_dua'         => ['required', 'string'],
            'bangla_translation' => ['nullable', 'string'],
            'reference'          => ['nullable', 'string', 'max:255'],
            'sort_order'         => ['nullable', 'integer', 'min:0'],
            'is_active'          => ['nullable', 'boolean'],
        ]);

        $data['target_count'] = $data['target_count'] ?? 1;
        $data['sort_order']   = $data['sort_order'] ?? 0;
        $data['is_active']    = $request->boolean('is_active');

        $dua->update($data);

        return redirect()
            ->route('admin.duas.index', ['category_id' => $data['tasbih_category_id']])
            ->with('success', 'Dua updated successfully.');
    }

    public function destroy(TasbihDua $dua)
    {
        $dua->delete();

        return redirect()
            ->route('admin.duas.index')
            ->with('success', 'Dua deleted successfully.');
    }
}
