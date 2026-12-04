@extends('layouts.app')
@section('title','Modified Accounts')
@section('page-title','Modified Accounts')
@section('content')
<div style="display:block;min-height:calc(100vh - 120px);background:var(--card-bg);border:1px solid var(--card-brd);border-radius:16px;overflow:hidden;">
@include('cards._nav', ['active' => 'modified', 'tabs' => ['index', 'modified']])
<div style="flex:1;overflow-y:auto;padding:24px;min-width:0">

<div id="mod-info-bar" style="background:rgba(245,166,35,.08);border:1px solid rgba(245,166,35,.25);border-radius:11px;padding:11px 15px;margin-bottom:14px;font-size:12px;color:var(--or)">
  ✏️ <span id="mod-info-text">جميع الحسابات التي تم تعديلها — تظهر بتمييز <strong>أصفر</strong> في التقارير.</span>
</div>

<div class="panel">
  <div class="panel-header">
    <div class="panel-title"><span id="mod-panel-title">✏️ الحسابات المعدّلة</span> <span id="mod-count" style="font-size:11px;color:var(--mu)">{{ count($mods ?? []) }} <span id="mod-count-sfx">سجل</span></span></div>
    <div style="display:flex;gap:6px">
      <button class="btn btn-sm" style="background:rgba(34,201,122,.1);border:1px solid rgba(34,201,122,.25);color:var(--gr)" onclick="exportModExcel()">📗 Excel</button>
    </div>
  </div>
  {{-- Filters (all client-side over the rendered rows) --}}
  @php $mfSel = 'font-size:12.5px;font-weight:700;padding:7px 11px;border-radius:9px;border:1px solid var(--brd2);background:var(--inp-bg);color:var(--tx);cursor:pointer'; @endphp
  <div style="padding:10px 16px;border-bottom:1px solid var(--brd1);display:flex;gap:8px;align-items:center;background:var(--bg4);flex-wrap:wrap">
    <select id="mf-branch" onchange="applyModFilters()" style="{{ $mfSel }}"><option value="" id="mf-opt-br">🏢 كل الفروع</option></select>
    <select id="mf-month"  onchange="applyModFilters()" style="{{ $mfSel }}"><option value="" id="mf-opt-mo">📅 كل أشهر التعديل</option></select>
    <select id="mf-reason" onchange="applyModFilters()" style="{{ $mfSel }}"><option value="" id="mf-opt-re">📝 كل الأسباب</option></select>
    <span style="font-size:15px;opacity:.5">🔍</span>
    <input type="search" id="mod-search" autocomplete="off" data-lpignore="true" readonly onfocus="this.removeAttribute('readonly')" class="form-control" style="flex:1;min-width:140px;font-size:14px;background:none;border:none;outline:none;padding:6px 4px" placeholder="بحث برقم الحساب..." oninput="applyModFilters()">
    <button id="mod-clear-btn" onclick="clearModFilters()" style="font-size:11.5px;font-weight:700;padding:7px 11px;border-radius:9px;border:1px solid rgba(239,68,68,.3);background:rgba(239,68,68,.08);color:#ef4444;cursor:pointer">✕ مسح</button>
    <span id="mod-result-count" style="font-size:12px;color:var(--mu);white-space:nowrap"></span>
  </div>
  <div class="table-scroll">
    <table class="data-table">
      {{-- 2.4d: the header row is populated by KhFilter (see push script
           below). Static <th>s remain for progressive-enhancement so the
           table reads sensibly even if JS fails, with the id attributes
           kept so modApplyLang's label updates continue to work on first
           paint. KhFilter re-draws this row with sort/filter chevrons on
           every render. --}}
      <thead>
        <tr id="mod-head-tr">
          <th id="mod-th-br">الفرع</th>
          <th id="mod-th-mo">شهر التعديل</th>
          <th id="mod-th-ac">رقم الحساب</th>
          <th id="mod-th-om">شهر فتح الحساب</th>
          <th id="mod-th-bf">بيانات ما قبل التعديل</th>
          <th id="mod-th-rs">سبب التعديل</th>
          <th id="mod-th-af">بيانات ما بعد التعديل</th>
        </tr>
      </thead>
      <tbody id="mod-tbody">
        @php
          $sideHtml = function($lines){
            if(empty($lines)) return '<span style="color:var(--mu)">—</span>';
            $out='';
            foreach($lines as $ln){
              $c = $ln['changed'] ? 'color:#e05050;font-weight:800' : 'color:var(--tx)';
              $out.='<div style="font-size:11.5px;line-height:1.7"><span style="color:var(--mu)">'.e($ln['lbl']).':</span> <span style="'.$c.'">'.e($ln['val']).'</span></div>';
            }
            return $out;
          };
        @endphp
        @forelse(($mods ?? []) as $m)
          {{-- 2.4d: data-ac, data-om added so the per-column KhFilter can
               sort/filter on account number + opening month without having
               to parse the inner HTML. --}}
          <tr class="row-modified mod-row"
              data-branch="{{ $m->branch_ar ?: ($m->branch_en ?: '') }}"
              data-month="{{ $m->mod_month }}"
              data-ac="{{ $m->account_number ?: '' }}"
              data-om="{{ $m->month ?: '' }}"
              data-reason="{{ $m->reason ?: '' }}"
              data-s="{{ strtolower(($m->account_number ?? '').' '.(($m->branch_ar ?? '')).' '.($m->reason ?? '')) }}">
            <td><span class="rc-pill" style="white-space:nowrap">🏢 {{ $m->branch_ar ?: ($m->branch_en ?: '—') }}</span></td>
            <td style="color:var(--or);font-weight:700;white-space:nowrap">{{ $m->mod_month }}</td>
            <td><span class="ac-num">{{ $m->account_number ?: '—' }}</span></td>
            <td style="color:var(--mu);white-space:nowrap">{{ $m->month ?: '—' }}</td>
            <td style="min-width:200px">{!! $sideHtml($m->before) !!}</td>
            <td style="color:var(--or);font-weight:700;min-width:110px">{{ $m->reason ?: '—' }}</td>
            <td style="min-width:200px">{!! $sideHtml($m->after) !!}</td>
          </tr>
        @empty
          <tr id="mod-empty-row"><td colspan="7" style="text-align:center;padding:40px;color:var(--mu)" id="mod-empty-txt">لا توجد حسابات معدّلة</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
