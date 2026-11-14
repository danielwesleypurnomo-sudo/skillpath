<?php
// V3.0.0 M4 — MappingsAdmin: porting dari admin/mappings.php V2.6.6
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class MappingsAdminController extends Controller
{
    public function index(Request $request)
    {
        $type = ((string) $request->input('type', $request->input('post_type', 'profession'))) === 'activity' ? 'activity' : 'profession';
        $isActivity = $type === 'activity';
        $itemId = (int) $request->input('item_id', 0);

        if ($request->isMethod('post')) {
            $type = ((string) $request->input('type', 'profession')) === 'activity' ? 'activity' : 'profession';
            $isActivity = $type === 'activity';
            $itemId = (int) $request->input('item_id', 0);
            $ids = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('skill_ids', [])), fn ($v) => $v > 0)));

            DB::beginTransaction();
            try {
                if ($isActivity) {
                    DB::table('activity_skill_mapping')->where('activity_id', $itemId)->delete();
                    foreach ($ids as $sid) {
                        DB::table('activity_skill_mapping')->insert(['activity_id' => $itemId, 'skill_id' => $sid]);
                    }
                } else {
                    $oldRows = [];
                    foreach (DB::table('profession_skill_sources')->where('profession_id', $itemId)->get() as $r) {
                        $oldRows[(int) $r->skill_id] = (array) $r;
                    }
                    DB::table('profession_skills')->where('profession_id', $itemId)->delete();
                    foreach ($ids as $sid) {
                        DB::table('profession_skills')->insert(['profession_id' => $itemId, 'skill_id' => $sid, 'is_core' => 1]);
                        $prev = $oldRows[$sid] ?? [];
                        $input = fn ($key, $default) => trim((string) ($request->input("$key.$sid") ?? ($prev[$key] ?? $default)));
                        DB::table('profession_skill_sources')->insert([
                            'profession_id' => $itemId,
                            'skill_id' => $sid,
                            'source_name' => $input('source_names', 'Kurasi internal SkillPath') ?: 'Kurasi internal SkillPath',
                            'source_url' => $input('source_urls', '') ?: null,
                            'mapping_method' => $input('mapping_methods', 'Kurasi administrator') ?: 'Kurasi administrator',
                            'rationale' => $input('rationales', 'Keterampilan ini dicantumkan pada kebutuhan profesi berdasarkan kurasi internal SkillPath.') ?: null,
                        ]);
                    }
                }
                DB::commit();
            } catch (Throwable $e) {
                DB::rollBack();
                throw $e;
            }
            return redirect()->route('admin.mappings', ['type' => $type, 'item_id' => $itemId])
                ->with('flash_success', 'Mapping berhasil diperbarui.');
        }

        $items = $isActivity
            ? DB::table('activities')->orderBy('name')->get(['activity_id as id', 'name as label'])
            : DB::table('professions')->orderBy('title')->get(['profession_id as id', 'title as label']);
        $skills = DB::table('skills')->orderBy('name')->get();
        $selected = [];
        $provenance = [];
        if ($itemId) {
            $selected = $isActivity
                ? DB::table('activity_skill_mapping')->where('activity_id', $itemId)->pluck('skill_id')->all()
                : DB::table('profession_skills')->where('profession_id', $itemId)->pluck('skill_id')->all();
            if (! $isActivity) {
                foreach (DB::table('profession_skill_sources')->where('profession_id', $itemId)->get() as $r) {
                    $provenance[(int) $r->skill_id] = $r;
                }
            }
        }

        return view('admin.mappings', [
            'adminSection' => $isActivity ? 'activity_skills' : 'profession_skills',
            'adminUser' => auth()->user(),
            'type' => $type, 'isActivity' => $isActivity, 'itemId' => $itemId,
            'items' => $items, 'skills' => $skills, 'selected' => $selected, 'provenance' => $provenance,
        ]);
    }
}
