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
            {{-- 2.4d: data-money → thousand-separator formatting via app-core.js helpers. --}}
            <input type="text" id="f-dep" class="form-control" value="0" inputmode="decimal" data-money="1" onfocus="this.select()">
          </div>
          <div class="form-group">
            <label class="form-label" id="crt-lbl-mon">الإيداع الشهري المتوقع</label>
            {{-- 2.4d: data-money → thousand-separator formatting via app-core.js helpers. --}}
            <input type="text" id="f-mon" class="form-control" value="0" inputmode="decimal" data-money="1" onfocus="this.select()">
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
{{-- Page JS extracted to /js/page-cards-create.js (2.4b). The reportValidity
     gate + submitCard() + all 11 handlers moved verbatim. The HTML attribute
     fixups (focus-select, step, max on commission/deposit inputs) live in
     the template above — never were in the script, so this extract didnt
     touch them. Baseline attribute counts preserved. --}}
<script src="{{ asset('js/page-cards-create.js') }}?v={{ @filemtime(base_path('js/page-cards-create.js')) ?: 0 }}"></script>
@endpush
