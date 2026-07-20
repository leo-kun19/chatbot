# Panduan Instalasi Chatbot UJDIH BPK Sultra ke WordPress

## 📋 Persyaratan
- WordPress 5.0 atau lebih baru
- PHP 7.4 atau lebih baru
- Akses admin WordPress
- File plugin chatbot (folder ini)

## 🚀 Langkah 1: Upload Plugin ke WordPress

### Metode A: Upload Manual via FTP/cPanel
1. **Kompres folder plugin**:
   - Buat file ZIP dari seluruh folder `chatbot`
   - Atau gunakan folder ini langsung

2. **Upload ke WordPress**:
   ```
   /wp-content/plugins/wp-chatbot-ujdih/
   ```
   - Upload semua file dalam folder ini ke direktori tersebut

### Metode B: Upload via Admin WordPress
1. **Buat file ZIP**:
   - Kompres seluruh folder ini menjadi `wp-chatbot-ujdih.zip`

2. **Login ke WordPress Admin**:
   - Buka `https://domain-anda.com/wp-admin`

3. **Install Plugin**:
   - Pergi ke **Plugins** → **Add New**
   - Klik **Upload Plugin**
   - Pilih file `wp-chatbot-ujdih.zip`
   - Klik **Install Now**

## ⚙️ Langkah 2: Aktivasi Plugin

1. **Aktivasi**:
   - Setelah upload selesai, klik **Activate Plugin**
   - Atau pergi ke **Plugins** → **Installed Plugins**
   - Cari "WP Chatbot UJDIH" dan klik **Activate**

2. **Verifikasi Aktivasi**:
   - Plugin akan muncul di daftar plugin aktif
   - Menu "Chatbot Settings" akan muncul di sidebar admin

## 🛠️ Langkah 3: Konfigurasi Plugin

1. **Akses Pengaturan**:
   - Pergi ke **Chatbot Settings** di sidebar admin

2. **Pengaturan Dasar**:
   ```
   ✅ Enable Chatbot Widget: ON
   ✅ Enable on All Pages: ON
   🎨 Widget Position: Bottom Right
   📝 Welcome Message: "Halo! Saya chatbot UJDIH BPK Sultra. Ada yang bisa saya bantu?"
   ```

3. **Pengaturan Lanjutan**:
   - **Widget Color**: #667eea (biru default)
   - **Max Messages**: 50
   - **Response Delay**: 1000ms

## 📌 Langkah 4: Testing Plugin

### A. Test Widget Chatbot
1. **Buka website Anda**
2. **Cek widget** di pojok kanan bawah
3. **Klik widget** untuk membuka chat
4. **Test dengan pertanyaan**:
   - "Apa itu JDIH?"
   - "Bagaimana cara mencari peraturan?"
   - "Apa itu SIRIKA?"

### B. Test Shortcode
1. **Edit halaman/post** di WordPress
2. **Tambahkan shortcode**:
   ```
   [wp_chatbot]
   ```
3. **Publish dan lihat hasilnya**

## 🎯 Langkah 5: Penyesuaian Tampilan

### A. Ubah Posisi Widget
Tambahkan CSS custom di **Appearance** → **Customize** → **Additional CSS**:

```css
/* Pindah widget ke kiri */
#wp-chatbot-widget {
    left: 20px !important;
    right: auto !important;
}

/* Ubah warna widget */
#wp-chatbot-widget {
    background: #e74c3c !important;
}

/* Sesuaikan untuk mobile */
@media (max-width: 768px) {
    #wp-chatbot-widget {
        bottom: 10px !important;
        right: 10px !important;
    }
}
```

### B. Kustomisasi Pesan
Edit file `wp-chatbot.php` di editor plugin:
```php
// Ubah pesan default
$default_settings = array(
    'welcome_message' => 'Selamat datang di UJDIH BPK Sultra!',
    'placeholder_text' => 'Ketik pertanyaan Anda...',
    'no_answer_message' => 'Maaf, saya belum dapat menjawab pertanyaan tersebut.'
);
```

## 🔧 Troubleshooting

### ❌ Widget Tidak Muncul
1. **Cek aktivasi plugin** di Plugins
2. **Cek pengaturan** di Chatbot Settings
3. **Cek console browser** untuk error JavaScript
4. **Pastikan theme support** JavaScript

### ❌ Respon Lambat/Error
1. **Cek file CSV** ada di folder plugin
2. **Cek permission** file (644 untuk file, 755 untuk folder)
3. **Increase PHP memory** di wp-config.php:
   ```php
   ini_set('memory_limit', '256M');
   ```

### ❌ Konflik dengan Plugin Lain
1. **Deactivate plugin lain** satu per satu
2. **Test dengan theme default** (Twenty Twenty-Three)
3. **Cek error log** di cPanel/hosting

## 📊 Monitoring & Maintenance

### A. Cek Performa
- Monitor **loading speed** website
- Test **responsiveness** di mobile
- Cek **database queries** jika website lambat

### B. Update Dataset
1. **Edit file** `faq_ujdih_bpk_sultra.csv`
2. **Tambah/edit** entri FAQ baru
3. **Upload ulang** file via FTP

### C. Backup
- **Backup file plugin** secara berkala
- **Export pengaturan** dari admin panel
- **Backup database** WordPress

## 🎨 Kustomisasi Lanjutan

### A. Edit Dataset FAQ
1. **Edit file** `faq_ujdih_bpk_sultra.csv`
2. **Format CSV**:
   ```
   id,question,answer
   1,"Apa itu JDIH?","JDIH adalah..."
   ```
3. **Upload ulang** file via FTP

### B. Modifikasi Algoritma Pencarian
Edit fungsi `search_faq()` di `wp-chatbot.php`:
```php
private function search_faq($message) {
    // Customize keyword matching
    $keywords = $this->extract_keywords($message);
    $results = $this->find_matching_faq($keywords);
    return $this->format_response($results);
}
```

### B. Tambah Analytics
```php
// Track conversation di database
private function log_conversation($message, $response) {
    global $wpdb;
    $wpdb->insert(
        $wpdb->prefix . 'chatbot_logs',
        array(
            'user_message' => $message,
            'bot_response' => $response,
            'timestamp' => current_time('mysql')
        )
    );
}
```

## 📞 Support & Bantuan

- **Error?** Cek file error.log di hosting
- **Pertanyaan?** Dokumentasi lengkap di README.md
- **Bug Report?** Buat issue di GitHub repository

---

**Selamat! Chatbot UJDIH BPK Sultra siap digunakan di WordPress Anda! 🎉**
