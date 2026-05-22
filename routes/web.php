<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\UserFollowController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

// public homepage
Route::get('/', fn () => view('welcome'))->name('home');

// global search — full results page and JSON API for Cmd+K
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/api', [SearchController::class, 'api'])->name('search.api');

// Google OAuth
Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('auth.google.callback');

// onboarding (must be logged in to complete it)
Route::middleware('auth')->group(function () {
    Route::get('/onboarding',  fn () => view('onboarding'))->name('onboarding');
    Route::post('/onboarding', [\App\Http\Controllers\OnboardingController::class, 'store'])->name('onboarding.store');
});

// articles — static/create routes MUST come before {slug} wildcard to avoid conflicts
Route::get('/articles',              [ArticleController::class, 'index'])->name('articles.index');
Route::middleware('auth')->group(function () {
    Route::get('/articles/create',       [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles',             [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{slug}/edit',  [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{slug}',       [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{slug}',    [ArticleController::class, 'destroy'])->name('articles.destroy');
});
Route::get('/articles/{slug}',       [ArticleController::class, 'show'])->name('articles.show');

// Q&A — static/create routes MUST come before {question} wildcard
Route::get('/questions',              [QuestionController::class, 'index'])->name('questions.index');
Route::middleware('auth')->group(function () {
    Route::get('/questions/ask',          [QuestionController::class, 'create'])->name('questions.create');
    Route::post('/questions',             [QuestionController::class, 'store'])->name('questions.store');
    Route::delete('/questions/{question}',[QuestionController::class, 'destroy'])->name('questions.destroy');

    Route::post('/questions/{question}/answers',                    [AnswerController::class, 'store'])->name('answers.store');
    Route::post('/questions/{question}/answers/{answer}/accept',    [AnswerController::class, 'accept'])->name('answers.accept');
    Route::delete('/answers/{answer}',                              [AnswerController::class, 'destroy'])->name('answers.destroy');
});
Route::get('/questions/{question}',   [QuestionController::class, 'show'])->name('questions.show');

// documents — static/upload route MUST come before {document} wildcard
Route::get('/documents',                          [DocumentController::class, 'index'])->name('documents.index');
Route::middleware('auth')->group(function () {
    Route::get('/documents/upload',               [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents',                     [DocumentController::class, 'store'])->name('documents.store');
    Route::delete('/documents/{document}',        [DocumentController::class, 'destroy'])->name('documents.destroy');
});
Route::get('/documents/{document}',              [DocumentController::class, 'show'])->name('documents.show');
Route::get('/documents/{document}/download',     [DocumentController::class, 'download'])->name('documents.download');

// comments and votes (auth only)
Route::middleware('auth')->group(function () {
    Route::post('/comments',             [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/votes',                [VoteController::class, 'store'])->name('votes.store');
});

// bookmarks (auth only)
Route::middleware('auth')->group(function () {
    Route::get('/bookmarks',    [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/bookmarks',   [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');
});

// notifications (auth only)
Route::middleware('auth')->group(function () {
    Route::get('/notifications',                          [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}/read',      [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::get('/notifications/unread-count',             [NotificationController::class, 'unreadCount'])->name('notifications.unread');
});

// live username availability check (public so it works on the register modal too)
Route::get('/api/username/check', [UserProfileController::class, 'checkUsername'])->name('username.check');

// user profiles — public show, auth to edit
Route::get('/u/{username}', [UserProfileController::class, 'show'])->name('profile.show');
Route::middleware('auth')->group(function () {
    Route::get('/settings/profile',     [UserProfileController::class, 'edit'])->name('profile.edit.settings');
    Route::patch('/settings/profile',   [UserProfileController::class, 'update'])->name('profile.update.settings');
    Route::delete('/settings/avatar',   [UserProfileController::class, 'removeAvatar'])->name('profile.avatar.remove');
});

// people browse page and user follow toggle
Route::get('/people', [UserFollowController::class, 'people'])->name('people.index')->middleware('auth');
Route::post('/u/{user}/follow', [UserFollowController::class, 'toggle'])->name('users.follow')->middleware('auth');

// subject follow toggle
Route::post('/subjects/{subject}/follow', [SubjectController::class, 'follow'])->name('subjects.follow')->middleware('auth');

// authenticated app routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/home', [DashboardController::class, 'index'])->name('dashboard');

    // Breeze default profile routes — keep for email/password changes
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// polls — public read, auth to create/vote
Route::middleware('auth')->group(function () {
    Route::get('/polls/create',      [PollController::class, 'create'])->name('polls.create');
    Route::post('/polls',            [PollController::class, 'store'])->name('polls.store');
    Route::post('/polls/{poll}/vote',[PollController::class, 'vote'])->name('polls.vote');
});
Route::get('/polls/{poll}', [PollController::class, 'show'])->name('polls.show');

// admin panel (auth + admin role)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',                          [AdminController::class, 'index'])->name('index');
    Route::get('/users',                     [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{user}/role',       [AdminController::class, 'updateUserRole'])->name('users.role');
    Route::get('/content',                   [AdminController::class, 'content'])->name('content');
    Route::delete('/content',                [AdminController::class, 'deleteContent'])->name('content.delete');
    Route::get('/subjects',                  [AdminController::class, 'subjects'])->name('subjects');
    Route::post('/subjects',                 [AdminController::class, 'storeSubject'])->name('subjects.store');
    Route::patch('/subjects/{subject}',      [AdminController::class, 'updateSubject'])->name('subjects.update');
    Route::delete('/subjects/{subject}',     [AdminController::class, 'deleteSubject'])->name('subjects.delete');
    Route::get('/tags',                      [AdminController::class, 'tags'])->name('tags');
    Route::delete('/tags/{tag}',             [AdminController::class, 'deleteTag'])->name('tags.delete');
});

require __DIR__.'/auth.php';
