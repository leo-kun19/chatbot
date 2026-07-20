# 🌐 SOLUSI HOSTING EKSTERNAL CHATBOT UJDIH

## 📋 Situasi
Website **sultra.bpk.go.id** menggunakan WordPress.com atau memiliki pembatasan plugin, sehingga tidak bisa install plugin chatbot secara langsung.

## 🎯 Solusi Alternatif

### **Option 1: HTML Embed (Recommended)**
Upload file `chatbot-embed.html` ke server/hosting terpisah, lalu embed dengan iframe atau JavaScript.

#### Langkah Implementasi:
1. **Upload File**: Upload `chatbot-embed.html` ke hosting (GitHub Pages, Netlify, dll)
2. **Get URL**: Dapatkan URL public, misal: `https://yoursite.com/chatbot-embed.html`
3. **Embed di WordPress**: Tambahkan kode ini di halaman WordPress:

```html
<!-- Embed Chatbot UJDIH -->
<script>
(function() {
    const script = document.createElement('script');
    script.src = 'https://yoursite.com/chatbot-embed.html';
    document.head.appendChild(script);
})();
</script>
```

### **Option 2: Iframe Integration**
```html
<iframe 
    src="https://yoursite.com/chatbot-embed.html" 
    style="position: fixed; bottom: 20px; right: 20px; width: 350px; height: 500px; border: none; z-index: 9999;"
    frameborder="0">
</iframe>
```

### **Option 3: Widget Code Injection**
Jika bisa akses ke footer/header WordPress, tambahkan kode widget chatbot langsung.

## 🚀 Hosting Gratis Options

### **GitHub Pages** (Recommended)
1. Buat repository GitHub baru
2. Upload `chatbot-embed.html`
3. Enable GitHub Pages di settings
4. Dapatkan URL: `https://username.github.io/repo-name/chatbot-embed.html`

### **Netlify**
1. Drag & drop folder ke Netlify.com
2. Deploy otomatis
3. Dapatkan URL custom

### **Vercel**
1. Import dari GitHub
2. Deploy otomatis
3. Custom domain tersedia

## 🔧 Customization

### Update FAQ Data
Edit bagian `ujdihFaqData` di file HTML:
```javascript
const ujdihFaqData = [
    {
        id: 1,
        question: "Pertanyaan baru",
        answer: "Jawaban lengkap..."
    }
    // Add 1200 FAQ entries here
];
```

### Styling Customization
Edit CSS variables:
```css
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
    --chat-width: 350px;
    --chat-height: 500px;
}
```

## 📞 Contact & Support
- **WhatsApp**: +62 811 4151 106
- **Email**: ppid-sultra@bpk.go.id
- **Website**: https://sultra.bpk.go.id/ujdih-perwakilan/

## ✅ Implementation Steps
1. [ ] Test `chatbot-embed.html` locally
2. [ ] Upload to hosting service
3. [ ] Get public URL
4. [ ] Test chatbot functionality
5. [ ] Embed di website WordPress
6. [ ] Verify responsive design
7. [ ] Add 1200 FAQ data
8. [ ] Final testing

**🎉 Chatbot siap digunakan tanpa perlu akses plugin WordPress!**
