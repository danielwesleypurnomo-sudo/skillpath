<?php

return [
    /*
    | Mode pemilihan butir soal asesmen:
    | - 'draft'    : uji coba instrumen (soal draft & approved dapat dikerjakan)
    | - 'approved' : seleksi editorial internal (hanya soal approved)
    */
    'assessment_review_mode' => env('SKILLPATH_ASSESSMENT_REVIEW_MODE', 'draft'),
];
