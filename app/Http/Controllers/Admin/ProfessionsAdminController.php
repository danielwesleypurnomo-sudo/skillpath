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
                try {
                    DB::beginTransaction();
                    if (DB::table('development_plans')->where('profession_id', $deleteId)->count() > 0) {
                        throw new \DomainException('Profesi tidak dapat dihapus karena masih digunakan dalam rencana pengembangan pengguna. Arsipkan atau ubah rencana tersebut terlebih dahulu.');
                    }
                    DB::table('reflections')->where('profession_id', $deleteId)->delete();
                    DB::table('user_selected_professions')->where('profession_id', $deleteId)->delete();
                    DB::table('professions')->where('profession_id', $deleteId)->delete();
                    DB::commit();
                    return redirect()->route('admin.professions')->with('flash_success', 'Profesi berhasil dihapus.');
                } catch (Throwable $e) {
                    DB::rollBack();
                    return redirect()->route('admin.professions')->with('flash_danger', $e->getMessage());
                }
            }

            // create/update
            $id = (int) $request->input('id', 0);
            $category = (int) $request->input('category_id', 0);
            $title = trim((string) $request->input('title', ''));
            $description = trim((string) $request->input('description', ''));
            $source = trim((string) $request->input('source', 'O*NET'));
            $onet = trim((string) $request->input('onet_code', ''));
            $updated = $request->input('last_updated') ?: null;

            if ($category < 1 || $title === '' || $description === '') {
                return redirect()->route('admin.professions', ['form' => 1, 'id' => $id ?: null])
                    ->with('flash_danger', 'Kategori, judul, dan deskripsi wajib diisi.');
            }
            try {
                if ($id) {
                    DB::table('professions')->where('profession_id', $id)->update([
                        'category_id' => $category, 'title' => $title, 'description' => $description,
                        'onet_code' => $onet ?: null, 'source' => $source ?: 'O*NET', 'last_updated' => $updated,
                    ]);
                } else {
                    $id = DB::table('professions')->insertGetId([
                        'category_id' => $category, 'title' => $title, 'description' => $description,
                        'onet_code' => $onet ?: null, 'source' => $source ?: 'O*NET', 'last_updated' => $updated,
                    ]);
                }
                return redirect()->route('admin.professions', ['form' => 1, 'id' => $id])
                    ->with('flash_success', 'Profesi berhasil disimpan.');
            } catch (Throwable $e) {
                return redirect()->route('admin.professions', ['form' => 1, 'id' => $id ?: null])
                    ->with('flash_danger', 'Profesi tidak dapat disimpan. Periksa data yang duplikat.');
            }
        }

        if ($formMode) {
            if ($id) {
                $row = DB::table('professions')->where('profession_id', $id)->first();
            }
            $cats = DB::table('profession_categories')->orderBy('name')->get();
        } else {
            $rows = DB::table('professions as p')
                ->join('profession_categories as c', 'c.category_id', '=', 'p.category_id')
                ->selectRaw('p.*, c.name category_name, (SELECT COUNT(*) FROM profession_skills ps WHERE ps.profession_id=p.profession_id) skill_count')
                ->orderBy('p.title')->get();
        }

        return view('admin.professions', $this->withAdmin($request, array_merge([
            'formMode' => $formMode, 'row' => $row, 'id' => $id,
            'cats' => $cats ?? collect(), 'rows' => $rows ?? collect(),
        ])));
    }
}
