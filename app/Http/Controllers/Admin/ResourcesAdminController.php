<?php
// V3.0.0 M4 — ResourcesAdmin: porting dari admin/resources.php V2.6.6
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ResourcesAdminController extends Controller
{
    public function index(Request $request)
    {
        $id = (int) $request->input('id', 0);
        $formMode = $request->has('form') || $id > 0;
        $row = null;

        if ($request->isMethod('post')) {
            $action = (string) $request->input('action', '');

            if ($action === 'delete') {
                $affected = DB::table('reference_resources')->where('resource_id', (int) $request->input('id', 0))->delete();
                return redirect()->route('admin.resources')
                    ->with($affected ? 'flash_success' : 'flash_warning', $affected ? 'Referensi berhasil dihapus.' : 'Referensi tidak ditemukan.');
            }

            if (! in_array($action, ['create', 'update'], true)) {
                abort(400);
            }

            $profession = (int) $request->input('profession_id', 0);
            $title = trim((string) $request->input('title', ''));
            $type = trim((string) $request->input('type', ''));
            $description = trim((string) $request->input('description', ''));
            $url = trim((string) $request->input('url', ''));
            $source = trim((string) $request->input('source', ''));
            $rawSkills = (array) $request->input('skill_ids', []);
            $skillIds = array_values(array_unique(array_filter(array_map('intval', $rawSkills), fn ($v) => $v > 0)));
            $back = ['form' => 1, 'id' => $id ?: null];

            if (! $profession || $title === '' || strlen($title) > 180 || $type === '' || strlen($type) > 100
                || ! filter_var($url, FILTER_VALIDATE_URL)
                || ! in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true)) {
                return redirect()->route('admin.resources', $back)->with('flash_danger', 'Isi profesi, judul, tipe, dan URL http/https yang valid.');
            }
            if (! DB::table('professions')->where('profession_id', $profession)->exists()) {
                return redirect()->route('admin.resources', $back)->with('flash_danger', 'Profesi tidak ditemukan.');
            }
            if ($skillIds) {
                $valid = DB::table('profession_skills')->where('profession_id', $profession)->whereIn('skill_id', $skillIds)->count();
                if ($valid !== count($skillIds)) {
                    return redirect()->route('admin.resources', $back)->with('flash_danger', 'Pilih hanya keterampilan yang terkait dengan profesi.');
                }
            }
            if ($action === 'update' && ! DB::table('reference_resources')->where('resource_id', $id)->exists()) {
                return redirect()->route('admin.resources')->with('flash_danger', 'Sumber tidak ditemukan.');
            }

            DB::beginTransaction();
            try {
                if ($action === 'update') {
                    DB::table('reference_resources')->where('resource_id', $id)->update([
                        'profession_id' => $profession, 'title' => $title, 'type' => $type,
                        'description' => $description ?: null, 'url' => $url, 'source' => $source ?: null,
                    ]);
                } else {
                    $id = DB::table('reference_resources')->insertGetId([
                        'profession_id' => $profession, 'title' => $title, 'type' => $type,
                        'description' => $description ?: null, 'url' => $url, 'source' => $source ?: null,
                    ]);
                }
                DB::table('resource_skills')->where('resource_id', $id)->delete();
                foreach ($skillIds as $sid) {
                    DB::table('resource_skills')->insert(['resource_id' => $id, 'skill_id' => $sid]);
                }
                DB::commit();
            } catch (Throwable $e) {
                if (DB::transactionLevel() > 0) DB::rollBack();
                report($e);
                return redirect()->route('admin.resources', $back)
                    ->with('flash_danger', 'Sumber karier gagal disimpan. Periksa kembali isian dan coba lagi.');
            }
            return redirect()->route('admin.resources', ['form' => 1, 'id' => $id])
                ->with('flash_success', 'Sumber karier dan keterampilan terkait disimpan.');
        }

        if ($formMode) {
            if ($id) {
                $row = DB::table('reference_resources')->where('resource_id', $id)->first();
                if (! $row) {
                    return redirect()->route('admin.resources')->with('flash_warning', 'Sumber tidak ditemukan.');
                }
            }
            $professions = DB::table('professions')->orderBy('title')->get(['profession_id', 'title']);
            $allSkills = DB::table('profession_skills as ps')
                ->join('skills as s', 's.skill_id', '=', 'ps.skill_id')
                ->orderBy('s.name')->get(['ps.profession_id', 's.skill_id', 's.name']);
            $linked = $row
                ? DB::table('resource_skills')->where('resource_id', $id)->pluck('skill_id')->map(fn ($v) => (int) $v)->all()
                : [];
        } else {
            $rows = DB::table('reference_resources as r')
                ->join('professions as p', 'p.profession_id', '=', 'r.profession_id')
                ->selectRaw('r.*, p.title as profession_title,
                    (SELECT COUNT(*) FROM resource_skills rs WHERE rs.resource_id=r.resource_id) AS skill_count')
                ->orderBy('p.title')->orderBy('r.title')
                ->get();
        }

        return view('admin.resources', [
            'adminSection' => 'resources', 'adminUser' => auth()->user(),
            'formMode' => $formMode, 'row' => $row, 'id' => $id,
            'professions' => $professions ?? collect(), 'allSkills' => $allSkills ?? collect(),
            'linked' => $linked ?? [], 'rows' => $rows ?? collect(),
        ]);
    }
}
