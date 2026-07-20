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
            df = pd.read_csv(csv_file, encoding='utf-8')
            for _, row in df.iterrows():
                self.faq_data.append({
                    'id': row['id'],
                    'question': row['question'],
                    'answer': row['answer']
                })
            print(f"✅ Loaded {len(self.faq_data)} FAQ entries")
        except Exception as e:
            print(f"❌ Error loading FAQ: {e}")
    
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
            question = faq['question'].lower()
            answer = faq['answer'].lower()
            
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
            clean_question = re.sub(r'\s*\(versi \d+\)', '', faq['question'])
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
        response += "• Email: ppid-sultra@bpk.go.id"
        
        debug_info += "❌ No suitable match found\n"
        debug_info += f"🎲 Showing {len(suggestions)} random suggestions\n"
        
        return response, debug_info

# Initialize chatbot
chatbot = ChatbotFAQ('faq_ujdih_bpk_sultra.csv')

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
    title="Chatbot UJDIH BPK Sultra - Testing Interface",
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
        <h1>🤖 Chatbot UJDIH BPK Sultra</h1>
        <p>Testing Interface - Dataset FAQ dengan 1.200+ pertanyaan</p>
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
                            "Apa itu SIRIKA?",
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
        
        # WordPress Features Tab
        with gr.TabItem("🔌 WordPress Features"):
            wordpress_html = """
            <div style="padding: 20px;">
                <h3>🚀 Fitur Setelah Install di WordPress</h3>
                
                <div style="background: #e8f4fd; padding: 15px; border-radius: 8px; margin: 15px 0;">
                    <h4>💬 Widget Chatbot Floating</h4>
                    <ul>
                        <li><strong>Auto-muncul:</strong> Widget chatbot otomatis muncul di pojok kanan bawah semua halaman</li>
                        <li><strong>Posisi Customizable:</strong> Bisa diatur posisi (kanan/kiri, atas/bawah)</li>
                        <li><strong>Warna Kustom:</strong> Ubah warna widget sesuai brand website</li>
                        <li><strong>Mobile Responsive:</strong> Tampilan optimal di desktop & mobile</li>
                        <li><strong>Click to Open:</strong> Klik widget untuk membuka jendela chat</li>
                    </ul>
                </div>
                
                <div style="background: #f0f8e8; padding: 15px; border-radius: 8px; margin: 15px 0;">
                    <h4>📝 Shortcode Integration</h4>
                    <ul>
                        <li><strong>[wp_chatbot]</strong> - Embed chatbot inline di halaman/post</li>
                        <li><strong>[wp_chatbot title="Custom Title"]</strong> - Dengan judul custom</li>
                        <li><strong>Page Builder Support:</strong> Compatible dengan Elementor, Gutenberg, dll</li>
                        <li><strong>Multiple Instances:</strong> Bisa dipasang di beberapa tempat sekaligus</li>
                    </ul>
                </div>
                
                <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin: 15px 0;">
                    <h4>⚙️ Admin Panel Settings</h4>
                    <ul>
                        <li><strong>Menu "Chatbot Settings"</strong> di WordPress Admin sidebar</li>
                        <li><strong>Enable/Disable Widget:</strong> Toggle widget on/off</li>
                        <li><strong>Widget Position:</strong> Pilih posisi (4 corner options)</li>
                        <li><strong>Custom Colors:</strong> Atur warna header, bubble, dll</li>
                        <li><strong>Welcome Message:</strong> Customize pesan pembuka</li>
                        <li><strong>Placeholder Text:</strong> Atur teks placeholder input</li>
                        <li><strong>Page Restrictions:</strong> Pilih halaman mana saja yang menampilkan widget</li>
                    </ul>
                </div>
                
                <div style="background: #f8d7da; padding: 15px; border-radius: 8px; margin: 15px 0;">
                    <h4>🔧 Technical Features</h4>
                    <ul>
                        <li><strong>AJAX Real-time:</strong> Chat tanpa refresh halaman</li>
                        <li><strong>WordPress Nonce:</strong> Secure AJAX communication</li>
                        <li><strong>Data Sanitization:</strong> Input user di-sanitize untuk keamanan</li>
                        <li><strong>Theme Compatibility:</strong> Bekerja dengan theme WordPress apapun</li>
                        <li><strong>No External Dependencies:</strong> Tidak butuh API key atau internet</li>
                        <li><strong>Database Local:</strong> Semua data FAQ tersimpan di server</li>
                    </ul>
                </div>
                
                <div style="background: #d1ecf1; padding: 15px; border-radius: 8px; margin: 15px 0;">
                    <h4>📊 User Experience</h4>
                    <ul>
                        <li><strong>Instant Response:</strong> Jawaban langsung dari database CSV</li>
                        <li><strong>Related Questions:</strong> Saran pertanyaan terkait</li>
                        <li><strong>Fallback Responses:</strong> Respon ramah jika tidak ada jawaban</li>
                        <li><strong>Contact Info:</strong> Automatic display kontak BPK Sultra</li>
                        <li><strong>Keyword Highlighting:</strong> Keyword matching yang cerdas</li>
                    </ul>
                </div>
                
                <h3>📋 Langkah Install di WordPress</h3>
                <ol style="background: #f8f9fa; padding: 15px; border-radius: 8px;">
                    <li><strong>Upload Plugin:</strong> Kompres folder project ke ZIP, upload via WordPress Admin</li>
                    <li><strong>Aktivasi:</strong> Plugin otomatis aktif setelah install</li>
                    <li><strong>Pengaturan:</strong> Pergi ke "Chatbot Settings" di admin menu</li>
                    <li><strong>Konfigurasi:</strong> Atur warna, posisi, dan pesan sesuai keinginan</li>
                    <li><strong>Testing:</strong> Buka website dan test widget chatbot</li>
                    <li><strong>Shortcode:</strong> (Opsional) Tambahkan [wp_chatbot] di halaman</li>
                </ol>
                
                <h3>🎯 Ready to Use!</h3>
                <p style="background: #d4edda; padding: 15px; border-radius: 8px; color: #155724;">
                    <strong>Plugin WordPress siap pakai!</strong> Setelah install dan aktivasi, widget chatbot akan langsung muncul di website dengan database 1.200+ FAQ UJDIH BPK Sultra yang sudah terintegrasi.
                </p>
            </div>
            """
            gr.HTML(wordpress_html)
        
        # Statistics Tab
        with gr.TabItem("📊 Statistics"):
            total_faqs = len(chatbot.faq_data)
            pattern = r'\s*\(versi \d+\)'
            unique_questions = len(set(re.sub(pattern, '', faq['question']) for faq in chatbot.faq_data))
            
            stats_html = f"""
            <div style="padding: 20px;">
                <h3>📈 Statistik Dataset</h3>
                <ul>
                    <li><strong>Total FAQ:</strong> {total_faqs} entries</li>
                    <li><strong>Unique Questions:</strong> {unique_questions}</li>
                    <li><strong>Source:</strong> UJDIH BPK Perwakilan Sulawesi Tenggara</li>
                    <li><strong>Format:</strong> CSV dengan kolom id, question, answer</li>
                </ul>
                
                <h3>🔧 NLP Features</h3>
                <ul>
                    <li><strong>Text Preprocessing:</strong> Lowercase, tokenization</li>
                    <li><strong>Keyword Extraction:</strong> Stop words removal</li>
                    <li><strong>Scoring System:</strong> Weighted relevance scoring</li>
                    <li><strong>Matching:</strong> Exact phrase + keyword matching</li>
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
    print("🚀 Starting Chatbot UJDIH BPK Sultra - Gradio Interface")
    print("📁 Make sure 'faq_ujdih_bpk_sultra.csv' is in the same directory")
    
    demo.launch(
        server_name="127.0.0.1",
        server_port=7860,
        share=True,
        show_error=True,
        inbrowser=True
    )
