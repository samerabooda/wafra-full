@extends('layouts.app')
@section('title', 'New Commission Card')
@section('page-title', 'New Commission Card')

@push('styles')
<style>
/* ── Month / Year Picker ──────────────────────────────── */
.mp-wrap { position:relative }
.mp-input-row { display:flex;align-items:center;gap:0 }
.mp-input-row .form-control { cursor:pointer;caret-color:transparent }
.mp-input-row .mp-icon { position:absolute;left:12px;color:var(--mu);pointer-events:none;font-size:16px }
.mp-popup {
  position:absolute;top:calc(100% + 8px);right:0;z-index:999;
  background:var(--bg3);border:1px solid var(--brd2);border-radius:16px;
  box-shadow:0 12px 36px rgba(0,0,0,.35);padding:18px;width:290px;
  animation:mpIn .15s cubic-bezier(.16,1,.3,1)
}
@keyframes mpIn { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }
.mp-header { display:flex;align-items:center;justify-content:space-between;margin-bottom:16px }
.mp-year-label { font-size:17px;font-weight:800;color:var(--tx) }
.mp-nav { background:var(--inp-bg);border:1px solid var(--inp-brd);border-radius:9px;width:36px;height:36px;
  cursor:pointer;font-size:18px;color:var(--tx);display:flex;align-items:center;justify-content:center;
  transition:all .15s;font-family:'Tajawal',sans-serif }
.mp-nav:hover { background:rgba(26,173,186,.18);border-color:var(--pri2);color:var(--pri2) }
.mp-grid { display:grid;grid-template-columns:repeat(4,1fr);gap:7px }
.mp-month {
  padding:9px 4px;border-radius:10px;border:1px solid transparent;cursor:pointer;
  font-size:13px;font-weight:700;font-family:'Tajawal',sans-serif;
  background:var(--inp-bg);color:var(--tx);transition:all .15s;text-align:center
}
.mp-month:hover { background:rgba(26,173,186,.18);border-color:var(--pri);color:var(--pri2) }
.mp-month.mp-selected { background:var(--pri2);color:#fff;border-color:var(--pri2);box-shadow:0 3px 10px rgba(26,173,186,.4) }
.mp-month.mp-today { border-color:rgba(26,173,186,.5);color:var(--pri2) }
/* ── end picker ───────────────────────────────────────── */

/* ── Parent account field ─────────────────────────────── */
#parent-ac-row {
  display:none;
  margin-top:12px;
  padding:14px 16px;
  background:rgba(26,173,186,.07);
  border:1px solid rgba(26,173,186,.25);
  border-radius:12px;
  animation:fadeSlide .2s ease
}
@keyframes fadeSlide { from{opacity:0;transform:translateY(-6px)} to{opacity:1;transform:translateY(0)} }
#parent-ac-row.show { display:block }
/* ── end parent ─────────────────────────────────────────── */
</style>
@endpush

