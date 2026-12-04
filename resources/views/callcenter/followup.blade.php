@extends('layouts.app')
@section('title', 'Clients in Follow-up')
@section('page-title', 'Clients in Follow-up')

@php
  $me       = auth()->user();
  $myBranch = $me?->branch_id;
  $isFa     = $me && !$me->isScopedToBranch();      // Finance Admin (no branch) — can act on all
@endphp

@section('content')
<style>
.lead-card{border:1px solid var(--brd1);border-right:4px solid #7b68ee;border-radius:12px;margin-bottom:14px;overflow:hidden}
.lead-head{background:var(--bg2);padding:13px 16px;display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between}
.lead-phone{font-size:17px;font-weight:800;letter-spacing:.3px;direction:ltr;display:inline-block}
.lead-chip{display:inline-block;padding:3px 11px;border-radius:12px;font-size:11px;font-weight:700}
.lead-chip.branch_pending{background:#cff4fc;color:#055160}
.lead-chip.in_progress{background:#fff3cd;color:#7a5b00}
.lead-chip.accepted{background:#d1e7dd;color:#0a5c36}
.lead-meta{font-size:12px;color:var(--mu)}
.lead-body{padding:12px 16px}
.lead-log{background:rgba(123,104,238,.05);border:1px solid rgba(123,104,238,.18);border-radius:9px;padding:8px 12px;margin-top:8px;font-size:12px}
.lead-log .li{padding:4px 0;border-bottom:1px dashed var(--brd2)}
.lead-log .li:last-child{border-bottom:0}
.act-row{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px}
.cc-limit-bar{height:6px;border-radius:3px;background:var(--brd2);margin-top:6px;overflow:hidden}
.cc-limit-fill{height:100%;border-radius:3px;transition:width .3s,background .3s}
.miniform{background:var(--bg3);border-radius:12px;padding:14px;margin-top:10px;border:1px solid var(--brd1)}
/* ── Stepper (realistic lead stages) ── */
.stepper{display:flex;align-items:center;margin:4px 0 12px;flex-wrap:wrap;gap:4px}
.stp{display:flex;align-items:center;gap:7px}
.stp-n{width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;border:2px solid var(--brd2);color:var(--mu);background:var(--bg2);flex-shrink:0}
.stp-l{font-size:12px;font-weight:700;color:var(--mu);white-space:nowrap}
.stp.done .stp-n{background:#22a06b;border-color:#22a06b;color:#fff}
.stp.done .stp-l{color:var(--tx)}
.stp.cur .stp-n{background:#7b68ee;border-color:#7b68ee;color:#fff;box-shadow:0 0 0 4px rgba(123,104,238,.18)}
.stp.cur .stp-l{color:#5b46d6;font-weight:800}
.stp-bar{flex:1;height:2px;background:var(--brd2);margin:0 8px;min-width:16px}
/* ── Quick-outcome action panel ── */
.qo-wrap{margin-top:10px;background:rgba(123,104,238,.04);border:1px solid rgba(123,104,238,.18);border-radius:11px;padding:11px 13px}
.qo-title{font-size:12px;font-weight:700;color:var(--mu);margin-bottom:8px}
.qo-row{display:flex;flex-wrap:wrap;gap:7px;margin-bottom:9px}
.qo{padding:8px 13px;border-radius:9px;border:1.5px solid var(--brd1);background:var(--bg2);color:var(--tx);font-size:12.5px;font-weight:700;cursor:pointer;transition:.13s}
.qo:hover{border-color:#7b68ee;color:#5b46d6;background:rgba(123,104,238,.08)}
.qo-note{height:34px;font-size:12.5px;margin-bottom:9px;width:100%}
.qo-final{display:flex;gap:7px;flex-wrap:wrap}
/* ── Classification report cards + tabs ── */
.lead-stats{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px}
.lst-card{flex:1;min-width:150px;display:flex;align-items:center;gap:11px;padding:12px 15px;border-radius:13px;border:1px solid var(--card-brd);background:var(--card-bg);cursor:pointer;transition:.13s}
.lst-card:hover{border-color:#7b68ee;transform:translateY(-1px)}
.lst-card.on{box-shadow:0 0 0 2px rgba(123,104,238,.45)}
.lst-i{width:40px;height:40px;border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:19px;flex-shrink:0}
.lst-v{font-size:1.45rem;font-weight:900;line-height:1;font-family:'JetBrains Mono',monospace}
.lst-l{font-size:11px;color:var(--mu);margin-top:3px;font-weight:700}
.lead-tabs{display:flex;gap:7px;flex-wrap:wrap;margin-bottom:14px}
.ltab{padding:8px 16px;border-radius:10px;border:1.5px solid var(--brd1);background:var(--bg2);color:var(--tx);font-size:12.5px;font-weight:800;cursor:pointer;transition:.13s}
.ltab:hover{border-color:#7b68ee}
.ltab.on{background:linear-gradient(135deg,#7b68ee,#5b46d6);border-color:transparent;color:#fff}
/* ── Compact leads table ── */
.lead-table{width:100%;min-width:0}
.lead-table td{vertical-align:middle}
.lead-phone-cell{font-family:'JetBrains Mono',monospace;font-weight:800;color:var(--pri2);white-space:nowrap}
.lead-act{display:flex;gap:7px;flex-wrap:nowrap;white-space:nowrap;justify-content:flex-start}
.lact{padding:8px 14px;border-radius:9px;border:1.5px solid var(--brd1);background:var(--bg2);color:var(--tx);cursor:pointer;font-size:12.5px;font-weight:800;display:inline-flex;align-items:center;gap:6px;transition:.12s;white-space:nowrap;line-height:1}
.lact:hover{transform:translateY(-1px)}
.lact.call{border-color:rgba(123,104,238,.4);color:#5b46d6}
.lact.call:hover{background:#7b68ee;color:#fff;border-color:#7b68ee}
.lact.open{border-color:rgba(34,160,107,.4);color:#0f8a52}
.lact.open:hover{background:#22a06b;color:#fff;border-color:#22a06b}
.lact.dec{border-color:rgba(220,53,69,.4);color:#dc3545}
.lact.dec:hover{background:#dc3545;color:#fff;border-color:#dc3545}
.lact.log{border-color:rgba(26,173,186,.4);color:var(--pri2)}
.lact.log:hover{background:var(--pri);color:#fff;border-color:var(--pri)}
.lead-table th:last-child,.lead-table td:last-child{min-width:340px}
.qo-modal-row{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:12px}

/* ── "Last follow-up" cell — compact, does NOT affect row width ── */
/* The cell shows ONLY the outcome chip + tries count + relative time.
   The actual note sits inside a CSS tooltip (hover/focus) so a long note
   never pushes the column wide. Full history is one click away via the
   📋 السجل button in the actions column. */
.lfx{display:inline-flex;flex-direction:column;gap:4px;max-width:160px;position:relative}
.lfx-head{display:inline-flex;align-items:center;gap:6px;flex-wrap:nowrap}
.lfx-chip{display:inline-flex;align-items:center;gap:4px;padding:4px 9px;border-radius:999px;font-size:12px;font-weight:800;line-height:1;border:1.5px solid;white-space:nowrap}
.lfx-chip.op-opened    {background:rgba(34,160,107,.14);color:#0f8a52;border-color:rgba(34,160,107,.4)}
.lfx-chip.op-declined  {background:rgba(220,53,69,.14);color:#c0313f;border-color:rgba(220,53,69,.4)}
.lfx-chip.op-reassigned{background:rgba(245,168,40,.16);color:#8a5a00;border-color:rgba(245,168,40,.4)}
.lfx-chip.op-followup  {background:rgba(123,104,238,.14);color:#5b46d6;border-color:rgba(123,104,238,.4)}
.lfx-tries{font-size:10.5px;font-weight:700;color:var(--mu);background:rgba(0,0,0,.05);padding:2px 7px;border-radius:999px;white-space:nowrap}
.lfx-when{font-size:11px;color:var(--mu);font-weight:700;white-space:nowrap}
.lfx-empty{font-size:12px;color:var(--mu);font-weight:700;font-style:italic}
/* Note-peek trigger — a small 💬 badge that opens the full drawer on click.
   We rely on the browser's native title attribute for a cheap OS-level peek
   of the whole note instead of a CSS tooltip, because the row lives inside
   a scrollable table container that would clip any absolute pop-up. */
.lfx-nbtn{display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:50%;border:1.5px solid rgba(123,104,238,.4);background:rgba(123,104,238,.08);cursor:pointer;font-size:11px;color:#5b46d6;flex-shrink:0;transition:.12s;padding:0}
.lfx-nbtn:hover,.lfx-nbtn:focus{background:#7b68ee;color:#fff;transform:scale(1.08);outline:none}

/* ── Big outcome modal (openOutcome) ── */
#modal-outcome .modal{max-width:640px;width:95vw}
#out-title{font-size:20px;font-weight:900}
#out-phone{font-size:22px;font-weight:900;direction:ltr;margin-bottom:16px;color:var(--pri2);padding:10px 14px;background:rgba(26,173,186,.08);border-radius:10px;letter-spacing:.5px}
#out-pick{font-size:14px;font-weight:800;color:var(--tx);margin-bottom:10px}
#modal-outcome .qo-modal-row .qo{padding:12px 18px;font-size:14.5px;font-weight:800;border-radius:11px;flex:1;min-width:150px;justify-content:center;display:inline-flex;align-items:center;gap:7px}
#out-note{font-size:14px;height:44px;padding:11px 14px}
#out-foot{font-size:12.5px;margin-top:12px}

/* ── Full-width log drawer (showLog) ──────────────────────
   Slides in from the end-of-page (right in RTL, left in LTR), fills the
   full viewport height and most of the width. Timeline layout: a vertical
   rail on one side, each entry as a large card to the side of it.         */
#modal-log.drawer{align-items:stretch;justify-content:flex-start;padding:0}
#modal-log.drawer .modal{max-width:min(960px,96vw);width:min(960px,96vw);height:100vh;margin:0;border-radius:0;display:flex;flex-direction:column;animation:lgSlide .22s ease-out}
@keyframes lgSlide{from{transform:translateX(100%)}to{transform:translateX(0)}}
html[dir="ltr"] #modal-log.drawer .modal{margin-inline-start:auto}
#modal-log.drawer .modal-header{padding:16px 22px;border-bottom:2px solid var(--brd1);background:linear-gradient(90deg,rgba(123,104,238,.08),transparent)}
#modal-log.drawer .modal-title{font-size:21px;font-weight:900}
#modal-log.drawer .modal-body{flex:1;overflow:auto;padding:22px 26px;background:var(--bg1)}
#modal-log.drawer .modal-footer{padding:12px 22px;border-top:1px solid var(--brd1)}
/* Lead summary header (phone + status etc.) */
.lg-sum{display:flex;flex-wrap:wrap;gap:14px;align-items:center;padding:14px 18px;background:var(--bg2);border:1px solid var(--brd1);border-radius:12px;margin-bottom:18px}
.lg-sum .lg-sum-phone{font-family:'JetBrains Mono',monospace;font-size:18px;font-weight:900;color:var(--pri2);direction:ltr}
.lg-sum .lg-sum-meta{font-size:12.5px;color:var(--mu);font-weight:700}
.lg-sum .lg-sum-count{margin-inline-start:auto;font-size:14px;font-weight:800;color:var(--tx);padding:6px 14px;border-radius:999px;background:rgba(123,104,238,.12);border:1px solid rgba(123,104,238,.3)}
/* Timeline */
.lg-tl{position:relative;padding-inline-start:38px}
.lg-tl::before{content:"";position:absolute;inset-inline-start:14px;top:14px;bottom:14px;width:3px;background:linear-gradient(180deg,#7b68ee,rgba(123,104,238,.2));border-radius:2px}
.lg-item{position:relative;background:var(--card-bg);border:1px solid var(--card-brd);border-radius:14px;padding:16px 20px;margin-bottom:16px;box-shadow:0 2px 8px rgba(0,0,0,.05)}
.lg-item::before{content:"";position:absolute;inset-inline-start:-32px;top:20px;width:20px;height:20px;border-radius:50%;background:var(--card-bg);border:4px solid #7b68ee;box-shadow:0 0 0 3px var(--bg1)}
.lg-item.op-opened    {border-inline-start:5px solid #22a06b}
.lg-item.op-opened::before{border-color:#22a06b}
.lg-item.op-declined  {border-inline-start:5px solid #dc3545}
.lg-item.op-declined::before{border-color:#dc3545}
.lg-item.op-reassigned{border-inline-start:5px solid #f5a828}
.lg-item.op-reassigned::before{border-color:#f5a828}
.lg-item.op-followup  {border-inline-start:5px solid #7b68ee}
.lg-item-top{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px}
.lg-item-top .lg-seq{font-size:13px;font-weight:900;color:var(--mu);padding:3px 11px;border-radius:999px;background:rgba(0,0,0,.05);font-family:'JetBrains Mono',monospace}
.lg-item-note{font-size:18px;font-weight:700;color:var(--tx);line-height:1.6;padding:12px 18px;border-radius:10px;background:var(--bg2);border-inline-start:3px solid rgba(123,104,238,.4);margin-bottom:12px;white-space:pre-wrap;word-break:break-word}
.lg-item-note:empty,.lg-item-note.empty{color:var(--mu);font-style:italic;font-weight:600}
.lg-item-meta{display:flex;gap:14px;flex-wrap:wrap;align-items:center;font-size:12.5px;color:var(--mu);font-weight:700;padding-top:10px;border-top:1px dashed var(--brd2)}
.lg-item-meta .lg-meta-pill{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:999px;background:var(--bg2)}
.lg-empty{text-align:center;padding:60px 20px;color:var(--mu);font-size:16px;font-weight:700}
.lg-empty-icon{font-size:48px;margin-bottom:16px;opacity:.5}
</style>

<div class="panel" style="max-width:100%;width:100%">
  <div class="panel-header">
    <div class="panel-title">
      <span id="fu-panel-title">🕒 العملاء قيد المتابعة</span>
      <span id="lead-count" style="background:#7b68ee;color:#fff;border-radius:20px;padding:2px 10px;font-size:12px;margin-right:8px">0</span>
    </div>
    <button class="btn btn-ghost btn-sm" id="fu-refresh-btn" onclick="loadLeads()">🔄 تحديث</button>
  </div>
  <div class="panel-body">
    <div id="alert-err" class="alert alert-error"></div>
    <div id="alert-ok"  class="alert alert-success"></div>

    {{-- Classification reports (counts by category) — visible to branch + CC manager + Finance Admin --}}
    <div class="lead-stats" id="lead-stats"></div>
    {{-- Category tabs --}}
    <div class="lead-tabs" id="lead-tabs"></div>

    <div id="lead-list"></div>
  </div>
</div>

{{-- ══ Follow-up note modal ══ --}}
<div class="modal-overlay" id="modal-fu" style="display:none">
  <div class="modal" style="max-width:480px">
    <div class="modal-header"><div class="modal-title" id="fu-title">🔄 تحديث متابعة العميل</div><button class="modal-close" onclick="closeFu()">✕</button></div>
    <div class="modal-body">
      <div id="fu-err" class="alert alert-error"></div>
      <div id="fu-hint" style="font-size:12px;color:var(--mu);margin-bottom:8px">العميل لا يزال قيد المتابعة — اكتب ما تمّ في المكالمة. يبقى في القائمة.</div>
      <textarea id="fu-note" class="form-control" rows="3" placeholder="مثال: لم يرد / طلب معاودة الاتصال غدًا / يفكّر في المبلغ…"></textarea>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" id="fu-cancel-btn" onclick="closeFu()">إلغاء</button>
      <button class="btn btn-primary" id="fu-save-btn" onclick="submitFu()">حفظ التحديث</button>
    </div>
  </div>
</div>

{{-- ══ Decline modal ══ --}}
<div class="modal-overlay" id="modal-dec" style="display:none">
  <div class="modal" style="max-width:480px">
    <div class="modal-header"><div class="modal-title" id="dec-title">🚫 العميل رفض نهائيًا</div><button class="modal-close" onclick="closeDec()">✕</button></div>
    <div class="modal-body">
      <div id="dec-err" class="alert alert-error"></div>
      <div id="dec-hint" style="font-size:12px;color:var(--mu);margin-bottom:8px">سيخرج العميل من قائمة المتابعة نهائيًا. اكتب السبب.</div>
      <textarea id="dec-reason" class="form-control" rows="3" placeholder="مثال: طلب عدم الاتصال به مجددًا"></textarea>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" id="dec-cancel-btn" onclick="closeDec()">إلغاء</button>
      <button class="btn btn-danger" id="dec-ok-btn" onclick="submitDec()">تأكيد الرفض النهائي</button>
    </div>
  </div>
</div>

{{-- ══ Call-log modal ══ --}}
<div class="modal-overlay" id="modal-log" style="display:none">
  <div class="modal" style="max-width:520px">
    <div class="modal-header"><div class="modal-title" id="log-title">📞 سجل متابعة العميل</div><button class="modal-close" onclick="closeLog()">✕</button></div>
    <div class="modal-body"><div id="log-body"></div></div>
    <div class="modal-footer"><button class="btn btn-ghost" id="log-close-btn" onclick="closeLog()">إغلاق</button></div>
  </div>
</div>

{{-- ══ Record call-outcome modal (quick outcomes) ══ --}}
<div class="modal-overlay" id="modal-outcome" style="display:none">
  <div class="modal" style="max-width:460px">
    <div class="modal-header"><div class="modal-title" id="out-title">📞 نتيجة المكالمة</div><button class="modal-close" onclick="closeOutcome()">✕</button></div>
    <div class="modal-body">
      <div id="out-err" class="alert alert-error"></div>
      {{-- 2.4e: phone on line 1, name on line 2 (Salah: "اسم العميل على سطر واسمه فى
           السطر الذى يليه"). Previously a single text line wrapped awkwardly. --}}
      <div id="out-phone-box" style="margin-bottom:12px;padding:10px 14px;background:rgba(26,173,186,.08);border-radius:10px">
        <div id="out-phone" style="font-size:20px;font-weight:900;direction:ltr;color:var(--pri2);letter-spacing:.5px"></div>
        <div id="out-name" style="font-size:16px;font-weight:800;color:var(--tx);margin-top:4px;display:none"></div>
      </div>
      {{-- 2.4e: branch-employee assignment moved here from the CC create form — only the
           branch user who actually makes the call knows who handled it. Optional; scoped
           to the lead's own branch via ncLoadBrempForBranch(). Updates branch_employee_id
           on the card alongside the outcome. --}}
      <div id="out-bremp-wrap" style="margin-bottom:12px">
        <label style="font-size:12px;font-weight:700;color:var(--mu);margin-bottom:4px;display:block">👥 موظف الفرع الذي يقوم بمحادثة العميل <span style="color:var(--mu);font-weight:400">(اختياري)</span></label>
        <select id="out-bremp" class="form-control">
          <option value="">— غير مُعيّن —</option>
        </select>
      </div>
      <div id="out-pick" class="qo-title" style="font-size:12px;font-weight:700;color:var(--mu);margin-bottom:8px">اختر نتيجة سريعة:</div>
      <div class="qo-modal-row" id="out-qo-row"></div>
      <input id="out-note" class="form-control qo-note" placeholder="ملاحظة إضافية عن المكالمة (اختياري)…">
      <div id="out-foot" style="font-size:11px;color:var(--mu);margin-top:8px">لفتح الحساب أو رفض العميل استخدم الأزرار المخصّصة في الجدول (✅ / 🚫).</div>
    </div>
  </div>
</div>

{{-- ══ Open-account modal (deferred until the customer agrees) ══ --}}
<div class="modal-overlay" id="modal-open" style="display:none">
  <div class="modal" style="max-width:700px">
    <div class="modal-header"><div class="modal-title" id="open-title">🏁 فتح الحساب</div><button class="modal-close" onclick="closeAccount()">✕</button></div>
    <div class="modal-body"><div id="open-body"></div></div>
  </div>
</div>

@endsection

@push('scripts')
{{-- Page JS extracted to /js/page-cc-followup.js (2.4b). The ONLY Blade-dependent
     line (ME = { branch, isFa }) stays inline here as a window.ME bridge
     because the external file cant interpolate PHP. --}}
<script>window.ME = { branch: {{ $myBranch ?? 'null' }}, isFa: {{ $isFa ? 'true' : 'false' }} };</script>
<script src="{{ asset('js/page-cc-followup.js') }}?v={{ @filemtime(base_path('js/page-cc-followup.js')) ?: 0 }}"></script>
@endpush
