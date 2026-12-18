<?php
// V3.0.0 M1 — SavedProfessionsController + CompareController
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SavedProfessionsController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $q = trim($request->input('q', ''));
        $category = trim($request->input('category', ''));

        $query = DB::table('bookmarked_professions as b')
            ->join('professions as p', 'p.profession_id', '=', 'b.profession_id')
            ->join('assessment_professions as ap', function ($j) {
                $j->on('ap.profession_id', '=', 'p.profession_id')->where('ap.is_active', 1);
            })
            ->join('profession_categories as c', 'c.category_id', '=', 'p.category_id')
            ->where('b.user_id', $userId)
            ->select('p.*', 'c.name as category_name', DB::raw('1 as is_saved'))
            ->orderBy('p.title');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('p.title', 'like', "%{$q}%")->orWhere('p.description', 'like', "%{$q}%");
            });
        }
        if ($category !== '') {
            $query->where('c.name', $category);
        }
        $professions = $query->get();
        $categories = DB::table('profession_categories')->orderBy('name')->pluck('name');

        return view('saved_professions', compact('q', 'category', 'professions', 'categories'))
            ->with('pageTitle', 'SkillPath')->with('breadcrumb', 'Profesi Tersimpan');
    }
}
