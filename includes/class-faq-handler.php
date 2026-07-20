<?php
/**
 * FAQ Data Handler untuk UJDIH BPK Sultra
 */

class WPChatbotFAQ {
    
    private $faq_data = array();
    private $csv_file_path;
    
    public function __construct() {
        $this->csv_file_path = WP_CHATBOT_PLUGIN_PATH . 'faq_ujdih_bpk_sultra.csv';
        $this->load_faq_data();
    }
    
    /**
     * Load FAQ data from CSV file
     */
    private function load_faq_data() {
        if (!file_exists($this->csv_file_path)) {
            return;
        }
        
        $handle = fopen($this->csv_file_path, 'r');
        if (!$handle) {
            return;
        }
        
        // Skip header row
        $header = fgetcsv($handle);
        
        while (($data = fgetcsv($handle)) !== false) {
            if (count($data) >= 3) {
                $this->faq_data[] = array(
                    'id' => $data[0],
                    'question' => $data[1],
                    'answer' => $data[2]
                );
            }
        }
        
        fclose($handle);
    }
    
    /**
     * Search for relevant FAQ based on user message
     */
    public function search_faq($user_message) {
        $user_message = strtolower($user_message);
        $best_matches = array();
        
        foreach ($this->faq_data as $faq) {
            $question = strtolower($faq['question']);
            $answer = strtolower($faq['answer']);
            
            // Calculate relevance score
            $score = 0;
            
            // Check for exact phrase matches
            if (strpos($question, $user_message) !== false || strpos($answer, $user_message) !== false) {
                $score += 10;
            }
            
            // Check for keyword matches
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
        
        // Sort by score (highest first)
        usort($best_matches, function($a, $b) {
            return $b['score'] - $a['score'];
        });
        
        return $best_matches;
    }
    
    /**
     * Extract keywords from user message
     */
    private function extract_keywords($message) {
        // Remove common stop words
        $stop_words = array('adalah', 'apa', 'yang', 'di', 'ke', 'dari', 'untuk', 'dengan', 'dan', 'atau', 'ini', 'itu', 'bagaimana', 'cara', 'dimana', 'kapan', 'mengapa', 'siapa');
        
        // Split message into words
        $words = preg_split('/\s+/', strtolower($message));
        
        // Filter out stop words and short words
        $keywords = array_filter($words, function($word) use ($stop_words) {
            return strlen($word) > 2 && !in_array($word, $stop_words);
        });
        
        return $keywords;
    }
    
    /**
     * Get FAQ categories
     */
    public function get_faq_categories() {
        $categories = array();
        
        foreach ($this->faq_data as $faq) {
            $question = $faq['question'];
            
            // Extract category based on question content
            if (strpos($question, 'JDIH') !== false) {
                $categories['JDIH'][] = $faq;
            } elseif (strpos($question, 'dokumen') !== false || strpos($question, 'peraturan') !== false) {
                $categories['Dokumen Hukum'][] = $faq;
            } elseif (strpos($question, 'cara') !== false || strpos($question, 'bagaimana') !== false) {
                $categories['Panduan'][] = $faq;
            } elseif (strpos($question, 'kontak') !== false || strpos($question, 'hubungi') !== false) {
                $categories['Kontak'][] = $faq;
            } else {
                $categories['Umum'][] = $faq;
            }
        }
        
        return $categories;
    }
    
    /**
     * Get random FAQ for suggestions
     */
    public function get_random_faqs($limit = 3) {
        $unique_questions = array();
        $seen_questions = array();
        
        // Get unique questions (remove duplicates)
        foreach ($this->faq_data as $faq) {
            $clean_question = preg_replace('/\s*\(versi \d+\)/', '', $faq['question']);
            if (!in_array($clean_question, $seen_questions)) {
                $unique_questions[] = array(
                    'question' => $clean_question,
                    'answer' => $faq['answer']
                );
                $seen_questions[] = $clean_question;
            }
        }
        
        shuffle($unique_questions);
        return array_slice($unique_questions, 0, $limit);
    }
}
