# WordPress Chatbot UJDIH BPK Sultra (Version 2)

Plugin chatbot WordPress yang dikhususkan untuk memberikan informasi seputar UJDIH (Unit Jaringan Dokumentasi dan Informasi Hukum) BPK Perwakilan Sulawesi Tenggara dengan **chat bubble interface** yang tidak redirect ke halaman lain.

## 🌐 Website UJDIH BPK Sultra
[https://sultra.bpk.go.id/ujdih-perwakilan/](https://sultra.bpk.go.id/ujdih-perwakilan/)

## 🆕 **Fitur Baru Version 2:**

- ✅ **Chat Bubble Only**: Interface bubble chat tanpa redirect
- ✅ **Stay on Page**: Chat tetap di halaman yang sama
- ✅ **Enhanced Dataset**: Dataset FAQ yang telah diperbaiki
- ✅ **Website Integration**: Link otomatis ke UJDIH BPK Sultra
- ✅ **Better Performance**: Response lebih cepat dan akurat
- ✅ **Modern UI**: Interface lebih clean dan user-friendly

## ✨ Fitur Utama

- ✅ **Widget Floating**: Chatbot widget bubble yang mengambang di corner
- ✅ **No Redirect**: Chat overlay tanpa pindah halaman
- ✅ **Shortcode Support**: Embed chatbot di halaman manapun dengan `[wp_chatbot_ujdih]`
- ✅ **AJAX Real-time**: Komunikasi real-time tanpa refresh halaman
- ✅ **FAQ Database**: Dataset FAQ yang telah diperbaiki dan dioptimasi
- ✅ **Pencarian Cerdas**: Algoritma pencarian yang memahami konteks
- ✅ **Admin Panel**: Pengaturan lengkap di WordPress admin
- ✅ **Responsive Design**: Tampilan optimal di desktop dan mobile
- ✅ **Website Integration**: Terintegrasi dengan https://sultra.bpk.go.id/ujdih-perwakilan/

## 📊 Dataset FAQ UJDIH (Version 2)

Dataset yang telah diperbaiki ini berisi informasi lengkap tentang:

### 🏛️ JDIH (Jaringan Dokumentasi dan Informasi Hukum)
- Pengertian dan tujuan JDIH
- Fungsi dan manfaat platform
- Integrasi nasional

### 📋 Dokumen dan Peraturan Hukum
- Jenis-jenis dokumen hukum
- Cara pencarian peraturan
- Akses dokumen untuk masyarakat

### 🔧 Fitur dan Layanan
- **M-KATLIN** (Matriks Perbandingan Regulasi)
- **JDIH-PHD** (Pustaka Hukum Digital)
- **Catatan Berita** hukum
- **Tulisan Hukum** dan artikel
- **Jurnal Hukum** dan yurisprudensi

### 📞 Informasi Kontak
- **WhatsApp**: +62 811 4151 106
- **Email**: ppid-sultra@bpk.go.id
- **Website**: https://sultra.bpk.go.id/ujdih-perwakilan/

## 🚀 Instalasi

### **1. Download Files**
```
📁 chatbot-baru/
├── wp-chatbot-ujdih.php             # Main plugin file
├── faq_ujdih_bpk_sultra_fix.csv     # Dataset FAQ (Fixed)
├── assets/
│   ├── css/chatbot.css              # Styles
│   └── js/chatbot.js                # JavaScript
├── PANDUAN_GRADIO_V2.md             # Panduan Gradio
└── INSTALL_WORDPRESS_V2.md          # Panduan WordPress
```

### **2. Upload ke WordPress**
```bash
# Metode A: Via Admin Panel
1. Kompres folder 'chatbot-baru' menjadi ZIP
2. WordPress Admin → Plugins → Add New → Upload Plugin
3. Upload ZIP file → Install → Activate

# Metode B: Via FTP
1. Upload folder ke /wp-content/plugins/wp-chatbot-ujdih-v2/
2. WordPress Admin → Plugins → Activate
```

### **3. Konfigurasi**
```
Settings → Chatbot UJDIH:
✅ Enable Widget: ON
🎯 Position: Bottom Right
🎨 Color: #667eea (atau custom)
💬 Welcome Message: Custom message
📝 Placeholder: "Ketik pertanyaan Anda..."
```

### **4. Testing**
```
✅ Widget muncul di corner website
✅ Click widget → chat overlay opens (NO REDIRECT)
✅ Test pertanyaan: "Apa itu JDIH?"
✅ Response dengan link website otomatis
✅ Mobile responsive working
```

## 💬 **Chat Bubble Interface**

### **Keunggulan No-Redirect:**
- **Stay on Page**: User tetap di https://sultra.bpk.go.id/ujdih-perwakilan/
- **Overlay Chat**: Chat muncul sebagai overlay/popup
- **Seamless UX**: Tidak ada page refresh atau redirect
- **URL Preserved**: Browser URL tidak berubah

### **Widget Behavior:**
- **Floating Corner**: Widget mengambang di corner halaman
- **Click to Open**: Klik untuk buka chat overlay
- **Minimize/Close**: Control button untuk minimize atau close
- **Auto Resize**: Responsive di semua screen size

## 🧪 Testing dengan Gradio Interface

### **Jalankan Gradio Testing:**
```bash
# Install dependencies
pip install gradio pandas

# Jalankan interface testing
cd chatbot-baru
python gradio_chatbot.py

# Akses: http://127.0.0.1:7861
```

### **Fitur Testing Interface:**
- **💬 Chat Testing**: Test percakapan real-time
- **🔍 Search Demo**: Test pencarian keyword
- **📚 FAQ Browser**: Browse random FAQ
- **🔌 WordPress Features**: Info integrasi WordPress
- **📊 Statistics**: Info dataset dan performance

## 🎨 Kustomisasi

### **Ubah Warna Widget:**
```css
/* WordPress Admin → Appearance → Customize → Additional CSS */
:root {
    --primary-color: #e74c3c !important; /* Merah */
    --secondary-color: #c0392b !important;
}
```

### **Ubah Posisi Widget:**
```css
/* Pindah ke kiri */
.wp-chatbot-widget-bottom-right {
    left: 20px !important;
    right: auto !important;
}
```

### **Custom Welcome Message:**
```php
// Admin Panel → Settings → Chatbot UJDIH
Welcome Message: "Selamat datang di UJDIH BPK Sultra! Ada yang bisa dibantu?"
```

## 📱 Mobile Optimization

### **Responsive Features:**
- **Auto Resize**: Widget auto-adjust untuk mobile
- **Touch Friendly**: Button optimal untuk touch interaction
- **Mobile Chat**: Chat overlay responsive di mobile screen
- **Keyboard Support**: Input friendly dengan mobile keyboard

### **Mobile Testing:**
```
📱 Test checklist:
✅ Widget muncul di mobile
✅ Touch widget → chat opens
✅ No redirect di mobile
✅ Input keyboard responsive
✅ Close/minimize working
```

## 📊 Performance

### **Expected Performance:**
- **Widget Load**: <1 detik
- **Chat Response**: <500ms
- **Dataset Load**: <2 detik
- **Memory Usage**: <2MB additional

### **Optimization:**
- **CSV Caching**: Dataset di-cache untuk performance
- **AJAX Optimization**: Request dioptimasi untuk speed
- **CSS/JS Minification**: Assets dioptimasi untuk loading

## 🔧 Troubleshooting

### **Widget Tidak Muncul:**
1. Check plugin activation
2. Verify settings (Enable Widget = ON)
3. Clear cache website
4. Check CSS conflicts

### **Chat Tidak Respond:**
1. Check browser console untuk error
2. Verify dataset file exists
3. Test AJAX functionality
4. Clear WordPress cache

### **Redirect Issues (Seharusnya Tidak):**
1. Disable conflicting plugins
2. Test dengan default theme
3. Check JavaScript conflicts
4. Verify no custom redirect code

## 🌐 Website Integration

### **Auto Link Features:**
- **Response Links**: Setiap response menampilkan link UJDIH BPK Sultra
- **Footer Integration**: Link permanen di chat footer
- **Contact Integration**: WhatsApp dan email terintegrasi
- **External Links**: Link buka di tab baru (tidak redirect)

### **Integration Benefits:**
- **Seamless Navigation**: User bisa akses website tanpa leave page
- **Contact Bridge**: Direct link ke kontak BPK Sultra
- **Information Hub**: Central hub untuk semua info UJDIH

## 📞 Support

### **Technical Support:**
- **WhatsApp**: +62 811 4151 106
- **Email**: ppid-sultra@bpk.go.id

### **Website Resources:**
- **UJDIH BPK Sultra**: https://sultra.bpk.go.id/ujdih-perwakilan/
- **Documentation**: README.md files dalam folder
- **Testing Interface**: Gradio interface untuk testing

---

## 📋 **Quick Start Checklist**

- [ ] Download folder `chatbot-baru`
- [ ] Kompres menjadi ZIP file
- [ ] Upload ke WordPress via Admin Panel
- [ ] Activate plugin
- [ ] Configure settings (Enable Widget = ON)
- [ ] Test widget di website (should appear in corner)
- [ ] Click widget → verify chat opens as overlay (NO REDIRECT)
- [ ] Test dengan pertanyaan: "Apa itu JDIH?"
- [ ] Verify response includes website link
- [ ] Test mobile responsiveness
- [ ] Confirm contact integration working

**🎉 WordPress Chatbot UJDIH BPK Sultra (Version 2) siap digunakan!**

**💬 Chat bubble interface tanpa redirect - Stay on page experience!**

**🌐 Website: https://sultra.bpk.go.id/ujdih-perwakilan/**
