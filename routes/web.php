<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('forma');
});

Route::post('/rezultatas', function (Request $request) {
    $request->validate([
        'svoris' => 'required|numeric|min:1',
        'ugis' => 'required|numeric|min:1',
    ]);

    $svoris = $request->svoris;
    $ugisCm = $request->ugis;
    $ugisM = $ugisCm / 100;

    $kmi = $svoris / ($ugisM * $ugisM);
    $kmi = round($kmi, 2);

    return view('rezultatas', compact('svoris', 'ugisCm', 'kmi'));
});
