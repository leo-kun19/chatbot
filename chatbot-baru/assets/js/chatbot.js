// WP Chatbot UJDIH BPK Sultra JavaScript (Version 2)

jQuery(document).ready(function($) {
    let isOpen = false;
    let isMinimized = false;
    
    // Toggle chatbot
    $('#wp-chatbot-toggle').on('click', function() {
        if (isOpen) {
            closeChatbot();
        } else {
            openChatbot();
        }
    });
    
    // Minimize chatbot
    $('#wp-chatbot-minimize').on('click', function() {
        if (isMinimized) {
            $('#wp-chatbot-messages, .wp-chatbot-input-container, .wp-chatbot-footer').show();
            $('#wp-chatbot-container').css('height', '500px');
            $(this).text('−');
            isMinimized = false;
        } else {
            $('#wp-chatbot-messages, .wp-chatbot-input-container, .wp-chatbot-footer').hide();
            $('#wp-chatbot-container').css('height', '60px');
            $(this).text('□');
            isMinimized = true;
        }
    });
    
    // Close chatbot
    $('#wp-chatbot-close').on('click', function() {
        closeChatbot();
    });
    
    // Send message (widget)
    $('#wp-chatbot-send').on('click', function() {
        sendMessage($('#wp-chatbot-input'), $('#wp-chatbot-messages'));
    });
    
    $('#wp-chatbot-input').on('keypress', function(e) {
        if (e.which === 13) {
            sendMessage($(this), $('#wp-chatbot-messages'));
        }
    });
    
    // Send message (inline)
    $(document).on('click', '#wp-chatbot-inline-send', function() {
        sendMessage($('#wp-chatbot-inline-input'), $('#wp-chatbot-inline-messages'));
    });
    
    $(document).on('keypress', '#wp-chatbot-inline-input', function(e) {
        if (e.which === 13) {
            sendMessage($(this), $('#wp-chatbot-inline-messages'));
        }
    });
    
    function openChatbot() {
        $('#wp-chatbot-container').slideDown(300);
        isOpen = true;
        
        // Focus on input
        setTimeout(function() {
            $('#wp-chatbot-input').focus();
        }, 350);
    }
    
    function closeChatbot() {
        $('#wp-chatbot-container').slideUp(300);
        isOpen = false;
        isMinimized = false;
        
        // Reset minimize button
        $('#wp-chatbot-minimize').text('−');
    }
    
    function sendMessage($input, $messagesContainer) {
        const message = $input.val().trim();
        
        if (message === '') return;
        
        // Add user message
        appendMessage($messagesContainer, message, 'user');
        $input.val('');
        
        // Show typing indicator
        showTypingIndicator($messagesContainer);
        
        // Send AJAX request
        $.ajax({
            url: chatbot_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'chatbot_message',
                message: message,
                nonce: chatbot_ajax.nonce
            },
            success: function(response) {
                hideTypingIndicator($messagesContainer);
                
                if (response.success) {
                    appendMessage($messagesContainer, response.data.response, 'bot');
                    
                    // Add website link if not already present
                    if (response.data.response.indexOf('sultra.bpk.go.id') === -1) {
                        setTimeout(function() {
                            appendMessage($messagesContainer, 
                                '🌐 Untuk informasi lebih lengkap, kunjungi: https://sultra.bpk.go.id/ujdih-perwakilan/', 
                                'bot'
                            );
                        }, 1000);
                    }
                } else {
                    appendMessage($messagesContainer, 'Maaf, terjadi kesalahan. Silakan coba lagi.', 'bot');
                }
            },
            error: function() {
                hideTypingIndicator($messagesContainer);
                appendMessage($messagesContainer, 'Koneksi bermasalah. Silakan coba lagi atau hubungi: WhatsApp +62 811 4151 106', 'bot');
            }
        });
    }
    
    function appendMessage($container, message, type) {
        const messageHtml = `
            <div class="wp-chatbot-message ${type}">
                <div class="wp-chatbot-message-content">
                    ${escapeHtml(message).replace(/\n/g, '<br>')}
                </div>
            </div>
        `;
        
        $container.append(messageHtml);
        scrollToBottom($container);
    }
    
    function showTypingIndicator($container) {
        const typingHtml = `
            <div class="wp-chatbot-message bot wp-chatbot-typing-indicator">
                <div class="wp-chatbot-typing">
                    <div class="wp-chatbot-typing-dot"></div>
                    <div class="wp-chatbot-typing-dot"></div>
                    <div class="wp-chatbot-typing-dot"></div>
                </div>
            </div>
        `;
        
        $container.append(typingHtml);
        scrollToBottom($container);
    }
    
    function hideTypingIndicator($container) {
        $container.find('.wp-chatbot-typing-indicator').remove();
    }
    
    function scrollToBottom($container) {
        $container.animate({
            scrollTop: $container[0].scrollHeight
        }, 300);
    }
    
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        
        return text.replace(/[&<>"']/g, function(m) {
            return map[m];
        });
    }
    
    // Handle clicks outside chatbot to close it
    $(document).on('click', function(e) {
        if (isOpen && !$(e.target).closest('#wp-chatbot-widget').length) {
            // Don't close if clicking on links or interactive elements
            if (!$(e.target).is('a, button, input, textarea, select')) {
                // Optional: Auto-close when clicking outside
                // closeChatbot();
            }
        }
    });
    
    // Prevent chatbot from closing when clicking inside it
    $('#wp-chatbot-widget').on('click', function(e) {
        e.stopPropagation();
    });
    
    // Auto-scroll to bottom when new messages arrive
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                const $container = $(mutation.target);
                if ($container.hasClass('wp-chatbot-messages')) {
                    scrollToBottom($container);
                }
            }
        });
    });
    
    // Observe both widget and inline message containers
    $('.wp-chatbot-messages').each(function() {
        observer.observe(this, {
            childList: true,
            subtree: true
        });
    });
    
    // Add pulse animation to toggle button every 30 seconds
    setInterval(function() {
        if (!isOpen) {
            $('#wp-chatbot-toggle').addClass('pulse-extra');
            setTimeout(function() {
                $('#wp-chatbot-toggle').removeClass('pulse-extra');
            }, 2000);
        }
    }, 30000);
    
    // Enhanced accessibility
    $('#wp-chatbot-toggle').attr({
        'role': 'button',
        'aria-label': 'Buka chatbot UJDIH BPK Sultra',
        'tabindex': '0'
    });
    
    $('#wp-chatbot-input, #wp-chatbot-inline-input').attr({
        'aria-label': 'Ketik pertanyaan Anda',
        'role': 'textbox'
    });
    
    $('#wp-chatbot-send, #wp-chatbot-inline-send').attr({
        'aria-label': 'Kirim pesan',
        'role': 'button'
    });
    
    // Keyboard navigation
    $('#wp-chatbot-toggle').on('keydown', function(e) {
        if (e.which === 13 || e.which === 32) { // Enter or Space
            e.preventDefault();
            $(this).click();
        }
    });
    
    // Add extra CSS class for enhanced pulse animation
    const extraPulseCSS = `
        <style>
        .wp-chatbot-toggle.pulse-extra {
            animation: pulse-extra 1s ease-in-out 3;
        }
        
        @keyframes pulse-extra {
            0%, 100% { 
                transform: scale(1); 
                box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            }
            50% { 
                transform: scale(1.15); 
                box-shadow: 0 6px 30px rgba(102, 126, 234, 0.4);
            }
        }
        </style>
    `;
    
    $('head').append(extraPulseCSS);
    
    // Console log for debugging
    console.log('🤖 Chatbot UJDIH BPK Sultra (Version 2) - Loaded successfully');
    console.log('🌐 Website: https://sultra.bpk.go.id/ujdih-perwakilan/');
    console.log('📞 Contact: WhatsApp +62 811 4151 106');
});
