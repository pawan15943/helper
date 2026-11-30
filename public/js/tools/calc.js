/* Helper — calculators. One engine for every calculator page: each page (tools/<slug>.blade.php) declares its inputs and
   names its formula in data-calc; this file reads the inputs, works out the answer live and shows it in big, plain words.
   Money is shown the Indian way (₹12,34,567 · 12.35 lakh). Everything runs in the browser. */
(function () {
  'use strict';
  var app = document.getElementById('calcApp'); if (!app) return;
  var T = function (en, hi) { return document.documentElement.lang === 'hi' ? hi : en; };
  var $ = function (s, r) { return (r || app).querySelector(s); }, $$ = function (s, r) { return Array.prototype.slice.call((r || app).querySelectorAll(s)); };
  var kind = app.dataset.calc, V = {}, C = { blue: '#0071e3', orange: '#ff9500', green: '#34c759', purple: '#af52de', gray: '#c7c7cc' };

  /* ---------- numbers ---------- */
  function num(s) { s = String(s == null ? '' : s).replace(/[^0-9.\-]/g, ''); return s === '' || s === '-' || s === '.' ? NaN : parseFloat(s); }
  function inr(n, dec) { return (+n || 0).toLocaleString('en-IN', { maximumFractionDigits: dec || 0, minimumFractionDigits: 0 }); }
  function rs(n) { return (n < 0 ? '-₹' : '₹') + inr(Math.abs(Math.round(n))); }
  function r2(x) { return Math.round(x * 100) / 100; }
  /* Money with paise: ₹11,800 or ₹11,238.10 */
  function paise(n) { n = r2(n); return (n < 0 ? '-₹' : '₹') + (Number.isInteger(n) ? inr(Math.abs(n)) : Math.abs(n).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 })); }
  function words(n) {
    n = Math.abs(n); if (!isFinite(n)) return '';
    if (n >= 1e7) return r2(n / 1e7) + T(' crore', ' करोड़');
    if (n >= 1e5) return r2(n / 1e5) + T(' lakh', ' लाख');
    if (n >= 1e3) return r2(n / 1e3) + T(' thousand', ' हज़ार');
    return '';
  }
  function rsW(n) { var w = words(n); return w ? '₹' + w : ''; }
  function pct(n, d) { return inr(r2(n), d == null ? 2 : d) + '%'; }
  function yrs(n) { return inr(n, 1) + T(n === 1 ? ' year' : ' years', ' साल'); }

  /* ---------- result pieces ---------- */
  function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
  function main(label, value, sub, color) { return { main: [label, value, sub || '', color || ''] }; }
  function render(r) {
    var h = '';
    if (r.error) { $('#calcRes').innerHTML = '<p class="cr-err">' + esc(r.error) + '</p>'; return; }
    if (r.main) h += '<div class="cr-main ' + r.main[3] + '"><span class="l">' + esc(r.main[0]) + '</span><b class="v">' + esc(r.main[1]) + '</b>' + (r.main[2] ? '<span class="s">' + esc(r.main[2]) + '</span>' : '') + '</div>';
    if (r.pie) {
      var tot = r.pie.reduce(function (a, p) { return a + Math.max(0, p[1]); }, 0) || 1, acc = 0, stops = [];
      r.pie.forEach(function (p) { var a = acc; acc += Math.max(0, p[1]) / tot * 100; stops.push(p[2] + ' ' + a + '% ' + acc + '%'); });
      h += '<div class="cr-pie"><div class="pie" style="background:conic-gradient(' + stops.join(',') + ')" role="img" aria-label="' + esc(r.pie.map(function (p) { return p[0] + ' ' + Math.round(Math.max(0, p[1]) / tot * 100) + '%'; }).join(', ')) + '"></div><ul>' +
        r.pie.map(function (p) { return '<li><span class="dot" style="background:' + p[2] + ';display:inline-block;width:12px;height:12px;border-radius:50%;margin-right:8px"></span>' + esc(p[0]) + ' <b>' + Math.round(Math.max(0, p[1]) / tot * 100) + '%</b></li>'; }).join('') + '</ul></div>';
    }
    if (r.rows) h += '<dl class="cr-rows">' + r.rows.map(function (x) {
      return '<div><dt>' + (x[3] ? '<span class="dot" style="background:' + x[3] + '"></span>' : '') + esc(x[0]) + '</dt><dd>' + esc(x[1]) + (x[2] ? '<small>' + esc(x[2]) + '</small>' : '') + '</dd></div>';
    }).join('') + '</dl>';
    if (r.note) h += '<p class="cr-note">' + esc(r.note) + '</p>';
    if (r.table) {
      var open = $('#calcRes details') ? $('#calcRes details').open : false;
      h += '<details class="cr-table"' + (open ? ' open' : '') + '><summary>' + esc(r.table.title) + '</summary><div class="wrap"><table><thead><tr>' +
        r.table.head.map(function (c) { return '<th scope="col">' + esc(c) + '</th>'; }).join('') + '</tr></thead><tbody>' +
        r.table.rows.map(function (row) { return '<tr>' + row.map(function (c) { return '<td>' + esc(c) + '</td>'; }).join('') + '</tr>'; }).join('') + '</tbody></table></div></details>';
    }
    $('#calcRes').innerHTML = h;
    last = r;
  }
  var last = null;

  /* Field checks: returns an error text or '' */
  function need(id, min, max, label) {
    var v = V[id], el = $('[data-field="' + id + '"]');
    var bad = !isFinite(v) || v < min || (max != null && v > max);
    if (el) el.classList.toggle('bad', bad);
    if (!bad) return '';
    return isFinite(v) ? T(label + ' should be between ' + inr(min, 2) + ' and ' + inr(max, 2) + '.', label + ' ' + inr(min, 2) + ' से ' + inr(max, 2) + ' के बीच होना चाहिए।')
      : T('Please enter ' + label.toLowerCase() + '.', 'कृपया ' + label + ' भरें।');
  }
  function firstErr() { for (var i = 0; i < arguments.length; i++) if (arguments[i]) return arguments[i]; return ''; }

  /* EMI for principal p, yearly rate (%), n months */
  function emiOf(p, rate, n) { var r = rate / 1200; return r ? p * r * Math.pow(1 + r, n) / (Math.pow(1 + r, n) - 1) : p / n; }

  /* ---------- the calculators ---------- */
  var CALC = {
    /* Loan EMI (home, car, personal, any loan) */
    emi: function () {
      var e = firstErr(need('amount', 1000, 1e10, T('Loan amount', 'लोन राशि')), need('rate', 0, 50, T('Interest rate', 'ब्याज दर')), need('years', 0.25, 40, T('Loan period', 'लोन अवधि')));
      if (e) return { error: e };
      var P = V.amount, n = Math.round(V.years * 12), emi = emiOf(P, V.rate, n), total = emi * n, int = total - P;
      var bal = P, r = V.rate / 1200, rows = [], yp = 0, yi = 0, y = 1;
      for (var m = 1; m <= n; m++) {
        var i = bal * r, pr = emi - i; bal = Math.max(0, bal - pr); yp += pr; yi += i;
        if (m % 12 === 0 || m === n) { rows.push([T('Year ', 'साल ') + y, rs(yp), rs(yi), rs(bal)]); yp = yi = 0; y++; }
      }
      return Object.assign(main(T('Monthly EMI', 'हर महीने की EMI'), rs(emi), T('for ', '') + n + T(' months', ' महीनों तक')), {
        pie: [[T('Loan amount', 'लोन राशि'), P, C.blue], [T('Interest', 'ब्याज'), int, C.orange]],
        rows: [[T('Loan amount', 'लोन राशि'), rs(P), rsW(P), C.blue], [T('Total interest', 'कुल ब्याज'), rs(int), rsW(int), C.orange], [T('Total amount to pay', 'कुल चुकाना होगा'), rs(total), rsW(total)]],
        table: { title: T('Year-wise schedule', 'साल-दर-साल हिसाब'), head: [T('Year', 'साल'), T('Principal paid', 'मूल चुकाया'), T('Interest paid', 'ब्याज चुकाया'), T('Loan left', 'बाकी लोन')], rows: rows },
        share: T('EMI ', 'EMI ') + rs(emi) + T(' per month', ' हर महीने')
      });
    },

    /* How much home loan can I get: EMI may use up to FOIR % of the income, minus EMIs already running */
    elig: function () {
      var e = firstErr(need('income', 1000, 1e9, T('Monthly income', 'महीने की आय')), need('emis', 0, 1e9, T('Current EMIs', 'चल रही EMI')), need('rate', 1, 30, T('Interest rate', 'ब्याज दर')), need('years', 1, 40, T('Loan period', 'लोन अवधि')));
      if (e) return { error: e };
      var foir = +(V.foir || 50), maxEmi = V.income * foir / 100 - V.emis, n = Math.round(V.years * 12), r = V.rate / 1200;
      if (maxEmi <= 0) return { error: T('Your current EMIs already use up the part of income banks allow. Close a loan or add a co-applicant’s income.', 'आपकी चल रही EMI पहले ही आय का वह हिस्सा ले रही हैं जो बैंक मानते हैं। कोई लोन बंद करें या सह-आवेदक की आय जोड़ें।') };
      var loan = r ? maxEmi * (Math.pow(1 + r, n) - 1) / (r * Math.pow(1 + r, n)) : maxEmi * n, total = maxEmi * n;
      return Object.assign(main(T('You may get a loan up to', 'आपको इतना लोन मिल सकता है'), rs(loan), rsW(loan), 'green'), {
        rows: [[T('Highest EMI you can pay', 'ज़्यादा से ज़्यादा EMI'), rs(maxEmi)], [T('Loan period', 'लोन अवधि'), yrs(V.years)], [T('Total interest', 'कुल ब्याज'), rs(total - loan), rsW(total - loan)], [T('Total amount to pay', 'कुल चुकाना होगा'), rs(total), rsW(total)]],
        note: T('This is an estimate. Banks also look at your age, credit score (CIBIL), job and the property value, and usually lend up to 75–90% of the property price.', 'यह एक अंदाज़ा है। बैंक आपकी उम्र, क्रेडिट स्कोर (CIBIL), नौकरी और प्रॉपर्टी की कीमत भी देखते हैं, और आम तौर पर प्रॉपर्टी की कीमत का 75–90% तक लोन देते हैं।'),
        share: T('Home loan eligibility ', 'होम लोन पात्रता ') + rs(loan)
      });
    },

    /* SIP with optional yearly step-up; money goes in at the start of each month */
    sip: function () {
      var e = firstErr(need('monthly', 100, 1e8, T('Monthly SIP', 'महीने की SIP')), need('rate', 0, 50, T('Expected return', 'अनुमानित रिटर्न')), need('years', 1, 50, T('Time period', 'अवधि')), need('step', 0, 100, T('Yearly increase', 'हर साल बढ़ोतरी')));
      if (e) return { error: e };
      var r = V.rate / 1200, n = Math.round(V.years * 12), P = V.monthly, bal = 0, inv = 0, rows = [];
      for (var m = 0; m < n; m++) {
        if (m && m % 12 === 0) P *= 1 + (V.step || 0) / 100;
        bal = (bal + P) * (1 + r); inv += P;
        if ((m + 1) % 12 === 0 || m === n - 1) rows.push([T('Year ', 'साल ') + Math.ceil((m + 1) / 12), rs(inv), rs(bal - inv), rs(bal)]);
      }
      return Object.assign(main(T('Money after ' + V.years + ' years', V.years + ' साल बाद आपके पैसे'), rs(bal), rsW(bal), 'green'), {
        pie: [[T('You invest', 'आपका निवेश'), inv, C.blue], [T('Returns', 'रिटर्न'), bal - inv, C.green]],
        rows: [[T('Total you invest', 'कुल निवेश'), rs(inv), rsW(inv), C.blue], [T('Estimated returns', 'अनुमानित रिटर्न'), rs(bal - inv), rsW(bal - inv), C.green], [T('Total value', 'कुल रकम'), rs(bal), rsW(bal)]],
        note: T('Mutual fund returns are not fixed. This uses the yearly return you entered for every year.', 'म्यूचुअल फ़ंड का रिटर्न तय नहीं होता। यहाँ हर साल वही रिटर्न माना गया है जो आपने भरा है।'),
        table: { title: T('Year-wise growth', 'साल-दर-साल बढ़त'), head: [T('Year', 'साल'), T('Invested', 'निवेश'), T('Returns', 'रिटर्न'), T('Value', 'रकम')], rows: rows },
        share: T('SIP value ', 'SIP रकम ') + rs(bal)
      });
    },

    /* One-time investment, compounded yearly */
    lump: function () {
      var e = firstErr(need('amount', 100, 1e10, T('Amount', 'राशि')), need('rate', 0, 50, T('Expected return', 'अनुमानित रिटर्न')), need('years', 1, 50, T('Time period', 'अवधि')));
      if (e) return { error: e };
      var rows = [], v = V.amount;
      for (var y = 1; y <= Math.ceil(V.years); y++) { v = V.amount * Math.pow(1 + V.rate / 100, Math.min(y, V.years)); rows.push([T('Year ', 'साल ') + y, rs(v - V.amount), rs(v)]); }
      var fv = V.amount * Math.pow(1 + V.rate / 100, V.years);
      return Object.assign(main(T('Money after ' + V.years + ' years', V.years + ' साल बाद आपके पैसे'), rs(fv), rsW(fv), 'green'), {
        pie: [[T('You invest', 'आपका निवेश'), V.amount, C.blue], [T('Returns', 'रिटर्न'), fv - V.amount, C.green]],
        rows: [[T('Amount you invest', 'निवेश'), rs(V.amount), rsW(V.amount), C.blue], [T('Estimated returns', 'अनुमानित रिटर्न'), rs(fv - V.amount), rsW(fv - V.amount), C.green], [T('Total value', 'कुल रकम'), rs(fv), rsW(fv)]],
        table: { title: T('Year-wise growth', 'साल-दर-साल बढ़त'), head: [T('Year', 'साल'), T('Returns', 'रिटर्न'), T('Value', 'रकम')], rows: rows },
        share: T('Lumpsum value ', 'एकमुश्त निवेश रकम ') + rs(fv)
      });
    },

    /* Fixed deposit, compounded quarterly by default (as Indian banks do) */
    fd: function () {
      var e = firstErr(need('amount', 100, 1e10, T('Deposit amount', 'जमा राशि')), need('rate', 0, 20, T('Interest rate', 'ब्याज दर')), need('years', 0, 20, T('Years', 'साल')), need('months', 0, 11, T('Months', 'महीने')));
      if (e) return { error: e };
      var t = V.years + V.months / 12; if (t <= 0) return { error: T('Please enter the time (years or months).', 'कृपया अवधि (साल या महीने) भरें।') };
      var f = +(V.freq || 4), A = V.amount * Math.pow(1 + V.rate / 100 / f, f * t);
      return Object.assign(main(T('Maturity amount', 'मैच्योरिटी पर मिलेंगे'), rs(A), rsW(A), 'green'), {
        pie: [[T('Deposit', 'जमा'), V.amount, C.blue], [T('Interest', 'ब्याज'), A - V.amount, C.green]],
        rows: [[T('Amount you deposit', 'जमा राशि'), rs(V.amount), rsW(V.amount), C.blue], [T('Interest you earn', 'मिलने वाला ब्याज'), rs(A - V.amount), rsW(A - V.amount), C.green], [T('Time', 'अवधि'), (V.years ? V.years + T(' yr ', ' साल ') : '') + (V.months ? V.months + T(' mo', ' महीने') : '')]],
        note: T('Senior citizens usually get about 0.5% more. Interest above the yearly limit may have TDS.', 'वरिष्ठ नागरिकों को आम तौर पर लगभग 0.5% ज़्यादा ब्याज मिलता है। सालाना सीमा से ज़्यादा ब्याज पर TDS कट सकता है।'),
        share: T('FD maturity ', 'FD मैच्योरिटी ') + rs(A)
      });
    },

    /* Recurring deposit: each instalment earns quarterly-compounded interest for the months it stays */
    rd: function () {
      var e = firstErr(need('monthly', 10, 1e8, T('Monthly deposit', 'हर महीने जमा')), need('rate', 0, 20, T('Interest rate', 'ब्याज दर')), need('months', 1, 240, T('Months', 'महीने')));
      if (e) return { error: e };
      var n = Math.round(V.months), M = 0;
      for (var i = 1; i <= n; i++) M += V.monthly * Math.pow(1 + V.rate / 400, (n - i + 1) / 3);
      var dep = V.monthly * n;
      return Object.assign(main(T('Maturity amount', 'मैच्योरिटी पर मिलेंगे'), rs(M), rsW(M), 'green'), {
        pie: [[T('Deposit', 'जमा'), dep, C.blue], [T('Interest', 'ब्याज'), M - dep, C.green]],
        rows: [[T('Total you deposit', 'कुल जमा'), rs(dep), rsW(dep), C.blue], [T('Interest you earn', 'मिलने वाला ब्याज'), rs(M - dep), rsW(M - dep), C.green], [T('Time', 'अवधि'), n + T(' months', ' महीने')]],
        share: T('RD maturity ', 'RD मैच्योरिटी ') + rs(M)
      });
    },

    /* PPF: deposit at the start of each year, interest added once a year */
    ppf: function () {
      var e = firstErr(need('yearly', 500, 150000, T('Yearly deposit', 'हर साल जमा')), need('rate', 1, 15, T('Interest rate', 'ब्याज दर')), need('years', 15, 50, T('Time period', 'अवधि')));
      if (e) return { error: e };
      var bal = 0, rows = [], n = Math.round(V.years);
      for (var y = 1; y <= n; y++) { bal = (bal + V.yearly) * (1 + V.rate / 100); rows.push([T('Year ', 'साल ') + y, rs(V.yearly * y), rs(bal - V.yearly * y), rs(bal)]); }
      var dep = V.yearly * n;
      return Object.assign(main(T('Maturity amount', 'मैच्योरिटी पर मिलेंगे'), rs(bal), rsW(bal), 'green'), {
        pie: [[T('Deposit', 'जमा'), dep, C.blue], [T('Interest', 'ब्याज'), bal - dep, C.green]],
        rows: [[T('Total you deposit', 'कुल जमा'), rs(dep), rsW(dep), C.blue], [T('Interest you earn (tax-free)', 'मिलने वाला ब्याज (टैक्स-फ़्री)'), rs(bal - dep), rsW(bal - dep), C.green]],
        note: T('PPF runs 15 years and can be extended in blocks of 5 years. Deposit before the 5th of the month to earn that month’s interest. The government sets the rate every quarter.', 'PPF 15 साल का होता है और 5-5 साल के लिए बढ़ाया जा सकता है। उस महीने का ब्याज पाने के लिए 5 तारीख से पहले जमा करें। ब्याज दर सरकार हर तिमाही तय करती है।'),
        table: { title: T('Year-wise growth', 'साल-दर-साल बढ़त'), head: [T('Year', 'साल'), T('Deposited', 'जमा'), T('Interest', 'ब्याज'), T('Balance', 'बैलेंस')], rows: rows },
        share: T('PPF maturity ', 'PPF मैच्योरिटी ') + rs(bal)
      });
    },

    /* Compound interest */
    ci: function () {
      var e = firstErr(need('amount', 1, 1e10, T('Principal', 'मूलधन')), need('rate', 0, 100, T('Interest rate', 'ब्याज दर')), need('years', 0.1, 100, T('Time', 'समय')));
      if (e) return { error: e };
      var f = +(V.freq || 1), A = V.amount * Math.pow(1 + V.rate / 100 / f, f * V.years), rows = [];
      for (var y = 1; y <= Math.ceil(V.years); y++) { var a = V.amount * Math.pow(1 + V.rate / 100 / f, f * Math.min(y, V.years)); rows.push([T('Year ', 'साल ') + y, rs(a - V.amount), rs(a)]); }
      return Object.assign(main(T('Total amount', 'कुल रकम'), rs(A), rsW(A), 'green'), {
        pie: [[T('Principal', 'मूलधन'), V.amount, C.blue], [T('Interest', 'ब्याज'), A - V.amount, C.green]],
        rows: [[T('Principal', 'मूलधन'), rs(V.amount), rsW(V.amount), C.blue], [T('Compound interest', 'चक्रवृद्धि ब्याज'), rs(A - V.amount), rsW(A - V.amount), C.green]],
        table: { title: T('Year-wise growth', 'साल-दर-साल बढ़त'), head: [T('Year', 'साल'), T('Interest', 'ब्याज'), T('Amount', 'रकम')], rows: rows },
        share: T('Compound interest ', 'चक्रवृद्धि ब्याज ') + rs(A - V.amount)
      });
    },

    /* Simple interest — % per year, or the local way: ₹ per ₹100 per month ("2 rupaye saikda") */
    si: function () {
      var monthly = V.rtype === 'month', rid = monthly ? 'rateM' : 'rate';
      var e = firstErr(need('amount', 1, 1e10, T('Principal', 'मूलधन')), need(rid, 0, monthly ? 20 : 100, T('Interest rate', 'ब्याज दर')), need('years', 0, 100, T('Years', 'साल')), need('months', 0, 11, T('Months', 'महीने')), need('days', 0, 30, T('Days', 'दिन')));
      if (e) return { error: e };
      var months = V.years * 12 + V.months + V.days / 30, rate = V[rid];
      if (months <= 0) return { error: T('Please enter the time.', 'कृपया समय भरें।') };
      var I = monthly ? V.amount * rate / 100 * months : V.amount * rate / 100 * months / 12, yearly = monthly ? rate * 12 : rate;
      return Object.assign(main(T('Interest', 'ब्याज'), rs(I), rsW(I), 'orange'), {
        rows: [[T('Principal', 'मूलधन'), rs(V.amount), rsW(V.amount)], [T('Interest', 'ब्याज'), rs(I), rsW(I)], [T('Total amount', 'कुल रकम (मूलधन + ब्याज)'), rs(V.amount + I), rsW(V.amount + I)],
          [T('Interest per month', 'हर महीने का ब्याज'), rs(V.amount * yearly / 1200)], [T('Same as yearly rate', 'सालाना दर के बराबर'), pct(yearly)]],
        share: T('Interest ', 'ब्याज ') + rs(I)
      });
    },

    /* Gratuity (Payment of Gratuity Act): 15 days' pay for each year, 26 working days a month */
    grat: function () {
      var e = firstErr(need('salary', 100, 1e8, T('Last monthly salary', 'आखिरी महीने की सैलरी')), need('years', 0, 60, T('Years of service', 'नौकरी के साल')), need('months', 0, 11, T('Months', 'महीने')));
      if (e) return { error: e };
      var Y = Math.floor(V.years) + (V.months >= 6 ? 1 : 0), G = 15 * V.salary * Y / 26, cap = 2000000, capped = G > cap;
      var r = main(T('Your gratuity', 'आपकी ग्रेच्युटी'), rs(Math.min(G, cap)), rsW(Math.min(G, cap)), 'green');
      r.rows = [[T('Years counted', 'गिने गए साल'), Y + T(' years', ' साल'), V.months ? T('6 months or more count as a full year', '6 महीने या ज़्यादा पूरा साल गिने जाते हैं') : ''], [T('Formula', 'फ़ॉर्मूला'), '15 × ' + rs(V.salary) + ' × ' + Y + ' ÷ 26']];
      if (capped) r.rows.push([T('Worked out amount', 'हिसाब से रकम'), rs(G), T('Limit is ₹20 lakh', 'सीमा ₹20 लाख है')]);
      r.note = Y < 5 ? T('Gratuity is usually paid after 5 years of continuous service (less on death or disability).', 'ग्रेच्युटी आम तौर पर 5 साल की लगातार नौकरी के बाद मिलती है (मृत्यु या विकलांगता में इससे कम पर भी)।')
        : T('Salary here means the last basic pay plus dearness allowance (DA). Gratuity up to ₹20 lakh is tax-free for most private employees.', 'यहाँ सैलरी का मतलब आखिरी बेसिक पे और महंगाई भत्ता (DA) है। ज़्यादातर प्राइवेट कर्मचारियों के लिए ₹20 लाख तक की ग्रेच्युटी टैक्स-फ़्री है।');
      r.share = T('Gratuity ', 'ग्रेच्युटी ') + rs(Math.min(G, cap));
      return r;
    },

    /* GST: add to a price, or take it out of a price that already has it */
    gst: function () {
      var rate = V.rate === 'other' ? V.custom : +V.rate;
      var e = firstErr(need('amount', 0.01, 1e12, T('Amount', 'राशि')), V.rate === 'other' ? need('custom', 0, 100, T('GST rate', 'GST दर')) : '');
      if (e) return { error: e };
      var base, tax;
      if (V.mode === 'remove') { base = V.amount * 100 / (100 + rate); tax = V.amount - base; } else { base = V.amount; tax = V.amount * rate / 100; }
      var total = base + tax, two = paise;
      return Object.assign(main(V.mode === 'remove' ? T('Price without GST', 'GST के बिना कीमत') : T('Price with GST', 'GST मिलाकर कीमत'), two(V.mode === 'remove' ? base : total), T('GST ', 'GST ') + rate + '%'), {
        rows: [[T('Price before GST', 'GST से पहले कीमत'), two(base)], [T('CGST (' + rate / 2 + '%)', 'CGST (' + rate / 2 + '%)'), two(tax / 2)], [T('SGST (' + rate / 2 + '%)', 'SGST (' + rate / 2 + '%)'), two(tax / 2)], [T('Total GST', 'कुल GST'), two(tax)], [T('Price with GST', 'GST मिलाकर कीमत'), two(total)]],
        note: T('Inside one state GST is split into CGST + SGST. For sale to another state the whole amount is IGST.', 'एक ही राज्य में GST, CGST + SGST में बँटता है। दूसरे राज्य में बिक्री पर पूरी रकम IGST होती है।'),
        share: T('GST ', 'GST ') + two(tax) + ', ' + T('total ', 'कुल ') + two(total)
      });
    },

    /* Percentage: three everyday questions */
    pct: function () {
      var m = V.mode || 'of', d = function (n) { return inr(r2(n), 2); };
      if (m === 'of') {
        var e = firstErr(need('p1', -1e9, 1e9, T('Percent', 'प्रतिशत')), need('v1', -1e12, 1e12, T('Number', 'संख्या'))); if (e) return { error: e };
        var a = V.p1 * V.v1 / 100;
        return Object.assign(main(V.p1 + T('% of ', '% का ') + d(V.v1), d(a)), { rows: [[T('Formula', 'फ़ॉर्मूला'), d(V.v1) + ' × ' + V.p1 + ' ÷ 100']], share: V.p1 + '% ' + T('of', 'का') + ' ' + d(V.v1) + ' = ' + d(a) });
      }
      if (m === 'what') {
        var e2 = firstErr(need('p2', -1e12, 1e12, T('Number', 'संख्या')), need('v2', -1e12, 1e12, T('Total', 'कुल'))); if (e2) return { error: e2 };
        if (!V.v2) return { error: T('The total cannot be 0.', 'कुल 0 नहीं हो सकता।') };
        var b = V.p2 / V.v2 * 100;
        return Object.assign(main(d(V.p2) + T(' out of ', ' / ') + d(V.v2), pct(b)), { rows: [[T('Formula', 'फ़ॉर्मूला'), d(V.p2) + ' ÷ ' + d(V.v2) + ' × 100']], share: d(V.p2) + ' / ' + d(V.v2) + ' = ' + pct(b) });
      }
      var e3 = firstErr(need('from', -1e12, 1e12, T('Old value', 'पुरानी संख्या')), need('to', -1e12, 1e12, T('New value', 'नई संख्या'))); if (e3) return { error: e3 };
      if (!V.from) return { error: T('The old value cannot be 0.', 'पुरानी संख्या 0 नहीं हो सकती।') };
      var c = (V.to - V.from) / Math.abs(V.from) * 100, up = c >= 0;
      return Object.assign(main(up ? T('Increase', 'बढ़ोतरी') : T('Decrease', 'कमी'), pct(Math.abs(c)), T('Difference ', 'अंतर ') + d(V.to - V.from), up ? 'green' : 'red'), { rows: [[T('Formula', 'फ़ॉर्मूला'), '(' + d(V.to) + ' − ' + d(V.from) + ') ÷ ' + d(Math.abs(V.from)) + ' × 100']], share: (up ? '+' : '−') + pct(Math.abs(c)) });
    },

    /* Discount, with an optional extra discount on top */
    disc: function () {
      var e = firstErr(need('price', 0.01, 1e12, T('Price', 'कीमत')), need('d1', 0, 100, T('Discount', 'छूट')), need('d2', 0, 100, T('Extra discount', 'अतिरिक्त छूट')));
      if (e) return { error: e };
      var pay = V.price * (1 - V.d1 / 100) * (1 - V.d2 / 100), save = V.price - pay, two = paise;
      return Object.assign(main(T('You pay', 'आपको देने होंगे'), two(pay), T('You save ', 'आपकी बचत ') + two(save), 'green'), {
        rows: [[T('Original price', 'असली कीमत'), two(V.price)], [T('You save', 'बचत'), two(save)], [T('Total discount', 'कुल छूट'), pct(save / V.price * 100)]],
        note: V.d2 ? T('Two discounts are not added: ' + V.d1 + '% + ' + V.d2 + '% extra is ' + r2(save / V.price * 100) + '% in total.', 'दो छूट जुड़ती नहीं हैं: ' + V.d1 + '% + ' + V.d2 + '% अतिरिक्त कुल ' + r2(save / V.price * 100) + '% होती है।') : '',
        share: T('Pay ', 'देने होंगे ') + two(pay) + T(', save ', ', बचत ') + two(save)
      });
    },

    /* Age on a date: years, months, days */
    age: function () {
      var a = V.dob ? new Date(V.dob + 'T00:00:00') : null, b = V.on ? new Date(V.on + 'T00:00:00') : null;
      if (!a || isNaN(a)) return { error: T('Please enter the date of birth.', 'कृपया जन्म तिथि भरें।') };
      if (!b || isNaN(b)) return { error: T('Please enter the date to count the age on.', 'कृपया वह तारीख भरें जिस दिन की उम्र चाहिए।') };
      if (a > b) return { error: T('The date of birth is after the other date.', 'जन्म तिथि दूसरी तारीख के बाद की है।') };
      var y = b.getFullYear() - a.getFullYear(), m = b.getMonth() - a.getMonth(), d = b.getDate() - a.getDate();
      if (d < 0) { m--; d += new Date(b.getFullYear(), b.getMonth(), 0).getDate(); }
      if (m < 0) { y--; m += 12; }
      var days = Math.round((b - a) / 864e5), next = new Date(b.getFullYear(), a.getMonth(), a.getDate());
      if (next < b) next.setFullYear(b.getFullYear() + 1);
      var toNext = Math.round((next - b) / 864e5), dn = T(['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'], ['रविवार', 'सोमवार', 'मंगलवार', 'बुधवार', 'गुरुवार', 'शुक्रवार', 'शनिवार'])[a.getDay()];
      var txt = y + T(' years ', ' साल ') + m + T(' months ', ' महीने ') + d + T(' days', ' दिन');
      return Object.assign(main(T('Age', 'उम्र'), txt, T('on ', '') + b.toLocaleDateString(T('en-IN', 'hi-IN'), { day: 'numeric', month: 'long', year: 'numeric' }) + T('', ' को')), {
        rows: [[T('Total months', 'कुल महीने'), inr(y * 12 + m)], [T('Total weeks', 'कुल हफ़्ते'), inr(Math.floor(days / 7))], [T('Total days', 'कुल दिन'), inr(days)], [T('Born on a', 'जन्म का दिन'), dn], [T('Next birthday in', 'अगला जन्मदिन'), toNext ? inr(toNext) + T(' days', ' दिन में') : T('Today! Happy birthday', 'आज! जन्मदिन मुबारक')]],
        share: T('Age ', 'उम्र ') + txt
      });
    },

    /* BMI with WHO ranges, height in cm or feet + inches */
    bmi: function () {
      var e = need('weight', 2, 400, T('Weight', 'वज़न')), h;
      if (V.hunit === 'ft') { e = e || need('ft', 1, 8, T('Feet', 'फ़ुट')) || need('inch', 0, 11.9, T('Inches', 'इंच')); h = (V.ft * 12 + V.inch) * 2.54; }
      else { e = e || need('cm', 50, 250, T('Height', 'लंबाई')); h = V.cm; }
      if (e) return { error: e };
      var m = h / 100, b = V.weight / (m * m), cat, col;
      if (b < 18.5) { cat = T('Underweight', 'कम वज़न'); col = 'orange'; }
      else if (b < 25) { cat = T('Healthy weight', 'सही वज़न'); col = 'green'; }
      else if (b < 30) { cat = T('Overweight', 'ज़्यादा वज़न'); col = 'orange'; }
      else { cat = T('Obese', 'मोटापा'); col = 'red'; }
      var lo = 18.5 * m * m, hi = 24.9 * m * m;
      return Object.assign(main(T('Your BMI', 'आपका BMI'), inr(r2(b), 1), cat, col), {
        rows: [[T('Healthy weight for your height', 'आपकी लंबाई के लिए सही वज़न'), inr(lo, 1) + ' – ' + inr(hi, 1) + ' kg'], [T('Below 18.5', '18.5 से कम'), T('Underweight', 'कम वज़न')], ['18.5 – 24.9', T('Healthy', 'सही')], ['25 – 29.9', T('Overweight', 'ज़्यादा वज़न')], [T('30 and above', '30 या ज़्यादा'), T('Obese', 'मोटापा')]],
        note: T('BMI is a rough guide, not a diagnosis. For many Indians doctors suggest staying below 23. Please talk to your doctor about your health.', 'BMI एक मोटा अंदाज़ा है, जाँच नहीं। कई भारतीयों के लिए डॉक्टर 23 से कम रखने की सलाह देते हैं। अपनी सेहत के बारे में डॉक्टर से बात करें।'),
        share: 'BMI ' + inr(r2(b), 1) + ' (' + cat + ')'
      });
    }
  };

  /* ---------- reading inputs ---------- */
  function read(el) { V[el.dataset.f] = el.dataset.kind === 'date' ? el.value : num(el.value); }
  function showWords(id) {
    var el = $('[data-f="' + id + '"]'), w = $('[data-words="' + id + '"]'); if (!el || !w) return;
    w.textContent = el.dataset.kind === 'money' && isFinite(V[id]) ? words(V[id]) ? '₹ ' + words(V[id]) : '' : '';
  }
  function fmtMoney(el) { if (el.dataset.kind === 'money' && isFinite(V[el.dataset.f])) el.value = inr(V[el.dataset.f], 2); }
  function syncRange(id) { var r = $('[data-r="' + id + '"]'); if (r && isFinite(V[id])) r.value = Math.min(+r.max, Math.max(+r.min, V[id])); }
  function toggles() {
    $$('[data-show]').forEach(function (el) {
      var ok = el.dataset.show.split(';').every(function (cond) { var p = cond.split('='); return p[1].split('|').indexOf(String(V[p[0]])) >= 0; });
      el.hidden = !ok;
    });
  }
  function run() {
    toggles();
    var r;
    try { r = CALC[kind](); } catch (e) { if (window.console) console.error(e); r = { error: T('Please check the numbers.', 'कृपया संख्याएँ जाँचें।') }; }
    if (r.main && r.main[0] === '') r.main[0] = T('Result', 'नतीजा');
    render(r);
  }

  $$('[data-f]').forEach(function (el) {
    read(el); showWords(el.dataset.f);
    el.addEventListener('input', function () { read(el); showWords(el.dataset.f); syncRange(el.dataset.f); run(); });
    el.addEventListener('blur', function () { fmtMoney(el); });
    el.addEventListener('focus', function () { if (el.dataset.kind !== 'date') setTimeout(function () { el.select(); }, 0); });
  });
  $$('[data-r]').forEach(function (r) {
    r.addEventListener('input', function () {
      var id = r.dataset.r, el = $('[data-f="' + id + '"]'); V[id] = +r.value;
      el.value = el.dataset.kind === 'money' ? inr(V[id]) : r.value; showWords(id); run();
    });
  });
  $$('[data-choice]').forEach(function (b) {
    var id = b.dataset.choice; if (b.getAttribute('aria-pressed') === 'true') V[id] = b.dataset.v;
    b.addEventListener('click', function () {
      V[id] = b.dataset.v;
      $$('[data-choice="' + id + '"]').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      run();
    });
  });

  /* defaults for date fields: "today" */
  $$('[data-kind="date"]').forEach(function (el) { if (el.dataset.f === 'on' && !el.value) { var d = new Date(); el.value = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0'); read(el); } });
  var start = {}; $$('[data-f]').forEach(function (el) { start[el.dataset.f] = el.value; });
  var startC = {}; $$('[data-choice][aria-pressed="true"]').forEach(function (b) { startC[b.dataset.choice] = b.dataset.v; });

  document.getElementById('calcReset').addEventListener('click', function () {
    $$('[data-f]').forEach(function (el) { el.value = start[el.dataset.f]; read(el); showWords(el.dataset.f); syncRange(el.dataset.f); el.closest('.cf').classList.remove('bad'); });
    Object.keys(startC).forEach(function (id) { V[id] = startC[id]; $$('[data-choice="' + id + '"]').forEach(function (x) { x.setAttribute('aria-pressed', x.dataset.v === startC[id] ? 'true' : 'false'); }); });
    run();
  });
  document.getElementById('calcShare').addEventListener('click', function () {
    var h1 = document.querySelector('#calcApp h1'), name = h1 ? h1.innerText.trim() : document.title;
    var text = name + ': ' + (last && last.share ? last.share : '') + '\n' + location.href.split('#')[0];
    if (navigator.share) navigator.share({ title: name, text: text }).catch(function () {});
    else window.open('https://wa.me/?text=' + encodeURIComponent(text), '_blank', 'noopener');
  });
  document.getElementById('calcPrint').addEventListener('click', function () { var d = $('#calcRes details'); if (d) d.open = true; window.print(); });
  window.addEventListener('helper:lang', function () { $$('[data-f]').forEach(function (el) { showWords(el.dataset.f); }); run(); });

  run();
  window.HelperCalc = { CALC: CALC, V: V, run: run };   // used by the QA script
})();
