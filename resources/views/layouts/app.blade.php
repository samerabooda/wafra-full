<!DOCTYPE html>
<html lang="ar" dir="rtl" id="html-root">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#0A1628">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="وفرة الخليجية">
<meta name="mobile-web-app-capable" content="yes">
<title>{{ config('app.name', 'وفرة الخليجية') }} — @yield('title','لوحة المتابعة')</title>

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700;800;900&family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<!-- SheetJS with cell styling (Excel import/export, colors + borders) -->
<script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>
<!-- jsPDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

{{-- Document root on this cPanel account is the repo root itself (public_html/),
     not public_html/public/. So the static assets live at /css/app-core.css
     and /js/app-core.js (repo root), and filemtime() reads from base_path(),
     not public_path(). Verified via curl against the live domain: 200, not 404.
     Falling back to time() would churn the cache on every request; 0 lets the
     ?v=0 persist across requests until the next deploy, which is the whole
     point of a filemtime-based cache buster. --}}
<link rel="stylesheet" href="{{ asset("css/app-core.css") }}?v={{ @filemtime(base_path("css/app-core.css")) ?: 0 }}">

@stack('styles')
</head>
<body>

{{-- ── Page-load animated splash (globe spins 2 s then fades) ── --}}
@include('partials.splash')

<div class="app-layout">

  {{-- SIDEBAR --}}
  <aside class="sidebar">

    {{-- User chip at TOP (above logo) — click to open profile --}}
    <div class="sb-user-top">
      <div class="user-chip" title="الملف الشخصي / Profile">
        <div class="user-avatar" id="sb-avatar" style="overflow:hidden">م</div>
        <div class="user-name" id="sb-username">—</div>
        <div class="user-role" id="sb-role">—</div>
        <a href="{{ route('profile.index') }}" class="user-edit-btn" data-i18n="nav.edit_profile">✏️ تعديل الملف</a>
      </div>
    </div>

    <div class="sb-header">
      <img src="{{ asset('logo.png').'?v='.@filemtime(base_path('logo.png')) }}" class="sb-logo" alt="وفرة الخليجية للخدمات المالية"
           onclick="logoRefresh()" style="cursor:pointer" title="تحديث الصفحة 🔄 / Refresh">
      {{-- Company name removed: it is already part of the logo (saves vertical space) --}}
    </div>

    <nav class="sb-nav">
      <div class="nav-section" data-i18n="nav.sec.main">الرئيسية</div>
      <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span>🏠</span> <span data-i18n="nav.dashboard">لوحة المتابعة</span>
      </a>
      <div class="nav-section" data-i18n="nav.sec.cards">🗂 كروت العمولة</div>
      <a href="{{ route('cards.index') }}" class="nav-item {{ request()->routeIs('cards.*') ? 'active' : '' }}">
        <span>🗂</span> <span data-i18n="nav.cards">كروت العمولة</span>
        <span class="nav-badge" id="sb-cards-count">—</span>
      </a>

      <div class="nav-section" data-i18n="nav.sec.cc">📞 مركز الاتصال</div>
      @php $__isCc = auth()->user()?->isCallCenterStaff(); @endphp
      @if($__isCc)
      {{-- Call-Center branch staff + Finance Admin → full hub (create & send cards) --}}
      <a href="{{ route('callcenter.index') }}" class="nav-item {{ request()->routeIs('callcenter.index') ? 'active' : '' }}">
        <span>📞</span> <span data-i18n="nav.cc">مركز الاتصال</span>
        <span class="nav-badge" id="sb-cc-count">—</span>
        <span class="nav-badge orange" id="sb-cc-pending" style="display:none">0</span>
      </a>
      @endif
      {{-- Primary CC entry for branch managers (and shared with CC staff + Finance Admin):
           the CRM follow-up list — NOT the account-opening form. --}}
      <a href="{{ route('callcenter.followup') }}" class="nav-item {{ request()->routeIs('callcenter.followup') ? 'active' : '' }}">
        <span>🕒</span> <span data-i18n="nav.cc.followup">العملاء قيد المتابعة</span>
        <span class="nav-badge orange" id="sb-cc-pending" style="display:none">0</span>
      </a>

      <div class="nav-section" data-i18n="nav.sec.reports">📈 التقارير</div>
      <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
        <span>📈</span> <span data-i18n="nav.reports">التقارير</span>
      </a>

      <div class="nav-section" data-i18n="nav.sec.admin">الإدارة</div>
      <a href="{{ route('settings.index') }}" class="nav-item {{ request()->routeIs('settings.*') || request()->routeIs('employees.*') || request()->routeIs('managers.*') || request()->routeIs('branches.*') || request()->routeIs('permissions.*') ? 'active' : '' }}">
        <span>⚙️</span> <span data-i18n="nav.settings">الإعدادات</span>
        <span class="nav-badge orange" id="sb-pending-count" style="display:none">0</span>
      </a>
      @if(auth()->user()?->isFinanceAdmin())
      <a href="{{ route('import.index') }}" class="nav-item {{ request()->routeIs('import.*') ? 'active' : '' }}">
        <span>📥</span> <span data-i18n="nav.import">استيراد بيانات</span>
      </a>
      @endif

      <a href="{{ route('guide.index') }}" class="nav-item {{ request()->routeIs('guide.*') ? 'active' : '' }}"
         style="color:rgba(255,255,255,.55)">
        <span>📖</span>
        <span data-i18n="nav.guide">دليل التشغيل</span>
      </a>
    </nav>

    <div class="sb-footer">
      {{-- Prominent logout button --}}
      <a href="{{ route('auth.logout') }}"
         onclick="event.preventDefault(); doLogout()"
         style="
           display:flex;align-items:center;justify-content:center;gap:7px;
           margin-top:8px;padding:9px 14px;border-radius:9px;
           background:rgba(232,69,69,.1);border:1px solid rgba(232,69,69,.25);
           color:rgba(232,69,69,.8);font-size:13px;font-weight:700;
           cursor:pointer;text-decoration:none;width:100%;
           transition:all .18s;
         "
         onmouseover="this.style.background='rgba(232,69,69,.18)';this.style.color='#e84545'"
         onmouseout="this.style.background='rgba(232,69,69,.1)';this.style.color='rgba(232,69,69,.8)'"
         id="sidebar-logout-btn">
        <span style="font-size:16px">🚪</span>
        <span data-i18n="nav.logout">تسجيل الخروج</span>
      </a>
      <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display:none">
        @csrf
      </form>
    </div>
  </aside>

  {{-- MAIN CONTENT --}}
  <div class="main-wrap">
    <header class="topbar">
      <div class="tb-left">
        @unless(request()->routeIs('dashboard'))
        <button onclick="goBack()" title="رجوع / Back"
                style="display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.25);color:#fff;font-weight:700;font-size:13px;padding:8px 13px;border-radius:10px;cursor:pointer;white-space:nowrap;transition:background .15s"
                onmouseover="this.style.background='rgba(255,255,255,.22)'" onmouseout="this.style.background='rgba(255,255,255,.12)'">
          <span style="font-size:15px">→</span> <span data-i18n="btn.back">رجوع</span>
        </button>
        @endunless
        <img src="{{ asset('logo.png').'?v='.@filemtime(base_path('logo.png')) }}" class="tb-logo" alt="وفرة الخليجية للخدمات المالية"
             onclick="logoRefresh()" style="cursor:pointer" title="تحديث الصفحة 🔄 / Refresh">
        <div>
          <div class="tb-title">@yield('page-title', 'لوحة المتابعة')</div>
          <div class="tb-sub"><span data-i18n="company.short">وفرة الخليجية</span> / <span id="tb-branch" data-i18n="tb.dept">الإدارة المالية</span></div>
        </div>
      </div>
      <div class="tb-right">
        @yield('topbar-actions')
        <div id="nb-wrap" style="position:relative;display:none">
          <button class="theme-toggle" id="nb-btn" onclick="nbToggle()" title="التنبيهات / Notifications" style="position:relative;font-size:16px">🔔<span id="nb-count" style="display:none;position:absolute;top:-7px;right:-7px;background:#e05050;color:#fff;font-size:9px;font-weight:800;min-width:16px;height:16px;border-radius:9px;align-items:center;justify-content:center;padding:0 3px;box-shadow:0 2px 6px rgba(0,0,0,.3)">0</span></button>
          <div id="nb-pop" class="nb-pop" style="display:none"></div>
        </div>
        <a id="mb-wrap" href="{{ route('notifications.inbox') }}" class="theme-toggle" title="صندوق البريد / Mailbox" style="position:relative;display:none;font-size:16px;text-decoration:none;display:none;align-items:center;justify-content:center"><svg width="19" height="19" viewBox="0 0 24 24" style="filter:drop-shadow(0 1px 2px rgba(0,0,0,.35))"><defs><linearGradient id="goldEnv" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFE082"/><stop offset="1" stop-color="#E6A817"/></linearGradient></defs><path fill="url(#goldEnv)" d="M2 6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v.35l-9.47 5.92a1 1 0 0 1-1.06 0L2 6.35V6Z"/><path fill="url(#goldEnv)" d="M22 8.6V18a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.6l8.94 5.59a2 2 0 0 0 2.12 0L22 8.6Z"/></svg><span id="mb-count" style="display:none;position:absolute;top:-7px;right:-7px;background:#e05050;color:#fff;font-size:9px;font-weight:800;min-width:16px;height:16px;border-radius:9px;align-items:center;justify-content:center;padding:0 3px;box-shadow:0 2px 6px rgba(0,0,0,.3)">0</span></a>
        <a href="{{ route('cards.create') }}" class="tb-btn success">➕ <span data-i18n="btn.newcard">كرت جديد</span></a>
        <a href="{{ route('cards.edit-search') }}" class="tb-btn" style="color:var(--or);border-color:rgba(245,166,35,.3)">✏️ <span data-i18n="btn.edit">تعديل</span></a>
        <button class="lang-toggle-btn" onclick="toggleLang()" id="lang-btn" title="Switch Language / تغيير اللغة">
          <span class="lang-flag" id="lang-flag">🇬🇧</span><span id="lang-label">EN</span>
        </button>
        <button class="theme-toggle" onclick="toggleTheme()" id="theme-btn">🌙</button>
      </div>
    </header>

    <main class="page-body">
      @if(session('success'))
        <div class="alert alert-success show" style="margin-bottom:16px">
          ✅ {{ session('success') }}
        </div>
      @endif
      @if(session('error'))
        <div class="alert alert-error show" style="margin-bottom:16px">
          ❌ {{ session('error') }}
        </div>
      @endif

      @yield('content')
    </main>
  </div>
