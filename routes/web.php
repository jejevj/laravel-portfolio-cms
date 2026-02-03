<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/', function () {
    $profile = \App\Models\Profile::first();
    $settings = \App\Models\SiteSetting::first();
    $socialLinks = \App\Models\SocialLink::orderBy('sort_order')->get();
    $skills = \App\Models\Skill::orderBy('sort_order')->get();
    $languages = \App\Models\Language::orderBy('sort_order')->get();
    $knowledgeItems = \App\Models\KnowledgeItem::orderBy('sort_order')->get();
    $services = \App\Models\Service::orderBy('sort_order')->get();
    $counters = \App\Models\Counter::orderBy('sort_order')->get();
    $testimonials = \App\Models\Testimonial::orderBy('sort_order')->get();
    $brands = \App\Models\Brand::orderBy('sort_order')->get();
    $educationItems = \App\Models\EducationItem::orderBy('sort_order')->get();
    $workExperiences = \App\Models\WorkExperience::with('testimonial')->orderBy('sort_order')->get();

    return view('example', compact('profile', 'settings', 'socialLinks', 'skills', 'languages', 'knowledgeItems', 'services', 'counters', 'testimonials', 'brands', 'educationItems', 'workExperiences'));
});

Route::get('/example', function () {
    return view('example');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\AdminController::class, 'profile'])->name('admin.profile');
    Route::post('/profile', [\App\Http\Controllers\AdminController::class, 'updateProfile'])->name('admin.profile.update');

    Route::get('/settings', [\App\Http\Controllers\AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/settings', [\App\Http\Controllers\AdminController::class, 'updateSettings'])->name('admin.settings.update');

    Route::get('/social-links', [\App\Http\Controllers\AdminController::class, 'socialLinks'])->name('admin.social-links');
    Route::post('/social-links', [\App\Http\Controllers\AdminController::class, 'storeSocialLink'])->name('admin.social-links.store');
    Route::delete('/social-links/{socialLink}', [\App\Http\Controllers\AdminController::class, 'deleteSocialLink'])->name('admin.social-links.delete');

    Route::get('/skills', [\App\Http\Controllers\AdminController::class, 'skills'])->name('admin.skills');
    Route::post('/skills', [\App\Http\Controllers\AdminController::class, 'storeSkill'])->name('admin.skills.store');
    Route::delete('/skills/{skill}', [\App\Http\Controllers\AdminController::class, 'deleteSkill'])->name('admin.skills.delete');

    Route::get('/languages', [\App\Http\Controllers\AdminController::class, 'languages'])->name('admin.languages');
    Route::post('/languages', [\App\Http\Controllers\AdminController::class, 'storeLanguage'])->name('admin.languages.store');
    Route::delete('/languages/{language}', [\App\Http\Controllers\AdminController::class, 'deleteLanguage'])->name('admin.languages.delete');

    Route::get('/knowledge', [\App\Http\Controllers\AdminController::class, 'knowledge'])->name('admin.knowledge');
    Route::post('/knowledge', [\App\Http\Controllers\AdminController::class, 'storeKnowledge'])->name('admin.knowledge.store');
    Route::delete('/knowledge/{knowledgeItem}', [\App\Http\Controllers\AdminController::class, 'deleteKnowledge'])->name('admin.knowledge.delete');

    Route::get('/education', [\App\Http\Controllers\AdminController::class, 'education'])->name('admin.education');
    Route::post('/education', [\App\Http\Controllers\AdminController::class, 'storeEducation'])->name('admin.education.store');
    Route::delete('/education/{educationItem}', [\App\Http\Controllers\AdminController::class, 'deleteEducation'])->name('admin.education.delete');

    Route::get('/work', [\App\Http\Controllers\AdminController::class, 'work'])->name('admin.work');
    Route::post('/work', [\App\Http\Controllers\AdminController::class, 'storeWork'])->name('admin.work.store');
    Route::delete('/work/{workExperience}', [\App\Http\Controllers\AdminController::class, 'deleteWork'])->name('admin.work.delete');

    Route::get('/testimonials', [\App\Http\Controllers\AdminController::class, 'testimonials'])->name('admin.testimonials');
    Route::post('/testimonials', [\App\Http\Controllers\AdminController::class, 'storeTestimonial'])->name('admin.testimonials.store');
    Route::delete('/testimonials/{testimonial}', [\App\Http\Controllers\AdminController::class, 'deleteTestimonial'])->name('admin.testimonials.delete');

    Route::get('/services', [\App\Http\Controllers\AdminController::class, 'services'])->name('admin.services');
    Route::post('/services', [\App\Http\Controllers\AdminController::class, 'storeService'])->name('admin.services.store');
    Route::delete('/services/{service}', [\App\Http\Controllers\AdminController::class, 'deleteService'])->name('admin.services.delete');

    Route::get('/counters', [\App\Http\Controllers\AdminController::class, 'counters'])->name('admin.counters');
    Route::post('/counters', [\App\Http\Controllers\AdminController::class, 'storeCounter'])->name('admin.counters.store');
    Route::delete('/counters/{counter}', [\App\Http\Controllers\AdminController::class, 'deleteCounter'])->name('admin.counters.delete');

    Route::get('/brands', [\App\Http\Controllers\AdminController::class, 'brands'])->name('admin.brands');
    Route::post('/brands', [\App\Http\Controllers\AdminController::class, 'storeBrand'])->name('admin.brands.store');
    Route::delete('/brands/{brand}', [\App\Http\Controllers\AdminController::class, 'deleteBrand'])->name('admin.brands.delete');
});
