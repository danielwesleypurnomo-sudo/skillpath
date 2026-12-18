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

            $itemExists = $itemId > 0 && ($isActivity
                ? DB::table('activities')->where('activity_id', $itemId)->exists()
                : DB::table('professions')->where('profession_id', $itemId)->exists());
            if (! $itemExists) {
                return redirect()->route('admin.mappings', ['type' => $type])
                    ->with('flash_danger', ($isActivity ? 'Aktivitas' : 'Profesi') . ' tidak ditemukan.');
            }

            $rawIds = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('skill_ids', [])), fn ($v) => $v > 0)));
            $ids = $rawIds !== []
                ? DB::table('skills')->whereIn('skill_id', $rawIds)->pluck('skill_id')->map(fn ($v) => (int) $v)->all()
                : [];

            if (! $isActivity) {
                foreach ($ids as $sid) {
                    $urlVal = trim((string) $request->input("source_urls.$sid", ''));
                    if ($urlVal !== '' && (
                        ! filter_var($urlVal, FILTER_VALIDATE_URL)
                        || ! in_array(strtolower((string) parse_url($urlVal, PHP_URL_SCHEME)), ['http', 'https'], true)
                    )) {
                        return redirect()->route('admin.mappings', ['type' => $type, 'item_id' => $itemId])
                            ->withInput()
                            ->with('flash_danger', 'URL sumber pemetaan harus menggunakan format http:// atau https:// yang valid.');
                    }
                }
            }

            try {
                DB::transaction(function () use ($isActivity, $itemId, $ids, $request) {
                    if ($isActivity) {
                        DB::table('activity_skill_mapping')->where('activity_id', $itemId)->delete();
                        foreach ($ids as $sid) {
                            DB::table('activity_skill_mapping')->insert(['activity_id' => $itemId, 'skill_id' => $sid]);
                        }
                    } else {
                        $oldRows = [];
                        foreach (DB::table('profession_skills')->where('profession_id', $itemId)->get() as $r) {
                            $oldRows[(int) $r->skill_id] = (array) $r;
                        }
                        DB::table('profession_skills')->where('profession_id', $itemId)->delete();
                        foreach ($ids as $sid) {
                            $prev = $oldRows[$sid] ?? [];
                            $input = fn ($key, $default) => trim((string) ($request->input("$key.$sid") ?? ($prev[$key] ?? $default)));
                            DB::table('profession_skills')->insert([
                                'profession_id' => $itemId,
                                'skill_id' => $sid,
                                'is_core' => 1,
                                'source_name' => mb_substr($input('source_names', 'Kurasi internal SkillPath') ?: 'Kurasi internal SkillPath', 0, 160),
                                'source_url' => mb_substr($input('source_urls', '') ?: '', 0, 500) ?: null,
                                'mapping_method' => mb_substr($input('mapping_methods', 'Kurasi administrator') ?: 'Kurasi administrator', 0, 160),
                                'rationale' => mb_substr($input('rationales', 'Keterampilan ini dicantumkan pada kebutuhan profesi berdasarkan kurasi internal SkillPath.') ?: '', 0, 1000) ?: null,
                            ]);
                        }
                    }
                });
            } catch (Throwable $e) {
                report($e);
                return redirect()->route('admin.mappings', ['type' => $type, 'item_id' => $itemId])
                    ->withInput()
                    ->with('flash_danger', 'Mapping gagal disimpan. Periksa kembali isian yang dimasukkan.');
            }
            \App\Services\AssessmentHelper::clearRequestCache();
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
                foreach (DB::table('profession_skills')->where('profession_id', $itemId)->get() as $r) {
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