</div>

{{-- Toast container --}}
<div class="toast-container" id="toast-container"></div>

{{-- Shared JS --}}
<script>
// ═══ WG bridge — Blade-rendered constants the core JS reads at runtime ═══
// Only values that NEED the server stay inline. Everything else lives in
// /public/js/app-core.js (cacheable, browser-stored, Cloudflare-stored).
@php
  // The user's photo used to live inline here as a base64 data URL — up to
  // 2.7MB on EVERY page load for an avatar that never changes between saves.
  // Now the bridge only carries a tiny boolean + a cheap version string;
  // the binary comes from /api/me/photo with its own private cache + ETag.
  $__cu = [];
  if (auth()->user()) {
    $__u  = auth()->user();
    $__cu = $__u->only('id','name','email','role','branch_id');
    $__cu['has_photo'] = !empty($__u->photo);
    $__cu['photo_v']   = \App\Http\Controllers\Api\ProfileController::photoVersion($__u);
    $__br = $__u->branch;
    $__cu['branch'] = $__br ? ['id' => $__br->id, 'name_ar' => $__br->name_ar, 'name_en' => $__br->name_en, 'is_call_center' => (bool) ($__br->is_call_center ?? false)] : null;
  }
@endphp
window.WG = {
  apiBase:      '{{ url("/api") }}',
  apiTokenInit: '{{ session("api_token", "") }}',
  currentUser:  @json($__cu),
  routes: {
    login:              '{{ route("auth.login") }}',
    logout:             '{{ route("auth.logout") }}',
    dashboard:          '{{ route("dashboard") }}',
    cards:              '{{ route("cards.index") }}',
    cardsModified:      '{{ route("cards.modified") }}',
    cardsTree:          '{{ route("cards.tree") }}',
    reports:            '{{ route("reports.index") }}',
    reportsDynamic:     '{{ route("reports.dynamic") }}',
    employees:          '{{ route("employees.index") }}',
    settings:           '{{ route("settings.index") }}',
    import:             '{{ route("import.index") }}',
    managers:           '{{ route("managers.index") }}',
    permissions:        '{{ route("permissions.index") }}',
    guide:              '{{ route("guide.index") }}',
    profile:            '{{ route("profile.index") }}',
    notificationsInbox: '{{ route("notifications.inbox") }}',
    cc:                 '{{ auth()->user()?->isCallCenterStaff() ? route("callcenter.index") : route("callcenter.followup") }}',
  },
};
</script>
{{-- No 'defer' — per-page scripts in @stack('scripts') and @section('content')
     expect api(), CURRENT_USER, toast() and friends to exist as they parse.
     A sync src= blocks parsing just long enough for app-core.js to run first.
     filemtime reads from base_path() — the file lives at the repo root (/js/),
     not public/js/, because document root is public_html/ on this cPanel. --}}