</div>{{-- content panel --}}
</div>{{-- cards shell --}}

@endsection
@push('scripts')
<script>
// Rows are rendered SERVER-SIDE (PHP) — JS here only filters & exports them. No fetch, no
// dependency on the API, so the table can never get stuck on "loading".
function modL(){ return (typeof curLang!=='undefined'?curLang:localStorage.getItem('wg_lang'))||'ar'; }

/* ───── AR / EN dictionary ───── */
var MOD_T = {
  ar:{
    info:'جميع الحسابات التي تم تعديلها — تظهر بتمييز <strong>أصفر</strong> في التقارير.',
    title:'✏️ الحسابات المعدّلة', recordSfx:'سجل',
    optBr:'🏢 كل الفروع', optMo:'📅 كل أشهر التعديل', optRe:'📝 كل الأسباب',
    phSearch:'بحث برقم الحساب...', clrBtn:'✕ مسح',
    thBr:'الفرع', thMo:'شهر التعديل', thAc:'رقم الحساب', thOm:'شهر فتح الحساب',
    thBf:'بيانات ما قبل التعديل', thRs:'سبب التعديل', thAf:'بيانات ما بعد التعديل',
    empty:'لا توجد حسابات معدّلة',
    toastNoExport:'لا توجد بيانات للتصدير',
    xlHdrBr:'الفرع', xlHdrMo:'شهر التعديل', xlHdrAc:'رقم الحساب', xlHdrOm:'شهر فتح الحساب',
    xlHdrBf:'قبل التعديل', xlHdrRs:'سبب التعديل', xlHdrAf:'بعد التعديل',
    xlSheet:'الحسابات المعدّلة',
    tb:'الحسابات المعدّلة',
  },
  en:{
    info:'All accounts that were edited — highlighted in <strong>yellow</strong> in reports.',
    title:'✏️ Modified Accounts', recordSfx:'records',
    optBr:'🏢 All Branches', optMo:'📅 All Edit Months', optRe:'📝 All Reasons',
    phSearch:'Search by account number...', clrBtn:'✕ Clear',
    thBr:'Branch', thMo:'Edit Month', thAc:'Account No.', thOm:'Opening Month',
    thBf:'Before Edit', thRs:'Edit Reason', thAf:'After Edit',
    empty:'No modified accounts',
    toastNoExport:'No data to export',
    xlHdrBr:'Branch', xlHdrMo:'Edit Month', xlHdrAc:'Account No.', xlHdrOm:'Opening Month',
    xlHdrBf:'Before', xlHdrRs:'Edit Reason', xlHdrAf:'After',
    xlSheet:'Modified Accounts',
    tb:'Modified Accounts',
  }
};
function _mt(k){ var l=modL(); return (MOD_T[l]&&MOD_T[l][k])||MOD_T.ar[k]||k; }
function _modSet(id,v){ var e=document.getElementById(id); if(e) e.textContent=v; }
function _modHtml(id,v){ var e=document.getElementById(id); if(e) e.innerHTML=v; }
function modApplyLang(){
  _modHtml('mod-info-text', _mt('info'));
  _modSet('mod-panel-title', _mt('title'));
  _modSet('mod-count-sfx', _mt('recordSfx'));
  _modSet('mf-opt-br', _mt('optBr'));
  _modSet('mf-opt-mo', _mt('optMo'));
  _modSet('mf-opt-re', _mt('optRe'));
  var s=document.getElementById('mod-search'); if(s) s.placeholder=_mt('phSearch');
  _modSet('mod-clear-btn', _mt('clrBtn'));
  _modSet('mod-th-br', _mt('thBr'));
  _modSet('mod-th-mo', _mt('thMo'));
  _modSet('mod-th-ac', _mt('thAc'));
  _modSet('mod-th-om', _mt('thOm'));
  _modSet('mod-th-bf', _mt('thBf'));
  _modSet('mod-th-rs', _mt('thRs'));
  _modSet('mod-th-af', _mt('thAf'));
  _modSet('mod-empty-txt', _mt('empty'));
  var tb=document.querySelector('.tb-title'); if(tb) tb.textContent=_mt('tb');
}
var _modOrig=window.applyLang; window.applyLang=function(l){ if(_modOrig)_modOrig(l); try{ modApplyLang(); }catch(e){ console.warn(e); } };
modApplyLang();

