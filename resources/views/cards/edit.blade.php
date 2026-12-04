@extends('layouts.app')
@section('title','Edit Account')
@section('page-title','Edit Account')
@section('content')
<div style="display:block;min-height:calc(100vh - 120px);background:var(--card-bg);border:1px solid var(--card-brd);border-radius:16px;overflow:hidden;">
@include('cards._nav', ['active' => 'edit'])
<div style="flex:1;overflow-y:auto;padding:24px;min-width:0">

<div class="panel" style="max-width:860px;margin-bottom:14px">
  <div class="panel-header">
    <div class="panel-title" id="edt-title-search">🔍 البحث عن الحساب</div>
    <a href="{{ route('cards.index') }}" class="btn btn-ghost btn-sm" id="edt-btn-back">← رجوع</a>
  </div>
  <div class="panel-body">
    <div class="form-row">
      <div class="form-group">
        <label class="form-label" id="edt-lbl-search">رقم الحساب أو اسم البروكر</label>
        <input type="search" id="ec-search" name="ec_nofill" autocomplete="off" data-lpignore="true" data-form-type="other" readonly onfocus="this.removeAttribute('readonly')" class="form-control" placeholder="ابحث هنا..." oninput="ecSearch(this.value)">
      </div>
      <div class="form-group">
        <label class="form-label" id="edt-lbl-pick">اختر الحساب من النتائج</label>
        <select id="ec-sel" class="form-control" onchange="ecLoad(this.value)">
          <option value="" id="edt-opt-pick">— اختر حساباً —</option>
        </select>
      </div>
    </div>
  </div>
</div>