<script src="{{ asset('js/app-core.js') }}?v={{ @filemtime(base_path('js/app-core.js')) ?: 0 }}"></script>




@stack('scripts')

{{-- ████ MOBILE UI ████ --}}
<div class="mob-header" id="mob-header">
  <button class="mob-burger" onclick="toggleMobSidebar()">☰</button>
  <div class="mob-logo-row">
    <img src="{{ asset('logo.png').'?v='.@filemtime(base_path('logo.png')) }}" class="mob-logo" alt="وفرة الخليجية للخدمات المالية"
         onclick="logoRefresh()" style="cursor:pointer">
    <div class="mob-title"><span data-i18n="company.short">وفرة الخليجية</span><small id="mob-pg-title">لوحة المتابعة</small></div>
  </div>
  <div style="display:flex;gap:5px;align-items:center">
    <button class="lang-toggle-btn" onclick="toggleLang()" id="lang-btn-mob" style="padding:4px 8px;font-size:11px">
      <span id="lang-flag-mob">🇬🇧</span><span id="lang-label-mob">EN</span>
    </button>
    <button class="mob-theme-btn" onclick="toggleTheme()" id="mob-theme-btn">🌙</button>
  </div>
</div>

<div class="mob-overlay" id="mob-overlay" onclick="closeMobSidebar()"></div>

