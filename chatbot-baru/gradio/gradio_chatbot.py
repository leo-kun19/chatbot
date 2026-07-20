import gradio as gr
import pandas as pd
import re
from typing import List, Dict, Tuple

class ChatbotFAQ:
    def __init__(self, csv_file: str):
        self.faq_data = []
        self.load_faq_data(csv_file)
    
    def load_faq_data(self, csv_file: str):
        """Load FAQ data from CSV file"""
        try:
            # First, try standard pandas reading
            df = pd.read_csv(csv_file, encoding='utf-8')
            print(f"📊 CSV Info - Shape: {df.shape}, Columns: {list(df.columns)}")
            
            # Check if data is properly loaded
            loaded_count = 0
            
            # Check if we have the correct columns and valid data
            if 'question' in df.columns and 'answer' in df.columns:
                # Check if question/answer columns have actual data (not all NaN)
                valid_questions = df['question'].notna().sum()
                valid_answers = df['answer'].notna().sum()
                
                print(f"Valid questions: {valid_questions}, Valid answers: {valid_answers}")
                
                if valid_questions > 0 and valid_answers > 0:
                    # Standard processing
                    for idx, row in df.iterrows():
                        if pd.isna(row.get('question')) or pd.isna(row.get('answer')):
                            continue
                        
                        self.faq_data.append({
                            'id': str(row.get('id', idx)),
                            'question': str(row['question']).strip(),
                            'answer': str(row['answer']).strip()
                        })
                        loaded_count += 1
                else:
                    print("⚠️ Question/Answer columns are empty, trying alternative parsing...")
                    loaded_count = self._parse_malformed_csv(csv_file)
            else:
                print("⚠️ Standard columns not found, trying alternative parsing...")
                loaded_count = self._parse_malformed_csv(csv_file)
            
            print(f"✅ Loaded {loaded_count} FAQ entries from {len(df)} total rows")
                
        except Exception as e:
            print(f"❌ Error loading FAQ: {e}")
            print("🔧 Trying alternative parsing method...")
            loaded_count = self._parse_malformed_csv(csv_file)
    
    def _parse_malformed_csv(self, csv_file: str):
        """Parse malformed CSV where all data is in first column"""
        try:
            # Read the raw file
            with open(csv_file, 'r', encoding='utf-8') as f:
                lines = f.readlines()
            
            loaded_count = 0
            skipped_count = 0
            header_skipped = False
            
            for line_num, line in enumerate(lines):
                line = line.strip()
                if not line:
                    continue
                
                # Skip header line
                if not header_skipped:
                    header_skipped = True
                    continue
                
                # Parse the malformed line
                # Expected formats: 
                # 1. "1,Apa itu JDIH? (versi 1),""JDIH (Jaringan Dokumentasi...)"""
                # 2. "11,Apa saja fitur unggulan di JDIH BPK Sultra? (versi 1),""Fitur unggulan mencakup..."
                if line.startswith('"'):
                    try:
                        # Handle different ending patterns
                        if line.endswith('"""'):
                            # Standard format: remove opening " and closing """
                            content = line[1:-3]
                        elif line.endswith('""'):
                            # Alternative format: remove opening " and closing ""
                            content = line[1:-2]
                        elif line.endswith('"'):
                            # Basic format: remove opening and closing "
                            content = line[1:-1]
                        else:
                            # No proper closing quotes
                            skipped_count += 1
                            if skipped_count <= 5:
                                print(f"  ⚠️ Skipped line {line_num + 1}: No proper closing quotes")
                            continue
                        
                        # Find the pattern: ID,Question,""Answer
                        # Look for the last occurrence of ,"" which separates question from answer
                        answer_start = content.rfind(',""')
                        if answer_start == -1:
                            skipped_count += 1
                            if skipped_count <= 5:  # Show first few skipped lines
                                print(f"  ⚠️ Skipped line {line_num + 1}: No answer separator found")
                            continue
                        
                        # Split into part before answer and answer
                        before_answer = content[:answer_start]
                        answer_part = content[answer_start + 3:]  # Remove ,"" prefix
                        
                        # Split before_answer by first comma to get ID and Question
                        first_comma = before_answer.find(',')
                        if first_comma == -1:
                            skipped_count += 1
                            if skipped_count <= 5:
                                print(f"  ⚠️ Skipped line {line_num + 1}: No ID separator found")
                            continue
                        
                        id_part = before_answer[:first_comma].strip()
                        question_part = before_answer[first_comma + 1:].strip()
                        
                        # Clean up the parts
                        if question_part and answer_part:
                            self.faq_data.append({
                                'id': id_part,
                                'question': question_part,
                                'answer': answer_part
                            })
                            loaded_count += 1
                            
                            # Debug: print first few entries
                            if loaded_count <= 3:
                                print(f"  ✅ Sample {loaded_count}: ID='{id_part}', Q='{question_part[:50]}...', A='{answer_part[:50]}...'")
                        else:
                            skipped_count += 1
                            if skipped_count <= 5:
                                print(f"  ⚠️ Skipped line {line_num + 1}: Empty question or answer")
                                    
                    except Exception as e:
                        skipped_count += 1
                        if skipped_count <= 5:
                            print(f"  ❌ Error parsing line {line_num + 1}: {e}")
                        continue
                else:
                    skipped_count += 1
                    if skipped_count <= 5:
                        print(f"  ⚠️ Skipped line {line_num + 1}: Doesn't match expected format")
                        print(f"       Line preview: {line[:100]}...")
            
            print(f"✅ Alternative parsing loaded {loaded_count} FAQ entries")
            print(f"⚠️ Skipped {skipped_count} lines due to format issues")
            print(f"📊 Success rate: {loaded_count}/{len(lines)-1} = {(loaded_count/(len(lines)-1)*100):.1f}%")
            return loaded_count
            
        except Exception as e:
            print(f"❌ Alternative parsing failed: {e}")
            return 0
    
    def extract_keywords(self, message: str) -> List[str]:
        """Extract keywords from user message"""
        stop_words = [
            'adalah', 'apa', 'yang', 'di', 'ke', 'dari', 'untuk', 'dengan', 
            'dan', 'atau', 'ini', 'itu', 'bagaimana', 'cara', 'dimana', 
            'kapan', 'mengapa', 'siapa', 'bisa', 'dapat', 'akan', 'sudah',
            'telah', 'dalam', 'pada', 'oleh', 'sebagai', 'antara', 'setelah'
        ]
        
        # Clean and split message
        words = re.findall(r'\b\w+\b', message.lower())
        
        # Filter out stop words and short words
        keywords = [word for word in words if len(word) > 2 and word not in stop_words]
        
        return keywords
    
    def search_faq(self, user_message: str) -> List[Dict]:
        """Search for relevant FAQ based on user message"""
        user_message_lower = user_message.lower()
        best_matches = []
        
        for faq in self.faq_data:
            # Safety checks for None values
            if not faq.get('question') or not faq.get('answer'):
                continue
                
            question = str(faq['question']).lower()
            answer = str(faq['answer']).lower()
            
            # Calculate relevance score
            score = 0
            
            # Exact phrase match (highest priority)
            if user_message_lower in question or user_message_lower in answer:
                score += 15
            
            if question in user_message_lower or answer in user_message_lower:
                score += 10
            
            # Keyword matching
            keywords = self.extract_keywords(user_message)
            for keyword in keywords:
                if keyword in question:
                    score += 5
                if keyword in answer:
                    score += 3
                
                # Partial keyword matching
                for word in question.split():
                    if keyword in word or word in keyword:
                        score += 2
            
            if score > 0:
                best_matches.append({
                    'faq': faq,
                    'score': score,
                    'matched_keywords': keywords
                })
        
        # Sort by score (highest first)
        best_matches.sort(key=lambda x: x['score'], reverse=True)
        
        return best_matches
    
    def get_random_suggestions(self, limit: int = 5) -> List[Dict]:
        """Get random FAQ suggestions"""
        import random
        
        # Get unique questions (remove version duplicates)
        unique_questions = {}
        for faq in self.faq_data:
            if faq.get('question') and faq.get('answer'):  # Safety check for None values
                clean_question = re.sub(r'\s*\(versi \d+\)', '', str(faq['question']))
                if clean_question not in unique_questions:
                    unique_questions[clean_question] = faq['answer']
        
        # Convert to list and shuffle
        suggestions = [{'question': q, 'answer': a} for q, a in unique_questions.items()]
        random.shuffle(suggestions)
        
        return suggestions[:limit]
    
    def generate_response(self, message: str) -> Tuple[str, str]:
        """Generate chatbot response with debug info"""
        if not message.strip():
            return "Silakan ketik pertanyaan Anda.", ""
        
        # Search FAQ
        faq_matches = self.search_faq(message)
        
        debug_info = f"🔍 Mencari: '{message}'\n"
        debug_info += f"📊 Ditemukan {len(faq_matches)} kemungkinan jawaban\n"
        
        if faq_matches and faq_matches[0]['score'] >= 3:
            best_match = faq_matches[0]
            response = best_match['faq']['answer']
            
            debug_info += f"✅ Best match (score: {best_match['score']})\n"
            debug_info += f"🎯 Keywords: {', '.join(best_match['matched_keywords'])}\n"
            
            # Add related questions if available
            if len(faq_matches) > 1:
                related = []
                for i in range(1, min(4, len(faq_matches))):
                    if faq_matches[i]['score'] >= 3:
                        clean_q = re.sub(r'\s*\(versi \d+\)', '', faq_matches[i]['faq']['question'])
                        if clean_q not in related:
                            related.append(clean_q)
                
                if related:
                    response += "\n\n🔗 Pertanyaan terkait:\n"
                    for q in related[:3]:
                        response += f"• {q}\n"
            
            return response, debug_info
        
        # Handle common greetings and responses
        message_lower = message.lower()
        
        if any(word in message_lower for word in ['halo', 'hai', 'selamat', 'pagi', 'siang', 'sore']):
            response = 'Halo! Selamat datang di layanan informasi UJDIH BPK Perwakilan Sulawesi Tenggara. Ada yang bisa saya bantu mengenai dokumentasi dan informasi hukum?'
            debug_info += "🤝 Greeting detected\n"
            return response, debug_info
        
        if any(word in message_lower for word in ['terima kasih', 'makasih', 'thanks']):
            response = 'Sama-sama! Jika ada pertanyaan lain mengenai JDIH atau dokumentasi hukum, jangan ragu untuk bertanya.'
            debug_info += "🙏 Thanks detected\n"
            return response, debug_info
        
        # Default response with suggestions
        suggestions = self.get_random_suggestions(3)
        response = 'Maaf, saya belum menemukan jawaban yang tepat untuk pertanyaan Anda.\n\n'
        response += '💡 Mungkin Anda tertarik dengan topik berikut:\n'
        
        for suggestion in suggestions:
            response += f"• {suggestion['question']}\n"
        
        response += "\n📞 Atau hubungi langsung:\n"
        response += "• WhatsApp: +62 811 4151 106\n"
        response += "• Email: ppid-sultra@bpk.go.id\n"
        response += "• Website: https://sultra.bpk.go.id/ujdih-perwakilan/"
        
        debug_info += "❌ No suitable match found\n"
        debug_info += f"🎲 Showing {len(suggestions)} random suggestions\n"
        
        return response, debug_info

