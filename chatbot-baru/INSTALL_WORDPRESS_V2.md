# Panduan Instalasi WordPress Chatbot UJDIH BPK Sultra (Version 2)

## 📋 Overview
Plugin WordPress untuk chatbot UJDIH BPK Sultra **Version 2** dengan fokus pada **chat bubble interface** yang tidak redirect ke halaman lain. Chat tetap overlay di halaman https://sultra.bpk.go.id/ujdih-perwakilan/ atau halaman manapun.

## 🆕 **Fitur Baru Version 2:**
- ✅ **Chat Bubble Only**: Tidak ada redirect, chat tetap di halaman yang sama
- ✅ **Enhanced UI**: Interface lebih modern dan clean
- ✅ **Website Integration**: Otomatis link ke https://sultra.bpk.go.id/ujdih-perwakilan/
- ✅ **100% Data Loading**: Memuat 1200 FAQ entries dengan sempurna 🎯
- ✅ **Fixed CSV Parser**: Custom parser untuk format CSV yang kompleks
- ✅ **Better Performance**: Response lebih cepat dan akurat

## 🎯 **Fitur Chat Bubble Interface**

### 💬 **Chat Bubble Widget**
- **Floating Widget**: Widget mengambang di corner halaman
- **Click to Open**: Klik untuk membuka jendela chat overlay
- **Stay on Page**: Chat tidak redirect, tetap di halaman yang sama
- **Close/Minimize**: Bisa ditutup atau diminimize
- **Mobile Responsive**: Optimal di semua device
- **100% FAQ Loading**: Semua 1200 entri FAQ berhasil dimuat

### 🔧 **Technical Features**
- **AJAX Real-time**: Chat tanpa refresh halaman
- **No Page Redirect**: User tetap di halaman https://sultra.bpk.go.id/ujdih-perwakilan/
- **WordPress Nonce**: Secure AJAX communication
- **Data Sanitization**: Input user di-sanitize untuk keamanan
- **Theme Compatibility**: Bekerja dengan theme WordPress apapun

## 🛠️ Persyaratan Sistem

### **WordPress Requirements**
- WordPress 5.0 atau lebih baru
- PHP 7.4 atau lebih baru
- MySQL 5.6 atau lebih baru
- Akses admin WordPress

### **File Requirements**
- Plugin files: `wp-chatbot-ujdih.php`
- Dataset: `faq_ujdih_bpk_sultra_fix.csv`
- Assets: `assets/css/chatbot.css`, `assets/js/chatbot.js`

## 📦 Instalasi

### **Langkah 1: Persiapan File Plugin**

#### A. Struktur File Version 2
```
📁 chatbot-baru/
├── wp-chatbot-ujdih.php             # Main plugin file (V2)
├── faq_ujdih_bpk_sultra_fix.csv     # Dataset FAQ Fixed
├── assets/
│   ├── css/
│   │   └── chatbot.css              # Chatbot styles (V2)
│   └── js/
│       └── chatbot.js               # Chatbot JavaScript (V2)
├── PANDUAN_GRADIO_V2.md
└── INSTALL_WORDPRESS_V2.md          # Panduan ini
```

#### B. Kompres Folder untuk Upload
```bash
# Buat ZIP file untuk upload
# Nama: wp-chatbot-ujdih-v2.zip
# Isi: Seluruh folder chatbot-baru
```

### **Langkah 2: Upload ke WordPress**

#### **Metode A - Upload via Admin Panel (Recommended)**
1. **Login WordPress Admin**
   ```
   https://your-domain.com/wp-admin
   ```

2. **Install Plugin**
   - Pergi ke **Plugins** → **Add New**
   - Klik **Upload Plugin**
   - Pilih file `wp-chatbot-ujdih-v2.zip`
   - Klik **Install Now**
   - Klik **Activate Plugin**

#### **Metode B - Upload via FTP/cPanel**
1. **Upload Files**
   ```
   /wp-content/plugins/wp-chatbot-ujdih-v2/
   ```
   - Upload seluruh isi folder `chatbot-baru` ke direktori tersebut

2. **Aktivasi**
   - Login WordPress Admin → **Plugins**
   - Cari "WP Chatbot UJDIH BPK Sultra (Version 2)"
   - Klik **Activate**

### **Langkah 3: Konfigurasi Plugin**