// ── Client-side filters over the server-rendered rows ──
function _mfVal(id){ var e=document.getElementById(id); return e?e.value:''; }
function _mfPopulate(id, attr){
  var sel=document.getElementById(id); if(!sel) return;
  var seen={};
  document.querySelectorAll('#mod-tbody .mod-row').forEach(function(tr){
    var v=(tr.getAttribute(attr)||'').trim(); if(v) seen[v]=1;
  });
  Object.keys(seen).sort().forEach(function(v){
    var o=document.createElement('option'); o.value=v; o.textContent=v; sel.appendChild(o);
  });
}
function applyModFilters(){
  var b=_mfVal('mf-branch'), mo=_mfVal('mf-month'), re=_mfVal('mf-reason'),
      q=(_mfVal('mod-search')||'').toLowerCase().trim();
  var rows=document.querySelectorAll('#mod-tbody .mod-row'), shown=0;
  rows.forEach(function(tr){
    var ok = (!b  || tr.getAttribute('data-branch')===b)
          && (!mo || tr.getAttribute('data-month')===mo)
          && (!re || tr.getAttribute('data-reason')===re)
          && (!q  || (tr.getAttribute('data-s')||'').indexOf(q)>=0);
    tr.style.display=ok?'':'none'; if(ok) shown++;
  });
  var cnt=document.getElementById('mod-result-count');
  if(cnt) cnt.textContent=shown+' / '+rows.length;
}
function clearModFilters(){
  ['mf-branch','mf-month','mf-reason','mod-search'].forEach(function(id){ var e=document.getElementById(id); if(e) e.value=''; });
  applyModFilters();
}
// 2.4f: normalise date cells to "MM - YYYY" BEFORE populating the top-bar
// month dropdown, so the dropdown values match the normalised data-month
// attribute the row carries. Updates both the visible text and the data
// attribute so applyModFilters's data-month comparison still hits.
(function normaliseModDates(){
  if (!window.fmtMMYear) return;
  document.querySelectorAll('#mod-tbody .mod-row').forEach(function(tr){
    var tds = tr.querySelectorAll('td');
    var fm = window.fmtMMYear(tr.getAttribute('data-month')||'');
    if (fm) { tr.setAttribute('data-month', fm); if (tds[1]) tds[1].textContent = fm; }
    var fo = window.fmtMMYear(tr.getAttribute('data-om')||'');
    if (fo) { tr.setAttribute('data-om', fo); if (tds[3]) tds[3].textContent = fo; }
  });
})();

