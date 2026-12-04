/* ═══════════════════════════════════════════════════════════
   Wafra Gulf — callcenter/followup page JS. Extracted from
   resources/views/callcenter/followup.blade.php (2.4b).
   Loaded via @push('scripts') AFTER app-core.js + an inline
   <script> bridge that sets window.ME from Blade.
   
   NOT an IIFE — 17 handlers are top-level declarations so the
   onclick/onchange in the dynamically-generated row + drawer
   HTML still resolve: ofBk, ofMk, ofLimit, chooseOutcome,
   closeAccount, closeDec, closeFu, closeLog, closeOutcome,
   loadLeads, openAccount, openDec, openOutcome, showLog,
   submitDec, submitFu, submitOpen.
   
   Also carries the 2.3 fixes verbatim: step="0.01" on
   of-dep / of-mon, and the async showLog drawer that fetches
   /cc/cards/{id}/followups on demand (not eager-loaded).
   ═══════════════════════════════════════════════════════════ */

/* ME is set inline by the Blade bridge (contains branch_id + isFa)
   before this file executes — the only Blade-dependent line in the
   original script. Fallback keeps the file self-consistent if the
   bridge ever fails to load. */
const ME = window.ME || { branch: null, isFa: false };
let _leads = [], _view = 'active', _stats = {};

