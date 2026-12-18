<?php
// V3.0.0 M4 — MasterDataAdmin: porting dari admin/master.php V2.6.6 (categories/skills/activities/tools)
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class MasterDataAdminController extends Controller
{
    private const TYPES = [
        'categories' => ['table' => 'profession_categories', 'idcol' => 'category_id', 'title' => 'Kategori Profesi', 'single' => 'Kategori'],
        'activities' => ['table' => 'activities', 'idcol' => 'activity_id', 'title' => 'Aktivitas', 'single' => 'Aktivitas'],
        'tools' => ['table' => 'tools', 'idcol' => 'tool_id', 'title' => 'Perangkat', 'single' => 'Perangkat'],
        'skills' => ['table' => 'skills', 'idcol' => 'skill_id', 'title' => 'Keterampilan', 'single' => 'Keterampilan'],
    ];

    public function index(Request $request)
    {
        $type = (string) $request->input('type', 'skills');
        if (! isset(self::TYPES[$type])) $type = 'skills';
        $t = self::TYPES[$type];
        $table = $t['table'];
        $idcol = $t['idcol'];

        $edit = null;
        if ($request->isMethod('post')) {
            $action = (string) $request->input('action', '');
            $id = (int) $request->input('id', 0);
            try {
                if ($action === 'save') {
                    $name = trim((string) $request->input('name', ''));
                    $description = trim((string) $request->input('description', ''));
                    if ($name === '') throw new \RuntimeException();
                    if ($type === 'skills') {
                        $onet = trim((string) $request->input('onet_code', ''));
                        if ($id) {
                            DB::table($table)->where($idcol, $id)->update(['name' => $name, 'description' => $description ?: null, 'onet_code' => $onet ?: null]);
                        } else {
                            DB::table($table)->insert(['name' => $name, 'description' => $description ?: null, 'onet_code' => $onet ?: null]);
                        }
                    } else {
                        if ($id) {
                            DB::table($table)->where($idcol, $id)->update(['name' => $name, 'description' => $description ?: null]);
                        } else {
                            DB::table($table)->insert(['name' => $name, 'description' => $description ?: null]);
                        }
                    }
                    \App\Services\AssessmentHelper::clearRequestCache();
                    return redirect()->route('admin.master', ['type' => $type])->with('flash_success', $t['single'] . ' berhasil disimpan.');
                } elseif ($action === 'delete') {
                    DB::table($table)->where($idcol, $id)->delete();
                    \App\Services\AssessmentHelper::clearRequestCache();
                    return redirect()->route('admin.master', ['type' => $type])->with('flash_success', $t['single'] . ' berhasil dihapus.');
                }
            } catch (Throwable $e) {
                return redirect()->route('admin.master', ['type' => $type])
                    ->with('flash_danger', 'Data tidak dapat diproses. Pastikan data tidak sedang digunakan dan nilainya tidak duplikat.');
            }
        }

        if ((int) $request->input('edit', 0) > 0) {
            $edit = DB::table($table)->where($idcol, (int) $request->input('edit'))->first();
        }
        $rows = DB::table($table)->orderBy('name')->get();

        return view('admin.master', [
            'adminSection' => $type, 'adminUser' => auth()->user(),
            'type' => $type, 'title' => $t['title'], 'single' => $t['single'],
            'edit' => $edit, 'rows' => $rows,
        ]);
    }
}
