<?php

return [
    'lib_path' => env('FP_LIB_PATH', base_path('sdk/lib/libzamatch_x86_64_C.so')),
    'max_score' => (int) env('FP_MAX_SCORE', 100), // আপনার SDK অনুযায়ী 100/1000 ইত্যাদি
    'pass_threshold_percent' => (int) env('FP_PASS_THRESHOLD_PERCENT', 70),
];