/* ─── AR / EN dictionary ─────────────────────────────── */
const FUT = {
  ar:{
    tb:'العملاء قيد المتابعة',
    panel:'🕒 العملاء قيد المتابعة', refresh:'🔄 تحديث',
    fuTitle:'🔄 تحديث متابعة العميل', fuHint:'العميل لا يزال قيد المتابعة — اكتب ما تمّ في المكالمة. يبقى في القائمة.',
    fuPh:'مثال: لم يرد / طلب معاودة الاتصال غدًا / يفكّر في المبلغ…',
    cancel:'إلغاء', fuSave:'حفظ التحديث',
    decTitle:'🚫 العميل رفض نهائيًا', decHint:'سيخرج العميل من قائمة المتابعة نهائيًا. اكتب السبب.',
    decPh:'مثال: طلب عدم الاتصال به مجددًا', decOk:'تأكيد الرفض النهائي',
    logTitle:'📞 سجل متابعة العميل', close:'إغلاق',
    outTitle:'📞 نتيجة المكالمة', outPick:'اختر نتيجة سريعة:',
    outQo:[{v:'📵 لم يرد',t:'📵 لم يرد'},{v:'⏳ مشغول',t:'⏳ مشغول'},{v:'🔁 طلب معاودة الاتصال',t:'🔁 طلب معاودة'},{v:'🤔 مهتم — يفكّر',t:'🤔 مهتم يفكّر'}],
    outPh:'ملاحظة إضافية عن المكالمة (اختياري)…',
    outFoot:'لفتح الحساب أو رفض العميل استخدم الأزرار المخصّصة في الجدول (✅ / 🚫).',
    openTitle:'🏁 فتح الحساب',
    sInprog:'🔄 قيد المتابعة', sAccepted:'✅ مقبول', sNew:'📩 جديد — لم يُتابَع بعد',
    oOpened:'🏁 فُتح الحساب', oDeclined:'🚫 رفض نهائي', oReassigned:'↩️ أُعيد', oFollowup:'🔄 متابعة',
    stepArrived:'وصل العميل', stepCalling:'الاتصال والمتابعة', stepResult:'النتيجة', stepOpened:'✅ فُتح الحساب', stepDeclined:'🚫 رفض نهائي',
    catActive:'🔄 قيد المتابعة', catOpened:'🏁 فتحوا حساب', catDeclined:'🚫 رفضوا',
    catActiveShort:'قيد المتابعة', catOpenedShort:'فتحوا حساب', catDeclinedShort:'رفضوا / لا تتصل',
    emptyActive:'لا يوجد عملاء قيد المتابعة حاليًا', emptyOpened:'لا يوجد عملاء فتحوا حسابًا بعد', emptyDeclined:'لا يوجد عملاء مرفوضون',
    thPhone:'📱 هاتف العميل', thSource:'المصدر', thBranch:'الفرع', thAgent:'موظف CC',
    thBrEmp:'موظف الفرع', // 2.4d
    thLast:'آخر متابعة', thStatus:'الحالة', thAction:'الإجراء',
    tryN:(n)=>`محاولة ${n}`, notFollowed:'— لم يُتابَع بعد',
    showNoteAria:'عرض الملاحظة', logLeadSum:'ملخص العميل', logEntriesCount:(n)=>`${n} محاولة`,
    opened:'🏁 فُتح', declinedFinal:'🚫 رفض نهائي', inFollow:'🔄 قيد المتابعة',
    actCall:'📞 نتيجة المكالمة', actOpen:'✅ فتح الحساب', actDec:'🚫 رفض', actLog:'📋 السجل', actLogFull:'📋 سجل المتابعة',
    noLog:'لا توجد تحديثات بعد',
    tossAcc:'اكتب ملخص ما تمّ مع العميل.', tossDec:'اكتب سبب رفض العميل.',
    tossSaved:(l)=>'تم تسجيل: '+l, tossErrorSave:'تعذّر حفظ التحديث', tossGeneric:'خطأ',
    openHdr:'🏁 فتح الحساب — أدخل البيانات',
    lblAcc:'رقم الحساب * <span style="font-size:10px;color:#dc3545">(6 أرقام بالضبط)</span>', phAcc:'مثال: 123456',
    lblDep:'إيداع فتح الحساب *', lblBroker:'البروكر * <span style="font-size:10px;color:#dc3545">(مطلوب)</span>',
    optSelect:'— اختر —', optNone:'— لا يوجد —',
    lblBComm:'عمولة البروكر ($)', lblMktr:'المسوّق الرئيسي', lblMComm:'عمولة المسوّق ($)',
    totalLine:'إجمالي (بروكر + مسوّق)', overCap:'⛔ يتجاوز الحد المسموح (5$)',
    lblExt1:'مسوّق إضافي 1', lblEc1:'عمولة الإضافي 1 ($)',
    lblExt2:'مسوّق إضافي 2', lblEc2:'عمولة الإضافي 2 ($)',
    lblRef:'🔗 رقم حساب المُحيل <span style="font-size:10px;color:var(--mu)">(6 أرقام)</span>',
    lblRefC:'عمولة الإحالة ($)', lblMon:'الإيداع الشهري المتوقع',
    lblForex:'Forex Commission ($)', lblFut:'Futures Commission ($)',
    btnOpenOk:'🏁 تأكيد فتح الحساب',
    selfOpt:'🔷 Self (الفرع)',
    errAcc:'⚠️ رقم الحساب يجب أن يكون 6 أرقام بالضبط.',
    errBroker:'⚠️ اختر البروكر أو Self.',
    errRef:'⚠️ رقم حساب المُحيل يجب أن يكون 6 أرقام.',
    errBranchCap:(t)=>`⛔ إجمالي عمولات الفرع (${t}$) — البروكر + المسوّقون + الإحالة — يتجاوز الحد (5$).`,
  },
  en:{
    tb:'Clients in Follow-up',
    panel:'🕒 Clients in Follow-up', refresh:'🔄 Refresh',
    fuTitle:'🔄 Update Client Follow-up', fuHint:'This client is still in follow-up — write what happened on the call. The lead stays in the list.',
    fuPh:'e.g. No answer / Call-back tomorrow / Thinking about the amount…',
    cancel:'Cancel', fuSave:'Save Update',
    decTitle:'🚫 Client Declined Permanently', decHint:'The lead will be removed from the follow-up list permanently. Enter the reason.',
    decPh:'e.g. Asked not to be contacted again', decOk:'Confirm Permanent Decline',
    logTitle:'📞 Client Follow-up Log', close:'Close',
    outTitle:'📞 Call Outcome', outPick:'Pick a quick outcome:',
    outQo:[{v:'📵 لم يرد',t:'📵 No answer'},{v:'⏳ مشغول',t:'⏳ Busy'},{v:'🔁 طلب معاودة الاتصال',t:'🔁 Asked to call back'},{v:'🤔 مهتم — يفكّر',t:'🤔 Interested — thinking'}],
    outPh:'Extra note about the call (optional)…',
    outFoot:'To open the account or decline the lead, use the dedicated buttons in the table (✅ / 🚫).',
    openTitle:'🏁 Open Account',
    sInprog:'🔄 In Follow-up', sAccepted:'✅ Accepted', sNew:'📩 New — not followed up yet',
    oOpened:'🏁 Account opened', oDeclined:'🚫 Final decline', oReassigned:'↩️ Reassigned', oFollowup:'🔄 Follow-up',
    stepArrived:'Lead arrived', stepCalling:'Call & follow-up', stepResult:'Result', stepOpened:'✅ Account opened', stepDeclined:'🚫 Final decline',
    catActive:'🔄 In Follow-up', catOpened:'🏁 Opened Account', catDeclined:'🚫 Declined',
    catActiveShort:'in follow-up', catOpenedShort:'opened account', catDeclinedShort:'declined / do not call',
    emptyActive:'No clients in follow-up right now', emptyOpened:'No clients have opened an account yet', emptyDeclined:'No declined clients',
    thPhone:'📱 Client Phone', thSource:'Source', thBranch:'Branch', thAgent:'CC Agent',
    thBrEmp:'Branch Employee', // 2.4d
    thLast:'Last Follow-up', thStatus:'Status', thAction:'Action',
    tryN:(n)=>`attempt ${n}`, notFollowed:'— not followed up yet',
    showNoteAria:'Show note', logLeadSum:'Lead summary', logEntriesCount:(n)=>`${n} attempts`,
    opened:'🏁 Opened', declinedFinal:'🚫 Final decline', inFollow:'🔄 In Follow-up',
    actCall:'📞 Call Outcome', actOpen:'✅ Open Account', actDec:'🚫 Decline', actLog:'📋 Log', actLogFull:'📋 Follow-up Log',
    noLog:'No updates yet',
    tossAcc:'Enter a short summary of what happened with the client.', tossDec:'Enter the reason the client declined.',
    tossSaved:(l)=>'Recorded: '+l, tossErrorSave:'Could not save the update', tossGeneric:'Error',
    openHdr:'🏁 Open Account — Enter Data',
    lblAcc:'Account Number * <span style="font-size:10px;color:#dc3545">(exactly 6 digits)</span>', phAcc:'e.g. 123456',
    lblDep:'Opening Deposit *', lblBroker:'Broker * <span style="font-size:10px;color:#dc3545">(required)</span>',
    optSelect:'— Select —', optNone:'— None —',
    lblBComm:'Broker Commission ($)', lblMktr:'Main Marketer', lblMComm:'Marketer Commission ($)',
    totalLine:'Total (Broker + Marketer)', overCap:'⛔ Over the $5 cap',
    lblExt1:'Additional Marketer 1', lblEc1:'Additional 1 Commission ($)',
    lblExt2:'Additional Marketer 2', lblEc2:'Additional 2 Commission ($)',
    lblRef:'🔗 Referrer Account Number <span style="font-size:10px;color:var(--mu)">(6 digits)</span>',
    lblRefC:'Referral Commission ($)', lblMon:'Expected Monthly Deposit',
    lblForex:'Forex Commission ($)', lblFut:'Futures Commission ($)',
    btnOpenOk:'🏁 Confirm Open Account',
    selfOpt:'🔷 Self (the branch)',
    errAcc:'⚠️ Account number must be exactly 6 digits.',
    errBroker:'⚠️ Select a broker or Self.',
    errRef:'⚠️ Referrer account must be 6 digits.',
    errBranchCap:(t)=>`⛔ Branch total commissions ($${t}) — broker + marketers + referral — exceeds the $5 cap.`,
  }
};
function fuL(){ return (typeof curLang!=='undefined'?curLang:localStorage.getItem('wg_lang'))||'ar'; }
function fuT(k){ var l=fuL(); return (FUT[l]&&FUT[l][k])||FUT.ar[k]||k; }
function _fuSet(id,v){ var e=document.getElementById(id); if(e) e.textContent=v; }
function _fuHtml(id,v){ var e=document.getElementById(id); if(e) e.innerHTML=v; }

