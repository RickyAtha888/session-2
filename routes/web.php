<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/',function () {
    return view('welcome');
});

Route::get('/test-submit', function () {
    return view('test-submit');
});

Route::post('/submit', function () {
    return view('form has been submitted');
});

Route::put('/update', function () {
    return view('send update data');
});

Route::delete('/remove', function () {
    return view('send remove data');
});

// rout grup
// 3 halaman admin / nambahin dosen / nambahin mahasiswa
// nambahin karyawn

Route:: prefix('/admin') -> group(function (){
    route::get('/dosen', function(){
        return view('admin.dosen');
    });
    route::get('/mahasiswa', function(){
        return view('admin.mahasiswa');
    });
});

route::get('/admin/karyawan', function (){
    return view('admin.karyawan');
});

Route::match(['get', 'post'], '/feedback', function (Request $request) {
    if ($request->isMethod('post')) {
        return 'Form submitted';
    }
    return view('feedback');
});

Route::get('/contact', function (){
    return view('contact');
});

Route::post('/submit-contact', function (Request $request){
    $name = $request->input('name');
    return "Recieved name $name";
});

// 2.5 Data Route ke View

Route::get('/about', function (){
    return view('about', [
        'name' => null,
        'umur' => 22
    ]);
});

Route::get('/profile/{username}', function ($username) {
    return view('profile', ['username' => $username]);
});

Route::fallback(function () {
    return response()->view('fallback', [], 404);
});