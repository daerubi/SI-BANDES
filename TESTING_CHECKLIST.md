# Testing Checklist untuk <https://ajarisi.rf.gd/>

## 🧪 PANDUAN TESTING WEBSITE

### ⚠️ CATATAN PENTING

Website saat ini mengembalikan **HTTP 403 Forbidden** saat diakses secara programmatic.
Ini mungkin karena:

1. Cloudflare/WAF protection
2. Bot detection
3. Server configuration

**Solusi**: Testing harus dilakukan manual melalui browser.

---

## ✅ CHECKLIST TESTING

### 1. **Homepage Loading**

- [ ] Buka <https://ajarisi.rf.gd/>
- [ ] Cek apakah halaman loading dengan benar
- [ ] Cek apakah background gradient terlihat (purple-indigo)
- [ ] Cek apakah hero section terlihat

### 2. **Navbar Testing**

#### **Menu Items:**

- [ ] **Beranda** → Klik, harus kembali ke index.html
- [ ] **Cek Penerima** → Klik, harus ke halaman cek_bansos
- [ ] **Kabar Desa** → Klik, harus ke halaman berita
- [ ] **Kontak** → Klik, harus ke halaman kontak
- [ ] **Sosial Media** → Klik dropdown, cek submenu:
  - [ ] Facebook Page
  - [ ] Instagram
  - [ ] Website Resmi
- [ ] **Daftar** → Klik, harus ke halaman register
- [ ] **Masuk** (button) → Klik, harus ke halaman login

#### **Visual Check:**

- [ ] Navbar transparan saat di atas
- [ ] Navbar putih solid saat scroll down
- [ ] Button "Masuk" terlihat jelas (putih dengan border)
- [ ] Dropdown menu muncul dengan benar

### 3. **Hero Section Testing**

#### **Buttons:**

- [ ] **Ajukan Usulan** (button putih) → Klik, harus ke login
- [ ] **Cek Status** (button outline) → Klik, harus ke cek_bansos

#### **Visual Check:**

- [ ] Button "Ajukan Usulan" terlihat jelas (putih solid dengan glow)
- [ ] Button "Cek Status" terlihat jelas (outline putih dengan blur)
- [ ] Kedua button memiliki shadow yang terlihat
- [ ] Hover effect bekerja (scale up + shadow)

### 4. **Content Section**

- [ ] 3 Feature boxes terlihat:
  - [ ] Registrasi Mudah
  - [ ] GPS Tagging
  - [ ] Transparansi Data
- [ ] Hover effect pada feature boxes bekerja

### 5. **Footer Testing**

#### **4 Kolom Footer:**

- [ ] **Kolom 1 - Brand & Social**:
  - [ ] Logo SI-BANDES terlihat
  - [ ] 4 social buttons (Facebook, Instagram, Twitter, YouTube)
  - [ ] Social buttons bisa diklik
  - [ ] Hover effect bekerja (transform up)

- [ ] **Kolom 2 - Menu Cepat**:
  - [ ] Link Beranda
  - [ ] Link Cek Penerima
  - [ ] Link Kabar Desa
  - [ ] Link Daftar Akun
  - [ ] Link Login

- [ ] **Kolom 3 - Kontak**:
  - [ ] Alamat terlihat
  - [ ] Telepon terlihat
  - [ ] Email terlihat
  - [ ] Website link terlihat

- [ ] **Kolom 4 - Layanan**:
  - [ ] Link Kontak
  - [ ] Link Informasi
  - [ ] Link Dokumentasi

#### **Footer Bottom:**

- [ ] Copyright text terlihat: "© 2026 SI-BANDES. Dikembangkan oleh H.DAERUBI HILMI,S.Kom"
- [ ] Quote terlihat: "ALLAHUMA BARRIK LANA FI UMRINA"

### 6. **Responsive Testing**

#### **Desktop (1920x1080):**

- [ ] Layout 2 kolom (text + image)
- [ ] Navbar horizontal
- [ ] Footer 4 kolom

#### **Tablet (768px):**

- [ ] Layout masih rapi
- [ ] Navbar collapse ke hamburger
- [ ] Footer 2 kolom

#### **Mobile (375px):**