function fuApplyLang(){
  _fuSet('fu-panel-title', fuT('panel'));
  _fuSet('fu-refresh-btn', fuT('refresh'));
  _fuSet('fu-title', fuT('fuTitle'));  _fuSet('fu-hint', fuT('fuHint'));
  var fp=document.getElementById('fu-note'); if(fp) fp.placeholder=fuT('fuPh');
  _fuSet('fu-cancel-btn', fuT('cancel')); _fuSet('fu-save-btn', fuT('fuSave'));
  _fuSet('dec-title', fuT('decTitle')); _fuSet('dec-hint', fuT('decHint'));
  var dp=document.getElementById('dec-reason'); if(dp) dp.placeholder=fuT('decPh');
  _fuSet('dec-cancel-btn', fuT('cancel')); _fuSet('dec-ok-btn', fuT('decOk'));
  _fuSet('log-title', fuT('logTitle')); _fuSet('log-close-btn', fuT('close'));
  _fuSet('out-title', fuT('outTitle')); _fuSet('out-pick', fuT('outPick')); _fuSet('out-foot', fuT('outFoot'));
  var on=document.getElementById('out-note'); if(on) on.placeholder=fuT('outPh');
  var qr=document.getElementById('out-qo-row'); if(qr){
    qr.innerHTML = fuT('outQo').map(function(o){
      return '<button class="qo" onclick="chooseOutcome(\''+o.v.replace(/'/g,"\\'")+'\')">'+o.t+'</button>';
    }).join('');
  }
  _fuSet('open-title', fuT('openTitle'));
  var tb=document.querySelector('.tb-title'); if(tb) tb.textContent=fuT('tb');
  renderStats(); renderTabs(); render();
}
var _fuOrig=window.applyLang; window.applyLang=function(l){ if(_fuOrig)_fuOrig(l); try{ fuApplyLang(); }catch(e){ console.warn(e); } };

const _e = s => String(s==null?'':s).replace(/[&<>"]/g, m=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[m]));
function showAlert(type,msg){const e=document.getElementById('alert-err'),o=document.getElementById('alert-ok');e.classList.remove('show');o.classList.remove('show');const t=type==='err'?e:o;t.textContent=msg;t.classList.add('show');window.scrollTo(0,0);}

function phoneOf(c){ const cc=(c.client_country_code||'').trim(); const p=(c.client_phone||'').trim(); return p?((cc?cc+' ':'')+p):'—'; }
function canAct(c){ return ME.isFa || (ME.branch && Number(c.branch_id)===Number(ME.branch)); }
function statusLabel(s){ return s==='in_progress'?fuT('sInprog'):(s==='accepted'?fuT('sAccepted'):fuT('sNew')); }

function fmtDate(d){ if(!d) return ''; try{ const x=new Date(d); return x.toLocaleString(fuL()==='en'?'en-GB':'ar-EG',{day:'2-digit',month:'2-digit',hour:'2-digit',minute:'2-digit'}); }catch(e){ return d; } }
function outcomeLabel(o){ return o==='opened'?fuT('oOpened'):o==='declined'?fuT('oDeclined'):o==='reassigned'?fuT('oReassigned'):fuT('oFollowup'); }
function outcomeCls(o){ return o==='opened'?'op-opened':o==='declined'?'op-declined':o==='reassigned'?'op-reassigned':'op-followup'; }

// Realistic 3-stage pipeline. Account opening is the LAST stage — never shown up front.
function stepper(c){
  const done3 = (c.cc_status==='completed' || c.cc_status==='declined');
  const s1 = 'done';                                   // lead arrived (it's here)
  const s2 = done3 ? 'done' : 'cur';                   // call & follow-up
  const s3 = done3 ? 'done' : 'todo';                  // result (open / decline)
  const l3 = c.cc_status==='completed' ? fuT('stepOpened') : c.cc_status==='declined' ? fuT('stepDeclined') : fuT('stepResult');
  const step = (n,l,st) => `<div class="stp ${st}"><span class="stp-n">${st==='done'?'✓':n}</span><span class="stp-l">${l}</span></div>`;
  return `<div class="stepper">${step(1,fuT('stepArrived'),s1)}<span class="stp-bar"></span>${step(2,fuT('stepCalling'),s2)}<span class="stp-bar"></span>${step(3,l3,s3)}</div>`;
}

function _CAT(){ return { active:{label:fuT('catActive'),color:'#7b68ee'}, opened:{label:fuT('catOpened'),color:'#22a06b'}, declined:{label:fuT('catDeclined'),color:'#dc3545'} }; }
function renderStats(){
  const s=_stats||{};
  const card=(v,ic,bg,col,val,l)=>`<div class="lst-card${_view===v?' on':''}" onclick="loadLeads('${v}')"><div class="lst-i" style="background:${bg}">${ic}</div><div><div class="lst-v" style="color:${col}">${(val||0).toLocaleString('en')}</div><div class="lst-l">${l}</div></div></div>`;
  const el=document.getElementById('lead-stats'); if(!el) return;
  el.innerHTML=
    card('active','🔄','rgba(245,168,40,.14)','#f5a828',s.in_followup,fuT('catActiveShort'))+
    card('opened','🏁','rgba(34,160,107,.14)','#22a06b',s.opened,fuT('catOpenedShort'))+
    card('declined','🚫','rgba(220,53,69,.14)','#dc3545',s.declined,fuT('catDeclinedShort'));
}
function renderTabs(){
  const el=document.getElementById('lead-tabs'); if(!el) return;
  const CAT=_CAT();
  el.innerHTML=Object.keys(CAT).map(v=>
    `<button class="ltab${_view===v?' on':''}" onclick="loadLeads('${v}')">${CAT[v].label}</button>`).join('');
}

// One compact TABLE ROW per lead. The action(s) sit in the last cell; heavier actions
// (record outcome / open account) open a focused modal so the table stays clean.
function rowHtml(c,n){
  // Server (2.3): /cc/leads now sends ONLY the latest followup (via hasOne
  // latestOfMany) plus cc_followups_count — not the full history. The full
  // history is fetched lazily by showLog() via /cc/cards/{id}/followups.
  // Fallback: if an older build hits this client, read from cc_followups[0]
  // and cc_followups.length. No visible difference either way.
  const last  = c.latest_followup || ((c.cc_followups && c.cc_followups.length) ? c.cc_followups[0] : null);
  const tries = (typeof c.cc_followups_count === 'number') ? c.cc_followups_count : ((c.cc_followups || []).length);
  // Compact cell that does NOT widen the row: outcome chip + a tiny 💬 badge
  // that OPENS the full-width log drawer on click (native `title` attribute
  // gives an OS-level peek of the whole note on hover). This way the row
  // stays narrow and the real reading surface is the big drawer.
  const notePeek = last && last.note ? _e(last.note) : '';
  const follow = last
    ? `<div class="lfx">
         <div class="lfx-head">
           <span class="lfx-chip ${outcomeCls(last.outcome)}">${outcomeLabel(last.outcome)}</span>
           ${tries>1?`<span class="lfx-tries">${fuT('tryN')(tries)}</span>`:''}
           ${last.note?`<button type="button" class="lfx-nbtn" title="${notePeek}" aria-label="${fuT('showNoteAria')}" onclick="showLog(${c.id})">💬</button>`:''}
         </div>
         <div class="lfx-when">${_e(fmtDate(last.created_at))}</div>
       </div>`
    : `<span class="lfx-empty">${fuT('notFollowed')}</span>`;
  const branchName = fuL()==='en' ? (c.branch?.name_en || c.branch?.name_ar || '—') : (c.branch?.name_ar || c.branch?.name_en || '—');
  let statusCell, actionCell;
  if(c.cc_status==='completed'){
    statusCell=`<span class="lead-chip" style="background:rgba(34,160,107,.14);color:#22a06b">${fuT('opened')} #${_e(c.account_number||'—')}</span>`;
    actionCell=`<button class="lact log" onclick="showLog(${c.id})">${fuT('actLogFull')}</button>`;
  } else if(c.cc_status==='declined'){
    statusCell=`<span class="lead-chip" style="background:rgba(220,53,69,.14);color:#dc3545" title="${_e(c.cc_rejection_reason||'')}">${fuT('declinedFinal')}</span>`;
    actionCell=`<button class="lact log" onclick="showLog(${c.id})">${fuT('actLogFull')}</button>`;
  } else {
    statusCell=`<span class="lead-chip in_progress">${fuT('inFollow')}</span>`;
    actionCell = canAct(c)
      ? `<button class="lact call" onclick="openOutcome(${c.id})">${fuT('actCall')}</button>`
       +`<button class="lact open" onclick="openAccount(${c.id})">${fuT('actOpen')}</button>`
       +`<button class="lact dec" onclick="openDec(${c.id})">${fuT('actDec')}</button>`
       +`<button class="lact log" onclick="showLog(${c.id})">${fuT('actLog')}</button>`
      : `<button class="lact log" onclick="showLog(${c.id})">${fuT('actLogFull')}</button>`;
  }
  return `<tr>
    <td style="color:var(--mu);font-size:11px">${n}</td>
    <td class="lead-phone-cell" dir="ltr">📱 ${_e(phoneOf(c))}${c.client_name?`<div style="font-weight:700;color:var(--pri2);direction:rtl;font-family:'Tajawal',sans-serif;font-size:12px;margin-top:3px">👤 ${_e(c.client_name)}</div>`:''}</td>
    <td>${_e(c.client_source||'—')}</td>
    <td style="font-weight:600">${_e(branchName)}</td>
    <td>${_e(c.cc_agent?.name ?? '—')}</td>
    ${/* 2.4d: branch-employee column. Shows the assigned branch employee,
         or "—" when unassigned. Visible to every manager who sees this row. */''}
    <td>${_e(c.branch_employee?.name ?? '—')}</td>
    <td style="min-width:150px">${follow}</td>
    <td>${statusCell}</td>
    <td><div class="lead-act">${actionCell}</div></td>
  </tr>`;
}

function render(){
  const box=document.getElementById('lead-list'); if(!box) return;
  const lc=document.getElementById('lead-count'); if(lc) lc.textContent=_leads.length;
  if(!_leads.length){
    const msg = _view==='opened'?fuT('emptyOpened'):_view==='declined'?fuT('emptyDeclined'):fuT('emptyActive');
    box.innerHTML=`<div style="text-align:center;padding:40px;color:var(--mu)"><div style="font-size:40px">✅</div>${msg}</div>`;
    return;
  }
  // 2.4d: per Salah's rule ("دروب ليست وفرز لكل الأعمدة في كل جدول")
  // the follow-up table now uses the shared KhFilter helper for every
  // data column. Mount the skeleton once; on subsequent renders the
  // thead is re-rendered by enableFuFilter() so language changes pick
  // up fresh fuT() labels, and the body is filled by onRender() with
  // the filtered+sorted subset.
  if (!document.getElementById('fu-head') || !document.getElementById('fu-body')) {
    box.innerHTML = `<div class="table-scroll"><table class="data-table lead-table"><thead><tr id="fu-head"></tr></thead><tbody id="fu-body"></tbody></table></div>`;
  }
  enableFuFilter();
  var inst = window.KhFilter && window.KhFilter._regs && window.KhFilter._regs.fu;
  if (inst && typeof inst.onRender === 'function') inst.onRender();
  else renderFuBody(_leads);
}
function renderFuBody(rows){
  const tbody = document.getElementById('fu-body'); if (!tbody) return;
  tbody.innerHTML = rows.map((c,i) => rowHtml(c, i+1)).join('');
}
function enableFuFilter(){
  if (!window.KhFilter) return;
  var thead = document.getElementById('fu-head'); if (!thead) return;
  window.KhFilter.enable({
    ns: 'fu',
    thead: thead,
    source: () => _leads,
    onRender: () => renderFuBody(window.KhFilter.apply('fu', _leads)),
    sortKey: '_last',
    sortDir: 'desc',
    columns: [
      {key:'_n',      label:'#',              sortable:false, filterable:false},
      {key:'_phone',  label:fuT('thPhone'),   sortable:true,  filterable:true,
       value: r => phoneOf(r), label_of: r => phoneOf(r)},
      {key:'_source', label:fuT('thSource'),  sortable:true,  filterable:true,
       value: r => r.client_source || '',
       label_of: r => r.client_source || '(—)'},
      {key:'_branch', label:fuT('thBranch'),  sortable:true,  filterable:true,
       value: r => (fuL()==='en' ? (r.branch?.name_en || r.branch?.name_ar) : (r.branch?.name_ar || r.branch?.name_en)) || '',
       label_of: r => (fuL()==='en' ? (r.branch?.name_en || r.branch?.name_ar) : (r.branch?.name_ar || r.branch?.name_en)) || '(—)'},
      {key:'_agent',  label:fuT('thAgent'),   sortable:true,  filterable:true,
       value: r => (r.cc_agent?.name || r.ccAgent?.name || ''),
       label_of: r => (r.cc_agent?.name || r.ccAgent?.name || '(—)')},
      // 2.4d: new column — the branch's own assigned employee.
      {key:'_bremp',  label:fuT('thBrEmp'),   sortable:true,  filterable:true,
       value: r => (r.branch_employee?.name || ''),
       label_of: r => (r.branch_employee?.name || '— غير مُعيّن —')},
      {key:'_last',   label:fuT('thLast'),    sortable:true,  filterable:false, numeric:true,
       value: r => { var t = (r.latest_followup && r.latest_followup.created_at) || r.updated_at || r.created_at;
                     return t ? new Date(String(t).replace(' ','T')).getTime() : 0; }},
      {key:'_status', label:fuT('thStatus'),  sortable:true,  filterable:true,
       value: r => r.cc_status || '',
       label_of: r => statusLabel(r.cc_status||'')},
      {key:'_act',    label:fuT('thAction'),  sortable:false, filterable:false},
    ],
    labels: {asc: fuL()==='en'?'Asc':'تصاعدي', desc: fuL()==='en'?'Desc':'تنازلي',
             apply: fuL()==='en'?'Apply':'تطبيق', clear: fuL()==='en'?'Clear':'مسح',
             search: fuL()==='en'?'Search…':'بحث…', all: fuL()==='en'?'Select all':'تحديد الكل',
             blank: fuL()==='en'?'(blank)':'(فارغ)'},
  });
}

async function loadLeads(view){
  if(view)_view=view;
  const r=await api('GET','/cc/leads?view='+encodeURIComponent(_view));
  _leads = r.success ? (r.data||[]) : [];
  if(r.success && r.stats)_stats=r.stats;
  renderStats(); renderTabs(); render();
}

/* ── Record call-outcome modal ── */
let _outId=null;
function openOutcome(id){
  _outId=id; const c=_leads.find(x=>x.id===id);
  // 2.4e: phone on its own line, client name on the next — the single-line
  // "phone · 👤 name" layout wrapped awkwardly on mobile and read as one
  // run of text. Separating them makes the identity obvious at a glance.
  var ph = document.getElementById('out-phone');
  var nm = document.getElementById('out-name');
  if (ph) ph.textContent = '📱 ' + (c ? phoneOf(c) : '');
  if (nm) {
    if (c && c.client_name) { nm.textContent = '👤 ' + c.client_name; nm.style.display = 'block'; }
    else                    { nm.textContent = ''; nm.style.display = 'none'; }
  }
  document.getElementById('out-note').value='';
  document.getElementById('out-err').classList.remove('show');
  // 2.4e: load the branch's own employees into the picker so the user
  // can mark who actually made the call. Scoped to the lead's branch.
  loadOutBrempForBranch(c ? c.branch_id : null, c ? (c.branch_employee_id || '') : '');
  document.getElementById('modal-outcome').style.display='flex';
}

// 2.4e: load the branch employees into #out-bremp, scoped to this lead's
// branch (same endpoint the CC form used before 2.4e). Pre-selects the
// card's current branch_employee_id if any. Keeps the field usable even
// when the fetch fails (user can still save the outcome without it).
async function loadOutBrempForBranch(branchId, currentId) {
  var sel = document.getElementById('out-bremp'); if (!sel) return;
  if (!branchId) {
    sel.innerHTML = '<option value="">— غير مُعيّن —</option>';
    sel.disabled = true; return;
  }
  sel.disabled = false;
  sel.innerHTML = '<option value="">— جارٍ التحميل… —</option>';
  try {
    var r = await api('GET', '/employees?slim=1&status=approved&branch_id=' + encodeURIComponent(branchId));
    var items = (r && r.success && Array.isArray(r.data)) ? r.data : [];
    sel.innerHTML = '<option value="">— غير مُعيّن —</option>'
      + items.map(function(e){
          return '<option value="'+e.id+'">'+String(e.name||'').replace(/[<>]/g,'')+'</option>';
        }).join('');
    if (currentId) sel.value = String(currentId);
  } catch (e) {
    sel.innerHTML = '<option value="">⚠️ تعذّر التحميل</option>';
  }
}

function closeOutcome(){ document.getElementById('modal-outcome').style.display='none'; _outId=null; }
async function chooseOutcome(label){
  if(!_outId) return;
  const extra=(document.getElementById('out-note').value||'').trim();
  const note=extra?(label+' — '+extra):label;
  // 2.4e: include branch_employee_id (optional) so the outcome also updates
  // the card's assigned branch employee. Empty → leave the current value
  // alone server-side (handled by followup() ignoring null).
  const brempRaw = document.getElementById('out-bremp')?.value || '';
  const payload = {note: note};
  if (brempRaw) payload.branch_employee_id = parseInt(brempRaw, 10);
  const r=await api('PUT',`/cc/cards/${_outId}/followup`, payload);
  if(r.success){ closeOutcome(); showAlert('ok', fuT('tossSaved')(label)); loadLeads(); }
  else { const e=document.getElementById('out-err'); e.textContent=(r&&r.message)||fuT('tossErrorSave'); e.classList.add('show'); }
}

/* ── Open-account modal ── */
function openAccount(id){
  const body=document.getElementById('open-body');
  body.innerHTML=openFormHtml(id);
  populateEmps(id);
  document.getElementById('modal-open').style.display='flex';
}
function closeAccount(){ document.getElementById('modal-open').style.display='none'; document.getElementById('open-body').innerHTML=''; }

/* ── Follow-up note (free text) ── */
let _fuId=null;
function openFu(id){ _fuId=id; document.getElementById('fu-note').value=''; document.getElementById('fu-err').classList.remove('show'); document.getElementById('modal-fu').style.display='flex'; }
function closeFu(){ document.getElementById('modal-fu').style.display='none'; _fuId=null; }
async function submitFu(){
  const note=document.getElementById('fu-note').value.trim();
  if(note.length<2){ const e=document.getElementById('fu-err'); e.textContent=fuT('tossAcc'); e.classList.add('show'); return; }
  const r=await api('PUT',`/cc/cards/${_fuId}/followup`,{note});
  if(r.success){ closeFu(); showAlert('ok',r.message); loadLeads(); }
  else { const e=document.getElementById('fu-err'); e.textContent=r.message||fuT('tossGeneric'); e.classList.add('show'); }
}

/* ── Decline ── */
let _decId=null;
function openDec(id){ _decId=id; document.getElementById('dec-reason').value=''; document.getElementById('dec-err').classList.remove('show'); document.getElementById('modal-dec').style.display='flex'; }
function closeDec(){ document.getElementById('modal-dec').style.display='none'; _decId=null; }
async function submitDec(){
  const reason=document.getElementById('dec-reason').value.trim();
  if(reason.length<2){ const e=document.getElementById('dec-err'); e.textContent=fuT('tossDec'); e.classList.add('show'); return; }
  const r=await api('PUT',`/cc/cards/${_decId}/decline`,{reason});
  if(r.success){ closeDec(); showAlert('ok',r.message); loadLeads(); }
  else { const e=document.getElementById('dec-err'); e.textContent=r.message||fuT('tossGeneric'); e.classList.add('show'); }
}

/* ── Call log ──
   2.3: the leads list no longer carries the full followup history (perf),
   so we fetch it on demand from /api/cc/cards/{id}/followups the moment the
   drawer opens. Summary header is drawn immediately from the card we already
   have in _leads; the timeline shows a spinner until the fetch returns. */
async function showLog(id){
  const c=_leads.find(x=>x.id===id); const body=document.getElementById('log-body');
  const branchName = fuL()==='en'
    ? (c&&c.branch?.name_en || c&&c.branch?.name_ar || '—')
    : (c&&c.branch?.name_ar || c&&c.branch?.name_en || '—');
  // Count we already know from the row (cc_followups_count); reuse it so the
  // pill above the timeline is correct before the fetch even completes.
  const knownCount = (c && typeof c.cc_followups_count === 'number') ? c.cc_followups_count
                   : ((c && c.cc_followups) ? c.cc_followups.length : 0);
  const summary = c ? `
    <div class="lg-sum">
      <div>
        <div class="lg-sum-phone">📱 ${_e(phoneOf(c))}${c.client_name?` <span style="font-size:14px;color:var(--pri2);font-family:'Tajawal',sans-serif">· 👤 ${_e(c.client_name)}</span>`:''}</div>
        <div class="lg-sum-meta">🏢 ${_e(branchName)} · 🎧 ${_e(c.cc_agent?.name ?? '—')}</div>
      </div>
      <div class="lg-sum-count">${_e(fuT('logEntriesCount')(knownCount))}</div>
    </div>` : '';
  // Show the drawer immediately with a spinner placeholder.
  body.innerHTML = summary + '<div class="lg-empty"><div class="lg-empty-icon">⏳</div></div>';
  var m = document.getElementById('modal-log');
  m.classList.add('drawer');
  m.style.display = 'flex';
  document.addEventListener('keydown', _logEsc);

  // Fetch the full history from the dedicated endpoint — only the drawer
  // consumer pays for it, and only when it's actually opened.
  let logs = [];
  try {
    const r = await api('GET', `/cc/cards/${id}/followups`);
    logs = (r && r.data) || r?.followups || [];
    // Oldest-first comes from the endpoint sometimes; the timeline below is
    // drawn newest-first with #N numbering, so sort to be safe.
    logs.sort(function(a,b){
      var ta = a.created_at ? new Date(a.created_at.replace(' ','T')).getTime() : 0;
      var tb = b.created_at ? new Date(b.created_at.replace(' ','T')).getTime() : 0;
      return tb - ta;
    });
  } catch(e){ logs = []; }

  const timeline = logs.length
    ? `<div class="lg-tl">${logs.map(function(l,i){
        return `<div class="lg-item ${outcomeCls(l.outcome)}">
          <div class="lg-item-top">
            <span class="lg-seq">#${logs.length-i}</span>
            <span class="lfx-chip ${outcomeCls(l.outcome)}" style="font-size:14px;padding:6px 14px">${outcomeLabel(l.outcome)}</span>
          </div>
          ${l.note
            ? `<div class="lg-item-note">${_e(l.note)}</div>`
            : `<div class="lg-item-note empty">—</div>`}
          <div class="lg-item-meta">
            <span class="lg-meta-pill">🕒 ${_e(fmtDate(l.created_at))}</span>
            ${l.user?('<span class="lg-meta-pill">👤 '+_e(l.user.name)+'</span>'):''}
          </div>
        </div>`;
      }).join('')}</div>`
    : `<div class="lg-empty"><div class="lg-empty-icon">📞</div>${fuT('noLog')}</div>`;
  body.innerHTML = summary + timeline;
}
function _logEsc(ev){ if (ev.key === 'Escape') closeLog(); }
function closeLog(){
  var m = document.getElementById('modal-log');
  m.style.display='none';
  m.classList.remove('drawer');
  document.removeEventListener('keydown', _logEsc);
}

/* ── Open-account (complete) inline form ── */
function toggleOpen(id){
  const box=document.getElementById(`open-${id}`);
  if(box.style.display==='block'){ box.style.display='none'; return; }
  box.style.display='block';
  box.innerHTML=openFormHtml(id);
  populateEmps(id);
}
function openFormHtml(id){
  return `
  <div class="miniform" id="of-${id}">
    <div style="font-weight:700;margin-bottom:10px;color:var(--pri2)">${fuT('openHdr')}</div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">${fuT('lblAcc')}</label>
        <input type="text" id="of-acc-${id}" class="form-control" inputmode="numeric" maxlength="6" placeholder="${fuT('phAcc')}" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)">
      </div>
      <div class="form-group">
        <label class="form-label">${fuT('lblDep')}</label>
        <input type="number" id="of-dep-${id}" class="form-control" value="0" min="0" step="0.01" onfocus="this.select()">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">${fuT('lblBroker')}</label>
        <select id="of-broker-${id}" class="form-control" onchange="ofBk(${id})"><option value="">${fuT('optSelect')}</option></select>
      </div>
      <div class="form-group">
        <label class="form-label">${fuT('lblBComm')}</label>
        <input type="number" id="of-bc-${id}" class="form-control" value="0" min="0" max="5" step="0.5" oninput="ofLimit(${id})" onfocus="this.select()">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">${fuT('lblMktr')}</label>
        <select id="of-mktr-${id}" class="form-control" onchange="ofMk(${id})"><option value="">${fuT('optNone')}</option></select>
      </div>
      <div class="form-group">
        <label class="form-label">${fuT('lblMComm')}</label>
        <input type="number" id="of-mc-${id}" class="form-control" value="0" min="0" max="5" step="0.5" oninput="ofLimit(${id})" disabled onfocus="this.select()">
      </div>
    </div>
    <div style="margin-bottom:12px">
      <div style="display:flex;justify-content:space-between;font-size:11px;margin-bottom:3px"><span>${fuT('totalLine')}</span><span id="of-tot-${id}" style="font-weight:700">0.0$ / 5.0$</span></div>
      <div class="cc-limit-bar"><div id="of-bar-${id}" class="cc-limit-fill" style="width:0%;background:#198754"></div></div>
      <div id="of-warn-${id}" style="font-size:11px;color:#dc3545;margin-top:4px;display:none">${fuT('overCap')}</div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">${fuT('lblExt1')}</label><select id="of-ext1-${id}" class="form-control"><option value="">${fuT('optNone')}</option></select></div>
      <div class="form-group"><label class="form-label">${fuT('lblEc1')}</label><input type="number" id="of-ec1-${id}" class="form-control" value="0" min="0" step="0.5" onfocus="this.select()"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">${fuT('lblExt2')}</label><select id="of-ext2-${id}" class="form-control"><option value="">${fuT('optNone')}</option></select></div>
      <div class="form-group"><label class="form-label">${fuT('lblEc2')}</label><input type="number" id="of-ec2-${id}" class="form-control" value="0" min="0" step="0.5" onfocus="this.select()"></div>
    </div>
    <div class="form-row" style="background:rgba(245,168,40,.07);border:1px solid rgba(245,168,40,.25);border-radius:9px;padding:12px">
      <div class="form-group"><label class="form-label">${fuT('lblRef')}</label><input type="text" id="of-ref-${id}" class="form-control" inputmode="numeric" maxlength="6" placeholder="000000" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,6)"></div>
      <div class="form-group"><label class="form-label">${fuT('lblRefC')}</label><input type="number" id="of-refc-${id}" class="form-control" value="0" min="0" step="0.5" onfocus="this.select()"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">${fuT('lblMon')}</label><input type="number" id="of-mon-${id}" class="form-control" value="0" min="0" step="0.01" onfocus="this.select()"></div>
      <div class="form-group"><label class="form-label">${fuT('lblForex')}</label><input type="number" id="of-forex-${id}" class="form-control" value="0" min="0" step="0.5" onfocus="this.select()"></div>
    </div>
    <div class="form-row">
      <div class="form-group"><label class="form-label">${fuT('lblFut')}</label><input type="number" id="of-fut-${id}" class="form-control" value="0" min="0" step="0.5" onfocus="this.select()"></div>
      <div class="form-group"></div>
    </div>
    <div id="of-err-${id}" class="alert alert-error"></div>
    <button class="btn btn-primary" onclick="submitOpen(${id})">${fuT('btnOpenOk')}</button>
  </div>`;
}
// Broker: Self (or empty) → no commission field.
function ofBk(id){ const s=document.getElementById(`of-broker-${id}`),i=document.getElementById(`of-bc-${id}`); const self=(s.value===''||s.value==='self'); i.disabled=self; if(self)i.value='0'; ofLimit(id); }
// Marketer: enabled only for a REAL employee (Self / none → 0).
function ofMk(id){ const s=document.getElementById(`of-mktr-${id}`),i=document.getElementById(`of-mc-${id}`); const real=(s.value&&s.value!=='self'); i.disabled=!real; if(!real)i.value='0'; ofLimit(id); }
function ofLimit(id){
  const b=parseFloat(document.getElementById(`of-bc-${id}`)?.value||0)||0;
  const m=parseFloat(document.getElementById(`of-mc-${id}`)?.value||0)||0;
  const t=b+m, pct=Math.min(t/5*100,100);
  const bar=document.getElementById(`of-bar-${id}`),lbl=document.getElementById(`of-tot-${id}`),w=document.getElementById(`of-warn-${id}`);
  if(!bar)return; bar.style.width=pct+'%'; bar.style.background=t>5?'#dc3545':t>3.5?'#fd7e14':'#198754';
  lbl.textContent=t.toFixed(1)+'$ / 5.0$'; lbl.style.color=t>5?'#dc3545':'inherit'; w.style.display=t>5?'block':'none';
}
function populateEmps(id){
  const emps=window._ccEmployees||[];
  ['broker','mktr','ext1','ext2'].forEach(slot=>{
    const sel=document.getElementById(`of-${slot}-${id}`); if(!sel)return;
    const ph=sel.options[0]?.textContent??'—'; sel.innerHTML=`<option value="">${ph}</option>`;
    // "Self" (the branch itself, no external person → 0 commission) — available for ALL branches.
    if(slot==='broker'||slot==='mktr') sel.innerHTML+=`<option value="self">${fuT('selfOpt')}</option>`;
    emps.forEach(e=>{const o=document.createElement('option');o.value=e.id;o.textContent=e.name+(e.role==='external'?' 🌐':e.role==='marketing'?' 📢':' 🏦');sel.appendChild(o);});
  });
  ofMk(id);
}
async function submitOpen(id){
  const err=document.getElementById(`of-err-${id}`); err.classList.remove('show');
  const acc=(document.getElementById(`of-acc-${id}`).value||'').trim();
  if(!/^\d{6}$/.test(acc)){ err.textContent=fuT('errAcc'); err.classList.add('show'); return; }
  const brokerVal=(document.getElementById(`of-broker-${id}`).value||'');
  if(!brokerVal){ err.textContent=fuT('errBroker'); err.classList.add('show'); return; }
  const brokerSelf=brokerVal==='self';
  const brokerId=brokerSelf?null:(parseInt(brokerVal)||null);
  const bc=brokerSelf?0:(parseFloat(document.getElementById(`of-bc-${id}`).value)||0);
  const mktrVal=(document.getElementById(`of-mktr-${id}`).value||'');
  const mktrId=(mktrVal&&mktrVal!=='self')?(parseInt(mktrVal)||null):null;
  const mc=mktrId?(parseFloat(document.getElementById(`of-mc-${id}`).value)||0):0;
  const ec1=parseFloat(document.getElementById(`of-ec1-${id}`).value)||0;
  const ec2=parseFloat(document.getElementById(`of-ec2-${id}`).value)||0;
  const ref=(document.getElementById(`of-ref-${id}`).value||'').trim();
  if(ref && !/^\d{6}$/.test(ref)){ err.textContent=fuT('errRef'); err.classList.add('show'); return; }
  const refc=ref?(parseFloat(document.getElementById(`of-refc-${id}`).value)||0):0;
  const branchTotal=bc+mc+ec1+ec2+refc;
  if(branchTotal>5.0001){ err.textContent=fuT('errBranchCap')(branchTotal.toFixed(2)); err.classList.add('show'); return; }
  const payload={
    account_number:acc, broker_id:brokerId, broker_commission:bc,
    marketer_id:mktrId, marketer_commission:mc,
    ext_marketer1_id:parseInt(document.getElementById(`of-ext1-${id}`).value)||null, ext_commission1:parseFloat(document.getElementById(`of-ec1-${id}`).value)||0,
    ext_marketer2_id:parseInt(document.getElementById(`of-ext2-${id}`).value)||null, ext_commission2:parseFloat(document.getElementById(`of-ec2-${id}`).value)||0,
    referral_account:ref||null, referral_commission:ref?(parseFloat(document.getElementById(`of-refc-${id}`).value)||0):0,
    initial_deposit:parseFloat(document.getElementById(`of-dep-${id}`).value)||0,
    monthly_deposit:parseFloat(document.getElementById(`of-mon-${id}`).value)||0,
    forex_commission:parseFloat(document.getElementById(`of-forex-${id}`).value)||0,
    futures_commission:parseFloat(document.getElementById(`of-fut-${id}`).value)||0,
  };
  const r=await api('PUT',`/cc/cards/${id}/complete`,payload);
  if(r.success){ closeAccount(); showAlert('ok',r.message); loadLeads(); }
  else { const msg=r.errors?Object.values(r.errors).flat().join(' | '):r.message; err.textContent='❌ '+msg; err.classList.add('show'); }
}

async function loadEmps(){ const r=await api('GET','/employees?status=approved&slim=1'); window._ccEmployees=r.success?r.data:[]; }
function focusLead(){
  try{
    const id=new URLSearchParams(location.search).get('focus'); if(!id)return;
    const el=document.getElementById('lead-'+id); if(!el)return;
    el.scrollIntoView({behavior:'smooth',block:'center'});
    el.style.transition='box-shadow .3s'; el.style.boxShadow='0 0 0 3px rgba(123,104,238,.6)';
    setTimeout(()=>{el.style.boxShadow='';},2600);
  }catch(e){}
}
async function init(){ fuApplyLang(); await loadEmps(); await loadLeads(); setTimeout(focusLead,250); }
init();