# Initialize chatbot
import os
csv_path = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'faq_ujdih_bpk_sultra_fix.csv')
chatbot = ChatbotFAQ(csv_path)

def chat_interface(message, history):
    """Main chat interface function"""
    response, debug_info = chatbot.generate_response(message)
    
    # Add to history
    history = history or []
    history.append((message, response))
    
    return history, "", debug_info

def get_suggestions():
    """Get random suggestions for testing"""
    suggestions = chatbot.get_random_suggestions(10)
    result = "🎯 Contoh pertanyaan untuk testing:\n\n"
    
    for i, suggestion in enumerate(suggestions, 1):
        result += f"{i}. {suggestion['question']}\n"
    
    return result

def search_demo(query):
    """Demo search functionality"""
    if not query.strip():
        return "Masukkan kata kunci untuk mencari..."
    
    matches = chatbot.search_faq(query)
    
    if not matches:
        return f"❌ Tidak ditemukan hasil untuk: '{query}'"
    
    result = f"🔍 Hasil pencarian untuk: '{query}'\n"
    result += f"📊 Ditemukan {len(matches)} hasil\n\n"
    
    for i, match in enumerate(matches[:5], 1):
        faq = match['faq']
        score = match['score']
        result += f"{i}. [Score: {score}] {faq['question']}\n"
        result += f"   💬 {faq['answer'][:100]}...\n\n"
    
    return result

