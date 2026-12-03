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

<style>
/* ═══ CSS VARIABLES ═══ */
:root {
  --pri:#1AADBA;--pri2:#22C4D4;--pri3:#0E7A88;
  --bg:#0C1520;--bg1:#111D2B;--bg2:#162437;--bg3:#1B2D42;--bg4:#20344C;
  --brd1:#1E3650;--brd2:#2C4E70;
  --tx:#F0F6FB;--mu:#90AECB;--m2:#B2D2EC;
  --gr:#2EE08C;--re:#FF5A5A;--or:#FFB23E;--pu:#9D8BFF;
  --card-bg:var(--bg3);--card-brd:var(--brd1);
  --inp-bg:var(--bg4);--inp-brd:var(--brd1);
  --sb-bg:var(--bg1);--topb-bg:rgba(12,21,32,.95);
  --shadow:0 8px 32px rgba(0,0,0,.38);
}
[data-theme="light"] {
  --bg:#EDF2F7;--bg1:#FFFFFF;--bg2:#E2EBF4;--bg3:#FFFFFF;--bg4:#EDF2F7;
  --brd1:#B0CCDF;--brd2:#5A9ABF;
  --tx:#04101F;--mu:#264259;--m2:#0E2A45;
  --card-bg:#FFFFFF;--card-brd:#9CBED6;
  --sb-bg:#0C2240;--topb-bg:rgba(12,34,64,.98);
  --inp-bg:#FFFFFF;--inp-brd:#4A8AB2;
  --shadow:0 4px 24px rgba(26,173,186,.15);
  --gr:#0B7A30;--or:#8F3F00;--re:#A8001C;--pri2:#0A8C9E;
}
*{margin:0;padding:0;box-sizing:border-box;-webkit-tap-highlight-color:transparent}
html{font-size:16px;-webkit-text-size-adjust:100%;-moz-text-size-adjust:100%;text-size-adjust:100%}
body{font-family:'Tajawal',sans-serif;background:var(--bg);color:var(--tx);min-height:100dvh;overflow-x:hidden;transition:background .3s,color .3s;-webkit-text-size-adjust:100%}
body::before{content:'';position:fixed;inset:0;pointer-events:none;z-index:0;
  background:radial-gradient(ellipse 900px 500px at 70% -10%,rgba(46,134,171,.1),transparent 55%),
    radial-gradient(ellipse 600px 400px at -5% 80%,rgba(46,134,171,.05),transparent 50%)}

/* ── Layout ── */
.app-layout{display:flex;min-height:100vh}
.sidebar{width:240px;background:var(--sb-bg);
  background-image:linear-gradient(180deg,rgba(26,173,186,.10),transparent 260px),radial-gradient(120% 60% at 100% 0,rgba(123,104,238,.07),transparent 60%);
  border-left:1px solid var(--brd1);
  display:flex;flex-direction:column;flex-shrink:0;position:sticky;top:0;height:100vh;overflow-y:auto}
.main-wrap{flex:1;display:flex;flex-direction:column;overflow:hidden}
.topbar{background:var(--topb-bg);backdrop-filter:blur(14px);border-bottom:1px solid var(--brd1);
  padding:0 20px;height:54px;display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:40}
.page-body{flex:1;overflow-y:auto;padding:20px}

/* ── Sidebar ── */
.sb-header{
  padding:8px 16px 16px;
  border-bottom:1px solid rgba(255,255,255,.1);
  display:flex;flex-direction:column;align-items:center;gap:10px;
  background:linear-gradient(180deg,rgba(26,173,186,.10) 0%,transparent 100%);
}
.sb-logo{
  width:82px;height:82px;border-radius:18px;
  background:transparent;padding:0;object-fit:contain;
  filter:drop-shadow(0 6px 20px rgba(26,173,186,.45)) drop-shadow(0 3px 10px rgba(0,0,0,.4));
  transition:transform .2s,filter .2s;display:block;
}
.sb-logo:hover{transform:scale(1.05);filter:drop-shadow(0 8px 28px rgba(26,173,186,.6)) drop-shadow(0 4px 14px rgba(0,0,0,.45))}
.sb-brand{font-size:14px;font-weight:800;color:#ffffff;line-height:1.3;text-align:center;letter-spacing:.2px}
.sb-brand small{display:block;font-size:10.5px;color:rgba(255,255,255,.72);font-weight:500;margin-top:2px}
.sb-nav{flex:1;padding:8px 9px}
.nav-section{font-size:9.5px;color:rgba(255,255,255,.62);text-transform:uppercase;letter-spacing:.7px;padding:9px 10px 3px;margin-top:5px;font-weight:700}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 11px;border-radius:10px;
  font-size:13.5px;font-weight:600;color:rgba(255,255,255,.94);cursor:pointer;
  text-decoration:none;position:relative;margin-bottom:2px}
.nav-item:hover{
  background:rgba(255,255,255,.12);
  color:white;
  backdrop-filter:blur(12px);
  -webkit-backdrop-filter:blur(12px);
  box-shadow:0 2px 12px rgba(26,173,186,.18),inset 0 1px 0 rgba(255,255,255,.15),inset 0 -1px 0 rgba(0,0,0,.08);
  border:1px solid rgba(255,255,255,.15);
  transform:translateX(-2px);
  transition:all .18s ease;
}
.nav-item{transition:all .18s ease;border:1px solid transparent}
.nav-item.active{background:rgba(46,134,171,.28);color:#5fe0ec;font-weight:800;
  -webkit-backdrop-filter:blur(12px);backdrop-filter:blur(12px);
  border:1px solid rgba(95,224,236,.28);box-shadow:0 3px 14px rgba(26,173,186,.25),inset 0 1px 0 rgba(255,255,255,.12)}
.nav-item.active::before{content:'';position:absolute;right:0;top:22%;bottom:22%;
  width:3px;background:var(--pri);border-radius:2px 0 0 2px}
.nav-badge{margin-right:auto;padding:1px 7px;border-radius:20px;font-size:9px;font-weight:700;
  background:rgba(46,134,171,.2);color:var(--pri2);border:1px solid rgba(46,134,171,.3)}
.nav-badge.orange{background:rgba(245,166,35,.15);color:var(--or);border-color:rgba(245,166,35,.3)}
.nav-badge.green{background:rgba(34,201,122,.1);color:var(--gr);border-color:rgba(34,201,122,.2)}
.sb-user-top{padding:14px 12px 12px}
.sb-footer{padding:12px 10px;border-top:1px solid rgba(255,255,255,.1)}
.user-chip{display:flex;flex-direction:column;align-items:center;text-align:center;gap:9px;padding:16px 14px;
  background:rgba(255,255,255,.08);-webkit-backdrop-filter:blur(16px) saturate(150%);backdrop-filter:blur(16px) saturate(150%);
  border-radius:18px;border:1px solid rgba(255,255,255,.16);
  box-shadow:0 8px 26px rgba(0,0,0,.28),inset 0 1px 0 rgba(255,255,255,.12);transition:background .15s,transform .15s}
.user-chip:hover{background:rgba(255,255,255,.11)}
.user-avatar{width:66px;height:66px;border-radius:50%;
  background:linear-gradient(135deg,var(--pri2),var(--pri3));
  display:flex;align-items:center;justify-content:center;font-size:25px;font-weight:800;color:white;flex-shrink:0;
  box-shadow:0 4px 14px rgba(26,173,186,.45),0 2px 8px rgba(0,0,0,.3);border:2.5px solid rgba(255,255,255,.22)}
.user-avatar img{width:100%;height:100%;object-fit:cover;border-radius:50%}
.user-name{font-size:16.5px;font-weight:800;line-height:1.3;width:100%;
  background:linear-gradient(135deg,#22C4D4,#1AADBA);
  -webkit-background-clip:text;background-clip:text;color:transparent;
  white-space:normal;word-break:break-word}
.user-role{font-size:12.5px;color:rgba(255,255,255,.82);font-weight:600}
.user-edit-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;
  margin-top:2px;padding:7px 18px;border-radius:10px;cursor:pointer;text-decoration:none;
  font-size:12.5px;font-weight:700;color:#fff;
  background:linear-gradient(135deg,var(--pri2),var(--pri3));
  border:1px solid rgba(255,255,255,.22);box-shadow:0 4px 12px rgba(26,173,186,.35);transition:transform .15s,filter .15s}
.user-edit-btn:hover{transform:translateY(-1px);filter:brightness(1.08);color:#fff}
.logout-btn{color:rgba(255,255,255,.4);font-size:12px;text-decoration:none;cursor:pointer}
.logout-btn:hover{color:var(--re)}

/* ── Topbar ── */
.tb-left{display:flex;align-items:center;gap:12px}
.tb-logo{width:48px;height:48px;border-radius:12px;background:transparent;padding:0;object-fit:contain;filter:drop-shadow(0 4px 12px rgba(26,173,186,.4));
  box-shadow:0 3px 14px rgba(26,173,186,.35),0 1px 5px rgba(0,0,0,.25)}
.tb-title{font-size:14px;font-weight:800;color:rgba(255,255,255,.95)}
.tb-sub{font-size:11px;color:rgba(255,255,255,.5)}
.tb-right{display:flex;align-items:center;gap:6px}
.nb-pop{position:absolute;top:42px;left:0;width:340px;max-height:460px;overflow-y:auto;background:var(--bg2);border:1px solid var(--brd1);border-radius:14px;box-shadow:0 14px 44px rgba(0,0,0,.45);z-index:2000;padding:6px}
[dir="ltr"] .nb-pop{left:auto;right:0}
.nb-h{display:flex;justify-content:space-between;align-items:center;padding:8px 10px 10px;border-bottom:1px solid var(--brd1);margin-bottom:4px}
.nb-h b{font-size:13px}
.nb-ra{font-size:11px;color:var(--pri2);cursor:pointer;font-weight:700}
.nb-ra:hover{text-decoration:underline}
.nb-item{display:flex;gap:9px;align-items:flex-start;padding:10px;border-radius:10px;cursor:pointer;border-bottom:1px solid var(--brd1)}
.nb-item:last-child{border-bottom:none}
.nb-item:hover{background:rgba(26,173,186,.08)}
.nb-item.unread{background:rgba(245,166,35,.07)}
.nb-ic{width:30px;height:30px;border-radius:9px;background:rgba(123,104,238,.15);display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
.nb-tt{font-size:12.5px;font-weight:700;line-height:1.4}
.nb-bd{font-size:11px;color:var(--mu);margin-top:2px;line-height:1.5}
.nb-tm{font-size:10px;color:var(--m2);margin-top:3px}
/* Phone-token wrapper — forces country code on the LEFT and digits on the RIGHT inside RTL text.
   Used by window.fmtMsg() to isolate phone fragments ("📱 +965 12345678") from the surrounding
   Arabic text so the bidi algorithm doesn't reorder them. */
.ph-ltr{direction:ltr;unicode-bidi:isolate;display:inline-block;font-family:'JetBrains Mono',monospace;font-weight:700;white-space:nowrap}
/* Twin-span bilingual labels — write both languages in the markup; one is hidden by current lang.
   Used by server-rendered pages (forelse rows, Blade output) that can't be swapped by JS easily. */
html[lang="en"] .lang-ar{display:none !important}
html[lang="ar"] .lang-en{display:none !important}
html:not([lang]) .lang-en{display:none !important}

/* ──────────────────────────────────────────────────────────────
   "Visitor Client" chip — marks a walk-in (acquisition_type = walk_in).
   A walking-figure emoji that bobs like it's stepping, plus a slight
   glow on the chip. The chip itself does NOT translate horizontally
   (we're inside tables where that would break layout) — only the
   emoji moves, which reads as footsteps without disturbing the row.
   Used anywhere a card is listed: cards/index, reports/*, dashboards.
   ────────────────────────────────────────────────────────────── */
.chip-walkin{
  display:inline-flex;align-items:center;gap:5px;
  background:linear-gradient(135deg,rgba(245,166,35,.16),rgba(245,166,35,.04));
  color:#c2761a;
  border:1px dashed rgba(194,118,26,.55);
  border-radius:12px;
  padding:2px 9px 2px 7px;
  font-size:10.5px;
  font-weight:800;
  font-family:inherit;
  white-space:nowrap;
  box-shadow:0 0 0 0 rgba(194,118,26,.4);
  animation:walkinGlow 2.6s ease-in-out infinite;
}
.chip-walkin .walkin-emoji{
  display:inline-block;
  transform-origin:50% 100%;
  animation:walkinStep 0.7s ease-in-out infinite;
}
.chip-walkin:hover{filter:brightness(1.05)}
@keyframes walkinStep{
   0%,100%{transform:translateY(0)   rotate(-4deg) scale(1)}
   25%    {transform:translateY(-2px) rotate(3deg)  scale(1.02)}
   50%    {transform:translateY(0)    rotate(5deg)  scale(1)}
   75%    {transform:translateY(-1px) rotate(-3deg) scale(1.02)}
}
@keyframes walkinGlow{
   0%,100%{box-shadow:0 0 0 0 rgba(194,118,26,.35)}
   50%    {box-shadow:0 0 0 3px rgba(194,118,26,0)}
}
/* reduced-motion preference — stop the animation */
@media (prefers-reduced-motion:reduce){
  .chip-walkin,.chip-walkin .walkin-emoji{animation:none !important}
}
/* Small inline variant for dense table cells */
.chip-walkin.chip-walkin-sm{font-size:9.5px;padding:1px 7px 1px 5px;gap:3px}
/* Bigger highlight variant (card-view tiles / dashboard list) */
.chip-walkin.chip-walkin-lg{font-size:12.5px;padding:4px 12px 4px 10px;gap:7px}
.nb-empty{text-align:center;padding:30px 12px;color:var(--mu);font-size:12px}
.tb-btn{display:flex;align-items:center;gap:5px;background:var(--bg3);
  border:1px solid var(--brd1);border-radius:7px;padding:6px 10px;
  font-size:11px;font-weight:600;color:var(--m2);cursor:pointer;
  font-family:'Tajawal',sans-serif;text-decoration:none;white-space:nowrap}
.tb-btn:hover{border-color:var(--pri);color:var(--pri2)}
.tb-btn.primary{background:rgba(46,134,171,.15);border-color:rgba(46,134,171,.35);color:var(--pri2)}
.tb-btn.success{background:rgba(34,201,122,.1);border-color:rgba(34,201,122,.25);color:var(--gr)}
.theme-toggle{background:none;border:1px solid var(--brd1);border-radius:8px;
  padding:5px 8px;cursor:pointer;font-size:14px}

/* ── Cards / KPIs ── */
.kpi-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin-bottom:16px}
.kpi-card{background:var(--card-bg);border:1px solid var(--card-brd);border-radius:13px;
  padding:14px 16px;position:relative;overflow:hidden;transition:all .2s}
.kpi-card:hover{border-color:var(--pri);transform:translateY(-2px)}
.kpi-card::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2px}
.kpi-blue::after{background:linear-gradient(90deg,transparent,var(--pri),transparent)}
.kpi-teal::after{background:linear-gradient(90deg,transparent,var(--pri2),transparent)}
.kpi-green::after{background:linear-gradient(90deg,transparent,var(--gr),transparent)}
.kpi-orange::after{background:linear-gradient(90deg,transparent,var(--or),transparent)}
.kpi-purple::after{background:linear-gradient(90deg,transparent,var(--pu),transparent)}
.kpi-label{font-size:9px;color:var(--mu);text-transform:uppercase;letter-spacing:.5px;margin-bottom:5px}
.kpi-value{font-size:1.3rem;font-weight:800;font-family:'JetBrains Mono',monospace;margin-bottom:3px}
.kpi-blue .kpi-value{color:var(--pri)}.kpi-teal .kpi-value{color:var(--pri2)}
.kpi-green .kpi-value{color:var(--gr)}.kpi-orange .kpi-value{color:var(--or)}
.kpi-purple .kpi-value{color:var(--pu)}
.kpi-sub{font-size:10px;color:var(--mu)}
.kpi-icon{position:absolute;left:-4px;bottom:-6px;font-size:44px;opacity:.05}