<div id="ec-panel" class="panel" style="max-width:860px;display:none">
  <div class="panel-header">
    <div>
      <div class="panel-title" id="ec-title">—</div>
      <div style="font-size:11px;color:var(--mu);margin-top:3px" id="ec-sub"></div>
    </div>
    <span id="ec-status-badge"></span>
  </div>
  <div class="panel-body">
    <div id="ec-alert-err" class="alert alert-error"></div>
    <div id="ec-alert-ok"  class="alert alert-success"></div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label" id="edt-lbl-broker">البروكر</label>
        <select id="ec-broker" class="form-control" onchange="ecSyncComm('ec-broker','ec-bc',4)"></select>
      </div>
      <div class="form-group">
        <label class="form-label" id="edt-lbl-bcomm">عمولة البروكر</label>
        <input type="number" id="ec-bc" class="form-control" step="0.5" min="0" max="100" inputmode="decimal" onfocus="this.select()">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label" id="edt-lbl-mktr">المسوّق الداخلي 1</label>
        <select id="ec-marketer" class="form-control" onchange="ecSyncComm('ec-marketer','ec-mc')"></select>
      </div>
      <div class="form-group">
        <label class="form-label" id="edt-lbl-mcomm">عمولة المسوّق الداخلي 1</label>
        <input type="number" id="ec-mc" class="form-control" step="0.5" min="0" max="100" inputmode="decimal" onfocus="this.select()">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label" id="edt-lbl-ext2">المسوّق الداخلي 2</label>
        <select id="ec-ext2" class="form-control" onchange="ecSyncComm('ec-ext2','ec-ec2')"></select>
      </div>
      <div class="form-group">
        <label class="form-label" id="edt-lbl-ext2c">عمولة المسوّق الداخلي 2</label>
        <input type="number" id="ec-ec2" class="form-control" step="0.5" min="0" max="100" inputmode="decimal" onfocus="this.select()">
      </div>
    </div>
    <div class="form-row" style="background:rgba(123,104,238,.05);border:1px solid rgba(123,104,238,.15);border-radius:9px;padding:12px;margin-bottom:12px">
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label" id="edt-lbl-ext1">🌐 مسوّق خارجي</label>
        <select id="ec-ext1" class="form-control" onchange="ecSyncComm('ec-ext1','ec-ec1')"></select>
      </div>
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label" id="edt-lbl-ext1c">عمولة المسوّق الخارجي</label>
        <input type="number" id="ec-ec1" class="form-control" step="0.5" min="0" max="100" inputmode="decimal" onfocus="this.select()">
      </div>
    </div>
    <div class="form-row" style="background:rgba(245,168,40,.07);border:1px solid rgba(245,168,40,.25);border-radius:9px;padding:12px;margin-bottom:12px">
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label" id="edt-lbl-ref">🔗 إحالة (Referral) — رقم حساب المُحيل</label>
        <input type="text" id="ec-ref" class="form-control" placeholder="رقم حساب المحيل أو اختر من القائمة" inputmode="numeric" autocomplete="off" list="ec-ref-datalist" oninput="onEditReferral()">
        <datalist id="ec-ref-datalist"></datalist>
        <div id="ec-ref-msg" style="font-size:11px;margin-top:5px;min-height:14px"></div>
      </div>
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label" id="edt-lbl-refname">اسم المُحيل</label>
        <input type="text" id="ec-refname" class="form-control" placeholder="اكتب اسم المُحيل (يُحفظ ويظهر تلقائيًا لاحقًا)" autocomplete="off">
      </div>
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label" id="edt-lbl-refc">عمولة الإحالة</label>
        <input type="number" id="ec-refc" class="form-control" step="0.5" min="0" max="100" inputmode="decimal" onfocus="this.select()">
      </div>
    </div>
    <div class="form-row" style="background:rgba(58,157,181,.06);border:1px solid rgba(58,157,181,.22);border-radius:9px;padding:12px;margin-bottom:12px">
      <div class="form-group" style="margin-bottom:0">
        <label class="form-label" id="edt-lbl-kind">نوع الحساب</label>
        <select id="ec-kind" class="form-control" onchange="onKindChange()">
          <option value="new" id="edt-opt-knew">حساب أساسي (جديد)</option>
          <option value="sub" id="edt-opt-ksub">حساب فرعي — له حساب أساسي</option>
        </select>
      </div>
      <div class="form-group" id="ec-parent-wrap" style="margin-bottom:0;display:none">
        <label class="form-label" id="edt-lbl-parent">رقم الحساب الأساسي</label>
        <input type="text" id="ec-parent" class="form-control" placeholder="مثال: 700000" inputmode="numeric" autocomplete="off">
        <div id="ec-parent-msg" style="font-size:11px;margin-top:5px;min-height:14px"></div>
      </div>
    </div>
    {{-- 👤 Acquisition type — switch a card between "prospected" and "walk_in" (visitor) --}}
    <div class="form-row" style="background:rgba(245,166,35,.05);border:1px solid rgba(245,166,35,.22);border-radius:9px;padding:12px;margin-bottom:12px">
      <div class="form-group" style="flex:1;margin-bottom:0">
        <label class="form-label" id="edt-lbl-acq">👤 نوع استقطاب العميل / Acquisition Type</label>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
          <label class="ec-acq-opt" style="flex:1;min-width:220px;cursor:pointer;display:flex;align-items:center;gap:9px;padding:10px 13px;border-radius:10px;border:2px solid var(--brd2);background:var(--bg3)">
            <input type="radio" name="ec_acq" value="prospected" id="ec-acq-p" checked onchange="onEcAcqChange()" style="margin:0">
            <span style="font-size:19px">🎯</span>
            <span style="flex:1">
              <div style="font-size:12.5px;font-weight:800;color:var(--tx)" id="edt-lbl-acq-p">مُستقطَب</div>
              <div style="font-size:10.5px;color:var(--mu)" id="edt-lbl-acq-p-sub">جلبه المسوّق بجهده</div>
            </span>
          </label>
          <label class="ec-acq-opt" style="flex:1;min-width:220px;cursor:pointer;display:flex;align-items:center;gap:9px;padding:10px 13px;border-radius:10px;border:2px solid var(--brd2);background:var(--bg3)">
            <input type="radio" name="ec_acq" value="walk_in" id="ec-acq-w" onchange="onEcAcqChange()" style="margin:0">
            <span class="walkin-emoji" style="font-size:19px;display:inline-block">🚶</span>
            <span style="flex:1">
              <div style="font-size:12.5px;font-weight:800;color:#c2761a" id="edt-lbl-acq-w">زائر</div>
              <div style="font-size:10.5px;color:var(--mu)" id="edt-lbl-acq-w-sub">جاء من نفسه — المسوّق استقبله فقط</div>
            </span>
          </label>
        </div>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label" id="edt-lbl-dep">إيداع فتح الحساب</label>
        {{-- 2.4d: data-money → thousand-separator formatting via app-core.js helpers. --}}
        <input type="text" id="ec-dep" class="form-control" inputmode="decimal" data-money="1" onfocus="this.select()">
      </div>
      <div class="form-group">
        <label class="form-label" id="edt-lbl-mon">الإيداع الشهري المتوقع</label>
        {{-- 2.4d: data-money → thousand-separator formatting via app-core.js helpers. --}}
        <input type="text" id="ec-mon" class="form-control" inputmode="decimal" data-money="1" onfocus="this.select()">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label" id="edt-lbl-reason">⚠️ سبب التعديل (مطلوب)</label>
      <select id="ec-reason" class="form-control">
        <option value="" id="edt-opt-reason">— اختر السبب —</option>
        <option id="edt-r1">تصحيح بيانات</option>
        <option id="edt-r2">تعديل عمولة</option>
        <option id="edt-r3">تغيير بروكر</option>
        <option id="edt-r4">تغيير مسوّق</option>
        <option id="edt-r5">تحديث إيداع</option>
        <option id="edt-r6">تصحيح خطأ</option>
        <option id="edt-r7">قرار إداري</option>
        <option id="edt-r8">أخرى</option>
      </select>
    </div>
    <div class="form-group">
      <label class="form-label" id="edt-lbl-notes">ملاحظات التعديل</label>
      <textarea id="ec-notes" class="form-control" style="min-height:60px"></textarea>
    </div>
    <div id="ec-history" style="display:none">
      <div style="font-size:11px;font-weight:700;color:var(--or);margin-bottom:8px;text-transform:uppercase;letter-spacing:.4px" id="edt-hist-label">📋 سجل التعديلات السابقة</div>
      <div id="ec-hist-list"></div>
    </div>
  </div>
  <div class="panel-body" style="border-top:1px solid var(--brd1);display:flex;gap:10px">
    <button class="btn btn-warning btn-xl" onclick="saveEdit()" id="edt-btn-save">✏️ حفظ التعديلات</button>
    <a href="{{ route('cards.index') }}" class="btn btn-ghost btn-xl" id="edt-btn-cancel">إلغاء</a>
  </div>
</div>
</div>{{-- content panel --}}
</div>{{-- cards shell --}}

@endsection
@push('scripts')
{{-- Page JS extracted to /js/page-cards-edit.js (2.4b, final). The only Blade
     dependency in the original script — var _cid = {{ (int)$cardId }} —
     becomes a window.EC_CARD_ID inline bridge that the external file
     branches on at the bottom. --}}
<script>window.EC_CARD_ID = {{ (int)($cardId ?? 0) }};</script>
<script src="{{ asset('js/page-cards-edit.js') }}?v={{ @filemtime(base_path('js/page-cards-edit.js')) ?: 0 }}"></script>
@endpush
