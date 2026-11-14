<?php
// V3.0.0 M1 — HelpController (dinamis): notifikasi dari DB, halaman help statis
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class HelpController extends Controller
{
    public function help()
    {
        return view('help')->with('pageTitle', 'Pusat Bantuan | SkillPath')->with('breadcrumb', 'Pusat Bantuan');
    }

    public function notifications()
    {
        $uid = auth()->id();
        $rows = DB::table('user_notifications')->where('user_id', $uid)
            ->orderByDesc('created_at')->limit(30)
            ->get(['notification_id', 'type', 'title', 'message', 'read_at', 'created_at']);
        // tandai terbaca saat dibuka (perilaku V2.6.6)
        DB::table('user_notifications')->where('user_id', $uid)->whereNull('read_at')->update(['read_at' => now()]);

        return view('notifications', compact('rows'))
            ->with('pageTitle', 'Notifikasi | SkillPath')->with('breadcrumb', 'Notifikasi');
    }
}
