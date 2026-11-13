<?php
// V3.0.0 M1 — CompareController: porting 1:1 dari compare.php V2.6.6
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompareController extends Controller
{
    public function index(Request $request)
    {
        $ids = $request->input('ids', []);
        if (! is_array($ids)) $ids = [];
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), fn ($x) => $x > 0)));
        $valid = count($ids) === 2;
        $professions = []; $competencies = [];
        if ($valid) {
            $professions = DB::table('professions as p')
                ->join('assessment_professions as ap', function ($j) {
                    $j->on('ap.profession_id', '=', 'p.profession_id')->where('ap.is_active', 1);
                })
                ->join('profession_categories as c', 'c.category_id', '=', 'p.category_id')
                ->whereIn('p.profession_id', $ids)->orderBy('p.title')
                ->get(['p.profession_id', 'p.title', 'p.description', 'c.name as category_name']);
            $valid = count($professions) === 2;
            if ($valid) {
                $rows = DB::table('assessment_competencies')
                    ->whereIn('profession_id', $ids)
                    ->orderBy('profession_id')->orderBy('sort_order')
                    ->get(['competency_code', 'profession_id', 'title', 'objective']);
                foreach ($rows as $row) {
                    $competencies[(int) $row->profession_id][] = (array) $row;
                }
            }
        }

        return view('compare', compact('valid', 'professions', 'competencies'))
            ->with('pageTitle', 'Bandingkan Profesi | SkillPath')->with('breadcrumb', 'Jelajahi Profesi');
    }
}
