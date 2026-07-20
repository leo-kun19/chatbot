jQuery(document).ready(function($) {
    
    class WPChatbot {
        constructor() {
            this.isMinimized = true;
            this.init();
        }
        
        init() {
            this.bindEvents();
            this.addWelcomeMessage();
        }
        
        bindEvents() {
            // Toggle chatbot widget
            $(document).on('click', '.wp-chatbot-toggle, .wp-chatbot-header', (e) => {
                if (!$(e.target).hasClass('wp-chatbot-toggle')) {
                    this.toggleWidget();
                }
            });
            
            // Send message on form submit
            $(document).on('submit', '.wp-chatbot-input-form', (e) => {
                e.preventDefault();
                this.sendMessage();
            });
            
            // Send message on Enter key
            $(document).on('keypress', '.wp-chatbot-input', (e) => {
                if (e.which === 13 && !e.shiftKey) {
                    e.preventDefault();
                    this.sendMessage();
                }
            });
            
            // Handle suggestion button clicks
            $(document).on('click', '.wp-chatbot-suggestion-btn', (e) => {
                const question = $(e.target).data('question');
                $('.wp-chatbot-input').val(question);
                $('.wp-chatbot-suggestions').remove();
                this.sendMessage();
            });
        }
        
        toggleWidget() {
            const widget = $('.wp-chatbot-widget');
            const toggle = $('.wp-chatbot-toggle');
            
            if (this.isMinimized) {
                widget.removeClass('minimized');
                toggle.html('−');
                this.isMinimized = false;
            } else {
                widget.addClass('minimized');
                toggle.html('+');
                this.isMinimized = true;
            }
        }
        
        addWelcomeMessage() {
            setTimeout(() => {
                this.addMessage('Halo! Selamat datang di layanan informasi UJDIH BPK Perwakilan Sulawesi Tenggara. Ada yang bisa saya bantu?', 'bot');
                this.showSuggestions();
            }, 1000);
        }
        
        sendMessage() {
            const input = $('.wp-chatbot-input');
            const message = input.val().trim();
            
            if (!message) return;
            
            // Remove any existing suggestions
            $('.wp-chatbot-suggestions').remove();
            
            // Add user message to chat
            this.addMessage(message, 'user');
            input.val('');
            
            // Show typing indicator
            this.showTyping();
            
            // Send AJAX request
            $.ajax({
                url: wp_chatbot_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'chatbot_message',
                    message: message,
                    nonce: wp_chatbot_ajax.nonce
                },
                success: (response) => {
                    this.hideTyping();
                    if (response.success) {
                        setTimeout(() => {
                            this.addMessage(response.data.message, 'bot');
                        }, 500);
                    } else {
                        this.addMessage('Maaf, terjadi kesalahan. Silakan coba lagi.', 'bot');
                    }
                },
                error: () => {
                    this.hideTyping();
                    this.addMessage('Maaf, tidak dapat terhubung ke server.', 'bot');
                }
            });
        }
        
        addMessage(message, sender) {
            const messagesContainer = $('.wp-chatbot-messages');
            const messageHTML = `
                <div class="wp-chatbot-message ${sender}">
                    <div class="wp-chatbot-message-content">
                        ${this.escapeHtml(message)}
                    </div>
                </div>
            `;
            
            messagesContainer.append(messageHTML);
            this.scrollToBottom();
        }
        
        showTyping() {
            const messagesContainer = $('.wp-chatbot-messages');
            const typingHTML = `
                <div class="wp-chatbot-message bot wp-chatbot-typing-indicator">
                    <div class="wp-chatbot-message-content">
                        <div class="wp-chatbot-typing">
                            <div class="wp-chatbot-typing-dot"></div>
                            <div class="wp-chatbot-typing-dot"></div>
                            <div class="wp-chatbot-typing-dot"></div>
                        </div>
                    </div>
                </div>
            `;
            
            messagesContainer.append(typingHTML);
            this.scrollToBottom();
            
            // Disable send button
            $('.wp-chatbot-send').prop('disabled', true);
        }
        
        hideTyping() {
            $('.wp-chatbot-typing-indicator').remove();
            $('.wp-chatbot-send').prop('disabled', false);
        }
        
        scrollToBottom() {
            const messagesContainer = $('.wp-chatbot-messages');
            messagesContainer.scrollTop(messagesContainer[0].scrollHeight);
        }
        
        escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, (m) => map[m]);
        }
        
        showSuggestions() {
            $.ajax({
                url: wp_chatbot_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'chatbot_suggestions',
                    nonce: wp_chatbot_ajax.nonce
                },
                success: (response) => {
                    if (response.success && response.data.suggestions) {
                        this.addSuggestionButtons(response.data.suggestions);
                    }
                }
            });
        }
        
        addSuggestionButtons(suggestions) {
            const messagesContainer = $('.wp-chatbot-messages');
            let buttonsHTML = '<div class="wp-chatbot-suggestions"><p style="margin-bottom: 10px; font-size: 13px; color: #666;">Atau pilih pertanyaan berikut:</p>';
            
            suggestions.forEach((suggestion, index) => {
                if (index < 3) { // Limit to 3 suggestions
                    buttonsHTML += `<button class="wp-chatbot-suggestion-btn" data-question="${this.escapeHtml(suggestion.question)}">${this.escapeHtml(suggestion.question)}</button>`;
                }
            });
            
            buttonsHTML += '</div>';
            messagesContainer.append(buttonsHTML);
            this.scrollToBottom();
        }
    }
    
    // Initialize chatbot
    new WPChatbot();
});