@section('content')
<div style="display:block;min-height:calc(100vh - 120px);background:var(--card-bg);border:1px solid var(--card-brd);border-radius:16px;overflow:hidden;">
@include('cards._nav', ['active' => 'create'])
<div style="flex:1;overflow-y:auto;padding:24px;min-width:0">
<div class="panel" style="max-width:860px">
  <div class="panel-header">
    <div class="panel-title" id="crt-page-title">➕ كرت عمولة جديد</div>
    <a href="{{ route('cards.index') }}" class="btn btn-ghost btn-sm" id="crt-btn-back">← رجوع</a>
  </div>
  <div class="panel-body">
    <div id="alert-err" class="alert alert-error"></div>
    <div id="alert-ok"  class="alert alert-success"></div>

    <form id="card-form">
      <style>
        /* Base spacing — comfortable, not cramped. Overridable by cc-mode below. */
        #card-form .form-group{margin-bottom:12px}
        #card-form .form-section{margin-bottom:18px}
        #card-form .form-section-title{margin-bottom:11px;font-size:14px;font-weight:800;color:var(--pri2)}
        #card-form .form-label{font-size:12px;margin-bottom:5px;font-weight:700}
        #card-form .form-row{gap:16px;margin-bottom:12px}
        /* Person category tints — each a clearly DIFFERENT hue */
        .crt-cat{border-radius:10px;padding:12px 14px;margin-bottom:12px;border-width:1px;border-style:solid}
        .crt-cat-broker{background:rgba(14,122,136,.10);border-color:#0E7A88}          /* teal */
        .crt-cat-mk1{background:rgba(31,138,76,.10);border-color:#1f8a4c}              /* green */
        .crt-cat-mk2{background:rgba(214,51,108,.09);border-color:#d6336c}             /* pink */

        /* ── CC-own-mode tidy-up ────────────────────────────────────────
           Branch is hidden in ?cc=1 mode, which left Trading Type sitting
           in a lonely half-column. Also the CC-manager row's hint used to
           claim an equal half-column — too wide for one line of text.
           A single 'cc-mode' class on #card-form (toggled by
           applyCcOwnMode()) tightens both rows and makes the CC-manager
           commission field visually prominent. */
        /* When the Branch group is hidden, let Trading Type span the whole row.
           Works for both the FA path (branch-grp + trading-grp) and the
           scoped-user path (trading-grp + empty filler). */
        #card-form.cc-mode #crt-branch-grp{display:none!important}
        #card-form.cc-mode #crt-branch-grp + .form-group,
        #card-form.cc-mode #crt-trading-row > .form-group:first-child{grid-column:1 / -1}
        /* CC-manager row: input takes most of the width; the hint sits to its side
           on a comfortable baseline. Panel padding and margin are forced because
           the inline style on the element would otherwise win. */
        #card-form.cc-mode #crt-row-ccmgr{
          grid-template-columns:1.6fr 1fr!important;
          padding:14px 16px!important;
          gap:18px!important;
          margin-bottom:14px!important;
          align-items:center!important;
        }
        #card-form.cc-mode #crt-row-ccmgr .form-label{font-size:13px;font-weight:800;color:#5b46d6}
        #card-form.cc-mode #crt-row-ccmgr .form-control{font-size:14px;font-weight:700}
        #card-form.cc-mode #crt-row-ccmgr .form-group:last-child{
          padding:8px 0 0 0!important;
          color:var(--mu);font-size:12px;
          align-items:flex-end!important;
        }
        /* Uniform vertical rhythm for every coloured block in CC mode */
        #card-form.cc-mode .crt-cat{margin-bottom:14px}
        /* Deposit/commission section: tidier top margin in CC mode */
        #card-form.cc-mode .form-section{margin-bottom:22px}
      </style>
      <!-- Section 1: Account Info -->
      <div class="form-section">
        <div class="form-section-title" id="crt-sec1-title">معلومات الحساب الأساسية</div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" id="crt-lbl-ac">رقم الحساب (AC No.) *</label>
            <input type="text" id="f-ac" class="form-control" placeholder="719750" required>
          </div>
          <div class="form-group">
            <label class="form-label" id="crt-lbl-month">الشهر *</label>
            {{-- Custom Month/Year Picker --}}
            <div class="mp-wrap" id="mp-wrap">
              <div class="mp-input-row">
                <input type="text" id="f-month" class="form-control" placeholder="اختر الشهر والسنة..."
                       readonly required autocomplete="off" onclick="mpToggle(event)">
                <span class="mp-icon">📅</span>
              </div>
              <div class="mp-popup" id="mp-popup" style="display:none">
                <div class="mp-header">
                  <button type="button" class="mp-nav" onclick="mpShiftYear(-1)">‹</button>
                  <span class="mp-year-label" id="mp-year-lbl">2025</span>
                  <button type="button" class="mp-nav" onclick="mpShiftYear(+1)">›</button>
                </div>
                <div class="mp-grid" id="mp-grid"></div>
              </div>
            </div>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label" id="crt-lbl-type">نوع الحساب</label>
            <select id="f-type" class="form-control">
              <option value="" id="crt-opt-select1">— اختر —</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label" id="crt-lbl-kind">حساب جديد أم فرعي</label>
            <select id="f-kind" class="form-control" onchange="onKindChange()">
              <option value="new" id="crt-opt-new">New — جديد</option>
              <option value="sub" id="crt-opt-sub">Sub — فرعي</option>
            </select>
          </div>
        </div>
        {{-- 👤 Acquisition type — did the marketer actively bring this client, or did they walk in?
             The default is prospected (regular). Walk-ins are flagged for separate reporting.
             Commission caps are NOT changed by this tag — it classifies only. --}}
        <div class="form-row">
          <div class="form-group" style="flex:1">
            <label class="form-label" id="crt-lbl-acq">👤 نوع استقطاب العميل / Acquisition Type</label>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
              <label class="acq-opt" style="flex:1;min-width:220px;cursor:pointer;display:flex;align-items:center;gap:9px;padding:11px 14px;border-radius:11px;border:2px solid var(--brd2);background:var(--bg3)">
                <input type="radio" name="acquisition_type" value="prospected" id="f-acq-prospected" checked onchange="onAcqChange()" style="margin:0">
                <span style="font-size:20px">🎯</span>
                <span style="flex:1">
                  <div style="font-size:13px;font-weight:800;color:var(--tx)" id="crt-lbl-acq-p">مُستقطَب</div>
                  <div style="font-size:10.5px;color:var(--mu)" id="crt-lbl-acq-p-sub">جلبه المسوّق بجهده</div>
                </span>
              </label>
              <label class="acq-opt" style="flex:1;min-width:220px;cursor:pointer;display:flex;align-items:center;gap:9px;padding:11px 14px;border-radius:11px;border:2px solid var(--brd2);background:var(--bg3)">
                <input type="radio" name="acquisition_type" value="walk_in" id="f-acq-walkin" onchange="onAcqChange()" style="margin:0">
                <span class="walkin-emoji" style="font-size:20px;display:inline-block">🚶</span>
                <span style="flex:1">
                  <div style="font-size:13px;font-weight:800;color:#c2761a" id="crt-lbl-acq-w">زائر</div>
                  <div style="font-size:10.5px;color:var(--mu)" id="crt-lbl-acq-w-sub">جاء من نفسه — المسوّق استقبله فقط</div>
                </span>
              </label>
            </div>
          </div>
        </div>
        @php $isScopedUser = auth()->user()?->isScopedToBranch(); @endphp
        @if(!$isScopedUser)
        {{-- FA path. The Branch group gets its own id so CC-own mode (?cc=1) can
             hide ONLY the branch picker and keep the Trading Type visible — the
             branch there is implicitly the CC branch, there's nothing to pick. --}}
        <div class="form-row">
          <div class="form-group" id="crt-branch-grp">
            <label class="form-label" id="crt-lbl-branch">الفرع</label>
            <select id="f-branch" class="form-control"></select>
          </div>
          <div class="form-group">
            <label class="form-label" id="crt-lbl-trading">نوع التداول</label>
            <select id="f-trading" class="form-control">
              <option value="" id="crt-opt-select3">— اختر —</option>
            </select>
          </div>
        </div>
        @else
        {{-- Branch manager: the branch is their own — no point showing a read-only label for it.
             Hidden input still carries branch_id for the payload. --}}
        <input type="hidden" id="f-branch" value="{{ auth()->user()->branch_id }}">
        <div class="form-row" id="crt-trading-row">
          <div class="form-group">
            <label class="form-label" id="crt-lbl-trading">نوع التداول</label>
            <select id="f-trading" class="form-control">
              <option value="" id="crt-opt-select3">— اختر —</option>
            </select>
          </div>
          <div class="form-group" id="crt-trading-filler"></div>
        </div>
        @endif
        {{-- Parent account: shown only when kind = sub --}}
        <div id="parent-ac-row">
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label" id="crt-lbl-parent" style="color:var(--pri2)!important">🔗 رقم حساب العميل الأساسي (Parent AC) *</label>
            <input type="text" id="f-parent-ac" class="form-control"
                   placeholder="أدخل رقم الحساب الأساسي..."
                   style="border-color:rgba(26,173,186,.4);background:var(--inp-bg)">
            <div id="crt-parent-hint" style="font-size:12px;color:var(--mu);margin-top:6px">⚠️ هذا الحقل إلزامي عند إنشاء حساب فرعي (Sub)</div>
          </div>
        </div>
      </div>

      <!-- Section 2: Broker & Marketers -->
      <div class="form-section">
        <div class="form-section-title" id="crt-sec2-title">البروكر والمسوّقون (من قائمة الموظفين)</div>
        <div class="form-row crt-cat crt-cat-broker">
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label" id="crt-lbl-broker">🧑‍💼 البروكر *</label>
            <select id="f-broker" class="form-control" required onchange="onBrokerChange()">
              <option value="" id="crt-opt-broker">— اختر البروكر —</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label" id="crt-lbl-broker-comm">عمولة البروكر</label>
            <input type="number" id="f-broker-comm" class="form-control" value="0" min="0" max="100" step="0.5" inputmode="decimal" onfocus="this.select()">
          </div>
        </div>
        <div class="form-row crt-cat crt-cat-mk1">
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label" id="crt-lbl-mktr">📢 مسوّق داخلي 1</label>
            <select id="f-marketer" class="form-control" onchange="onMktrChange()">
              <option value="" id="crt-opt-none1">— لا يوجد —</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label" id="crt-lbl-mktr-comm">عمولة المسوّق الداخلي</label>
            <input type="number" id="f-marketer-comm" class="form-control" value="0" min="0" max="100" step="0.5" inputmode="decimal" disabled onfocus="this.select()">
          </div>
        </div>
        <div class="form-row crt-cat crt-cat-mk2" id="crt-row-mk2">
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label" id="crt-lbl-ext2">📢 مسوّق داخلي 2</label>
            <select id="f-ext2" class="form-control" onchange="onExt2Change()">
              <option value="" id="crt-opt-none3">— لا يوجد —</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label" id="crt-lbl-ext2-comm">عمولة المسوّق الداخلي 2</label>
            <input type="number" id="f-ext2-comm" class="form-control" value="0" min="0" max="100" step="0.5" inputmode="decimal" disabled onfocus="this.select()">
          </div>
        </div>
        {{-- CC Manager commission — ONLY shown when the CC branch manager creates a
             card directly for their own CC branch (reached via /cards/create?cc=1
             from the Call-Center screen). Hidden otherwise. --}}
        <div class="form-row" id="crt-row-ccmgr" style="display:none;background:rgba(123,104,238,.08);border:1px solid rgba(123,104,238,.35);border-radius:10px;padding:14px 16px;margin-bottom:14px">
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label" id="crt-lbl-ccmgr">📞 عمولة مدير مركز الاتصال</label>
            <input type="number" id="f-cc-mgr-comm" class="form-control" value="0" min="0" max="100" step="0.5" inputmode="decimal" onfocus="this.select()">
          </div>
          <div class="form-group" style="margin-bottom:0;color:var(--mu);font-size:12px;padding-top:4px">
            <label class="form-label" style="opacity:0;visibility:hidden">spacer</label>
            <span id="crt-ccmgr-hint" style="display:inline-block;padding-top:6px">تضاف ضمن سقف عمولات CC ($2/lot)</span>
          </div>
        </div>
        <div class="form-row" style="background:rgba(123,104,238,.11);border:1px solid #7b68ee;border-radius:9px;padding:12px;margin-bottom:9px">
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label" id="crt-lbl-ext1">🌐 مسوّق خارجي</label>
            <select id="f-ext1" class="form-control" onchange="onExt1Change()">
              <option value="" id="crt-opt-none2">— لا يوجد —</option>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0">
            <label class="form-label" id="crt-lbl-ext1-comm">عمولة المسوّق الخارجي</label>
            <input type="number" id="f-ext1-comm" class="form-control" value="0" min="0" max="100" step="0.5" inputmode="decimal" disabled onfocus="this.select()">
          </div>
        </div>
        <div class="form-row" style="background:rgba(245,150,30,.12);border:1px solid #f5961e;border-radius:9px;padding:12px;margin-top:8px;grid-template-columns:1.3fr 1.3fr 0.9fr;align-items:flex-start">
          <div class="form-group" style="margin-bottom:0;min-width:0">
            <label class="form-label" id="crt-lbl-ref">🔗 رقم حساب المُحيل</label>
            <input type="text" id="f-referral-acc" class="form-control" placeholder="رقم الحساب" inputmode="numeric" autocomplete="off" list="ref-datalist" oninput="onReferralChange()">
            <datalist id="ref-datalist"></datalist>
            <div id="f-referral-msg" style="font-size:11px;margin-top:5px;min-height:15px"></div>
          </div>
          <div class="form-group" style="margin-bottom:0;min-width:0">
            <label class="form-label" id="crt-lbl-ref-name">اسم المُحيل</label>
            <input type="text" id="f-referral-name" class="form-control" placeholder="اسم المُحيل" autocomplete="off">
          </div>
          <div class="form-group" style="margin-bottom:0;min-width:0">
            <label class="form-label" id="crt-lbl-ref-comm">عمولة المُحيل</label>
            <input type="number" id="f-referral-comm" class="form-control" value="0" min="0" max="100" step="0.5" inputmode="decimal" disabled onfocus="this.select()">
          </div>
        </div>
      </div>

      <!-- Section 3: Deposits & Commissions -->
      <div class="form-section">
        <div class="form-section-title" id="crt-sec3-title">الإيداعات والعمولات</div>
        <style>
          .crt-cmp{display:flex;gap:10px;flex-wrap:wrap}
          .crt-cmp .form-group{flex:1;min-width:115px;margin-bottom:10px}
          .crt-cmp .form-label{font-size:11px;margin-bottom:4px}
          .crt-cmp .form-control{height:36px;font-size:12.5px;padding:6px 10px}
        </style>
        <div class="crt-cmp">
          <div class="form-group">
            <label class="form-label" id="crt-lbl-dep">إيداع فتح الحساب</label>
            <input type="number" id="f-dep" class="form-control" value="0" min="0" step="0.01" onfocus="this.select()">
          </div>
          <div class="form-group">
            <label class="form-label" id="crt-lbl-mon">الإيداع الشهري المتوقع</label>
            <input type="number" id="f-mon" class="form-control" value="0" min="0" step="0.01" onfocus="this.select()">
          </div>
          <div class="form-group">
            <label class="form-label">Forex</label>
            <input type="number" id="f-forex" class="form-control" value="8" min="0" step="0.5" inputmode="decimal" onfocus="this.select()">
          </div>
          <div class="form-group">
            <label class="form-label">Futures</label>
            <input type="number" id="f-futures" class="form-control" value="8" min="0" step="0.5" inputmode="decimal" onfocus="this.select()">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label" id="crt-lbl-notes">ملاحظات</label>
          <input type="text" id="f-notes" class="form-control" placeholder="ملاحظات اختيارية">
        </div>
      </div>

      <div style="display:flex;gap:10px">
        <button type="button" class="btn btn-primary btn-xl" onclick="submitCard()" id="crt-btn-save">
          💾 حفظ الكرت
        </button>
        <a href="{{ route('cards.index') }}" class="btn btn-ghost btn-xl" id="crt-btn-cancel">إلغاء</a>
      </div>
    </form>
  </div>
</div>
</div>{{-- content panel --}}
</div>{{-- cards shell --}}
@endsection

@push('scripts')
<script>
// ══════════════════════════════════════════════════════════
// CRT — Create Card Bilingual Dictionary
// ══════════════════════════════════════════════════════════
const CRT = {
  ar: {
    pageTitle:    '➕ كرت عمولة جديد',
    btnBack:      '← رجوع',
    btnSave:      '💾 حفظ الكرت',
    btnCancel:    'إلغاء',
    sec1:         'معلومات الحساب الأساسية',
    sec2:         'البروكر والمسوّقون (من قائمة الموظفين)',
    sec3:         'الإيداعات والعمولات',
    lblAc:        'رقم الحساب (AC No.) *',
    lblMonth:     'الشهر *',
    lblType:      'نوع الحساب',
    lblStatus:    'حالة الحساب',
    lblBranch:    'الفرع',
    lblTrading:   'نوع التداول',
    lblKind:      'حساب جديد أم فرعي',
    lblAcq:       '👤 نوع استقطاب العميل',
    acqProspected:'مُستقطَب', acqProspectedSub:'جلبه المسوّق بجهده',
    acqWalkin:    'زائر',    acqWalkinSub:    'جاء من نفسه — المسوّق استقبله فقط',
    lblCcMgr:     '📞 عمولة مدير مركز الاتصال',
    ccMgrHint:    'تضاف ضمن سقف عمولات CC ($2/lot)',
    pageTitleCc:  '➕ كرت جديد لفرع مركز الاتصال',
    lblParent:    '🔗 رقم حساب العميل الأساسي (Parent AC) *',
    phParent:     'أدخل رقم الحساب الأساسي...',
    phRefAcc:     'رقم الحساب',
    phRefName:    'اسم المُحيل',
    hintParent:   '⚠️ هذا الحقل إلزامي عند إنشاء حساب فرعي (Sub)',
    lblBroker:    '🧑‍💼 البروكر *',
    lblBrComm:    'عمولة البروكر',
    lblMktr:      '📢 مسوّق داخلي 1',
    lblMktrComm:  'عمولة المسوّق الداخلي 1',
    lblExt1:      '🌐 مسوّق خارجي',
    lblExt1Comm:  'عمولة المسوّق الخارجي',
    lblExt2:      '📢 مسوّق داخلي 2',
    lblExt2Comm:  'عمولة المسوّق الداخلي 2',
    lblRef:       '🔗 إحالة (Referral) — رقم حساب المُحيل',
    lblRefComm:   'عمولة الإحالة',
    lblDep:       'إيداع فتح الحساب',
    lblMon:       'الإيداع الشهري المتوقع',
    lblNotes:     'ملاحظات',
    phNotes:      'ملاحظات اختيارية',
    phMonth:      'اختر الشهر والسنة...',
    optSelect:    '— اختر —',
    optBranch:    '— اختر الفرع —',
    optBroker:    '— اختر البروكر —',
    optNone:      '— لا يوجد —',
    optNew:       'New — جديد',
    optSub:       'Sub — فرعي',
    errRequired:  '⚠️ يرجى ملء رقم الحساب والشهر والبروكر على الأقل',
    errParent:    '⚠️ يرجى إدخال رقم حساب العميل الأساسي (Parent AC) عند اختيار حساب فرعي',
    tbTitle:      'إنشاء كرت عمولة جديد',
  },
  en: {
    pageTitle:    '➕ New Commission Card',
    btnBack:      '← Back',
    btnSave:      '💾 Save Card',
    btnCancel:    'Cancel',
    sec1:         'Basic Account Information',
    sec2:         'Broker & Marketers (from employees list)',
    sec3:         'Deposits & Commissions',
    lblAc:        'Account Number (AC No.) *',
    lblMonth:     'Month *',
    lblType:      'Account Type',
    lblStatus:    'Account Status',
    lblBranch:    'Branch',
    lblTrading:   'Trading Type',
    lblKind:      'New or Sub',
    lblAcq:       '👤 Acquisition Type',
    acqProspected:'Prospected', acqProspectedSub:'The marketer actively brought them in',
    acqWalkin:    'Visitor',     acqWalkinSub:    'Came on their own — the marketer only received them',
    lblCcMgr:     '📞 CC Manager Commission',
    ccMgrHint:    'Counts under the CC cap ($2/lot)',
    pageTitleCc:  '➕ New Card for the Call-Center Branch',
    lblParent:    '🔗 Parent Account Number (Parent AC) *',
    phParent:     'Enter parent account number...',
    phRefAcc:     'Account number',
    phRefName:    'Referrer name',
    hintParent:   '⚠️ This field is required for Sub accounts',
    lblBroker:    '🧑‍💼 Broker *',
    lblBrComm:    'Broker Commission',
    lblMktr:      '📢 Internal Marketer 1',
    lblMktrComm:  'Internal Marketer 1 Commission',
    lblExt1:      '🌐 External Marketer',
    lblExt1Comm:  'External Marketer Commission',
    lblExt2:      '📢 Internal Marketer 2',
    lblExt2Comm:  'Internal Marketer 2 Commission',
    lblRef:       '🔗 Referral — Referrer Account Number',
    lblRefComm:   'Referral Commission',
    lblDep:       'Opening Deposit',
    lblMon:       'Expected Monthly Deposit',
    lblNotes:     'Notes',
    phNotes:      'Optional notes',
    phMonth:      'Select month and year...',
    optSelect:    '— Select —',
    optBranch:    '— Select branch —',
    optBroker:    '— Select broker —',
    optNone:      '— None —',
    optNew:       'New',
    optSub:       'Sub',
    errRequired:  '⚠️ Please fill in account number, month and broker at minimum',
    errParent:    '⚠️ Please enter the parent account number for Sub accounts',
    tbTitle:      'Create New Commission Card',
  }
};

function crtL()    { return (typeof curLang !== 'undefined' ? curLang : localStorage.getItem('wg_lang')) || 'ar'; }
function crt(key)  { const l = crtL(); return CRT[l]?.[key] ?? CRT.ar[key] ?? key; }

function crtApplyLang() {
  const idMap = {
    'crt-page-title': 'pageTitle',
    'crt-btn-back':   'btnBack',
    'crt-btn-save':   'btnSave',
    'crt-btn-cancel': 'btnCancel',
    'crt-sec1-title': 'sec1',
    'crt-sec2-title': 'sec2',
    'crt-sec3-title': 'sec3',
    'crt-lbl-ac':     'lblAc',
    'crt-lbl-month':  'lblMonth',
    'crt-lbl-type':   'lblType',
    'crt-lbl-status': 'lblStatus',
    'crt-lbl-branch': 'lblBranch',
    'crt-lbl-trading':'lblTrading',
    'crt-lbl-kind':   'lblKind',
    'crt-lbl-acq':    'lblAcq',
    'crt-lbl-acq-p':  'acqProspected', 'crt-lbl-acq-p-sub':'acqProspectedSub',
    'crt-lbl-acq-w':  'acqWalkin',     'crt-lbl-acq-w-sub':'acqWalkinSub',
    'crt-lbl-ccmgr':  'lblCcMgr', 'crt-ccmgr-hint':'ccMgrHint',
    'crt-lbl-parent': 'lblParent',
    'crt-parent-hint':'hintParent',
    'crt-lbl-broker': 'lblBroker',
    'crt-lbl-broker-comm':'lblBrComm',
    'crt-lbl-mktr':   'lblMktr',
    'crt-lbl-mktr-comm':'lblMktrComm',
    'crt-lbl-ext1':   'lblExt1',
    'crt-lbl-ext1-comm':'lblExt1Comm',
    'crt-lbl-ext2':   'lblExt2',
    'crt-lbl-ext2-comm':'lblExt2Comm',
    'crt-lbl-ref':    'lblRef',
    'crt-lbl-ref-comm':'lblRefComm',
    'crt-lbl-dep':    'lblDep',
    'crt-lbl-mon':    'lblMon',
    'crt-lbl-notes':  'lblNotes',
  };
  Object.entries(idMap).forEach(([id, key]) => {
    const el = document.getElementById(id);
    if (el) el.textContent = crt(key);
  });

  // Placeholders
  const phMap = {
    'f-month':         'phMonth',
    'f-parent-ac':     'phParent',
    'f-notes':         'phNotes',
    'f-referral-acc':  'phRefAcc',
    'f-referral-name': 'phRefName',
  };
  Object.entries(phMap).forEach(([id, key]) => {
    const el = document.getElementById(id);
    if (el) el.placeholder = crt(key);
  });

  // Select first options
  ['crt-opt-select1','crt-opt-select2','crt-opt-select3'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.textContent = crt('optSelect');
  });
  const optBrokerEl = document.getElementById('crt-opt-broker');
  if (optBrokerEl) optBrokerEl.textContent = crt('optBroker');
  ['crt-opt-none1','crt-opt-none2','crt-opt-none3'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.textContent = crt('optNone');
  });
  const optNew = document.getElementById('crt-opt-new');
  const optSub = document.getElementById('crt-opt-sub');
  if (optNew) optNew.textContent = crt('optNew');
  if (optSub) optSub.textContent = crt('optSub');

  // Branch first option
  const bSel = document.getElementById('f-branch');
  if (bSel && bSel.tagName === 'SELECT' && bSel.options[0] && bSel.options[0].value === '') {
    bSel.options[0].textContent = crt('optBranch');
  }

  // Topbar page title
  const tbTitle = document.querySelector('.tb-title');
  if (tbTitle) tbTitle.textContent = crt('tbTitle');

  // Re-render month picker (to switch month names language)
  mpRender();
}

// Hook into global applyLang
const _crtOrigApplyLang = window.applyLang;
window.applyLang = function(lang) {
  if (_crtOrigApplyLang) _crtOrigApplyLang(lang);
  crtApplyLang();
};

// ══ Month / Year Picker ═══════════════════════════════════════
const MP_MONTHS_EN = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const MP_MONTHS_AR = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];
const MP_MONTHS_EN_FULL = ['January','February','March','April','May','June','July','August','September','October','November','December'];

