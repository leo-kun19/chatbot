<div class="wrap">
    <h1>Chatbot UJDIH BPK Sultra - Settings</h1>
    
    <?php
    $show_widget = get_option('wp_chatbot_show_widget', true);
    $widget_position = get_option('wp_chatbot_widget_position', 'bottom-right');
    $welcome_message = get_option('wp_chatbot_welcome_message', 'Halo! Selamat datang di layanan informasi UJDIH BPK Perwakilan Sulawesi Tenggara.');
    
    // FAQ Statistics
    $faq_handler = new WPChatbotFAQ();
    $total_faqs = count($faq_handler->get_random_faqs(9999)); // Get all unique FAQs
    ?>
    
    <div class="notice notice-info">
        <p><strong>Status:</strong> Dataset FAQ UJDIH telah dimuat dengan <?php echo $total_faqs; ?> pertanyaan unik.</p>
    </div>
    
    <form method="post" action="">
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="show_widget">Tampilkan Widget Chatbot</label>
                </th>
                <td>
                    <input type="checkbox" id="show_widget" name="show_widget" value="1" <?php checked($show_widget, true); ?>>
                    <p class="description">Centang untuk menampilkan widget chatbot di semua halaman</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="widget_position">Posisi Widget</label>
                </th>
                <td>
                    <select id="widget_position" name="widget_position">
                        <option value="bottom-right" <?php selected($widget_position, 'bottom-right'); ?>>Kanan Bawah</option>
                        <option value="bottom-left" <?php selected($widget_position, 'bottom-left'); ?>>Kiri Bawah</option>
                    </select>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="welcome_message">Pesan Selamat Datang</label>
                </th>
                <td>
                    <textarea id="welcome_message" name="welcome_message" rows="3" cols="50" class="large-text"><?php echo esc_textarea($welcome_message); ?></textarea>
                    <p class="description">Pesan yang akan ditampilkan saat chatbot pertama kali dibuka</p>
                </td>
            </tr>
        </table>
        
        <?php submit_button(); ?>
    </form>
    
    <hr>
    
    <h2>Informasi UJDIH BPK Sultra</h2>
    <div class="card" style="max-width: none;">
        <h3>Dataset FAQ</h3>
        <p>Chatbot ini menggunakan dataset FAQ dari website UJDIH BPK Perwakilan Sulawesi Tenggara yang berisi informasi tentang:</p>
        <ul>
            <li><strong>JDIH (Jaringan Dokumentasi dan Informasi Hukum)</strong></li>
            <li><strong>Dokumen dan Peraturan Hukum</strong></li>
            <li><strong>Layanan BPK Perwakilan Sultra</strong></li>
            <li><strong>Cara Penggunaan Platform</strong></li>
            <li><strong>Kontak dan Informasi</strong></li>
        </ul>
        
        <h4>Website UJDIH:</h4>
        <p><a href="https://sultra.bpk.go.id/ujdih-perwakilan/" target="_blank">https://sultra.bpk.go.id/ujdih-perwakilan/</a></p>
    </div>
    
    <hr>
    
    <h2>Cara Penggunaan</h2>
    <p><strong>Shortcode:</strong> Gunakan <code>[wp_chatbot]</code> untuk menampilkan chatbot di halaman/post tertentu.</p>
    <p><strong>Shortcode dengan parameter:</strong> <code>[wp_chatbot title="Informasi UJDIH"]</code></p>
    
    <h3>Fitur Chatbot</h3>
    <ul>
        <li><strong>Pencarian FAQ Otomatis:</strong> Chatbot akan mencari jawaban yang relevan dari dataset FAQ</li>
        <li><strong>Saran Pertanyaan:</strong> Menampilkan pertanyaan yang sering ditanyakan</li>
        <li><strong>Respon Kontekstual:</strong> Memberikan jawaban yang sesuai dengan topik UJDIH dan BPK</li>
        <li><strong>Widget Floating:</strong> Tersedia di semua halaman untuk kemudahan akses</li>
    </ul>
    
    <h3>Integrasi AI Lanjutan</h3>
    <p>Untuk mengintegrasikan dengan AI service seperti OpenAI atau Dialogflow:</p>
    <ol>
        <li>Edit file <code>wp-chatbot.php</code></li>
        <li>Modifikasi fungsi <code>generate_response()</code></li>
        <li>Tambahkan API key dan endpoint yang sesuai</li>
        <li>Pertahankan pencarian FAQ sebagai fallback</li>
    </ol>
</div>
