/* ═══════════════════════════════════════════════════════════
   Wafra Gulf — core shared JS. Loaded on every page.
   Reads server-rendered constants from window.WG (set inline
   in layouts/app.blade.php before this file loads).
   Everything here is pure static — no Blade, no PHP, cacheable.
   Bust the cache by changing the ?v=filemtime() query string.
   ═══════════════════════════════════════════════════════════ */

/* ── Block 1 (868-1753 in layouts): core helpers, theme, lang, auth, toast, api, export, chip ── */
/* Prevent stale CSRF (419) when the browser restores this page from bfcache */
window.addEventListener('pageshow', function(e){ if (e.persisted) { window.location.reload(); } });

const API = WG.apiBase;
let API_TOKEN = localStorage.getItem('wg_token') || WG.apiTokenInit;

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
// CURRENT_USER is rendered server-side in layouts/app.blade.php into window.WG.currentUser.
// Here we just alias it to the legacy global name so every per-page script continues to work.
const CURRENT_USER = (typeof WG !== 'undefined' && WG.currentUser) || null;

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
  else window.location.href = WG.routes.dashboard;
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
    window.location.href = WG.routes.login;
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
    // Photo is no longer inlined in the bridge (it was up to 2.7MB of base64
    // on every page load). The bridge sends a boolean + a version string; we
    // build the URL and the browser caches the binary with its own ETag.
    // ?v= changes whenever the photo is replaced, so there is no stale window.
    if (CURRENT_USER && CURRENT_USER.has_photo) {
      const v = encodeURIComponent(CURRENT_USER.photo_v || '');
      avatEl.innerHTML = '<img src="'+API+'/me/photo?v='+v+'" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:50%">';
    } else {
      avatEl.textContent = (CURRENT_USER && CURRENT_USER.name || '?').charAt(0).toUpperCase();
    }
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
        if (m.style.display !== 'none' && !m.contains(ev.target)) { m.style.display = 'none'; _open = null; }
      });
      window.addEventListener('resize', function(){ m.style.display = 'none'; _open = null; });
      window.addEventListener('scroll', function(){ m.style.display = 'none'; _open = null; }, true);
    }
    return m;
  }

  // 2.4c (apply-bar fix): flip-aware positioning + per-side max-height cap.
  // A long list near the viewport bottom used to push the Apply/Clear bar off-screen
  // (the only clamp was Math.max(8, …)). Now the menu flips above the anchor when
  // there isn't enough room below, and its max-height is capped to the chosen side
  // so the list scrolls internally while the Apply bar stays pinned at the bottom
  // of the menu (via .k-fmenu flex-column CSS in css/app-core.css).
  function _position(m, anchor){
    if (!m || !anchor) return;
    m._anchor = anchor;
    var r = anchor.getBoundingClientRect(), w = m.offsetWidth || 260;
    var isRtl = (document.documentElement.getAttribute('dir') || '').toLowerCase() === 'rtl'
      || (document.body && getComputedStyle(document.body).direction === 'rtl');
    var left = isRtl ? Math.max(8, r.left) : Math.min(Math.max(8, r.right - w), window.innerWidth - w - 8);
    left = Math.max(8, Math.min(left, window.innerWidth - w - 8));
    var below = Math.max(0, window.innerHeight - r.bottom - 12);
    var above = Math.max(0, r.top - 12);
    var placeBelow = (below >= 320) || (below >= above);
    var cap = Math.max(200, Math.min(420, placeBelow ? below : above));
    m.style.maxHeight = cap + 'px';
    var mh = m.offsetHeight || Math.min(420, cap);
    var top = placeBelow ? (r.bottom + 4) : Math.max(8, r.top - mh - 4);
    m.style.left = left + 'px';
    m.style.top  = top + 'px';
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
      // 2.4d: phone-like labels (country code + digits, e.g. "+965 50001234")
      // render LTR so the "+" and country code always appear on the LEFT, not
      // flipped to the right by the surrounding RTL paragraph direction.
      var _dir = /^\s*\+?\d[\d\s\-]*$/.test(String(it.label||'')) ? ' dir="ltr"' : '';
      return '<label class="kfm-it"><input type="checkbox" ' + (inst._work.has(v) ? 'checked' : '')
        + ' onchange="window.KhFilter._tick(this)" data-v="' + _escHtml(v) + '"> <span' + _dir + '>' + _escHtml(it.label) + '</span></label>';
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
      m.style.display = 'flex'; // 2.4c: flex so .kfm-act pins to bottom via column layout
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

/* ── Block 2 (1756-1921 in layouts): navigation router + keyboard shortcuts ── */
// ══════════════════════════════════════════════════════════
// MOBILE NAVIGATION SYSTEM
// ══════════════════════════════════════════════════════════
const MOB_BREAKPOINT = 768;
const isMob = () => window.innerWidth <= MOB_BREAKPOINT;

const MOB_ROUTES = {
  'd':           WG.routes.dashboard,
  'c':           WG.routes.cards,
  'm':           WG.routes.cardsModified,
  'r':           WG.routes.reports,
  'dynamic':     WG.routes.reportsDynamic,
  'e':           WG.routes.employees,
  'settings':    WG.routes.settings,
  'import':      WG.routes.import,
  'managers':    WG.routes.managers,
  'permissions': WG.routes.permissions,
  'tree':        WG.routes.cardsTree,
  'cc':          WG.routes.cc,
  'guide':       WG.routes.guide,
  'profile':     WG.routes.profile,
  'inbox':       WG.routes.notificationsInbox,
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

/* ── Block 3 (1923-2103 in layouts): sidebar badges + notifications poll ── */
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

/* ── Block 4 (2195-2223 in layouts): force-password-change flow ── */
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

/* ── Block 5 (2240-2275 in layouts): misc init tail ── */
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

/* ── 2.4d: thousand-separator formatting for money inputs ─────────────
   window.fmtMoney(n)    — "5000" | 5000 → "5,000" ; preserves decimals.
   window.unfmtMoney(s)  — "5,000.50"   → "5000.50".
   window.getMoney(idEl) — safe read of a #data-money input as a Number.
   Any <input data-money> is auto-wired on DOMContentLoaded and also on
   demand via window.bindMoneyInputs() (call it after injecting inputs
   dynamically, e.g. after re-rendering a form). The input is switched
   from type="number" to type="text" + inputmode="decimal" so commas can
   live in .value; focus unformats so arithmetic/select-all works, blur
   reformats. Keep commissions as type="number" — Salah asked for commas
   only on amounts (deposits/salaries), not on small percentages. */
window.fmtMoney = function(v){
  if (v == null || v === '') return '';
  var s = String(v).replace(/[^0-9.\-]/g, '');
  if (s === '' || s === '-' || s === '.') return s;
  var num = parseFloat(s);
  if (isNaN(num)) return '';
  var parts = (Math.abs(num) >= 1e-9 ? num.toString() : '0').split('.');
  parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
  return parts.join('.');
};
window.unfmtMoney = function(s){
  if (s == null) return '';
  // Strip everything except digits + decimal point. Money fields on this
  // project are always non-negative, so the minus sign is stripped too —
  // a pasted "-5,000" becomes "5000", not a negative value.
  return String(s).replace(/[^0-9.]/g, '');
};
window.getMoney = function(idOrEl){
  var el = (typeof idOrEl === 'string') ? document.getElementById(idOrEl) : idOrEl;
  if (!el) return 0;
  var n = parseFloat(window.unfmtMoney(el.value));
  if (isNaN(n) || n < 0) return 0;
  return n;
};
window.bindMoneyInputs = function(root){
  var scope = root || document;
  var list = scope.querySelectorAll ? scope.querySelectorAll('input[data-money]:not([data-money-bound])') : [];
  Array.prototype.forEach.call(list, function(el){
    el.setAttribute('data-money-bound', '1');
    if (el.type === 'number') el.type = 'text';
    if (!el.getAttribute('inputmode')) el.setAttribute('inputmode', 'decimal');
    if (el.value) el.value = window.fmtMoney(el.value);
    el.addEventListener('focus', function(){
      el.value = window.unfmtMoney(el.value);
      try { el.select(); } catch (e) {}
    });
    el.addEventListener('blur', function(){
      el.value = window.fmtMoney(el.value);
    });
    el.addEventListener('input', function(){
      // While focused, allow digits + one decimal point. No commas while
      // typing (blur re-adds them) so the cursor doesn't jump around.
      var v = el.value.replace(/[^0-9.]/g, '');
      var p = v.split('.');
      if (p.length > 2) v = p[0] + '.' + p.slice(1).join('');
      if (v !== el.value) el.value = v;
    });
  });
};
document.addEventListener('DOMContentLoaded', function(){ window.bindMoneyInputs(); });

/* ── 2.4f: unified month-year display, "MM - YYYY" (e.g. "11 - 2026") ──
   Salah asked for one consistent format for every date column in the
   system. This helper accepts any of the common shapes the backend
   produces — ISO datetime ("2026-11-30T21:00:00.000000Z"), ISO date
   ("2026-11-30"), YYYY-MM ("2026-11"), MM/YYYY, MM-YYYY, "Nov 2026",
   "November 2026", Arabic month names — and returns a canonical
   "MM - YYYY" string. Returns '' for empty input and falls back to
   the original string when the shape is unrecognised. */
window.fmtMMYear = function(input){
  if (input == null || input === '') return '';
  var s = String(input).trim();
  if (!s) return '';
  // ISO datetime or date — "2026-05-31T…" / "2026-05-31" / "2026-5-3".
  var m = /^(\d{4})-(\d{1,2})(?:-(\d{1,2}))?/.exec(s);
  if (m) return String(m[2]).padStart(2,'0') + ' - ' + m[1];
  // Numeric month + year — "11/2026", "11-2026", "11 2026".
  m = /^(\d{1,2})[\/\-\s]+(\d{4})$/.exec(s);
  if (m) {
    var mi = parseInt(m[1],10);
    if (mi >= 1 && mi <= 12) return String(mi).padStart(2,'0') + ' - ' + m[2];
  }
  // Month name + year — en (short/long) or ar.
  var MAP = {
    jan:'01',feb:'02',mar:'03',apr:'04',may:'05',jun:'06',
    jul:'07',aug:'08',sep:'09',sept:'09',oct:'10',nov:'11',dec:'12',
    january:'01',february:'02',march:'03',april:'04',june:'06',
    july:'07',august:'08',september:'09',october:'10',november:'11',december:'12',
    'يناير':'01','فبراير':'02','مارس':'03','ابريل':'04','أبريل':'04','مايو':'05',
    'يونيو':'06','يوليو':'07','اغسطس':'08','أغسطس':'08','سبتمبر':'09',
    'اكتوبر':'10','أكتوبر':'10','نوفمبر':'11','ديسمبر':'12'
  };
  m = /^([A-Za-z؀-ۿ]+)\.?\s+(\d{4})$/.exec(s);
  if (m) {
    var name = m[1].toLowerCase();
    var mm = MAP[name] || MAP[m[1]];
    if (mm) return mm + ' - ' + m[2];
  }
  return s;
};


