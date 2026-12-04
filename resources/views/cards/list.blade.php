@extends('layouts.app')
@section('title','Commission Cards')
@section('page-title','Commission Cards')

@section('content')
@verbatim
<style>
.k{max-width:100%;margin:0 auto}
.k-top{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:14px}
.k-tab{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;border:1px solid var(--brd1);background:var(--bg2);color:var(--tx);transition:all .15s}
.k-tab:hover{border-color:var(--pri);color:var(--pri2)}
.k-tab.on{background:rgba(26,173,186,.14);border-color:rgba(26,173,186,.4);color:var(--pri2)}
.k-new{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:10px;font-size:13px;font-weight:800;text-decoration:none;background:linear-gradient(135deg,#22c97a,#179c5d);color:#fff;box-shadow:0 3px 12px rgba(34,201,122,.3)}
.k-new:hover{transform:translateY(-1px);color:#fff}
.k-badge{font-size:11px;color:var(--mu);background:var(--bg3);padding:5px 12px;border-radius:20px;border:1px solid var(--brd1)}
.k-kpis{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
.k-kpi{display:flex;align-items:center;gap:8px;padding:9px 14px;border-radius:12px;background:var(--card-bg);border:1px solid var(--card-brd);flex:1;min-width:120px}
.k-kpi-i{width:32px;height:32px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.k-kpi-v{font-size:1.1rem;font-weight:900;font-family:'JetBrains Mono',monospace;line-height:1}
.k-kpi-l{font-size:9px;color:var(--mu);text-transform:uppercase;letter-spacing:.4px;margin-top:2px}
.k-ins{display:flex;gap:8px;overflow-x:auto;padding-bottom:4px;margin-bottom:12px}
.k-ins-c{display:flex;gap:9px;align-items:center;padding:9px 13px;border-radius:11px;background:var(--card-bg);border:1px solid var(--card-brd);white-space:nowrap;flex-shrink:0;border-left:3px solid var(--ic,#3a9db5)}
.k-ins-x{font-size:12px;font-weight:600;color:var(--tx)}.k-ins-s{font-weight:900}
.k-bar{display:flex;gap:8px;flex-wrap:wrap;align-items:flex-end;padding:10px 12px;background:linear-gradient(135deg,rgba(26,173,186,.07),rgba(123,104,238,.045));border:1px solid var(--card-brd);border-radius:12px;margin-bottom:12px;box-shadow:0 3px 14px rgba(0,0,0,.12)}
.k-fg{display:flex;flex-direction:column;gap:3px}
.k-fl{font-size:9px;font-weight:700;color:var(--mu);text-transform:uppercase;letter-spacing:.4px;display:flex;align-items:center;gap:3px}
.k-bar .form-control{height:32px;font-size:11.5px;font-weight:600;padding:4px 8px;border-radius:8px;background:var(--bg2);border:1px solid var(--brd1);transition:border-color .15s,box-shadow .15s,background .15s}
.k-bar .form-control:hover{border-color:rgba(26,173,186,.4)}
.k-bar .form-control:focus{border-color:var(--pri);box-shadow:0 0 0 2px rgba(26,173,186,.16);background:var(--bg3)}
.k-bar select.form-control{cursor:pointer;min-width:108px}
.k-srch{position:relative;flex:2;min-width:200px}
.k-srch input{width:100%;padding-right:28px!important;font-size:11.5px!important;font-weight:600}
.k-srch input::placeholder{font-size:11px;font-weight:500}
.k-srch-ic{position:absolute;bottom:0;right:10px;height:32px;display:flex;align-items:center;font-size:12px;opacity:.45;pointer-events:none}
.k-srch:focus-within .k-srch-ic{opacity:.85;color:var(--pri2)}
.k-filter-row th{padding:2px 4px!important;position:sticky;top:34px;z-index:5}
.kf-in{width:100%;font-size:10px!important;font-weight:600;padding:3px 6px!important;height:26px!important;min-height:0!important;border-radius:6px!important}
.kf-in::placeholder{font-size:9.5px;font-weight:500;opacity:.6}
.kf-clr{width:24px;height:24px;border:none;border-radius:6px;background:rgba(239,68,68,.14);color:#ef4444;font-size:12px;cursor:pointer;font-weight:800;line-height:1}
.kf-clr:hover{background:rgba(239,68,68,.28)}
.k-tbl thead th.kh{cursor:pointer;user-select:none;white-space:nowrap}
.k-tbl thead th.kh:hover{background:rgba(123,104,238,.10)}
.k-tbl thead th.kh.flt{color:#7b68ee}
.kh-fn{font-size:9px;opacity:.55}
.k-tbl thead th.kh.flt .kh-fn{opacity:1}
.k-fmenu{position:fixed;display:none;z-index:2147483000;width:320px;max-width:94vw;
  background:rgba(255,255,255,.82);-webkit-backdrop-filter:blur(18px) saturate(160%);backdrop-filter:blur(18px) saturate(160%);
  border:1.5px solid rgba(123,104,238,.55);border-radius:16px;box-shadow:0 24px 70px rgba(60,40,160,.35),0 0 0 4px rgba(123,104,238,.10);
  padding:12px;font-family:Tajawal,sans-serif;color:#1a1730}
[data-theme="dark"] .k-fmenu{background:rgba(30,28,48,.82);color:#eee;border-color:rgba(150,130,255,.6)}
.kfm-srt{display:flex;gap:8px;margin-bottom:9px}
.kfm-srt button{flex:1;padding:9px;font-size:13px;font-weight:800;border:1.5px solid rgba(123,104,238,.45);border-radius:10px;background:rgba(123,104,238,.12);color:#5b46d6;cursor:pointer;transition:.15s}
.kfm-srt button:hover{background:#7b68ee;color:#fff}
[data-theme="dark"] .kfm-srt button{color:#cdbcff}
.kfm-srch{font-size:13.5px!important;padding:9px 12px!important;height:40px!important;margin-bottom:9px;border-radius:10px!important;border:1.5px solid rgba(123,104,238,.35)!important;font-weight:600}
.kfm-list{max-height:300px;overflow:auto;border:1.5px solid rgba(123,104,238,.22);border-radius:12px;padding:5px;background:rgba(255,255,255,.5)}
[data-theme="dark"] .kfm-list{background:rgba(0,0,0,.18)}
.kfm-it{display:flex;align-items:center;gap:9px;padding:7px 9px;font-size:14px;font-weight:700;cursor:pointer;border-radius:9px}
.kfm-it:hover{background:rgba(123,104,238,.16)}
.kfm-it input{width:17px;height:17px;accent-color:#7b68ee;cursor:pointer}
.kfm-it span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.kfm-all{margin-bottom:6px;border-bottom:1.5px solid rgba(123,104,238,.25);padding-bottom:8px;font-size:14px}
.kfm-note{padding:6px;font-size:11px;color:var(--mu);text-align:center;font-weight:700}
.kfm-act{display:flex;gap:8px;margin-top:10px}
.kfm-act button{flex:1;padding:11px;font-size:14px;font-weight:900;border:none;border-radius:11px;cursor:pointer;transition:.15s}
.kfm-ok{background:linear-gradient(135deg,#7b68ee,#5b46d6);color:#fff;box-shadow:0 6px 16px rgba(123,104,238,.4)}
.kfm-ok:hover{filter:brightness(1.08)}
.kfm-cl{background:rgba(239,68,68,.16);color:#ef4444}
.kfm-cl:hover{background:rgba(239,68,68,.28)}
.k-clr-btn{height:32px;border-radius:8px;padding:0 12px;border:1px solid var(--brd1);background:var(--bg2);color:var(--mu);font-weight:700;font-size:11.5px;cursor:pointer;transition:all .15s;display:inline-flex;align-items:center;gap:5px}
.k-clr-btn:hover{border-color:var(--re);color:var(--re);background:rgba(224,80,80,.07)}
/* lively scrollbar for the table */
.k-scroll::-webkit-scrollbar{width:11px;height:11px}
.k-scroll::-webkit-scrollbar-track{background:rgba(255,255,255,.03);border-radius:8px}
.k-scroll::-webkit-scrollbar-thumb{background:linear-gradient(var(--pri2),var(--pri3));border-radius:8px;border:2px solid var(--card-bg)}
.k-scroll::-webkit-scrollbar-thumb:hover{background:linear-gradient(#22C4D4,#1AADBA)}
.k-scroll{scrollbar-color:var(--pri2) rgba(255,255,255,.05);scrollbar-width:thin}
.k-wrap{background:var(--card-bg);border:1px solid var(--card-brd);border-radius:12px;overflow:hidden}
.k-scroll{overflow:auto;max-height:calc(100vh - 350px);min-height:280px}
.k-tbl{width:100%;border-collapse:separate;border-spacing:0;font-size:13.5px}
.k-tbl thead th{position:sticky;top:0;z-index:3;background:var(--bg3);padding:11px 12px;font-size:12px;text-transform:uppercase;color:var(--m2);font-weight:800;text-align:right;white-space:nowrap;border-bottom:2px solid var(--pri);cursor:pointer;user-select:none}
.k-tbl thead th:hover{background:rgba(26,173,186,.12)}
.k-tbl thead th .ar{opacity:.3;font-size:9px;margin-right:3px}
.k-tbl thead th.srt .ar{opacity:1;color:var(--pri2)}
.k-tbl tbody td{padding:11px 12px;border-bottom:1px solid var(--brd1);font-size:13px;white-space:nowrap}
.k-tbl tbody tr:nth-child(even) td{background:rgba(255,255,255,.015)}
.k-tbl tbody tr:hover td{background:rgba(26,173,186,.07)}
.k-cc td:first-child{border-right:3px solid #7b68ee}
.k-mo td:first-child{border-right:3px solid #f5a623}
.k-nw td:first-child{border-right:3px solid #22c97a}
.k-tbl tfoot td{position:sticky;bottom:0;z-index:3;background:var(--bg3);padding:11px;font-weight:900;border-top:2px solid var(--pri);font-size:12px;font-family:'JetBrains Mono',monospace;white-space:nowrap}
.k-tf{font-family:'Tajawal',sans-serif;color:var(--pri2);font-size:11px}
/* ── High-contrast cell text — sharp & bright in BOTH themes (light=deep/saturated, dark=neon) ── */
.acn{font-family:'JetBrains Mono',monospace;font-weight:800;font-size:14px;color:#2DD4E6}
.knm-b{font-weight:800;font-size:13.7px;color:#2DD4E6}                 /* broker name */
.knm-m{font-weight:700;font-size:13px;color:#9CC4E8}                   /* marketer name */
.knm-dep{font-weight:800;font-size:13px;color:#2DD4E6}                 /* initial deposit */
.knm-ref{font-family:'JetBrains Mono',monospace;font-weight:800;color:#E0B65A}  /* referral account */
[data-theme="light"] .acn,[data-theme="light"] .knm-b,[data-theme="light"] .knm-dep{color:#06707F}
[data-theme="light"] .knm-m{color:#10325C}
[data-theme="light"] .knm-ref{color:#9A6A00}
.chip{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;white-space:nowrap}
.k-tbl .mono{font-size:12.5px;font-weight:700}
.c-new{background:rgba(34,201,122,.14);color:#22c97a}.c-sub{background:rgba(58,157,181,.14);color:#3a9db5}
.c-mod{background:rgba(245,166,35,.14);color:#f5a623}.c-act{background:rgba(46,134,171,.14);color:#3a9db5}.c-ccx{background:rgba(123,104,238,.14);color:#7b68ee}
.lo{color:#1ECC80}.mi{color:#F5A828}.hi{color:#FF5757}
[data-theme="light"] .lo{color:#0B9B57}[data-theme="light"] .mi{color:#C26A00}[data-theme="light"] .hi{color:#D62020}
.k-edit{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:var(--bg3);border:1px solid var(--brd1);text-decoration:none;font-size:12px}
.k-edit:hover{background:rgba(245,166,35,.15);border-color:rgba(245,166,35,.4)}
.k-spin{width:22px;height:22px;border:3px solid rgba(26,173,186,.2);border-top-color:var(--pri2);border-radius:50%;animation:kspin .6s linear infinite;display:inline-block}
.k-pager{display:flex;align-items:center;justify-content:center;gap:6px;flex-wrap:wrap;margin-top:12px}
.k-pg{min-width:34px;height:34px;padding:0 10px;border-radius:9px;border:1px solid var(--brd1);background:var(--bg2);color:var(--tx);font-weight:800;font-size:13px;cursor:pointer;transition:all .12s;display:inline-flex;align-items:center;justify-content:center}
.k-pg:hover:not(:disabled){border-color:var(--pri);color:var(--pri2)}
.k-pg.on{background:linear-gradient(135deg,var(--pri2),var(--pri3));border-color:transparent;color:#fff}
.k-pg:disabled{opacity:.4;cursor:not-allowed}
.k-pg-info{font-size:12px;font-weight:700;color:var(--mu);margin:0 8px}
@keyframes kspin{to{transform:rotate(360deg)}}
</style>
@endverbatim

<div class="k">
  @include('cards._nav', ['active' => 'index', 'tabs' => ['index', 'modified']])
  <div class="k-top">
    <div style="flex:1"></div>
    <span class="k-badge" id="k-scope"></span>
    <button class="btn btn-ghost btn-sm" onclick="kClear()" title="مسح كل الفلاتر / Clear all filters" style="border-color:rgba(239,68,68,.3);color:#ef4444">✕ <span id="k-clear-l">مسح الفلاتر</span></button>
    <button class="btn btn-ghost btn-sm" onclick="kExcel()" style="border-color:rgba(34,201,122,.3);color:#22c97a">📗 Excel</button>
    <a href="{{ route('cards.create') }}" class="k-new">➕ <span id="k-n-new">كرت جديد</span></a>
  </div>

  <div class="k-kpis">
    <div class="k-kpi"><div class="k-kpi-i" style="background:rgba(26,173,186,.14)">🗂</div><div><div class="k-kpi-v" style="color:var(--pri2)" id="k-total">—</div><div class="k-kpi-l" id="k-total-l">إجمالي الكروت</div></div></div>
    <div class="k-kpi"><div class="k-kpi-i" style="background:rgba(34,201,122,.14)">🟢</div><div><div class="k-kpi-v" style="color:#22c97a" id="k-new">—</div><div class="k-kpi-l" id="k-new-l">جديد</div></div></div>
    <div class="k-kpi"><div class="k-kpi-i" style="background:rgba(58,157,181,.14)">🔵</div><div><div class="k-kpi-v" style="color:#3a9db5" id="k-sub">—</div><div class="k-kpi-l" id="k-sub-l">فرعي</div></div></div>
    <div class="k-kpi"><div class="k-kpi-i" style="background:rgba(245,166,35,.14)">✏️</div><div><div class="k-kpi-v" style="color:#f5a623" id="k-mod">—</div><div class="k-kpi-l" id="k-mod-l">معدّلة</div></div></div>
    <div class="k-kpi"><div class="k-kpi-i" style="background:rgba(123,104,238,.14)">📞</div><div><div class="k-kpi-v" style="color:#7b68ee" id="k-cc">—</div><div class="k-kpi-l" id="k-cc-l">من CC</div></div></div>
    <div class="k-kpi"><div class="k-kpi-i" style="background:rgba(34,201,122,.14)">💵</div><div><div class="k-kpi-v" style="color:#22c97a" id="k-dep">—</div><div class="k-kpi-l" id="k-dep-l">إجمالي الإيداع</div></div></div>
  </div>

  <div class="k-ins" id="k-insights"></div>

  <div class="k-wrap">
    <div class="k-scroll">
      <table class="k-tbl" id="k-tbl">
        <thead><tr id="k-head"></tr></thead>
        <tbody id="k-body"><tr><td colspan="15" style="text-align:center;padding:60px"><span class="k-spin"></span></td></tr></tbody>
        <tfoot id="k-foot" style="display:none"></tfoot>
      </table>
    </div>
  </div>
  <div class="k-pager" id="k-pager" style="display:none"></div>
</div>
@endsection

@push('scripts')
{{-- Page JS extracted to /js/page-cards-list.js (2.4b). Both <script> blocks
     were combined into one external file in source order so the global
     error catcher still registers before the main IIFE runs. --}}
<script src="{{ asset('js/page-cards-list.js') }}?v={{ @filemtime(base_path('js/page-cards-list.js')) ?: 0 }}"></script>
@endpush