let mpYear     = new Date().getFullYear();
let mpSelected = null; // { year, month (0-based) }

function mpRender() {
  document.getElementById('mp-year-lbl').textContent = mpYear;
  const isEn  = crtL() === 'en';
  const labels = isEn ? MP_MONTHS_EN : MP_MONTHS_AR;
  const now  = new Date();
  const grid = document.getElementById('mp-grid');
  if (!grid) return;
  grid.innerHTML = labels.map((m, i) => {
    const isSelected = mpSelected && mpSelected.year === mpYear && mpSelected.month === i;
    const isToday    = now.getFullYear() === mpYear && now.getMonth() === i;
    return `<button type="button" class="mp-month${isSelected ? ' mp-selected' : ''}${isToday && !isSelected ? ' mp-today' : ''}"
      onclick="mpSelect(${i})">${m}</button>`;
  }).join('');
}

function mpToggle(e) {
  e.stopPropagation();
  const popup = document.getElementById('mp-popup');
  if (popup.style.display === 'none') {
    if (mpSelected) mpYear = mpSelected.year;
    else mpYear = new Date().getFullYear();
    mpRender();
    popup.style.display = 'block';
  } else {
    popup.style.display = 'none';
  }
}

function mpShiftYear(delta) {
  mpYear += delta;
  mpRender();
}

