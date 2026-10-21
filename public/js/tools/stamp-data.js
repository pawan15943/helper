/* Helper — Stamp Typing: ready-made, bilingual drafts for commonly typed stamp-paper / e-Mitra documents.
   These are general sample drafts, not legal advice. Each template builds blocks for English or Hindi. */
(function () {
  'use strict';

  var HI_UNITS = ['शून्य', 'एक', 'दो', 'तीन', 'चार', 'पाँच', 'छह', 'सात', 'आठ', 'नौ', 'दस', 'ग्यारह', 'बारह', 'तेरह', 'चौदह', 'पंद्रह', 'सोलह', 'सत्रह', 'अठारह', 'उन्नीस', 'बीस', 'इक्कीस', 'बाईस', 'तेईस', 'चौबीस', 'पच्चीस', 'छब्बीस', 'सत्ताईस', 'अट्ठाईस', 'उनतीस', 'तीस', 'इकतीस', 'बत्तीस', 'तैंतीस', 'चौंतीस', 'पैंतीस', 'छत्तीस', 'सैंतीस', 'अड़तीस', 'उनतालीस', 'चालीस', 'इकतालीस', 'बयालीस', 'तैंतालीस', 'चौवालीस', 'पैंतालीस', 'छियालीस', 'सैंतालीस', 'अड़तालीस', 'उनचास', 'पचास', 'इक्यावन', 'बावन', 'तिरपन', 'चौवन', 'पचपन', 'छप्पन', 'सत्तावन', 'अट्ठावन', 'उनसठ', 'साठ', 'इकसठ', 'बासठ', 'तिरसठ', 'चौंसठ', 'पैंसठ', 'छियासठ', 'सड़सठ', 'अड़सठ', 'उनहत्तर', 'सत्तर', 'इकहत्तर', 'बहत्तर', 'तिहत्तर', 'चौहत्तर', 'पचहत्तर', 'छिहत्तर', 'सतहत्तर', 'अठहत्तर', 'उनासी', 'अस्सी', 'इक्यासी', 'बयासी', 'तिरासी', 'चौरासी', 'पचासी', 'छियासी', 'सत्तासी', 'अट्ठासी', 'नवासी', 'नब्बे', 'इक्यानवे', 'बानवे', 'तिरानवे', 'चौरानवे', 'पंचानवे', 'छियानवे', 'सत्तानवे', 'अट्ठानवे', 'निन्यानवे'];
  var EN_UNITS = ['Zero', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
  var EN_TENS = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

  function enBelow100(n) { return n < 20 ? EN_UNITS[n] : EN_TENS[Math.floor(n / 10)] + (n % 10 ? ' ' + EN_UNITS[n % 10] : ''); }
  /* Indian number system: crore, lakh, thousand, hundred */
  function words(n, lang) {
    n = Math.floor(Number(String(n).replace(/[^\d]/g, '')));
    if (!isFinite(n) || n < 0 || n > 999999999) return '';
    if (n === 0) return lang === 'hi' ? 'शून्य' : 'Zero';
    var parts = [], units = lang === 'hi'
      ? [[10000000, 'करोड़'], [100000, 'लाख'], [1000, 'हज़ार'], [100, 'सौ']]
      : [[10000000, 'Crore'], [100000, 'Lakh'], [1000, 'Thousand'], [100, 'Hundred']];
    var small = function (x) { return lang === 'hi' ? HI_UNITS[x] : enBelow100(x); };
    units.forEach(function (u) {
      if (n >= u[0]) { var q = Math.floor(n / u[0]); n %= u[0]; parts.push(small(q) + ' ' + u[1]); }
    });
    if (n > 0) parts.push(small(n));
    return parts.join(' ');
  }

  function fmtDate(iso) {
    if (!iso) return '';
    var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso); if (!m) return iso;
    return m[3] + '/' + m[2] + '/' + m[1];
  }
  function addMonths(iso, months) {
    var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso || ''); if (!m || !(months > 0)) return '';
    var d = new Date(Date.UTC(+m[1], +m[2] - 1 + Math.round(months), +m[3]));
    d.setUTCDate(d.getUTCDate() - 1);
    return ('0' + d.getUTCDate()).slice(-2) + '/' + ('0' + (d.getUTCMonth() + 1)).slice(-2) + '/' + d.getUTCFullYear();
  }

  /* ---------- field factories ---------- */
  var SAL = [['Shri', 'श्री'], ['Smt.', 'श्रीमती'], ['Km.', 'कुमारी']];
  var REL = [['S/o', 'पुत्र'], ['D/o', 'पुत्री'], ['W/o', 'पत्नी']];
  var REL_EN = { 'S/o': 'son of', 'D/o': 'daughter of', 'W/o': 'wife of' };
  var SAL_HI = { 'Shri': 'श्री', 'Smt.': 'श्रीमती', 'Km.': 'कुमारी' };
  var REL_HI = { 'S/o': 'पुत्र श्री', 'D/o': 'पुत्री श्री', 'W/o': 'पत्नी श्री' };

  function person(p, en, hi, extra) {
    var f = [
      { k: p + '_sal', t: 'select', en: en + ' – title', hi: hi + ' – संबोधन', opts: SAL.map(function (x) { return [x[0], x[0] + ' / ' + x[1]]; }), group: p, sep: true, gen: en, genHi: hi },
      { k: p + '_name', t: 'text', en: en + ' – full name', hi: hi + ' – पूरा नाम', ph: 'Ramesh Kumar', group: p },
      { k: p + '_rel', t: 'select', en: 'Relation', hi: 'संबंध', opts: REL.map(function (x) { return [x[0], x[0] + ' / ' + x[1]]; }), group: p },
      { k: p + '_father', t: 'text', en: "Father's / husband's name", hi: 'पिता / पति का नाम', ph: 'Mohan Lal', group: p },
      { k: p + '_age', t: 'number', en: 'Age (years)', hi: 'आयु (वर्ष)', ph: '35', group: p },
      { k: p + '_addr', t: 'textarea', en: 'Address', hi: 'पता', ph: 'House No., Street, Village/City, District, State – PIN', group: p }
    ];
    if (extra) f = f.concat(extra);
    return f;
  }
  var FIELD_PLACE = { k: 'place', t: 'text', en: 'Place', hi: 'स्थान', ph: 'Jaipur' };
  var FIELD_DATE = { k: 'date', t: 'date', en: 'Date', hi: 'दिनांक' };

  /* ---------- helpers used while building text ---------- */
  function ctx(v, L) {
    var hi = L === 'hi';
    var c = {
      hi: hi,
      t: function (en, h) { return hi ? h : en; },
      /* a fillable value: shows the value, or a line to write on */
      b: function (k, w) { var x = (v[k] || '').toString().trim(); return x ? '<b>' + esc(x) + '</b>' : '<span class="blank">' + new Array((w || 14) + 1).join('_') + '</span>'; },
      d: function (k) { var x = fmtDate(v[k]); return x ? '<b>' + esc(x) + '</b>' : '<span class="blank">__ / __ / ______</span>'; },
      /* "Shri Ramesh Kumar S/o Mohan Lal, aged about 35 years, resident of …" */
      who: function (p) {
        var sal = v[p + '_sal'] || 'Shri', rel = v[p + '_rel'] || 'S/o';
        var age = (v[p + '_age'] || '').toString().trim();
        return hi
          ? (SAL_HI[sal] || sal) + ' ' + c.b(p + '_name', 16) + ' ' + REL_HI[rel] + ' ' + c.b(p + '_father', 14) + ', आयु लगभग ' + (age ? '<b>' + esc(age) + '</b>' : '<span class="blank">__</span>') + ' वर्ष, निवासी ' + c.b(p + '_addr', 30)
          : sal + ' ' + c.b(p + '_name', 16) + ' ' + rel + ' ' + c.b(p + '_father', 14) + ', aged about ' + (age ? '<b>' + esc(age) + '</b>' : '<span class="blank">__</span>') + ' years, resident of ' + c.b(p + '_addr', 30);
      },
      name: function (p) { return c.b(p + '_name', 16); },
      money: function (k) {
        var n = (v[k] || '').toString().replace(/[^\d]/g, '');
        if (!n) return hi ? 'रु. <span class="blank">________</span>/- (रुपये <span class="blank">____________</span> मात्र)' : 'Rs. <span class="blank">________</span>/- (Rupees <span class="blank">____________</span> only)';
        var w = words(n, L), num = Number(n).toLocaleString('en-IN');
        return hi ? 'रु. <b>' + num + '</b>/- (रुपये <b>' + w + '</b> मात्र)' : 'Rs. <b>' + num + '</b>/- (Rupees <b>' + w + '</b> only)';
      },
      lines: function (k, fallbackEn, fallbackHi) {
        var raw = (v[k] || '').split(/\r?\n/).map(function (s) { return s.trim(); }).filter(Boolean);
        if (!raw.length) raw = [hi ? fallbackHi : fallbackEn];
        return raw;
      }
    };
    return c;
  }
  function esc(s) { return String(s).replace(/[&<>"]/g, function (m) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[m]; }); }

  var T = function (o) { return o; };
  function sign(c, left, right) { return { t: 'sign', cols: [left, right].filter(Boolean) }; }

  /* ---------- templates ---------- */
  var TEMPLATES = [

    T({
      id: 'rent', icon: '🏠', group: 'agreement', en: 'Rent Agreement (Kiraya Nama)', hi: 'किरायानामा (रेंट एग्रीमेंट)',
      d_en: 'House / room / shop on rent, usually for 11 months', d_hi: 'मकान / कमरा / दुकान किराये पर, आमतौर पर 11 महीने के लिए',
      fields: [FIELD_PLACE, FIELD_DATE]
        .concat(person('owner', 'Landlord', 'मकान मालिक'))
        .concat(person('tenant', 'Tenant', 'किरायेदार'))
        .concat([
          { k: 'prop', t: 'textarea', en: 'Address of rented property', hi: 'किराये की संपत्ति का पता', ph: 'Flat/Shop No., Building, Street, City – PIN', sep: true, group: 'prop' },
          { k: 'purpose', t: 'select', en: 'Used for', hi: 'उपयोग', opts: [['residential', 'Residential / रिहायशी'], ['commercial', 'Commercial / व्यावसायिक']], group: 'prop' },
          { k: 'rent', t: 'number', en: 'Monthly rent (₹)', hi: 'मासिक किराया (₹)', ph: '8000', group: 'prop' },
          { k: 'deposit', t: 'number', en: 'Security deposit (₹)', hi: 'सिक्योरिटी राशि (₹)', ph: '16000', group: 'prop' },
          { k: 'start', t: 'date', en: 'Tenancy starts on', hi: 'किराया शुरू होने की तिथि', group: 'prop' },
          { k: 'months', t: 'number', en: 'Period (months)', hi: 'अवधि (महीने)', ph: '11', def: '11', group: 'prop' },
          { k: 'dueday', t: 'number', en: 'Rent due by day of month', hi: 'किराया हर माह किस तारीख तक', ph: '5', def: '5', group: 'prop' },
          { k: 'incr', t: 'number', en: 'Rent increase on renewal (%)', hi: 'नवीनीकरण पर किराया वृद्धि (%)', ph: '10', def: '10', group: 'prop' },
          { k: 'notice', t: 'number', en: 'Notice period (months)', hi: 'नोटिस अवधि (महीने)', ph: '1', def: '1', group: 'prop' },
          { k: 'w1', t: 'text', en: 'Witness 1 – name & address', hi: 'गवाह 1 – नाम व पता', sep: true, group: 'wit' },
          { k: 'w2', t: 'text', en: 'Witness 2 – name & address', hi: 'गवाह 2 – नाम व पता', group: 'wit' }
        ]),
      build: function (v, L) {
        var c = ctx(v, L), t = c.t, end = addMonths(v.start, +v.months);
        var purp = v.purpose === 'commercial' ? t('commercial', 'व्यावसायिक') : t('residential', 'रिहायशी');
        var items = [
          t('That the tenancy shall be for a period of ' + c.b('months', 2) + ' months commencing from ' + c.d('start') + ' and ending on ' + (end ? '<b>' + end + '</b>' : '<span class="blank">__ / __ / ______</span>') + ', which may be extended further by mutual written consent of both the parties.',
            'यह किरायेदारी ' + c.b('months', 2) + ' माह की अवधि के लिए ' + c.d('start') + ' से प्रारंभ होकर ' + (end ? '<b>' + end + '</b>' : '<span class="blank">__ / __ / ______</span>') + ' तक रहेगी, जिसे दोनों पक्षों की लिखित आपसी सहमति से आगे बढ़ाया जा सकेगा।'),
          t('That the monthly rent of the Premises is ' + c.money('rent') + ', payable in advance on or before the ' + c.b('dueday', 2) + ' day of every English calendar month.',
            'किराये की संपत्ति का मासिक किराया ' + c.money('rent') + ' होगा, जो हर अंग्रेज़ी माह की ' + c.b('dueday', 2) + ' तारीख तक अग्रिम रूप से देय होगा।'),
          t('That the Tenant has paid an interest-free refundable security deposit of ' + c.money('deposit') + ' to the Landlord, which shall be returned at the time of vacating the Premises after adjusting any outstanding dues or damages.',
            'किरायेदार ने मकान मालिक को ' + c.money('deposit') + ' की ब्याज-रहित वापसी योग्य सिक्योरिटी राशि दी है, जो संपत्ति खाली करते समय बकाया या नुकसान समायोजित करके लौटाई जाएगी।'),
          t('That on renewal, the rent shall be increased by ' + c.b('incr', 2) + '% over the last paid rent.',
            'नवीनीकरण के समय अंतिम किराये में ' + c.b('incr', 2) + '% की वृद्धि की जाएगी।'),
          t('That the Tenant shall pay electricity, water and other charges for his/her own consumption directly as per the bills or meter readings.',
            'किरायेदार अपने उपयोग की बिजली, पानी एवं अन्य शुल्क बिल या मीटर रीडिंग के अनुसार स्वयं सीधे चुकाएगा।'),
          t('That the Tenant shall use the Premises only for ' + purp + ' purpose and shall not carry on any illegal or immoral activity therein.',
            'किरायेदार संपत्ति का उपयोग केवल ' + purp + ' प्रयोजन के लिए करेगा तथा उसमें कोई अवैध या अनैतिक गतिविधि नहीं करेगा।'),
          t('That the Tenant shall not sublet, assign or part with possession of the Premises or any portion thereof to any other person.',
            'किरायेदार संपत्ति या उसके किसी भाग को किसी अन्य व्यक्ति को उप-किराये पर नहीं देगा, न ही कब्ज़ा हस्तांतरित करेगा।'),
          t('That the Tenant shall not make any structural change or addition in the Premises without prior written permission of the Landlord, and shall keep the Premises in good condition, normal wear and tear excepted.',
            'किरायेदार मकान मालिक की पूर्व लिखित अनुमति के बिना संपत्ति में कोई ढाँचागत परिवर्तन नहीं करेगा तथा सामान्य घिसावट को छोड़कर उसे अच्छी स्थिति में रखेगा।'),
          t('That either party may terminate this Agreement by giving ' + c.b('notice', 2) + ' month(s) prior written notice to the other party.',
            'कोई भी पक्ष दूसरे पक्ष को ' + c.b('notice', 2) + ' माह का पूर्व लिखित नोटिस देकर यह अनुबंध समाप्त कर सकता है।'),
          t('That the Landlord or his/her authorised person may inspect the Premises at reasonable times after giving prior notice to the Tenant.',
            'मकान मालिक या उसका अधिकृत व्यक्ति किरायेदार को पूर्व सूचना देकर उचित समय पर संपत्ति का निरीक्षण कर सकता है।'),
          t('That on expiry or termination of this Agreement, the Tenant shall hand over peaceful and vacant possession of the Premises to the Landlord.',
            'इस अनुबंध की समाप्ति पर किरायेदार संपत्ति का शांतिपूर्ण एवं खाली कब्ज़ा मकान मालिक को सौंप देगा।'),
          t('That any dispute arising out of this Agreement shall be subject to the jurisdiction of the courts at ' + c.b('place', 10) + '.',
            'इस अनुबंध से उत्पन्न किसी भी विवाद का क्षेत्राधिकार ' + c.b('place', 10) + ' स्थित न्यायालयों को होगा।')
        ];
        var out = [
          { t: 'title', x: t('RENT AGREEMENT', 'किरायानामा') },
          { t: 'p', x: t('This Rent Agreement is made at ' + c.b('place', 10) + ' on ' + c.d('date') + ' between:', 'यह किरायानामा ' + c.b('place', 10) + ' में दिनांक ' + c.d('date') + ' को निम्न पक्षों के बीच निष्पादित किया गया:') },
          { t: 'p', x: c.who('owner') + t(' (hereinafter called the “LANDLORD”, which expression shall include his/her heirs, successors and assigns) of the FIRST PART;', ' (जिसे आगे “मकान मालिक” कहा जाएगा, जिसमें उसके उत्तराधिकारी व प्रतिनिधि भी सम्मिलित होंगे) प्रथम पक्ष;') },
          { t: 'center', x: t('AND', 'एवं') },
          { t: 'p', x: c.who('tenant') + t(' (hereinafter called the “TENANT”, which expression shall include his/her heirs, successors and assigns) of the SECOND PART.', ' (जिसे आगे “किरायेदार” कहा जाएगा, जिसमें उसके उत्तराधिकारी व प्रतिनिधि भी सम्मिलित होंगे) द्वितीय पक्ष।') },
          { t: 'p', x: t('WHEREAS the Landlord is the lawful owner of the property situated at ' + c.b('prop', 34) + ' (the “Premises”) and has agreed to let out the same to the Tenant, and the Tenant has agreed to take the Premises on rent on the following terms and conditions:',
            'जबकि मकान मालिक ' + c.b('prop', 34) + ' (“संपत्ति”) का वैध स्वामी है और उसे किरायेदार को किराये पर देने के लिए सहमत है, तथा किरायेदार निम्न शर्तों पर उक्त संपत्ति किराये पर लेने को सहमत है:') },
          { t: 'p', x: t('NOW THIS AGREEMENT WITNESSETH AS UNDER:', 'अतः यह अनुबंध निम्नानुसार साक्ष्यांकित किया जाता है:') }
        ];
        items.forEach(function (x) { out.push({ t: 'li', x: x }); });
        out.push({ t: 'p', x: t('IN WITNESS WHEREOF both the parties have signed this Agreement on the date mentioned above in the presence of the following witnesses.', 'इसके साक्ष्य में दोनों पक्षों ने उपरोक्त दिनांक को निम्न गवाहों की उपस्थिति में इस अनुबंध पर हस्ताक्षर किए।') });
        out.push({ t: 'sign', cols: [
          { l: t('LANDLORD', 'मकान मालिक'), n: c.name('owner') }, { l: t('TENANT', 'किरायेदार'), n: c.name('tenant') }] });
        out.push({ t: 'sign', cols: [
          { l: t('WITNESS 1', 'गवाह 1'), n: c.b('w1', 18) }, { l: t('WITNESS 2', 'गवाह 2'), n: c.b('w2', 18) }] });
        return out;
      }
    }),

    T({
      id: 'rentreceipt', icon: '🧾', group: 'receipt', en: 'Rent Receipt', hi: 'किराया रसीद',
      d_en: 'Receipt for rent paid (useful for HRA / records)', d_hi: 'किराया चुकाने की रसीद (HRA / रिकॉर्ड के लिए)',
      fields: [
        { k: 'date', t: 'date', en: 'Receipt date', hi: 'रसीद की तिथि' },
        { k: 'tenant_name', t: 'text', en: 'Tenant name', hi: 'किरायेदार का नाम', ph: 'Sunil Sharma' },
        { k: 'owner_name', t: 'text', en: 'Landlord name', hi: 'मकान मालिक का नाम', ph: 'Ramesh Kumar' },
        { k: 'prop', t: 'textarea', en: 'Property address', hi: 'संपत्ति का पता' },
        { k: 'from', t: 'text', en: 'Rent for (month / period)', hi: 'किस माह / अवधि का किराया', ph: 'April 2026' },
        { k: 'amount', t: 'number', en: 'Amount received (₹)', hi: 'प्राप्त राशि (₹)', ph: '8000' },
        { k: 'mode', t: 'select', en: 'Paid by', hi: 'भुगतान का तरीका', opts: [['Cash', 'Cash / नकद'], ['UPI', 'UPI'], ['Bank transfer', 'Bank transfer / बैंक ट्रांसफर'], ['Cheque', 'Cheque / चेक']] },
        { k: 'pan', t: 'text', en: "Landlord's PAN (if rent > ₹1 lakh a year)", hi: 'मकान मालिक का PAN (साल में ₹1 लाख से अधिक किराये पर)' }
      ],
      build: function (v, L) {
        var c = ctx(v, L), t = c.t, modeHi = { 'Cash': 'नकद', 'UPI': 'UPI', 'Bank transfer': 'बैंक ट्रांसफर', 'Cheque': 'चेक' };
        var mode = v.mode || 'Cash';
        return [
          { t: 'title', x: t('RENT RECEIPT', 'किराया रसीद') },
          { t: 'right', x: t('Date: ', 'दिनांक: ') + c.d('date') },
          { t: 'p', x: t('Received with thanks from ', 'धन्यवाद सहित प्राप्त हुए श्री/श्रीमती ') + c.b('tenant_name', 16) + t(' a sum of ', ' से राशि ') + c.money('amount') + t(' as rent for ', ' किराये के रूप में, अवधि ') + c.b('from', 12) + t(' of the property situated at ', ', संपत्ति स्थित ') + c.b('prop', 30) + t('. Paid by ' + mode + '.', '। भुगतान का तरीका: ' + (L === 'hi' ? (modeHi[mode] || mode) : mode) + '।') },
          v.pan ? { t: 'p', x: t("Landlord's PAN: ", 'मकान मालिक का PAN: ') + '<b>' + esc(v.pan) + '</b>' } : null,
          { t: 'p', x: t('I confirm that the above rent has been received by me.', 'मैं पुष्टि करता/करती हूँ कि उपरोक्त किराया मुझे प्राप्त हो गया है।') },
          { t: 'sign', cols: [{ l: t('LANDLORD (Signature)', 'मकान मालिक (हस्ताक्षर)'), n: c.name('owner') }] }
        ].filter(Boolean);
      }
    }),

    T({
      id: 'affidavit', icon: '📜', group: 'affidavit', en: 'General Affidavit', hi: 'सामान्य शपथ पत्र',
      d_en: 'Write your own statements, we add the format', d_hi: 'अपने कथन लिखें, फ़ॉर्मेट हम जोड़ देंगे',
      fields: [FIELD_PLACE, FIELD_DATE].concat(person('dep', 'Deponent', 'शपथकर्ता')).concat([
        { k: 'stmts', t: 'textarea', en: 'Statements (one per line)', hi: 'कथन (हर पंक्ति में एक)', ph: 'That I am a citizen of India.\nThat I have lost my original marksheet.', rows: 5, sep: true }
      ]),
      build: function (v, L) {
        var c = ctx(v, L), t = c.t, out = [
          { t: 'title', x: t('AFFIDAVIT', 'शपथ पत्र') },
          { t: 'p', x: t('I, ', 'मैं, ') + c.who('dep') + t(', do hereby solemnly affirm and state on oath as under:', ', सत्यनिष्ठा से शपथपूर्वक कथन करता/करती हूँ कि:') }
        ];
        c.lines('stmts', 'That the facts stated in this affidavit are true.', 'यह कि इस शपथ पत्र में दिए गए तथ्य सत्य हैं।').forEach(function (s) { out.push({ t: 'li', x: esc(s) }); });
        out.push({ t: 'right', x: t('DEPONENT', 'शपथकर्ता') });
        out.push({ t: 'title2', x: t('VERIFICATION', 'सत्यापन') });
        out.push({ t: 'p', x: t('Verified at ', 'सत्यापित किया जाता है कि ') + c.b('place', 10) + t(' on ', ' में दिनांक ') + c.d('date') + t(' that the contents of the above affidavit are true and correct to the best of my knowledge and belief and nothing material has been concealed therefrom.', ' को उपरोक्त शपथ पत्र की समस्त विषय-वस्तु मेरी जानकारी एवं विश्वास में सत्य व सही है तथा इसमें कुछ भी छिपाया नहीं गया है।') });
        out.push({ t: 'right', x: t('DEPONENT', 'शपथकर्ता') });
        return out;
      }
    }),

    T({
      id: 'namechange', icon: '✍️', group: 'affidavit', en: 'Name Change Affidavit', hi: 'नाम परिवर्तन शपथ पत्र',
      d_en: 'To correct or change your name in records', d_hi: 'रिकॉर्ड में नाम सुधारने या बदलने के लिए',
      fields: [FIELD_PLACE, FIELD_DATE].concat(person('dep', 'Deponent', 'शपथकर्ता')).concat([
        { k: 'oldname', t: 'text', en: 'Old name (as in records)', hi: 'पुराना नाम (रिकॉर्ड के अनुसार)', sep: true },
        { k: 'newname', t: 'text', en: 'New / correct name', hi: 'नया / सही नाम' },
        { k: 'docs', t: 'text', en: 'Documents showing the old name', hi: 'जिन दस्तावेज़ों में पुराना नाम है', ph: 'Aadhaar, school certificate' },
        { k: 'reason', t: 'text', en: 'Reason (optional)', hi: 'कारण (वैकल्पिक)', ph: 'spelling mistake / marriage' }
      ]),
      build: function (v, L) {
        var c = ctx(v, L), t = c.t;
        var out = [
          { t: 'title', x: t('AFFIDAVIT FOR CHANGE OF NAME', 'नाम परिवर्तन हेतु शपथ पत्र') },
          { t: 'p', x: t('I, ', 'मैं, ') + c.who('dep') + t(', do hereby solemnly affirm and declare as under:', ', सत्यनिष्ठा से शपथपूर्वक घोषणा करता/करती हूँ कि:') },
          { t: 'li', x: t('That my name in the records/documents (' + c.b('docs', 16) + ') is written as ' + c.b('oldname', 16) + '.', 'यह कि मेरा नाम अभिलेखों/दस्तावेज़ों (' + c.b('docs', 16) + ') में ' + c.b('oldname', 16) + ' लिखा हुआ है।') },
          { t: 'li', x: t('That my correct name is ' + c.b('newname', 16) + ', and from now on I shall be known and called by this name only.', 'यह कि मेरा सही नाम ' + c.b('newname', 16) + ' है और अब से मैं इसी नाम से जाना व पुकारा जाऊँगा/जाऊँगी।') },
          v.reason ? { t: 'li', x: t('That the reason for this change is: ' + esc(v.reason) + '.', 'यह कि इस परिवर्तन का कारण: ' + esc(v.reason) + ' है।') } : null,
          { t: 'li', x: t('That both names ' + c.b('oldname', 14) + ' and ' + c.b('newname', 14) + ' belong to one and the same person, that is, me.', 'यह कि दोनों नाम ' + c.b('oldname', 14) + ' एवं ' + c.b('newname', 14) + ' एक ही व्यक्ति, अर्थात मेरे ही हैं।') },
          { t: 'li', x: t('That this affidavit is being made for correction of my name in the concerned records.', 'यह कि यह शपथ पत्र संबंधित अभिलेखों में मेरा नाम सही कराने हेतु बनाया गया है।') },
          { t: 'right', x: t('DEPONENT', 'शपथकर्ता') },
          { t: 'title2', x: t('VERIFICATION', 'सत्यापन') },
          { t: 'p', x: t('Verified at ', 'सत्यापित किया जाता है कि ') + c.b('place', 10) + t(' on ', ' में दिनांक ') + c.d('date') + t(' that the contents of this affidavit are true and correct to the best of my knowledge and belief and nothing has been concealed.', ' को इस शपथ पत्र की सभी बातें मेरी जानकारी व विश्वास में सत्य हैं तथा कुछ भी छिपाया नहीं गया है।') },
          { t: 'right', x: t('DEPONENT', 'शपथकर्ता') }
        ];
        return out.filter(Boolean);
      }
    }),

    T({
      id: 'address', icon: '📍', group: 'affidavit', en: 'Address / Residence Affidavit', hi: 'निवास / पता शपथ पत्र',
      d_en: 'To state your present and permanent address', d_hi: 'वर्तमान व स्थायी पता बताने के लिए',
      fields: [FIELD_PLACE, FIELD_DATE].concat(person('dep', 'Deponent', 'शपथकर्ता')).concat([
        { k: 'curr', t: 'textarea', en: 'Present address', hi: 'वर्तमान पता', sep: true },
        { k: 'perm', t: 'textarea', en: 'Permanent address', hi: 'स्थायी पता' },
        { k: 'since', t: 'text', en: 'Living at present address since', hi: 'वर्तमान पते पर कब से रह रहे हैं', ph: '2018' },
        { k: 'purpose', t: 'text', en: 'Purpose', hi: 'उद्देश्य', ph: 'bank account / gas connection / school admission' }
      ]),
      build: function (v, L) {
        var c = ctx(v, L), t = c.t;
        return [
          { t: 'title', x: t('AFFIDAVIT OF RESIDENCE', 'निवास संबंधी शपथ पत्र') },
          { t: 'p', x: t('I, ', 'मैं, ') + c.who('dep') + t(', do hereby solemnly affirm and state on oath as under:', ', सत्यनिष्ठा से शपथपूर्वक कथन करता/करती हूँ कि:') },
          { t: 'li', x: t('That I am presently residing at ' + c.b('curr', 30) + ' since ' + c.b('since', 6) + '.', 'यह कि मैं वर्तमान में ' + c.b('curr', 30) + ' पर ' + c.b('since', 6) + ' से निवास कर रहा/रही हूँ।') },
          { t: 'li', x: t('That my permanent address is ' + c.b('perm', 30) + '.', 'यह कि मेरा स्थायी पता ' + c.b('perm', 30) + ' है।') },
          { t: 'li', x: t('That this affidavit is being given as proof of my residence for the purpose of ' + c.b('purpose', 18) + '.', 'यह कि यह शपथ पत्र ' + c.b('purpose', 18) + ' के प्रयोजन से मेरे निवास के प्रमाण स्वरूप दिया जा रहा है।') },
          { t: 'li', x: t('That the above facts are true and I shall be responsible for any wrong information.', 'यह कि उपरोक्त तथ्य सत्य हैं और किसी भी गलत जानकारी के लिए मैं स्वयं उत्तरदायी रहूँगा/रहूँगी।') },
          { t: 'right', x: t('DEPONENT', 'शपथकर्ता') },
          { t: 'title2', x: t('VERIFICATION', 'सत्यापन') },
          { t: 'p', x: t('Verified at ', 'सत्यापित किया जाता है कि ') + c.b('place', 10) + t(' on ', ' में दिनांक ') + c.d('date') + t(' that the contents of this affidavit are true and correct to the best of my knowledge and belief.', ' को इस शपथ पत्र की सभी बातें मेरी जानकारी व विश्वास में सत्य एवं सही हैं।') },
          { t: 'right', x: t('DEPONENT', 'शपथकर्ता') }
        ];
      }
    }),

    T({
      id: 'dob', icon: '🎂', group: 'affidavit', en: 'Date of Birth Affidavit', hi: 'जन्म तिथि शपथ पत्र',
      d_en: 'To correct or declare date of birth', d_hi: 'जन्म तिथि सुधारने या घोषित करने के लिए',
      fields: [FIELD_PLACE, FIELD_DATE].concat(person('dep', 'Deponent', 'शपथकर्ता')).concat([
        { k: 'dob', t: 'date', en: 'Correct date of birth', hi: 'सही जन्म तिथि', sep: true },
        { k: 'wrong', t: 'text', en: 'Wrong date of birth in record (if any)', hi: 'रिकॉर्ड में गलत जन्म तिथि (यदि हो)', ph: '12/05/1990' },
        { k: 'doc', t: 'text', en: 'Document with the wrong date', hi: 'जिस दस्तावेज़ में गलती है', ph: 'Aadhaar card' }
      ]),
      build: function (v, L) {
        var c = ctx(v, L), t = c.t;
        return [
          { t: 'title', x: t('AFFIDAVIT FOR DATE OF BIRTH', 'जन्म तिथि हेतु शपथ पत्र') },
          { t: 'p', x: t('I, ', 'मैं, ') + c.who('dep') + t(', do hereby solemnly affirm and state on oath as under:', ', सत्यनिष्ठा से शपथपूर्वक कथन करता/करती हूँ कि:') },
          { t: 'li', x: t('That my correct date of birth is ' + c.d('dob') + '.', 'यह कि मेरी सही जन्म तिथि ' + c.d('dob') + ' है।') },
          { t: 'li', x: t('That in my ' + c.b('doc', 14) + ' my date of birth has been wrongly recorded as ' + c.b('wrong', 12) + '.', 'यह कि मेरे ' + c.b('doc', 14) + ' में मेरी जन्म तिथि गलती से ' + c.b('wrong', 12) + ' अंकित हो गई है।') },
          { t: 'li', x: t('That both dates relate to one and the same person, that is, me.', 'यह कि दोनों तिथियाँ एक ही व्यक्ति, अर्थात मुझसे ही संबंधित हैं।') },
          { t: 'li', x: t('That this affidavit is being made for correction of the record.', 'यह कि यह शपथ पत्र अभिलेख में सुधार हेतु बनाया गया है।') },
          { t: 'right', x: t('DEPONENT', 'शपथकर्ता') },
          { t: 'title2', x: t('VERIFICATION', 'सत्यापन') },
          { t: 'p', x: t('Verified at ', 'सत्यापित किया जाता है कि ') + c.b('place', 10) + t(' on ', ' में दिनांक ') + c.d('date') + t(' that the contents of this affidavit are true and correct to the best of my knowledge and belief.', ' को इस शपथ पत्र की सभी बातें मेरी जानकारी व विश्वास में सत्य एवं सही हैं।') },
          { t: 'right', x: t('DEPONENT', 'शपथकर्ता') }
        ];
      }
    }),

    T({
      id: 'income', icon: '💰', group: 'affidavit', en: 'Income Affidavit', hi: 'आय शपथ पत्र',
      d_en: 'Annual income declaration for scholarship / certificates', d_hi: 'छात्रवृत्ति / प्रमाण पत्र के लिए वार्षिक आय की घोषणा',
      fields: [FIELD_PLACE, FIELD_DATE].concat(person('dep', 'Deponent', 'शपथकर्ता')).concat([
        { k: 'income', t: 'number', en: 'Total annual family income (₹)', hi: 'परिवार की कुल वार्षिक आय (₹)', ph: '150000', sep: true },
        { k: 'source', t: 'text', en: 'Source of income', hi: 'आय का स्रोत', ph: 'farming / private job / business' },
        { k: 'fy', t: 'text', en: 'Financial year', hi: 'वित्तीय वर्ष', ph: '2025-26' },
        { k: 'purpose', t: 'text', en: 'Purpose', hi: 'उद्देश्य', ph: 'scholarship / income certificate' }
      ]),
      build: function (v, L) {
        var c = ctx(v, L), t = c.t;
        return [
          { t: 'title', x: t('AFFIDAVIT OF INCOME', 'आय संबंधी शपथ पत्र') },
          { t: 'p', x: t('I, ', 'मैं, ') + c.who('dep') + t(', do hereby solemnly affirm and state on oath as under:', ', सत्यनिष्ठा से शपथपूर्वक कथन करता/करती हूँ कि:') },
          { t: 'li', x: t('That the total annual income of my family from all sources during the financial year ' + c.b('fy', 8) + ' is ' + c.money('income') + '.', 'यह कि वित्तीय वर्ष ' + c.b('fy', 8) + ' में सभी स्रोतों से मेरे परिवार की कुल वार्षिक आय ' + c.money('income') + ' है।') },
          { t: 'li', x: t('That the main source of income is ' + c.b('source', 14) + '.', 'यह कि आय का मुख्य स्रोत ' + c.b('source', 14) + ' है।') },
          { t: 'li', x: t('That I have not concealed any source of income of myself or my family members.', 'यह कि मैंने अपनी या अपने परिवार के सदस्यों की किसी भी आय को छिपाया नहीं है।') },
          { t: 'li', x: t('That this affidavit is being given for the purpose of ' + c.b('purpose', 18) + '.', 'यह कि यह शपथ पत्र ' + c.b('purpose', 18) + ' के प्रयोजन से दिया जा रहा है।') },
          { t: 'right', x: t('DEPONENT', 'शपथकर्ता') },
          { t: 'title2', x: t('VERIFICATION', 'सत्यापन') },
          { t: 'p', x: t('Verified at ', 'सत्यापित किया जाता है कि ') + c.b('place', 10) + t(' on ', ' में दिनांक ') + c.d('date') + t(' that the contents of this affidavit are true and correct to the best of my knowledge and belief and nothing has been concealed.', ' को इस शपथ पत्र की सभी बातें मेरी जानकारी व विश्वास में सत्य हैं तथा कुछ भी छिपाया नहीं गया है।') },
          { t: 'right', x: t('DEPONENT', 'शपथकर्ता') }
        ];
      }
    }),

    T({
      id: 'selfdecl', icon: '🙋', group: 'declaration', en: 'Self Declaration', hi: 'स्व-घोषणा पत्र',
      d_en: 'Simple self-declaration for any application', d_hi: 'किसी भी आवेदन के लिए सरल स्व-घोषणा',
      fields: [FIELD_PLACE, FIELD_DATE].concat(person('dep', 'Declarant', 'घोषणाकर्ता')).concat([
        { k: 'purpose', t: 'text', en: 'Declaration for', hi: 'किसलिए घोषणा', ph: 'job application / admission', sep: true },
        { k: 'stmts', t: 'textarea', en: 'Declaration points (one per line)', hi: 'घोषणा के बिंदु (हर पंक्ति में एक)', ph: 'That all information given in my application is true.', rows: 4 }
      ]),
      build: function (v, L) {
        var c = ctx(v, L), t = c.t, out = [
          { t: 'title', x: t('SELF DECLARATION', 'स्व-घोषणा पत्र') },
          { t: 'p', x: t('I, ', 'मैं, ') + c.who('dep') + t(', hereby declare for the purpose of ' + c.b('purpose', 16) + ' that:', ', ' + c.b('purpose', 16) + ' के प्रयोजन से घोषणा करता/करती हूँ कि:') }
        ];
        c.lines('stmts', 'That all the information given by me is true and correct.', 'यह कि मेरे द्वारा दी गई समस्त जानकारी सत्य एवं सही है।').forEach(function (s) { out.push({ t: 'li', x: esc(s) }); });
        out.push({ t: 'li', x: t('That if any information is found false, I shall be liable for action as per law.', 'यह कि कोई भी जानकारी गलत पाए जाने पर मैं नियमानुसार कार्यवाही का पात्र रहूँगा/रहूँगी।') });
        out.push({ t: 'p', x: t('Place: ', 'स्थान: ') + c.b('place', 10) + '&nbsp;&nbsp;&nbsp;&nbsp;' + t('Date: ', 'दिनांक: ') + c.d('date') });
        out.push({ t: 'right', x: t('DECLARANT', 'घोषणाकर्ता') });
        return out;
      }
    }),

    T({
      id: 'indemnity', icon: '🛡️', group: 'declaration', en: 'Indemnity Bond (Lost Document)', hi: 'क्षतिपूर्ति बंधपत्र (दस्तावेज़ खोने पर)',
      d_en: 'For duplicate of a lost certificate / document', d_hi: 'खोए प्रमाण पत्र / दस्तावेज़ की डुप्लीकेट प्रति के लिए',
      fields: [FIELD_PLACE, FIELD_DATE].concat(person('dep', 'Executant', 'निष्पादक')).concat([
        { k: 'docname', t: 'text', en: 'Lost document', hi: 'खोया हुआ दस्तावेज़', ph: '10th marksheet', sep: true },
        { k: 'docno', t: 'text', en: 'Document / roll no.', hi: 'दस्तावेज़ / रोल नंबर' },
        { k: 'authority', t: 'text', en: 'Issued by', hi: 'जारीकर्ता', ph: 'Board / University / Office' },
        { k: 'firno', t: 'text', en: 'FIR / lost report no. & date (if any)', hi: 'FIR / गुमशुदगी रिपोर्ट नं. व तिथि (यदि हो)' }
      ]),
      build: function (v, L) {
        var c = ctx(v, L), t = c.t;
        return [
          { t: 'title', x: t('INDEMNITY BOND', 'क्षतिपूर्ति बंधपत्र') },
          { t: 'p', x: t('This Indemnity Bond is executed at ', 'यह क्षतिपूर्ति बंधपत्र ') + c.b('place', 10) + t(' on ', ' में दिनांक ') + c.d('date') + t(' by ', ' को ') + c.who('dep') + t(' (the “Executant”) in favour of ' + c.b('authority', 16) + '.', ' (“निष्पादक”) द्वारा ' + c.b('authority', 16) + ' के पक्ष में निष्पादित किया गया।') },
          { t: 'li', x: t('That the Executant was issued ' + c.b('docname', 14) + ' bearing no. ' + c.b('docno', 10) + ' by ' + c.b('authority', 14) + '.', 'यह कि निष्पादक को ' + c.b('authority', 14) + ' द्वारा ' + c.b('docname', 14) + ' क्रमांक ' + c.b('docno', 10) + ' जारी किया गया था।') },
          { t: 'li', x: t('That the said document has been lost / misplaced and despite best efforts it could not be found. Report/FIR no.: ' + c.b('firno', 14) + '.', 'यह कि उक्त दस्तावेज़ खो गया है / गुम हो गया है और पूरी कोशिश के बाद भी नहीं मिला। रिपोर्ट/FIR क्रमांक: ' + c.b('firno', 14) + '।') },
          { t: 'li', x: t('That the Executant requests issue of a duplicate copy of the said document.', 'यह कि निष्पादक उक्त दस्तावेज़ की डुप्लीकेट प्रति जारी करने का अनुरोध करता/करती है।') },
          { t: 'li', x: t('That if the original document is found, the Executant shall return it / shall not use it, and shall keep the authority indemnified against any loss, claim or damage arising from misuse of the original.', 'यह कि यदि मूल दस्तावेज़ मिल जाता है तो निष्पादक उसे लौटा देगा / उपयोग नहीं करेगा, तथा मूल के दुरुपयोग से होने वाली किसी हानि, दावे या नुकसान की क्षतिपूर्ति करेगा।') },
          { t: 'p', x: t('IN WITNESS WHEREOF the Executant has signed this Bond on the date mentioned above.', 'इसके साक्ष्य में निष्पादक ने उपरोक्त दिनांक को इस बंधपत्र पर हस्ताक्षर किए।') },
          { t: 'sign', cols: [{ l: t('EXECUTANT', 'निष्पादक'), n: c.name('dep') }, { l: t('WITNESS', 'गवाह'), n: '' }] }
        ];
      }
    }),

    T({
      id: 'poa', icon: '🖋️', group: 'agreement', en: 'General Power of Attorney', hi: 'सामान्य मुख्तारनामा',
      d_en: 'Authorise someone to act on your behalf', d_hi: 'किसी को अपनी ओर से कार्य करने का अधिकार देना',
      fields: [FIELD_PLACE, FIELD_DATE].concat(person('prin', 'Principal (giver)', 'अधिकार देने वाला'))
        .concat(person('att', 'Attorney (receiver)', 'अधिकार पाने वाला'))
        .concat([{ k: 'powers', t: 'textarea', en: 'Powers given (one per line)', hi: 'दिए गए अधिकार (हर पंक्ति में एक)', ph: 'To sign and submit applications on my behalf.\nTo receive documents from government offices.', rows: 5, sep: true }]),
      build: function (v, L) {
        var c = ctx(v, L), t = c.t, out = [
          { t: 'title', x: t('GENERAL POWER OF ATTORNEY', 'सामान्य मुख्तारनामा') },
          { t: 'p', x: t('I, ', 'मैं, ') + c.who('prin') + t(' (the “Principal”), do hereby appoint ', ' (“अधिकार दाता”), एतद्द्वारा ') + c.who('att') + t(' (the “Attorney”) as my true and lawful attorney to act in my name and on my behalf as follows:', ' (“अधिकृत व्यक्ति”) को अपना विधिवत मुख्तार नियुक्त करता/करती हूँ, जो मेरे नाम से एवं मेरी ओर से निम्न कार्य कर सकेगा:') }
        ];
        c.lines('powers', 'To do all lawful acts on my behalf.', 'मेरी ओर से सभी वैध कार्य करना।').forEach(function (s) { out.push({ t: 'li', x: esc(s) }); });
        out.push({ t: 'p', x: t('I agree to ratify all lawful acts done by the Attorney under this Power of Attorney. This Power of Attorney remains valid until I cancel it in writing.', 'मैं इस मुख्तारनामे के अंतर्गत अधिकृत व्यक्ति द्वारा किए गए सभी वैध कार्यों को स्वीकार करूँगा/करूँगी। यह मुख्तारनामा मेरे द्वारा लिखित रूप से रद्द किए जाने तक मान्य रहेगा।') });
        out.push({ t: 'p', x: t('Place: ', 'स्थान: ') + c.b('place', 10) + '&nbsp;&nbsp;&nbsp;&nbsp;' + t('Date: ', 'दिनांक: ') + c.d('date') });
        out.push({ t: 'sign', cols: [{ l: t('PRINCIPAL', 'अधिकार दाता'), n: c.name('prin') }, { l: t('ATTORNEY (accepted)', 'अधिकृत व्यक्ति (स्वीकार)'), n: c.name('att') }] });
        out.push({ t: 'sign', cols: [{ l: t('WITNESS 1', 'गवाह 1'), n: '' }, { l: t('WITNESS 2', 'गवाह 2'), n: '' }] });
        return out;
      }
    }),

    T({
      id: 'noc', icon: '✅', group: 'declaration', en: 'No Objection Certificate (NOC)', hi: 'अनापत्ति प्रमाण पत्र (NOC)',
      d_en: 'Family / owner gives consent with no objection', d_hi: 'परिवार / मालिक की ओर से बिना आपत्ति सहमति',
      fields: [FIELD_PLACE, FIELD_DATE].concat(person('dep', 'Person giving NOC', 'NOC देने वाला')).concat([
        { k: 'toname', t: 'text', en: 'NOC given to (name)', hi: 'जिसे NOC दिया जा रहा है (नाम)', ph: 'Suresh Kumar', sep: true },
        { k: 'rel2', t: 'text', en: 'His/her relation with you', hi: 'आपसे संबंध', ph: 'son / tenant / employee' },
        { k: 'for', t: 'text', en: 'NOC is for', hi: 'NOC किस काम के लिए', ph: 'getting a driving licence / opening a shop at my premises' }
      ]),
      build: function (v, L) {
        var c = ctx(v, L), t = c.t;
        return [
          { t: 'title', x: t('NO OBJECTION CERTIFICATE', 'अनापत्ति प्रमाण पत्र') },
          { t: 'p', x: t('To Whomsoever It May Concern,', 'जिस किसी से भी संबंधित हो,') },
          { t: 'p', x: t('I, ', 'मैं, ') + c.who('dep') + t(', do hereby declare that I have no objection if ', ', घोषणा करता/करती हूँ कि मुझे कोई आपत्ति नहीं है यदि ') + c.b('toname', 16) + t(' (' + c.b('rel2', 10) + ') ', ' (' + c.b('rel2', 10) + ') ') + t('does the following: ', 'निम्न कार्य करता/करती है: ') + c.b('for', 30) + '.' },
          { t: 'p', x: t('I shall not raise any claim, dispute or objection regarding this in future. This NOC is given by me voluntarily and in full senses.', 'मैं भविष्य में इस संबंध में कोई दावा, विवाद या आपत्ति नहीं करूँगा/करूँगी। यह NOC मैंने स्वेच्छा से एवं पूरे होश-हवास में दिया है।') },
          { t: 'p', x: t('Place: ', 'स्थान: ') + c.b('place', 10) + '&nbsp;&nbsp;&nbsp;&nbsp;' + t('Date: ', 'दिनांक: ') + c.d('date') },
          { t: 'sign', cols: [{ l: t('SIGNATURE', 'हस्ताक्षर'), n: c.name('dep') }] }
        ];
      }
    })
  ];

  window.StampData = { templates: TEMPLATES, words: words, fmtDate: fmtDate, addMonths: addMonths, esc: esc };
})();
