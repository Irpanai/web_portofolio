<?php

use App\Http\Controllers\AiChatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CmsController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\TelegramWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CmsController::class, 'index']);
Route::get('/journey', [CmsController::class, 'journey'])->name('journey');
Route::get('/projects/{id}', [CmsController::class, 'showProject'])->name('projects.show');
Route::get('/notes', [CmsController::class, 'notes'])->name('notes.index');
Route::get('/notes/{slug}', [CmsController::class, 'showNote'])->name('notes.show');
Route::get('/feed.xml', [CmsController::class, 'feed'])->name('notes.feed');
Route::get('/certificates', [CmsController::class, 'certificates'])->name('certificates.index');
Route::get('/resume', [CmsController::class, 'resume'])->name('resume.show');
Route::get('/now', [CmsController::class, 'now'])->name('now.show');
Route::get('/book', [CmsController::class, 'book'])->name('book.show');
Route::post('/book', [InquiryController::class, 'storeBooking'])->middleware('throttle:10,1')->name('book.store');
Route::get('/api/pagespeed', [CmsController::class, 'pagespeedMetrics'])->middleware('throttle:20,1')->name('pagespeed.metrics');
Route::get('/status', [CmsController::class, 'status'])->name('status.show');
Route::get('/match', [CmsController::class, 'match'])->name('match.show');
Route::post('/match', [AiChatController::class, 'matchmaker'])->middleware('throttle:15,1')->name('match.analyze');
Route::get('/track/{code?}', [CmsController::class, 'track'])->name('track.show');
Route::get('/guestbook', [CmsController::class, 'guestbook'])->name('guestbook.index');
Route::post('/guestbook', [CmsController::class, 'storeGuestbook'])->middleware('throttle:10,1')->name('guestbook.store');
Route::get('/og/{type}/{slug}', [CmsController::class, 'ogImage'])->name('og.image');
Route::post('/react', [CmsController::class, 'react'])->middleware('throttle:30,1')->name('react.store');
Route::get('/card', [CmsController::class, 'card'])->name('card.show');
Route::get('/card/vcard', [CmsController::class, 'downloadVcard'])->name('card.vcard');
Route::get('/cv', [CmsController::class, 'viewCv'])->name('cv.view');
Route::get('/download-cv', [CmsController::class, 'downloadCv'])->name('cv.download');
Route::get('/sitemap.xml', [CmsController::class, 'sitemap'])->name('sitemap');
Route::view('/offline', 'offline')->name('offline');

// Inquiry, Testimonials & AI Chat Routes
Route::post('/inquiry', [InquiryController::class, 'store'])->name('inquiry.store');
Route::post('/testimonials', [CmsController::class, 'submitTestimonial'])->middleware('throttle:10,1')->name('testimonials.store');
Route::post('/chat', [AiChatController::class, 'chat'])->middleware('throttle:25,1')->name('ai.chat');
Route::post('/telegram/webhook', [TelegramWebhookController::class, 'handle'])->name('telegram.webhook');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [CmsController::class, 'dashboard'])->name('dashboard');
    Route::post('/dashboard/save', [CmsController::class, 'save'])->name('dashboard.save');
    Route::post('/dashboard/account/update', [AuthController::class, 'updateAccount'])->name('dashboard.account.update');
    Route::post('/dashboard/analytics/reset', [CmsController::class, 'resetAnalytics'])->name('dashboard.analytics.reset');
    Route::post('/dashboard/cache/clear', [CmsController::class, 'clearCache'])->name('dashboard.cache.clear');
    Route::post('/dashboard/test-telegram', [CmsController::class, 'testTelegram'])->name('dashboard.test.telegram');
    Route::post('/dashboard/telegram/set-webhook', [TelegramWebhookController::class, 'setWebhook'])->name('dashboard.telegram.webhook');
    Route::get('/dashboard/export-json', [CmsController::class, 'exportJson'])->name('dashboard.export');
    Route::post('/dashboard/import-json', [CmsController::class, 'importJson'])->name('dashboard.import');
    Route::post('/dashboard/upload-image', [CmsController::class, 'uploadImage'])->name('dashboard.upload.image');
    Route::post('/dashboard/upload-hero', [CmsController::class, 'uploadHeroImage'])->name('dashboard.upload.hero');
    Route::post('/dashboard/remove-hero', [CmsController::class, 'removeHeroImage'])->name('dashboard.remove.hero');
    Route::post('/dashboard/upload-cv', [CmsController::class, 'uploadCv'])->name('dashboard.upload.cv');

    // Manage inquiries
    Route::post('/dashboard/inquiries/{id}/read', [InquiryController::class, 'markAsRead'])->name('inquiry.read');
    Route::post('/dashboard/inquiries/{id}/status', [InquiryController::class, 'updateStatus'])->name('inquiry.status');
    Route::post('/dashboard/inquiries/{id}/reply', [InquiryController::class, 'reply'])->name('inquiry.reply');
    Route::delete('/dashboard/inquiries/{id}', [InquiryController::class, 'destroy'])->name('inquiry.destroy');

    // Manage AI chat logs
    Route::get('/dashboard/chat-logs/export', [AiChatController::class, 'exportLogs'])->name('chatlogs.export');
    Route::delete('/dashboard/chat-logs', [AiChatController::class, 'clearLogs'])->name('chatlogs.clear');
    Route::delete('/dashboard/chat-logs/{id}', [AiChatController::class, 'destroyLog'])->name('chatlogs.destroy');

    // Manage submitted testimonials
    Route::post('/dashboard/testimonials/{id}/status', [CmsController::class, 'moderateTestimonial'])->name('testimonials.status');
    Route::delete('/dashboard/testimonials/{id}', [CmsController::class, 'deleteTestimonial'])->name('testimonials.destroy');

    // Manage client project tracker & guestbook
    Route::post('/dashboard/tracker', [CmsController::class, 'storeClientProject'])->name('tracker.store');
    Route::delete('/dashboard/tracker/{id}', [CmsController::class, 'deleteClientProject'])->name('tracker.destroy');
    Route::delete('/dashboard/guestbook/{id}', [CmsController::class, 'deleteGuestbook'])->name('guestbook.destroy');
});

if (app()->environment('local')) {
    Route::get('/preview-error/{code}', function (string $code) {
        abort_unless(in_array($code, ['404', '500', '503'], true), 404);

        return response()->view("errors.{$code}", [], (int) $code);
    });
}
