<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\EncryptionController;

Route::get('/encryption', [EncryptionController::class, 'index'])->name('encryption.index');
Route::post('/encryption/encrypt', [EncryptionController::class, 'encrypt'])->name('encryption.encrypt');
Route::post('/encryption/decrypt', [EncryptionController::class, 'decrypt'])->name('encryption.decrypt');

use App\Http\Controllers\SignatureController;

Route::get('/signature', [SignatureController::class, 'index'])->name('signature.index');
Route::post('/signature/sign', [SignatureController::class, 'sign'])->name('signature.sign');
Route::post('/signature/verify', [SignatureController::class, 'verify'])->name('signature.verify');

use App\Http\Controllers\WebCryptoController;
Route::get('/webcrypto', [WebCryptoController::class, 'index'])->name('webcrypto.index');



