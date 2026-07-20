# Panduan Instalasi Gradio Chatbot UJDIH BPK Sultra (Version 2)

## 📋 Overview
Interface testing Gradio untuk chatbot UJDIH BPK Sultra **Version 2** dengan dataset yang telah diperbaiki. Interface ini memungkinkan testing chatbot sebelum implementasi di WordPress dengan fokus pada **chat bubble interface** tanpa redirect.

## 🆕 **Yang Baru di Version 2:**
- ✅ **Dataset Diperbaiki**: Menggunakan `faq_ujdih_bpk_sultra_fix.csv`
- ✅ **Chat Bubble Focus**: Fokus pada interface bubble chat
- ✅ **No Redirect Policy**: Chat tetap di halaman yang sama
- ✅ **Enhanced WordPress Integration**: Link langsung ke https://sultra.bpk.go.id/ujdih-perwakilan/

## 🎯 Fitur Interface Gradio (Version 2)

### 💬 **Chat Testing Tab**
- **Percakapan Real-time**: Chat interface dengan debug information
- **Contoh Pertanyaan**: Pre-loaded examples untuk testing
- **Debug Panel**: Menampilkan scoring algorithm dan keyword matching
- **Website Integration**: Otomatis menampilkan link UJDIH BPK Sultra

### 🔍 **Search Demo Tab**
- **Keyword Search**: Pencarian langsung dalam database FAQ
- **Scoring Display**: Menampilkan relevance score setiap hasil
- **Multiple Results**: Hingga 5 hasil teratas per pencarian

### 📚 **FAQ Browser Tab**
- **Random Suggestions**: Generate contoh FAQ secara random
- **Sample Questions**: 10 pertanyaan acak untuk testing

### 🔌 **WordPress Features Tab (BARU)**
- **Chat Bubble Info**: Penjelasan fitur chat bubble
- **No Redirect Policy**: Info tentang stay-on-page experience
- **Admin Panel**: Detail pengaturan WordPress
- **Website Integration**: Link ke https://sultra.bpk.go.id/ujdih-perwakilan/

### 📊 **Statistics Tab**
- **Dataset Info**: Total entries dari dataset yang diperbaiki
- **NLP Features**: Detail algoritma yang digunakan
- **Website Integration**: Informasi integrasi dengan UJDIH BPK Sultra

## 🛠️ Persyaratan Sistem

### **Python Version**
- Python 3.8 atau lebih baru
- Kompatibel dengan Windows, macOS, Linux

### **Dependencies**
```
gradio>=4.0.0
pandas>=1.3.0
```

## 📦 Instalasi

### **Langkah 1: Persiapan Environment**

#### A. Install Python (jika belum ada)
```bash
# Download dari https://python.org
# Pastikan centang "Add Python to PATH"
```

#### B. Buat Virtual Environment (Opsional tapi Direkomendasikan)
```bash
# Windows
python -m venv chatbot_env_v2
chatbot_env_v2\Scripts\activate

# macOS/Linux
python3 -m venv chatbot_env_v2
source chatbot_env_v2/bin/activate
```

### **Langkah 2: Install Dependencies**

#### A. Install via pip
```bash
pip install gradio pandas
```

#### B. Verifikasi Instalasi
```bash
python -c "import gradio, pandas; print('✅ Dependencies installed successfully')"
```

### **Langkah 3: Persiapan File**

#### A. File yang Dibutuhkan (Version 2)
```
📁 chatbot-baru/
├── gradio_chatbot.py                # Main application (V2)
├── faq_ujdih_bpk_sultra_fix.csv     # Dataset FAQ Fixed (WAJIB)
├── wp-chatbot-ujdih.php             # WordPress plugin (V2)
├── assets/                          # Assets untuk WordPress
│   ├── css/chatbot.css             # Styles
│   └── js/chatbot.js               # JavaScript
├── PANDUAN_GRADIO_V2.md            # Panduan ini
└── INSTALL_WORDPRESS_V2.md         # Panduan WordPress
```

#### B. Verifikasi Dataset
```bash
# Cek apakah file CSV ada dan readable
python -c "import pandas as pd; df = pd.read_csv('faq_ujdih_bpk_sultra_fix.csv'); print(f'✅ CSV loaded: {len(df)} rows')"
```

### **Langkah 4: Menjalankan Aplikasi Version 2**

#### A. Run via Command Line
```bash
# Pastikan di directory chatbot-baru
cd /path/to/chatbot-baru/

# Jalankan aplikasi
python gradio_chatbot.py
```

#### B. Expected Output
```
✅ Loaded [X] FAQ entries
🚀 Starting Chatbot UJDIH BPK Sultra - Gradio Interface (Version 2)
📁 Using dataset: faq_ujdih_bpk_sultra_fix.csv
🌐 Website: https://sultra.bpk.go.id/ujdih-perwakilan/
Running on local URL:  http://127.0.0.1:7861
Running on public URL: https://xxxxxxxxx.gradio.live
```

### **Langkah 5: Akses Interface**

#### A. Local Access
- **URL**: http://127.0.0.1:7861 (Port berbeda dari V1)
- **Browser**: Chrome, Firefox, Safari, Edge (recommended)

#### B. Public Access (Gradio Share)
- **URL**: https://xxxxxxxxx.gradio.live (auto-generated)
- **Share Link**: Dapat dibagikan untuk testing eksternal
- **Lifetime**: Link berlaku selama aplikasi berjalan

## 🧪 Cara Testing Version 2