function mpSelect(monthIdx) {
  mpSelected = { year: mpYear, month: monthIdx };
  const isEn = crtL() === 'en';
  // Display: use current language month name
  const displayVal = (isEn ? MP_MONTHS_EN_FULL[monthIdx] : MP_MONTHS_AR[monthIdx]) + ' ' + mpYear;
  // Store: always English short for backend
  const storeVal   = MP_MONTHS_EN[monthIdx] + ' ' + mpYear;
  document.getElementById('f-month').value        = displayVal;
  document.getElementById('f-month').dataset.raw  = storeVal;
  document.getElementById('mp-popup').style.display = 'none';
}

// Close picker on outside click
document.addEventListener('click', function(e) {
  const wrap = document.getElementById('mp-wrap');
  if (wrap && !wrap.contains(e.target)) {
    const popup = document.getElementById('mp-popup');
    if (popup) popup.style.display = 'none';
  }
});
// ══ end picker ════════════════════════════════════════════════

// ── Acquisition radio: highlight the chosen card visually ─────
function onAcqChange() {
  document.querySelectorAll('.acq-opt').forEach(function(lbl){
    var r = lbl.querySelector('input[type="radio"]');
    if (!r) return;
    if (r.checked) {
      lbl.style.borderColor = r.value === 'walk_in' ? '#c2761a' : 'var(--pri)';
      lbl.style.background  = r.value === 'walk_in' ? 'rgba(245,166,35,.09)' : 'rgba(26,173,186,.08)';
      lbl.style.boxShadow   = '0 0 0 3px ' + (r.value === 'walk_in' ? 'rgba(245,166,35,.18)' : 'rgba(26,173,186,.18)');
    } else {
      lbl.style.borderColor = 'var(--brd2)';
      lbl.style.background  = 'var(--bg3)';
      lbl.style.boxShadow   = '';
    }
  });
}
// Apply the initial highlight on page load.
setTimeout(onAcqChange, 0);