<div class="mob-bottom-nav" id="mob-bottom-nav">
  <div class="mob-nav-items">
    <button class="mob-nav-item on" id="mbn-d" onclick="mobGo('d','mbn-d')">
      <span class="mob-nav-icon">🏠</span>
      <span class="mob-nav-lbl" data-i18n="mob.home">الرئيسية</span>
    </button>
    <button class="mob-nav-item" id="mbn-c" onclick="mobGo('c','mbn-c')">
      <span class="mob-nav-icon">🗂</span>
      <span class="mob-nav-lbl" data-i18n="mob.cards">الكروت</span>
      <span class="mob-nav-dot" id="mbn-dot-c"></span>
    </button>
    <button class="mob-nav-item" id="mbn-r" onclick="mobGo('r','mbn-r')">
      <span class="mob-nav-icon">📈</span>
      <span class="mob-nav-lbl" data-i18n="mob.reports">التقارير</span>
    </button>
    <button class="mob-nav-item" id="mbn-e" onclick="mobGo('e','mbn-e')">
      <span class="mob-nav-icon">👥</span>
      <span class="mob-nav-lbl" data-i18n="mob.employees">الموظفون</span>
    </button>
    <button class="mob-nav-item" id="mbn-more" onclick="toggleMobMore()">
      <span class="mob-nav-icon">⋯</span>
      <span class="mob-nav-lbl" data-i18n="mob.more">المزيد</span>
      <span class="mob-nav-dot" id="mbn-dot-more"></span>
    </button>
  </div>
</div>

