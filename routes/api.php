<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{
    AuthController,
    CommissionCardController,
    CallCenterController,
    EmployeeController,
    ManagerController,
    ImportController,
    BranchController,
    SettingsController,
    ProfileController,
    NotificationController,
};

/*
|──────────────────────────────────────────────────────────────
|  WAFRA GULF — API Routes
|  Base URL : /api
|  Auth     : Bearer Token (Laravel Sanctum)
|──────────────────────────────────────────────────────────────
*/

// ── Public routes (no authentication) — rate-limited to stop brute-force ──
Route::prefix('auth')->middleware('throttle:12,1')->group(function () {
    Route::post('register',         [AuthController::class, 'register']);        // FA first-time only
    Route::post('login',            [AuthController::class, 'login']);
    Route::post('check-invite',     [AuthController::class, 'checkInvite']);     // validate invite email
    Route::post('register-invite',  [AuthController::class, 'registerViaInvite']); // branch manager self-signup
});


// Public: stats for login page brand section (no auth needed)
Route::get('cards/stats', function () {
    return response()->json([
        'success'         => true,
        'total'           => \App\Models\CommissionCard::count(),
        'initial_deposit' => (float) \App\Models\CommissionCard::sum('initial_deposit'),
    ]);
});

// ── Protected routes ──────────────────────────────────────────
Route::middleware(['auth:sanctum', 'active.user', 'force.pwd'])->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('logout',          [AuthController::class, 'logout']);
        Route::post('change-password', [AuthController::class, 'changePassword']);
        Route::get('me',               [AuthController::class, 'me']);
    });

    // ── Own profile (any authenticated user) ──────────────────
    Route::get('profile',           [ProfileController::class, 'show']);
    // Binary avatar for the current user — served with ETag + Cache-Control
    // private so each session caches its own avatar, bypassing the HTML payload.
    Route::get('me/photo',          [ProfileController::class, 'mePhoto']);
    Route::put('profile',           [ProfileController::class, 'update']);
    Route::post('profile/photo',    [ProfileController::class, 'photo']);
    Route::delete('profile/photo',  [ProfileController::class, 'removePhoto']);
    Route::put('profile/password',  [ProfileController::class, 'password']);

    // ── Commission Cards ──────────────────────────────────────
    Route::prefix('cards')->group(function () {

        Route::get('tree',          [CommissionCardController::class, 'tree'])
             ->middleware('permission:cards');

        Route::get('fast',          [CommissionCardController::class, 'fastList'])
             ->middleware('permission:cards');

        Route::get('distinct',      [CommissionCardController::class, 'distinctValues'])
             ->middleware('permission:cards');

        Route::get('counts',        [CommissionCardController::class, 'counts']);
        Route::get('summary',       [CommissionCardController::class, 'summary'])
             ->middleware('permission:reports');

        Route::get('over-limit',    [CommissionCardController::class, 'overLimit'])
             ->middleware('permission:reports');

        Route::get('cross-branch',  [CommissionCardController::class, 'crossBranch'])
             ->middleware('permission:reports');

        Route::get('report',        [CommissionCardController::class, 'report'])
             ->middleware('permission:reports');

        Route::get('modifications', [CommissionCardController::class, 'modifications'])
             ->middleware('permission:modified');

        Route::get('modified-report', [CommissionCardController::class, 'modifiedReport'])
             ->middleware('permission:modified');

        Route::get('search-flat', [CommissionCardController::class, 'searchFlat'])
             ->middleware('permission:cards');

        Route::get('account-exists', [CommissionCardController::class, 'accountExists'])
             ->middleware('permission:cards');

        Route::get('account-name', [CommissionCardController::class, 'accountName'])
             ->middleware('permission:cards');

        Route::get('referrer-names', [CommissionCardController::class, 'referrerNames'])
             ->middleware('permission:cards');

        Route::post('referrer-name', [CommissionCardController::class, 'saveReferrer'])
             ->middleware('permission:cards');

        Route::post('referrer-names-bulk', [CommissionCardController::class, 'saveReferrersBulk'])
             ->middleware('permission:cards');

        Route::get('referrals', [CommissionCardController::class, 'referrals'])
             ->middleware('permission:reports');

        Route::get('/',             [CommissionCardController::class, 'index'])
             ->middleware('permission:cards');

        Route::get('{id}',          [CommissionCardController::class, 'show'])
             ->middleware('permission:cards');

        Route::post('/',            [CommissionCardController::class, 'store'])
             ->middleware('permission:create_card');

        Route::put('{id}',          [CommissionCardController::class, 'update'])
             ->middleware('permission:edit_card');

        Route::delete('{id}',       [CommissionCardController::class, 'destroy'])
             ->middleware('role:finance_admin');
    });

    // ── Employees ─────────────────────────────────────────────
    Route::prefix('employees')->group(function () {

        Route::get('pending',        [EmployeeController::class, 'pending'])
             ->middleware('role:finance_admin');

        Route::get('/',              [EmployeeController::class, 'index']);
        Route::get('{id}',           [EmployeeController::class, 'show']);

        Route::post('/',             [EmployeeController::class, 'store'])
             ->middleware('permission:employees');

        Route::put('{id}',           [EmployeeController::class, 'update'])
             ->middleware('permission:employees');

        Route::put('{id}/approve',   [EmployeeController::class, 'approve'])
             ->middleware('role:finance_admin');

        Route::put('{id}/reject',    [EmployeeController::class, 'reject'])
             ->middleware('role:finance_admin');

        Route::delete('{id}',        [EmployeeController::class, 'destroy'])
             ->middleware('permission:employees');
    });

    // ── Managers (Finance Admin only) ─────────────────────────
    Route::prefix('managers')->middleware('role:finance_admin')->group(function () {
        Route::get('/',                       [ManagerController::class, 'index']);
        Route::post('/',                      [ManagerController::class, 'store']);
        Route::put('{id}',                    [ManagerController::class, 'update']);
        Route::delete('{id}',                 [ManagerController::class, 'destroy']);
        Route::post('{id}/reset-password',    [ManagerController::class, 'resetPassword']);
    });

    // ── Manager Invites (Finance Admin only) ──────────────────
    Route::prefix('manager-invites')->middleware('role:finance_admin')->group(function () {
        Route::get('/',       [ManagerController::class, 'invites']);
        Route::post('/',      [ManagerController::class, 'storeInvite']);
        Route::delete('{id}', [ManagerController::class, 'destroyInvite']);
    });

    // ── Branches ──────────────────────────────────────────────
    Route::prefix('branches')->group(function () {
        Route::get('/',        [BranchController::class, 'index']);
        Route::get('{id}',     [BranchController::class, 'show']);
        Route::post('/',       [BranchController::class, 'store'])
             ->middleware('role:finance_admin');
        Route::put('{id}',     [BranchController::class, 'update'])
             ->middleware('role:finance_admin');
        Route::delete('{id}',  [BranchController::class, 'destroy'])
             ->middleware('role:finance_admin');
    });

    // ── Call Center ───────────────────────────────────────────
    Route::prefix('cc')->group(function () {
        // CC creates / edits / sends cards
        Route::post('cards',                  [CallCenterController::class, 'store']);
        Route::put('cards/{id}',              [CallCenterController::class, 'update']);          // edit draft before send
        Route::post('cards/{id}/delete-secure',[CallCenterController::class, 'deleteSecure']);   // delete w/ password
        Route::post('cards/{id}/send',        [CallCenterController::class, 'send']);
        Route::post('cards/{id}/resend',      [CallCenterController::class, 'resend']);

        // Branch responds to CC leads
        Route::put('cards/{id}/accept',   [CallCenterController::class, 'accept']);    // legacy / back-compat
        Route::put('cards/{id}/followup', [CallCenterController::class, 'followup']);  // log an update (still in progress)
        Route::put('cards/{id}/decline',  [CallCenterController::class, 'decline']);   // customer refused (terminal)
        Route::put('cards/{id}/reject',   [CallCenterController::class, 'reject']);    // branch bounces lead back to CC
        Route::put('cards/{id}/complete', [CallCenterController::class, 'complete']);  // account opened

        // Listings
        Route::get('pending-count',       [CallCenterController::class, 'pendingCount']); // lightweight badge count
        Route::get('pending',             [CallCenterController::class, 'pending']);   // branch: incoming
        Route::get('leads',               [CallCenterController::class, 'leads']);     // shared: follow-up list
        Route::get('cards/{id}/followups',[CallCenterController::class, 'followups']); // a lead's call log
        Route::get('sent',                [CallCenterController::class, 'sent']);      // cc: sent cards

        // CC manager dashboard aggregates (KPIs + per-branch leaderboard)
        Route::get('dashboard',           [CallCenterController::class, 'ccDashboard']);

        // Notifications
        Route::get('notifications',            [CallCenterController::class, 'notifications']);
        Route::put('notifications/read-all',   [CallCenterController::class, 'markAllRead']);
        Route::put('notifications/{id}/read',  [CallCenterController::class, 'markRead']);
    });

    // ── Manager Notifications (per-user, accurate tracker) ────
    Route::prefix('notifications')->group(function () {
        Route::get('/',              [NotificationController::class, 'index']);
        Route::get('unread-count',   [NotificationController::class, 'unreadCount']);
        Route::get('inbox',          [NotificationController::class, 'inbox']);
        Route::post('read-all',      [NotificationController::class, 'readAll']);
        Route::post('{id}/read',     [NotificationController::class, 'markRead']);
        Route::post('{id}/act',      [NotificationController::class, 'act']);
        Route::get('tracker',        [NotificationController::class, 'tracker'])
             ->middleware('role:finance_admin');
    });

    // ── Import ────────────────────────────────────────────────
    // Import — Finance Admin ONLY
    Route::prefix('import')->middleware('role:finance_admin')->group(function () {
        Route::post('/',      [ImportController::class, 'import']);
        Route::get('batches', [ImportController::class, 'batches']);
    });

    // ── Settings (Lookup tables) ──────────────────────────────
    Route::prefix('settings')->group(function () {
        Route::get('/', [SettingsController::class, 'index']);

        // Finance Admin only for write operations
        Route::post('account-types',         [SettingsController::class, 'storeAccountType'])
             ->middleware('role:finance_admin');
        Route::delete('account-types/{id}',  [SettingsController::class, 'destroyAccountType'])
             ->middleware('role:finance_admin');

        Route::post('account-statuses',       [SettingsController::class, 'storeAccountStatus'])
             ->middleware('role:finance_admin');
        Route::delete('account-statuses/{id}',[SettingsController::class, 'destroyAccountStatus'])
             ->middleware('role:finance_admin');

        Route::post('trading-types',          [SettingsController::class, 'storeTradingType'])
             ->middleware('role:finance_admin');
        Route::delete('trading-types/{id}',   [SettingsController::class, 'destroyTradingType'])
             ->middleware('role:finance_admin');
    });
});
