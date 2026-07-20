<?php
/**
 * Plugin Name: WordPress Chatbot
 * Description: AI Chatbot yang dapat diintegrasikan ke WordPress dengan mudah
 * Version: 1.0.0
 * Author: Developer
 * Text Domain: wp-chatbot
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('WP_CHATBOT_VERSION', '1.0.0');
define('WP_CHATBOT_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WP_CHATBOT_PLUGIN_PATH', plugin_dir_path(__FILE__));

// Include FAQ Handler
require_once WP_CHATBOT_PLUGIN_PATH . 'includes/class-faq-handler.php';

// Main plugin class
class WPChatbot {
    
    private $faq_handler;
    
    public function __construct() {
        $this->faq_handler = new WPChatbotFAQ();
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('wp_ajax_chatbot_message', array($this, 'handle_chatbot_message'));
        add_action('wp_ajax_nopriv_chatbot_message', array($this, 'handle_chatbot_message'));
        add_action('wp_ajax_chatbot_suggestions', array($this, 'get_suggestions'));
        add_action('wp_ajax_nopriv_chatbot_suggestions', array($this, 'get_suggestions'));
        add_shortcode('wp_chatbot', array($this, 'chatbot_shortcode'));
        add_action('wp_footer', array($this, 'add_chatbot_widget'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
    }
    
    public function init() {
        load_plugin_textdomain('wp-chatbot', false, dirname(plugin_basename(__FILE__)) . '/languages/');
    }
    
    public function enqueue_scripts() {
        wp_enqueue_script('wp-chatbot-js', WP_CHATBOT_PLUGIN_URL . 'assets/js/chatbot.js', array('jquery'), WP_CHATBOT_VERSION, true);
        wp_enqueue_style('wp-chatbot-css', WP_CHATBOT_PLUGIN_URL . 'assets/css/chatbot.css', array(), WP_CHATBOT_VERSION);
        
        // Localize script for AJAX
        wp_localize_script('wp-chatbot-js', 'wp_chatbot_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wp_chatbot_nonce')
        ));
    }
    
    public function handle_chatbot_message() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'wp_chatbot_nonce')) {
            wp_die('Security check failed');
        }
        
        $user_message = sanitize_text_field($_POST['message']);
        
        // Simple chatbot logic (dapat diintegrasikan dengan AI API)
        $response = $this->generate_response($user_message);
        
        wp_send_json_success(array(
            'message' => $response
        ));
    }
    
    private function generate_response($message) {
        // Search FAQ first
        $faq_matches = $this->faq_handler->search_faq($message);
        
        if (!empty($faq_matches) && $faq_matches[0]['score'] >= 3) {
            $best_match = $faq_matches[0]['faq'];
            $response = $best_match['answer'];
            
            // Add suggestions if there are multiple good matches
            if (count($faq_matches) > 1) {
                $suggestions = array();
                for ($i = 1; $i < min(3, count($faq_matches)); $i++) {
                    if ($faq_matches[$i]['score'] >= 3) {
                        $suggestions[] = preg_replace('/\s*\(versi \d+\)/', '', $faq_matches[$i]['faq']['question']);
                    }
                }
                
                if (!empty($suggestions)) {
                    $response .= "\n\nPertanyaan terkait lainnya:\n" . implode("\n", array_map(function($q) { return "• " . $q; }, $suggestions));
                }
            }
            
            return $response;
        }
        
        // Fallback responses if no FAQ match found
        $message_lower = strtolower($message);
        
        // Check for greetings
        if (preg_match('/\b(halo|hai|selamat|pagi|siang|sore|malam)\b/', $message_lower)) {
            return 'Halo! Selamat datang di layanan informasi UJDIH BPK Perwakilan Sulawesi Tenggara. Ada yang bisa saya bantu mengenai dokumentasi dan informasi hukum?';
        }
        
        // Check for thanks
        if (preg_match('/\b(terima kasih|makasih|thanks)\b/', $message_lower)) {
            return 'Sama-sama! Jika ada pertanyaan lain mengenai JDIH atau dokumentasi hukum, jangan ragu untuk bertanya.';
        }
        
        // Check for goodbye
        if (preg_match('/\b(selamat tinggal|bye|sampai jumpa)\b/', $message_lower)) {
            return 'Sampai jumpa! Terima kasih telah menggunakan layanan informasi UJDIH BPK Sultra.';
        }
        
        // Default response with suggestions
        $random_faqs = $this->faq_handler->get_random_faqs(3);
        $response = 'Maaf, saya belum memahami pertanyaan Anda. Mungkin Anda tertarik dengan topik berikut:';
        
        foreach ($random_faqs as $faq) {
            $response .= "\n• " . $faq['question'];
        }
        
        $response .= "\n\nSilakan tanyakan hal-hal terkait JDIH, dokumen hukum, atau layanan BPK Sultra.";
        
        return $response;
    }
    
    public function chatbot_shortcode($atts) {
        $atts = shortcode_atts(array(
            'position' => 'inline',
            'title' => 'Chat dengan Kami'
        ), $atts);
        
        ob_start();
        include WP_CHATBOT_PLUGIN_PATH . 'templates/chatbot-inline.php';
        return ob_get_clean();
    }
    
    public function add_chatbot_widget() {
        $show_widget = get_option('wp_chatbot_show_widget', true);
        if ($show_widget) {
            include WP_CHATBOT_PLUGIN_PATH . 'templates/chatbot-widget.php';
        }
    }
    
    public function add_admin_menu() {
        add_options_page(
            'Chatbot Settings',
            'Chatbot',
            'manage_options',
            'wp-chatbot',
            array($this, 'admin_page')
        );
    }
    
    public function admin_page() {
        if (isset($_POST['submit'])) {
            update_option('wp_chatbot_show_widget', isset($_POST['show_widget']));
            update_option('wp_chatbot_widget_position', sanitize_text_field($_POST['widget_position']));
            update_option('wp_chatbot_welcome_message', sanitize_textarea_field($_POST['welcome_message']));
            echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
        }
        
        include WP_CHATBOT_PLUGIN_PATH . 'admin/settings.php';
    }
    
    public function get_suggestions() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'wp_chatbot_nonce')) {
            wp_die('Security check failed');
        }
        
        $random_faqs = $this->faq_handler->get_random_faqs(5);
        
        wp_send_json_success(array(
            'suggestions' => $random_faqs
        ));
    }
}

// Initialize the plugin
new WPChatbot();
