@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
@verbatim
<style>
.ig{max-width:1300px;margin:0 auto}
/* Glassy header bar */
.ig-head{display:flex;align-items:center;gap:12px;flex-wrap:wrap;padding:14px 18px;margin-bottom:16px;border-radius:18px;background:linear-gradient(135deg,rgba(26,173,186,.14),rgba(123,104,238,.08));backdrop-filter:blur(18px) saturate(160%);-webkit-backdrop-filter:blur(18px) saturate(160%);border:1px solid rgba(255,255,255,.14);box-shadow:0 8px 30px rgba(0,0,0,.2)}
.ig-head-t{display:flex;align-items:center;gap:11px}
.ig-head-f{display:flex;flex-direction:column;gap:3px}
.ig-fl{font-size:9px;font-weight:700;color:var(--mu);text-transform:uppercase;letter-spacing:.4px}
.ig-head .form-control{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.16);min-width:120px}
.ig-clr{align-self:flex-end;padding:13px 32px;border-radius:12px;border:none;
  background:linear-gradient(135deg,var(--pri),var(--pri3));color:#fff;
  font-size:15px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:8px;
  box-shadow:0 5px 18px rgba(26,173,186,.45);transition:all .16s ease;white-space:nowrap}
.ig-clr:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(26,173,186,.6);filter:brightness(1.08)}
.ig-sel{min-width:158px;padding:10px 12px;font-size:13px;font-weight:600;cursor:pointer}
.ig-cal-chip{align-self:flex-end;padding:11px 16px;border-radius:10px;border:1px solid var(--brd1);background:var(--bg3);color:var(--tx);font-size:13px;font-weight:700;cursor:pointer;white-space:nowrap;transition:all .15s}
.ig-cal-chip:hover{border-color:var(--pri);color:var(--pri2)}
.ig-cal{position:fixed;top:120px;right:24px;z-index:2147483000;width:380px;max-width:92vw;
  background:var(--bg3);border:1px solid var(--card-brd);border-radius:16px;
  box-shadow:0 24px 70px rgba(0,0,0,.6);padding:18px;display:none;backdrop-filter:none}
