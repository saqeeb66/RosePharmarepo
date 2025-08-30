<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ContactController;
use App\Models\Lead; // ⬅️ add this at the top




Route::get('/', function () {
    return view('welcome');
});
Route::get('/network-setup', function () {
    return view('networksetup');
});
Route::get('/Gymsupp', function () {
    return view('Gymsupp');
});
Route::get('/PlantPro', function () {
    return view('PlantPro');
});
Route::get('/Premix', function () {
    return view('Premix');
});
Route::get('/maintenance', function () {
    return view('maintenance');
});
Route::get('/business-solutions', function () {
    return view('business-solutions');
});
Route::get('/onsite-repairs', function () {
    return view('onsite-repairs');
});
Route::get('/parts-replacement', function () {
    return view('parts-replacement');
});
Route::get('/remote-support', function () {
    return view('remote-support');
});
Route::get('/hp', function () {
    return view('hp');
});
Route::get('/canon', function () {
    return view('canon');
});
Route::get('/Epson', function () {
    return view('Epson');
});
Route::get('/brother', function () {
    return view('brother');
});
Route::get('/lexmark', function () {
    return view('lexmark');
});
Route::get('/ricoh', function () {
    return view('ricoh');
});
Route::get('/samsung', function () {
    return view('samsung');
});
Route::get('/xerox', function () {
    return view('xerox');
});
Route::get('/privacypolicy', function () {
    return view('privacypolicy');
});
Route::get('/contact', function () {
    return view('contact');
});


Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
Route::resource('leads', LeadController::class);



Route::get('/leads', [App\Http\Controllers\LeadController::class, 'index']);
Route::get('/contact', [ContactController::class, 'index'])->name('contact');


// Show contact form before download
Route::get('/download-form', function (\Illuminate\Http\Request $request) {
    $file = $request->query('file');
    $printer = $request->query('printer');

    return view('contact', compact('file', 'printer'));
})->name('download.form');

Route::post('/download-manual', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'printer' => 'required',
        'name'    => 'required|string',
        'email'   => 'required|email',
        'phone'   => 'required|string',
        'message' => 'required|string',
        'file'    => 'required'
    ]);

    Lead::create($validated);

    $file = public_path($request->file);

    if (file_exists($file)) {
        return response()->download($file);
    }

    return back()->with('error', 'File not found.');
})->name('download.manual');