// ── Kind change: show/hide parent account field ───────────────
function onKindChange() {
  const isSub = document.getElementById('f-kind').value === 'sub';
  const row   = document.getElementById('parent-ac-row');
  const inp   = document.getElementById('f-parent-ac');
  if (isSub) {
    row.classList.add('show');
    inp.required = true;
  } else {
    row.classList.remove('show');
    inp.required = false;
    inp.value = '';
  }
}

// ── Commission field enablers. "Self" (or empty) = no person → commission is forced to 0. ──
function _realPerson(v){ return v && v !== 'self'; }
function onBrokerChange() {
  const real = _realPerson(document.getElementById('f-broker').value);
  const inp = document.getElementById('f-broker-comm');
  inp.disabled = !real;
  if (!real) inp.value = '0';
  // No auto-restore — the user must type the commission themselves to prevent
  // accidental saves with an unverified default. Field starts at 0 by design.
}
function onMktrChange() {
  const real = _realPerson(document.getElementById('f-marketer').value);
  const inp = document.getElementById('f-marketer-comm');
  inp.disabled = !real;
  if (!real) inp.value = '0';
}
function onExt1Change() {
  const real = _realPerson(document.getElementById('f-ext1').value);
  const inp = document.getElementById('f-ext1-comm');
  inp.disabled = !real;
  if (!real) inp.value = '0';
}
function onExt2Change() {
  const real = _realPerson(document.getElementById('f-ext2').value);
  const inp = document.getElementById('f-ext2-comm');
  inp.disabled = !real;
  if (!real) inp.value = '0';
}