// Populate filter dropdowns from the rendered rows on load.
(function(){
  _mfPopulate('mf-branch','data-branch');
  _mfPopulate('mf-month','data-month');
  _mfPopulate('mf-reason','data-reason');
})();

/* ── 2.4d: KhFilter wiring ──────────────────────────────────────────
   Salah asked for per-column sort/filter on the Modified Accounts
   screen. The rows are rendered server-side (so we can't just swap
   the renderer the way page-cc-followup does); instead we snapshot
   each <tr>'s outerHTML + its searchable fields once, hand that
   snapshot to KhFilter as `source()`, and let KhFilter's onRender
   rebuild the <tbody> with the filtered + sorted rows' HTML.

   The existing top-bar dropdowns (#mf-branch/#mf-month/#mf-reason)
   and search box (#mod-search) still work — they're folded into the
   source() baseline as a pre-filter, so KhFilter operates on their
   already-narrowed set. Nothing in applyModFilters() or the export
   needs to change. */
var _MOD_ROWS = []; // snapshot {_html, branch, mod_month, ac, om, reason, s}
// Dates are already normalised to "MM - YYYY" by normaliseModDates above,
// so we just read data-attrs straight.
(function snapshotModRows(){
  var trs = document.querySelectorAll('#mod-tbody .mod-row');
  _MOD_ROWS = Array.prototype.map.call(trs, function(tr){
    return {
      _html:    tr.outerHTML,
      branch:   tr.getAttribute('data-branch')   || '',
      mod_month:tr.getAttribute('data-month')    || '',
      ac:       tr.getAttribute('data-ac')       || '',
      om:       tr.getAttribute('data-om')       || '',
      reason:   tr.getAttribute('data-reason')   || '',
      s:        tr.getAttribute('data-s')        || ''
    };
  });
})();

function _modBaseFiltered(){
  // Mirror applyModFilters(): branch/month/reason selects + free-text search.
  var b  = _mfVal('mf-branch'), mo = _mfVal('mf-month'), re = _mfVal('mf-reason');
  var q  = (_mfVal('mod-search')||'').toLowerCase().trim();
  return _MOD_ROWS.filter(function(r){
    return (!b  || r.branch    === b)
        && (!mo || r.mod_month === mo)
        && (!re || r.reason    === re)
        && (!q  || r.s.indexOf(q) >= 0);
  });
}

