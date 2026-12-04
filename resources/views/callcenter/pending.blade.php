@extends('layouts.app')
@section('title', 'CC Cards Inbox')
@section('page-title', 'CC Cards Inbox')

@section('content')
<style>
.cc-source-badge{display:inline-flex;align-items:center;gap:4px;background:linear-gradient(135deg,#7b68ee,#5f4fcf);color:#fff;font-size:10px;font-weight:700;padding:2px 9px;border-radius:20px;letter-spacing:.4px;vertical-align:middle}
.cc-chip{display:inline-block;padding:3px 10px;border-radius:12px;font-size:11px;font-weight:700}
.cc-chip.branch_pending{background:#cff4fc;color:#055160}
.cc-chip.accepted{background:#d1e7dd;color:#0a5c36}
.cc-row td:first-child{border-right:4px solid #7b68ee !important}
.cc-row{background:linear-gradient(90deg,rgba(123,104,238,.05),transparent 60%) !important}
.cc-row:hover{background:linear-gradient(90deg,rgba(123,104,238,.11),transparent 60%) !important}
.complete-form{background:var(--bg3);border-radius:12px;padding:16px;margin-top:8px;border:1px solid var(--brd1)}
.cc-limit-bar{height:6px;border-radius:3px;background:var(--brd2);margin-top:6px;overflow:hidden}
.cc-limit-fill{height:100%;border-radius:3px;transition:width .3s,background .3s}
.cc-notes-box{font-size:12px;color:var(--mu);background:rgba(123,104,238,.06);border:1px solid rgba(123,104,238,.2);border-radius:8px;padding:6px 10px;margin-top:6px;max-width:500px}
</style>

<div class="panel" style="max-width:1060px">
  <div class="panel-header">
    <div class="panel-title" id="pnd-panel-title">
      📩 كروت CC الواردة
      <span id="pending-count" style="background:#7b68ee;color:#fff;border-radius:20px;padding:2px 10px;font-size:12px;margin-right:8px">0</span>
    </div>
    <button class="btn btn-ghost btn-sm" id="pnd-refresh-btn" onclick="loadPending()">🔄 تحديث</button>
  </div>
  <div class="panel-body">
    <div id="alert-err" class="alert alert-error"></div>
    <div id="alert-ok"  class="alert alert-success"></div>

    <!-- Commission limit notice -->
    <div style="background:rgba(123,104,238,.07);border:1px solid rgba(123,104,238,.25);border-radius:10px;padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;gap:10px">
      <span style="font-size:20px">⚠️</span>
      <div id="pnd-limit-notice">
        <strong style="color:#7b68ee">حد عمولات كروت CC:</strong>
        <span style="font-size:13px"> عمولة البروكر + عمولة المسوّق لا يجب أن تتجاوز <strong>5$ / lot</strong></span>
        <span style="font-size:11px;color:var(--mu);display:block;margin-top:2px">سيتم رفض الحفظ إذا تجاوز مجموعهما 5$</span>
      </div>
    </div>

    <div id="pending-list"></div>
  </div>
</div>

{{-- ══ Completed / imported CC cards already with this branch (history) ══ --}}
<div class="panel" style="max-width:1060px;margin-top:18px;display:none" id="cc-completed-panel">
  <div class="panel-header">
    <div class="panel-title">
      <span id="pnd-cmp-title">✅ كروت مركز الاتصال المكتملة لفرعكم</span>
      <span id="completed-count" style="background:var(--gr);color:#fff;border-radius:20px;padding:2px 10px;font-size:12px;margin-right:8px">0</span>
    </div>
  </div>
  <div class="panel-body">
    <div id="completed-list"></div>
  </div>
</div>

{{-- ══ Reject Modal ══ --}}
<div class="modal-overlay" id="modal-reject" style="display:none">
  <div class="modal" style="max-width:480px">
    <div class="modal-header">
      <div class="modal-title" id="rj-modal-title">❌ رفض الكرت</div>
      <button class="modal-close" onclick="closeRejectModal()">✕</button>
    </div>
    <div class="modal-body">
      <div id="rj-err" class="alert alert-error"></div>
      <div class="form-group">
        <label class="form-label" id="rj-lbl-reason">سبب الرفض * <span style="font-size:11px;color:var(--mu)">(5 أحرف على الأقل)</span></label>
        <textarea id="rj-reason" class="form-control" rows="3" placeholder="اكتب سبب الرفض هنا..."></textarea>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" id="rj-btn-cancel" onclick="closeRejectModal()">إلغاء</button>
      <button class="btn btn-danger" id="rj-btn-confirm" onclick="confirmReject()">❌ تأكيد الرفض</button>
    </div>
  </div>
</div>

@endsection

@push('scripts')
{{-- Page JS extracted to /js/page-cc-pending.js (2.4b). The bilingual PND
     dictionary + the dynamically-built cf-* row HTML (incl. step="0.01"
     on deposits from the 2.3 fixup) all moved verbatim. --}}
<script src="{{ asset('js/page-cc-pending.js') }}?v={{ @filemtime(base_path('js/page-cc-pending.js')) ?: 0 }}"></script>
@endpush