// ── Referral account: enable commission + live existence check ──
let _refLookupT = null;
window._refMap = window._refMap || {};   // referral account → referrer name
// Load known referrers once → datalist + instant-name map.
(async function loadReferrerNames(){
  try{
    const r = await api('GET','/cards/referrer-names');
    if(r && r.success){
      var dl = document.getElementById('ref-datalist');
      (r.data||[]).forEach(function(x){
        window._refMap[String(x.account)] = x.name || '';
        if(dl){ var o=document.createElement('option'); o.value=x.account; o.textContent=x.name||''; dl.appendChild(o); }
      });
    }
  }catch(e){}
})();
function _refSetName(nm){ var el=document.getElementById('f-referral-name'); if(el && !el.value.trim()) el.value = nm || ''; }
function _refShowName(acc, msg, en){
  var nm = window._refMap[acc];
  if(nm){ msg.style.color='var(--gr)'; msg.innerHTML = '✓ '+(en?'Referrer':'المحيل')+': <b>'+nm+'</b>'; _refSetName(nm); return true; }
  return false;
}
function onReferralChange() {
  const acc  = (document.getElementById('f-referral-acc').value || '').trim();
  const comm = document.getElementById('f-referral-comm');
  const msg  = document.getElementById('f-referral-msg');
  const en   = (typeof curLang !== 'undefined' && curLang === 'en');
  comm.disabled = !acc;
  if (!acc) { comm.value = '0'; msg.textContent = ''; return; }
  if (_refShowName(acc, msg, en)) return;   // instant from known referrers
  msg.style.color = 'var(--mu)';
  msg.textContent = en ? 'Checking…' : 'جارٍ التحقق…';
  clearTimeout(_refLookupT);
  _refLookupT = setTimeout(async () => {
    const r = await api('GET', '/cards/account-name?account=' + encodeURIComponent(acc));
    if (r && r.name) {
      window._refMap[acc] = r.name;
      msg.style.color = 'var(--gr)';
      msg.innerHTML = '✓ '+(en?'Referrer':'المحيل')+': <b>'+r.name+'</b>';
      _refSetName(r.name);
    } else {
      msg.style.color = 'var(--or)';
      msg.innerHTML = en ? '✍️ New referrer — type the name on the right to save it'
                         : '✍️ مُحيل جديد — اكتب الاسم في الخانة المجاورة ليُحفظ تلقائيًا';
    }
  }, 400);
}

