<?php
 
use Illuminate\Support\Facades\Route;
 
/*
Route::get('/', function () {
    return view('paginas/index');
});
*/ 
Route::get('/', [App\Http\Controllers\registrarAtividadeControler::class,'index']);
Route::get('/cadastrar',  [App\Http\Controllers\registrarAtividadeControler::class,'telaCadastro']);
Route::get('/cadastrar/salvar', [App\Http\Controllers\registrarAtividadeControler::class,'cadastrar'])->name('cadastrar/salvar');
 
Route::get('/consultar', [App\Http\Controllers\registrarAtividadeControler::class,'consultar'])->name('consultar'); 
