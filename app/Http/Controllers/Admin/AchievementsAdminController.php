<?php
// V3.0.0 M4 — AchievementsAdmin: porting dari admin/achievements.php V2.6.6
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class AchievementsAdminController extends Controller
{
    private const CATEGORIES = [
        'menjelajah' => 'Menjelajah',
        'mendokumentasikan' => 'Mendokumentasikan',
        'merefleksikan' => 'Merefleksikan',
        'bertumbuh' => 'Bertumbuh',
    ];

    public function index(Request $request)
    {
        $editId = (int) $request->input('edit', 0);

        if ($request->isMethod('post')) {
            $id = (int) $request->input('achievement_id', 0);
            $title = trim((string) $request->input('title', ''));
            $description = trim((string) $request->input('description', ''));
            $category = trim((string) $request->input('category', ''));
            $icon = trim((string) $request->input('icon', 'award'));
            $active = $request->boolean('is_active') ? 1 : 0;

            try {
                if ((string) $request->input('action', '') !== 'save') throw new \InvalidArgumentException('Aksi tidak dikenali.');
                if (! $id) throw new \InvalidArgumentException('Badge baru harus ditambahkan melalui versi migrasi/aturan PHP.');
                if ($title === '' || strlen($title) > 300 || $description === '' || strlen($description) > 765) {
                    throw new \InvalidArgumentException('Judul dan deskripsi wajib diisi (maksimum 100 dan 255 karakter).');
                }
                if (! isset(self::CATEGORIES[$category])) throw new \InvalidArgumentException('Kategori tidak valid.');
                if (! preg_match('/^[a-z0-9-]{2,60}$/', $icon)) throw new \InvalidArgumentException('Nama ikon tidak valid.');

                $stmt = DB::table('achievements')->where('achievement_id', $id)->update([
                    'title' => $title, 'description' => $description, 'category' => $category,
                    'icon' => $icon, 'is_active' => $active,
                ]);
                if (! $stmt && ! DB::table('achievements')->where('achievement_id', $id)->exists()) {
                    throw new \InvalidArgumentException('Badge tidak ditemukan.');
                }
                return redirect()->route('admin.achievements')->with('flash_success', 'Informasi badge berhasil diperbarui. Aturan pemberian tetap mengikuti kode badge.');
            } catch (\InvalidArgumentException $e) {
                return redirect()->route('admin.achievements')->with('flash_danger', 'Perubahan gagal: ' . $e->getMessage());
            } catch (Throwable $e) {
                report($e);
                return redirect()->route('admin.achievements')->with('flash_danger', 'Perubahan gagal disimpan. Silakan coba lagi.');
            }
        }

        $edit = null;
        if ($editId > 0) {
            $edit = DB::table('achievements')->where('achievement_id', $editId)->first();
        }
        $badges = DB::table('achievements as a')
            ->selectRaw('a.*, (SELECT COUNT(*) FROM user_achievements ua WHERE ua.achievement_id=a.achievement_id) AS earned_count')
            ->orderBy('a.category')->orderBy('a.achievement_id')->get();

        return view('admin.achievements', [
            'adminSection' => 'achievements', 'adminUser' => auth()->user(),
            'categories' => self::CATEGORIES, 'edit' => $edit, 'editId' => $editId, 'badges' => $badges,
        ]);
    }
}
