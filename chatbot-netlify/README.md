# UJDIH BPK Sultra Chatbot - Netlify Hosting

## 📋 Overview
Chatbot UJDIH BPK Perwakilan Sulawesi Tenggara yang dapat di-host di Netlify dan di-embed ke WordPress via iframe.

## 🚀 Quick Deploy to Netlify

### Metode 1: Manual Upload
1. **Persiapkan Files:**
   - `index.html` (rename dari `wordpress-homepage-with-chatbot.html`)
   - `faq_ujdih_bpk_sultra_fix.csv`
   - `netlify.toml`

2. **Deploy ke Netlify:**
   - Login ke [netlify.com](https://netlify.com)
   - Drag & drop folder ke dashboard Netlify
   - Atau upload manual files

3. **Konfigurasi:**
   - Site name: `ujdih-chatbot-sultra` (atau nama lain)
   - Domain akan menjadi: `https://ujdih-chatbot-sultra.netlify.app/`

### Metode 2: Git Repository (Recommended)
1. **Push ke GitHub:**
   ```bash
   git init
   git add .
   git commit -m "Initial chatbot deployment"
   git remote add origin [your-repo-url]
   git push -u origin main
   ```

2. **Connect ke Netlify:**
   - New site from Git
   - Choose GitHub repository
   - Build settings: Leave empty (static site)
   - Deploy!

## 🎯 Embed ke WordPress

### Step 1: Update Iframe URL
Di file `iframe-embed-wordpress.html`, update URL:
```html
<iframe 
    src="https://YOUR-NETLIFY-DOMAIN.netlify.app/"
    ...>
</iframe>
```

### Step 2: Embed ke WordPress
1. Copy seluruh kode dari `iframe-embed-wordpress.html`
2. Masuk WordPress Admin → Pages/Posts
3. Edit halaman yang diinginkan
4. Switch ke mode **Text/HTML** (bukan Visual)
5. Paste kode
6. Update/Publish

## 📁 File Structure
```
chatbot-netlify/
├── index.html                    # Chatbot main page
├── faq_ujdih_bpk_sultra_fix.csv  # FAQ database (1200+ entries)
├── netlify.toml                  # Netlify configuration
├── iframe-embed-wordpress.html   # WordPress embed code
└── README.md                     # This file
```

## ⚙️ Configuration

### Environment Variables (Optional)
Tidak diperlukan untuk versi dasar ini.

### Custom Domain (Optional)
1. Domain settings di Netlify
2. Add custom domain
3. Update iframe URL di WordPress

## 🛠️ Customization

### Mengubah Posisi Chatbot
Di `iframe-embed-wordpress.html`:
```css
/* Kiri */
.ujdih-iframe-chatbot {
    left: 20px;
}

/* Kanan */
.ujdih-iframe-chatbot {
    right: 20px;
    left: auto;
}
```

### Mengubah Ukuran
```css
.ujdih-iframe-chatbot {
    width: 400px;    /* Lebar */
    height: 600px;   /* Tinggi */
}
```

### Update FAQ Data
1. Edit file `faq_ujdih_bpk_sultra_fix.csv`
2. Upload ke Netlify (auto-deploy)
3. FAQ update otomatis tanpa edit WordPress

## 🔧 Testing

### Local Testing
1. Install Python: `python -m http.server 8000`
2. Atau Live Server di VS Code
3. Test CORS dan CSV loading

### Production Testing
1. Test iframe loading
2. Test responsiveness
3. Test FAQ functionality
4. Test contact responses

## 📊 Features

### ✅ Implemented
- [x] 1200+ FAQ entries
- [x] Smart keyword search
- [x] Contact information
- [x] Greeting detection
- [x] Thank you responses
- [x] Related questions
- [x] Mobile responsive
- [x] Iframe embedding
- [x] CSV data loading
- [x] Error handling

### 🚧 Potential Enhancements
- [ ] Analytics tracking
- [ ] Admin panel
- [ ] Multi-language support
- [ ] Voice input
- [ ] Export chat history
- [ ] Theme customization

## 🆘 Troubleshooting

### Chatbot tidak muncul
1. Check iframe URL
2. Check console errors
3. Verify Netlify deployment
4. Check CORS settings

### FAQ tidak dimuat
1. Verify CSV file exists
2. Check file permissions
3. Check network requests
4. Verify CSV format

### Mobile issues
1. Test viewport settings
2. Check responsive CSS
3. Test touch interactions

## 📞 Support

- **Website**: https://sultra.bpk.go.id/ujdih-perwakilan/
- **WhatsApp**: +62 811 4151 106
- **Email**: ppid-sultra@bpk.go.id

## 📄 License

Internal use only - BPK Perwakilan Sulawesi Tenggara

---

**Last Updated**: July 2025
**Version**: 2.0 (Netlify + Iframe)