<div class="mob-more-sheet" id="mob-more-sheet">
  <div class="mob-sheet-handle"></div>
  <div class="mob-sheet-grid">
    <div class="mob-sheet-item" onclick="mobGo('cc');closeMobMore()">
      @if(auth()->user()?->isCallCenterStaff())
      <div class="mob-sheet-ico">📞</div><div class="mob-sheet-lbl" data-i18n="nav.cc">مركز الاتصال</div>
      @else
      <div class="mob-sheet-ico">📩</div><div class="mob-sheet-lbl" data-i18n="nav.cc.pending">كروت CC الواردة</div>
      @endif
    </div>
    <div class="mob-sheet-item" onclick="mobGo('m');closeMobMore()">
      <div class="mob-sheet-ico">✏️</div><div class="mob-sheet-lbl" data-i18n="mob.modified">المعدّلة</div>
    </div>
    <div class="mob-sheet-item" onclick="mobGo('tree');closeMobMore()">
      <div class="mob-sheet-ico">🌳</div><div class="mob-sheet-lbl" data-i18n="mob.tree">شجرة الحسابات</div>
    </div>
    <div class="mob-sheet-item" onclick="mobGo('dynamic');closeMobMore()">
      <div class="mob-sheet-ico">🔧</div><div class="mob-sheet-lbl" data-i18n="mob.dynamic">تقرير ديناميكي</div>
    </div>
    <div class="mob-sheet-item" onclick="mobGo('settings');closeMobMore()">
      <div class="mob-sheet-ico">⚙️</div><div class="mob-sheet-lbl" data-i18n="nav.settings">الإعدادات</div>
    </div>
    <div class="mob-sheet-item" onclick="mobGo('inbox');closeMobMore()">
      <div class="mob-sheet-ico">✉️</div><div class="mob-sheet-lbl" data-i18n="nav.inbox">صندوق البريد</div>
    </div>
    <div class="mob-sheet-item" onclick="mobGo('profile');closeMobMore()">
      <div class="mob-sheet-ico">👤</div><div class="mob-sheet-lbl" data-i18n="nav.profile">الملف الشخصي</div>
    </div>
    <div class="mob-sheet-item" onclick="mobGo('guide');closeMobMore()">
      <div class="mob-sheet-ico">📖</div><div class="mob-sheet-lbl" data-i18n="nav.guide">دليل التشغيل</div>
    </div>
    @if(auth()->user()?->isFinanceAdmin())
    <div class="mob-sheet-item" onclick="mobGo('import');closeMobMore()">
      <div class="mob-sheet-ico">📥</div><div class="mob-sheet-lbl" data-i18n="mob.import">استيراد</div>
    </div>
    @endif
    <div class="mob-sheet-item" onclick="doLogout()">
      <div class="mob-sheet-ico">🚪</div><div class="mob-sheet-lbl" data-i18n="mob.logout">خروج</div>
    </div>
  </div>
</div>
<div class="mob-overlay" id="mob-sheet-overlay" onclick="closeMobMore()" style="display:none;z-index:1598"></div>


{{-- ══ Forced first-login password change ══ --}}
<div id="fpwd-overlay" style="display:none;position:fixed;inset:0;background:rgba(5,12,22,.82);backdrop-filter:blur(4px);z-index:99999;align-items:center;justify-content:center;padding:16px">
  <div style="background:var(--bg3);border:1px solid var(--brd1);border-radius:18px;max-width:440px;width:100%;padding:24px;box-shadow:0 20px 60px rgba(0,0,0,.5)">
    <div style="font-size:18px;font-weight:800;margin-bottom:4px">🔒 <span id="fpwd-t">تغيير كلمة المرور مطلوب</span></div>
    <div style="font-size:12px;color:var(--mu);margin-bottom:16px" id="fpwd-sub">لأمان حسابك، يجب تعيين كلمة مرور جديدة قبل المتابعة.</div>
    <div id="fpwd-err" class="alert alert-error" style="display:none;margin-bottom:12px"></div>
    <div id="fpwd-ok"  class="alert alert-success" style="display:none;margin-bottom:12px"></div>
    <div style="display:flex;flex-direction:column;gap:11px">
      <input type="password" id="fpwd-cur" class="form-control" placeholder="كلمة المرور الحالية / Current password" autocomplete="current-password">
      <input type="password" id="fpwd-new" class="form-control" placeholder="كلمة المرور الجديدة (8 أحرف+) / New password" autocomplete="new-password">
      <input type="password" id="fpwd-cnf" class="form-control" placeholder="تأكيد كلمة المرور الجديدة / Confirm" autocomplete="new-password">
    </div>
    <button class="btn btn-primary" style="width:100%;margin-top:16px" onclick="submitForcePwd()" id="fpwd-btn">✅ تغيير ومتابعة</button>
  </div>
</div>

</body>
</html>
