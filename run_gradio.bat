@echo off
echo ================================
echo   Chatbot UJDIH BPK Sultra
echo   Gradio Testing Interface
echo ================================
echo.

echo Checking Python installation...
python --version
if %errorlevel% neq 0 (
    echo ERROR: Python not found. Please install Python first.
    pause
    exit /b 1
)

echo.
echo Installing dependencies...
pip install -r requirements.txt

echo.
echo Starting Gradio interface...
echo Open your browser at: http://127.0.0.1:7860
echo.
echo Press Ctrl+C to stop the server
echo.

python gradio_chatbot.py

pause
