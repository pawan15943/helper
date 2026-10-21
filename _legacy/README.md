# Helper – Phase 1 (htdocs/test)

## XAMPP par chalana
1. Is `test` folder ko `C:\xampp\htdocs\` mein rakhiye.
2. XAMPP Control Panel se **Apache** start kijiye (PHP 7.4+ ya 8 chalega).
3. Browser mein kholiye: `http://localhost/test/`
4. Mobile par test: phone aur PC same Wi-Fi par hon, phir phone mein `http://<PC-ka-IP>/test/` kholiye.

## Phase 1 mein kya bana
- Naya Apple-style, mobile-first home page (`index.html`): search, Hindi/English, dark mode, neeche tab bar.
- Shared design system: `assets/app.css`, `assets/app.js` (agle phases ke tool pages bhi isi par banenge).
- `privacy.html` aur `terms.html` (Hindi + English).
- Legal fixes: fake 4.9 rating schema hataya, counter ki nakli starting numbers hatakar 0 se shuru, `counter.json` public access se band (`.htaccess`), counter sirf apne pages count karta hai.

## Agle phases
- Phase 2: Photo tools (Passport, Photo/Signature Resize, Compress Image) naye design mein.
- Phase 3: Print tools (A4 ID Card, Photo Sheet).
- Phase 4: PDF tools (6 pages).
- Phase 5: Hindi Typing + Video, aur live domain par SEO setup.

## Live karne se pehle
- `sitemap.xml`, `robots.txt` mein `YOUR-DOMAIN.com` badaliye.
- `privacy.html` mein `hello@your-domain.com` apna email kijiye.
