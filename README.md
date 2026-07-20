# WordPress Chatbot Plugin - UJDIH BPK Sultra

Plugin chatbot WordPress yang dikhususkan untuk memberikan informasi seputar UJDIH (Unit Jaringan Dokumentasi dan Informasi Hukum) BPK Perwakilan Sulawesi Tenggara. Plugin ini menggunakan dataset FAQ dari website resmi UJDIH BPK Sultra dengan 1.200+ pertanyaan dan jawaban.

## 🌐 Website UJDIH BPK Sultra
[https://sultra.bpk.go.id/ujdih-perwakilan/](https://sultra.bpk.go.id/ujdih-perwakilan/)

## ✨ Fitur Utama

- ✅ **Widget Floating**: Chatbot widget yang muncul di pojok halaman
- ✅ **Shortcode Support**: Embed chatbot di halaman manapun dengan `[wp_chatbot]`
- ✅ **AJAX Real-time**: Komunikasi real-time tanpa refresh halaman
- ✅ **FAQ Database**: 1.200+ pertanyaan jawaban seputar JDIH dan BPK
- ✅ **Pencarian Cerdas**: Algoritma pencarian yang memahami konteks
- ✅ **Saran Pertanyaan**: Rekomendasi pertanyaan yang relevan
- ✅ **Admin Panel**: Pengaturan lengkap di WordPress admin
- ✅ **Responsive Design**: Tampilan optimal di desktop dan mobile
- ✅ **CSV Based**: Menggunakan dataset CSV tanpa ketergantungan AI eksternal

## 📊 Dataset FAQ UJDIH

Dataset ini berisi informasi lengkap tentang:

### 🏛️ JDIH (Jaringan Dokumentasi dan Informasi Hukum)
- Pengertian dan tujuan JDIH
- Fungsi dan manfaat platform
- Integrasi nasional

### 📋 Dokumen dan Peraturan Hukum
- Jenis-jenis dokumen hukum
- Cara pencarian peraturan
- Akses dokumen untuk masyarakat

### 🔧 Fitur dan Layanan
- JDIH-SIRIKA (Sistem Regulasi Berbasis Kategori)
- M-KATLIN (Matriks Perbandingan Regulasi)
- JDIH-PHD (Peraturan Hukum Daerah)
- Galeri kegiatan dan infografis hukum

### 📞 Informasi Kontak
- WhatsApp: +62 811 4151 106
- Email: ppid-sultra@bpk.go.id
- Layanan e-PPID

## 🚀 Instalasi

1. **Download atau Clone Repository**
   ```bash
   git clone [repository-url] wp-chatbot
   ```

2. **Upload ke WordPress**
   - Copy folder `wp-chatbot` ke direktori `/wp-content/plugins/`
   - Pastikan file `faq_ujdih_bpk_sultra.csv` ikut terupload

3. **Aktifkan Plugin**
   - Login ke WordPress Admin
   - Pergi ke **Plugins > Installed Plugins**
   - Aktifkan "WordPress Chatbot"

4. **Konfigurasi**
   - Buka **Settings > Chatbot** untuk pengaturan

## Penggunaan

### Widget Otomatis
Widget chatbot akan muncul otomatis di semua halaman (dapat dinonaktifkan di settings).

### Shortcode
Tambahkan chatbot di halaman/post tertentu:
```php
[wp_chatbot]
[wp_chatbot title="Customer Support"]
```

### Pengaturan Admin
Akses pengaturan melalui **Settings > Chatbot**:
- Toggle widget on/off
- Atur posisi widget
- Kustomisasi pesan selamat datang

## 💻 Cara Kerja Dataset CSV

Plugin ini menggunakan sistem pencarian berbasis CSV dengan algoritma:

### 1. Text Processing
```php
private function normalize_text($text) {
    // Konversi ke lowercase
    $text = strtolower($text);
    // Hapus karakter khusus
    $text = preg_replace('/[^a-z0-9\s]/', '', $text);
    // Hapus kata umum (stopwords)
    return $this->remove_stopwords($text);
}
```

### 2. Keyword Matching
```php
private function search_faq($message) {
    $keywords = $this->extract_keywords($message);
    $results = [];
    
    foreach ($this->faq_data as $faq) {
        $score = $this->calculate_relevance($keywords, $faq);
        if ($score > 0.3) {
            $results[] = ['faq' => $faq, 'score' => $score];
        }
    }
    
    return $this->format_best_response($results);
}
```

### 3. Scoring System
- **Exact Match**: Score 1.0
- **Partial Match**: Score 0.5-0.8
- **Keyword Match**: Score 0.3-0.5
- **No Match**: Score 0.0

### 4. Response Formatting
```php
private function format_response($result) {
    if (empty($result)) {
        return "Maaf, saya belum dapat menjawab pertanyaan tersebut. Silakan coba pertanyaan lain.";
    }
    
    return $result['answer'];
}
```

## Struktur File

```
wp-chatbot/
├── wp-chatbot.php          # Main plugin file
├── assets/
│   ├── css/chatbot.css     # Chatbot styles
│   └── js/chatbot.js       # Frontend JavaScript
├── templates/
│   ├── chatbot-widget.php  # Widget template
│   └── chatbot-inline.php  # Inline template
├── admin/
│   └── settings.php        # Admin settings page
└── README.md
```

## Kustomisasi CSS

```css
/* Override chatbot colors */
.wp-chatbot-header {
    background: linear-gradient(135deg, #your-color-1, #your-color-2);
}

.wp-chatbot-message.user .wp-chatbot-message-content {
    background: #your-brand-color;
}
```

## JavaScript Events

```javascript
// Listen for chatbot events
$(document).on('chatbot:message:sent', function(e, message) {
    console.log('User sent:', message);
});

$(document).on('chatbot:response:received', function(e, response) {
    console.log('Bot responded:', response);
});
```

## Hooks & Filters

### Actions
```php
// Before chatbot response
do_action('wp_chatbot_before_response', $message);

// After chatbot response
do_action('wp_chatbot_after_response', $response);
```

### Filters
```php
// Filter chatbot response
$response = apply_filters('wp_chatbot_response', $response, $message);

// Filter widget display
$show_widget = apply_filters('wp_chatbot_show_widget', true);
```

## Requirements

- WordPress 5.0+
- PHP 7.4+
- jQuery (included with WordPress)

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## 🔧 Kustomisasi & Extension

### Edit Dataset FAQ
1. Buka file `faq_ujdih_bpk_sultra.csv`
2. Tambah/edit entri dengan format:
   ```csv
   id,question,answer
   1200,"Pertanyaan baru","Jawaban lengkap"
   ```
3. Upload ulang file ke server

### Modifikasi Algoritma Pencarian
```php
// Tambah bobot keyword tertentu
private function calculate_relevance($keywords, $faq) {
    $score = 0;
    $important_words = ['jdih', 'peraturan', 'undang'];
    
    foreach ($keywords as $keyword) {
        if (in_array($keyword, $important_words)) {
            $score += 0.8; // Bobot tinggi
        } else {
            $score += 0.4; // Bobot normal
        }
    }
    
    return $score;
}
```

### Tambah Logging
```php
private function log_conversation($message, $response) {
    error_log("Chatbot - User: $message | Bot: $response");
}
```

## Development

### Local Development
1. Clone repository ke wp-content/plugins/
2. Buat symlink atau copy file
3. Aktifkan plugin di WordPress

### Build Process
```bash
# Install dependencies (jika menggunakan build tools)
npm install

# Build assets
npm run build

# Watch for changes
npm run watch
```

## Contributing

1. Fork repository
2. Buat feature branch
3. Commit changes
4. Push ke branch
5. Create Pull Request

## License

This plugin is licensed under GPL v2 or later.

## Support

Untuk support dan dokumentasi lengkap, silakan buka issue di repository ini.

---

**Happy Chatting! 🤖💬**