// ── Load dropdowns ────────────────────────────────────────────
async function loadFormOptions() {
  const [settings, employees, branches] = await Promise.all([
    api('GET', '/settings'),
    api('GET', '/employees?status=approved&slim=1&all_branches=1&recent=1'),
    api('GET', '/branches'),
  ]);

  // Settings lookups
  if (settings.success) {
    const fill = (selId, items, firstOptId) => {
      const sel = document.getElementById(selId);
      if (!sel) return;
      // Keep first option (the "select" placeholder)
      const firstOpt = sel.options[0];
      sel.innerHTML = '';
      if (firstOpt) sel.appendChild(firstOpt);
      items?.forEach(t => {
        const o = document.createElement('option');
        o.value = t.id;
        o.textContent = (t.name_en || '') + (t.name_ar ? ' / ' + t.name_ar : '');
        sel.appendChild(o);
      });
    };
    fill('f-type',    settings.data.account_types);
    fill('f-trading', settings.data.trading_types);
  }

  // Employees — grouped so the current user's branch appears FIRST (fast picking),
  // then the rest of the employees underneath. Branch managers always see their own
  // branch at the top; Finance Admin sees all branches but their own (if any) first.
  if (employees.success) {
    const MY_BR = (window.CURRENT_USER && window.CURRENT_USER.branch_id)
                   ? Number(window.CURRENT_USER.branch_id) : null;
    const roleIcon = r => r === 'external' ? ' 🌐' : r === 'marketing' ? ' 📢' : ' 🏦';
    const makeOpt = e => {
      const o = document.createElement('option');
      o.value = e.id;
      const br = e.branch && (e.branch.name_ar || e.branch.name_en);
      o.textContent = e.name + (br ? ' — ' + br : '') + roleIcon(e.role);
      return o;
    };

    // Split employees into "my branch" + "others"
    const mine  = [];
    const other = [];
    employees.data.forEach(e => {
      if (MY_BR && e.branch && Number(e.branch.id) === MY_BR) mine.push(e);
      else other.push(e);
    });
    mine.sort((a,b)  => (a.name || '').localeCompare(b.name || '', 'ar'));
    other.sort((a,b) => (a.name || '').localeCompare(b.name || '', 'ar'));

    ['f-broker','f-marketer','f-ext1','f-ext2'].forEach(id => {
      const sel = document.getElementById(id);
      if (!sel) return;
      // Keep first option (the "select"/"none" placeholder)
      const firstOpt = sel.options[0];
      sel.innerHTML = '';
      if (firstOpt) sel.appendChild(firstOpt);

      // "Self" — the account has no broker/marketer (direct / self-sourced).
      const so = document.createElement('option');
      so.value = 'self';
      so.textContent = '👤 Self';
      sel.appendChild(so);

      // ── My branch group (shown first) ──
      if (mine.length) {
        const g1 = document.createElement('optgroup');
        g1.label = '⭐ ' + ((CURRENT_USER && CURRENT_USER.branch && (CURRENT_USER.branch.name_ar || CURRENT_USER.branch.name_en)) || 'فرعي');
        mine.forEach(e => g1.appendChild(makeOpt(e)));
        sel.appendChild(g1);
      }
      // ── Other branches ──
      if (other.length) {
        const g2 = document.createElement('optgroup');
        g2.label = mine.length ? '— باقي الفروع —' : '— كل الموظفين —';
        other.forEach(e => g2.appendChild(makeOpt(e)));
        sel.appendChild(g2);
      }
    });
  }

  // Branches (FA only — scoped users have hidden input)
  if (branches.success) {
    const bSel = document.getElementById('f-branch');
    if (bSel && bSel.tagName === 'SELECT') {
      bSel.innerHTML = `<option value="">${crt('optBranch')}</option>`;
      branches.data.forEach(b => {
        const o = document.createElement('option');
        o.value = b.id;
        o.textContent = b.name_ar + (b.name_en ? ' / ' + b.name_en : '');
        bSel.appendChild(o);
      });
    }
    // CC-own mode: force-select the CC branch into the (hidden) f-branch select
    // so the payload still carries a valid branch_id even though the user never
    // saw the picker.
    autoPickCcBranch(branches.data);
  }

  // After data loaded, apply current language
  crtApplyLang();
}

// ── Submit ────────────────────────────────────────────────────
async function submitCard() {
  // The form is submitted via JS (payload built below), NOT via a native submit,
  // so the browser never fires HTML5 validation on its own. Trigger it manually
  // via reportValidity() — this honours every min/max/step/pattern on every
  // input in #card-form in one call. On the first invalid field the browser
  // focuses it and shows its own inline bubble; we just bail out.
  const form = document.getElementById('card-form');
  if (form && typeof form.reportValidity === 'function' && !form.reportValidity()) return;

  const ac         = document.getElementById('f-ac').value.trim();
  const monthEl    = document.getElementById('f-month');
  const month      = monthEl.dataset.raw || monthEl.value;   // prefer English stored value
  const monthDisp  = monthEl.value;
  const broker     = document.getElementById('f-broker').value;

  const kind     = document.getElementById('f-kind').value;
  const parentAc = document.getElementById('f-parent-ac').value.trim();

  if (!ac || !monthDisp || !broker) {
    showAlert('err', crt('errRequired'));
    return;
  }
  if (kind === 'sub' && !parentAc) {
    showAlert('err', crt('errParent'));
    document.getElementById('f-parent-ac').focus();
    return;
  }

  // Derive month_date from "MMM YYYY"
  const monthMap = {Jan:1,Feb:2,Mar:3,Apr:4,May:5,Jun:6,Jul:7,Aug:8,Sep:9,Oct:10,Nov:11,Dec:12};
  const parts    = month.split(' ');
  const mm       = String(monthMap[parts[0]] ?? 1).padStart(2,'0');
  const yyyy     = parts[1] ?? new Date().getFullYear();
  const monthDate = `${yyyy}-${mm}-01`;

  const mktrVal = document.getElementById('f-marketer').value;
  const mktrId = (mktrVal && mktrVal !== 'self') ? (parseInt(mktrVal) || null) : null;
  const ext1Id = parseInt(document.getElementById('f-ext1').value)     || null;
  const ext2Id = parseInt(document.getElementById('f-ext2').value)     || null;

  const payload = {
    account_number:      ac,
    month,
    month_date:          monthDate,
    branch_id:           parseInt(document.getElementById('f-branch').value) || null,
    account_type_id:     parseInt(document.getElementById('f-type').value)   || null,
    account_status_id:   null,
    trading_type_id:     parseInt(document.getElementById('f-trading').value)|| null,
    account_kind:        kind,
    acquisition_type:    (document.querySelector('input[name="acquisition_type"]:checked')?.value) || 'prospected',
    parent_account_number: kind === 'sub' ? parentAc : null,
    broker_id:           (broker && broker !== 'self') ? (parseInt(broker) || null) : null,
    broker_commission:   parseFloat(document.getElementById('f-broker-comm').value) || 0,
    marketer_id:         mktrId,
    marketer_commission: mktrId ? (parseFloat(document.getElementById('f-marketer-comm').value) || 0) : 0,
    ext_marketer1_id:    ext1Id,
    ext_commission1:     ext1Id ? (parseFloat(document.getElementById('f-ext1-comm').value) || 0) : 0,
    ext_marketer2_id:    ext2Id,
    ext_commission2:     ext2Id ? (parseFloat(document.getElementById('f-ext2-comm').value) || 0) : 0,
    referral_account:    (document.getElementById('f-referral-acc').value || '').trim() || null,
    referral_name:       (document.getElementById('f-referral-name').value || '').trim() || null,
    referral_commission: (document.getElementById('f-referral-acc').value || '').trim() ? (parseFloat(document.getElementById('f-referral-comm').value) || 0) : 0,
    forex_commission:    parseFloat(document.getElementById('f-forex').value)   || 0,
    futures_commission:  parseFloat(document.getElementById('f-futures').value) || 0,
    initial_deposit:     parseFloat(document.getElementById('f-dep').value)  || 0,
    monthly_deposit:     parseFloat(document.getElementById('f-mon').value)  || 0,
    notes:               document.getElementById('f-notes').value.trim() || null,
  };

  // CC-branch own-card mode: tag the card as CC (cc_branch_id = the same branch)
  // and include the CC manager commission. No cc_agent and no cc_status — this is
  // a direct account opened at the CC branch, not a phone lead.
  if (isCcOwnMode()) {
    payload.cc_branch_id          = payload.branch_id;
    payload.cc_manager_commission = parseFloat(document.getElementById('f-cc-mgr-comm').value) || 0;
    // Marketer-2 slot hidden in this mode — make sure nothing leaks into the payload.
    payload.ext_marketer2_id = null;
    payload.ext_commission2  = 0;
  }

  const r = await api('POST', '/cards', payload);
  if (r.success) {
    showAlert('ok', '✅ ' + r.message);
    document.getElementById('f-ac').value   = '';
    document.getElementById('f-dep').value  = '0';
    document.getElementById('f-mon').value  = '0';
    document.getElementById('f-notes').value = '';
    window.scrollTo(0, 0);
  } else {
    const errs = r.errors ? Object.values(r.errors).flat().join(' | ') : r.message;
    showAlert('err', '❌ ' + errs);
  }
}

