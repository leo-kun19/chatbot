@echo off
echo ========================================
echo   Push Chatbot UJDIH BPK Sultra to GitHub
echo ========================================
echo.

echo Langkah 1: Buat repository di GitHub
echo 1. Buka https://github.com/new
echo 2. Repository name: chatbot-ujdih-bpk-sultra
echo 3. Description: WordPress Chatbot untuk UJDIH BPK Perwakilan Sulawesi Tenggara
echo 4. Set sebagai Public repository
echo 5. JANGAN centang "Add a README file" (karena sudah ada)
echo 6. Klik "Create repository"
echo.

echo Langkah 2: Copy dan jalankan command berikut:
echo.
echo git branch -M main
echo git remote add origin https://github.com/USERNAME/chatbot-ujdih-bpk-sultra.git
echo git push -u origin main
echo.

echo Ganti USERNAME dengan username GitHub Anda!
echo.

echo Tekan any key untuk melanjutkan ke GitHub...
pause >nul

start https://github.com/new

echo.
echo Setelah membuat repository di GitHub, jalankan:
echo git remote add origin https://github.com/YOUR_USERNAME/chatbot-ujdih-bpk-sultra.git
echo git branch -M main  
echo git push -u origin main
echo.
pause
