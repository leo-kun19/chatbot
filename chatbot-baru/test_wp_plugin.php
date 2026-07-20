<?php
/**
 * Simple test script to verify WordPress plugin CSV loading
 * Run this with: php test_wp_plugin.php
 */

// Mock WordPress functions that the plugin needs
if (!function_exists('plugin_dir_path')) {
    function plugin_dir_path($file) {
        return dirname($file) . '/';
    }
}

if (!function_exists('error_log')) {
    function error_log($message) {
        echo "[LOG] " . $message . "\n";
    }
}

// Include the plugin class
class WPChatbotUJDIHTest {
    private $faq_data = array();
    
    public function __construct() {
        echo "🧪 Testing WordPress Plugin CSV Loading...\n";
        $this->load_faq_data();
        echo "🎯 Final Result: " . count($this->faq_data) . " FAQ entries loaded\n";
        
        if (count($this->faq_data) > 0) {
            echo "✅ Sample FAQ:\n";
            echo "   ID: " . $this->faq_data[0]['id'] . "\n";
            echo "   Q: " . substr($this->faq_data[0]['question'], 0, 60) . "...\n";
            echo "   A: " . substr($this->faq_data[0]['answer'], 0, 60) . "...\n";
        }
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
}

// Run the test
new WPChatbotUJDIHTest();
