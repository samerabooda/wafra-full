/* ═══════════════════════════════════════════════════════════
   Wafra Gulf — dashboard page JS. Extracted from
   resources/views/dashboard/index.blade.php (2.4b).
   Loaded via @push('scripts') AFTER app-core.js, so API,
   CURRENT_USER, api(), toast(), WgPoll, applyLang, walkinChip
   are all defined by the time this file executes.
   Pure JS, zero Blade — bust cache by ?v=filemtime(repo-root).
   ═══════════════════════════════════════════════════════════ */

/* ── Block A (320-322 in source): global error surfacing into #ig-branches ── */
window.addEventListener('error',function(ev){try{var b=document.getElementById('ig-branches');if(b)b.innerHTML='<div style="color:#e05050;padding:14px;direction:ltr;font-size:12px;white-space:pre-wrap">JS ERROR: '+(ev.message||'')+'\n'+(ev.lineno||'')+'</div>';}catch(e){}});

/* ── Block B (323-911): main dashboard IIFE — KPIs, charts, panels ── */
(function(){
  'use strict';
  var T={ar:{lAcc:'إجمالي الحسابات',lDep:'الإيداع الأولي',lMon:'الإيداع الشهري',lComm:'إجمالي العمولات',lCc:'كروت CC',lMod:'معدّلة',
      tGauge:'🎯 نسبة الحسابات الجديدة',gaugeL:'جديد من الإجمالي',tComm:'💰 توزيع العمولات',tCc:'📞 حصة مركز الاتصال',ccL:'من الكروت',tBranch:'🏢 الحسابات حسب الفرع',tMonthly:'📅 الحسابات المفتوحة بالفروع شهرياً',
      broker:'بروكر',marketer:'مسوّق',ext:'خارجي',accounts:'حسابات',deposit:'إيداع (ألف)',noData:'لا توجد بيانات',tb:'لوحة المتابعة',
      hTitle:'لوحة تحليلات كروت العمولة',hSub:'نظرة شاملة على جميع الحسابات',lFrom:'من شهر',lTo:'إلى شهر',oFrom:'الأقدم',oTo:'الأحدث',clr:'الكل',
      lMkt:'المسوّقون',lBrk:'البروكرز',lCcComm:'عمولات مركز الاتصال',lAvg:'متوسط العمولة / حساب',
      lWalkin:'عملاء زائرون',
      tAcq:'👤 نوع استقطاب العميل — مُستقطَب vs زائر', tAcqLink:'📊 تقرير مقارن →',
      acqCenterL:'زائر من الإجمالي',
      acqProspectedL:'مُستقطَب', acqProspectedSub:'جلبهم المسوّقون بجهدهم',
      acqWalkinL:'زائر',         acqWalkinSub:'جاءوا من أنفسهم — عمولة مختلفة',
      calPick:'اختر الفترة (شهر/سنة)',calFromLbl:'من:',calToLbl:'إلى:',calClear:'مسح',calApply:'تطبيق',
      ovTitle:'⚠️ حسابات تجاوزت سقف العمولة ($7)',
      tNewsub:'🟢🔵 الحسابات الجديدة مقابل الفرعية — لكل فرع',
      tCeil:'🎯 سقف العمولة — $7 لكل حساب',ceilL:'متوسط العمولة / حساب',
      tXbr:'🔁 حسابات مكرّرة بين الفروع — للمراقبة',xbrNote:'نفس رقم الحساب موجود في أكثر من فرع — اضغط على الفرع لرؤية تفاصيل حسابه فيه. يُترك كل حساب في فرعه والقرار للإدارة.',
      tModbr:'✏️ أكثر الفروع تعديلاً للكروت',tEmpty:'⚠️ حسابات فُتحت ولم تودع',mods:'تعديل',perAcc:'لكل حساب',newAcc:'حساب جديد',empty0:'لا توجد تعديلات بعد',noDepLbl:'بدون إيداع',
      bestBroker:'🥇 أفضل بروكر',bestMktr:'🥇 أفضل مسوّق/ة',bestBranch:'🏆 أفضل فرع (حسابات جديدة)',newAccLbl:'حساب جديد',
      bestReferral:'🔗 أفضل المُحيلين',refAccLbl:'حساب جاء به',refPick:'اختر مُحيلاً لعرض الحسابات التي جاء بها 👈',refBrought:'حسابات جاء بها الحساب',refTotalComm:'إجمالي عمولة الإحالة',refAcc:'رقم الحساب المُحيل'},
    en:{lAcc:'Total Accounts',lDep:'Initial Deposit',lMon:'Monthly Deposit',lComm:'Total Commission',lCc:'CC Cards',lMod:'Modified',
      tGauge:'🎯 New Accounts Ratio',gaugeL:'new of total',tComm:'💰 Commission Split',tCc:'📞 Call Center Share',ccL:'of cards',tBranch:'🏢 Accounts by Branch',tMonthly:'📅 Accounts Opened by Branch (Monthly)',
      broker:'Broker',marketer:'Marketer',ext:'External',accounts:'Accounts',deposit:'Deposit (K)',noData:'No data',tb:'Dashboard',
      hTitle:'Commission Cards Analytics',hSub:'Overview of all accounts',lFrom:'From',lTo:'To',oFrom:'Earliest',oTo:'Latest',clr:'All',
      lMkt:'Marketers',lBrk:'Brokers',lCcComm:'Call-Center Commissions',lAvg:'Avg commission / account',
      lWalkin:'Visitor Clients',
      tAcq:'👤 Client Acquisition — Prospected vs Visitor', tAcqLink:'📊 Comparison report →',
      acqCenterL:'visitor of total',
      acqProspectedL:'Prospected', acqProspectedSub:'brought in by the marketers',
      acqWalkinL:'Visitor',        acqWalkinSub:'came on their own — different commission',
      calPick:'Pick period (month/year)',calFromLbl:'From:',calToLbl:'To:',calClear:'Clear',calApply:'Apply',
      ovTitle:'⚠️ Accounts over the commission cap ($7)',
      tNewsub:'🟢🔵 New vs. Sub Accounts — per Branch',
      tCeil:'🎯 Commission Cap — $7 per Account',ceilL:'Avg commission / account',
      tXbr:'🔁 Cross-branch duplicate accounts — monitoring',xbrNote:'The same account number appears in more than one branch — click a branch to see its details. Each account stays in its branch; the decision is management\'s.',
      tModbr:'✏️ Most-Modifying Branches',tEmpty:'⚠️ Opened Without Deposit',mods:'edits',perAcc:'per account',newAcc:'new accounts',empty0:'No modifications yet',noDepLbl:'no deposit',
      bestBroker:'🥇 Best Broker',bestMktr:'🥇 Best Marketer',bestBranch:'🏆 Best Branch (New Accounts)',newAccLbl:'new accounts',
      bestReferral:'🔗 Top Referrals',refAccLbl:'accounts brought',refPick:'Pick a referrer to see the accounts they brought 👈',refBrought:'Accounts brought by',refTotalComm:'Total referral commission',refAcc:'Referrer account'}};
  function L(){return (typeof curLang!=='undefined'?curLang:localStorage.getItem('wg_lang'))||'ar';}
  function t(k){return (T[L()]&&T[L()][k])||T.ar[k]||k;}
  function set(id,v){var e=document.getElementById(id);if(e&&v!==undefined)e.textContent=v;}
  function num(v){return parseFloat(v)||0;}
  function kk(n){n=num(n);return n>=1e6?'$'+(n/1e6).toFixed(1)+'M':n>=1000?'$'+(n/1000).toFixed(0)+'K':'$'+Math.round(n);}
  function E(s){return window.esc?esc(s):String(s);}
  var PAL=['#1AADBA','#22c97a','#f5a623','#7b68ee','#e0708a','#2563EB','#ff7a45','#26d4e8','#e05050','#4ecdc4','#95b8d1','#a06cd5'];
  // Vivid gradient pairs matching the reference infographic (red→pink, orange→yellow, ...)
  var GRADS=[['#e63946','#ff7a9c'],['#ff7a45','#ffd24c'],['#f1c40f','#22c97a'],['#1AADBA','#4ecdc4'],['#2563EB','#7b68ee'],['#22c97a','#a8e063'],['#7b68ee','#c084fc'],['#26d4e8','#1AADBA'],['#e05050','#ff7a45'],['#457b9d','#26d4e8']];
  // Render a list of ranked horizontal gradient bars into `el`.
  // items: [{name, value, sub}]  — sub is the small text shown at bar end (e.g. "37%").
  // Donut (circle) per item — infographic style: green=new, blue=sub, centre % = new ratio.
  function igDonuts(el, items, isEn){
    if(!el)return;
    if(!items||!items.length){el.innerHTML='<div style="text-align:center;padding:30px;color:var(--mu)">'+t('noData')+'</div>';return;}
    var R=34, C=2*Math.PI*R;
    el.innerHTML=items.map(function(b){
      var nw=num(b.nw), sb=num(b.sb), tot=nw+sb||1, np=Math.round(nw/tot*100);
      var nl=(nw/tot)*C, sl=(sb/tot)*C;
      return '<div class="ig-donut">'
        +'<svg viewBox="0 0 90 90" width="92" height="92" style="overflow:visible">'
        +'<circle cx="45" cy="45" r="'+R+'" fill="none" stroke="rgba(127,143,160,.18)" stroke-width="11"/>'
        +'<circle cx="45" cy="45" r="'+R+'" fill="none" stroke="#22c97a" stroke-width="11" stroke-linecap="round" stroke-dasharray="'+nl.toFixed(1)+' '+C.toFixed(1)+'" transform="rotate(-90 45 45)"/>'
        +'<circle cx="45" cy="45" r="'+R+'" fill="none" stroke="#2563EB" stroke-width="11" stroke-dasharray="'+sl.toFixed(1)+' '+C.toFixed(1)+'" stroke-dashoffset="'+(-nl).toFixed(1)+'" transform="rotate(-90 45 45)"/>'
        +'<text x="45" y="43" text-anchor="middle" font-size="19" font-weight="800" fill="#22c97a">'+np+'%</text>'
        +'<text x="45" y="59" text-anchor="middle" font-size="9.5" fill="#7d8ea0">'+tot.toLocaleString('en')+'</text>'
        +'</svg>'
        +'<div class="ig-donut-n">'+E(b.name)+'</div>'
        +'<div class="ig-donut-s"><span style="color:#22c97a">●'+nw.toLocaleString('en')+'</span> <span style="color:#2563EB">●'+sb.toLocaleString('en')+'</span></div>'
        +'</div>';
    }).join('')
      +'<div style="flex-basis:100%;text-align:center;margin-top:6px;font-size:11.5px;font-weight:700"><span style="color:#22c97a">● '+(isEn?'New':'جديد')+'</span> &nbsp; <span style="color:#2563EB">● '+(isEn?'Sub':'فرعي')+'</span></div>';
  }

  // Glassy frosted bars (same language as the Referrals report) — distinct sharp colour per
  // branch, frosted fill from the start (RTL=right), name + value at opposite ends.
  var BR_PAL=['#0E8A99','#6D3FD4','#1A8E4F','#C12B5E','#B25A0E','#1F66C9','#0E9488','#8A2BE2','#C0392B','#2D6A4F'];
  function gradBars(el, items){
    if(!el)return;
    if(!items||!items.length){el.innerHTML='<div style="text-align:center;padding:30px;color:var(--mu)">'+t('noData')+'</div>';return;}
    var max=Math.max.apply(null,items.map(function(i){return num(i.value);}))||1;
    el.innerHTML=items.map(function(it,i){
      var w=Math.max(8,Math.round(num(it.value)/max*100)), c=BR_PAL[i%BR_PAL.length];
      return '<div style="position:relative;display:flex;align-items:center;justify-content:space-between;height:44px;border-radius:12px;margin-bottom:11px;background:rgba(127,143,160,.10);border:1px solid rgba(127,143,160,.22);overflow:hidden">'+
        '<i style="position:absolute;top:0;bottom:0;right:0;width:'+w+'%;background:'+c+'29;border:1.5px solid '+c+';border-radius:12px;-webkit-backdrop-filter:blur(9px) saturate(150%);backdrop-filter:blur(9px) saturate(150%);box-shadow:inset 0 1px 0 rgba(255,255,255,.22)"></i>'+
        '<span style="position:relative;z-index:1;padding:0 13px;display:flex;align-items:center;gap:9px;font-weight:800;font-size:13.5px;color:var(--tx)">'+
          '<span style="display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:50%;background:'+c+';color:#fff;font-weight:900;font-size:11px;flex-shrink:0">'+(i+1)+'</span>'+E(it.name)+'</span>'+
        '<span style="position:relative;z-index:1;padding:0 14px;font-weight:900;font-size:13.5px;color:'+c+';white-space:nowrap">'+E(num(it.value).toLocaleString('en'))+(it.sub?' <span style="opacity:.75;font-size:11.5px">('+it.sub+')</span>':'')+'</span>'+
      '</div>';
    }).join('');
  }
  var ch={},DATA=null,tickC='#7aa0bf',gridC='rgba(255,255,255,.06)';
  function mk(id,cfg){if(ch[id]){ch[id].destroy();delete ch[id];}var e=document.getElementById(id);if(e&&window.Chart)ch[id]=new Chart(e,cfg);}

  function applyLang(){
    set('ig-l-acc',t('lAcc'));set('ig-l-dep',t('lDep'));set('ig-l-mon',t('lMon'));set('ig-l-comm',t('lComm'));set('ig-l-cc',t('lCc'));set('ig-l-mod',t('lMod'));
    set('ig-t-gauge',t('tGauge'));set('ig-gauge-l',t('gaugeL'));set('ig-t-comm',t('tComm'));set('ig-t-cc',t('tCc'));set('ig-cc-l',t('ccL'));set('ig-t-branch',t('tBranch'));set('ig-t-monthly',t('tMonthly'));
    set('ig-h-title',t('hTitle'));set('ig-h-sub',t('hSub'));set('ig-l-from',t('lFrom'));set('ig-l-to',t('lTo'));set('ig-o-from',t('oFrom'));set('ig-o-to',t('oTo'));set('ig-clr-l',t('clr'));set('ig-t-modbr',t('tModbr'));set('ig-t-empty',t('tEmpty'));
    set('ig-l-mkt',t('lMkt'));set('ig-l-brk',t('lBrk'));set('ig-l-cccomm',t('lCcComm'));set('ig-l-avg',t('lAvg'));
    set('ig-l-walkin',t('lWalkin'));
    var _al=document.getElementById('ig-t-acq-link'); if(_al) _al.textContent=t('tAcqLink');
    // Keep the acq panel title but preserve the link node inside it
    (function(){ var el=document.getElementById('ig-t-acq'); if(!el) return; var link=document.getElementById('ig-t-acq-link'); el.childNodes.forEach(function(n){ if(n.nodeType===3) n.remove(); }); el.insertBefore(document.createTextNode(t('tAcq')+' '), link); })();
    set('ig-acq-l',t('acqCenterL'));
    set('ig-acq-p-l',t('acqProspectedL')); set('ig-acq-p-sub',t('acqProspectedSub'));
    set('ig-acq-w-l',t('acqWalkinL'));     set('ig-acq-w-sub',t('acqWalkinSub'));
    set('ig-cal-chip-l',t('calPick'));set('ig-cal-from-lbl',t('calFromLbl'));set('ig-cal-to-lbl',t('calToLbl'));set('ig-cal-btn-clr',t('calClear'));set('ig-cal-btn-ok',t('calApply'));
    set('ig-ol-title',t('ovTitle'));set('ig-t-newsub',t('tNewsub'));set('ig-t-ceil',t('tCeil'));set('ig-ceil-l',t('ceilL'));
    set('ig-t-xbr-txt',t('tXbr'));set('ig-xbr-note',t('xbrNote'));
    var tb=document.querySelector('.tb-title');if(tb)tb.textContent=t('tb');
    if(DATA)render(DATA);
  }
  var _o=window.applyLang;window.applyLang=function(l){if(_o)_o(l);try{applyLang();}catch(e){console.warn(e);}};

  /* ── Month-range calendar (same component as the custom-reports screen) ── */
  var _igCY=new Date().getFullYear(), _igTab='from', _igFrom=null, _igTo=null;
  var IG_M=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  function _igLbl(o){return o?IG_M[o.m]+' '+o.y:'—';}
  function _igIdx(o){return o.y*12+o.m;}
  function igOpts(){
    // move the calendar OUT of the blurred header (escapes its stacking context) so it always renders on top
    var c=document.getElementById('ig-cal');
    if(c && c.parentNode!==document.body){ document.body.appendChild(c); }
  }
  function _igPlace(){
    var c=document.getElementById('ig-cal'), btn=document.getElementById('ig-cal-chip'); if(!c||!btn) return;
    var r=btn.getBoundingClientRect(), w=c.offsetWidth||380;
    var left=Math.min(Math.max(8, r.right-w), window.innerWidth-w-8);   // align right edge to chip, clamp
    c.style.left=left+'px'; c.style.right='auto'; c.style.top=(r.bottom+8)+'px';
  }
  window.igCalToggle=function(){
    var c=document.getElementById('ig-cal'); var willOpen=!c.classList.contains('open');
    c.classList.toggle('open');
    if(willOpen){ igCalRender(); _igPlace(); }
  };
  window.addEventListener('resize',function(){var c=document.getElementById('ig-cal');if(c&&c.classList.contains('open'))_igPlace();});
  window.igCalTab=function(w){_igTab=w;document.getElementById('ig-cal-tab-from').classList.toggle('on',w==='from');document.getElementById('ig-cal-tab-to').classList.toggle('on',w==='to');};
  window.igCalYear=function(d){_igCY+=d;igCalRender();};
  function igCalRender(){
    document.getElementById('ig-cal-year').textContent=_igCY;
    document.getElementById('ig-cal-from-v').textContent=_igLbl(_igFrom);
    document.getElementById('ig-cal-to-v').textContent=_igLbl(_igTo);
    document.getElementById('ig-cal-grid').innerHTML=IG_M.map(function(m,i){
      var o={y:_igCY,m:i},idx=_igIdx(o),cls='';
      if(_igFrom&&idx===_igIdx(_igFrom))cls='f';else if(_igTo&&idx===_igIdx(_igTo))cls='t';
      else if(_igFrom&&_igTo&&idx>_igIdx(_igFrom)&&idx<_igIdx(_igTo))cls='in';
      return '<div class="ig-cal-m '+cls+'" onclick="igCalPick('+i+')">'+m+'</div>';
    }).join('');
  }
  window.igCalPick=function(i){
    var o={y:_igCY,m:i};
    if(_igTab==='from'){_igFrom=o;_igTab='to';igCalTab('to');}else{_igTo=o;}
    if(_igFrom&&_igTo&&_igIdx(_igFrom)>_igIdx(_igTo)){var t=_igFrom;_igFrom=_igTo;_igTo=t;}
    igCalRender();
  };
  window.igCalClear=function(){_igFrom=null;_igTo=null;_igTab='from';igCalTab('from');igCalRender();};
  window.igCalApply=function(){
    if(!_igFrom)return;
    var to=_igTo||_igFrom;
    document.getElementById('ig-cal-chip-l').textContent=_igLbl(_igFrom)+' → '+_igLbl(to);
    document.getElementById('ig-cal').classList.remove('open');
    load();
  };
  document.addEventListener('click',function(e){var cal=document.getElementById('ig-cal'),btn=document.getElementById('ig-cal-chip');if(cal&&cal.classList.contains('open')&&!cal.contains(e.target)&&btn&&!btn.contains(e.target))cal.classList.remove('open');});
  // "2025-01" (month input) -> "Jan 2025" (format the API/data understand)
  function _m2api(v){ if(!v) return ''; var p=String(v).split('-'); if(p.length<2) return v;
    var d=new Date(parseInt(p[0]),parseInt(p[1])-1,1); return d.toLocaleString('en-US',{month:'short'})+' '+p[0]; }
  window.igReload=function(){load();};
  window.igClear=function(){_igFrom=null;_igTo=null;_igTab='from';var l=document.getElementById('ig-cal-chip-l');if(l)l.textContent=t('calPick');load();};

  // Cross-branch duplicate accounts — monitoring list (loaded once, independent of the period filter)
  function igCrossBranch(){
    var wrap=document.getElementById('ig-xbr-wrap'),box=document.getElementById('ig-xbr');if(!wrap||!box)return;
    api('GET','/cards/cross-branch').then(function(r){
      if(!r||!r.data||!r.data.length){wrap.style.display='none';return;}
      var isEn=L()==='en';
      wrap.style.display='';
      var ct=document.getElementById('ig-xbr-count');if(ct)ct.textContent='('+r.count.toLocaleString('en')+')';
      var RL=isEn?{broker:'Broker',marketer1:'Int. Marketer 1',marketer2:'Int. Marketer 2',external:'External Mktr',referral:'Referral'}
                 :{broker:'بروكر',marketer1:'مسوّق داخلي 1',marketer2:'مسوّق داخلي 2',external:'مسوّق خارجي',referral:'إحالة'};
      // Saturated, high-contrast, clearly-distinct hues — one sharp colour per branch.
      var PAL=['#0E8A99','#6D3FD4','#1A8E4F','#C12B5E','#B25A0E','#1F66C9','#8A2BE2','#0E9488','#C0392B','#2D6A4F'];
      var side=isEn?'left':'right';
      // ONE flat table. Account & branch cells are merged (rowspan); each person = one row.
      var rowsHtml=r.data.map(function(a){
        var acctRows=a.branches.reduce(function(s,b){return s+Math.max((b.people||[]).length,1);},0);
        var acctShown=false;
        return a.branches.map(function(b){
          var rawn=(isEn?(b.name_en||b.name_ar):(b.name_ar||b.name_en))||'';
          var nm=E(rawn),_h=0; for(var _k=0;_k<rawn.length;_k++){_h=(_h*31+rawn.charCodeAt(_k))>>>0;}
          var col=PAL[_h%PAL.length];   // stable colour per branch name
          var ppl=(b.people||[]);
          var pn=Math.max(ppl.length,1);
          var brShown=false;
          return (ppl.length?ppl:[null]).map(function(p){
            var isAcctFirst=!acctShown, tds='';
            if(!acctShown){
              tds+='<td rowspan="'+acctRows+'" style="padding:9px 10px;vertical-align:top;border-'+side+':3px solid var(--pri2);font-family:monospace;font-weight:900;color:var(--pri2);font-size:14px;white-space:nowrap">#'+E(String(a.account_number))
                +' <span style="display:inline-flex;align-items:center;justify-content:center;min-width:19px;height:19px;border-radius:50%;background:#7b68ee;color:#fff;font-weight:900;font-size:10px;vertical-align:middle">'+a.branch_count+'</span></td>';
              acctShown=true;
            }
            if(!brShown){
              tds+='<td rowspan="'+pn+'" style="padding:9px 10px;vertical-align:top;background:'+col+'1F;border-'+side+':4px solid '+col+';white-space:nowrap">'
                +'<div style="display:flex;align-items:center;gap:7px">'
                  +'<a href="/cards/'+b.id+'/edit" title="'+(isEn?'Open card':'فتح الكرت')+'" style="background:'+col+';color:#fff;font-weight:800;font-size:12.5px;padding:4px 11px;border-radius:9px;text-decoration:none;box-shadow:0 2px 7px '+col+'66">🏢 '+nm+'</a>'
                  +'<a href="/cards/'+b.id+'/edit" title="'+(isEn?'Edit card':'تعديل الكرت')+'" style="text-decoration:none;font-size:13px;background:rgba(245,168,40,.18);border:1px solid rgba(245,168,40,.55);border-radius:7px;padding:2px 7px">✏️</a>'
                  +'<a href="#" onclick="igXbrDelete(event,'+b.id+',\''+E(String(a.account_number))+'\',\''+nm.replace(/'/g,"")+'\')" title="'+(isEn?'Delete this branch\'s card':'حذف كرت هذا الفرع')+'" style="text-decoration:none;font-size:13px;background:rgba(232,69,69,.18);border:1px solid rgba(232,69,69,.6);border-radius:7px;padding:2px 7px">🗑</a>'
                +'</div>'
                +'<div style="color:var(--mu);font-size:10.5px;margin-top:5px;font-weight:700">'+E(b.month||'')+' · '+(isEn?'Total':'إجمالي')+' <b style="color:'+col+'">$'+(+b.total_commission).toFixed(1)+'</b></div></td>';
              brShown=true;
            }
            if(p){
              tds+='<td style="padding:8px 10px;color:var(--mu);font-size:11px;white-space:nowrap">'+RL[p.role]+'</td>'
                  +'<td style="padding:8px 10px;font-weight:700;color:var(--tx);font-size:12.5px">'+E(p.name)+'</td>'
                  +'<td style="padding:8px 10px;font-family:monospace;font-weight:800;color:'+col+';white-space:nowrap;text-align:'+side+'">$'+(+p.commission).toFixed(1)+'</td>';
            }else{
              tds+='<td colspan="3" style="padding:9px 10px;color:var(--mu);font-style:italic;font-size:12px">'+(isEn?'Self / no employees':'ذاتي / لا موظفين')+'</td>';
            }
            return '<tr style="border-top:'+(isAcctFirst?'2px solid var(--brd2)':'1px solid var(--brd1)')+'">'+tds+'</tr>';
          }).join('');
        }).join('');
      }).join('');
      box.innerHTML='<table style="width:100%;border-collapse:collapse;font-size:12.5px">'
        +'<thead><tr style="text-align:'+side+';color:var(--mu);font-size:11px;text-transform:uppercase;position:sticky;top:0;background:var(--card-bg);z-index:1">'
        +'<th style="padding:9px 10px">'+(isEn?'Account':'الحساب')+'</th>'
        +'<th style="padding:9px 10px">'+(isEn?'Branch':'الفرع')+'</th>'
        +'<th style="padding:9px 10px">'+(isEn?'Role':'الدور')+'</th>'
        +'<th style="padding:9px 10px">'+(isEn?'Employee':'الموظف')+'</th>'
        +'<th style="padding:9px 10px;text-align:'+side+'">'+(isEn?'Commission':'العمولة')+'</th></tr></thead>'
        +'<tbody>'+rowsHtml+'</tbody></table>';
    }).catch(function(){wrap.style.display='none';});
  }

  // Delete one branch's copy of a duplicated account (Finance Admin only — this panel is FA-only).
  window.igXbrDelete=function(ev,id,acct,branch){
    if(ev&&ev.preventDefault)ev.preventDefault();
    var isEn=L()==='en';
    var ok=confirm(isEn
      ? 'Delete card #'+acct+' from branch "'+branch+'"?\nThis removes it from that branch only.'
      : 'حذف الكرت رقم '+acct+' من فرع "'+branch+'"؟\nسيُحذف من هذا الفرع فقط.');
    if(!ok)return;
    api('DELETE','/cards/'+id).then(function(r){
      if(r&&r.success){ if(window.toast)toast(isEn?'Card deleted':'تم حذف الكرت','success'); igCrossBranch(); }
      else { if(window.toast)toast((r&&r.message)||(isEn?'Delete failed':'تعذّر الحذف'),'error'); }
    }).catch(function(){ if(window.toast)toast(isEn?'Delete failed':'تعذّر الحذف','error'); });
  };

  // $7 ceiling violations modal
  window.igOlClose=function(){var m=document.getElementById('ig-ol-modal');if(m)m.style.display='none';};
  window.igOverLimit=function(){
    var m=document.getElementById('ig-ol-modal'),b=document.getElementById('ig-ol-body');if(!m||!b)return;
    var isEn=L()==='en';
    m.style.display='flex';
    b.innerHTML='<div style="text-align:center;padding:30px"><span class="ig-spin"></span></div>';
    api('GET','/cards/over-limit').then(function(r){
      if(!r||!r.rows||!r.rows.length){b.innerHTML='<div style="text-align:center;padding:30px;color:#22c97a;font-weight:800">✅ '+(isEn?'No violations':'لا توجد تجاوزات')+'</div>';return;}
      var head='<table style="width:100%;border-collapse:collapse;font-size:12.5px"><thead><tr style="color:var(--mu);text-align:right">'
        +'<th style="padding:6px">'+(isEn?'Account':'الحساب')+'</th><th style="padding:6px">'+(isEn?'Branch':'الفرع')+'</th><th style="padding:6px">'+(isEn?'Broker':'بروكر')+'</th><th style="padding:6px">'+(isEn?'Marketer':'مسوّق')+'</th><th style="padding:6px">CC</th><th style="padding:6px">'+(isEn?'Total':'الإجمالي')+'</th><th></th></tr></thead><tbody>';
      var body=r.rows.map(function(c){
        var ccv=(num(c.cc_agent_commission)+num(c.cc_manager_commission));
        var tt=num(c.total_comm);
        return '<tr style="border-top:1px solid var(--brd1)">'
          +'<td style="padding:7px 6px;font-family:monospace;font-weight:800;color:var(--pri2)">'+E(String(c.account_number))+'</td>'
          +'<td style="padding:7px 6px">'+E(isEn?(c.branch_en||c.branch_ar||'—'):(c.branch_ar||'—'))+'</td>'
          +'<td style="padding:7px 6px">'+E(c.broker_name||'—')+'</td>'
          +'<td style="padding:7px 6px">'+E(c.marketer_name||'—')+'</td>'
          +'<td style="padding:7px 6px;font-family:monospace">$'+ccv.toFixed(1)+'</td>'
          +'<td style="padding:7px 6px;font-family:monospace;font-weight:900;color:#e05050">$'+tt.toFixed(2)+'</td>'
          +'<td style="padding:7px 6px"><a href="/cards/'+c.id+'/edit" style="color:#f5a623;text-decoration:none">✏️</a></td></tr>';
      }).join('');
      b.innerHTML=head+body+'</tbody></table>'+(r.count>=500?'<div style="text-align:center;color:var(--mu);font-size:11px;padding:8px">'+(isEn?'Showing first 500':'يُعرض أول 500')+'</div>':'');
    }).catch(function(){b.innerHTML='<div style="text-align:center;padding:30px;color:#e05050">'+(isEn?'Failed to load':'تعذّر التحميل')+'</div>';});
  };

  function chartTheme(){
    var light=document.documentElement.getAttribute('data-theme')==='light';
    return {
      pri:'#1AADBA', gr:'#1ECC80', pu:'#7b68ee', or:'#F5A828',
      track: light ? '#D7E3EE' : 'rgba(255,255,255,.07)',   // empty-ring, visible in both themes
      seg:   light ? '#FFFFFF' : 'rgba(15,25,40,.55)',       // segment separators = card bg
      tx:    light ? '#243447' : '#dfe7ef',                  // axis/legend text
      mu:    light ? '#6b7a8d' : '#8aa0b5',                  // muted ticks
      grid:  light ? 'rgba(0,0,0,.06)' : 'rgba(255,255,255,.06)'
    };
  }
  // Re-render charts when the theme switches (so colors stay harmonious live)
  try{ new MutationObserver(function(){ if(typeof DATA!=='undefined' && DATA) render(DATA); })
        .observe(document.documentElement,{attributes:true,attributeFilter:['data-theme']}); }catch(e){}
  function render(r){
    var isEn=L()==='en',tot=r.totals||{},bm=r.by_month||[],bb=r.by_branch||[];
    var TH=chartTheme();
    var total=num(tot.count),totComm=num(tot.bc)+num(tot.mc)+num(tot.ec);
    var _CM=r.commission||{};
    set('ig-acc',(tot.count||0).toLocaleString('en'));set('ig-mkt',num(_CM.marketers).toLocaleString('en'));set('ig-brk',num(_CM.brokers).toLocaleString('en'));set('ig-cccomm',kk(_CM.cc||0));set('ig-avg','$'+num(_CM.avg).toFixed(1));set('ig-comm',kk(_CM.total||totComm));set('ig-cc',(tot.cc||0).toLocaleString('en'));set('ig-mod',(tot.mod||0).toLocaleString('en'));set('ig-walkin',num(tot.walkin).toLocaleString('en'));

    // Acquisition type donut — prospected (marketer-brought) vs walk-in (visitor)
    var _wk=num(tot.walkin), _pr=num(tot.prospected); if(!_pr && !_wk && total) _pr=total; // backfill for pre-migration
    var _acqTot=_wk+_pr, _pctW=_acqTot?Math.round(_wk/_acqTot*100):0, _pctP=_acqTot?100-_pctW:0;
    set('ig-acq-v', _pctW+'%');
    set('ig-acq-p-v', _pr.toLocaleString('en'));
    set('ig-acq-w-v', _wk.toLocaleString('en'));
    set('ig-acq-p-pct', _pctP+'%');
    set('ig-acq-w-pct', _pctW+'%');
    mk('ig-acq-c',{type:'doughnut',data:{labels:[isEn?'Prospected':'مُستقطَب', isEn?'Visitor':'زائر'],datasets:[{data:[_pr,_wk],backgroundColor:['#1AADBAcc','#c2761acc'],borderWidth:3,borderColor:TH.bg,hoverOffset:6}]},
      options:{cutout:'64%',plugins:{legend:{display:false},tooltip:{callbacks:{label:function(ctx){return ctx.label+': '+ctx.parsed.toLocaleString('en')+' ('+(_acqTot?Math.round(ctx.parsed/_acqTot*100):0)+'%)';}}}},animation:{animateRotate:true}}});

    var sbc=document.getElementById('sb-cards-count');if(sbc)sbc.textContent=(tot.count||0).toLocaleString('en');
    var sbcc=document.getElementById('sb-cc-count');if(sbcc)sbcc.textContent=(tot.cc||0).toLocaleString('en');
    var sbm=document.getElementById('sb-mod-count');if(sbm)sbm.textContent=(tot.mod||0);
    insights(tot,bb,totComm,isEn);
    renderLeaderboards(r,isEn);

    // GAUGE: new ratio (semicircle)
    var nwsb=num(tot.new)+num(tot.sub),nr=nwsb?Math.round(num(tot.new)/nwsb*100):0;
    set('ig-gauge-v',nr+'%');
    var _pNew=nwsb?Math.round(num(tot.new)/nwsb*100):0, _pSub=nwsb?100-_pNew:0;
    var gc=document.getElementById('ig-gauge-counts');
    if(gc){ gc.innerHTML=
      '<span style="display:inline-flex;align-items:center;gap:5px;font-size:12.5px;font-weight:900;color:#22c97a;background:rgba(34,201,122,.14);border:1.5px solid rgba(34,201,122,.45);border-radius:9px;padding:4px 11px">🟢 '+num(tot.new).toLocaleString('en')+' '+(isEn?'New':'جديد')+' · '+_pNew+'%</span>'+
      '<span style="display:inline-flex;align-items:center;gap:5px;font-size:12.5px;font-weight:900;color:#2563EB;background:rgba(37,99,235,.14);border:1.5px solid rgba(37,99,235,.45);border-radius:9px;padding:4px 11px">🔵 '+num(tot.sub).toLocaleString('en')+' '+(isEn?'Sub':'فرعي')+' · '+_pSub+'%</span>'; }
    mk('ig-gauge-c',{type:'doughnut',data:{datasets:[{data:[nr,100-nr],backgroundColor:[TH.gr,TH.track],borderWidth:0}]},
      options:{rotation:-90,circumference:180,cutout:'74%',plugins:{legend:{display:false},tooltip:{enabled:false}},animation:{animateRotate:true}}});

    // COMMISSION donut + legend (broker / marketer / external / CC / referral)
    var CM=r.commission||{};
    var cd=[num(CM.broker),num(CM.marketer),num(CM.external),num(CM.cc),num(CM.referral)],
        cc=['#0E7A88','#16A34A','#7C3AED','#F59E0B','#E11D48'],
        cn=[t('broker'),t('marketer'),t('ext'),'CC',isEn?'Referral':'إحالة'];
    var totCM=cd.reduce(function(s,v){return s+v;},0)||1;
    mk('ig-comm-c',{type:'doughnut',data:{labels:cn,datasets:[{data:cd,backgroundColor:cc.map(function(x){return x+'dd';}),borderWidth:3,borderColor:TH.seg}]},
      options:{responsive:true,maintainAspectRatio:false,cutout:'62%',plugins:{legend:{display:false},tooltip:{callbacks:{label:function(c){return ' '+kk(c.raw);}}}}}});
    var leg=document.getElementById('ig-comm-leg');if(leg){leg.innerHTML=cd.map(function(v,i){var p=Math.round(v/totCM*100);return '<div class="ig-leg-i"><span class="ig-leg-d" style="background:'+cc[i]+'"></span><span class="ig-leg-n">'+cn[i]+' <b style="color:'+cc[i]+'">'+p+'%</b></span><span class="ig-leg-v">'+kk(v)+'</span></div>';}).join('');}

    // $7 CEILING gauge (avg commission per account) + over-limit alert
    var avg=num(CM.avg),avgP=Math.min(100,Math.round(avg/7*100)),over7=num(CM.over7);
    var ceilCol=avg>=6.5?'#e05050':avg>=5?'#f5a623':'#22c97a';
    var cv=document.getElementById('ig-ceil-v');if(cv){cv.textContent='$'+avg.toFixed(1);cv.style.color=ceilCol;}
    mk('ig-ceil-c',{type:'doughnut',data:{datasets:[{data:[avgP,100-avgP],backgroundColor:[ceilCol,TH.track],borderWidth:0}]},
      options:{rotation:-90,circumference:180,cutout:'74%',plugins:{legend:{display:false},tooltip:{enabled:false}},animation:{animateRotate:true}}});
    var al=document.getElementById('ig-ceil-alert');if(al){al.innerHTML=over7>0
      ? '<div onclick="window.igOverLimit()" title="'+(isEn?'View accounts':'عرض الحسابات')+'" style="cursor:pointer;display:flex;align-items:center;gap:8px;background:rgba(224,80,80,.12);border:1px solid rgba(224,80,80,.32);border-radius:10px;padding:9px 12px;color:#e05050;font-weight:800;font-size:12.5px"><span style="font-size:18px">⚠️</span> '+over7.toLocaleString('en')+' '+(isEn?'accounts exceed $7 — click to view':'حساب تجاوز سقف $7 — اضغط للعرض')+' <span style="margin-right:auto">🔎</span></div>'
      : '<div style="display:flex;align-items:center;gap:8px;background:rgba(34,201,122,.10);border:1px solid rgba(34,201,122,.25);border-radius:10px;padding:9px 12px;color:#22c97a;font-weight:800;font-size:12.5px"><span style="font-size:16px">✅</span> '+(isEn?'All accounts within $7':'كل الحسابات ضمن سقف $7')+'</div>';}

    // NEW vs SUB per branch — circle (donut) per branch, infographic style
    igDonuts(document.getElementById('ig-newsub'),
      bb.slice().sort(function(a,b){return num(b.cnt)-num(a.cnt);}).map(function(b){
        return {name:isEn?(b.nen||b.nar||'—'):(b.nar||'—'), nw:num(b.newc), sb:num(b.subc)};
      }), isEn);

    // CC ring (center %)
    var ccp=total?Math.round(num(tot.cc)/total*100):0;set('ig-cc-v',ccp+'%');
    mk('ig-cc-c',{type:'doughnut',data:{datasets:[{data:[ccp,100-ccp],backgroundColor:[TH.pu,TH.track],borderWidth:0}]},
      options:{responsive:true,maintainAspectRatio:false,cutout:'76%',plugins:{legend:{display:false},tooltip:{enabled:false}}}});

    // BRANCHES — horizontal gradient bars. A manager only has ONE branch (always 100%) — a
    // misleading "best branch" signal — so hide this panel for managers and widen the monthly one.
    if(IS_MGR()){
      var _bp=document.getElementById('ig-panel-branch'); if(_bp) _bp.style.display='none';
      var _pm=document.getElementById('ig-panel-monthly'); if(_pm) _pm.style.gridColumn='1 / -1';
    }else{
      var brItems=bb.slice().sort(function(a,b){return num(b.cnt)-num(a.cnt);}).map(function(b){
        var c=num(b.cnt),p=total?Math.round(c/total*100):0;
        return {name:isEn?(b.nen||b.nar||'—'):(b.nar||'—'),value:c,sub:p+'%'};
      });
      gradBars(document.getElementById('ig-branches'),brItems);
    }

    // MONTHLY — accounts opened per month.
    var bbm=r.by_branch_month||[];
    if(IS_MGR()){
      // ── ONE unified branch dashboard: KPI chips + a stacked monthly bar (new vs sub) ──
      var mt=document.getElementById('ig-t-monthly'); if(mt) mt.textContent=isEn?'📊 Accounts opened — monthly & new/sub mix':'📊 الحسابات المفتوحة — شهريًا ونسبة الجديد/الفرعي';
      var nsP=document.getElementById('ig-panel-newsub'); if(nsP) nsP.style.display='none';   // merged in here
      var mrows=(bm||[]).slice();
      var totNew=num(tot.new),totSub=num(tot.sub),totAll=totNew+totSub,pNew=totAll?Math.round(totNew/totAll*100):0,pSub=totAll?100-pNew:0;
      var _peakV=0,_peakMo='—'; mrows.forEach(function(m){ if(num(m.cnt)>_peakV){_peakV=num(m.cnt);_peakMo=m.month;} });
      var kchip=function(lab,val,sub,col){return '<div style="background:var(--bg2);border:1px solid var(--brd1);border-radius:12px;padding:11px 12px;text-align:center">'
        +'<div style="font-size:10.5px;color:var(--mu);font-weight:700;margin-bottom:4px">'+lab+'</div>'
        +'<div style="font-size:20px;font-weight:900;color:'+col+';line-height:1.1">'+val+'</div>'
        +(sub?'<div style="font-size:10.5px;color:var(--mu);margin-top:2px">'+sub+'</div>':'')+'</div>';};
      var insEl=document.getElementById('ig-month-insight');
      if(insEl){
        insEl.style.background='transparent';insEl.style.border='none';insEl.style.padding='0';
        insEl.innerHTML='<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:6px">'
          +kchip(isEn?'Total accounts':'إجمالي الحسابات',totAll.toLocaleString('en'),mrows.length+' '+(isEn?'months':'شهر'),'var(--pri2)')
          +kchip(isEn?'New':'جديد',totNew.toLocaleString('en'),pNew+'%','#22c97a')
          +kchip(isEn?'Sub':'فرعي',totSub.toLocaleString('en'),pSub+'%','#2563EB')
          +kchip(isEn?'Peak month':'أعلى شهر',_peakV.toLocaleString('en'),_peakMo,'#f5a623')
          +'</div>';
      }
      if(!mrows.length){ var _cc0=document.getElementById('ig-month-c'); if(_cc0&&_cc0.parentElement) _cc0.parentElement.innerHTML='<div style="text-align:center;color:var(--mu);padding:30px">'+t('noData')+'</div>'; }
      else mk('ig-month-c',{type:'bar',
        data:{labels:mrows.map(function(m){return m.month;}),datasets:[
          {label:(isEn?'New':'جديد'),data:mrows.map(function(m){return num(m.newc);}),backgroundColor:'#22c97a',borderRadius:5,stack:'a',maxBarThickness:34},
          {label:(isEn?'Sub':'فرعي'),data:mrows.map(function(m){return num(m.subc);}),backgroundColor:'#2563EB',borderRadius:5,stack:'a',maxBarThickness:34}
        ]},
        options:{responsive:true,maintainAspectRatio:false,interaction:{mode:'index',intersect:false},
          plugins:{legend:{display:true,position:'bottom',labels:{color:tickC,font:{size:11},boxWidth:12,boxHeight:12,padding:14,usePointStyle:true}},
            tooltip:{padding:10,callbacks:{footer:function(items){var s=items.reduce(function(a,b){return a+num(b.parsed.y);},0);return (isEn?'Total: ':'الإجمالي: ')+s.toLocaleString('en');}}}},
          scales:{x:{stacked:true,ticks:{color:tickC,font:{size:9},maxRotation:0,autoSkip:true,maxTicksLimit:12},grid:{display:false}},
            y:{stacked:true,ticks:{color:tickC,font:{size:9},precision:0},grid:{color:gridC},beginAtZero:true}}}
      });
    }else{
      // Finance Admin: a clean, year-filtered monthly view (the all-time chart was unreadable).
      _IGYEAR.bm = bm; _IGYEAR.isEn = isEn;
      var yrs = {}; bm.forEach(function(m){ var y=String(m.month||'').match(/\d{4}/); if(y) yrs[y[0]]=true; });
      var years = Object.keys(yrs).sort();                          // ascending
      var sel = document.getElementById('ig-month-year');
      if(sel){
        var cur = sel.value;
        var def = (cur && yrs[cur]) ? cur : (years.length ? years[years.length-1] : '');
        sel.innerHTML = '<option value="__all">'+(isEn?'All years':'كل السنوات')+'</option>'
          + years.map(function(y){return '<option value="'+y+'"'+(y===def?' selected':'')+'>'+y+'</option>';}).join('');
        sel.value = def;
      }
      igRenderYear((sel && sel.value) || '__all');
    }

    // MOST-MODIFYING branches — horizontal gradient bars
    var modb=bb.filter(function(b){return num(b.modc)>0;}).slice().sort(function(a,b){return num(b.modc)-num(a.modc);});
    var modEl=document.getElementById('ig-modbranches');
    if(modb.length){
      gradBars(modEl,modb.map(function(b){var m=num(b.modc),c=num(b.cnt),p=c?Math.round(m/c*100):0;
        return {name:isEn?(b.nen||b.nar||'—'):(b.nar||'—'),value:m,sub:p+'%'};}));
    }else{
      modEl.innerHTML='<div style="text-align:center;padding:30px;color:var(--mu)">'+t('empty0')+'</div>';
    }

  }

  // ── Year-filtered monthly view (Finance Admin) ──
  var _IGYEAR = { bm:[], isEn:false };
  var _MONABBR = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  window.igYearChange=function(){ var s=document.getElementById('ig-month-year'); igRenderYear(s?s.value:'__all'); };
  function igRenderYear(year){
    var bm=_IGYEAR.bm||[], isEn=_IGYEAR.isEn;
    var labels=[], dNew=[], dSub=[], dTot=[];
    if(year==='__all'){
      var byY={};
      bm.forEach(function(m){ var ym=String(m.month||'').match(/(\d{4})/); if(!ym)return; var y=ym[1];
        if(!byY[y])byY[y]={n:0,s:0,t:0}; byY[y].n+=num(m.newc); byY[y].s+=num(m.subc); byY[y].t+=num(m.cnt); });
      Object.keys(byY).sort().forEach(function(y){ labels.push(y); dNew.push(byY[y].n); dSub.push(byY[y].s); dTot.push(byY[y].t); });
    } else {
      var map={};
      bm.forEach(function(m){ var s=String(m.month||''); if(s.indexOf(year)<0)return;
        var mo=s.replace(/[^A-Za-z]/g,'').slice(0,3); map[mo]={n:num(m.newc),s:num(m.subc),t:num(m.cnt)}; });
      for(var i=0;i<12;i++){ var d=map[_MONABBR[i]]||{n:0,s:0,t:0}; labels.push(_MONABBR[i]); dNew.push(d.n); dSub.push(d.s); dTot.push(d.t); }
    }
    var grand=dTot.reduce(function(a,b){return a+b;},0);
    var peak=Math.max.apply(null,dTot.concat([0])), pi=dTot.indexOf(peak);
    var gN=dNew.reduce(function(a,b){return a+b;},0), gS=dSub.reduce(function(a,b){return a+b;},0);
    var pNew=(gN+gS)?Math.round(gN/(gN+gS)*100):0;
    var insEl=document.getElementById('ig-month-insight');
    if(insEl){
      insEl.innerHTML = grand
        ? (isEn
           ? ('Opened <b style="color:#22C4D4">'+grand.toLocaleString('en')+'</b> · '+pNew+'% new · Peak <b>'+(labels[pi]||'—')+'</b> ('+peak.toLocaleString('en')+')')
           : ('المفتوحة <b style="color:#22C4D4">'+grand.toLocaleString('en')+'</b> · '+pNew+'% جديد · الأعلى <b>'+(labels[pi]||'—')+'</b> ('+peak.toLocaleString('en')+')'))
        : (isEn?'No data for this period':'لا بيانات لهذه الفترة');
    }
    mk('ig-month-c',{type:'bar',
      data:{labels:labels,datasets:[
        {label:(isEn?'New':'جديد'),data:dNew,backgroundColor:'#22c97a',borderRadius:5,stack:'a',maxBarThickness:40},
        {label:(isEn?'Sub':'فرعي'),data:dSub,backgroundColor:'#2563EB',borderRadius:5,stack:'a',maxBarThickness:40}
      ]},
      options:{responsive:true,maintainAspectRatio:false,interaction:{mode:'index',intersect:false},
        plugins:{legend:{display:true,position:'bottom',labels:{color:tickC,font:{size:11},boxWidth:12,boxHeight:12,padding:14,usePointStyle:true}},
          tooltip:{padding:10,callbacks:{footer:function(items){var s=items.reduce(function(a,b){return a+num(b.parsed.y);},0);return (isEn?'Total: ':'الإجمالي: ')+s.toLocaleString('en');}}}},
        scales:{x:{stacked:true,ticks:{color:tickC,font:{size:10},maxRotation:0},grid:{display:false}},
          y:{stacked:true,ticks:{color:tickC,font:{size:9},precision:0},grid:{color:gridC},beginAtZero:true}}}
    });
  }

  // A branch manager / viewer is scoped to one branch — used to swap branch-comparison panels.
  function IS_MGR(){ return (typeof CURRENT_USER!=='undefined' && CURRENT_USER && CURRENT_USER.role!=='finance_admin'); }

  // Marketers ranked by their SHARE (%) of the branch's new accounts (manager view).
  function mgrMarketerCard(el,tm,totalNew,isEn){
    if(!el)return;
    var color='#7b68ee';
    var title=isEn?'📊 Marketers — share of new accounts':'📊 نسبة المسوّقين من الحسابات الجديدة';
    var hdr='<div class="ig-lead-h"><span class="ic" style="background:'+color+'">📊</span><span class="ti">'+title+'</span></div>';
    var items=(tm||[]).filter(function(x){return x&&x.nm&&num(x.newc)>0;});
    if(!items.length){el.innerHTML=hdr+'<div class="ig-lead-empty">'+t('noData')+'</div>';return;}
    var tn=num(totalNew)||items.reduce(function(s,x){return s+num(x.newc);},0)||1;
    var pct=function(v){return Math.round(num(v)/tn*100);};
    var top=items[0],rest=items.slice(1);
    el.innerHTML=hdr+
      '<div class="ig-lead-top"><div class="ig-lead-av" style="background:'+color+'">'+E((top.nm||'?').charAt(0).toUpperCase())+'</div>'+
      '<div style="min-width:0;flex:1"><div class="ig-lead-nm">🥇 '+E(top.nm)+'</div><div class="ig-lead-sub">'+num(top.newc).toLocaleString('en')+' '+(isEn?'new accounts':'حساب جديد')+'</div></div>'+
      '<div class="ig-lead-big"><div class="v" style="color:'+color+'">'+pct(top.newc)+'%</div></div></div>'+
      (rest.length?'<div class="ig-lead-rest">'+rest.map(function(r2,i){return '<div class="ig-lead-row"><span class="ig-lead-rk">'+(i+2)+'</span><span class="ig-lead-rn">'+E(r2.nm)+'</span><span class="ig-lead-rv" style="color:'+color+'">'+pct(r2.newc)+'% <span style="color:var(--mu);font-weight:600">('+num(r2.newc)+')</span></span></div>';}).join('')+'</div>':'');
  }

  // 🏆 Leaderboards: best broker / marketer / branch (by new accounts)
  function leadCard(el,o){
    if(!el)return;
    var hdr='<div class="ig-lead-h"><span class="ic" style="background:'+o.color+'">'+o.icon+'</span><span class="ti">'+o.title+'</span></div>';
    var items=(o.items||[]).filter(function(x){return x&&x.name&&num(x.value)>0;});
    if(!items.length){el.innerHTML=hdr+'<div class="ig-lead-empty">'+t('noData')+'</div>';return;}
    var top=items[0],rest=items.slice(1);
    el.innerHTML=hdr+
      '<div class="ig-lead-top"><div class="ig-lead-av" style="background:'+o.color+'">'+E((top.name||'?').charAt(0).toUpperCase())+'</div>'+
      '<div style="min-width:0;flex:1"><div class="ig-lead-nm">🥇 '+E(top.name)+'</div><div class="ig-lead-sub">'+o.label+'</div></div>'+
      '<div class="ig-lead-big"><div class="v" style="color:'+o.color+'">'+num(top.value).toLocaleString('en')+'</div></div></div>'+
      (rest.length?'<div class="ig-lead-rest">'+rest.map(function(r2,i){return '<div class="ig-lead-row"><span class="ig-lead-rk">'+(i+2)+'</span><span class="ig-lead-rn">'+E(r2.name)+'</span><span class="ig-lead-rv" style="color:'+o.color+'">'+num(r2.value).toLocaleString('en')+'</span></div>';}).join('')+'</div>':'');
  }
  function renderLeaderboards(r,isEn){
    var tb=r.top_brokers||[],tm=r.top_marketers||[],bb=r.by_branch||[],tr=r.top_referrals||[];
    var branchItems=bb.slice().sort(function(a,b){return num(b.newc)-num(a.newc);}).slice(0,3).map(function(b){return {name:isEn?(b.nen||b.nar):(b.nar||b.nen),value:num(b.newc)};});
    leadCard(document.getElementById('ig-lead-broker'),{icon:'🧑‍💼',color:'#1AADBA',title:t('bestBroker'),label:t('newAccLbl'),items:tb.map(function(x){return {name:x.nm,value:num(x.newc)};})});
    leadCard(document.getElementById('ig-lead-mktr'),  {icon:'📢',color:'#7b68ee',title:t('bestMktr'),  label:t('newAccLbl'),items:tm.map(function(x){return {name:x.nm,value:num(x.newc)};})});
    // Branch managers only see their own branch, so "best branch" (always 100%) is a false signal.
    // Replace it with each marketer's SHARE of new accounts — a fair gauge to judge marketers.
    if(IS_MGR()){
      mgrMarketerCard(document.getElementById('ig-lead-branch'),tm,num((r.totals||{}).new),isEn);
    }else{
      leadCard(document.getElementById('ig-lead-branch'),{icon:'🏢',color:'#22c97a',title:t('bestBranch'),label:t('newAccLbl'),items:branchItems});
    }
    referralCard(document.getElementById('ig-lead-referral'),tr);
    var det=document.getElementById('ig-referral-detail');
    if(det) det.innerHTML='<div class="ig-lead-empty">'+t('refPick')+'</div>';
  }
  function referralCard(el,tr){
    if(!el)return;
    var color='#f5a623';
    var hdr='<div class="ig-lead-h"><span class="ic" style="background:'+color+'">🔗</span><span class="ti">'+t('bestReferral')+'</span></div>';
    var items=(tr||[]).filter(function(x){return x&&(x.acc||x.nm)&&num(x.total)>0;});
    if(!items.length){el.innerHTML=hdr+'<div class="ig-lead-empty">'+t('noData')+'</div>';return;}
    var rows=items.map(function(x,i){
      var acc=String(x.acc||x.nm), emp=(x.rtype==='employee');
      var badge=emp?' <span style="font-size:9.5px;font-weight:800;color:#5b46d6;background:rgba(123,104,238,.14);border-radius:8px;padding:1px 5px">👤</span>'
                   :'';
      // name + account number side by side (account shown only if it differs from the name)
      var acctTag=(acc && acc!==String(x.nm)) ? ' <span style="color:var(--mu);font-weight:600;font-size:10.5px">#'+E(acc)+'</span>' : '';
      return '<div class="ig-lead-row" style="cursor:pointer" title="'+E(t('refPick'))+'" onclick="showReferralDetail(\''+E(acc).replace(/\\\\/g,"")+'\')">'+
        '<span class="ig-lead-rk">'+(i+1)+'</span>'+
        '<span class="ig-lead-rn">🔗 '+E(x.nm)+acctTag+badge+'</span>'+
        '<span class="ig-lead-rv" style="color:'+color+'">'+num(x.total).toLocaleString('en')+'</span></div>';
    }).join('');
    el.innerHTML=hdr+'<div class="ig-lead-sub" style="padding:2px 4px 8px">'+t('refAccLbl')+' · '+t('refPick')+'</div><div class="ig-lead-rest">'+rows+'</div>';
  }
  async function showReferralDetail(acc){
    var det=document.getElementById('ig-referral-detail');if(!det)return;
    det.innerHTML='<div class="ig-lead-empty">…</div>';
    try{
      var r=await api('GET','/cards/referrals?account='+encodeURIComponent(acc));
      if(!r||!r.success){det.innerHTML='<div class="ig-lead-empty">'+t('noData')+'</div>';return;}
      var rows=(r.data||[]).map(function(d){
        return '<div class="ig-lead-row"><span class="ig-lead-rn">#'+E(d.account_number)+' · '+E(d.month)+(d.branch?' · '+E(d.branch):'')+'</span><span class="ig-lead-rv" style="color:#22c97a">$'+num(d.referral_commission).toLocaleString('en')+'</span></div>';
      }).join('');
      det.innerHTML='<div class="ig-lead-h"><span class="ic" style="background:'+'#f5a623'+'">🔗</span><span class="ti">'+t('refBrought')+' #'+E(acc)+'</span></div>'+
        '<div style="display:flex;gap:16px;margin:10px 0 12px;flex-wrap:wrap"><div class="ig-lead-sub">'+t('refBrought')+': <b>'+num(r.count)+'</b></div><div class="ig-lead-sub">'+t('refTotalComm')+': <b style="color:#22c97a">$'+num(r.total_commission).toLocaleString('en')+'</b></div></div>'+
        '<div class="ig-lead-rest" style="max-height:240px;overflow:auto">'+(rows||'<div class="ig-lead-empty">'+t('noData')+'</div>')+'</div>';
    }catch(e){det.innerHTML='<div class="ig-lead-empty">'+t('noData')+'</div>';}
  }
  window.showReferralDetail=showReferralDetail;

  function insights(tot,bb,totComm,isEn){
    var box=document.getElementById('ig-insights');if(!box)return;var total=num(tot.count);if(!total){box.innerHTML='';return;}
    var ins=[],S=function(v){return '<span class="ig-ins-s">'+v+'</span>';};
    // "Branch X leads Y%" is meaningless for a manager (they only see their own branch → always 100%).
    if(bb.length && !IS_MGR()){var b=bb[0],p=Math.round(num(b.cnt)/total*100);ins.push({c:'#1AADBA',i:'🏢',x:isEn?'Branch '+S(b.nen||b.nar)+' leads '+S(p+'%'):'فرع '+S(b.nar||b.nen)+' يتصدّر '+S(p+'%')});}
    if(num(tot.new)+num(tot.sub)>0){var np=Math.round(num(tot.new)/(num(tot.new)+num(tot.sub))*100);ins.push({c:'#22c97a',i:'📈',x:isEn?S(np+'%')+' new vs '+(100-np)+'% sub':S(np+'%')+' جديدة مقابل '+(100-np)+'% فرعية'});}
    if(totComm>0){var ra=num(tot.dep)/totComm;ins.push({c:'#f5a623',i:'💵',x:isEn?'$1 → '+S('$'+Math.round(ra).toLocaleString('en'))+' deposits':'كل $1 → '+S('$'+Math.round(ra).toLocaleString('en'))+' إيداعات'});}
    if(num(tot.cc)>0){var cp=Math.round(num(tot.cc)/total*100);ins.push({c:'#7b68ee',i:'📞',x:isEn?S(cp+'%')+' via CC':S(cp+'%')+' عبر CC'});}
    if(num(tot.mod)>0){var mp=Math.round(num(tot.mod)/total*100);ins.push({c:'#e0708a',i:'✏️',x:isEn?S(tot.mod)+' modified ('+mp+'%)':S(tot.mod)+' معدّل ('+mp+'%)'});}
    box.innerHTML=ins.map(function(o){return '<div class="ig-ins-c" style="--ic:'+o.c+'"><span style="font-size:20px">'+o.i+'</span><span class="ig-ins-x">'+o.x+'</span></div>';}).join('');
  }

  function fail(m){document.getElementById('ig-branches').innerHTML='<div style="padding:14px;color:var(--re)">⚠️ '+t('noData')+'<pre style="font-size:11px;color:var(--mu);white-space:pre-wrap;direction:ltr;background:rgba(0,0,0,.2);padding:8px;border-radius:8px;margin-top:8px">'+E(m||'')+'</pre></div>';}
  function load(tries){
    tries=tries||0;
    var f=_igFrom?_igLbl(_igFrom):'', tt=_igTo?_igLbl(_igTo):(_igFrom?_igLbl(_igFrom):'');
    var qs=[];if(f)qs.push('month_from='+encodeURIComponent(f));if(tt)qs.push('month_to='+encodeURIComponent(tt));
    var box=document.getElementById('ig-branches');
    if(box&&tries===0)box.innerHTML='<div style="padding:14px;color:var(--mu)">⏳ '+(L()==='en'?'Loading…':'جارٍ التحميل…')+'</div>';
    api('GET','/cards/summary'+(qs.length?('?'+qs.join('&')):'')).then(function(r){
      if(r&&r.success){DATA=r;render(r);return;}
      // Transient connection reset (shared-hosting throttle) → retry up to 3x with backoff
      if(tries<3){setTimeout(function(){load(tries+1);},600*(tries+1));return;}
      fail('summary success='+(r&&r.success)+' '+((r&&r.message)||''));
    }).catch(function(e){
      if(tries<3){setTimeout(function(){load(tries+1);},600*(tries+1));return;}
      fail('EX '+(e&&e.message||e));
    });
  }
  igOpts();applyLang();load();try{igCrossBranch();}catch(e){}
})();

/* ── Block C (914-1139): CC Manager dashboard panel ── */
(function(){
  'use strict';

  // Show only for CC-branch staff (CC branch manager / FA viewing CC).
  // Finance Admin always sees the panel (it aggregates all CC branches).
  function _shouldShow(){
    if (!window.CURRENT_USER) return false;
    if (CURRENT_USER.role === 'finance_admin') return true;
    var br = CURRENT_USER.branch;
    return !!(br && br.is_call_center);
  }

  var CCD_T = {
    ar: {
      title: 'لوحة مديرة مركز الاتصال — الحسابات مع الفروع',
      scopeMy: 'النطاق: فرع مركز الاتصال الخاص بك فقط',
      scopeAll: 'النطاق: جميع فروع مركز الاتصال',
      kCompleted:'حسابات مكتملة', kInprog:'قيد المتابعة', kWaiting:'بانتظار استجابة الفرع',
      kCcPending:'عندي — لم تُرسل بعد', kDeclined:'رفض العميل', kRejected:'أعاده الفرع',
      kUntreated:'لم يُتعامَل معها', kTotal:'الإجمالي',
      topL:'🏆 أسرع الفروع استجابةً وإنجازاً',
      pbL:'🏢 تفصيل الحسابات حسب الفرع',
      hBr:'الفرع', hSent:'مُرسَل', hDone:'مكتمل', hInProg:'قيد المتابعة',
      hDec:'رفض عميل', hRej:'أعاده الفرع', hRate:'نسبة الإنجاز', hResp:'متوسط الاستجابة',
      hCplH:'متوسط الإنجاز', hScore:'التقييم',
      hours:'س', empty:'لا توجد بيانات بعد', noBranch:'لم يُحوَّل لأي فرع',
      rank:'#', scoreSuffix:'/100',
    },
    en: {
      title: 'CC Manager dashboard — accounts across branches',
      scopeMy: 'Scope: your CC branch only',
      scopeAll: 'Scope: all CC branches',
      kCompleted:'Completed accounts', kInprog:'In progress', kWaiting:'Waiting on branch',
      kCcPending:'With me — not sent', kDeclined:'Client declined', kRejected:'Branch returned',
      kUntreated:'Untreated', kTotal:'Total',
      topL:'🏆 Fastest branches by response & completion',
      pbL:'🏢 Breakdown by target branch',
      hBr:'Branch', hSent:'Sent', hDone:'Completed', hInProg:'In progress',
      hDec:'Declined', hRej:'Returned', hRate:'Completion', hResp:'Avg response',
      hCplH:'Avg completion', hScore:'Score',
      hours:'h', empty:'No data yet', noBranch:'Not routed to any branch',
      rank:'#', scoreSuffix:'/100',
    }
  };
  function _L(){ return (typeof curLang!=='undefined' && curLang==='en') ? CCD_T.en : CCD_T.ar; }
  function _n(v){ return (Number(v)||0).toLocaleString(_L()===CCD_T.en?'en':'en'); }
  function _h(v){ return v==null ? '—' : (Math.round(v*10)/10) + ' ' + _L().hours; }
  function _pct(v){ return (Number(v)||0).toFixed(1) + '%'; }

  function _esc(s){ return String(s==null?'':s).replace(/[&<>"']/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];}); }

  function _applyLabels(){
    var L = _L();
    var set = function(id,v){ var el=document.getElementById(id); if(el) el.textContent=v; };
    set('cc-dash-title', L.title);
    set('cck-l-completed', L.kCompleted);
    set('cck-l-inprog', L.kInprog);
    set('cck-l-waiting', L.kWaiting);
    set('cck-l-ccpending', L.kCcPending);
    set('cck-l-declined', L.kDeclined);
    set('cck-l-rejected', L.kRejected);
    set('cck-l-untreated', L.kUntreated);
    set('cck-l-total', L.kTotal);
    set('cck-top-l', L.topL);
    set('cck-pb-l', L.pbL);
  }

  function _renderKpis(d){
    var set=function(id,v){ var el=document.getElementById(id); if(el) el.textContent = _n(v); };
    set('cck-completed', d.by_status.completed);
    set('cck-inprog',    d.by_status.in_progress + d.by_status.accepted);
    set('cck-waiting',   d.by_status.branch_pending);
    set('cck-ccpending', d.by_status.cc_pending);
    set('cck-declined',  d.by_status.declined);
    set('cck-rejected',  d.by_status.rejected);
    set('cck-untreated', d.untreated);
    set('cck-total',     d.total);
  }

  function _renderTop(d){
    var L = _L(), wrap = document.getElementById('cc-top-wrap'), host = document.getElementById('cc-top');
    if (!wrap || !host) return;
    var rows = d.top_branches || [];
    if (!rows.length){ wrap.style.display='none'; return; }
    wrap.style.display='';
    var isEn = (typeof curLang!=='undefined' && curLang==='en');
    var medals = ['🥇','🥈','🥉'];
    host.innerHTML = rows.map(function(b,i){
      var nm = isEn ? (b.branch_en||b.branch_ar||'—') : (b.branch_ar||b.branch_en||'—');
      var scoreColor = b.score>=75?'#22c97a':(b.score>=50?'#f59e0b':'#e05050');
      return '<div style="padding:14px;border-radius:12px;background:var(--panel);border:1px solid var(--brd2);display:flex;flex-direction:column;gap:7px">'
        +'<div style="display:flex;align-items:center;gap:8px"><span style="font-size:24px">'+medals[i]+'</span>'
          +'<div style="flex:1;font-weight:900;font-size:14px;color:var(--pri2)">'+_esc(nm)+'</div></div>'
        +'<div style="display:flex;align-items:center;gap:10px"><div style="flex:1;height:8px;border-radius:4px;background:rgba(0,0,0,.08);overflow:hidden"><div style="height:100%;width:'+Math.min(100,b.score)+'%;background:'+scoreColor+'"></div></div>'
          +'<div style="font-weight:900;color:'+scoreColor+';font-family:JetBrains Mono,monospace;font-size:14px">'+b.score+'</div></div>'
        +'<div style="display:flex;justify-content:space-between;font-size:11.5px;color:var(--mu);font-weight:700">'
          +'<span>✅ '+_n(b.completed)+' / '+_n(b.sent)+' ('+_pct(b.completion_pct)+')</span>'
          +'<span>⏱️ '+(b.avg_response_h?_h(b.avg_response_h):'—')+'</span>'
        +'</div></div>';
    }).join('');
  }

  // Per-branch table — KhFilter-powered. We store the rows on window so the
  // KhFilter source() callback can see fresh data after re-renders, and we
  // keep nameFor() deterministic so the filter dropdown groups rows by name.
  var _ccPbKhfReady = false;
  function _ccPbName(b){
    var isEn = (typeof curLang!=='undefined' && curLang==='en');
    return isEn ? (b.branch_en||b.branch_ar||'—') : (b.branch_ar||b.branch_en||'—');
  }
  function _ccPbRenderBody(){
    var tbody = document.getElementById('cc-pb-tbody');
    var empty = document.getElementById('cc-pb-empty');
    var table = document.getElementById('cc-pb-table');
    if (!tbody || !empty || !table) return;
    var rows = window.KhFilter ? window.KhFilter.apply('cc-dash-pb', window._ccPbRows||[]) : (window._ccPbRows||[]);
    if (!rows.length){
      table.style.display = 'none';
      empty.style.display = '';
      empty.textContent = _L().empty;
      return;
    }
    empty.style.display = 'none';
    table.style.display = '';
    tbody.innerHTML = rows.map(function(b){
      var nm = _ccPbName(b);
      var scoreColor = b.score>=75?'#22c97a':(b.score>=50?'#f59e0b':'#e05050');
      return '<tr>'
        + '<td style="padding:8px 10px;font-weight:700">'+_esc(nm)+'</td>'
        + '<td style="padding:8px 10px;text-align:center;font-family:JetBrains Mono,monospace">'+_n(b.sent)+'</td>'
        + '<td style="padding:8px 10px;text-align:center;color:#22c97a;font-weight:800;font-family:JetBrains Mono,monospace">'+_n(b.completed)+'</td>'
        + '<td style="padding:8px 10px;text-align:center;color:#f59e0b;font-family:JetBrains Mono,monospace">'+_n(b.in_progress)+'</td>'
        + '<td style="padding:8px 10px;text-align:center;color:#e05050;font-family:JetBrains Mono,monospace">'+_n(b.declined)+'</td>'
        + '<td style="padding:8px 10px;text-align:center;color:#d6336c;font-family:JetBrains Mono,monospace">'+_n(b.rejected)+'</td>'
        + '<td style="padding:8px 10px;text-align:center;font-weight:800">'+_pct(b.completion_pct)+'</td>'
        + '<td style="padding:8px 10px;text-align:center;color:var(--mu)">'+(b.avg_response_h?_h(b.avg_response_h):'—')+'</td>'
        + '<td style="padding:8px 10px;text-align:center"><span style="padding:3px 10px;border-radius:12px;background:'+scoreColor+'22;color:'+scoreColor+';font-weight:900;font-family:JetBrains Mono,monospace">'+b.score+'</span></td>'
        + '</tr>';
    }).join('');
  }
  function _renderTable(d){
    var L = _L();
    window._ccPbRows = d.per_branch || [];
    if (window.KhFilter){
      var thead = document.getElementById('cc-pb-thead');
      if (thead){
        window.KhFilter.enable({
          ns: 'cc-dash-pb',
          thead: thead,
          source: function(){ return window._ccPbRows || []; },
          onRender: _ccPbRenderBody,
          sortKey: 'sent',
          sortDir: 'desc',
          columns: [
            {key:'branch',   label: L.hBr,    sortable:true, filterable:true, value: _ccPbName, label_of: _ccPbName},
            {key:'sent',     label: L.hSent,  sortable:true, filterable:false, numeric:true},
            {key:'completed',label: L.hDone,  sortable:true, filterable:false, numeric:true},
            {key:'in_progress',label:L.hInProg,sortable:true,filterable:false, numeric:true},
            {key:'declined', label: L.hDec,   sortable:true, filterable:false, numeric:true},
            {key:'rejected', label: L.hRej,   sortable:true, filterable:false, numeric:true},
            {key:'completion_pct', label: L.hRate, sortable:true, filterable:false, numeric:true},
            {key:'avg_response_h', label: L.hResp, sortable:true, filterable:false, numeric:true,
              value: function(r){ return r.avg_response_h==null ? 9e9 : r.avg_response_h; }},
            {key:'score',    label: L.hScore, sortable:true, filterable:false, numeric:true},
          ],
          labels: {
            asc: (typeof curLang!=='undefined'&&curLang==='en')?'Ascending':'تصاعدي',
            desc:(typeof curLang!=='undefined'&&curLang==='en')?'Descending':'تنازلي',
            apply:(typeof curLang!=='undefined'&&curLang==='en')?'Apply':'تطبيق',
            clear:(typeof curLang!=='undefined'&&curLang==='en')?'Clear':'مسح',
            search:(typeof curLang!=='undefined'&&curLang==='en')?'Search…':'بحث…',
            all:(typeof curLang!=='undefined'&&curLang==='en')?'Select all':'تحديد الكل',
            blank:(typeof curLang!=='undefined'&&curLang==='en')?'(blank)':'(فارغ)',
            sort:(typeof curLang!=='undefined'&&curLang==='en')?'Sort & filter':'فرز وتصفية',
          },
        });
        _ccPbKhfReady = true;
      }
    }
    _ccPbRenderBody();
  }

  function _renderScope(d){
    var L = _L(), el = document.getElementById('cc-dash-scope');
    if (!el) return;
    el.textContent = d.scope === 'all' ? L.scopeAll : L.scopeMy;
  }

  function _fetchAndRender(){
    if (!_shouldShow()) return;
    var wrap = document.getElementById('cc-dash-wrap'); if (wrap) wrap.style.display = '';
    _applyLabels();
    if (typeof api !== 'function') return;
    api('GET','/cc/dashboard').then(function(r){
      if (!r || !r.success || !r.data) return;
      var d = r.data;
      _renderKpis(d);
      _renderTop(d);
      _renderTable(d);
      _renderScope(d);
    }).catch(function(e){
      var empty = document.getElementById('cc-pb-empty'), table = document.getElementById('cc-pb-table');
      if (table) table.style.display='none';
      if (empty) { empty.style.display=''; empty.innerHTML = '<div style="color:#e05050;padding:14px;font-size:12px">'+_esc(String(e&&e.message||e))+'</div>'; }
    });
  }

  // Wait a tick for CURRENT_USER to be populated by the layout.
  function _boot(){
    if (typeof window.CURRENT_USER === 'undefined') {
      setTimeout(_boot, 80);
      return;
    }
    _fetchAndRender();
  }
  _boot();

  // Re-translate on language toggle.
  var _prev = window.applyLang;
  window.applyLang = function(l){
    if (_prev) _prev(l);
    try { if (_shouldShow()) { _applyLabels(); _fetchAndRender(); } } catch(e){}
  };
})();
