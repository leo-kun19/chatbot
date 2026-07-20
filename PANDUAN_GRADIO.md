# Panduan Instalasi Gradio Chatbot UJDIH BPK Sultra

## 📋 Overview
Interface testing Gradio untuk chatbot UJDIH BPK Sultra dengan dataset 1.200+ FAQ. Interface ini memungkinkan testing chatbot sebelum implementasi di WordPress.

## 🎯 Fitur Interface Gradio

### 💬 **Chat Testing Tab**
- **Percakapan Real-time**: Chat interface dengan debug information
- **Contoh Pertanyaan**: Pre-loaded examples untuk testing
- **Debug Panel**: Menampilkan scoring algorithm dan keyword matching
- **History Chat**: Menyimpan riwayat percakapan

### 🔍 **Search Demo Tab**
- **Keyword Search**: Pencarian langsung dalam database FAQ
- **Scoring Display**: Menampilkan relevance score setiap hasil
- **Multiple Results**: Hingga 5 hasil teratas per pencarian

### 📚 **FAQ Browser Tab**
- **Random Suggestions**: Generate contoh FAQ secara random
- **Sample Questions**: 10 pertanyaan acak untuk testing

### 📊 **Statistics Tab**
- **Dataset Info**: Total entries, unique questions
- **NLP Features**: Detail algoritma yang digunakan
- **Source Information**: Informasi sumber dataset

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
python -m venv chatbot_env
chatbot_env\Scripts\activate

# macOS/Linux
python3 -m venv chatbot_env
source chatbot_env/bin/activate
```

### **Langkah 2: Install Dependencies**

#### A. Install via pip
```bash
pip install gradio pandas
```

#### B. Install dari requirements.txt (jika ada)
```bash
pip install -r requirements.txt
```

#### C. Verifikasi Instalasi
```bash
python -c "import gradio, pandas; print('✅ Dependencies installed successfully')"
```

### **Langkah 3: Persiapan File**

#### A. File yang Dibutuhkan
```
📁 Project Folder/
├── gradio_chatbot.py        # Main application
├── faq_ujdih_bpk_sultra.csv # Dataset FAQ (WAJIB)
└── requirements.txt         # Dependencies list
```

#### B. Download/Copy Files
1. **gradio_chatbot.py** - File aplikasi utama
2. **faq_ujdih_bpk_sultra.csv** - Dataset FAQ (1200+ entries)

#### C. Verifikasi File CSV
```bash
# Cek apakah file CSV ada dan readable
python -c "import pandas as pd; df = pd.read_csv('faq_ujdih_bpk_sultra.csv'); print(f'✅ CSV loaded: {len(df)} rows')"
```

### **Langkah 4: Menjalankan Aplikasi**

#### A. Run via Command Line
```bash
# Pastikan di directory yang sama dengan file
cd /path/to/chatbot/folder