#### A. Akses Admin Panel
1. **Menu Settings**
   - Setelah aktivasi, menu **"Chatbot UJDIH"** akan muncul di sidebar
   - Pergi ke **Settings** → **Chatbot UJDIH**

#### B. Pengaturan Dasar
```
✅ Enable Widget: ON
🎯 Widget Position: Bottom Right (recommended)
🎨 Primary Color: #667eea (default biru)
💬 Welcome Message: "Halo! Ada yang bisa saya bantu mengenai UJDIH BPK Sultra?"
📝 Input Placeholder: "Ketik pertanyaan Anda..."
```

#### C. Pengaturan Lanjutan
- **Widget Position**: 4 pilihan (bottom-right, bottom-left, top-right, top-left)
- **Color Customization**: Sesuaikan dengan brand website
- **Message Settings**: Custom welcome message dan placeholder
- **Website Integration**: Otomatis link ke https://sultra.bpk.go.id/ujdih-perwakilan/

### **Langkah 4: Testing Plugin**

#### A. Test Chat Bubble Widget
1. **Buka Website**
   - Pergi ke https://sultra.bpk.go.id/ujdih-perwakilan/ (atau halaman lain)
   - Widget chatbot akan muncul di corner halaman

2. **Test Interaction**
   - Klik widget untuk membuka chat
   - **PENTING**: Chat terbuka sebagai overlay, tidak redirect
   - Test dengan pertanyaan: *"Apa itu JDIH?"*

3. **Test Features**
   ```
   ✅ Widget muncul di corner halaman
   ✅ Click widget membuka chat overlay
   ✅ Chat tidak redirect ke halaman lain
   ✅ Response muncul dengan link website
   ✅ Minimize/close button berfungsi
   ✅ Mobile responsive
   ```

#### B. Test Shortcode (Optional)
1. **Edit Page/Post**
   ```
   [wp_chatbot_ujdih]
   [wp_chatbot_ujdih title="Customer Support"]
   ```

2. **Hasil**
   - Chatbot muncul inline di halaman
   - Tetap tidak redirect ke halaman lain

## 🎨 Kustomisasi Interface

### **A. Ubah Posisi Widget**
```css
/* Tambahkan di Appearance → Customize → Additional CSS */

/* Pindah widget ke kiri */
.wp-chatbot-widget-bottom-right {
    left: 20px !important;
    right: auto !important;
}

/* Ubah ukuran widget */
.wp-chatbot-toggle {
    width: 70px !important;
    height: 70px !important;
}
```

### **B. Kustomisasi Warna**
```css
/* Custom color scheme */
:root {
    --primary-color: #e74c3c !important; /* Merah */
    --secondary-color: #c0392b !important;
}

/* Custom gradient */
.wp-chatbot-header {
    background: linear-gradient(135deg, #e74c3c, #c0392b) !important;
}
```

### **C. Ubah Website URL**
```php
// Edit file wp-chatbot-ujdih.php
// Ganti semua instance https://sultra.bpk.go.id/ujdih-perwakilan/
// dengan URL custom Anda
```

## 📊 **Chat Bubble Features Detail**

### **1. No Redirect Policy**
- ✅ **Stay on Page**: User tetap di halaman https://sultra.bpk.go.id/ujdih-perwakilan/
- ✅ **Overlay Chat**: Chat muncul sebagai overlay/popup
- ✅ **Seamless Experience**: Tidak ada page refresh atau redirect
- ✅ **URL Preserved**: URL browser tidak berubah

### **2. Widget Behavior**
```javascript
// Widget tidak redirect, hanya toggle chat
$('#wp-chatbot-toggle').click(function() {
    // Open/close chat overlay
    // NO window.location.href or redirect
});
```

### **3. Response Integration**
- **Auto Website Link**: Setiap response menampilkan link UJDIH BPK Sultra
- **Contact Info**: WhatsApp +62 811 4151 106 terintegrasi
- **Stay Connected**: User bisa langsung akses website tanpa leave page

## 🔧 Troubleshooting

### **❌ Widget Tidak Muncul**
**Penyebab & Solusi:**
1. **Plugin tidak aktif**
   - Cek di **Plugins** → **Installed Plugins**
   - Pastikan "WP Chatbot UJDIH (Version 2)" active

2. **Setting disabled**
   - Pergi ke **Settings** → **Chatbot UJDIH**
   - Pastikan **Enable Widget** = ON

