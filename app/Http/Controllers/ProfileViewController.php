<?php
// V3.0.0 M2 — ProfileController: porting dari profile.php V2.6.6
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ProfileViewController extends Controller
{
    public function show()
    {
        $userId = auth()->id();
        $user = DB::table('users')->where('user_id', $userId)->first();

        // Semua badge aktif + status earned (native: profile.php query left join)
        $earnedIds = DB::table('user_achievements')->where('user_id', $userId)->pluck('achievement_id')->all();
        $badges = DB::table('achievements')->where('is_active', 1)
            ->orderBy('category')->orderBy('achievement_id')->get()
            ->map(function ($b) use ($earnedIds) {
                $b->earned = in_array($b->achievement_id, $earnedIds) ? 1 : 0;
                return $b;
            });

        $experiences = DB::table('experiences as e')
            ->leftJoin('experience_activities as ea', 'ea.experience_id', '=', 'e.experience_id')
            ->leftJoin('activities as a', 'a.activity_id', '=', 'ea.activity_id')
            ->leftJoin('experience_tools as et', 'et.experience_id', '=', 'e.experience_id')
            ->leftJoin('tools as t', 't.tool_id', '=', 'et.tool_id')
            ->where('e.user_id', $userId)
            ->groupBy('e.experience_id', 'e.user_id', 'e.title', 'e.description', 'e.experience_type', 'e.institution', 'e.start_date', 'e.end_date', 'e.project_url', 'e.created_at', 'e.updated_at')
            ->orderByDesc('e.start_date')
            ->get([
                'e.*',
                DB::raw("GROUP_CONCAT(DISTINCT a.name ORDER BY a.name SEPARATOR ' || ') as activities"),
                DB::raw("GROUP_CONCAT(DISTINCT t.name ORDER BY t.name SEPARATOR ' || ') as tools"),
            ]);

        $attempts = DB::table('assessment_attempts as a')
            ->join('professions as p', 'p.profession_id', '=', 'a.profession_id')
            ->where('a.user_id', $userId)->where('a.status', 'submitted')
            ->orderByDesc('a.submitted_at')
            ->get(['a.attempt_id', 'a.profession_id', 'a.package', 'a.score', 'a.submitted_at', 'p.title as profession_title']);

        // Hitung perbandingan skor Paket A vs Paket B per profesi agar konteks naik/turun langsung terlihat
        $scoreMapA = [];
        foreach ($attempts as $ar) {
            if ($ar->package === 'A') {
                $scoreMapA[(int) $ar->profession_id] = (float) $ar->score;
            }
        }
        $attempts->transform(function ($ar) use ($scoreMapA) {
            $ar->delta_from_a = ($ar->package === 'B' && isset($scoreMapA[(int) $ar->profession_id]))
                ? round((float) $ar->score - $scoreMapA[(int) $ar->profession_id], 2)
                : null;
            return $ar;
        });

        $editMode = request()->input('edit') === '1';

        return view('profile', compact('user', 'badges', 'experiences', 'attempts', 'editMode'))
            ->with('pageTitle', 'Profil & Riwayat | SkillPath')->with('breadcrumb', 'Profil & Riwayat');
    }

    public function update(Request $request)
    {
        $userId = auth()->id();
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email,' . $userId . ',user_id',
            'university' => 'nullable|string|max:150',
            'study_program' => 'nullable|string|max:150',
            'about_me' => 'nullable|string|max:1000',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoFilename = DB::table('users')->where('user_id', $userId)->value('profile_photo');
        if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $mime = (string) $file->getMimeType();
            $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
            if (! $ext) {
                return back()->with('flash_danger', 'Format foto harus JPG, PNG, atau WEBP.');
            }
            $newName = 'user_' . $userId . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            $uploadDir = base_path('public/assets/images/uploads/profiles');
            $canWrite = ! isset($_SERVER['VERCEL'])
                && ((is_dir($uploadDir) && is_writable($uploadDir)) || (! is_dir($uploadDir) && @mkdir($uploadDir, 0755, true)));
            if ($canWrite) {
                $file->move($uploadDir, $newName);
                if ($photoFilename && ! str_starts_with($photoFilename, 'data:image/') && is_file($uploadDir . '/' . basename($photoFilename))) {
                    @unlink($uploadDir . '/' . basename($photoFilename));
                }
                $photoFilename = $newName;
            } else {
                // Serverless (Vercel read-only filesystem): simpan avatar terkompresi sebagai Data URI di TiDB Cloud
                $rawBytes = @file_get_contents($file->getRealPath());
                if ($rawBytes === false || $rawBytes === '') {
                    return back()->with('flash_danger', 'Gagal membaca berkas foto. Silakan coba lagi.');
                }
                $photoFilename = $this->encodeAvatarDataUri($rawBytes, $mime);
            }
        }

        DB::table('users')->where('user_id', $userId)->update([
            'name' => trim($request->input('name')),
            'email' => trim($request->input('email')),
            'university' => trim($request->input('university')) ?: null,
            'study_program' => trim($request->input('study_program')) ?: null,
            'about_me' => trim($request->input('about_me')) ?: null,
            'profile_photo' => $photoFilename,
            'updated_at' => now(),
        ]);

        return redirect()->route('profile')->with('flash_success', 'Profil berhasil diperbarui.');
    }

    /**
     * Kompres foto profil menjadi avatar 256x256 JPEG Data URI (~10-25 KB) bila GD tersedia,
     * atau fallback ke Data URI asli yang sudah divalidasi (maks 2 MB).
     */
    private function encodeAvatarDataUri(string $rawBytes, string $mime): string
    {
        if (function_exists('imagecreatefromstring') && function_exists('imagecreatetruecolor')) {
            $src = @imagecreatefromstring($rawBytes);
            if ($src !== false) {
                $w = imagesx($src);
                $h = imagesy($src);
                $side = min($w, $h);
                $srcX = (int) floor(($w - $side) / 2);
                $srcY = (int) floor(($h - $side) / 2);
                $target = 256;

                $dst = imagecreatetruecolor($target, $target);
                $white = imagecolorallocate($dst, 255, 255, 255);
                imagefill($dst, 0, 0, $white);
                imagecopyresampled($dst, $src, 0, 0, $srcX, $srcY, $target, $target, $side, $side);

                ob_start();
                imagejpeg($dst, null, 82);
                $jpegBytes = ob_get_clean();

                imagedestroy($src);
                imagedestroy($dst);

                if (is_string($jpegBytes) && $jpegBytes !== '') {
                    return 'data:image/jpeg;base64,' . base64_encode($jpegBytes);
                }
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($rawBytes);
    }
}