/* ── Panel / Card ── */
.panel{background:var(--card-bg);border:1px solid var(--card-brd);border-radius:13px;overflow:hidden;margin-bottom:16px}
.panel-header{padding:14px 16px;border-bottom:1px solid var(--brd1);
  display:flex;align-items:center;justify-content:space-between}
.panel-title{font-size:13px;font-weight:700}
.panel-body{padding:16px}

/* ── Table ── */
.data-table{width:100%;border-collapse:collapse}
.data-table th{font-size:10px;color:var(--mu);text-transform:uppercase;
  padding:10px 12px;text-align:right;border-bottom:2px solid var(--brd1);
  background:var(--inp-bg);white-space:nowrap;font-weight:700;position:sticky;top:0;z-index:2}
.data-table td{font-size:12px;padding:9px 12px;border-bottom:1px solid var(--brd1)}
.data-table tbody tr:nth-child(even) td{background:rgba(120,150,200,.045)}
.data-table tr:hover td{background:rgba(46,134,171,.08)}
.data-table tr:last-child td{border-bottom:none}
.data-table tr.row-modified td{background:rgba(245,166,35,.06)!important}
.data-table tr.row-modified td:first-child{border-right:3px solid var(--or)}
/* ── CC card rows — purple tint ── */
.data-table tr.row-cc-card td{background:linear-gradient(90deg,rgba(123,104,238,.07),transparent 80%)!important}
.data-table tr.row-cc-card td:first-child{border-right:3px solid #7b68ee}
.data-table tr.row-cc-card:hover td{background:linear-gradient(90deg,rgba(123,104,238,.13),rgba(123,104,238,.04) 80%)!important}
.table-scroll{overflow-x:auto;max-height:500px;overflow-y:auto}

/* ── KhFilter: Excel-style per-column sort + filter (reusable across tables) ── */
.data-table thead th.kh{cursor:pointer;user-select:none;position:sticky;top:0;z-index:2}
.data-table thead th.kh:hover{background:rgba(123,104,238,.08)}
.data-table thead th.kh.srt{color:#a898ff}
.data-table thead th.kh.flt{background:rgba(123,104,238,.12)}
.data-table thead th.kh .ar{display:inline-block;font-size:9px;margin:0 3px;color:#a898ff}
.data-table thead th.kh .kh-fn{display:inline-block;font-size:10px;opacity:.6;margin-inline-start:3px}
.data-table thead th.kh.flt .kh-fn{opacity:1;color:#a898ff}
.k-fmenu{display:none;position:fixed;width:260px;max-height:420px;background:var(--card-bg);border:1px solid var(--card-brd);border-radius:11px;box-shadow:0 14px 42px rgba(0,0,0,.42);padding:9px;z-index:9000;overflow:hidden;font-family:'Tajawal',sans-serif}
.kfm-srt{display:flex;gap:6px;margin-bottom:7px}
.kfm-srt button{flex:1;padding:5px 7px;border-radius:7px;border:1px solid var(--brd2);background:var(--bg3);color:var(--tx);font-size:11px;font-weight:700;cursor:pointer}
.kfm-srt button:hover{border-color:#7b68ee;color:#a898ff}
.kfm-srch{width:100%;margin-bottom:7px;padding:6px 9px;font-size:12px}
.kfm-it{display:flex;align-items:center;gap:7px;padding:4px 6px;border-radius:6px;cursor:pointer;font-size:11.5px}
.kfm-it:hover{background:rgba(123,104,238,.08)}
.kfm-it input{margin:0;flex-shrink:0}
.kfm-it span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.kfm-all{border-bottom:1px solid var(--brd1);padding-bottom:7px;margin-bottom:4px;font-weight:800}
.kfm-list{max-height:220px;overflow-y:auto;margin-bottom:7px;padding-inline-end:3px}
.kfm-list::-webkit-scrollbar{width:6px}
.kfm-list::-webkit-scrollbar-thumb{background:rgba(255,255,255,.14);border-radius:3px}
.kfm-note{color:var(--mu);font-size:10px;padding:5px;text-align:center}
.kfm-act{display:flex;gap:6px;padding-top:7px;border-top:1px solid var(--brd1)}
.kfm-ok,.kfm-cl{flex:1;padding:7px;border-radius:7px;border:0;font-weight:800;font-size:11.5px;cursor:pointer}
.kfm-ok{background:linear-gradient(135deg,#7b68ee,#5f4bc4);color:#fff}
.kfm-ok:hover{filter:brightness(1.08)}
.kfm-cl{background:var(--bg3);color:var(--mu);border:1px solid var(--brd2)}
.kfm-cl:hover{color:var(--re);border-color:rgba(224,80,80,.3)}

/* ── Forms ── */
.form-group{margin-bottom:14px}
.form-label{display:block;font-size:10px;color:var(--mu);text-transform:uppercase;
  letter-spacing:.4px;margin-bottom:6px;font-weight:600}
.form-control{width:100%;background:var(--inp-bg);border:1px solid var(--inp-brd);
  border-radius:9px;padding:10px 13px;color:var(--tx);
  font-family:'Tajawal',sans-serif;font-size:14px;outline:none;transition:border-color .2s}
.form-control:focus{border-color:var(--pri);box-shadow:0 0 0 3px rgba(46,134,171,.1)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.form-row-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px}
.form-section{margin-bottom:18px;padding-bottom:18px;border-bottom:1px solid var(--brd1)}
.form-section:last-child{border-bottom:none;margin-bottom:0;padding-bottom:0}
.form-section-title{font-size:11px;font-weight:700;color:var(--pri2);text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px}

/* ── Buttons ── */
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border:none;
  border-radius:9px;font-family:'Tajawal',sans-serif;font-size:13px;font-weight:700;cursor:pointer}
.btn-primary{background:linear-gradient(135deg,var(--pri2),var(--pri),var(--pri3));color:white;box-shadow:0 4px 14px rgba(46,134,171,.3)}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(46,134,171,.4)}
.btn-success{background:var(--gr);color:white}.btn-success:hover{opacity:.9}
.btn-danger{background:var(--re);color:white}.btn-danger:hover{opacity:.9}
.btn-warning{background:var(--or);color:white}.btn-warning:hover{opacity:.9}
.btn-ghost{background:var(--inp-bg);border:1px solid var(--brd1);color:var(--m2)}
.btn-ghost:hover{border-color:var(--pri);color:var(--pri2)}
.btn-sm{padding:6px 12px;font-size:11px;border-radius:7px}
.btn-xl{padding:12px 28px;font-size:15px;border-radius:11px}

/* ── Badges ── */
.badge{display:inline-flex;align-items:center;gap:3px;padding:2px 8px;border-radius:12px;font-size:10px;font-weight:700}
.badge-blue{background:rgba(46,134,171,.15);color:var(--pri2);border:1px solid rgba(46,134,171,.25)}
.badge-green{background:rgba(34,201,122,.12);color:var(--gr);border:1px solid rgba(34,201,122,.22)}
.badge-orange{background:rgba(245,166,35,.15);color:var(--or);border:1px solid rgba(245,166,35,.25)}
.badge-red{background:rgba(224,80,80,.12);color:var(--re);border:1px solid rgba(224,80,80,.22)}
.badge-purple{background:rgba(123,104,238,.12);color:var(--pu);border:1px solid rgba(123,104,238,.22)}
.badge-gray{background:rgba(90,122,154,.1);color:var(--m2);border:1px solid var(--brd1)}

/* ── Alerts ── */
.alert{padding:11px 14px;border-radius:9px;font-size:12px;margin-bottom:14px;display:none}
.alert.show{display:block}
.alert-error{background:rgba(224,80,80,.08);border:1px solid rgba(224,80,80,.25);color:var(--re)}
.alert-success{background:rgba(34,201,122,.08);border:1px solid rgba(34,201,122,.25);color:var(--gr)}
.alert-info{background:rgba(46,134,171,.08);border:1px solid rgba(46,134,171,.2);color:var(--pri2)}
.alert-warning{background:rgba(245,166,35,.08);border:1px solid rgba(245,166,35,.2);color:var(--or)}

/* ── Modal ── */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.85);z-index:9000;
  display:none;align-items:center;justify-content:center;backdrop-filter:blur(7px);padding:16px}
.modal-overlay.open{display:flex}
.modal{background:var(--bg3);border:1px solid rgba(46,134,171,.2);border-radius:18px;
  width:580px;max-width:100%;max-height:88dvh;display:flex;flex-direction:column;
  box-shadow:var(--shadow);animation:modalUp .3s cubic-bezier(.16,1,.3,1)}
.modal.modal-wide{width:720px}.modal.modal-narrow{width:460px}.modal.modal-xl{width:860px}
@keyframes modalUp{from{opacity:0;transform:scale(.96) translateY(10px)}to{opacity:1;transform:none}}
.modal-header{padding:15px 19px;border-bottom:1px solid var(--brd1);
  display:flex;align-items:center;justify-content:space-between;flex-shrink:0}
.modal-title{font-size:14px;font-weight:800}
.modal-close{background:var(--inp-bg);border:1px solid var(--brd1);border-radius:6px;
  width:26px;height:26px;display:flex;align-items:center;justify-content:center;
  font-size:13px;color:var(--mu);cursor:pointer}
.modal-close:hover{border-color:var(--re);color:var(--re)}
.modal-body{padding:16px 19px;overflow-y:auto;flex:1}
.modal-footer{padding:11px 19px;border-top:1px solid var(--brd1);
  display:flex;gap:7px;justify-content:flex-end;flex-shrink:0}

/* ── Toast ── */
.toast-container{position:fixed;bottom:20px;left:50%;transform:translateX(-50%);
  z-index:99999;display:flex;flex-direction:column;gap:8px;pointer-events:none}
.toast{padding:10px 22px;border-radius:10px;font-size:12px;font-weight:700;
  white-space:nowrap;animation:toastIn .3s ease;box-shadow:var(--shadow)}
.toast-success{background:rgba(34,201,122,.15);border:1px solid rgba(34,201,122,.35);color:var(--gr)}
.toast-error{background:rgba(224,80,80,.15);border:1px solid rgba(224,80,80,.35);color:var(--re)}
.toast-info{background:rgba(46,134,171,.15);border:1px solid rgba(46,134,171,.35);color:var(--pri2)}
@keyframes toastIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}

/* ── AC Number ── */
.ac-num{font-family:'JetBrains Mono',monospace;font-size:11px;font-weight:700;color:var(--pri2);
  background:rgba(46,134,171,.12);padding:3px 8px;border-radius:5px;border:1px solid rgba(46,134,171,.25)}
.mono{font-family:'JetBrains Mono',monospace}
.c-blue{color:var(--pri)}.c-teal{color:var(--pri2)}.c-green{color:var(--gr)}
.c-orange{color:var(--or)}.c-red{color:var(--re)}.c-muted{color:var(--mu)}

/* ── Scrollbar — visible & lively ── */
::-webkit-scrollbar{width:7px;height:7px}
::-webkit-scrollbar-track{background:rgba(255,255,255,.04);border-radius:4px}
::-webkit-scrollbar-thumb{background:var(--brd2);border-radius:4px;border:1px solid rgba(255,255,255,.08);transition:background .18s}
::-webkit-scrollbar-thumb:hover{background:var(--pri3)}
::-webkit-scrollbar-corner{background:transparent}
[data-theme="light"] ::-webkit-scrollbar-thumb{background:#8aabca}
[data-theme="light"] ::-webkit-scrollbar-thumb:hover{background:#1AADBA}

/* ══════════════════════════════════════════
   MOBILE NAVIGATION ELEMENTS
   ══════════════════════════════════════════ */
.mob-header{
  display:none;position:fixed;top:0;left:0;right:0;z-index:1000;
  height:56px;background:var(--sb-bg);border-bottom:1px solid rgba(255,255,255,.1);
  align-items:center;padding:0 14px;gap:10px;
}
.mob-burger{
  width:38px;height:38px;border-radius:9px;background:rgba(255,255,255,.1);
  border:none;color:white;font-size:20px;cursor:pointer;
  display:flex;align-items:center;justify-content:center;flex-shrink:0;
}
.mob-logo-row{display:flex;align-items:center;gap:9px;flex:1;min-width:0}
.mob-logo{width:40px;height:40px;object-fit:contain;border-radius:10px;background:transparent;padding:0;flex-shrink:0;filter:drop-shadow(0 3px 10px rgba(26,173,186,.4));
  box-shadow:0 2px 12px rgba(26,173,186,.4),0 1px 4px rgba(0,0,0,.3)}
.mob-title{font-size:13px;font-weight:800;color:white;line-height:1.2;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.mob-title small{display:block;font-size:9px;color:rgba(255,255,255,.5);font-weight:400}
.mob-theme-btn{width:34px;height:34px;border-radius:8px;background:rgba(255,255,255,.1);
  border:none;color:white;font-size:15px;cursor:pointer;flex-shrink:0;display:flex;align-items:center;justify-content:center}

.mob-overlay{
  display:none;position:fixed;inset:0;background:rgba(0,0,0,.65);
  z-index:1500;backdrop-filter:blur(4px);
}
.mob-overlay.open{display:block}

.mob-bottom-nav{
  display:none;position:fixed;bottom:0;left:0;right:0;z-index:998;
  background:var(--sb-bg);border-top:1px solid rgba(255,255,255,.08);
  padding:4px 0 calc(6px + env(safe-area-inset-bottom));
}
.mob-nav-items{display:flex;justify-content:space-around;align-items:flex-start}
.mob-nav-item{
  display:flex;flex-direction:column;align-items:center;gap:2px;
  padding:5px 8px;border-radius:10px;cursor:pointer;
  min-width:52px;border:none;background:none;
  font-family:'Tajawal',sans-serif;transition:all .15s;position:relative;
}
.mob-nav-item:active{transform:scale(.9)}
.mob-nav-item.on{background:rgba(46,134,171,.2)}
.mob-nav-icon{font-size:20px;line-height:1.2}
.mob-nav-lbl{font-size:9px;color:rgba(255,255,255,.55);font-weight:600;white-space:nowrap}
.mob-nav-item.on .mob-nav-lbl{color:var(--pri2)}
.mob-nav-dot{
  position:absolute;top:3px;right:5px;width:8px;height:8px;
  border-radius:50%;background:var(--or);border:2px solid var(--sb-bg);display:none;
}
.mob-nav-dot.show{display:block}

.mob-more-sheet{
  position:fixed;bottom:0;left:0;right:0;z-index:1600;
  background:var(--bg2);border-radius:20px 20px 0 0;
  border-top:1px solid var(--brd1);
  transform:translateY(100%);transition:transform .3s cubic-bezier(.16,1,.3,1);
  padding:14px 0 calc(16px + env(safe-area-inset-bottom));
  max-height:70dvh;overflow-y:auto;
}
.mob-more-sheet.open{transform:translateY(0)}
.mob-sheet-handle{width:38px;height:4px;background:var(--brd2);border-radius:2px;margin:0 auto 14px}
.mob-sheet-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;padding:0 14px 6px}
.mob-sheet-item{
  display:flex;flex-direction:column;align-items:center;gap:5px;
  padding:12px 6px;border-radius:12px;background:var(--bg3);
  border:1px solid var(--brd1);cursor:pointer;text-align:center;
}
.mob-sheet-item:active{transform:scale(.95)}
.mob-sheet-ico{font-size:22px}
.mob-sheet-lbl{font-size:10px;color:var(--m2);font-weight:600;line-height:1.2}

/* ══════════════════════════════════════════
   RESPONSIVE BREAKPOINTS
   ══════════════════════════════════════════ */
@media(max-width:768px){
  /* Show mobile UI */
  .mob-header{display:flex!important}
  .mob-bottom-nav{display:block!important}

  /* Hide desktop elements */
  .sidebar{
    position:fixed!important;right:0;top:0;bottom:0;z-index:1600;
    transform:translateX(100%);transition:transform .3s cubic-bezier(.16,1,.3,1);
    width:270px!important;height:100dvh!important;overflow-y:auto;
  }
  .sidebar.mob-open{transform:translateX(0)!important;box-shadow:-8px 0 30px rgba(0,0,0,.5)}

  /* Topbar — hidden on mobile (mob-header replaces it) */
  .topbar{display:none!important}

  /* Content */
  .main-wrap{padding-top:56px}
  .page-body{padding:10px 12px;padding-bottom:75px!important}

  /* KPIs */
  .kpi-grid{grid-template-columns:repeat(2,1fr)!important;gap:8px}
  .kpi-card{padding:10px 12px}
  .kpi-value{font-size:1.05rem!important}
  .kpi-label{font-size:8px!important}

  /* Charts */
  .crow2,.top2row,.trow{grid-template-columns:1fr!important}
  .cbx{height:160px!important}

  /* Cards grid */
  .cgd{grid-template-columns:1fr!important}

  /* FA perm grid */
  .fa-perm-grid{grid-template-columns:1fr 1fr!important}

  /* Employees grid */
  .egd{grid-template-columns:1fr!important}

  /* Settings grid */
  .sgd{grid-template-columns:1fr!important}

  /* Modals — slide up from bottom */
  .modal{
    width:100%!important;max-width:100%!important;
    max-height:92dvh!important;
    border-radius:20px 20px 0 0!important;
    position:fixed;bottom:0;left:0;right:0;margin:0;
  }
  .modal-overlay{align-items:flex-end!important;padding:0!important}

  /* Forms */
  .form-row,.form-row-3{grid-template-columns:1fr!important}

  /* Reports */
  .rpt-tabs{overflow-x:auto;flex-wrap:nowrap;gap:2px}
  .rtab{font-size:10px;padding:6px 8px;white-space:nowrap}
  .rfgr{grid-template-columns:1fr 1fr!important}
  .diag-grid{grid-template-columns:1fr!important}
  .diag-cbx,.diag-mini-cbx{height:150px!important}

  /* Tables */
  .table-scroll{max-height:380px}
  .data-table{font-size:11px}
  .data-table th,.data-table td{padding:7px 8px}

  /* Tree filter bar */
  .tree-filter-bar{flex-direction:column;align-items:stretch}
  .tree-filter-bar select,.tree-filter-bar input{width:100%}

  /* Edit account page */
  .erp-fields{grid-template-columns:1fr!important}
  .edit-search-bar .form-row{grid-template-columns:1fr!important}

  /* Theme button mobile */
  .theme-btn{top:66px;left:8px;padding:4px 8px;font-size:12px}

  /* Hide demo dbar */
  .dbar{display:none!important}

  /* ── Mobile layout hardening (visible borders + no horizontal cut-off) ── */
  html,body{overflow-x:hidden;max-width:100vw}
  .main-wrap{max-width:100vw;overflow-x:hidden}
  .page-body{max-width:100%;box-sizing:border-box;padding-top:14px;padding-bottom:80px!important}
  .page-body > *{max-width:100%;box-sizing:border-box}

  /* Call-center screen: stack its internal sidebar instead of a 220px column */
  #cc-shell{flex-direction:column!important;min-height:auto!important}
  #cc-nav{width:100%!important;flex-direction:row!important;overflow-x:auto;-webkit-overflow-scrolling:touch;
    border-left:none!important;border-bottom:1px solid var(--brd1)!important;padding:6px!important;gap:5px}
  #cc-nav > *{flex-shrink:0}
  #cc-nav > div:first-child{display:none}

  /* Wide tables/filters scroll INSIDE their box (not the whole page) */
  .k-scroll,.table-scroll,.monthly-table-wrap,.rpt-table-wrap{max-width:100%;overflow-x:auto;-webkit-overflow-scrolling:touch}
  .k-bar{gap:6px}

  /* Dashboard leaderboards & gradient bars fit small screens */
  .ig-lead-nm{font-size:13px}
  .ig-lead-big .v{font-size:1.4rem}

  /* Any content shell wrapper: ensure rounded borders are fully on-screen */
  [style*="min-height:calc(100vh"]{min-height:auto!important;max-width:100%;overflow:hidden}

  /* ══ Responsive tables — NO horizontal scroll: each row becomes a stacked card ══ */
  table.data-table, table.k-tbl, table.nt-tbl, table.ib-tbl, table.rx-tbl, table.cc-tbl{display:block;width:100%}
  table.data-table thead, table.k-tbl thead, table.nt-tbl thead, table.ib-tbl thead, table.rx-tbl thead, table.cc-tbl thead,
  table.k-tbl tfoot{display:none!important}
  table.data-table tbody, table.k-tbl tbody, table.nt-tbl tbody, table.ib-tbl tbody, table.rx-tbl tbody, table.cc-tbl tbody{display:block;width:100%}
  table.data-table tbody tr, table.k-tbl tbody tr, table.nt-tbl tbody tr, table.ib-tbl tbody tr, table.rx-tbl tbody tr, table.cc-tbl tbody tr{
    display:block;width:100%;margin:0 0 9px;border:1px solid var(--card-brd)!important;border-radius:11px;
    overflow:hidden;background:var(--card-bg);box-shadow:0 2px 8px rgba(0,0,0,.1)}
  table.data-table tbody td, table.k-tbl tbody td, table.nt-tbl tbody td, table.ib-tbl tbody td, table.rx-tbl tbody td, table.cc-tbl tbody td{
    display:flex!important;justify-content:space-between;align-items:center;gap:12px;width:auto!important;
    text-align:start!important;padding:8px 12px!important;border:none!important;
    border-bottom:1px solid var(--brd1)!important;white-space:normal!important;position:static!important}
  table tbody td[data-label]::before{content:attr(data-label);font-weight:800;color:var(--mu);
    font-size:10px;text-transform:uppercase;letter-spacing:.3px;flex-shrink:0;max-width:45%}
  table tbody td:last-child{border-bottom:none!important}
  /* loading / empty full-width rows keep centered */
  table tbody td[colspan]{justify-content:center!important}
  table tbody td[colspan]::before{display:none}
  /* the table's scroll box no longer needs height caps on mobile */
  .k-scroll,.table-scroll{max-height:none!important;overflow:visible!important}
}

/* Extra small phones */
@media(max-width:390px){
  .mob-nav-item{min-width:44px;padding:4px}
  .mob-nav-lbl{font-size:8px}
  .kpi-grid{gap:6px}
  .mob-sheet-grid{grid-template-columns:repeat(3,1fr)}
}

/* ══════════════════════════════════════════
   FONT SIZE & READABILITY UPGRADES
   ══════════════════════════════════════════ */
html{font-size:16px}
/* Sidebar */
.nav-item{font-size:14px!important;padding:10px 12px!important}
.nav-section{font-size:11px!important;padding:10px 12px 5px!important}
.nav-badge{font-size:11px!important;padding:2px 9px!important}
.sb-logo{width:105px!important;height:105px!important}
.sb-brand{font-size:14px!important;font-weight:800!important;color:white!important}
.sb-brand small{font-size:11px!important;color:rgba(255,255,255,.6)!important}
.user-name{font-size:14px!important;font-weight:800!important;
  background:linear-gradient(135deg,#22C4D4,#1AADBA)!important;
  -webkit-background-clip:text!important;background-clip:text!important;color:transparent!important;}
.user-role{font-size:11px!important;color:rgba(255,255,255,.6)!important}
.logout-btn{font-size:14px!important;color:rgba(255,255,255,.5)!important}
/* Topbar — always light text on dark topbar */
.tb-title{font-size:18px!important;font-weight:800!important;color:rgba(255,255,255,.98)!important}
.tb-sub{font-size:12px!important;color:rgba(255,255,255,.5)!important}
.tb-logo{width:52px!important;height:52px!important;border-radius:14px!important}
/* Header ~1cm (38px) from top — wider, more beautiful */
.main-wrap{padding-top:14px!important}
.topbar{
  top:14px!important;
  margin:0 14px!important;
  border-radius:16px!important;
  height:62px!important;
  background:linear-gradient(135deg,rgba(10,22,40,.97) 0%,rgba(14,32,56,.97) 60%,rgba(8,28,50,.97) 100%)!important;
  border:1px solid rgba(26,173,186,.22)!important;
  border-bottom:1px solid rgba(26,173,186,.18)!important;
  box-shadow:0 8px 32px rgba(0,0,0,.45),0 2px 0 rgba(26,173,186,.15),inset 0 1px 0 rgba(255,255,255,.06)!important;
  backdrop-filter:blur(20px)!important;
  -webkit-backdrop-filter:blur(20px)!important;
  padding:0 22px!important;
}
.tb-btn{font-size:13px!important;padding:8px 14px!important;border-radius:9px!important}
.tb-btn.success{
  background:rgba(34,201,122,.12)!important;
  border:1px solid rgba(34,201,122,.3)!important;
  color:var(--gr)!important;
}
.tb-btn:hover{
  transform:translateY(-1px)!important;
  box-shadow:0 4px 12px rgba(26,173,186,.2)!important;
}
/* KPI */
.kpi-label{font-size:13px!important;text-transform:none!important;letter-spacing:0!important;font-weight:700!important;margin-bottom:8px!important}
.kpi-value{font-size:1.8rem!important;font-weight:900!important}
.kpi-sub{font-size:12px!important}
.kpi-card{padding:18px 20px!important;border-radius:16px!important}
/* Panel */
.panel-title{font-size:16px!important;font-weight:800!important}
.panel-header{padding:16px 20px!important}
.panel-body{padding:20px!important}
/* Table */
.data-table th{font-size:13px!important;text-transform:none!important;padding:12px 16px!important;font-weight:800!important}
.data-table td{font-size:14px!important;padding:12px 16px!important}
/* Forms */
.form-label{font-size:13px!important;text-transform:none!important;letter-spacing:0!important;color:var(--m2)!important;font-weight:700!important;margin-bottom:8px!important}
.form-control{font-size:15px!important;padding:12px 15px!important}
.form-section-title{font-size:15px!important;font-weight:800!important;margin-bottom:14px!important}
.form-group{margin-bottom:18px!important}
/* Buttons */
.btn{font-size:14px!important;padding:11px 22px!important;border-radius:10px!important}
.btn-sm{font-size:13px!important;padding:8px 16px!important;border-radius:8px!important}
.btn-xl{font-size:16px!important;padding:14px 34px!important;border-radius:12px!important}
/* Badges */
.badge{font-size:12px!important;padding:4px 11px!important;border-radius:14px!important}
/* Modal */
.modal-title{font-size:17px!important;font-weight:800!important}
.modal-body{padding:20px 22px!important}
.modal-footer{padding:14px 22px!important}
/* Toast */
.toast{font-size:14px!important;padding:12px 26px!important}
/* AC number */
.ac-num{font-size:13px!important;padding:4px 10px!important}
/* Alerts */
.alert{font-size:14px!important;padding:14px 18px!important}
/* Page body */
.page-body{padding:24px!important}
/* Panel spacing */
.panel{border-radius:16px!important;margin-bottom:20px!important}

/* ══════════════════════════════════════════
   LTR / ENGLISH DIRECTION OVERRIDES
   ══════════════════════════════════════════ */
[dir="ltr"] .sidebar{border-left:1px solid var(--brd1);border-right:none}
[dir="ltr"] .nav-item.active::before{right:auto;left:0;border-radius:0 2px 2px 0}
[dir="ltr"] .nav-badge{margin-right:0;margin-left:auto}
[dir="ltr"] .user-chip .logout-btn{margin-right:0;margin-left:auto}
[dir="ltr"] .sb-footer .user-chip{flex-direction:row}
[dir="ltr"] .tb-left{flex-direction:row}
[dir="ltr"] .tb-right{flex-direction:row}
[dir="ltr"] .data-table th,[dir="ltr"] .data-table td{text-align:left}
[dir="ltr"] .form-label{text-align:left}
[dir="ltr"] .kpi-label,[dir="ltr"] .kpi-sub{text-align:left}
[dir="ltr"] .panel-title{text-align:left}
[dir="ltr"] .mob-nav-items{flex-direction:row}
[dir="ltr"] .mob-title{text-align:left}
[dir="ltr"] .topbar,[dir="ltr"] .mob-header{direction:ltr}
[dir="ltr"] .form-control,[dir="ltr"] input,[dir="ltr"] select,[dir="ltr"] textarea{text-align:left;direction:ltr}
[dir="ltr"] .alert,[dir="ltr"] .toast{text-align:left}
[dir="ltr"] .btn-group{flex-direction:row}
[dir="ltr"] .sb-header{flex-direction:row}
[dir="ltr"] .user-name,[dir="ltr"] .user-role{text-align:left}

/* Language toggle button */
.lang-toggle-btn{
  display:flex;align-items:center;gap:5px;
  background:rgba(26,173,186,.1);
  border:1px solid rgba(26,173,186,.3);
  border-radius:8px;padding:5px 11px;
  font-size:12px;font-weight:700;color:var(--pri2);
  cursor:pointer;font-family:'Tajawal',sans-serif;
  transition:all .2s;white-space:nowrap;
}
.lang-toggle-btn:hover{background:rgba(26,173,186,.22);border-color:var(--pri2)}
.lang-toggle-btn .lang-flag{font-size:15px}
</style>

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
      <img src="{{ asset('logo.png').'?v='.@filemtime(public_path('logo.png')) }}" class="sb-logo" alt="وفرة الخليجية للخدمات المالية"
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
        <img src="{{ asset('logo.png').'?v='.@filemtime(public_path('logo.png')) }}" class="tb-logo" alt="وفرة الخليجية للخدمات المالية"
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
/* Prevent stale CSRF (419) when the browser restores this page from bfcache */
window.addEventListener('pageshow', function(e){ if (e.persisted) { window.location.reload(); } });

const API = '{{ url("/api") }}';
let API_TOKEN = localStorage.getItem('wg_token') || '{{ session("api_token","") }}';

/* ══ SECURE LOGOUT — clears auth token from client storage BEFORE server POST ══
   Prevents another person picking up the device and auto-logging in.
   Language & theme preferences are kept (non-sensitive).
   ══════════════════════════════════════════════════════════════════════════════ */
function doLogout() {
  try {
    localStorage.removeItem('wg_token');   /* wipe Sanctum bearer token */
    API_TOKEN = '';
    sessionStorage.clear();                /* wipe splash flag + any temp state */
  } catch(e) {}
  document.getElementById('logout-form').submit();
}
@php
  $__cu = [];
  if (auth()->user()) {
    $__cu = auth()->user()->only('id','name','email','role','branch_id','photo');
    // Include the user's branch name (both languages) so JS dropdowns can show
    // "⭐ My Branch Name" as the top optgroup label, instead of a generic fallback.
    $__br = auth()->user()->branch;
    $__cu['branch'] = $__br ? ['id' => $__br->id, 'name_ar' => $__br->name_ar, 'name_en' => $__br->name_en, 'is_call_center' => (bool) ($__br->is_call_center ?? false)] : null;
  }
@endphp
const CURRENT_USER = @json($__cu);

// ── Theme ──────────────────────────────────────────────────
let curTheme = localStorage.getItem('wg_theme') || 'dark';
function applyTheme(){
  document.documentElement.setAttribute('data-theme', curTheme === 'light' ? 'light' : '');
  document.getElementById('theme-btn').textContent = curTheme === 'dark' ? '🌙' : '☀️';
}
function toggleTheme(){
  curTheme = curTheme === 'dark' ? 'light' : 'dark';
  localStorage.setItem('wg_theme', curTheme);
  applyTheme();
}
applyTheme();

// ══════════════════════════════════════════════════════════
// BILINGUAL i18n SYSTEM  (AR ↔ EN)
// ══════════════════════════════════════════════════════════
const I18N = {
  ar: {
    'company.short':   'وفرة الخليجية',
    'company.tagline': 'للخدمات المالية',
    'company.full':    'وفرة الخليجية للخدمات المالية',
    'nav.sec.main':    'الرئيسية',
    'nav.sec.create':  'إنشاء وتعديل',
    'nav.sec.cards':   '🗂 كروت العمولة',
    'nav.sec.cc':      '📞 مركز الاتصال',
    'nav.sec.reports': '📈 التقارير',
    'nav.sec.admin':   'الإدارة',
    'nav.dashboard':   'لوحة المتابعة',
    'nav.cards':       'كروت العمولات',
    'nav.modified':    'الحسابات المعدّلة',
    'nav.reports':     'التقارير',
    'nav.dynamic':     'تقرير ديناميكي',
    'nav.tree':        'شجرة الحسابات',
    'nav.create':      'كرت عمولة جديد',
    'nav.edit':        'تعديل حساب موجود',
    'nav.cc':          'مركز الاتصال',
    'nav.cc.pending':  'كروت CC الواردة',
    'nav.cc.accounts': 'حسابات CC',
    'nav.cc.reports':  'تقارير CC',
    'nav.cc.modified': 'الحسابات المعدّلة',
    'nav.cc.monthly':  'إحصائيات شهرية',
    'nav.cc.followup': 'العملاء قيد المتابعة',
    'nav.sec.reports': '📈 التقارير',
    'nav.reports.main':'التقارير',
    'nav.employees':   'الموظفون',
    'nav.managers':    'المديرون',
    'nav.branches':    'الفروع',
    'nav.permissions': 'الصلاحيات',
    'nav.settings':    'الإعدادات',
    'nav.import':      'استيراد بيانات',
    'nav.guide':       'دليل التشغيل',
    'nav.inbox':       'صندوق البريد',
    'nav.profile':     'الملف الشخصي',
    'nav.logout':      'تسجيل الخروج',
    'btn.newcard':     'كرت جديد',
    'btn.edit':        'تعديل',
    'btn.back':        'رجوع',
    'nav.edit_profile':'✏️ تعديل الملف',
    'tb.dept':         'الإدارة المالية',
    'mob.home':        'الرئيسية',
    'mob.cards':       'الكروت',
    'mob.reports':     'التقارير',
    'mob.employees':   'الموظفون',
    'mob.more':        'المزيد',
    'mob.modified':    'المعدّلة',
    'mob.tree':        'شجرة الحسابات',
    'mob.dynamic':     'تقرير ديناميكي',
    'mob.import':      'استيراد',
    'mob.logout':      'خروج',
    'badge.new':       'جديد',
    'role.admin':      'مدير مالي 💼',
    'role.branch':     'مدير فرع',
    'role.viewer':     'مشاهد 👁',
    'page.dashboard':  'لوحة المتابعة',
    'page.cards':      'كروت العمولات',
    'page.cards.new':  'كرت جديد',
    'page.cards.mod':  'الحسابات المعدّلة',
    'page.cards.edit': 'تعديل حساب',
    'page.cards.tree': 'شجرة الحسابات',
    'page.reports':    'التقارير',
    'page.dynamic':    'تقرير ديناميكي',
    'page.employees':  'الموظفون',
    'page.settings':   'الإعدادات',
    'page.import':     'استيراد بيانات',
    'page.cc':         'مركز الاتصال',
    'page.cc.pending': 'كروت CC الواردة',
    'page.guide':      'دليل التشغيل',
    /* Dashboard */
    'dash.kpi.total':     'إجمالي الحسابات',
    'dash.kpi.total.sub': 'حساب فريد (بدون تكرار شهري)',
    'dash.kpi.dep':       'إيداع فتح الحساب',
    'dash.kpi.dep.sub':   'إجمالي الإيداع الأولي',
    'dash.kpi.mon':       'الإيداع الشهري المتوقع',
    'dash.kpi.mon.sub':   'إجمالي الإيداع الشهري',
    'dash.kpi.mod':       'حسابات معدّلة',
    'dash.kpi.mod.sub':   'حسابات معدّلة',
    'dash.kpi.new':       'كروت مضافة حديثاً',
    'dash.kpi.new.sub':   'مضافة حديثاً',
    'dash.chart.branches':'🏢 عدد الحسابات المفتوحة لكل فرع',
    'dash.broker.cnt.title':'🥇 تقرير البروكرات — عدد الحسابات',
    'dash.mkt.title':     '📢 تقرير المسوّقين',
    'dash.cc.title':      '📞 مركز الاتصال — CC',
    'dash.cc.viewall':    'عرض الكل ←',
    'dash.broker.dep.title':'💰 البروكرات — إجمالي الإيداع الشهري',
    'dash.mods.title':    '✏️ آخر التعديلات',
    'dash.th.broker':     'البروكر',
    'dash.th.mkt':        'المسوّق',
    'dash.th.cnt':        'عدد الحسابات',
    'dash.th.dep':        'إيداع شهري',
    'dash.th.acno':       'رقم الحساب',
    'dash.th.status':     'الحالة',
    'dash.th.date':       'التاريخ',
    'dash.th.reason':     'السبب',
    'dash.th.by':         'بواسطة',
  },
  en: {
    'company.short':   'Wafra Gulf',
    'company.tagline': 'Financial Services',
    'company.full':    'Wafra Gulf Financial Services',
    'nav.sec.main':    'Main',
    'nav.sec.create':  'Create & Edit',
    'nav.sec.cards':   '🗂 Commission Cards',
    'nav.sec.cc':      '📞 Call Center',
    'nav.sec.reports': '📈 Reports',
    'nav.sec.admin':   'Administration',
    'nav.dashboard':   'Dashboard',
    'nav.cards':       'Commission Cards',
    'nav.modified':    'Modified Accounts',
    'nav.reports':     'Reports',
    'nav.dynamic':     'Dynamic Report',
    'nav.tree':        'Account Tree',
    'nav.create':      'New Commission Card',
    'nav.edit':        'Edit Existing Account',
    'nav.cc':          'Call Center',
    'nav.cc.pending':  'Incoming CC Cards',
    'nav.cc.accounts': 'CC Accounts',
    'nav.cc.reports':  'CC Reports',
    'nav.cc.modified': 'Modified Accounts',
    'nav.cc.monthly':  'Monthly Stats',
    'nav.cc.followup': 'Clients in Follow-up',
    'nav.sec.reports': '📈 Reports',
    'nav.reports.main':'Reports',
    'nav.employees':   'Employees',
    'nav.managers':    'Managers',
    'nav.branches':    'Branches',
    'nav.permissions': 'Permissions',
    'nav.settings':    'Settings',
    'nav.import':      'Import Data',
    'nav.guide':       'User Guide',
    'nav.inbox':       'Mailbox',
    'nav.profile':     'Profile',
    'nav.logout':      'Sign Out',
    'btn.newcard':     'New Card',
    'btn.edit':        'Edit',
    'btn.back':        'Back',
    'nav.edit_profile':'✏️ Edit Profile',
    'tb.dept':         'Finance Department',
    'mob.home':        'Home',
    'mob.cards':       'Cards',
    'mob.reports':     'Reports',
    'mob.employees':   'Staff',
    'mob.more':        'More',
    'mob.modified':    'Modified',
    'mob.tree':        'Account Tree',
    'mob.dynamic':     'Dynamic Report',
    'mob.import':      'Import',
    'mob.logout':      'Logout',
    'badge.new':       'New',
    'role.admin':      'Finance Admin 💼',
    'role.branch':     'Branch Manager',
    'page.dashboard':  'Dashboard',
    'page.cards':      'Commission Cards',
    'page.cards.new':  'New Card',
    'page.cards.mod':  'Modified Accounts',
    'page.cards.edit': 'Edit Account',
    'page.cards.tree': 'Account Tree',
    'page.reports':    'Reports',
    'page.dynamic':    'Dynamic Report',
    'page.employees':  'Employees',
    'page.settings':   'Settings',
    'page.import':     'Import Data',
    'page.cc':         'Call Center',
    'page.cc.pending': 'Incoming CC Cards',
    'page.guide':      'User Guide',
    'role.viewer':     'Viewer 👁',
    /* Dashboard */
    'dash.kpi.total':     'Total Accounts',
    'dash.kpi.total.sub': 'unique accounts (no monthly duplicates)',
    'dash.kpi.dep':       'Account Opening Deposit',
    'dash.kpi.dep.sub':   'Total initial deposit',
    'dash.kpi.mon':       'Expected Monthly Deposit',
    'dash.kpi.mon.sub':   'Total monthly deposit',
    'dash.kpi.mod':       'Modified Accounts',
    'dash.kpi.mod.sub':   'Modified accounts',
    'dash.kpi.new':       'Newly Added Cards',
    'dash.kpi.new.sub':   'Recently added',
    'dash.chart.branches':'🏢 Open Accounts per Branch',
    'dash.broker.cnt.title':'🥇 Brokers Report — Account Count',
    'dash.mkt.title':     '📢 Marketers Report',
    'dash.cc.title':      '📞 Call Center — CC',
    'dash.cc.viewall':    'View All →',
    'dash.broker.dep.title':'💰 Brokers — Total Monthly Deposit',
    'dash.mods.title':    '✏️ Recent Modifications',
    'dash.th.broker':     'Broker',
    'dash.th.mkt':        'Marketer',
    'dash.th.cnt':        'Account Count',
    'dash.th.dep':        'Monthly Deposit',
    'dash.th.acno':       'Account No.',
    'dash.th.status':     'Status',
    'dash.th.date':       'Date',
    'dash.th.reason':     'Reason',
    'dash.th.by':         'By',
  }
};

let curLang = localStorage.getItem('wg_lang') || 'ar';

function applyLang(lang) {
  const isEn  = lang === 'en';
  const dir   = isEn ? 'ltr' : 'rtl';
  const html  = document.documentElement;
  html.setAttribute('lang', lang);
  html.setAttribute('dir',  dir);

  /* Translate all data-i18n elements */
  document.querySelectorAll('[data-i18n]').forEach(el => {
    const key = el.getAttribute('data-i18n');
    const t   = I18N[lang]?.[key];
    if (t !== undefined) el.textContent = t;
  });

  /* Update lang buttons (desktop + mobile) */
  const flag  = isEn ? '🇸🇦' : '🇬🇧';
  const label = isEn ? 'عر'  : 'EN';
  ['lang-flag','lang-flag-mob'].forEach(id => {
    const el = document.getElementById(id); if (el) el.textContent = flag;
  });
  ['lang-label','lang-label-mob'].forEach(id => {
    const el = document.getElementById(id); if (el) el.textContent = label;
  });

  /* Update role text + username chip (re-renders in correct language) */
  if (typeof updateUserChip === 'function') updateUserChip();

  /* Logout arrow direction */
  const logoutBtn = document.querySelector('.logout-btn');
  if (logoutBtn) logoutBtn.textContent = isEn ? '➡' : '⬅';

  /* Save preference */
  localStorage.setItem('wg_lang', lang);
  curLang = lang;

  /* Re-apply mobile page title */
  updateMobTitle();

  /* ── Translate cards _nav sidebar (present on all 6 cards pages) ── */
  const _cn = {
    'cnav-hdr':         {ar:'🗂 كروت العمولة',        en:'🗂 Commission Cards'},
    'cnav-lbl-index':   {ar:'كروت العمولات',           en:'Commission Cards'},
    'cnav-sub-index':   {ar:'كل الحسابات المسجّلة',   en:'All registered accounts'},
    'cnav-lbl-modified':{ar:'الحسابات المعدّلة',       en:'Modified Accounts'},
    'cnav-sub-modified':{ar:'السجلات المُعدَّلة',      en:'Modified records'},
    'cnav-lbl-search':  {ar:'بحث عن حساب',             en:'Account Search'},
    'cnav-sub-search':  {ar:'ابحث برقم الحساب',        en:'Search by account number'},
    'cnav-lbl-create':  {ar:'إنشاء كرت جديد',          en:'New Commission Card'},
    'cnav-sub-create':  {ar:'تسجيل حساب عمولة',        en:'Register a commission account'},
    'cnav-lbl-edit':    {ar:'تعديل كرت عمولة',         en:'Edit Commission Card'},
    'cnav-sub-edit':    {ar:'تعديل حساب موجود',        en:'Edit existing account'},
    'cnav-lbl-tree':    {ar:'شجرة الحسابات',            en:'Account Tree'},
    'cnav-sub-tree':    {ar:'توزيع العمولات',           en:'Commission distribution'},
  };
  Object.entries(_cn).forEach(function([id, vals]) {
    var el = document.getElementById(id);
    if (el) el.textContent = vals[lang] || vals.ar;
  });

  /* ── Translate search input placeholders globally ── */
  document.querySelectorAll('input[placeholder]').forEach(function(inp) {
    const ph = inp.getAttribute('data-ph-ar') || inp.getAttribute('data-ph-en');
    if (!ph) return;
    const phAr = inp.getAttribute('data-ph-ar'); const phEn = inp.getAttribute('data-ph-en');
    if (phAr && phEn) inp.placeholder = isEn ? phEn : phAr;
  });

  /* Sync all empty text inputs to new language direction */
  document.querySelectorAll('input,textarea').forEach(function(inp){
    if (inp.value) return;
    var t = inp.type || '';
    if (['hidden','checkbox','radio','number','date','time','month','week',
         'color','range','file','email','password'].indexOf(t) !== -1) return;
    inp.setAttribute('dir', dir);
    inp.setAttribute('lang', lang);
  });
}

function toggleLang() { applyLang(curLang === 'ar' ? 'en' : 'ar'); }

/* ── Phone country codes ─────────────────────────────────── */
const PHONE_CODES = [
  {v:'+966',l:'🇸🇦 +966 Saudi Arabia'},{v:'+971',l:'🇦🇪 +971 UAE'},
  {v:'+965',l:'🇰🇼 +965 Kuwait'},      {v:'+974',l:'🇶🇦 +974 Qatar'},
  {v:'+973',l:'🇧🇭 +973 Bahrain'},     {v:'+968',l:'🇴🇲 +968 Oman'},
  {v:'+962',l:'🇯🇴 +962 Jordan'},      {v:'+20', l:'🇪🇬 +20  Egypt'},
  {v:'+213',l:'🇩🇿 +213 Algeria'},     {v:'+216',l:'🇹🇳 +216 Tunisia'},
  {v:'+212',l:'🇲🇦 +212 Morocco'},     {v:'+249',l:'🇸🇩 +249 Sudan'},
  {v:'+218',l:'🇱🇾 +218 Libya'},       {v:'+963',l:'🇸🇾 +963 Syria'},
  {v:'+961',l:'🇱🇧 +961 Lebanon'},     {v:'+967',l:'🇾🇪 +967 Yemen'},
  {v:'+964',l:'🇮🇶 +964 Iraq'},        {v:'+90', l:'🇹🇷 +90  Turkey'},
  {v:'+1',  l:'🇺🇸 +1   USA'},         {v:'+44', l:'🇬🇧 +44  UK'},
  {v:'+49', l:'🇩🇪 +49  Germany'},     {v:'+33', l:'🇫🇷 +33  France'},
  {v:'+7',  l:'🇷🇺 +7   Russia'},      {v:'+86', l:'🇨🇳 +86  China'},
  {v:'+91', l:'🇮🇳 +91  India'},       {v:'+92', l:'🇵🇰 +92  Pakistan'},
  {v:'+880',l:'🇧🇩 +880 Bangladesh'},
];
function fillPhoneCodeSelect(id, selected) {
  const el = document.getElementById(id); if (!el) return;
  el.innerHTML = PHONE_CODES.map(p =>
    `<option value="${p.v}"${p.v===(selected||'+966')?' selected':''}>${p.l}</option>`).join('');
}
function parsePhone(phone) {
  if (!phone) return {code:'+966', num:''};
  const sorted = [...PHONE_CODES].sort((a,b) => b.v.length - a.v.length);
  for (const p of sorted) {
    if (phone.startsWith(p.v)) return {code:p.v, num:phone.slice(p.v.length).replace(/^\s+/,'')};
  }
  return {code:'+966', num:phone};
}
function buildPhone(codeId, numId) {
  const code = document.getElementById(codeId)?.value || '+966';
  const num  = (document.getElementById(numId)?.value||'').trim();
  return num ? code + num : null;
}

/* ── Auto Input Direction (Arabic ↔ Latin) ───────────────── */
/* Applies to ALL text/textarea inputs — no class needed      */
const _SKIP_TYPES = new Set([
  'hidden','checkbox','radio','number','date','time','month','week',
  'color','range','file','email','password'
]);
function _autoInputDir(el) {
  if (!el || _SKIP_TYPES.has(el.type) || el.readOnly) return;
  var val = el.value || '';
  if (!val) {
    el.setAttribute('dir',  curLang === 'en' ? 'ltr' : 'rtl');
    el.setAttribute('lang', curLang);
    return;
  }
  var hasAr  = /[؀-ۿ]/.test(val);
  var hasLat = /[a-zA-Z]/.test(val);
  if      (hasAr  && !hasLat) { el.setAttribute('dir','rtl'); el.setAttribute('lang','ar'); }
  else if (hasLat && !hasAr)  { el.setAttribute('dir','ltr'); el.setAttribute('lang','en'); }
  /* mixed: keep current direction — no change */
}
/* Detect on every keystroke */
document.addEventListener('input', function(e) {
  if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') _autoInputDir(e.target);
}, true);
/* Set initial direction on focus (empty field) */
document.addEventListener('focus', function(e) {
  var el = e.target;
  if ((el.tagName !== 'INPUT' && el.tagName !== 'TEXTAREA') || _SKIP_TYPES.has(el.type)) return;
  if (!el.value) {
    el.setAttribute('dir',  curLang === 'en' ? 'ltr' : 'rtl');
    el.setAttribute('lang', curLang);
  }
}, true);

/* Cards internal nav bilingual */
const CN_NAV={
  ar:{hdr:'🗂 كروت العمولة',lblIndex:'كروت العمولات',subIndex:'كل الحسابات المسجّلة',lblModified:'الحسابات المعدّلة',subModified:'السجلات المُعدَّلة',lblSearch:'بحث عن حساب',subSearch:'ابحث برقم الحساب',lblCreate:'إنشاء كرت جديد',subCreate:'تسجيل حساب عمولة',lblEdit:'تعديل كرت عمولة',subEdit:'تعديل حساب موجود',lblTree:'شجرة الحسابات',subTree:'توزيع العمولات',footer:'منصة وفرة الخليجية\nلإدارة العمولات'},
  en:{hdr:'🗂 Commission Cards',lblIndex:'All Cards',subIndex:'All registered accounts',lblModified:'Modified Accounts',subModified:'Modified records',lblSearch:'Search Account',subSearch:'Search by account number',lblCreate:'Create New Card',subCreate:'Register commission account',lblEdit:'Edit Card',subEdit:'Edit existing account',lblTree:'Account Tree',subTree:'Commission distribution',footer:'Wafra Gulf Platform\nCommission Management'},
};
function cNavApplyLang(){
  const d=CN_NAV[curLang]||CN_NAV.ar;
  const _t=(id,v)=>{const el=document.getElementById(id);if(el)el.textContent=v;};
  _t('cnav-hdr',d.hdr);
  _t('cnav-lbl-index',d.lblIndex);   _t('cnav-sub-index',d.subIndex);
  _t('cnav-lbl-modified',d.lblModified); _t('cnav-sub-modified',d.subModified);
  _t('cnav-lbl-search',d.lblSearch); _t('cnav-sub-search',d.subSearch);
  _t('cnav-lbl-create',d.lblCreate); _t('cnav-sub-create',d.subCreate);
  _t('cnav-lbl-edit',d.lblEdit);     _t('cnav-sub-edit',d.subEdit);
  _t('cnav-lbl-tree',d.lblTree);     _t('cnav-sub-tree',d.subTree);
  const fn=document.getElementById('cnav-footer');if(fn)fn.innerHTML=d.footer.replace('\n','<br>');
}
const _appApplyLang=applyLang;
applyLang=function(lang){_appApplyLang(lang);cNavApplyLang();};

/* Apply saved preference on load */
applyLang(curLang);

// ── Logo Refresh ───────────────────────────────────────────
// Clears the session-splash flag so the splash plays again,
// then reloads the current page.
function logoRefresh() {
  sessionStorage.removeItem('wfr_shown');
  location.reload();
}
// Global Back — go to the previous page, or the dashboard if there is none.
function goBack() {
  if (window.history.length > 1) window.history.back();
  else window.location.href = '{{ route("dashboard") }}';
}

// ── Shared styled, print-ready Excel export ────────────────────
// aoa: array of rows (row 0 = headers). Auto-fits columns, styles header (teal,
// white, bold), bordered + zebra body, sets row heights, margins & fit-to-width
// print scaling — so the file prints without any manual resizing.
// opts.colColors: optional { columnIndex: 'RRGGBB' } to tint specific body columns.
function wgExportExcel(aoa, filename, sheetName, opts) {
  opts = opts || {};
  if (!aoa || !aoa.length) { if (window.toast) toast((typeof curLang!=='undefined'&&curLang==='en')?'No data to export':'لا توجد بيانات للتصدير','error'); return; }
  var ws = XLSX.utils.aoa_to_sheet(aoa);
  var range = XLSX.utils.decode_range(ws['!ref']);
  var headFill = opts.headerColor || '0E7A88';
  var colColors = opts.colColors || {};

  // auto column widths from longest cell
  var cols = [];
  for (var C = range.s.c; C <= range.e.c; C++) {
    var w = 8;
    for (var R = range.s.r; R <= range.e.r; R++) {
      var cell = ws[XLSX.utils.encode_cell({ r: R, c: C })];
      if (cell && cell.v != null) { var len = String(cell.v).length; if (len > w) w = len; }
    }
    cols.push({ wch: Math.min(w + 3, 45) });
  }
  ws['!cols'] = cols;
  ws['!rows'] = aoa.map(function (_, i) { return { hpt: i === 0 ? 28 : 20 }; });

  var thin = { style: 'thin', color: { rgb: 'C9D3DC' } };
  for (var R2 = range.s.r; R2 <= range.e.r; R2++) {
    for (var C2 = range.s.c; C2 <= range.e.c; C2++) {
      var ref = XLSX.utils.encode_cell({ r: R2, c: C2 });
      var cl = ws[ref]; if (!cl) continue;
      var head = (R2 === 0);
      var bodyFill = colColors[C2] || (R2 % 2 ? 'F3F7FA' : 'FFFFFF');
      cl.s = {
        font: { name: 'Calibri', sz: head ? 12 : 11, bold: head, color: { rgb: head ? 'FFFFFF' : '20303F' } },
        alignment: { horizontal: 'center', vertical: 'center', wrapText: true },
        fill: { patternType: 'solid', fgColor: { rgb: head ? headFill : bodyFill } },
        border: { top: thin, bottom: thin, left: thin, right: thin }
      };
    }
  }
  ws['!margins'] = { left: 0.3, right: 0.3, top: 0.5, bottom: 0.5, header: 0.2, footer: 0.2 };
  ws['!printSetup'] = { orientation: 'landscape', scale: 0, fitToWidth: 1, fitToHeight: 0 };
  if (range.e.r >= 1) ws['!autofilter'] = { ref: ws['!ref'] };

  var wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, sheetName || 'Sheet1');
  XLSX.writeFile(wb, filename);
  if (window.toast) toast('Excel ✅', 'success');
}

// ── Toast ──────────────────────────────────────────────────
function toast(msg, type = 'success') {
  const c = document.getElementById('toast-container');
  const t = document.createElement('div');
  t.className = `toast toast-${type}`;
  t.textContent = msg;
  c.appendChild(t);
  setTimeout(() => t.remove(), 3500);
}

// ── API Helper ─────────────────────────────────────────────
async function api(method, url, body = null) {
  let res;
  try {
    res = await fetch(API + url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        ...(API_TOKEN ? {'Authorization': 'Bearer ' + API_TOKEN} : {}),
      },
      body: body ? JSON.stringify(body) : null,
    });
  } catch (e) {
    const _l = (typeof curLang !== 'undefined' ? curLang : 'ar');
    return { success: false, message: _l==='en' ? 'Cannot connect to server. Check your internet.' : 'تعذّر الاتصال بالخادم. تحقق من الإنترنت.' };
  }
  if (res.status === 401) {
    window.location.href = '{{ route("auth.login") }}';
    const _l = (typeof curLang !== 'undefined' ? curLang : 'ar');
    return { success: false, message: _l==='en' ? 'Unauthorized.' : 'غير مصرح.' };
  }
  try {
    const data = await res.json();
    // Forced first-login password change: the server blocks every API call until done
    if (data && data.must_change_pass === true && typeof showForcePwd === 'function') showForcePwd();
    return data;
  } catch (e) {
    const _l = (typeof curLang !== 'undefined' ? curLang : 'ar');
    return { success: false, message: _l==='en' ? 'Server error (' + res.status + ').' : 'خطأ في الخادم (' + res.status + ').' };
  }
}

// ── Sidebar user info ──────────────────────────────────────
function updateUserChip() {
  if (!CURRENT_USER || !CURRENT_USER.name) return;
  const nameEl = document.getElementById('sb-username');
  const roleEl = document.getElementById('sb-role');
  const avatEl = document.getElementById('sb-avatar');
  const lang = (typeof curLang !== 'undefined' ? curLang : localStorage.getItem('wg_lang')) || 'ar';
  if (avatEl) {
    if (CURRENT_USER.photo) avatEl.innerHTML = '<img src="'+CURRENT_USER.photo+'" style="width:100%;height:100%;object-fit:cover;border-radius:50%">';
    else avatEl.textContent = CURRENT_USER.name.charAt(0).toUpperCase();
  }
  if (nameEl) nameEl.textContent = CURRENT_USER.name;
  if (roleEl) {
    const roleKey = CURRENT_USER.role === 'finance_admin' ? 'role.admin'
                  : CURRENT_USER.role === 'branch_manager' ? 'role.branch'
                  : 'role.viewer';
    roleEl.textContent = I18N[lang]?.[roleKey] || I18N.ar[roleKey] || CURRENT_USER.role;
  }
}
updateUserChip();

// ── Security helper — HTML entity encoder ──────────────────
// Always use esc() when inserting user-supplied text into innerHTML.
// Usage: `<td>${esc(user.name)}</td>`
function esc(s) {
  if (s == null) return '';
  return String(s)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;')
    .replace(/\//g, '&#47;');
}

// ── Helpers ────────────────────────────────────────────────
const fmt = n => n > 0 ? Number(n).toLocaleString('en', {maximumFractionDigits:0}) : '—';
const fmtK = n => {
  if (!n || isNaN(n)) return '—';
  if (n >= 1e6) return (n/1e6).toFixed(1) + 'M';
  if (n >= 1000) return (n/1000).toFixed(0) + 'K';
  return Number(n).toLocaleString('en', {maximumFractionDigits:0});
};
// Expose globally so per-page scripts (cards search/modified, etc.) can use them.
try { window.fmt = fmt; window.fmtK = fmtK; window.esc = esc; } catch(e){}

// ══════════════════════════════════════════════════════════════
// KhFilter — reusable Excel-style per-column sort + filter dropdown.
// Register once per table with `KhFilter.enable({ns, thead, source, onRender,
// columns, sortKey, sortDir, labels})`; then inside your body renderer call
// `KhFilter.apply(ns, rows)` to receive the filtered + sorted subset to display.
// The thead is drawn by KhFilter itself; you only render tbody rows.
// One shared dropdown DOM; only one open at a time.
// ══════════════════════════════════════════════════════════════
(function(){
  'use strict';
  var _regs = {};   // ns -> instance state
  var _open = null; // currently open ns

  function _escHtml(s){ return String(s==null?'':s).replace(/[&<>"]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c];}); }
  function _getVal(col, row){
    if (typeof col.value === 'function') { try { return col.value(row); } catch(e){ return ''; } }
    return row ? row[col.key] : '';
  }
  function _getLabel(col, row){
    if (typeof col.label_of === 'function') { try { return col.label_of(row); } catch(e){} }
    var v = _getVal(col, row);
    if (v === null || v === undefined || v === '') return '(—)';
    return String(v);
  }

  function _ensureMenu(){
    var m = document.getElementById('khf-fmenu');
    if (!m){
      m = document.createElement('div');
      m.id = 'khf-fmenu'; m.className = 'k-fmenu';
      document.body.appendChild(m);
      document.addEventListener('click', function(ev){
        if (m.style.display === 'block' && !m.contains(ev.target)) { m.style.display = 'none'; _open = null; }
      });
      window.addEventListener('resize', function(){ m.style.display = 'none'; _open = null; });
      window.addEventListener('scroll', function(){ m.style.display = 'none'; _open = null; }, true);
    }
    return m;
  }

  function _position(m, anchor){
    if (!m || !anchor) return;
    var r = anchor.getBoundingClientRect(), w = m.offsetWidth || 260;
    var isRtl = (document.documentElement.getAttribute('dir') || '').toLowerCase() === 'rtl'
      || (document.body && getComputedStyle(document.body).direction === 'rtl');
    var left = isRtl ? Math.max(8, r.left) : Math.min(Math.max(8, r.right - w), window.innerWidth - w - 8);
    left = Math.max(8, Math.min(left, window.innerWidth - w - 8));
    var top = Math.min(r.bottom + 4, window.innerHeight - (m.offsetHeight || 300) - 8);
    m.style.left = left + 'px';
    m.style.top  = Math.max(8, top) + 'px';
  }

  function _applyFilterSort(inst, rows){
    var out = Array.isArray(rows) ? rows.slice() : [];
    // Column filters
    var active = Object.keys(inst.filters);
    if (active.length){
      out = out.filter(function(r){
        for (var i = 0; i < active.length; i++){
          var key = active[i];
          var col = inst.colByKey[key];
          if (!col) continue;
          var set = inst.filters[key];
          if (!set || !set.length) continue;
          var v = _getVal(col, r);
          var k = (v === '' || v == null) ? '__blank__' : String(v);
          if (set.indexOf(k) < 0) return false;
        }
        return true;
      });
    }
    // Sort
    if (inst.sortKey){
      var col = inst.colByKey[inst.sortKey];
      if (col){
        var dir = inst.sortDir === 'asc' ? 1 : -1;
        var isNum = !!col.numeric;
        out.sort(function(a, b){
          var av = _getVal(col, a), bv = _getVal(col, b);
          if (isNum){
            var an = parseFloat(av) || 0, bn = parseFloat(bv) || 0;
            return (an - bn) * dir;
          }
          return String(av == null ? '' : av).localeCompare(String(bv == null ? '' : bv), undefined, {numeric:true}) * dir;
        });
      }
    }
    return out;
  }

  function _renderThead(inst){
    var el = inst.thead; if (!el) return;
    el.innerHTML = inst.columns.map(function(c){
      var sortable = c.sortable !== false;
      var filterable = c.filterable !== false;
      if (!sortable && !filterable){
        return '<th>' + _escHtml(c.label || c.key) + '</th>';
      }
      var sorted  = inst.sortKey === c.key;
      var filtered= !!(inst.filters[c.key] && inst.filters[c.key].length);
      var arrow   = sorted ? (inst.sortDir === 'asc' ? '▲' : '▼') : '';
      var funnel  = filtered ? '🔽' : (filterable ? '▾' : '');
      return '<th class="kh' + (sorted ? ' srt' : '') + (filtered ? ' flt' : '') + '" '
        + 'data-khf-ns="' + _escHtml(inst.ns) + '" '
        + 'data-khf-col="' + _escHtml(c.key) + '" '
        + 'title="' + (inst.labels.sort || 'Sort &amp; filter') + '" '
        + 'onclick="window.KhFilter._open(event)">'
        + '<span>' + _escHtml(c.label || c.key) + '</span>'
        + (arrow ? ' <span class="ar">' + arrow + '</span>' : '')
        + (funnel ? ' <span class="kh-fn">' + funnel + '</span>' : '')
        + '</th>';
    }).join('');
  }

  function _buildShell(inst, col, filterable){
    var L = inst.labels;
    var m = _ensureMenu();
    var h = '<div class="kfm-srt">'
          + '<button type="button" onclick="window.KhFilter._sort(\'asc\')">▲ ' + _escHtml(L.asc) + '</button>'
          + '<button type="button" onclick="window.KhFilter._sort(\'desc\')">▼ ' + _escHtml(L.desc) + '</button></div>';
    if (filterable){
      h += '<input class="kfm-srch form-control" placeholder="' + _escHtml(L.search) + '" oninput="window.KhFilter._search(this.value)">'
        + '<label class="kfm-it kfm-all"><input type="checkbox" id="khf-allck" onchange="window.KhFilter._all(this.checked)"> <b>' + _escHtml(L.all) + '</b> <span id="khf-cnt" style="color:var(--mu);font-weight:600"></span></label>'
        + '<div class="kfm-list" id="khf-list"></div>'
        + '<div class="kfm-act">'
        +   '<button class="kfm-ok" type="button" onclick="window.KhFilter._apply()">' + _escHtml(L.apply) + '</button>'
        +   '<button class="kfm-cl" type="button" onclick="window.KhFilter._clear()">' + _escHtml(L.clear) + '</button>'
        + '</div>';
    }
    m.innerHTML = h;
  }

  function _renderList(inst){
    var lst = document.getElementById('khf-list'); if (!lst) return;
    var s = (inst._menuSearch || '').toLowerCase();
    var list = inst._items.filter(function(it){ return !s || String(it.label).toLowerCase().indexOf(s) >= 0; });
    var cap = 800, shown = list.slice(0, cap);
    lst.innerHTML = shown.map(function(it){
      var v = String(it.v);
      return '<label class="kfm-it"><input type="checkbox" ' + (inst._work.has(v) ? 'checked' : '')
        + ' onchange="window.KhFilter._tick(this)" data-v="' + _escHtml(v) + '"> <span>' + _escHtml(it.label) + '</span></label>';
    }).join('') || ('<div style="padding:10px;color:var(--mu);text-align:center">—</div>');
    if (list.length > cap) lst.innerHTML += '<div class="kfm-note">+' + (list.length - cap) + ' …</div>';
    _renderCount(inst);
  }

  function _renderCount(inst){
    var cnt = document.getElementById('khf-cnt');
    if (cnt) cnt.textContent = '(' + inst._work.size + '/' + inst._items.length + ')';
    var a = document.getElementById('khf-allck');
    if (a) a.checked = (inst._items.length > 0 && inst._work.size === inst._items.length);
  }

  var Kh = {
    enable: function(opts){
      var ns = opts.ns;
      if (!ns) throw new Error('KhFilter.enable: ns required');
      var inst = {
        ns: ns,
        thead: opts.thead,
        source: opts.source,
        onRender: opts.onRender,
        columns: (opts.columns || []).slice(),
        sortKey: opts.sortKey || null,
        sortDir: opts.sortDir || 'asc',
        filters: {},
        labels: Object.assign({
          asc:'Ascending', desc:'Descending', apply:'Apply', clear:'Clear',
          search:'Search…', all:'Select all', blank:'(blank)', sort:'Sort & filter',
        }, opts.labels || {}),
        colByKey: {},
        _defaults: { sortKey: opts.sortKey || null, sortDir: opts.sortDir || 'asc' },
      };
      inst.columns.forEach(function(c){ inst.colByKey[c.key] = c; });
      _regs[ns] = inst;
      _renderThead(inst);
      return inst;
    },
    apply: function(ns, rows){
      var inst = _regs[ns]; if (!inst) return rows || [];
      return _applyFilterSort(inst, rows);
    },
    renderThead: function(ns){ var inst = _regs[ns]; if (inst) _renderThead(inst); },
    clearAll: function(ns){
      var inst = _regs[ns]; if (!inst) return;
      inst.filters = {};
      inst.sortKey = inst._defaults.sortKey;
      inst.sortDir = inst._defaults.sortDir;
      _renderThead(inst);
      if (typeof inst.onRender === 'function') inst.onRender();
    },

    // ── Dropdown lifecycle (invoked from generated DOM) ──────
    _open: function(ev){
      ev.stopPropagation();
      var th = ev.currentTarget;
      var ns = th.getAttribute('data-khf-ns');
      var ck = th.getAttribute('data-khf-col');
      var inst = _regs[ns]; if (!inst) return;
      var col = inst.colByKey[ck]; if (!col) return;
      inst._menuCol = ck;
      inst._menuSearch = '';
      _open = ns;

      // Build value list from "all except this column" so chains make sense.
      var rows = inst.source ? (inst.source() || []) : [];
      var saved = inst.filters[ck]; delete inst.filters[ck];
      var pool = _applyFilterSort(inst, rows);
      if (saved) inst.filters[ck] = saved;

      var seen = {}, items = [];
      pool.forEach(function(r){
        var v = _getVal(col, r);
        var k = (v === '' || v == null) ? '__blank__' : String(v);
        if (seen[k]) return; seen[k] = 1;
        items.push({ v: k, label: _getLabel(col, r) });
      });
      if (col.numeric) items.sort(function(a,b){ return (parseFloat(a.v)||0) - (parseFloat(b.v)||0); });
      else             items.sort(function(a,b){ return String(a.label).localeCompare(String(b.label), undefined, {numeric:true}); });

      inst._items = items;
      var sel = inst.filters[ck] ? new Set(inst.filters[ck].map(String)) : null;
      inst._work = new Set();
      items.forEach(function(it){ if (!sel || sel.has(String(it.v))) inst._work.add(String(it.v)); });

      _buildShell(inst, col, col.filterable !== false);
      if (col.filterable !== false) _renderList(inst);
      var m = document.getElementById('khf-fmenu');
      m.style.display = 'block';
      _position(m, th);
    },
    _sort: function(dir){
      var inst = _regs[_open]; if (!inst) return;
      inst.sortKey = inst._menuCol;
      inst.sortDir = dir;
      document.getElementById('khf-fmenu').style.display = 'none'; _open = null;
      _renderThead(inst);
      if (typeof inst.onRender === 'function') inst.onRender();
    },
    _tick: function(cb){
      var inst = _regs[_open]; if (!inst) return;
      var v = cb.getAttribute('data-v');
      if (cb.checked) inst._work.add(v); else inst._work['delete'](v);
      _renderCount(inst);
    },
    _all: function(ck){
      var inst = _regs[_open]; if (!inst) return;
      inst._work = ck ? new Set(inst._items.map(function(it){ return String(it.v); })) : new Set();
      _renderList(inst);
    },
    _search: function(v){ var inst = _regs[_open]; if (!inst) return; inst._menuSearch = v; _renderList(inst); },
    _apply: function(){
      var inst = _regs[_open]; if (!inst) return;
      var ck = inst._menuCol;
      if (inst._work.size === inst._items.length)      { delete inst.filters[ck]; }
      else if (inst._work.size === 0)                   { inst.filters[ck] = ['__none__']; }
      else                                              { inst.filters[ck] = Array.from(inst._work); }
      document.getElementById('khf-fmenu').style.display = 'none'; _open = null;
      _renderThead(inst);
      if (typeof inst.onRender === 'function') inst.onRender();
    },
    _clear: function(){
      var inst = _regs[_open]; if (!inst) return;
      delete inst.filters[inst._menuCol];
      document.getElementById('khf-fmenu').style.display = 'none'; _open = null;
      _renderThead(inst);
      if (typeof inst.onRender === 'function') inst.onRender();
    },
  };
  window.KhFilter = Kh;
})();

// ── Visitor-client chip ────────────────────────────────────
// Returns the animated "🚶 Visitor" chip HTML when a card's acquisition_type
// is 'walk_in', or an empty string otherwise. Every table / card tile
// uses this so the visual marker is identical everywhere.
//   size: 'sm' | '' | 'lg'  (default '' = standard)
function walkinChip(card, size) {
  if (!card || card.acquisition_type !== 'walk_in') return '';
  var en = (typeof curLang !== 'undefined' ? curLang : localStorage.getItem('wg_lang')) === 'en';
  var cls = 'chip-walkin' + (size === 'sm' ? ' chip-walkin-sm' : size === 'lg' ? ' chip-walkin-lg' : '');
  var lbl = en ? 'Visitor' : 'زائر';
  return '<span class="'+cls+'" title="'+(en?'Visitor client — came on their own':'عميل زائر — جاء من نفسه')+'">'
       + '<span class="walkin-emoji">🚶</span>'+lbl
       + '</span>';
}
try { window.walkinChip = walkinChip; } catch(e){}

// ── Phone-aware message formatter ──────────────────────────
// HTML-escapes then wraps phone-shaped tokens (📱 +965 12345678 / +965 12345678)
// in a dir="ltr" isolate span. Keeps country code on the LEFT, number on the RIGHT
// even inside Arabic (RTL) text where the browser's bidi algorithm would reorder them.
function fmtMsg(txt){
  if (txt == null) return '';
  var s = esc(txt);
  // Match optional 📱 + optional whitespace + "+<1-4 digits>" + optional space + "<4+ digits>"
  // Preserves the surrounding text untouched.
  return s.replace(/(📱\s*)?(\+\d{1,4}\s*\d{4,})/g, function(_m, emoji, phone){
    emoji = emoji ? '📱 ' : '';
    return emoji + '<span class="ph-ltr">' + phone.replace(/\s+/g, ' ').trim() + '</span>';
  });
}
try { window.fmtMsg = fmtMsg; } catch(e){}

// ── Modal helpers ──────────────────────────────────────────
function openModal(id){ document.getElementById(id)?.classList.add('open'); }
function closeModal(id){ document.getElementById(id)?.classList.remove('open'); }
document.querySelectorAll('.modal-overlay').forEach(o => {
  o.addEventListener('click', e => { if (e.target === o) o.classList.remove('open'); });
});
</script>


<script>
// ══════════════════════════════════════════════════════════
// MOBILE NAVIGATION SYSTEM
// ══════════════════════════════════════════════════════════
const MOB_BREAKPOINT = 768;
const isMob = () => window.innerWidth <= MOB_BREAKPOINT;

const MOB_ROUTES = {
  'd':           '{{ route("dashboard") }}',
  'c':           '{{ route("cards.index") }}',
  'm':           '{{ route("cards.modified") }}',
  'r':           '{{ route("reports.index") }}',
  'dynamic':     '{{ route("reports.dynamic") }}',
  'e':           '{{ route("employees.index") }}',
  'settings':    '{{ route("settings.index") }}',
  'import':      '{{ route("import.index") }}',
  'managers':    '{{ route("managers.index") }}',
  'permissions': '{{ route("permissions.index") }}',
  'tree':        '{{ route("cards.tree") }}',
  'cc':          '{{ auth()->user()?->isCallCenterStaff() ? route("callcenter.index") : route("callcenter.followup") }}',
  'guide':       '{{ route("guide.index") }}',
  'profile':     '{{ route("profile.index") }}',
  'inbox':       '{{ route("notifications.inbox") }}',
};

/* MOB_TITLES: keyed by page shortcode, resolved per language using I18N */
function getMobTitle(key) {
  const l = (typeof curLang !== 'undefined' ? curLang : 'ar');
  const map = {
    'd':'page.dashboard','c':'page.cards','m':'page.cards.mod',
    'r':'page.reports','dynamic':'page.dynamic','e':'page.employees',
    'settings':'page.settings','import':'page.import','managers':'page.settings',
    'permissions':'page.settings','tree':'page.cards.tree',
    'cc':'page.cc','pending':'page.cc.pending',
  };
  const k = map[key] || key;
  return I18N[l]?.[k] || I18N.ar[k] || key;
}

function toggleMobSidebar() {
  const sb = document.querySelector('.sidebar');
  const ov = document.getElementById('mob-overlay');
  if (!sb) return;
  const open = sb.classList.contains('mob-open');
  if (open) { closeMobSidebar(); }
  else {
    sb.classList.add('mob-open');
    ov?.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
}
function closeMobSidebar() {
  document.querySelector('.sidebar')?.classList.remove('mob-open');
  document.getElementById('mob-overlay')?.classList.remove('open');
  document.body.style.overflow = '';
}
function toggleMobMore() {
  const sheet = document.getElementById('mob-more-sheet');
  const ov    = document.getElementById('mob-sheet-overlay');
  if (sheet?.classList.contains('open')) { closeMobMore(); }
  else {
    sheet?.classList.add('open');
    if (ov) { ov.style.display = 'block'; }
    document.body.style.overflow = 'hidden';
  }
}
function closeMobMore() {
  document.getElementById('mob-more-sheet')?.classList.remove('open');
  const ov = document.getElementById('mob-sheet-overlay');
  if (ov) ov.style.display = 'none';
  document.body.style.overflow = '';
}
function mobGo(page, btnId) {
  closeMobSidebar();
  closeMobMore();
  const url = MOB_ROUTES[page];
  if (url) { window.location.href = url; return; }
}

// Swipe to open sidebar (RTL: swipe left from right edge)
let touchStartX = 0;
document.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, {passive:true});
document.addEventListener('touchend', e => {
  if (!isMob()) return;
  const dx = e.changedTouches[0].clientX - touchStartX;
  const startedAtEdge = touchStartX > window.innerWidth - 50;
  if (dx < -60 && startedAtEdge) toggleMobSidebar();
  if (dx >  60 && document.querySelector('.sidebar.mob-open')) closeMobSidebar();
}, {passive:true});

// Sync theme button
const _origToggleTheme = window.toggleTheme;
window.toggleTheme = function() {
  if (_origToggleTheme) _origToggleTheme();
  const btn = document.getElementById('mob-theme-btn');
  if (btn) btn.textContent = document.documentElement.getAttribute('data-theme')==='light' ? '☀️' : '🌙';
};

// Set active bottom nav item based on current URL
function setActiveMobNav() {
  const path = window.location.pathname;
  const map = {
    '/dashboard':     'mbn-d',
    '/cards':         'mbn-c',
    '/reports':       'mbn-r',
    '/employees':     'mbn-e',
  };
  document.querySelectorAll('.mob-nav-item').forEach(b => b.classList.remove('on'));
  for (const [route, id] of Object.entries(map)) {
    if (path.startsWith(route) || path === route) {
      document.getElementById(id)?.classList.add('on');
      break;
    }
  }
}

// Update mobile page title (uses I18N)
function updateMobTitle() {
  const path = window.location.pathname;
  const keyMap = {
    '/dashboard':       'page.dashboard',
    '/cards/create':    'page.cards.new',
    '/cards/modified':  'page.cards.mod',
    '/cards/edit':      'page.cards.edit',
    '/cards/tree':      'page.cards.tree',
    '/cards':           'page.cards',
    '/reports/dynamic': 'page.dynamic',
    '/reports':         'page.reports',
    '/employees':       'page.employees',
    '/settings':        'page.settings',
    '/managers':        'page.settings',
    '/branches':        'page.settings',
    '/permissions':     'page.settings',
    '/import':          'page.import',
    '/callcenter/pending': 'page.cc.pending',
    '/callcenter':      'page.cc',
    '/guide':           'page.guide',
  };
  for (const [route, key] of Object.entries(keyMap)) {
    if (path.startsWith(route)) {
      const el = document.getElementById('mob-pg-title');
      if (el) el.textContent = I18N[curLang]?.[key] || I18N.ar[key] || '';
      break;
    }
  }
}

// Init
function initMobile() {
  if (!isMob()) return;
  setActiveMobNav();
  updateMobTitle();
  // Sync theme button
  const btn = document.getElementById('mob-theme-btn');
  if (btn) btn.textContent = document.documentElement.getAttribute('data-theme')==='light' ? '☀️' : '🌙';
  // Add top padding for fixed mob-header
  const mw = document.querySelector('.main-wrap');
  if (mw) mw.style.paddingTop = '56px';
}

window.addEventListener('resize', () => {
  if (!isMob()) { closeMobSidebar(); closeMobMore(); }
});
document.addEventListener('DOMContentLoaded', initMobile);
setTimeout(initMobile, 50);
</script>

<script>
// ── Pending employees badge (settings nav) ─────────────────
async function loadPendingBadge() {
  try {
    const r = await api('GET', '/employees/pending');
    const list = r?.data ?? r?.employees ?? [];
    const count = Array.isArray(list) ? list.length : (r?.count ?? 0);
    const badge = document.getElementById('sb-pending-count');
    if (!badge) return;
    if (count > 0) {
      badge.textContent = count;
      badge.style.display = '';
    } else {
      badge.style.display = 'none';
    }
  } catch(e) { /* silent */ }
}
// ── Smart polling helper ───────────────────────────────────
// Wraps a periodic badge refresh so it ONLY fires while the tab is visible,
// and triggers a fresh fetch the moment the user comes back to the tab after
// a long absence (otherwise stale numbers linger until the next interval
// boundary). A single visibilitychange listener handles every poll registered.
window.WgPoll = (function(){
  var polls = [];
  function tick(p){
    if (document.visibilityState !== 'visible') return;
    p.lastRun = Date.now();
    try { p.fn(); } catch(e){}
  }
  function schedule(p){
    if (p.timer) clearInterval(p.timer);
    p.timer = setInterval(function(){ tick(p); }, p.intervalMs);
  }
  document.addEventListener('visibilitychange', function(){
    if (document.visibilityState !== 'visible') return;
    var now = Date.now();
    polls.forEach(function(p){
      // If more than one interval passed while hidden, refresh immediately
      // so the sidebar numbers are accurate when the user comes back.
      if (now - (p.lastRun||0) >= p.intervalMs) tick(p);
    });
  });
  return {
    register: function(fn, intervalMs){
      var p = { fn: fn, intervalMs: intervalMs, lastRun: 0, timer: null };
      polls.push(p);
      // Fire once immediately (if visible), then schedule.
      if (document.visibilityState === 'visible') tick(p);
      schedule(p);
      return p;
    }
  };
})();

document.addEventListener('DOMContentLoaded', function(){ WgPoll.register(loadPendingBadge, 60000); });

// ── CC pending badge counter ───────────────────────────────
// Uses the lightweight /cc/pending-count endpoint (one indexed COUNT(*)) so
// sidebar refresh doesn't pull hundreds of pending cards + their relations
// just to show a number. The full /cc/pending stays for the Pending screen.
async function loadCcPendingCount() {
  try {
    const r = await api('GET', '/cc/pending-count');
    const count = r?.count ?? 0;
    const badge = document.getElementById('sb-cc-pending');
    if (!badge) return;
    if (count > 0) {
      badge.textContent = count;
      badge.style.display = '';
    } else {
      badge.style.display = 'none';
    }
  } catch(e) { /* silent */ }
}
// Pages-visible-only polling (see WgPoll above) — no CPU/network waste on background tabs.
document.addEventListener('DOMContentLoaded', function(){ WgPoll.register(loadCcPendingCount, 60000); });

// ── Sidebar card counts (total / cc / modified) ────────────
// Uses the lightweight /cards/counts endpoint (3 indexed COUNT(*) queries, no
// joins, no leaderboards, no monthly/branch aggregations) so the sidebar
// badge refresh — fired on EVERY page load and every 60s — stays cheap.
// The full /cards/summary with all its aggregations remains for the dashboard
// and reports where those numbers are actually consumed.
async function loadSidebarCardCounts() {
  try {
    const r = await api('GET', '/cards/counts');
    const tot = r?.totals || {};
    const setBadge = (id, val) => {
      const el = document.getElementById(id);
      if (!el) return;
      const n = Number(val) || 0;
      el.textContent = n.toLocaleString('en');
      el.style.display = '';
    };
    setBadge('sb-cards-count', tot.count);
    setBadge('sb-cc-count',    tot.cc);
    setBadge('sb-mod-count',   tot.mod);
  } catch(e) { /* silent */ }
}
document.addEventListener('DOMContentLoaded', function(){ WgPoll.register(loadSidebarCardCounts, 60000); });

// ── Manager notification bell (per-user, accurate tracker) ──
(function(){
  // Bell + mailbox are shown to every authenticated user (managers, finance admin,
  // and call-center staff). The inbox/notification content is scoped per role server-side.
  var wrap=document.getElementById('nb-wrap'); if(wrap) wrap.style.display='';
  var mb=document.getElementById('mb-wrap'); if(mb) mb.style.display='';
  var lastUnread=null, popOpen=false;
  function L(){return (typeof curLang!=='undefined'?curLang:localStorage.getItem('wg_lang'))||'ar';}
  function tlt(ts){ if(!ts)return ''; var d=new Date(ts.replace(' ','T')); var s=(Date.now()-d.getTime())/1000;
    var en=L()==='en';
    if(s<60)return en?'just now':'الآن';
    if(s<3600)return Math.floor(s/60)+(en?'m ago':' د');
    if(s<86400)return Math.floor(s/3600)+(en?'h ago':' س');
    return Math.floor(s/86400)+(en?'d ago':' يوم'); }
  function setBadge(n){
    [['nb-count'],['mb-count']].forEach(function(x){
      var b=document.getElementById(x[0]); if(!b)return;
      if(n>0){b.textContent=n>99?'99+':n;b.style.display='flex';}else{b.style.display='none';}
    });
  }
  function poll(){
    api('GET','/notifications/unread-count').then(function(r){
      if(!r||!r.success)return;
      var n=r.unread||0;
      if(lastUnread!==null && n>lastUnread && window.toast){toast(L()==='en'?'🔔 New call-center card':'🔔 كرت جديد من مركز الاتصال','info');}
      lastUnread=n; setBadge(n);
      if(popOpen) renderList();
    }).catch(function(){});
  }
  function renderList(){
    var pop=document.getElementById('nb-pop'); if(!pop)return;
    api('GET','/notifications').then(function(r){
      if(!r||!r.success){pop.innerHTML='<div class="nb-empty">—</div>';return;}
      var en=L()==='en',rows=r.data||[];
      setBadge(r.unread||0); lastUnread=r.unread||0;
      var h='<div class="nb-h"><b>'+(en?'Notifications':'التنبيهات')+'</b><span class="nb-ra" onclick="nbReadAll(event)">'+(en?'Mark all read':'تعليم الكل كمقروء')+'</span></div>';
      if(!rows.length){h+='<div class="nb-empty">🔕 '+(en?'No notifications':'لا توجد تنبيهات')+'</div>';}
      else{ h+=rows.map(function(n){
        var unread=!n.read_at, ac=n.account_number||'';
        return '<div class="nb-item'+(unread?' unread':'')+'" onclick="nbOpen('+n.id+','+(n.card_id||'null')+',\''+(n.type||'')+'\')">'+
          '<div class="nb-ic">📞</div><div style="flex:1;min-width:0">'+
          '<div class="nb-tt">'+fmtMsg(n.title||'')+'</div>'+
          (n.body?'<div class="nb-bd">'+fmtMsg(n.body)+'</div>':'')+
          '<div class="nb-tm">'+tlt(n.created_at)+(unread?' • <span style="color:#f5a623">'+(en?'new':'جديد')+'</span>':'')+'</div>'+
          '</div></div>';
      }).join(''); }
      var fa=(CURRENT_USER&&CURRENT_USER.role==='finance_admin');
      if(fa)h+='<div style="text-align:center;padding:8px"><a href="/notifications/tracker" class="nb-ra">📊 '+(en?'Open tracker':'فتح المتتبّع')+'</a></div>';
      pop.innerHTML=h;
    }).catch(function(){});
  }
  window.nbToggle=function(){
    var pop=document.getElementById('nb-pop'); if(!pop)return;
    popOpen=!popOpen; pop.style.display=popOpen?'block':'none';
    if(popOpen){ renderList(); }
  };
  window.nbReadAll=function(ev){ if(ev)ev.stopPropagation();
    api('POST','/notifications/read-all').then(function(){ setBadge(0); lastUnread=0; renderList(); }); };
  window.nbOpen=function(id,cardId,type){
    api('POST','/notifications/'+id+'/act').then(function(r){
      var cid=(r&&r.card_id)||cardId;
      // Call-Center lead notifications open the CRM follow-up page (NOT the account-edit form).
      // The customer must be contacted/followed up first; opening the account is the LAST step.
      var ccTypes=['cc_new_card','card_sent','card_followup','card_declined','card_accepted','card_rejected','card_completed'];
      if(ccTypes.indexOf(type)>=0){ window.location.href='/callcenter/followup'+(cid?('?focus='+cid):''); return; }
      if(cid){ window.location.href='/cards/'+cid+'/edit'; }
      else { poll(); }
    });
  };
  document.addEventListener('click',function(e){
    var w=document.getElementById('nb-wrap'); if(w&&popOpen&&!w.contains(e.target)){popOpen=false;var p=document.getElementById('nb-pop');if(p)p.style.display='none';}
  });
  // Visibility-aware poll: no 30s notification refresh runs while the tab
  // is backgrounded — on return, if ≥30s passed, an immediate refresh fires.
  document.addEventListener('DOMContentLoaded', function(){
    if (window.WgPoll) WgPoll.register(poll, 30000);
    else { poll(); setInterval(poll, 30000); }   // fallback if helper loaded late
  });
})();
</script>

@stack('scripts')

{{-- ████ MOBILE UI ████ --}}
<div class="mob-header" id="mob-header">
  <button class="mob-burger" onclick="toggleMobSidebar()">☰</button>
  <div class="mob-logo-row">
    <img src="{{ asset('logo.png').'?v='.@filemtime(public_path('logo.png')) }}" class="mob-logo" alt="وفرة الخليجية للخدمات المالية"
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

<script>
/* Mobile responsive tables — label each cell with its column header so rows
   render as stacked cards (no horizontal scrolling on phones). */
(function(){
  function clean(s){ return (s||'').replace(/[⇅▲▼]/g,'').trim(); }
  function labelTable(tbl){
    if(!tbl.tHead || !tbl.tHead.rows.length) return;
    var hr = tbl.tHead.rows[tbl.tHead.rows.length-1];
    var heads = [].map.call(hr.cells, function(c){ return clean(c.textContent); });
    [].forEach.call(tbl.tBodies, function(tb){
      [].forEach.call(tb.rows, function(tr){
        if(tr.cells.length===1 && tr.cells[0].hasAttribute('colspan')) return;
        [].forEach.call(tr.cells, function(td,i){
          if(heads[i] && !td.hasAttribute('data-label')) td.setAttribute('data-label', heads[i]);
        });
      });
    });
  }
  var SEL='table.data-table,table.k-tbl,table.nt-tbl,table.ib-tbl,table.rx-tbl,table.cc-tbl', tmr=null;
  function run(){ if(window.innerWidth>768) return; try{ document.querySelectorAll(SEL).forEach(labelTable); }catch(e){} }
  function schedule(){ clearTimeout(tmr); tmr=setTimeout(run,120); }
  function start(){
    run();
    try{ new MutationObserver(schedule).observe(document.body,{subtree:true,childList:true}); }catch(e){}
    window.addEventListener('resize', schedule);
  }
  if(document.readyState!=='loading') start(); else document.addEventListener('DOMContentLoaded', start);
})();
</script>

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
<script>
let _fpwdShown = false;
function showForcePwd(){
  if (_fpwdShown) return; _fpwdShown = true;
  var en = (typeof curLang!=='undefined' && curLang==='en');
  var t=document.getElementById('fpwd-t'); if(t) t.textContent = en?'Password change required':'تغيير كلمة المرور مطلوب';
  var s=document.getElementById('fpwd-sub'); if(s) s.textContent = en?'For your security, set a new password before continuing.':'لأمان حسابك، يجب تعيين كلمة مرور جديدة قبل المتابعة.';
  var b=document.getElementById('fpwd-btn'); if(b) b.textContent = en?'✅ Change & continue':'✅ تغيير ومتابعة';
  var o=document.getElementById('fpwd-overlay'); if(o) o.style.display='flex';
}
async function submitForcePwd(){
  var en = (typeof curLang!=='undefined' && curLang==='en');
  var cur=document.getElementById('fpwd-cur').value, nw=document.getElementById('fpwd-new').value, cnf=document.getElementById('fpwd-cnf').value;
  var err=document.getElementById('fpwd-err'), ok=document.getElementById('fpwd-ok');
  err.style.display='none'; ok.style.display='none';
  if(!cur||!nw){ err.textContent=en?'Fill all fields':'أدخل كل الحقول'; err.style.display='block'; return; }
  if(nw.length<8){ err.textContent=en?'New password must be at least 8 characters':'كلمة المرور الجديدة 8 أحرف على الأقل'; err.style.display='block'; return; }
  if(nw!==cnf){ err.textContent=en?'Passwords do not match':'كلمتا المرور غير متطابقتين'; err.style.display='block'; return; }
  var res;
  try{
    res = await fetch(API + '/auth/change-password', { method:'POST',
      headers:{ 'Content-Type':'application/json','Accept':'application/json',
        'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,
        ...(API_TOKEN ? {'Authorization':'Bearer '+API_TOKEN} : {}) },
      body: JSON.stringify({ current_password:cur, password:nw, password_confirmation:cnf }) });
  }catch(e){ err.textContent=en?'Connection error':'تعذّر الاتصال'; err.style.display='block'; return; }
  var d={}; try{ d=await res.json(); }catch(e){}
  if(res.ok && d.success){
    ok.textContent=en?'✅ Done! Reloading…':'✅ تم! جارٍ إعادة التحميل…'; ok.style.display='block';
    setTimeout(function(){ window.location.reload(); }, 900);
  } else {
    err.textContent = (d && d.message) ? d.message : (en?'Current password is incorrect':'كلمة المرور الحالية غير صحيحة');
    err.style.display='block';
  }
}
</script>

</body>
</html>