[data-theme="light"] .ig-cal{background:#FFFFFF}
.ig-cal.open{display:block}
.ig-cal-tabs{display:flex;gap:6px;margin-bottom:10px}
.ig-cal-tab{flex:1;padding:8px;border-radius:9px;border:1px solid var(--brd1);background:var(--bg3);color:var(--mu);font-size:12px;font-weight:700;cursor:pointer}
.ig-cal-tab.on{border-color:var(--pri);color:var(--pri2);background:rgba(26,173,186,.1)}
.ig-cal-tab b{color:var(--tx)}
.ig-cal-nav{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
.ig-cal-nav button{width:32px;height:32px;border-radius:8px;border:1px solid var(--brd1);background:var(--bg3);color:var(--tx);cursor:pointer;font-size:16px}
.ig-cal-nav span{font-weight:900;font-family:'JetBrains Mono',monospace;font-size:15px;color:var(--tx)}
.ig-cal-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:12px}
.ig-cal-m{padding:14px 4px;border-radius:10px;border:1px solid var(--brd1);background:var(--bg4);color:var(--tx);font-size:14px;font-weight:700;cursor:pointer;text-align:center;transition:all .12s}
.ig-cal-m:hover{border-color:var(--pri);color:var(--pri2)}
.ig-cal-m.f{background:linear-gradient(135deg,var(--pri2),var(--pri));color:#fff;border-color:transparent}
.ig-cal-m.t{background:linear-gradient(135deg,#22c97a,#168a52);color:#fff;border-color:transparent}
.ig-cal-m.in{background:rgba(26,173,186,.14);border-color:rgba(26,173,186,.3)}
.ig-cal-foot{display:flex;gap:8px;justify-content:flex-end}
.ig-cal-fbtn{padding:8px 16px;border-radius:9px;border:1px solid var(--brd1);background:var(--bg3);color:var(--tx);font-size:12px;font-weight:700;cursor:pointer}
.ig-cal-fbtn.on{background:linear-gradient(135deg,var(--pri),var(--pri3));color:#fff;border:none}
/* Premium KPI tiles with icon */
.ig-nums{display:grid;grid-template-columns:repeat(6,1fr);gap:12px;margin-bottom:16px}
.ig-num{display:flex;align-items:center;gap:12px;background:linear-gradient(135deg,rgba(255,255,255,.08),rgba(255,255,255,.02));backdrop-filter:blur(16px) saturate(155%);-webkit-backdrop-filter:blur(16px) saturate(155%);border:1px solid rgba(255,255,255,.12);border-radius:16px;padding:15px 16px;position:relative;overflow:hidden;box-shadow:0 6px 22px rgba(0,0,0,.16);transition:transform .18s,box-shadow .18s}
.ig-num:hover{transform:translateY(-3px);box-shadow:0 12px 30px rgba(0,0,0,.24)}
.ig-num::after{content:'';position:absolute;bottom:-50%;left:-20%;width:120px;height:120px;border-radius:50%;background:radial-gradient(circle,var(--ac,#1AADBA),transparent 68%);opacity:.13;pointer-events:none}
.ig-num-ic{width:42px;height:42px;border-radius:13px;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:19px;background:var(--ac,#1AADBA);box-shadow:0 4px 14px rgba(0,0,0,.25);position:relative}
.ig-num-b{min-width:0;position:relative}
.ig-num-v{font-size:1.5rem;font-weight:900;font-family:'JetBrains Mono',monospace;line-height:1;color:var(--ac,#1AADBA)}
.ig-num-l{font-size:9px;color:var(--mu);text-transform:uppercase;letter-spacing:.5px;margin-top:5px;font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
/* panels */
.ig-grid{display:grid;gap:16px;margin-bottom:16px}
.ig-3{grid-template-columns:repeat(3,1fr)}
.ig-21{grid-template-columns:2fr 1fr}
.ig-panel{background:linear-gradient(160deg,rgba(255,255,255,.05),rgba(255,255,255,.015));border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:16px;box-shadow:0 6px 24px rgba(0,0,0,.18)}
.ig-pt{font-size:12px;font-weight:800;color:var(--m2);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px;display:flex;align-items:center;gap:7px}
.ig-canvas{position:relative;height:200px}
.ig-donut-grid{display:flex;flex-wrap:wrap;gap:16px;justify-content:center;align-items:flex-start;padding:10px 4px}
.ig-donut{text-align:center;width:112px}
.ig-donut-n{font-size:12px;font-weight:800;margin-top:5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--tx,#dfe7ef)}
.ig-donut-s{font-size:10.5px;font-weight:700;margin-top:2px;letter-spacing:.3px}
.ig-center{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;pointer-events:none}
.ig-center-v{font-size:2rem;font-weight:900;font-family:'JetBrains Mono',monospace;line-height:1}
.ig-center-l{font-size:10px;color:var(--mu);margin-top:3px;text-transform:uppercase;letter-spacing:.5px}
.ig-gauge{position:relative;height:170px}
.ig-gauge-c{position:absolute;left:0;right:0;bottom:6px;display:flex;flex-direction:column;align-items:center}
.ig-gauge-v{font-size:2.2rem;font-weight:900;font-family:'JetBrains Mono',monospace;line-height:1}
.ig-gauge-l{font-size:10px;color:var(--mu);margin-top:2px}
.ig-leg{display:flex;flex-direction:column;gap:9px;margin-top:10px}
.ig-leg-i{display:flex;align-items:center;gap:8px;font-size:12px}
.ig-leg-d{width:11px;height:11px;border-radius:3px;flex-shrink:0}
.ig-leg-n{color:var(--mu);flex:1}.ig-leg-v{font-weight:800;font-family:'JetBrains Mono',monospace}
/* gradient bars (infographic style) */
.ig-gb{margin-bottom:13px}
.ig-gb:last-child{margin-bottom:2px}
.ig-gb-top{display:flex;align-items:center;gap:7px;font-size:12.5px;margin-bottom:5px}
.ig-gb-rk{width:18px;height:18px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:900;color:#fff;flex-shrink:0}
.ig-gb-nm{font-weight:800;flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ig-gb-vl{font-family:'JetBrains Mono',monospace;font-weight:900;font-size:13px}
.ig-gb-tr{height:18px;border-radius:9px;background:rgba(255,255,255,.05);overflow:hidden;box-shadow:inset 0 1px 3px rgba(0,0,0,.3)}
.ig-gb-fl{height:100%;border-radius:9px;transition:width 1s cubic-bezier(.2,.8,.2,1);display:flex;align-items:center;justify-content:flex-end;padding-right:9px;font-size:10px;font-weight:900;color:rgba(255,255,255,.95);text-shadow:0 1px 2px rgba(0,0,0,.35);min-width:34px;box-shadow:0 2px 8px rgba(0,0,0,.25)}
.ig-ins{display:flex;gap:10px;overflow-x:auto;padding-bottom:4px;margin-bottom:16px}
.ig-ins-c{display:flex;gap:9px;align-items:center;padding:10px 14px;border-radius:12px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1);white-space:nowrap;flex-shrink:0;border-left:3px solid var(--ic,#1AADBA)}
.ig-ins-x{font-size:12px;font-weight:600}.ig-ins-s{font-weight:900}
.ig-spin{width:24px;height:24px;border:3px solid rgba(26,173,186,.2);border-top-color:var(--pri2);border-radius:50%;animation:igs .6s linear infinite;display:inline-block}
@keyframes igs{to{transform:rotate(360deg)}}
/* leaderboard cards */
.ig-lead{padding:0;overflow:hidden}
.ig-lead-h{display:flex;align-items:center;gap:9px;padding:12px 15px;border-bottom:1px solid rgba(255,255,255,.08)}
.ig-lead-h .ic{width:33px;height:33px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.ig-lead-h .ti{font-size:11px;font-weight:800;color:var(--m2);text-transform:uppercase;letter-spacing:.4px}
.ig-lead-top{display:flex;align-items:center;gap:11px;padding:13px 15px}
.ig-lead-av{width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:900;color:#fff;flex-shrink:0;box-shadow:0 3px 10px rgba(0,0,0,.25)}
.ig-lead-nm{font-size:14.5px;font-weight:900;line-height:1.2;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ig-lead-sub{font-size:10px;color:var(--mu);margin-top:3px}
.ig-lead-big{margin-inline-start:auto;text-align:center}
.ig-lead-big .v{font-size:1.7rem;font-weight:900;font-family:'JetBrains Mono',monospace;line-height:1}
.ig-lead-rest{padding:0 15px 11px}
.ig-lead-row{display:flex;align-items:center;gap:8px;padding:6px 0;font-size:12px;border-top:1px dashed rgba(255,255,255,.07)}
.ig-lead-rk{width:18px;height:18px;border-radius:5px;background:rgba(255,255,255,.06);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:800;flex-shrink:0}
.ig-lead-rn{flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ig-lead-rv{font-family:'JetBrains Mono',monospace;font-weight:800}
.ig-lead-empty{padding:22px 15px;text-align:center;color:var(--mu);font-size:12px}
@media(max-width:1000px){.ig-nums{grid-template-columns:repeat(3,1fr)}.ig-3,.ig-21{grid-template-columns:1fr}}
@media(max-width:560px){.ig-nums{grid-template-columns:repeat(2,1fr)}}
</style>
@endverbatim

<div class="ig">
  <div class="ig-head">
    <div class="ig-head-t"><span style="font-size:22px">📊</span><div><div id="ig-h-title" style="font-size:16px;font-weight:900">لوحة تحليلات كروت العمولة</div><div id="ig-h-sub" style="font-size:11px;color:var(--mu)">نظرة شاملة على جميع الحسابات</div></div></div>
    <div style="flex:1"></div>
    <div style="position:relative">
      <button class="ig-cal-chip" onclick="igCalToggle()" id="ig-cal-chip">📅 <span id="ig-cal-chip-l">اختر الفترة (شهر/سنة)</span></button>
      <div class="ig-cal" id="ig-cal">
        <div class="ig-cal-tabs">
          <button class="ig-cal-tab on" id="ig-cal-tab-from" onclick="igCalTab('from')"><span id="ig-cal-from-lbl">من:</span> <b id="ig-cal-from-v">—</b></button>
          <button class="ig-cal-tab" id="ig-cal-tab-to" onclick="igCalTab('to')"><span id="ig-cal-to-lbl">إلى:</span> <b id="ig-cal-to-v">—</b></button>
        </div>
        <div class="ig-cal-nav">
          <button type="button" onclick="igCalYear(-1)">‹</button>
          <span id="ig-cal-year">2025</span>
          <button type="button" onclick="igCalYear(1)">›</button>
        </div>
        <div class="ig-cal-grid" id="ig-cal-grid"></div>
        <div class="ig-cal-foot">
          <button class="ig-cal-fbtn" id="ig-cal-btn-clr" onclick="igCalClear()">مسح</button>
          <button class="ig-cal-fbtn on" id="ig-cal-btn-ok" onclick="igCalApply()">تطبيق</button>
        </div>
      </div>
    </div>
    <button class="ig-clr" onclick="igClear()" id="ig-clr">🗓️ <span id="ig-clr-l">عرض الكل</span></button>
  </div>

  <div id="ig-ol-modal" style="display:none;position:fixed;inset:0;z-index:2147483000;background:rgba(10,12,24,.55);-webkit-backdrop-filter:blur(4px);backdrop-filter:blur(4px);align-items:flex-start;justify-content:center;padding:40px 16px;overflow:auto">
    <div style="background:var(--bg3,#fff);border:1px solid rgba(224,80,80,.5);border-radius:16px;max-width:880px;width:100%;box-shadow:0 24px 70px rgba(0,0,0,.4)">
      <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--brd1)">
        <div id="ig-ol-title" style="font-weight:900;font-size:15px;color:#e05050">⚠️ حسابات تجاوزت سقف العمولة ($7)</div>
        <button onclick="window.igOlClose()" style="border:none;background:rgba(224,80,80,.14);color:#e05050;width:30px;height:30px;border-radius:9px;font-weight:900;cursor:pointer;font-size:14px">✕</button>
      </div>
      <div id="ig-ol-body" style="padding:14px 18px;max-height:70vh;overflow:auto"></div>
    </div>
  </div>

  <div class="ig-nums">
    <div class="ig-num" style="--ac:#1AADBA"><div class="ig-num-ic">👥</div><div class="ig-num-b"><div class="ig-num-v" id="ig-acc">—</div><div class="ig-num-l" id="ig-l-acc">إجمالي الحسابات</div></div></div>
    <div class="ig-num" style="--ac:#7b68ee"><div class="ig-num-ic">📣</div><div class="ig-num-b"><div class="ig-num-v" id="ig-mkt">—</div><div class="ig-num-l" id="ig-l-mkt">المسوّقون</div></div></div>
    <div class="ig-num" style="--ac:#2563EB"><div class="ig-num-ic">🧑‍💼</div><div class="ig-num-b"><div class="ig-num-v" id="ig-brk">—</div><div class="ig-num-l" id="ig-l-brk">البروكرز</div></div></div>
    <div class="ig-num" style="--ac:#f5a623"><div class="ig-num-ic">📞</div><div class="ig-num-b"><div class="ig-num-v" id="ig-cccomm">—</div><div class="ig-num-l" id="ig-l-cccomm">عمولات مركز الاتصال</div></div></div>
    <div class="ig-num" style="--ac:#22c97a"><div class="ig-num-ic">🎯</div><div class="ig-num-b"><div class="ig-num-v" id="ig-avg">—</div><div class="ig-num-l" id="ig-l-avg">متوسط العمولة / حساب</div></div></div>
    <div class="ig-num" style="--ac:#f5a623"><div class="ig-num-ic">💰</div><div class="ig-num-b"><div class="ig-num-v" id="ig-comm">—</div><div class="ig-num-l" id="ig-l-comm">إجمالي العمولات</div></div></div>
    <div class="ig-num" style="--ac:#7b68ee"><div class="ig-num-ic">📞</div><div class="ig-num-b"><div class="ig-num-v" id="ig-cc">—</div><div class="ig-num-l" id="ig-l-cc">كروت CC</div></div></div>
    <div class="ig-num" style="--ac:#e0708a"><div class="ig-num-ic">✏️</div><div class="ig-num-b"><div class="ig-num-v" id="ig-mod">—</div><div class="ig-num-l" id="ig-l-mod">معدّلة</div></div></div>
    <div class="ig-num" style="--ac:#c2761a"><div class="ig-num-ic"><span class="walkin-emoji" style="display:inline-block;font-size:20px">🚶</span></div><div class="ig-num-b"><div class="ig-num-v" id="ig-walkin">—</div><div class="ig-num-l" id="ig-l-walkin">عملاء زائرون</div></div></div>
  </div>

  <div class="ig-ins" id="ig-insights"></div>

  {{-- 🏆 Leaderboards: best broker / marketer / branch by NEW accounts --}}
  <div class="ig-grid ig-3" style="margin-bottom:16px">
    <div class="ig-panel ig-lead" id="ig-lead-broker"></div>
    <div class="ig-panel ig-lead" id="ig-lead-mktr"></div>
    <div class="ig-panel ig-lead" id="ig-lead-branch"></div>
  </div>

  {{-- 🔗 Top referrals + drill-down of accounts they brought --}}
  <div class="ig-grid ig-21" style="margin-bottom:16px">
    <div class="ig-panel ig-lead" id="ig-lead-referral"></div>
    <div class="ig-panel" id="ig-referral-detail" style="padding:16px"></div>
  </div>

  <div class="ig-grid ig-3">
    <div class="ig-panel">
      <div class="ig-pt" id="ig-t-gauge">🎯 نسبة الحسابات الجديدة</div>
      <div class="ig-gauge"><canvas id="ig-gauge-c"></canvas><div class="ig-gauge-c"><div class="ig-gauge-v" id="ig-gauge-v" style="color:#22c97a">—</div><div class="ig-gauge-l" id="ig-gauge-l">جديد من الإجمالي</div></div></div>
      <div id="ig-gauge-counts" style="display:flex;justify-content:center;gap:10px;margin-top:6px;flex-wrap:wrap"></div>
    </div>
    <div class="ig-panel">
      <div class="ig-pt" id="ig-t-comm">💰 توزيع العمولات</div>
      <div class="ig-canvas"><canvas id="ig-comm-c"></canvas></div>
      <div class="ig-leg" id="ig-comm-leg"></div>
    </div>
    <div class="ig-panel">
      <div class="ig-pt" id="ig-t-cc">📞 حصة مركز الاتصال</div>
      <div class="ig-canvas"><canvas id="ig-cc-c"></canvas><div class="ig-center"><div class="ig-center-v" id="ig-cc-v" style="color:#7b68ee">—</div><div class="ig-center-l" id="ig-cc-l">من الكروت</div></div></div>
    </div>
  </div>

  {{-- 🎯 vs 🚶 Acquisition type donut — prospected (marketer-brought) vs walk-in (visitor) --}}
  <div class="ig-grid ig-3" style="margin-bottom:16px">
    <div class="ig-panel" style="grid-column:span 3">
      <div class="ig-pt" id="ig-t-acq">👤 نوع استقطاب العميل — مُستقطَب vs زائر <a href="/reports/acq-comparison" style="margin-inline-start:auto;font-size:11px;color:var(--pri2);text-decoration:none" id="ig-t-acq-link">📊 تقرير مقارن →</a></div>
      <div style="display:grid;grid-template-columns:1fr 2fr;gap:18px;align-items:center">
        <div class="ig-canvas" style="position:relative;min-height:220px;max-width:280px;margin:0 auto">
          <canvas id="ig-acq-c"></canvas>
          <div class="ig-center">
            <div class="ig-center-v" id="ig-acq-v" style="color:#c2761a">—</div>
            <div class="ig-center-l" id="ig-acq-l">زائر من الإجمالي</div>
          </div>
        </div>
        <div style="display:flex;flex-direction:column;gap:14px">
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;border-radius:12px;background:rgba(26,173,186,.08);border:1px solid rgba(26,173,186,.22)">
            <span style="font-size:28px">🎯</span>
            <div style="flex:1">
              <div style="font-size:11px;color:var(--mu);font-weight:800;text-transform:uppercase;letter-spacing:.5px" id="ig-acq-p-l">مُستقطَب</div>
              <div style="font-size:1.4rem;font-weight:900;font-family:'JetBrains Mono',monospace;color:var(--pri2)" id="ig-acq-p-v">—</div>
              <div style="font-size:11px;color:var(--mu)" id="ig-acq-p-sub">جلبهم المسوّقون بجهدهم</div>
            </div>
            <div style="font-size:1.1rem;font-weight:900;color:var(--pri2)" id="ig-acq-p-pct">—</div>
          </div>
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;border-radius:12px;background:rgba(245,166,35,.08);border:1px dashed rgba(194,118,26,.4)">
            <span class="walkin-emoji" style="display:inline-block;font-size:28px">🚶</span>
            <div style="flex:1">
              <div style="font-size:11px;color:#c2761a;font-weight:800;text-transform:uppercase;letter-spacing:.5px" id="ig-acq-w-l">زائر</div>
              <div style="font-size:1.4rem;font-weight:900;font-family:'JetBrains Mono',monospace;color:#c2761a" id="ig-acq-w-v">—</div>
              <div style="font-size:11px;color:var(--mu)" id="ig-acq-w-sub">جاءوا من أنفسهم — عمولة مختلفة</div>
            </div>
            <div style="font-size:1.1rem;font-weight:900;color:#c2761a" id="ig-acq-w-pct">—</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- 📞 CC Manager dashboard — KPIs by lifecycle stage + per-branch leaderboard.
       Hidden by default; shown only for CC branch staff (or Finance Admin). --}}
  <div id="cc-dash-wrap" style="display:none;margin-bottom:16px">
    <div class="ig-panel" style="padding:18px;border:1px solid rgba(123,104,238,.4);background:linear-gradient(135deg,rgba(123,104,238,.04),rgba(26,173,186,.04))">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:14px">
        <div class="ig-pt" style="margin:0;font-size:15px;color:var(--pri2)">
          📞 <span id="cc-dash-title">لوحة مديرة مركز الاتصال — الحسابات مع الفروع</span>
        </div>
        <div style="font-size:11px;color:var(--mu);font-weight:700" id="cc-dash-scope">—</div>
      </div>

      {{-- Row 1 — KPI tiles by lifecycle stage --}}
      <div class="ig-nums" style="margin-bottom:16px">
        <div class="ig-num" style="--ac:#22c97a"><div class="ig-num-ic">✅</div><div class="ig-num-b"><div class="ig-num-v" id="cck-completed">—</div><div class="ig-num-l" id="cck-l-completed">حسابات مكتملة</div></div></div>
        <div class="ig-num" style="--ac:#f59e0b"><div class="ig-num-ic">⏳</div><div class="ig-num-b"><div class="ig-num-v" id="cck-inprog">—</div><div class="ig-num-l" id="cck-l-inprog">قيد المتابعة</div></div></div>
        <div class="ig-num" style="--ac:#2563EB"><div class="ig-num-ic">📤</div><div class="ig-num-b"><div class="ig-num-v" id="cck-waiting">—</div><div class="ig-num-l" id="cck-l-waiting">بانتظار استجابة الفرع</div></div></div>
        <div class="ig-num" style="--ac:#7b68ee"><div class="ig-num-ic">📥</div><div class="ig-num-b"><div class="ig-num-v" id="cck-ccpending">—</div><div class="ig-num-l" id="cck-l-ccpending">عندي — لم تُرسل بعد</div></div></div>
        <div class="ig-num" style="--ac:#e05050"><div class="ig-num-ic">❌</div><div class="ig-num-b"><div class="ig-num-v" id="cck-declined">—</div><div class="ig-num-l" id="cck-l-declined">رفض العميل</div></div></div>
        <div class="ig-num" style="--ac:#d6336c"><div class="ig-num-ic">↩️</div><div class="ig-num-b"><div class="ig-num-v" id="cck-rejected">—</div><div class="ig-num-l" id="cck-l-rejected">أعاده الفرع</div></div></div>
        <div class="ig-num" style="--ac:#999"><div class="ig-num-ic">❓</div><div class="ig-num-b"><div class="ig-num-v" id="cck-untreated">—</div><div class="ig-num-l" id="cck-l-untreated">لم يُتعامَل معها</div></div></div>
        <div class="ig-num" style="--ac:#1AADBA"><div class="ig-num-ic">📊</div><div class="ig-num-b"><div class="ig-num-v" id="cck-total">—</div><div class="ig-num-l" id="cck-l-total">الإجمالي</div></div></div>
      </div>

      {{-- Row 2 — Top-3 branches leaderboard --}}
      <div id="cc-top-wrap" style="margin-bottom:16px;display:none">
        <div style="font-size:13px;font-weight:800;color:var(--pri2);margin-bottom:10px">
          🏆 <span id="cck-top-l">أسرع الفروع استجابةً وإنجازاً</span>
        </div>
        <div id="cc-top" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px"></div>
      </div>

      {{-- Row 3 — Per-branch table --}}
      <div>
        <div style="font-size:13px;font-weight:800;color:var(--pri2);margin-bottom:10px">
          🏢 <span id="cck-pb-l">تفصيل الحسابات حسب الفرع</span>
        </div>
        <div id="cc-pb-wrap" style="max-height:420px;overflow:auto">
          <table class="data-table" id="cc-pb-table" style="display:none">
            <thead><tr id="cc-pb-thead"></tr></thead>
            <tbody id="cc-pb-tbody"></tbody>
          </table>
          <div id="cc-pb-empty" style="text-align:center;padding:30px;color:var(--mu)"><span class="ig-spin"></span></div>
        </div>
      </div>
    </div>
  </div>

  <div class="ig-grid ig-21" id="ig-grid-branch-monthly">
    <div class="ig-panel" id="ig-panel-branch">
      <div class="ig-pt" id="ig-t-branch">🏢 الحسابات حسب الفرع</div>
      <div id="ig-branches"><div style="text-align:center;padding:30px"><span class="ig-spin"></span></div></div>
    </div>
    <div class="ig-panel" id="ig-panel-monthly">
      <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:8px">
        <div class="ig-pt" id="ig-t-monthly" style="margin:0">📅 الاتجاه الشهري</div>
        <select id="ig-month-year" onchange="igYearChange()" style="padding:6px 12px;border-radius:9px;border:1px solid var(--brd2);background:var(--inp-bg);color:var(--tx);font-weight:800;font-size:12.5px;cursor:pointer"></select>
      </div>
      <div id="ig-month-insight" style="font-size:12.5px;font-weight:700;color:var(--tx);background:rgba(26,173,186,.08);border:1px solid rgba(26,173,186,.18);border-radius:10px;padding:9px 12px;margin-bottom:10px;line-height:1.7"></div>
      <div class="ig-canvas" style="height:250px"><canvas id="ig-month-c"></canvas></div>
    </div>
  </div>

  <div class="ig-grid" style="margin-bottom:16px" id="ig-grid-newsub">
    <div class="ig-panel" id="ig-panel-newsub">
      <div class="ig-pt" id="ig-t-newsub">🟢🔵 الحسابات الجديدة مقابل الفرعية — لكل فرع</div>
      <div id="ig-newsub" class="ig-donut-grid"><div style="text-align:center;padding:30px"><span class="ig-spin"></span></div></div>
    </div>
  </div>

  <div class="ig-grid ig-2" style="grid-template-columns:1fr 1fr">
    <div class="ig-panel">
      <div class="ig-pt" id="ig-t-modbr">✏️ أكثر الفروع تعديلاً للكروت</div>
      <div id="ig-modbranches"><div style="text-align:center;padding:30px"><span class="ig-spin"></span></div></div>
    </div>
    <div class="ig-panel">
      <div class="ig-pt" id="ig-t-ceil">🎯 سقف العمولة — $7 لكل حساب</div>
      <div class="ig-gauge"><canvas id="ig-ceil-c"></canvas><div class="ig-gauge-c"><div class="ig-gauge-v" id="ig-ceil-v" style="color:#22c97a">—</div><div class="ig-gauge-l" id="ig-ceil-l">متوسط العمولة / حساب</div></div></div>
      <div id="ig-ceil-alert" style="margin-top:8px"></div>
    </div>
  </div>

  {{-- 🔁 Cross-branch duplicate accounts — monitoring list (Finance Admin) --}}
  <div class="ig-grid" id="ig-xbr-wrap" style="margin-bottom:16px;display:none">
    <div class="ig-panel" style="border:1px solid rgba(123,104,238,.45)">
      <div class="ig-pt"><span id="ig-t-xbr-txt">🔁 حسابات مكرّرة بين الفروع — للمراقبة</span> <span id="ig-xbr-count" style="font-size:11px;color:var(--mu)"></span></div>
      <div id="ig-xbr-note" style="font-size:12px;color:var(--mu);margin-bottom:10px">نفس رقم الحساب موجود في أكثر من فرع — اضغط على الفرع لرؤية تفاصيل حسابه فيه. يُترك كل حساب في فرعه والقرار للإدارة.</div>
      <div id="ig-xbr" style="max-height:560px;overflow:auto"><div style="text-align:center;padding:30px"><span class="ig-spin"></span></div></div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
{{-- Page JS extracted to /js/page-dashboard.js (2.4b). base_path() because
     document root is public_html/ on this cPanel — see 8d1cb51 for the lesson. --}}
<script src="{{ asset('js/page-dashboard.js') }}?v={{ @filemtime(base_path('js/page-dashboard.js')) ?: 0 }}"></script>
@endpush