function showAlert(type, msg) {
  const errEl = document.getElementById('alert-err');
  const okEl  = document.getElementById('alert-ok');
  errEl.classList.remove('show'); okEl.classList.remove('show');
  if (type === 'err') { errEl.textContent = msg; errEl.classList.add('show'); }
  else                { okEl.textContent  = msg; okEl.classList.add('show'); }
  window.scrollTo(0, 0);
}

// ── CC-branch own-card mode ─────────────────────────────────
// Reached via /cards/create?cc=1 from the Call-Center screen's "➕ Card for
// CC branch" button. This is the CC branch manager opening a REGULAR commission
// card for their own branch — no CC lead workflow, no target branch, but:
//   • The marketer-2 row is hidden (not applicable to CC-branch cards).
//   • A "CC Manager Commission" row is shown.
//   • The payload adds cc_branch_id (= the branch itself) + cc_manager_commission
//     so the card correctly groups as CC in reports and counts toward the CC cap.
function isCcOwnMode(){
  try { return new URLSearchParams(location.search).get('cc') === '1'; }
  catch(e){ return false; }
}
function applyCcOwnMode(){
  if (!isCcOwnMode()) return;
  // Mark the whole form so our cc-mode CSS kicks in (tightens spacing,
  // lets Trading Type span the row where Branch is hidden, formats the
  // CC-manager commission panel).
  var cf = document.getElementById('card-form'); if (cf) cf.classList.add('cc-mode');
  // hide marketer-2 fields (don't apply to direct CC-branch cards)
  var mk2 = document.getElementById('crt-row-mk2'); if (mk2) mk2.style.display = 'none';
  var mk2v = document.getElementById('f-ext2'); if (mk2v) mk2v.value = '';
  var mk2c = document.getElementById('f-ext2-comm'); if (mk2c) mk2c.value = 0;
  // show CC manager commission row
  var cmgr = document.getElementById('crt-row-ccmgr'); if (cmgr) cmgr.style.display = '';
  // ── Hide the Branch picker — the branch is implicitly the CC branch, so making
  //    the user pick it is both noise and a risk (they might target a non-CC branch).
  //    For Finance Admin the branch selector lives in #crt-branch-grp; hide it there.
  //    For branch managers it's already hidden (only a hidden input exists).
  //    The hidden input (#f-branch) is the single source of truth for the payload;
  //    autoPickCcBranch() fills it once the /branches list arrives.
  var bgrp = document.getElementById('crt-branch-grp'); if (bgrp) bgrp.style.display = 'none';
  // Collapse the empty filler cell in the scoped-user trading row so Trading Type
  // doesn't sit next to a blank half-column. (FA path uses the branch-grp sibling
  // rule in CSS; this is the scoped-user path.)
  var tfill = document.getElementById('crt-trading-filler'); if (tfill) tfill.style.display = 'none';
  // repaint page title to the CC-own variant
  var pt = document.getElementById('crt-page-title');
  if (pt) pt.textContent = crt('pageTitleCc');
  var tb = document.querySelector('.tb-title'); if (tb) tb.textContent = crt('pageTitleCc');
}

// Called from loadFormOptions() after the /branches response arrives. In CC-own
// mode it force-selects the first is_call_center branch into #f-branch so the
// hidden-from-view selector still carries a valid value on save.
function autoPickCcBranch(branches){
  if (!isCcOwnMode() || !branches || !branches.length) return;
  var bSel = document.getElementById('f-branch'); if (!bSel) return;
  // Branch managers: input is a <input type=hidden> with their own branch_id already set — leave it.
  if (bSel.tagName !== 'SELECT') return;
  // FA: pick the first CC-flagged branch, or (fallback) the current user's branch, or the first one.
  var cc = branches.find(function(b){ return b.is_call_center; });
  if (!cc && window.CURRENT_USER && CURRENT_USER.branch_id) {
    cc = branches.find(function(b){ return Number(b.id) === Number(CURRENT_USER.branch_id); });
  }
  if (!cc) cc = branches[0];
  bSel.value = String(cc.id);
}

// ── Init ──────────────────────────────────────────────────────
crtApplyLang();
applyCcOwnMode();
loadFormOptions();
</script>
@endpush
