<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NexusController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/portal-auth', function () {
    return view('auth-portal'); 
})->name('portal-auth');

Route::post('/portal-auth/signin', [NexusController::class, 'login'])->name('auth.signin');
Route::post('/portal-auth/signup', [NexusController::class, 'register'])->name('auth.signup');

Route::get('/logout', [NexusController::class, 'logout'])->name('logout');

Route::get('/dashboard', [NexusController::class, 'dashboard'])->name('dashboard');
Route::get('/pitch/create', [NexusController::class, 'createPitch'])->name('pitch.create');
Route::post('/pitch/store', [NexusController::class, 'storePitch'])->name('pitch.store');
Route::get('/pitch/{id}', [NexusController::class, 'showPitch'])->name('pitch.show');
Route::post('/pitch/{id}/watchlist', [NexusController::class, 'toggleWatchlist'])->name('pitch.watchlist');

// Real-time Chat Routes
Route::get('/chat/conversations', [NexusController::class, 'getConversations'])->name('chat.conversations');
Route::get('/chat/messages/{pitch_id}/{other_user_id}', [NexusController::class, 'getMessages'])->name('chat.messages');
Route::post('/chat/send', [NexusController::class, 'sendMessage'])->name('chat.send');
Route::get('/chat/unread-count', [NexusController::class, 'getUnreadCount'])->name('chat.unread-count');
Route::post('/chat/mark-read', [NexusController::class, 'markRead'])->name('chat.mark-read');