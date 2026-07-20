<?php
/**
 * Plugin Name: WP Chatbot UJDIH BPK Sultra (Version 2)
 * Plugin URI: https://sultra.bpk.go.id/ujdih-perwakilan/
 * Description: Chatbot untuk layanan informasi UJDIH BPK Perwakilan Sulawesi Tenggara dengan chat bubble interface (no redirect).
 * Version: 2.0
 * Author: UJDIH BPK Sultra
 * Text Domain: wp-chatbot-ujdih
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class WPChatbotUJDIH {
    
    private $faq_data = array();
    
    public function __construct() {
        add_action('init', array($this, 'init'));
    }
    
    public function init() {
        // Load FAQ data
        $this->load_faq_data();
        
        // WordPress hooks
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('wp_footer', array($this, 'render_chatbot_widget'));
        add_action('wp_ajax_chatbot_message', array($this, 'handle_ajax_message'));
        add_action('wp_ajax_nopriv_chatbot_message', array($this, 'handle_ajax_message'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'admin_init'));
        add_shortcode('wp_chatbot_ujdih', array($this, 'chatbot_shortcode'));
    }
    
    public function load_faq_data() {
        $csv_file = plugin_dir_path(__FILE__) . 'faq_ujdih_bpk_sultra_fix.csv';
        
        if (file_exists($csv_file)) {
            // First try standard CSV parsing
            if (($handle = fopen($csv_file, "r")) !== FALSE) {
                $headers = fgetcsv($handle); // Skip header row
                $standard_loaded = 0;
                
                // Check if we can read data normally
                $first_row = fgetcsv($handle);
                if ($first_row && count($first_row) >= 3 && !empty(trim($first_row[1])) && !empty(trim($first_row[2]))) {
                    // Standard parsing works
                    rewind($handle);
                    fgetcsv($handle); // Skip header again
                    
                    $this->faq_data[] = array(
                        'id' => $first_row[0],
                        'question' => $first_row[1],
                        'answer' => $first_row[2]
                    );
                    $standard_loaded = 1;
                    
                    while (($data = fgetcsv($handle)) !== FALSE) {
                        if (count($data) >= 3 && !empty(trim($data[1])) && !empty(trim($data[2]))) {
                            $this->faq_data[] = array(
                                'id' => $data[0],
                                'question' => $data[1],
                                'answer' => $data[2]
                            );
                            $standard_loaded++;
                        }
                    }
                }
                fclose($handle);
                
                // If standard parsing didn't work, try alternative parsing
                if ($standard_loaded == 0) {
                    error_log('WP Chatbot UJDIH: Standard CSV parsing failed, trying alternative method');
                    $this->parse_malformed_csv($csv_file);
                } else {
                    error_log('WP Chatbot UJDIH: Successfully loaded ' . $standard_loaded . ' FAQ entries using standard parsing');
                }
            }
        } else {
            error_log('WP Chatbot UJDIH: CSV file not found at ' . $csv_file);
        }
    }
    
    private function parse_malformed_csv($csv_file) {
        $lines = file($csv_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        if (!$lines) {
            error_log('WP Chatbot UJDIH: Could not read CSV file lines');
            return;
        }
        
        // Skip header
        array_shift($lines);
        $loaded_count = 0;
        $skipped_count = 0;
        
        foreach ($lines as $line_num => $line) {
            $line = trim($line);
            if (empty($line)) continue;
            
            // Parse format with multiple quote endings
            if (strpos($line, '"') === 0) { // Starts with quote
                // Handle different ending patterns
                if (substr($line, -3) === '"""') {
                    // Standard format: remove opening " and closing """
                    $content = substr($line, 1, -3);
                } elseif (substr($line, -2) === '""') {
                    // Alternative format: remove opening " and closing ""
                    $content = substr($line, 1, -2);
                } elseif (substr($line, -1) === '"') {
                    // Basic format: remove opening and closing "
                    $content = substr($line, 1, -1);
                } else {
                    // No proper closing quotes
                    $skipped_count++;
                    continue;
                }
                
                // Find the last occurrence of ,"" which separates question from answer
                $answer_pos = strrpos($content, ',""');
                if ($answer_pos === false) {
                    $skipped_count++;
                    continue;
                }
                
                $before_answer = substr($content, 0, $answer_pos);
                $answer_part = substr($content, $answer_pos + 3); // Remove ,"" prefix
                
                // Find first comma to separate ID from question
                $first_comma = strpos($before_answer, ',');
                if ($first_comma === false) {
                    $skipped_count++;
                    continue;
                }
                
                $id_part = substr($before_answer, 0, $first_comma);
                $question_part = substr($before_answer, $first_comma + 1);
                
                if (!empty(trim($question_part)) && !empty(trim($answer_part))) {
                    $this->faq_data[] = array(
                        'id' => trim($id_part),
                        'question' => trim($question_part),
                        'answer' => trim($answer_part)
                    );
                    $loaded_count++;
                } else {
                    $skipped_count++;
                }
            } else {
                $skipped_count++;
            }
        }
        
        error_log("WP Chatbot UJDIH: Alternative parsing loaded $loaded_count FAQ entries from " . count($lines) . " lines");
        error_log("WP Chatbot UJDIH: Skipped $skipped_count lines due to format issues");
        error_log("WP Chatbot UJDIH: Success rate: $loaded_count/" . count($lines) . " = " . round(($loaded_count/count($lines)*100), 1) . "%");
    }
    
    public function enqueue_scripts() {
        // Only load if widget is enabled
        if (get_option('chatbot_enable_widget', 1)) {
            wp_enqueue_script('wp-chatbot-js', plugin_dir_url(__FILE__) . 'assets/js/chatbot.js', array('jquery'), '2.0', true);
            wp_enqueue_style('wp-chatbot-css', plugin_dir_url(__FILE__) . 'assets/css/chatbot.css', array(), '2.0');
            
            // Localize script for AJAX
            wp_localize_script('wp-chatbot-js', 'chatbot_ajax', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('chatbot_nonce'),
                'welcome_message' => get_option('chatbot_welcome_message', 'Halo! Ada yang bisa saya bantu mengenai UJDIH BPK Sultra?'),
                'placeholder_text' => get_option('chatbot_placeholder_text', 'Ketik pertanyaan Anda...'),
                'website_url' => 'https://sultra.bpk.go.id/ujdih-perwakilan/'
            ));
        }
    }
    
    public function render_chatbot_widget() {
        if (!get_option('chatbot_enable_widget', 1)) {
            return;
        }
        
        $position = get_option('chatbot_widget_position', 'bottom-right');
        $primary_color = get_option('chatbot_primary_color', '#667eea');
        ?>
        <!-- WP Chatbot UJDIH Widget -->
        <div id="wp-chatbot-widget" class="wp-chatbot-widget-<?php echo esc_attr($position); ?>" style="--primary-color: <?php echo esc_attr($primary_color); ?>;">
            <div id="wp-chatbot-toggle" class="wp-chatbot-toggle">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 2H4C2.9 2 2 2.9 2 4V22L6 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2ZM20 16H5.17L4 17.17V4H20V16Z" fill="white"/>
                    <path d="M7 9H17V11H7V9ZM7 12H15V14H7V12Z" fill="white"/>
                </svg>
            </div>
            
            <div id="wp-chatbot-container" class="wp-chatbot-container" style="display: none;">
                <div class="wp-chatbot-header">
                    <div class="wp-chatbot-title">
                        <strong>UJDIH BPK Sultra</strong>
                        <small>Chatbot Informasi</small>
                    </div>
                    <div class="wp-chatbot-controls">
                        <button id="wp-chatbot-minimize" class="wp-chatbot-btn-minimize">−</button>
                        <button id="wp-chatbot-close" class="wp-chatbot-btn-close">×</button>
                    </div>
                </div>
                
                <div id="wp-chatbot-messages" class="wp-chatbot-messages">
                    <div class="wp-chatbot-message bot">
                        <div class="wp-chatbot-message-content">
                            <?php echo esc_html(get_option('chatbot_welcome_message', 'Halo! Ada yang bisa saya bantu mengenai UJDIH BPK Sultra?')); ?>
                        </div>
                    </div>
                </div>
                
                <div class="wp-chatbot-input-container">
                    <input type="text" id="wp-chatbot-input" placeholder="<?php echo esc_attr(get_option('chatbot_placeholder_text', 'Ketik pertanyaan Anda...')); ?>">
                    <button id="wp-chatbot-send">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 21L23 12L2 3V10L17 12L2 14V21Z" fill="currentColor"/>
                        </svg>
                    </button>
                </div>
                
                <div class="wp-chatbot-footer">
                    <small>
                        <a href="https://sultra.bpk.go.id/ujdih-perwakilan/" target="_blank">
                            🌐 UJDIH BPK Sultra
                        </a>
                    </small>
                </div>
            </div>
        </div>
        <?php
    }
    
    public function handle_ajax_message() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'chatbot_nonce')) {
            wp_die('Security check failed');
        }
        
        $message = sanitize_text_field($_POST['message']);
        $response = $this->generate_response($message);
        
        wp_send_json_success(array(
            'response' => $response,
            'website_url' => 'https://sultra.bpk.go.id/ujdih-perwakilan/'
        ));
    }
    
    private function generate_response($message) {
        if (empty(trim($message))) {
            return 'Silakan ketik pertanyaan Anda.';
        }
        
        // Search FAQ
        $matches = $this->search_faq($message);
        
        if (!empty($matches) && $matches[0]['score'] >= 3) {
            $response = $matches[0]['faq']['answer'];
            
            // Add related questions if available
            if (count($matches) > 1) {
                $related = array();
                for ($i = 1; $i < min(4, count($matches)); $i++) {
                    if ($matches[$i]['score'] >= 3) {
                        $clean_q = preg_replace('/\s*\(versi \d+\)/', '', $matches[$i]['faq']['question']);
                        if (!in_array($clean_q, $related)) {
                            $related[] = $clean_q;
                        }
                    }
                }
                
                if (!empty($related)) {
                    $response .= "\n\n🔗 Pertanyaan terkait:\n";
                    foreach (array_slice($related, 0, 3) as $q) {
                        $response .= "• " . $q . "\n";
                    }
                }
            }
            
            return $response;
        }
        
        // Handle greetings
        $message_lower = strtolower($message);
        if (preg_match('/\b(halo|hai|selamat|pagi|siang|sore)\b/', $message_lower)) {
            return 'Halo! Selamat datang di layanan informasi UJDIH BPK Perwakilan Sulawesi Tenggara. Ada yang bisa saya bantu mengenai dokumentasi dan informasi hukum?';
        }
        
        if (preg_match('/\b(terima kasih|makasih|thanks)\b/', $message_lower)) {
            return 'Sama-sama! Jika ada pertanyaan lain mengenai JDIH atau dokumentasi hukum, jangan ragu untuk bertanya.';
        }
        
        // Default response with suggestions
        $suggestions = $this->get_random_suggestions(3);
        $response = "Maaf, saya belum menemukan jawaban yang tepat untuk pertanyaan Anda.\n\n";
        $response .= "💡 Mungkin Anda tertarik dengan topik berikut:\n";
        
        foreach ($suggestions as $suggestion) {
            $response .= "• " . $suggestion['question'] . "\n";
        }
        
        $response .= "\n📞 Atau hubungi langsung:\n";
        $response .= "• WhatsApp: +62 811 4151 106\n";
        $response .= "• Email: ppid-sultra@bpk.go.id\n";
        $response .= "• Website: https://sultra.bpk.go.id/ujdih-perwakilan/";
        
        return $response;
    }
    
    private function search_faq($user_message) {
        $user_message_lower = strtolower($user_message);
        $best_matches = array();
        
        foreach ($this->faq_data as $faq) {
            $question = strtolower($faq['question']);
            $answer = strtolower($faq['answer']);
            
            $score = 0;
            
            // Exact phrase match
            if (strpos($question, $user_message_lower) !== false || strpos($answer, $user_message_lower) !== false) {
                $score += 15;
            }
            
            if (strpos($user_message_lower, $question) !== false || strpos($user_message_lower, $answer) !== false) {
                $score += 10;
            }
            
            // Keyword matching
            $keywords = $this->extract_keywords($user_message);
            foreach ($keywords as $keyword) {
                if (strpos($question, $keyword) !== false) {
                    $score += 5;
                }
                if (strpos($answer, $keyword) !== false) {
                    $score += 3;
                }
            }
            
            if ($score > 0) {
                $best_matches[] = array(
                    'faq' => $faq,
                    'score' => $score
                );
            }
        }
        
        // Sort by score
        usort($best_matches, function($a, $b) {
            return $b['score'] - $a['score'];
        });
        
        return $best_matches;
    }
    
    private function extract_keywords($message) {
        $stop_words = array('adalah', 'apa', 'yang', 'di', 'ke', 'dari', 'untuk', 'dengan', 'dan', 'atau', 'ini', 'itu', 'bagaimana', 'cara', 'dimana', 'kapan', 'mengapa', 'siapa', 'bisa', 'dapat', 'akan', 'sudah', 'telah', 'dalam', 'pada', 'oleh', 'sebagai', 'antara', 'setelah');
        
        $words = preg_split('/\s+/', strtolower($message));
        $keywords = array();
        
        foreach ($words as $word) {
            $word = preg_replace('/[^a-z0-9]/', '', $word);
            if (strlen($word) > 2 && !in_array($word, $stop_words)) {
                $keywords[] = $word;
            }
        }
        
        return $keywords;
    }
    
    private function get_random_suggestions($limit = 5) {
        $unique_questions = array();
        
        foreach ($this->faq_data as $faq) {
            $clean_question = preg_replace('/\s*\(versi \d+\)/', '', $faq['question']);
            if (!isset($unique_questions[$clean_question])) {
                $unique_questions[$clean_question] = $faq['answer'];
            }
        }
        
        $suggestions = array();
        foreach ($unique_questions as $question => $answer) {
            $suggestions[] = array('question' => $question, 'answer' => $answer);
        }
        
        shuffle($suggestions);
        return array_slice($suggestions, 0, $limit);
    }
    
    public function chatbot_shortcode($atts) {
        $atts = shortcode_atts(array(
            'title' => 'Chatbot UJDIH BPK Sultra'
        ), $atts);
        
        ob_start();
        ?>
        <div class="wp-chatbot-inline">
            <div class="wp-chatbot-inline-header">
                <h3><?php echo esc_html($atts['title']); ?></h3>
                <small>Unit Jaringan Dokumentasi dan Informasi Hukum</small>
            </div>
            <div id="wp-chatbot-inline-messages" class="wp-chatbot-messages" style="height: 400px; overflow-y: auto;">
                <div class="wp-chatbot-message bot">
                    <div class="wp-chatbot-message-content">
                        Halo! Selamat datang di layanan informasi UJDIH BPK Perwakilan Sulawesi Tenggara. Ada yang bisa saya bantu?
                    </div>
                </div>
            </div>
            <div class="wp-chatbot-input-container">
                <input type="text" id="wp-chatbot-inline-input" placeholder="Ketik pertanyaan Anda...">
                <button id="wp-chatbot-inline-send">Kirim</button>
            </div>
            <div class="wp-chatbot-footer">
                <small>
                    <a href="https://sultra.bpk.go.id/ujdih-perwakilan/" target="_blank">
                        🌐 Kunjungi UJDIH BPK Sultra
                    </a>
                </small>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    // Admin Panel Functions
    public function add_admin_menu() {
        add_options_page(
            'Chatbot UJDIH Settings',
            'Chatbot UJDIH',
            'manage_options',
            'chatbot-ujdih-settings',
            array($this, 'admin_page')
        );
    }
    
    public function admin_init() {
        register_setting('chatbot_ujdih_settings', 'chatbot_enable_widget');
        register_setting('chatbot_ujdih_settings', 'chatbot_widget_position');
        register_setting('chatbot_ujdih_settings', 'chatbot_primary_color');
        register_setting('chatbot_ujdih_settings', 'chatbot_welcome_message');
        register_setting('chatbot_ujdih_settings', 'chatbot_placeholder_text');
    }
    
    public function admin_page() {
        ?>
        <div class="wrap">
            <h1>Chatbot UJDIH BPK Sultra Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('chatbot_ujdih_settings'); ?>
                <?php do_settings_sections('chatbot_ujdih_settings'); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">Enable Widget</th>
                        <td>
                            <input type="checkbox" name="chatbot_enable_widget" value="1" <?php checked(get_option('chatbot_enable_widget', 1), 1); ?>>
                            <label>Enable chatbot widget on website</label>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">Widget Position</th>
                        <td>
                            <select name="chatbot_widget_position">
                                <option value="bottom-right" <?php selected(get_option('chatbot_widget_position', 'bottom-right'), 'bottom-right'); ?>>Bottom Right</option>
                                <option value="bottom-left" <?php selected(get_option('chatbot_widget_position'), 'bottom-left'); ?>>Bottom Left</option>
                                <option value="top-right" <?php selected(get_option('chatbot_widget_position'), 'top-right'); ?>>Top Right</option>
                                <option value="top-left" <?php selected(get_option('chatbot_widget_position'), 'top-left'); ?>>Top Left</option>
                            </select>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">Primary Color</th>
                        <td>
                            <input type="color" name="chatbot_primary_color" value="<?php echo esc_attr(get_option('chatbot_primary_color', '#667eea')); ?>">
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">Welcome Message</th>
                        <td>
                            <textarea name="chatbot_welcome_message" rows="3" cols="50"><?php echo esc_textarea(get_option('chatbot_welcome_message', 'Halo! Ada yang bisa saya bantu mengenai UJDIH BPK Sultra?')); ?></textarea>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">Input Placeholder</th>
                        <td>
                            <input type="text" name="chatbot_placeholder_text" value="<?php echo esc_attr(get_option('chatbot_placeholder_text', 'Ketik pertanyaan Anda...')); ?>" class="regular-text">
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(); ?>
            </form>
            
            <hr>
            <h2>Information</h2>
            <p><strong>Dataset:</strong> <?php echo count($this->faq_data); ?> FAQ entries loaded</p>
            <?php if (count($this->faq_data) > 0): ?>
                <p><strong>Sample FAQ:</strong> "<?php echo esc_html(substr($this->faq_data[0]['question'], 0, 60)); ?>..."</p>
            <?php else: ?>
                <p style="color: red;"><strong>Warning:</strong> No FAQ data loaded. Please check the CSV file format.</p>
            <?php endif; ?>
            <p><strong>Website:</strong> <a href="https://sultra.bpk.go.id/ujdih-perwakilan/" target="_blank">UJDIH BPK Sultra</a></p>
            <p><strong>Shortcode:</strong> <code>[wp_chatbot_ujdih]</code></p>
            <p><strong>Contact:</strong> WhatsApp +62 811 4151 106, Email: ppid-sultra@bpk.go.id</p>
        </div>
        <?php
    }
}

// Initialize the plugin
new WPChatbotUJDIH();