function renderModBody(rows){
  var tbody = document.getElementById('mod-tbody'); if (!tbody) return;
  if (!rows.length) {
    tbody.innerHTML = '<tr id="mod-empty-row"><td colspan="7" style="text-align:center;padding:40px;color:var(--mu)" id="mod-empty-txt">' + _mt('empty') + '</td></tr>';
  } else {
    tbody.innerHTML = rows.map(function(r){ return r._html; }).join('');
  }
  var cnt = document.getElementById('mod-result-count');
  if (cnt) cnt.textContent = rows.length + ' / ' + _MOD_ROWS.length;
}

function enableModFilter(){
  if (!window.KhFilter) { renderModBody(_modBaseFiltered()); return; }
  var thead = document.getElementById('mod-head-tr'); if (!thead) return;
  var isEn = modL() === 'en';
  window.KhFilter.enable({
    ns: 'mod',
    thead: thead,
    source: _modBaseFiltered,
    onRender: function(){ renderModBody(window.KhFilter.apply('mod', _modBaseFiltered())); },
    sortKey: 'mod_month',
    sortDir: 'desc',
    columns: [
      {key:'branch',    label:_mt('thBr'), sortable:true, filterable:true},
      {key:'mod_month', label:_mt('thMo'), sortable:true, filterable:true},
      {key:'ac',        label:_mt('thAc'), sortable:true, filterable:true},
      {key:'om',        label:_mt('thOm'), sortable:true, filterable:true},
      // Before/After cells hold complex per-change HTML — sort/filter would
      // confuse more than help, so they stay as plain headers.
      {key:'_bf',       label:_mt('thBf'), sortable:false, filterable:false},
      {key:'reason',    label:_mt('thRs'), sortable:true, filterable:true},
      {key:'_af',       label:_mt('thAf'), sortable:false, filterable:false},
    ],
    labels: {asc: isEn?'Asc':'تصاعدي', desc: isEn?'Desc':'تنازلي',
             apply: isEn?'Apply':'تطبيق', clear: isEn?'Clear':'مسح',
             search: isEn?'Search…':'بحث…', all: isEn?'Select all':'تحديد الكل',
             blank: isEn?'(blank)':'(فارغ)'},
  });
}

// Wrap applyModFilters so the top-bar selects re-drive KhFilter's onRender.
var _origApplyModFilters = applyModFilters;
window.applyModFilters = function(){
  var inst = window.KhFilter && window.KhFilter._regs && window.KhFilter._regs.mod;
  if (inst && typeof inst.onRender === 'function') inst.onRender();
  else _origApplyModFilters();
};
// And re-enable (re-draws the thead) when the language changes.
var _modOrigApplyLangForFilter = window.applyLang;
window.applyLang = function(l){ if (_modOrigApplyLangForFilter) _modOrigApplyLangForFilter(l);
  try { enableModFilter(); } catch(e) { console.warn(e); } };

// Boot.
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', enableModFilter);
} else {
  enableModFilter();
}

// Export the visible rows to Excel (reads straight from the table DOM).
function exportModExcel(){
  var trs=Array.prototype.slice.call(document.querySelectorAll('#mod-tbody .mod-row'))
            .filter(function(tr){ return tr.style.display!=='none'; });
  if(!trs.length){ if(window.toast) toast(_mt('toastNoExport'),'error'); return; }
  var hdr=[_mt('xlHdrBr'),_mt('xlHdrMo'),_mt('xlHdrAc'),_mt('xlHdrOm'),_mt('xlHdrBf'),_mt('xlHdrRs'),_mt('xlHdrAf')];
  var aoa=[hdr];
  trs.forEach(function(tr){
    var c=tr.querySelectorAll('td');
    aoa.push([0,1,2,3,4,5,6].map(function(i){ return (c[i]?c[i].innerText:'').replace(/\s+/g,' ').trim(); }));
  });
  wgExportExcel(aoa, 'WafraGulf_Modified_'+new Date().toISOString().slice(0,10)+'.xlsx', _mt('xlSheet'),
    { headerColor:'B25A0E', colColors:{2:'EAF3DE', 5:'FAEEDA'} });
}
</script>
@endpush
