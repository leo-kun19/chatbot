<!-- Use this file to provide workspace-specific custom instructions to Copilot. For more details, visit https://code.visualstudio.com/docs/copilot/copilot-customization#_use-a-githubcopilotinstructionsmd-file -->

# WordPress Chatbot Plugin Instructions

Ini adalah project plugin WordPress untuk chatbot yang dapat diintegrasikan dengan mudah ke dalam website WordPress.

## Struktur Project
- **wp-chatbot.php**: File utama plugin dengan semua functionality PHP
- **assets/css/chatbot.css**: Stylesheet untuk tampilan chatbot
- **assets/js/chatbot.js**: JavaScript untuk interaksi frontend
- **templates/**: Template file untuk widget dan inline chatbot
- **admin/**: Halaman pengaturan admin

## Fitur Utama
1. **Widget Chatbot**: Widget floating yang muncul di pojok halaman
2. **Shortcode Support**: `[wp_chatbot]` untuk embed chatbot di halaman/post
3. **AJAX Communication**: Real-time messaging tanpa refresh halaman
4. **Admin Settings**: Panel pengaturan di WordPress admin
5. **Responsive Design**: Mobile-friendly interface

## Guidelines untuk Development
- Gunakan WordPress coding standards
- Semua input harus di-sanitize untuk keamanan
- Gunakan nonce untuk AJAX requests
- Ikuti best practices untuk plugin WordPress
- Pastikan kompatibilitas dengan theme yang berbeda

## Dataset FAQ
Plugin ini menggunakan dataset FAQ dari file CSV dengan fitur:
- **faq_ujdih_bpk_sultra.csv**: Database dengan 1200+ entri FAQ
- **Pencarian Berbasis Keyword**: Algoritma pencarian yang mencocokkan kata kunci
- **Scoring System**: Sistem penilaian relevansi jawaban
- **Text Processing**: Normalisasi teks dan penghapusan kata umum

Fungsi `generate_response()` menggunakan pencarian CSV tanpa integrasi AI eksternal.