### **1. Basic Chat Testing**
```
Tab: 💬 Chat Testing
1. Ketik pertanyaan: "Apa itu JDIH?"
2. Perhatikan response dengan link website
3. Cek debug info di panel kanan
4. Test dengan pertanyaan tentang M-KATLIN
```

### **2. Search Functionality**
```
Tab: 🔍 Search Demo
1. Masukkan keyword: "M-KATLIN"
2. Klik "Cari"
3. Lihat hasil dengan scoring yang diperbaiki
4. Test keyword lain: "PHD", "matriks"
```

### **3. WordPress Features Testing**
```
Tab: 🔌 WordPress Features
1. Review fitur chat bubble
2. Pahami no-redirect policy
3. Lihat pengaturan admin panel
4. Cek integrasi website
```

### **4. FAQ Browser**
```
Tab: 📚 FAQ Browser
1. Klik "🎲 Ambil Contoh FAQ Random"
2. Lihat pertanyaan dari dataset fixed
3. Copy pertanyaan ke Chat Testing
4. Test relevansi jawaban
```

## 🔧 Troubleshooting Version 2

### **❌ Error: Dataset Not Found**
```bash
FileNotFoundError: faq_ujdih_bpk_sultra_fix.csv
```
**Solusi:**
- Pastikan file `faq_ujdih_bpk_sultra_fix.csv` ada di directory
- Check nama file (case-sensitive)
- Verifikasi struktur: id,question,answer

### **❌ Port Already in Use (7861)**
```bash
OSError: [Errno 98] Address already in use
```
**Solusi:**
- Kill existing process: `pkill -f gradio`
- Use different port: Edit port number di code (7862, 7863, dst)
- Restart terminal/command prompt

### **❌ CSV Format Error**
```bash
Error loading FAQ: list index out of range
```
**Solusi:**
- Cek format CSV: pastikan ada kolom id,question,answer
- Cek encoding: pastikan UTF-8
- Cek quote marks: pastikan konsisten

## ⚙️ Kustomisasi Version 2

### **Ubah Port**
```python
# Di file gradio_chatbot.py
demo.launch(
    server_name="127.0.0.1",
    server_port=7862,  # Ganti dari 7861
    share=True,
    show_error=True,
    inbrowser=True
)
```

### **Ubah Website URL**
```python
# Di function generate_response
response += "\n📞 Atau hubungi langsung:\n"
response += "• WhatsApp: +62 811 4151 106\n"
response += "• Email: ppid-sultra@bpk.go.id\n"
response += "• Website: https://your-custom-url.com"  # Ganti URL
```

### **Tambah Dataset Entries**
```csv
# Tambah di faq_ujdih_bpk_sultra_fix.csv
225,"Pertanyaan baru?","Jawaban lengkap dari pertanyaan baru"
226,"Fitur terbaru?","Penjelasan fitur terbaru yang tersedia"
```

## 🚀 WordPress Integration (Version 2)

### **Perbedaan dengan V1:**
- ✅ **Chat Bubble Only**: Tidak redirect ke halaman lain
- ✅ **Stay on Page**: Chat overlay di halaman yang sama
- ✅ **Website Integration**: Link otomatis ke UJDIH BPK Sultra
- ✅ **Enhanced UI**: Interface lebih clean dan modern

### **Install ke WordPress:**
1. Kompres folder `chatbot-baru` menjadi ZIP
2. Upload via WordPress Admin → Plugins → Add New → Upload
3. Aktivasi plugin
4. Konfigurasi di menu "Chatbot UJDIH"
5. Widget otomatis muncul di website

## 📊 Performance Monitoring Version 2

### **Expected Performance:**
- **Loading Time**: 1-2 detik (dataset fixed)
- **Response Time**: <200ms per query
- **Memory Usage**: ~300-500MB
- **Concurrent Users**: 10-20 users simultaneous

### **Dataset Stats:**
- **Total Entries**: [Jumlah sesuai dataset fixed]
- **Unique Questions**: [Jumlah pertanyaan unik]
- **File Size**: ~50-100KB (CSV)
- **Encoding**: UTF-8

## 📞 Support & Bantuan Version 2

### **Jika Ada Masalah:**
1. **Check Console Output**: Lihat error message
2. **Verify Dataset**: Pastikan CSV format benar
3. **Test Dependencies**: `pip list | grep gradio`
4. **Restart**: Close dan restart aplikasi
5. **Check Logs**: Review debug output

### **Contact:**
- **WhatsApp**: +62 811 4151 106
- **Email**: ppid-sultra@bpk.go.id
- **Website**: https://sultra.bpk.go.id/ujdih-perwakilan/

---

## ✅ Checklist Instalasi Version 2

- [ ] Python 3.8+ installed
- [ ] Dependencies installed (`pip install gradio pandas`)
- [ ] File `gradio_chatbot.py` (V2) downloaded
- [ ] File `faq_ujdih_bpk_sultra_fix.csv` downloaded
- [ ] Both files in `chatbot-baru` directory
- [ ] Command `python gradio_chatbot.py` runs successfully
- [ ] Browser opens http://127.0.0.1:7861 (port 7861)
- [ ] All 5 tabs working (Chat, Search, FAQ, WordPress Features, Statistics)
- [ ] Chat responds with website integration
- [ ] WordPress Features tab explains bubble chat
- [ ] Search returns relevant results from fixed dataset

**🎉 Selamat! Interface Gradio chatbot Version 2 siap digunakan untuk testing!**

**🌐 Website: https://sultra.bpk.go.id/ujdih-perwakilan/**
