<?php
// Error pages SkillPath (standalone, tanpa DB/session)
// Dipanggil oleh Laravel exception handler untuk request HTML.

use Illuminate\Http\Response;

if (! function_exists('sp_error_response')) {
    function sp_error_response(int $statusCode = 500): Response
    {
        $states = [
            400 => ['Permintaan tidak dapat diproses', 'Ada bagian permintaan yang tidak sesuai. Periksa isian dan coba lagi.', 'information.png', 'Periksa permintaan'],
            403 => ['Akses tidak tersedia', 'Akunmu tidak memiliki izin untuk membuka halaman ini.', 'information.png', 'Akses dibatasi'],
            404 => ['Halaman tidak ditemukan', 'Alamat yang kamu buka mungkin berubah atau tidak tersedia. Kamu bisa kembali menjelajahi SkillPath.', 'curious.png', 'Sepertinya kita salah arah'],
            405 => ['Cara akses tidak didukung', 'Halaman ini membutuhkan tindakan melalui formulir SkillPath. Silakan kembali melalui menu yang tersedia.', 'information.png', 'Metode tidak diizinkan'],
            419 => ['Formulir perlu dimuat ulang', 'Sesi formulir sudah tidak berlaku atau permintaan tidak cocok. Buka ulang formulir sebelum menyimpan lagi.', 'information.png', 'Permintaan perlu diperbarui'],
            500 => ['Ada kendala pada sistem', 'Permintaanmu belum berhasil diproses. Coba buka halaman utama, lalu ulangi aktivitas beberapa saat lagi.', 'calm.png', 'Ada gangguan sementara'],
            503 => ['SkillPath sedang tidak tersedia', 'Layanan sedang tidak tersedia. Coba kembali beberapa saat lagi.', 'calm.png', 'Layanan belum siap'],
        ];
        $state = $states[$statusCode] ?? $states[500];

        $html = view('errors.skillpath', [
            'statusCode' => $statusCode,
            'title' => $state[0],
            'desc' => $state[1],
            'mascot' => '/images/pathy/' . $state[2],
            'tag' => $state[3],
        ])->render();

        $response = response($html, $statusCode)
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Cache-Control', 'no-store, no-cache, max-age=0, must-revalidate')
            ->header('X-Robots-Tag', 'noindex, nofollow');

        if ($statusCode === 503) {
            $response->header('Retry-After', '120');
        }
        if ($statusCode === 405) {
            $response->header('Allow', 'POST');
        }

        return $response;
    }
}

if (! function_exists('sp_render_error_page')) {
    function sp_render_error_page(int $statusCode = 500): Response
    {
        return sp_error_response($statusCode);
    }
}
