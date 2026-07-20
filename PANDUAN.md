# Panduan Penggunaan Chatbot UJDIH BPK Sultra

## 🎯 Tentang Plugin

Plugin WordPress Chatbot ini dirancang khusus untuk website UJDIH BPK Perwakilan Sulawesi Tenggara. Plugin menggunakan dataset FAQ dengan 1.200+ pertanyaan dan jawaban seputar layanan JDIH dan BPK.

## 📦 Instalasi

### Langkah 1: Upload Plugin
1. Download seluruh folder `wp-chatbot`
2. Upload ke direktori WordPress Anda: `/wp-content/plugins/wp-chatbot/`
3. Pastikan struktur folder seperti ini:
   ```
   /wp-content/plugins/wp-chatbot/
   ├── wp-chatbot.php
   ├── faq_ujdih_bpk_sultra.csv
   ├── includes/
   ├── assets/
   ├── templates/
   └── admin/
   ```

### Langkah 2: Aktifkan Plugin
1. Login ke WordPress Admin
2. Buka **Plugins > Installed Plugins**
3. Cari "WordPress Chatbot" dan klik **Activate**

### Langkah 3: Konfigurasi
1. Buka **Settings > Chatbot**
2. Atur preferensi widget dan pesan selamat datang
3. Simpan pengaturan

## 🔧 Penggunaan

### Widget Otomatis
- Widget chatbot akan muncul otomatis di pojok kanan bawah semua halaman
- Pengguna dapat mengklik untuk membuka/menutup chatbot
- Widget dapat dinonaktifkan melalui admin settings

### Shortcode
Tambahkan chatbot di halaman/post tertentu:

```php
[wp_chatbot]
```

Atau dengan judul kustom:
```php
[wp_chatbot title="Informasi UJDIH"]
```

## 💬 Cara Kerja Chatbot

### Algoritma Pencarian FAQ
1. **Pencarian Eksak**: Mencocokkan frasa lengkap dalam pertanyaan/jawaban
2. **Pencarian Kata Kunci**: Memecah pesan menjadi kata kunci dan mencari kecocokan
3. **Sistem Scoring**: Memberikan skor relevansi untuk setiap FAQ
4. **Ranking Hasil**: Menampilkan jawaban dengan skor tertinggi

### Contoh Percakapan
```
User: "Apa itu JDIH?"
Bot: "JDIH adalah Jaringan Dokumentasi dan Informasi Hukum, sistem nasional pengelolaan dokumentasi hukum secara terpadu."

User: "cara mencari dokumen"
Bot: "Gunakan fitur pencarian berdasarkan jenis dokumen, tahun, atau kata kunci yang tersedia di halaman utama JDIH."
```

## 🎨 Kustomisasi

### Mengubah Tampilan
Edit file `assets/css/chatbot.css` untuk menyesuaikan:
- Warna tema
- Font dan ukuran teks
- Posisi widget
- Animasi

Contoh perubahan warna:
```css
.wp-chatbot-header {
    background: linear-gradient(135deg, #your-color-1, #your-color-2);
}
```

### Menambah Respon Kustom
Edit fungsi `generate_response()` di `wp-chatbot.php`:

```php
// Tambahkan logika kustom sebelum pencarian FAQ
if (strpos($message_lower, 'jam kerja') !== false) {
    return 'Jam kerja BPK Sultra: Senin-Jumat 08:00-16:00 WIB';
}
```

## 🤖 Integrasi AI

### OpenAI Integration
```php
private function generate_response($message) {
    // Coba FAQ terlebih dahulu
    $faq_matches = $this->faq_handler->search_faq($message);
    
    if (empty($faq_matches) || $faq_matches[0]['score'] < 3) {
        // Jika tidak ada FAQ yang cocok, gunakan OpenAI
        return $this->get_openai_response($message);
    }
    
    return $faq_matches[0]['faq']['answer'];
}

private function get_openai_response($message) {
    $api_key = get_option('wp_chatbot_openai_key');
    
    $response = wp_remote_post('https://api.openai.com/v1/chat/completions', [
        'headers' => [
            'Authorization' => 'Bearer ' . $api_key,
            'Content-Type' => 'application/json',
        ],
        'body' => json_encode([
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                [
                    'role' => 'system', 
                    'content' => 'Anda adalah asisten untuk UJDIH BPK Sultra. Berikan informasi seputar dokumentasi hukum.'
                ],
                ['role' => 'user', 'content' => $message]
            ]
        ])
    ]);
    
    // Parse dan return response
}
```

## 📊 Analytics dan Monitoring

### Log Percakapan
Tambahkan logging untuk menganalisis percakapan:

```php
private function log_conversation($user_message, $bot_response) {
    $log_data = [
        'timestamp' => current_time('mysql'),
        'user_message' => $user_message,
        'bot_response' => $bot_response,
        'user_ip' => $_SERVER['REMOTE_ADDR']
    ];
    
    // Simpan ke database atau file log
}
```

### Metrics yang Bisa Ditrack
- Jumlah percakapan per hari
- Pertanyaan yang paling sering ditanya
- FAQ yang tidak terjawab (skor rendah)
- Response time rata-rata

## 🔒 Keamanan

### Validasi Input
- Semua input user di-sanitize menggunakan `sanitize_text_field()`
- AJAX requests menggunakan WordPress nonce
- Rate limiting untuk mencegah spam

### Proteksi Data
- Tidak menyimpan data pribadi pengguna
- Logs dapat dihapus secara otomatis setelah periode tertentu
- Enkripsi untuk API keys

## 🐛 Troubleshooting

### Widget Tidak Muncul
1. Cek apakah plugin sudah aktif
2. Pastikan setting "Tampilkan Widget" dicentang
3. Cek console browser untuk error JavaScript
4. Verifikasi file CSS dan JS ter-load

### FAQ Tidak Ditemukan
1. Pastikan file `faq_ujdih_bpk_sultra.csv` ada dan readable
2. Cek format CSV (header: id,question,answer)
3. Pastikan encoding file UTF-8

### Error AJAX
1. Cek WordPress AJAX URL di browser console
2. Verifikasi nonce security
3. Cek PHP error logs
4. Pastikan fungsi AJAX terdaftar

## 📞 Support

Untuk bantuan teknis:
- Buka issue di repository GitHub
- Email: [your-email@domain.com]
- Dokumentasi: Lihat file README.md

## 📋 FAQ Teknis

**Q: Bisakah menambah FAQ baru?**
A: Ya, edit file CSV atau buat interface admin untuk mengelola FAQ.

**Q: Apakah support multi-bahasa?**
A: Saat ini bahasa Indonesia, tapi bisa dikembangkan untuk multi-bahasa.

**Q: Bisakah integrasi dengan live chat?**
A: Ya, bisa ditambahkan fallback ke live chat jika chatbot tidak bisa menjawab.

**Q: Bagaimana backup data chatbot?**
A: Backup file CSV dan settings WordPress melalui plugin backup reguler.

---

**Terima kasih telah menggunakan Chatbot UJDIH BPK Sultra! 🤖**