3. **CSS conflict**
   - Tambahkan CSS:
   ```css
   #wp-chatbot-widget {
       z-index: 99999 !important;
       display: block !important;
   }
   ```

### **❌ Chat Tidak Respond**
**Penyebab & Solusi:**
1. **AJAX error**
   - Check browser console untuk error
   - Pastikan JavaScript enabled

2. **Dataset missing**
   - Verifikasi file `faq_ujdih_bpk_sultra_fix.csv` ada
   - Check file permissions (644)

3. **Nonce error**
   - Clear cache website
   - Logout dan login kembali ke WordPress

### **❌ Widget Redirect (Seharusnya Tidak)**
**Penyebab & Solusi:**
1. **JavaScript conflict**
   - Disable plugin lain satu per satu
   - Test dengan theme default

2. **Custom theme issue**
   - Tambahkan di functions.php:
   ```php
   // Prevent any redirect in chatbot
   add_action('wp_footer', function() {
       echo '<script>
           jQuery(document).ready(function($) {
               $(".wp-chatbot-widget a").click(function(e) {
                   e.preventDefault();
               });
           });
       </script>';
   });
   ```

## 📱 Mobile Optimization

### **Responsive Behavior**
- **Mobile Width**: Widget auto-adjust untuk layar kecil
- **Touch Friendly**: Button size optimal untuk touch
- **Overlay Sizing**: Chat overlay responsive di mobile

### **Mobile Testing**
```
📱 Test di mobile:
1. Buka website di mobile browser
2. Widget muncul di corner (lebih kecil)
3. Tap widget → chat overlay terbuka
4. Chat tetap tidak redirect
5. Input keyboard friendly
```

## 🌐 Website Integration dengan UJDIH BPK Sultra

### **Auto Link Integration**
- **Every Response**: Setiap jawaban chatbot menampilkan link website
- **Footer Link**: Link permanen di footer chat
- **Contact Integration**: WhatsApp dan email terintegrasi

### **Link Behavior**
```javascript
// Link website buka di tab baru, tidak redirect
$('a[href*="sultra.bpk.go.id"]').attr('target', '_blank');
```

### **Custom Integration**
```php
// Tambah custom message dengan website link
private function generate_response($message) {
    $response = $this->search_faq($message);
    
    // Selalu tambahkan link website
    $response .= "\n\n🌐 Info lengkap: https://sultra.bpk.go.id/ujdih-perwakilan/";
    
    return $response;
}
```

## 📊 Performance & Monitoring

### **Expected Performance**
- **Widget Load**: <1 detik
- **Chat Open**: <300ms
- **Response Time**: <500ms
- **Memory Usage**: <2MB additional

### **Monitoring Tools**
```javascript
// Add to console untuk monitoring
console.log('Chatbot Performance:', {
    loadTime: performance.now(),
    responseCount: responses,
    errorCount: errors
});
```

## 📞 Support & Maintenance

### **Regular Maintenance**
1. **Update Dataset**: Edit CSV file untuk tambah FAQ
2. **Monitor Performance**: Check response time
3. **User Feedback**: Collect feedback dari user
4. **Website Integration**: Pastikan link tetap valid

### **Contact Support**
- **WhatsApp**: +62 811 4151 106
- **Email**: ppid-sultra@bpk.go.id
- **Website**: https://sultra.bpk.go.id/ujdih-perwakilan/

---

## ✅ Checklist Installation WordPress (Version 2)

- [ ] WordPress 5.0+ ready
- [ ] Plugin files uploaded dan extracted
- [ ] Dataset `faq_ujdih_bpk_sultra_fix.csv` in plugin directory
- [ ] Plugin activated via WordPress admin
- [ ] Menu "Chatbot UJDIH" muncul di admin
- [ ] Widget settings configured (Enable = ON)
- [ ] Widget muncul di website corner
- [ ] Click widget → chat overlay opens (NO REDIRECT)
- [ ] Chat responds dengan link website
- [ ] Mobile responsive test passed
- [ ] Contact integration working (WhatsApp, Email)
- [ ] Website link https://sultra.bpk.go.id/ujdih-perwakilan/ working

**🎉 Selamat! Chatbot WordPress Version 2 dengan chat bubble interface berhasil diinstall!**

**🌐 Website: https://sultra.bpk.go.id/ujdih-perwakilan/**

**💬 Chat bubble tetap di halaman yang sama, tidak redirect!**