# Create Gradio interface
with gr.Blocks(
    title="Chatbot UJDIH BPK Sultra - Testing Interface (Version 2)",
    theme=gr.themes.Soft(),
    css="""
    .container { max-width: 1200px; margin: auto; }
    .header { text-align: center; padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 10px; margin-bottom: 20px; }
    .chat-container { min-height: 400px; }
    .debug-info { background: #f8f9fa; padding: 15px; border-radius: 8px; font-family: monospace; }
    """
) as demo:
    
    gr.HTML("""
    <div class="header">
        <h1>🤖 Chatbot UJDIH BPK Sultra (Version 2)</h1>
        <p>Testing Interface - Dataset FAQ yang telah diperbaiki</p>
        <p><a href="https://sultra.bpk.go.id/ujdih-perwakilan/" target="_blank" style="color: #ffd700;">🌐 Website UJDIH BPK Sultra</a></p>
    </div>
    """)
    
    with gr.Tabs():
        # Main Chat Tab
        with gr.TabItem("💬 Chat Testing"):
            with gr.Row():
                with gr.Column(scale=2):
                    chatbot_ui = gr.Chatbot(
                        label="Percakapan dengan Chatbot",
                        height=400,
                        container=True,
                        bubble_full_width=False
                    )
                    
                    with gr.Row():
                        msg_input = gr.Textbox(
                            placeholder="Ketik pertanyaan Anda tentang JDIH, BPK, atau dokumen hukum...",
                            label="Pesan",
                            lines=2,
                            max_lines=5
                        )
                        send_btn = gr.Button("Kirim", variant="primary")
                    
                    gr.Examples(
                        examples=[
                            "Apa itu JDIH?",
                            "Bagaimana cara mencari peraturan?",
                            "Apa itu M-KATLIN?",
                            "Kontak BPK Sultra",
                            "Jenis dokumen apa saja yang tersedia?",
                            "Apakah JDIH bisa diakses masyarakat?"
                        ],
                        inputs=msg_input,
                        label="💡 Contoh Pertanyaan"
                    )
                
                with gr.Column(scale=1):
                    debug_output = gr.Textbox(
                        label="🔍 Debug Info",
                        lines=15,
                        max_lines=20,
                        interactive=False,
                        placeholder="Debug information akan muncul di sini..."
                    )
        
        # Search Demo Tab
        with gr.TabItem("🔍 Search Demo"):
            with gr.Row():
                with gr.Column():
                    search_input = gr.Textbox(
                        label="Kata Kunci Pencarian",
                        placeholder="Masukkan kata kunci untuk mencari dalam database FAQ..."
                    )
                    search_btn = gr.Button("Cari", variant="primary")
                    
                    search_output = gr.Textbox(
                        label="Hasil Pencarian",
                        lines=15,
                        max_lines=20,
                        interactive=False
                    )
        
        # FAQ Browser Tab
        with gr.TabItem("📚 FAQ Browser"):
            suggestions_btn = gr.Button("🎲 Ambil Contoh FAQ Random", variant="secondary")
            suggestions_output = gr.Textbox(
                label="Contoh FAQ",
                lines=15,
                max_lines=20,
                interactive=False
            )
        
        # Statistics Tab
        with gr.TabItem("📊 Statistics"):
            total_faqs = len(chatbot.faq_data)
            pattern = r'\s*\(versi \d+\)'
            # Safe handling of potentially None values
            unique_questions = len(set(re.sub(pattern, '', str(faq['question'])) for faq in chatbot.faq_data if faq.get('question')))
            
            stats_html = f"""
            <div style="padding: 20px;">
                <h3>📈 Statistik Dataset (Version 2)</h3>
                <ul>
                    <li><strong>Total FAQ:</strong> {total_faqs} entries</li>
                    <li><strong>Unique Questions:</strong> {unique_questions}</li>
                    <li><strong>Source:</strong> UJDIH BPK Perwakilan Sulawesi Tenggara</li>
                    <li><strong>Dataset:</strong> faq_ujdih_bpk_sultra_fix.csv (Fixed Version)</li>
                    <li><strong>Website:</strong> https://sultra.bpk.go.id/ujdih-perwakilan/</li>
                </ul>
                
                <h3>🔧 NLP Features</h3>
                <ul>
                    <li><strong>Text Preprocessing:</strong> Lowercase, tokenization</li>
                    <li><strong>Keyword Extraction:</strong> Stop words removal</li>
                    <li><strong>Scoring System:</strong> Weighted relevance scoring</li>
                    <li><strong>Matching:</strong> Exact phrase + keyword matching</li>
                </ul>
                
                <h3>🌐 WordPress Integration</h3>
                <ul>
                    <li><strong>Bubble Chat:</strong> Stay on page, no redirect</li>
                    <li><strong>Widget Auto-display:</strong> Floating chat widget</li>
                    <li><strong>Admin Panel:</strong> Full customization</li>
                    <li><strong>Website Link:</strong> Integration dengan UJDIH BPK Sultra</li>
                </ul>
            """
            gr.HTML(stats_html)
    
    # Event handlers
    def respond(message, history):
        return chat_interface(message, history)
    
    msg_input.submit(respond, [msg_input, chatbot_ui], [chatbot_ui, msg_input, debug_output])
    send_btn.click(respond, [msg_input, chatbot_ui], [chatbot_ui, msg_input, debug_output])
    
    search_btn.click(search_demo, search_input, search_output)
    search_input.submit(search_demo, search_input, search_output)
    
    suggestions_btn.click(get_suggestions, outputs=suggestions_output)

if __name__ == "__main__":
    print("🚀 Starting Chatbot UJDIH BPK Sultra - Gradio Interface (Version 2)")
    print("📁 Using dataset: faq_ujdih_bpk_sultra_fix.csv")
    print("🌐 Website: https://sultra.bpk.go.id/ujdih-perwakilan/")
    
    demo.launch(
        server_name="127.0.0.1",
        server_port=7861,
        share=True,
        show_error=True,
        inbrowser=True
    )