# Jalankan aplikasi
python gradio_chatbot.py
```

#### B. Run via Python Script
```bash
# Alternatif command
python -m gradio_chatbot
```

#### C. Expected Output
```
✅ Loaded 1200+ FAQ entries
🚀 Starting Chatbot UJDIH BPK Sultra - Gradio Interface
📁 Make sure 'faq_ujdih_bpk_sultra.csv' is in the same directory
Running on local URL:  http://127.0.0.1:7860
Running on public URL: https://xxxxxxxxx.gradio.live
```

### **Langkah 5: Akses Interface**

#### A. Local Access
- **URL**: http://127.0.0.1:7860
- **Browser**: Chrome, Firefox, Safari, Edge (recommended)

#### B. Public Access (Gradio Share)
- **URL**: https://xxxxxxxxx.gradio.live (auto-generated)
- **Share Link**: Dapat dibagikan untuk testing eksternal
- **Lifetime**: Link berlaku selama aplikasi berjalan

## 🧪 Cara Testing

### **1. Basic Chat Testing**
```
Tab: 💬 Chat Testing
1. Ketik pertanyaan: "Apa itu JDIH?"
2. Perhatikan response di chat bubble
3. Cek debug info di panel kanan
4. Test dengan pertanyaan lain
```

### **2. Search Functionality**
```
Tab: 🔍 Search Demo
1. Masukkan keyword: "peraturan"
2. Klik "Cari"
3. Lihat hasil dengan scoring
4. Test keyword lain: "BPK", "dokumen"
```

### **3. FAQ Browser**
```
Tab: 📚 FAQ Browser
1. Klik "🎲 Ambil Contoh FAQ Random"
2. Lihat 10 pertanyaan sample
3. Copy pertanyaan ke Chat Testing
4. Test relevansi jawaban
```

### **4. Statistics Review**
```
Tab: 📊 Statistics
1. Review total FAQ entries
2. Cek unique questions count
3. Pahami NLP features yang digunakan
```

## 🔧 Troubleshooting

### **❌ Error: File CSV Not Found**
```bash
FileNotFoundError: faq_ujdih_bpk_sultra.csv
```
**Solusi:**
- Pastikan file CSV ada di directory yang sama
- Check nama file (case-sensitive)
- Verifikasi path dengan `ls` atau `dir`

### **❌ Error: Module Not Found**
```bash
ModuleNotFoundError: No module named 'gradio'
```
**Solusi:**
```bash
pip install gradio pandas
# atau
pip install -r requirements.txt
```

### **❌ Error: Permission Denied**
```bash
PermissionError: [Errno 13] Permission denied
```
**Solusi:**
- Run as administrator (Windows)
- Check file permissions: `chmod 644 *.csv`
- Use virtual environment

### **❌ Error: Port Already in Use**
```bash
OSError: [Errno 98] Address already in use
```
**Solusi:**
- Kill existing process: `pkill -f gradio`
- Use different port: Edit port number in code
- Restart terminal/command prompt

### **❌ Browser Tidak Buka Otomatis**
**Solusi:**
- Buka manual: http://127.0.0.1:7860
- Disable firewall sementara
- Check browser default settings

## ⚙️ Kustomisasi

### **Ubah Port**
```python
# Di file gradio_chatbot.py
demo.launch(
    server_name="127.0.0.1",
    server_port=8080,  # Ganti dari 7860 ke 8080
    share=True,
    show_error=True,
    inbrowser=True
)
```

### **Disable Public Share**
```python
demo.launch(
    server_name="127.0.0.1",
    server_port=7860,
    share=False,  # Ubah dari True ke False
    show_error=True,
    inbrowser=True
)
```

### **Ubah Theme**
```python
with gr.Blocks(
    title="Chatbot UJDIH BPK Sultra",
    theme=gr.themes.Monochrome(),  # Ganti theme
    css="""..."""
) as demo:
```

## 📊 Performance Tips

### **Optimasi Loading**
- Pastikan CSV file tidak terlalu besar (max 50MB)
- Use SSD untuk storage yang lebih cepat
- Close aplikasi lain untuk free up RAM

### **Memory Usage**
- Expected RAM usage: ~200-500MB
- Monitor dengan Task Manager (Windows) atau Activity Monitor (Mac)

### **Network**
- Local testing: Tidak butuh internet
- Public share: Butuh koneksi internet stabil

## 🚀 Production Deployment

### **Local Server**
```bash
# Run di background (Linux/Mac)
nohup python gradio_chatbot.py &

# Run sebagai service (Windows)
# Gunakan Windows Service Wrapper atau Task Scheduler
```

### **Cloud Deployment**
- **Heroku**: Support Python apps
- **Railway**: Simple deployment
- **Google Colab**: Free testing environment
- **AWS/Azure**: Production-grade hosting

## 📞 Support & Bantuan

### **Jika Ada Masalah:**
1. **Check Console Output**: Lihat error message di terminal
2. **Verify Files**: Pastikan semua file ada dan readable
3. **Test Dependencies**: `pip list | grep gradio`
4. **Restart**: Close dan restart aplikasi
5. **Check Logs**: Review debug output di interface

### **Resources:**
- **Gradio Docs**: https://gradio.app/docs
- **Pandas Docs**: https://pandas.pydata.org/docs
- **Python CSV**: https://docs.python.org/3/library/csv.html

---

## ✅ Checklist Instalasi

- [ ] Python 3.8+ installed
- [ ] Dependencies installed (`pip install gradio pandas`)
- [ ] File `gradio_chatbot.py` downloaded
- [ ] File `faq_ujdih_bpk_sultra.csv` downloaded
- [ ] Both files in same directory
- [ ] Command `python gradio_chatbot.py` runs successfully
- [ ] Browser opens http://127.0.0.1:7860
- [ ] All 4 tabs working (Chat, Search, FAQ, Statistics)
- [ ] Chat responds to test questions
- [ ] Search returns relevant results

**Selamat! Interface Gradio chatbot siap digunakan untuk testing! 🎉**
