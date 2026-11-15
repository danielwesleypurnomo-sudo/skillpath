<?php
// QA V3 — smoke test semua halaman + header check via curl, hasil CSV
$base = 'http://127.0.0.1:8000';
$ck = 'C:/SPQA/reports/SkillPath_QA_V3_2026-11-15/ck_main.txt';

// login
$ch = curl_init("$base/login");
curl_setopt_array($ch, [CURLOPT_COOKIEJAR => $ck, CURLOPT_COOKIEFILE => $ck, CURLOPT_RETURNTRANSFER => true]);
$html = curl_exec($ch); curl_close($ch);
preg_match('/name="_token" value="([^"]+)"/', $html, $m);
$ch = curl_init("$base/login");
curl_setopt_array($ch, [CURLOPT_COOKIEJAR => $ck, CURLOPT_COOKIEFILE => $ck, CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true, CURLOPT_POSTFIELDS => http_build_query([
        '_token' => $m[1], 'email' => 'skillpath.demo02@gmail.com', 'password' => 'SkillPathDemo2026!'])]);
curl_exec($ch); curl_close($ch);

$tests = [
    // [id, url, expected code, harus mengandung teks]
    ['T01', '/', 200, 'SkillPath'],
    ['T02', '/login', 302, null],
    ['T03', '/register', 302, null],
    ['T04', '/dashboard', 200, 'Rencana Belajar'],
    ['T05', '/professions', 200, 'Jelajahi'],
    ['T06', '/professions?id=1', 200, 'Data Analyst'],
    ['T07', '/learning', 200, 'Materi Belajar'],
    ['T08', '/lesson/DA01-L1', 200, 'Materi pembelajaran'],
    ['T09', '/assignments', 200, 'Rencana Belajarmu'],
    ['T10', '/plans', 200, 'Rencana Pribadi'],
    ['T11', '/profile', 200, 'Profil'],
    ['T12', '/saved-professions', 200, 'Profesi Tersimpan'],
    ['T13', '/compare', 200, 'Bandingkan'],
    ['T14', '/resources', 200, 'Referensi'],
    ['T15', '/methodology', 200, 'Metode'],
    ['T16', '/notifications', 200, 'Notifikasi'],
    ['T17', '/help', 200, 'Bantuan'],
    ['T18', '/mapping', 200, 'Pemetaan'],
    ['T19', '/reflections', 200, 'Refleksi'],
    ['T20', '/experience-form', 200, 'Pengalaman'],
    ['T21', '/assessment', 200, 'Asesmen'],
    ['T22', '/assessment-take?id=5', 200, 'Kerjakan'],
    ['T23', '/assessment-result?id=4', 200, 'Hasil'],
    ['T24', '/halaman-tidak-ada', 404, 'Sepertinya kita salah arah'],
    ['T25', '/admin (guest)', 302, null],
];

echo "test_id,url,expected,actual,result,content_check\n";
foreach ($tests as $t) {
    [$id, $url, $expect, $contains] = $t;
    $full = str_starts_with($url, '/admin') ? "$base/admin" : "$base$url";
    $ch = curl_init($full);
    $isGuest = str_contains($url, 'guest');
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true,
        CURLOPT_COOKIEFILE => $isGuest ? null : $ck,
        CURLOPT_NOBODY => $expect === 302 && $isGuest]);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $ok = $code == $expect;
    $contentOk = '-';
    if ($contains !== null && !$isGuest && $code === 200) {
        $contentOk = str_contains($resp, $contains) ? 'PASS' : 'FAIL';
        $ok = $ok && $contentOk === 'PASS';
    }
    printf("%s,%s,%s,%s,%s,%s\n", $id, $url, $expect, $code, $ok ? 'PASS' : 'FAIL', $contentOk);
}
