<?php
use App\Http\Controllers\WebsiteController as C;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebsiteInquiryController;
Route::get('/',[C::class,'home'])->name('home');
Route::get('/login',[C::class,'loginForm'])->name('login');
Route::post('/login',[C::class,'login'])->middleware('throttle:5,1');
Route::post('/register',[C::class,'register'])->middleware('throttle:5,1');
Route::get('/sites/{slug}',[C::class,'publicSite'])->name('public.site');
Route::get('/sites/{slug}/photo/{index}',[C::class,'photo'])->whereNumber('index')->name('public.photo');
Route::post('/sites/{slug}/inquiries',[WebsiteInquiryController::class,'store'])->middleware('throttle:5,1')->name('public.inquiries.store');
Route::middleware('auth')->group(function(){
 Route::post('/projects/{id}/design',[\App\Http\Controllers\WebsiteController::class,'saveDesign'])->name('projects.design');
 Route::get('/projects/{id}/inquiries',[WebsiteInquiryController::class,'index'])->name('projects.inquiries');
 Route::post('/logout',[C::class,'logout']);
 Route::post('/projects',[C::class,'create']);
 Route::get('/projects/{id}',[C::class,'show'])->name('projects.show');
 Route::get('/projects/{id}/preview',[C::class,'preview'])->name('projects.preview');
 Route::post('/projects/{id}/research',[C::class,'research'])->middleware('throttle:4,1');
 Route::post('/projects/{id}/facts',[C::class,'facts']);
 Route::post('/projects/{id}/generate',[C::class,'generate'])->middleware('throttle:8,1');
 Route::post('/projects/{id}/sections/{section}',[C::class,'edit']);
 Route::post('/projects/{id}/sections/{section}/regenerate',[C::class,'regenerate'])->middleware('throttle:8,1');
 Route::post('/projects/{id}/publish',[C::class,'publish']);
 Route::post('/projects/{id}/unpublish',[C::class,'unpublish']);
});