- [ ] Layout 1 kolom
- [ ] Hamburger menu berfungsi
- [ ] Footer stack vertical
- [ ] Buttons full width

### 7. **Performance Check**

- [ ] Page load < 3 detik
- [ ] Images loading dengan baik
- [ ] No console errors (F12)
- [ ] Smooth animations

### 8. **Browser Compatibility**

- [ ] Chrome/Edge ✅
- [ ] Firefox ✅
- [ ] Safari ✅
- [ ] Mobile browsers ✅

---

## 🐛 KNOWN ISSUES TO CHECK

### **Issue 1: Button Visibility**

**Sebelumnya**: Button tidak terlihat karena degradasi warna
**Fix**: Added border, double shadow, glow effect
**Test**: Apakah button sekarang sangat terlihat?

### **Issue 2: Link Navigation**

**Sebelumnya**: Link menggunakan `?page=xxx` tidak berfungsi
**Fix**: Changed to `index.php?page=xxx`
**Test**: Apakah semua link berfungsi?

### **Issue 3: Menu Sosial Media**

**Sebelumnya**: Tidak ada menu sosial media
**Fix**: Added dropdown + footer links
**Test**: Apakah dropdown dan footer links berfungsi?

---

## 📊 TESTING RESULTS TEMPLATE

```
TESTING DATE: [Tanggal]
TESTER: [Nama]
BROWSER: [Chrome/Firefox/Safari]
DEVICE: [Desktop/Mobile]

=== HOMEPAGE ===
[ ] Loading: OK / ERROR
[ ] Visual: OK / ERROR
Notes: _______________

=== NAVBAR ===
[ ] Beranda: OK / ERROR
[ ] Cek Penerima: OK / ERROR
[ ] Kabar Desa: OK / ERROR
[ ] Kontak: OK / ERROR
[ ] Sosial Media: OK / ERROR
[ ] Daftar: OK / ERROR
[ ] Masuk: OK / ERROR
Notes: _______________

=== HERO BUTTONS ===
[ ] Ajukan Usulan: OK / ERROR
[ ] Cek Status: OK / ERROR
[ ] Button Visibility: GOOD / POOR
Notes: _______________

=== FOOTER ===
[ ] All Links: OK / ERROR
[ ] Social Buttons: OK / ERROR
[ ] Hover Effects: OK / ERROR
Notes: _______________

=== RESPONSIVE ===
[ ] Desktop: OK / ERROR
[ ] Tablet: OK / ERROR
[ ] Mobile: OK / ERROR
Notes: _______________

=== OVERALL RATING ===
Score: ___/10
Issues Found: _______________
Recommendations: _______________
```

---

## 🔧 TROUBLESHOOTING

### **Jika Button Tidak Terlihat:**

1. Clear browser cache (Ctrl + Shift + Delete)
2. Hard refresh (Ctrl + F5)
3. Check browser console (F12) untuk errors
4. Verify CSS loaded correctly

### **Jika Link Tidak Berfungsi:**

1. Check URL format: harus `index.php?page=xxx`
2. Verify file exists di server
3. Check .htaccess configuration
4. Check server error logs

### **Jika 403 Forbidden:**

1. Check file permissions (644 untuk files, 755 untuk folders)
2. Check .htaccess rules
3. Disable Cloudflare temporarily
4. Contact hosting support

---

## 📝 DEPLOYMENT VERIFICATION

Sebelum testing, pastikan:

- [ ] File `index.html` ter-upload ke server
- [ ] File `index.php` ter-upload ke server
- [ ] Folder `assets/` ter-upload lengkap
- [ ] File permissions correct (644/755)
- [ ] Database connected (check config/database.php)
- [ ] .htaccess configured correctly

---

## 🚀 NEXT STEPS

Setelah testing:

1. **Jika semua OK**: Deploy ke production
2. **Jika ada issues**:
   - Document semua issues
   - Prioritize critical bugs
   - Fix dan re-test
   - Deploy update

---

**Testing Priority:**

1. 🔴 **Critical**: Navigation links, Login/Register
2. 🟡 **High**: Button visibility, Responsive layout
3. 🟢 **Medium**: Hover effects, Animations
4. 🔵 **Low**: Social media links, Footer links

Good luck with testing! 🎯
