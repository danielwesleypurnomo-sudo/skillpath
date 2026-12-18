<?php
// V3.0.0 M4 — ProfesiAdmin: porting dari admin/professions.php V2.6.6
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ProfessionsAdminController extends Controller
{
    private function withAdmin(Request $request, array $data = []): array
    {
        $data['adminSection'] = 'professions';
        $data['adminUser'] = auth()->user();
        return $data;
    }

    public function index(Request $request)
    {
        $id = (int) $request->input('id', 0);
        $formMode = $request->has('form') || $id > 0;
        $row = null;

        if ($request->isMethod('post')) {
            $action = (string) $request->input('action', '');

            if ($action === 'delete') {
                $deleteId = (int) $request->input('id', 0);
                $hasAssessmentData = DB::table('assessment_competencies')->where('profession_id', $deleteId)->exists()
                    || DB::table('assessment_attempts')->where('profession_id', $deleteId)->exists();
                if ($hasAssessmentData) {
                    return redirect()->route('admin.professions')
                        ->with('flash_danger', 'Profesi ini memiliki kurikulum asesmen atau riwayat ujian sehingga tidak dapat dihapus demi menjaga integritas data.');
                }

                try {
                    DB::transaction(function () use ($deleteId) {
                        DB::table('user_selected_professions')->where('profession_id', $deleteId)->delete();
                        DB::table('bookmarked_professions')->where('profession_id', $deleteId)->delete();
                        DB::table('profession_skills')->where('profession_id', $deleteId)->delete();
                        DB::table('assessment_professions')->where('profession_id', $deleteId)->delete();
                        DB::table('professions')->where('profession_id', $deleteId)->delete();
                    });
                    \App\Services\AssessmentHelper::clearRequestCache();
                    return redirect()->route('admin.professions')->with('flash_success', 'Profesi berhasil dihapus.');
                } catch (Throwable $e) {
                    report($e);
                    return redirect()->route('admin.professions')
                        ->with('flash_danger', 'Profesi tidak dapat dihapus karena masih digunakan oleh data lain.');
                }
            }

            // create/update
            $id = (int) $request->input('id', 0);
            $category = (int) $request->input('category_id', 0);
            $title = trim((string) $request->input('title', ''));
            $description = trim((string) $request->input('description', ''));
            $source = trim((string) $request->input('source', 'SkillsCommons'));
            $onet = trim((string) $request->input('onet_code', ''));
            $updated = $request->input('last_updated') ?: null;

            if ($category < 1 || $title === '' || $description === '') {
                return redirect()->route('admin.professions', ['form' => 1, 'id' => $id ?: null])
                    ->with('flash_danger', 'Kategori, judul, dan deskripsi wajib diisi.');
            }
            try {
                $isActiveCatalog = $request->boolean('is_assessment_active') ? 1 : 0;
                $curriculumUrl = 'https://www.skillscommons.org/discover?query=' . rawurlencode($title);
                if ($id) {
                    DB::table('professions')->where('profession_id', $id)->update([
                        'category_id' => $category, 'title' => $title, 'description' => $description,
                        'onet_code' => $onet ?: null, 'source' => $source ?: 'SkillsCommons', 'last_updated' => $updated,
                    ]);
                    if (DB::table('assessment_professions')->where('profession_id', $id)->exists()) {
                        DB::table('assessment_professions')->where('profession_id', $id)
                            ->update(['is_active' => $isActiveCatalog]);
                    } elseif ($isActiveCatalog === 1) {
                        DB::table('assessment_professions')->insert([
                            'profession_id' => $id,
                            'is_active' => 1,
                            'curriculum_provider' => 'SkillsCommons (CC BY)',
                            'curriculum_url' => $curriculumUrl,
                        ]);
                    }
                } else {
                    $id = DB::transaction(function () use ($category, $title, $description, $onet, $source, $updated, $isActiveCatalog, $curriculumUrl) {
                        $newId = DB::table('professions')->insertGetId([
                            'category_id' => $category, 'title' => $title, 'description' => $description,
                            'onet_code' => $onet ?: null, 'source' => $source ?: 'SkillsCommons', 'last_updated' => $updated,
                        ]);
                        DB::table('assessment_professions')->insert([
                            'profession_id' => $newId,
                            'is_active' => $isActiveCatalog,
                            'curriculum_provider' => 'SkillsCommons (CC BY)',
                            'curriculum_url' => $curriculumUrl,
                        ]);
                        return $newId;
                    });
                }
                \App\Services\AssessmentHelper::clearRequestCache();
                return redirect()->route('admin.professions', ['form' => 1, 'id' => $id])
                    ->with('flash_success', 'Profesi berhasil disimpan.');
            } catch (Throwable $e) {
                report($e);
                return redirect()->route('admin.professions', ['form' => 1, 'id' => $id ?: null])
                    ->with('flash_danger', 'Profesi tidak dapat disimpan. Periksa apakah data sudah ada atau tidak valid.');
            }
        }

        if ($formMode) {
            if ($id) {
                $row = DB::table('professions as p')
                    ->leftJoin('assessment_professions as ap', 'ap.profession_id', '=', 'p.profession_id')
                    ->where('p.profession_id', $id)
                    ->first(['p.*', DB::raw('COALESCE(ap.is_active, 0) as is_assessment_active')]);
            }
            $cats = DB::table('profession_categories')->orderBy('name')->get();
        } else {
            $rows = DB::table('professions as p')
                ->join('profession_categories as c', 'c.category_id', '=', 'p.category_id')
                ->leftJoin('assessment_professions as ap', 'ap.profession_id', '=', 'p.profession_id')
                ->selectRaw('p.*, c.name category_name, COALESCE(ap.is_active, 0) as is_assessment_active, (SELECT COUNT(*) FROM profession_skills ps WHERE ps.profession_id=p.profession_id) skill_count')
                ->orderBy('p.title')->get();
        }

        return view('admin.professions', $this->withAdmin($request, array_merge([
            'formMode' => $formMode, 'row' => $row, 'id' => $id,
            'cats' => $cats ?? collect(), 'rows' => $rows ?? collect(),
        ])));
    }
}
