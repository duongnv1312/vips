<link rel="stylesheet" href="https://www.gstatic.com/dialogflow-console/fast/df-messenger/prod/v1/themes/df-messenger-default.css">
<script src="https://www.gstatic.com/dialogflow-console/fast/df-messenger/prod/v1/df-messenger.js"></script>

<df-messenger
  project-id="bh-agent-f9bv"
  agent-id="d77f43ba-563a-4442-97ae-fb0fdacccba9"
  language-code="vi"
  max-query-length="-1">
  <df-messenger-chat-bubble
    chat-title="Trợ lý ảo VIPS">
  </df-messenger-chat-bubble>
</df-messenger>


<style>
  df-messenger {
    z-index: 999;
    position: fixed;
    --df-messenger-font-color: #000;
    --df-messenger-font-family: Google Sans;
    --df-messenger-chat-background: #f3f6fc;
    --df-messenger-message-user-background: #d3e3fd;
    --df-messenger-message-bot-background: #fff;
    --df-messenger-chat-padding: 5px;
    --df-messenger-input-padding: 5px;
    --df-messenger-titlebar-padding:  5px 10px 5px;
    /* --df-messenger-input-box-padding: 10px; */
    --df-messenger-input-box-border-radius: 15px;
    --df-messenger-chat-bubble-icon-color: #782113;
    --df-messenger-input-gutter: 0;
    bottom: 16px;
    right: 16px;
  }
</style>

    <div id="vips-chatbot-container" class="vips-chatbot">
        <!-- Chat Icon (initially visible) -->
        <div id="chatIcon" class="chat-icon">
        <div class="chat-icon-content">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 1C7.55 1 4 4.55 4 9V15C4 16.66 5.34 18 7 18H8V11H6V9C6 5.66 8.66 3 12 3S18 5.66 18 9V11H16V18H17C18.66 18 20 16.66 20 15V9C20 4.55 16.45 1 12 1Z" fill="currentColor"/>
                <path d="M7 12H9V17H7C6.45 17 6 16.55 6 16V13C6 12.45 6.45 12 7 12Z" fill="currentColor"/>
                <path d="M15 12H17C17.55 12 18 12.45 18 13V16C18 16.55 17.55 17 17 17H15V12Z" fill="currentColor"/>
                <path d="M9 20H15V22H9V20Z" fill="currentColor"/>
            </svg>
            <span class="chat-icon-text">Nhận tư vấn miễn phí</span>
        </div>
    </div>
    <!-- User Information Form -->
    <div id="chatbotForm" class="form-container" style="display: none;">
        <div class="form-card">
            <button id="closeInfoBtn" class="close-info-btn" aria-label="Đóng thông tin">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <!-- Language selector moved to top of popup -->
            <div class="lang-selector-top" role="radiogroup" aria-label="Chọn ngôn ngữ">
                <button type="button" class="flag-btn" data-lang="vi" aria-pressed="false" title="Tiếng Việt">
                    <svg width="24" height="16" viewBox="0 0 24 16" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect width="24" height="16" fill="#DA251D"/>
                        <polygon points="12,2 13.3,7.1 18.6,7.1 14.4,9.9 15.7,15 12,11.8 8.3,15 9.6,9.9 5.4,7.1 10.7,7.1" fill="#FFD700"/>
                    </svg>
                </button>
                <button type="button" class="flag-btn" data-lang="en" aria-pressed="false" title="English">
                    <svg width="24" height="16" viewBox="0 0 24 16" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect width="24" height="16" fill="#012169"/>
                        <g fill="#fff">
                            <rect x="10.2" width="3.6" height="16"/>
                            <rect y="6.2" width="24" height="3.6"/>
                        </g>
                        <g fill="#C8102E">
                            <rect x="11.5" width="1" height="16"/>
                            <rect y="7.3" width="24" height="1"/>
                        </g>
                    </svg>
                </button>
            </div>
            <p id="formTitle">Thông tin cá nhân</p>
            <p id="formDescription">Vui lòng cung cấp thông tin để bắt đầu trò chuyện với trợ lý ảo VIPS</p>
            
            <form id="contactForm">
                <div class="form-group">
                    <label for="userName" id="nameLabel">Họ và tên *</label>
                    <input type="text" id="userName" name="userName" required>
                </div>
                
                <div class="form-group">
                    <label for="userPhone" id="phoneLabel">Số điện thoại *</label>
                    <input type="tel" id="userPhone" name="userPhone" required>
                </div>
                
                <div class="form-group">
                    <label for="userEmail" id="emailLabel">Email *</label>
                    <input type="email" id="userEmail" name="userEmail" required>
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" id="agreeTerms" name="agreeTerms" required>
                    <label for="agreeTerms" id="termsLabel">
                        Tôi đồng ý với 
                        <a href="#" onclick="showDisclaimer()" target="_blank" id="disclaimerLink">Điều khoản sử dụng</a> 
                        và 
                        <a href="#" onclick="showPrivacy()" target="_blank" id="privacyLink">Chính sách bảo mật</a> *
                    </label>
                </div>
                
                <button type="submit" class="submit-btn" id="submitBtn">Bắt đầu trò chuyện</button>
                <button type="button" class="skip-btn" id="skipBtn" onclick="skipForm()">Bỏ qua</button>
            </form>
        </div>
    </div>


    <!-- Welcome message overlay -->
    <div id="welcomeMessage" class="welcome-message" style="display: none;">
        <div class="welcome-content">
            <p class="welcome-content-title" >Chào mừng!</p>
            <p id="welcomeText"></p>
            <button onclick="closeWelcome()" class="close-welcome">Bắt đầu trò chuyện</button>
        </div>
    </div>

    <style>

.vips-chatbot {
        /* CSS Reset for chatbot container */
        all: initial;
        font-family: 'Google Sans', Arial, sans-serif !important;
        line-height: 1.4 !important;
        color: #202124 !important;
        box-sizing: border-box !important;
    }
    
    .vips-chatbot *,
    .vips-chatbot *::before,
    .vips-chatbot *::after {
        box-sizing: border-box !important;
    }

    /* Dialogflow Messenger Styles */
    .vips-chatbot df-messenger {
        z-index: 999;
        position: fixed;
        --df-messenger-font-color: #000;
        --df-messenger-font-family: Google Sans;
        --df-messenger-chat-background: #f3f6fc;
        --df-messenger-message-user-background: #d3e3fd;
        --df-messenger-message-bot-background: #fff;
        --df-messenger-chat-padding: 5px;
        --df-messenger-input-padding: 5px;
        --df-messenger-titlebar-padding:  5px 10px 5px;
        /* --df-messenger-input-box-padding: 10px; */
        --df-messenger-input-box-border-radius: 15px;
        --df-messenger-chat-bubble-icon-color: #782113;
        --df-messenger-input-gutter: 0;
        bottom: 16px;
        right: 16px;
    }

    .vips-chatbot .chat-icon {
        position: fixed;
        bottom: 20px;
        right: 16px;
        background: #1a73e8;
        border-radius: 30px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(26, 115, 232, 0.4);
        transition: all 0.3s ease;
        z-index: 1001;
        color: white;
        padding: 8px 16px;
        min-width: 60px;
        height: 48px;
        animation: vips-pulse 2s infinite;
    }

    .vips-chatbot .chat-icon:hover {
        background: #1557b0;
        transform: scale(1.05);
        box-shadow: 0 6px 16px rgba(26, 115, 232, 0.5);
        animation: none;
    }

    .vips-chatbot .chat-icon-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        white-space: nowrap;
    }

    .vips-chatbot .chat-icon svg {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        order: 2; /* Icon ở bên phải */
    }

    .vips-chatbot .chat-icon-text {
        font-size: 14px;
        font-weight: 600;
        font-family: 'Google Sans', Arial, sans-serif;
        text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        order: 1; /* Text ở bên trái */
        margin-right: 8px;
    }

    @keyframes vips-pulse {
        0% {
            box-shadow: 0 4px 12px rgba(26, 115, 232, 0.4);
        }
        50% {
            box-shadow: 0 4px 12px rgba(26, 115, 232, 0.6), 0 0 0 5px rgba(26, 115, 232, 0.1);
        }
        100% {
            box-shadow: 0 4px 12px rgba(26, 115, 232, 0.4);
        }
    }

    /* Hide text on mobile to keep compact */
    @media (max-width: 768px) {
        .vips-chatbot .chat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            padding: 0;
            justify-content: center;
        }
        
        .vips-chatbot .chat-icon-text {
            display: none;
        }
        
        .vips-chatbot .chat-icon-content {
            justify-content: center;
        }
        
        .vips-chatbot .chat-icon svg {
            order: unset; /* Reset order on mobile */
        }
    }

        .form-container {
            position: fixed;
            bottom: 16px;
            right: 16px;
            width: 360px;
            z-index: 1002;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            padding-top: 96px; /* leave ample space for top controls so they don't overlap content */
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            text-align: center;
            max-height: 600px;
            overflow-y: auto;
            position: relative; /* allow absolute positioning for close button */
        }

        /* Language flag selector */
         .lang-selector {
             display: flex;
             gap: 8px;
             align-items: center;
             margin-top: 6px;
         }

         /* Position the moved language selector at the top-right of the form card */
        .lang-selector-top {
            position: absolute;
            top: 8px; /* align with close button vertically */
            left: 12px; /* move language icons to left */
            right: auto;
            display: flex;
            gap: 8px;
            z-index: 80; /* above most elements but below close button */
            background: rgba(255,255,255,0.9);
            padding: 4px;
            border-radius: 8px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        }

        .flag-btn {
            width: 36px;
            height: 24px;
            padding: 2px;
            border: 1px solid #dadce0;
            border-radius: 6px;
            background: white;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        }

        .flag-btn svg { display: block; width: 100%; height: 100%; }

        .flag-btn:hover { box-shadow: 0 2px 6px rgba(0,0,0,0.08); }

        .flag-btn.active, .flag-btn[aria-pressed="true"] {
            border-color: #1a73e8;
            box-shadow: 0 4px 12px rgba(26,115,232,0.15);
        }

        .close-info-btn {
            position: absolute;
            top: 12px;
            right: 12px; /* move close button to top-right */
            left: auto;
            background: transparent;
            border: none;
            cursor: pointer;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: background 0.2s ease;
            color: #5f6368;
            z-index: 100; /* ensure it's above language selector and any content */
        }

        .close-info-btn:hover {
            background: rgba(0,0,0,0.05);
            color: #202124;
        }

        .form-card h2 { margin-top: 0; }

        .form-card #formTitle {
            color: #1a73e8;
            margin-bottom: 8px;
            font-size: 20px;
            font-weight: 500;
        }

        .form-card p {
            color: #5f6368;
            margin-bottom: 20px;
            line-height: 1.4;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #202124;
            font-weight: 500;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dadce0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #dadce0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s ease;
            background: white;
            cursor: pointer;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #1a73e8;
            box-shadow: 0 0 0 2px rgba(26, 115, 232, 0.2);
        }

        #contactForm .checkbox-group {
            margin: 20px 0;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-direction: row;
        }

        .checkbox-group input[type="checkbox"] {
            margin: 0;
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            cursor: pointer;
            vertical-align: middle;
        }

        .checkbox-group label {
            color: #5f6368;
            font-size: 12px;
            line-height: 1.4;
            cursor: pointer;
            flex: 1;
            margin: 0;
        }

        .checkbox-group a {
            color: #1a73e8;
            text-decoration: none;
        }

        .checkbox-group a:hover {
            text-decoration: underline;
        }

        .submit-btn {
            background: #1a73e8;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
            margin-bottom: 8px;
        }

        .submit-btn:hover {
            background: #1557b0;
        }

        .submit-btn:disabled {
            background: #dadce0;
            cursor: not-allowed;
        }

        .skip-btn {
            width: 100%;
            padding: 12px 24px;
            background: transparent;
            color: #5f6368;
            border: 1px solid #dadce0;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .skip-btn:hover {
            background: #f8f9fa;
            border-color: #1a73e8;
            color: #1a73e8;
        }

        df-messenger {
            z-index: 1000;
            position: fixed;
            --df-messenger-font-color: #000;
            --df-messenger-font-family: Google Sans;
            --df-messenger-chat-background: #f3f6fc;
            --df-messenger-message-user-background: #d3e3fd;
            --df-messenger-message-bot-background: #fff;
            bottom: 16px;
            right: 16px;
        }
        
        df-messenger.hidden {
            display: none !important;
        }

        df-messenger.show {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
        }

        df-messenger.force-visible {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
        }

        #chatbot {
            position: fixed;
            bottom: 16px;
            right: 16px;
            z-index: 1000;
        }

        #chatbot.visible {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        
        /* Force chatbot visibility when needed */
        body.chatbot-active df-messenger {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
        
        /* Override any inline styles that might hide the chatbot */
        df-messenger[style*="display: none"] {
            display: block !important;
        }
        
        df-messenger[style*="visibility: hidden"] {
            visibility: visible !important;
        }

        .welcome-message {
            position: fixed;
            bottom: 90px;
            right: 16px;
            width: 300px;
            z-index: 1003;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            animation: slideUp 0.3s ease-out;
        }

        .welcome-content {
            padding: 20px;
            text-align: center;
        }

        .welcome-content .welcome-content-title {
            color: #1a73e8;
            margin: 0 0 10px 0;
            font-size: 18px;
        }

        .welcome-content p {
            color: #5f6368;
            margin: 0 0 15px 0;
            font-size: 14px;
            line-height: 1.4;
        }

        .close-welcome {
            background: #1a73e8;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .close-welcome:hover {
            background: #1557b0;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .custom-bot-message {
            position: fixed;
            bottom: 90px;
            right: 16px;
            width: 320px;
            z-index: 1004;
            animation: slideUp 0.5s ease-out;
        }

        .bot-message-content {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 18px 18px 18px 4px;
            padding: 12px 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .bot-avatar {
            font-size: 24px;
            flex-shrink: 0;
        }

        .bot-text {
            color: #333;
            font-size: 14px;
            line-height: 1.4;
            font-family: 'Google Sans', Arial, sans-serif;
        }

        @media (max-width: 600px) {
            .form-container {
                width: calc(100vw - 32px);
                right: 16px;
            }
            
            .form-card {
                padding: 16px;
                padding-top: 72px; /* keep space for top controls on small screens */
            }
            
            .form-card h2 {
                font-size: 18px;
            }

            /* Make flag buttons smaller on mobile to avoid overlap */
            .flag-btn { width: 28px; height: 18px; }
            .lang-selector-top { top: 6px; right: 8px; padding: 3px; }
            .close-info-btn { top: 6px; left: 8px; }
        }
    </style>

    <script>
        // Translations object
        const translations = {
            vi: {
                clearDataBtn: 'Xóa dữ liệu',
                formTitle: 'Thông tin cá nhân',
                formDescription: 'Vui lòng cung cấp thông tin để bắt đầu trò chuyện với trợ lý ảo VIPS AI',
                nameLabel: 'Họ và tên *',
                phoneLabel: 'Số điện thoại *',
                emailLabel: 'Email *',
                languageLabel: 'Ngôn ngữ / Language *',
                termsLabel: 'Tôi đồng ý với',
                disclaimerLink: 'Điều khoản sử dụng',
                privacyLink: 'Chính sách bảo mật',
                submitBtn: 'Bắt đầu trò chuyện',
                skipBtn: 'Bỏ qua',
                chatTitle: 'Trợ lý ảo VIPS AI',
                validationMessage: 'Vui lòng điền đầy đủ thông tin và đồng ý với điều khoản sử dụng.',
                disclaimerText: 'Điều khoản sử dụng:\n\n1. Thông tin bạn cung cấp sẽ được sử dụng để cải thiện chất lượng dịch vụ.\n2. Chúng tôi cam kết bảo mật thông tin cá nhân của bạn.\n3. Việc sử dụng dịch vụ này có nghĩa bạn đồng ý với các điều khoản.\n',
                privacyText: 'Chính sách bảo mật:\n\n1. Chúng tôi thu thập thông tin cá nhân để cung cấp dịch vụ tốt hơn.\n2. Thông tin của bạn sẽ được mã hóa và bảo mật.\n3. Chúng tôi không chia sẻ thông tin với bên thứ ba mà không có sự đồng ý.',
                clearConfirm: 'Bạn có chắc chắn muốn xóa tất cả dữ liệu đã lưu không?\n\nĐiều này sẽ xóa:\n- Thông tin cá nhân đã nhập\n- Trạng thái đã sử dụng chatbot\n\nBạn sẽ cần nhập lại thông tin ở lần truy cập tiếp theo.',
                clearSuccess: 'Dữ liệu đã được xóa thành công!\n\nTrang sẽ được tải lại để áp dụng thay đổi.',
                greeting: 'Xin chào {name}! Cảm ơn bạn đã cung cấp thông tin.'
            },
            en: {
                clearDataBtn: 'Clear Data',
                formTitle: 'Personal Information',
                formDescription: 'Please provide your information to start chatting with VIPS Virtual Assistant',
                nameLabel: 'Full Name *',
                phoneLabel: 'Phone Number *',
                emailLabel: 'Email *',
                languageLabel: 'Language / Ngôn ngữ *',
                termsLabel: 'I agree to the',
                disclaimerLink: 'Terms of Use',
                privacyLink: 'Privacy Policy',
                submitBtn: 'Start Chatting',
                skipBtn: 'Skip',
                chatTitle: 'VIPS Virtual Assistant',
                validationMessage: 'Please fill in all information and agree to the terms of use.',
                disclaimerText: 'Terms of Use:\n\n1. The information you provide will be used to improve service quality.\n2. We are committed to protecting your personal information.\n3. Using this service means you agree to the terms.\n',
                privacyText: 'Privacy Policy:\n\n1. We collect personal information to provide better service.\n2. Your information will be encrypted and secured.\n3. We do not share information with third parties without consent.\n',
                clearConfirm: 'Are you sure you want to delete all saved data?\n\nThis will delete:\n- Personal information entered\n- Chatbot usage status\n\nYou will need to re-enter information on next visit.',
                clearSuccess: 'Data has been successfully deleted!\n\nThe page will reload to apply changes.',
                greeting: 'Hello {name}! Thank you for providing your information.?'
            }
        };

        // Current language (default Vietnamese)
        let currentLanguage = 'vi';

        // Function to change language
        function changeLanguage(lang) {
            currentLanguage = lang;
            updateTexts();
            
            // Update chatbot language
            const chatbot = document.getElementById('chatbot');
            if (chatbot) chatbot.setAttribute('language-code', lang);
            
            // Update HTML lang attribute
            document.documentElement.lang = lang;

            // Update flag selector active state if present
            const flagButtons = document.querySelectorAll('.flag-btn');
            flagButtons.forEach(b => {
                const isActive = b.getAttribute('data-lang') === lang;
                b.classList.toggle('active', isActive);
                b.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
        }

        // Function to update all texts
        function updateTexts() {
            const t = translations[currentLanguage];
            
            // Update clear button
            const clearBtn = document.querySelector('.clear-data-btn');
            if (clearBtn) {
                // Use a dedicated span for the label to avoid fragile childNodes indexing
                let labelSpan = clearBtn.querySelector('.clear-data-label');
                if (!labelSpan) {
                    labelSpan = document.createElement('span');
                    labelSpan.className = 'clear-data-label';
                    clearBtn.appendChild(labelSpan);
                }
                labelSpan.textContent = t.clearDataBtn;
            }
            
            // Update form elements with null safety checks
            const formTitle = document.getElementById('formTitle');
            if (formTitle) formTitle.textContent = t.formTitle;
            
            const formDescription = document.getElementById('formDescription');
            if (formDescription) formDescription.textContent = t.formDescription;
            
            const nameLabel = document.getElementById('nameLabel');
            if (nameLabel) nameLabel.textContent = t.nameLabel;
            
            const phoneLabel = document.getElementById('phoneLabel');
            if (phoneLabel) phoneLabel.textContent = t.phoneLabel;
            
            const emailLabel = document.getElementById('emailLabel');
            if (emailLabel) emailLabel.textContent = t.emailLabel;
            
            const languageLabel = document.getElementById('languageLabel');
            if (languageLabel) languageLabel.textContent = t.languageLabel;
            
            const disclaimerLink = document.getElementById('disclaimerLink');
            if (disclaimerLink) disclaimerLink.textContent = t.disclaimerLink;
            
            const privacyLink = document.getElementById('privacyLink');
            if (privacyLink) privacyLink.textContent = t.privacyLink;
            
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) submitBtn.textContent = t.submitBtn;
            
            const skipBtn = document.getElementById('skipBtn');
            if (skipBtn) skipBtn.textContent = t.skipBtn;
            
            // Update terms label
            const termsLabel = document.getElementById('termsLabel');
            if (termsLabel) {
                termsLabel.innerHTML = `${t.termsLabel} <a href="#" onclick="showDisclaimer()" target="_blank" id="disclaimerLink">${t.disclaimerLink}</a> và <a href="#" onclick="showPrivacy()" target="_blank" id="privacyLink">${t.privacyLink}</a> *`;
            }
            
            // Update chatbot title
            const chatBubble = document.querySelector('df-messenger-chat-bubble');
            if (chatBubble) {
                chatBubble.setAttribute('chat-title', t.chatTitle);
            }
        }

        // Helper function to show chatbot
        function showChatbot() {
            console.log('=== showChatbot function called ===');
            
            // Add class to body to trigger CSS rules
            document.body.classList.add('chatbot-active');
            
            const chatbot = document.getElementById('chatbot');
            const dfMessenger = document.querySelector('df-messenger');
            
            console.log('chatbot element:', chatbot);
            console.log('dfMessenger element:', dfMessenger);
            
            // Method 1: Show via chatbot container
            if (chatbot) {
                chatbot.classList.add('visible');
                chatbot.style.setProperty('display', 'block', 'important');
                chatbot.style.setProperty('visibility', 'visible', 'important');
                chatbot.style.setProperty('opacity', '1', 'important');
                chatbot.style.setProperty('z-index', '1000', 'important');
                console.log('Chatbot container styles applied');
            }
            
            // Method 2: Show via df-messenger directly
            if (dfMessenger) {
                // Remove hidden class
                dfMessenger.classList.remove('hidden');
                
                // Add CSS classes
                dfMessenger.classList.add('show');
                dfMessenger.classList.add('force-visible');
                
                // Set inline styles with !important
                dfMessenger.style.setProperty('display', 'block', 'important');
                dfMessenger.style.setProperty('visibility', 'visible', 'important');
                dfMessenger.style.setProperty('opacity', '1', 'important');
                dfMessenger.style.setProperty('z-index', '1000', 'important');
                
                console.log('df-messenger styles applied');
                console.log('df-messenger classes:', dfMessenger.classList);
                console.log('df-messenger computed style display:', window.getComputedStyle(dfMessenger).display);
                
                // Force chat to be open
                setTimeout(() => {
                    try {
                        const chatBubble = document.querySelector('df-messenger-chat-bubble');
                        
                        if (chatBubble) {
                            chatBubble.openChat();
                        }
                    } catch (error) {
                        console.log('Error manipulating shadow DOM:', error);
                    }
                }, 200);
            }
        }

        // Kiểm tra xem đã từng chat chưa
        function checkFirstTimeUser() {
            const hasUsedBefore = localStorage.getItem('hasUsedChatbot');
            const chatIcon = document.getElementById('chatIcon');
            const chatbotForm = document.getElementById('chatbotForm');
            
            console.log('=== Checking first time user ===');
            console.log('hasUsedBefore:', hasUsedBefore);
            
            if (hasUsedBefore === 'true') {
                // Đã từng sử dụng - ẩn icon và form, hiện chatbot ngay
                console.log('Returning user - showing chatbot directly');
                if (chatIcon) chatIcon.style.display = 'none';
                if (chatbotForm) chatbotForm.style.display = 'none';
                
                // Show chatbot immediately for returning users
                setTimeout(() => {
                    showChatbot();
                }, 100);
                
                // Multiple attempts to ensure visibility
                setTimeout(() => showChatbot(), 500);
                setTimeout(() => showChatbot(), 1000);
                
            } else {
                // Lần đầu - hiển thị icon chat
                console.log('First time user - showing chat icon');
                if (chatIcon) chatIcon.style.display = 'flex';
                if (chatbotForm) chatbotForm.style.display = 'none';
                
                // Make sure chatbot is hidden for first-time users - just add hidden class
                const dfMessenger = document.querySelector('df-messenger');
                if (dfMessenger) {
                    dfMessenger.classList.add('hidden');
                }
            }
        }

        // Gửi tin nhắn từ phía người dùng để bắt đầu cuộc trò chuyện
        function sendUserGreeting() {
            // Kiểm tra nếu đã gửi user greeting rồi thì không gửi nữa
            const sessionUserGreeted = sessionStorage.getItem('userGreetingSent');
            if (sessionUserGreeted === 'true') {
                console.log('User greeting đã được gửi rồi, bỏ qua...');
                return;
            }
            
            const userInfo = JSON.parse(localStorage.getItem('userInfo') || '{}');
            const userName = userInfo.name;
            const userPhone = userInfo.phone || '';
            const userEmail = userInfo.email || '';
            const userLanguage = userInfo.language || currentLanguage;
            
            if (userName) {
                console.log('Đang chuẩn bị gửi user greeting...');
                
                const dfMessenger = document.querySelector('df-messenger');
                if (!dfMessenger) {
                    console.log('df-messenger not found for user greeting');
                    return;
                }
                
                // Create user greeting message
                let userGreetingMessage;
                if (userLanguage === 'en') {
                    userGreetingMessage = `Hello, I am ${userName}. I just provided my information (Phone: ${userPhone}, Email: ${userEmail}). I would like to get some help, please.`;
                } else {
                    userGreetingMessage = `Xin chào, tôi là ${userName}. Tôi vừa cung cấp thông tin (SĐT: ${userPhone}, Email: ${userEmail}). Tôi mong được giúp đỡ ạ.`;
                }
                
                console.log('User greeting message created:', userGreetingMessage);
                
                // Send user greeting via sendQuery
                const sendUserMessage = () => {
                    try {
                        if (sessionStorage.getItem('userGreetingSent') !== 'true') {
                            dfMessenger.sendQuery(userGreetingMessage);
                            sessionStorage.setItem('userGreetingSent', 'true');
                            console.log('User greeting sent via sendQuery');
                        }
                    } catch (error) {
                        console.log('Error sending user greeting:', error);
                    }
                };
                
                // Try to send immediately if messenger is ready
                if (dfMessenger.shadowRoot) {
                    setTimeout(sendUserMessage, 500); // Small delay to ensure chat is open
                } else {
                    // Wait for messenger to be ready
                    dfMessenger.addEventListener('df-messenger-loaded', () => {
                        setTimeout(sendUserMessage, 1000); // Delay to ensure chat is open
                    }, { once: true });
                }
            }
        }

        // Gửi tin nhắn chào từ phía chatbot (sử dụng Dialogflow CX events)
        function sendBotGreeting() {
            // Kiểm tra nếu đã gửi rồi thì không gửi nữa (dùng session storage)
            const sessionGreeted = sessionStorage.getItem('greetingSent');
            if (sessionGreeted === 'true') {
                console.log('Session greeting đã được gửi rồi, bỏ qua...');
                return;
            }
            
            const userInfo = JSON.parse(localStorage.getItem('userInfo') || '{}');
            const userName = userInfo.name;
            const userPhone = userInfo.phone || '';
            const userEmail = userInfo.email || '';
            
            console.log('sendBotGreeting được gọi với userInfo:', { userName, userPhone, userEmail });
            
            if (userName) {
                console.log('Đang chuẩn bị gửi tin nhắn chào...');
                
                // Get user's preferred language
                const userLanguage = userInfo.language || currentLanguage;
                
                // Update chatbot language
                const dfMessenger = document.querySelector('df-messenger');
                if (dfMessenger) {
                    dfMessenger.setAttribute('language-code', userLanguage);
                }
                
                // Create comprehensive greeting message with user information
                let greetingMessage;
                if (userLanguage === 'en') {
                    greetingMessage = `Hello ${userName}! Thank you for providing your information.\n\nConfirmed details:\n📞 Phone: ${userPhone}\n📧 Email: ${userEmail}\n\n`;
                } else {
                    greetingMessage = `Xin chào ${userName}! Cảm ơn bạn đã cung cấp thông tin.\n\nThông tin đã xác nhận:\n📞 Số điện thoại: ${userPhone}\n📧 Email: ${userEmail}\n\n`;
                }
                
                console.log('Greeting message created:', greetingMessage);
                
                if (!dfMessenger) {
                    console.log('df-messenger not found, using fallback...');
                    // Fallback to custom message
                    showCustomBotMessage(greetingMessage);
                    sessionStorage.setItem('greetingSent', 'true');
                    return;
                }

                // Ensure we don't register duplicate listeners: use once:true and check flag inside
                dfMessenger.addEventListener('df-messenger-loaded', () => {
                    try {
                        if (sessionStorage.getItem('greetingSent') !== 'true') {
                            // Show welcome message via renderCustomText
                            dfMessenger.renderCustomText(greetingMessage, true);
                            // Also send user greeting to start conversation
                            setTimeout(() => sendUserGreeting(), 1500);
                            sessionStorage.setItem('greetingSent', 'true');
                            console.log('Bot greeting sent via df-messenger-loaded listener');
                        }
                    } catch (e) {
                        console.log('Error sending greeting in listener:', e);
                    }
                }, { once: true });
                
                // If messenger shadowRoot exists (likely loaded), try to render immediately
                if (dfMessenger.shadowRoot) {
                    try {
                        if (sessionStorage.getItem('greetingSent') !== 'true') {
                            // Show welcome message via renderCustomText
                            dfMessenger.renderCustomText(greetingMessage, true);
                            // Also send user greeting to start conversation
                            setTimeout(() => sendUserGreeting(), 1500);
                            sessionStorage.setItem('greetingSent', 'true');
                            console.log('Bot greeting sent immediately via renderCustomText');
                            return;
                        }
                    } catch (error) {
                        console.log('Error with renderCustomText:', error);
                        // Fallback to custom message if renderCustomText fails
                        if (sessionStorage.getItem('greetingSent') !== 'true') {
                            showCustomBotMessage(greetingMessage);
                            setTimeout(() => sendUserGreeting(), 1500);
                            sessionStorage.setItem('greetingSent', 'true');
                            console.log('Greeting shown via fallback due to renderCustomText error');
                            return;
                        }
                    }
                } else {
                    // If shadowRoot doesn't exist, use fallback immediately
                    if (sessionStorage.getItem('greetingSent') !== 'true') {
                        showCustomBotMessage(greetingMessage);
                        setTimeout(() => sendUserGreeting(), 2000);
                        sessionStorage.setItem('greetingSent', 'true');
                        console.log('Greeting shown via fallback (no shadowRoot)');
                        return;
                    }
                }

                // Final fallback: show custom message if all else fails
                setTimeout(() => {
                    if (sessionStorage.getItem('greetingSent') !== 'true') {
                        showCustomBotMessage(greetingMessage);
                        setTimeout(() => sendUserGreeting(), 1500);
                        sessionStorage.setItem('greetingSent', 'true');
                        console.log('Greeting shown via delayed fallback');
                    }
                }, 2000);
            }
        }

        // Hiển thị custom bot message
        function showCustomBotMessage(message) {
            // Create message element
            const messageDiv = document.createElement('div');
            messageDiv.className = 'custom-bot-message';
            messageDiv.innerHTML = `
                <div class="bot-message-content">
                    <div class="bot-avatar">🤖</div>
                    <div class="bot-text">${message}</div>
                </div>
            `;
            
            document.body.appendChild(messageDiv);
            
            // Auto remove after 10 seconds (extended for better readability)
            setTimeout(() => {
                if (messageDiv.parentNode) {
                    messageDiv.remove();
                }
            }, 10000);
        }

        // Khởi chạy khi trang load
        window.addEventListener('load', function() {
            // Hide chatbot initially for first-time users
            const dfMessenger = document.querySelector('df-messenger');
            const hasUsedBefore = localStorage.getItem('hasUsedChatbot');
            
            if (hasUsedBefore !== 'true' && dfMessenger) {
                dfMessenger.classList.add('hidden');
            }
            
            checkFirstTimeUser();

            // Initialize flag selector behavior
            const flagButtons = document.querySelectorAll('.flag-btn');
            flagButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const lang = btn.getAttribute('data-lang');
                    changeLanguage(lang);
                });
            });

            // Set initial active flag
            changeLanguage(currentLanguage);
            
            // Setup Dialogflow messenger events
            
            if (dfMessenger) {
                // Listen for when messenger is ready
                dfMessenger.addEventListener('df-messenger-loaded', () => {
                    console.log('Dialogflow messenger loaded and ready');
                });
                
                // Listen for user messages
                dfMessenger.addEventListener('df-user-input-entered', (event) => {
                    console.log('User input entered:', event.detail);
                });
                
                // Listen for bot responses
                dfMessenger.addEventListener('df-response-received', (event) => {
                    console.log('Bot response received:', event.detail);
                });
                
                // Listen for when chat is opened/closed
                dfMessenger.addEventListener('df-chat-opened', () => {
                    console.log('Chat opened');
                });
                
                dfMessenger.addEventListener('df-chat-closed', () => {
                    console.log('Chat closed');
                });
                
                // Listen for errors
                dfMessenger.addEventListener('df-messenger-error', (event) => {
                    console.error('Dialogflow messenger error:', event.detail);
                    // Show fallback message to user
                    showCustomBotMessage(currentLanguage === 'en' ? 
                        'Sorry, there seems to be a connection issue. Please try refreshing the page or contact support.' :
                        'Xin lỗi, có vẻ như có vấn đề kết nối. Vui lòng thử làm mới trang hoặc liên hệ hỗ trợ.'
                    );
                });
                
                // Add a timeout to detect if messenger fails to load
                setTimeout(() => {
                    if (!dfMessenger.shadowRoot) {
                        console.warn('Dialogflow messenger may have failed to load properly');
                        // Optionally show a fallback message
                    }
                }, 10000); // 10 second timeout
            }
        });

        // Xử lý click icon chat
        document.getElementById('chatIcon').addEventListener('click', function() {
            document.getElementById('chatIcon').style.display = 'none';
            document.getElementById('chatbotForm').style.display = 'block';
        });

        // Close info popup with close button
        const closeInfoBtn = document.getElementById('closeInfoBtn');
        if (closeInfoBtn) {
            closeInfoBtn.addEventListener('click', function() {
                const chatbotForm = document.getElementById('chatbotForm');
                const chatIcon = document.getElementById('chatIcon');
                if (chatbotForm) chatbotForm.style.display = 'none';
                if (chatIcon) chatIcon.style.display = 'flex';
            });
        }

        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('=== Form submission started ===');
            
            // Get form data
            const userName = document.getElementById('userName').value;
            const userPhone = document.getElementById('userPhone').value;
            const userEmail = document.getElementById('userEmail').value;
            const agreeTerms = document.getElementById('agreeTerms').checked;
            
            // Validate form
            if (!userName || !userPhone || !userEmail || !agreeTerms) {
                alert(translations[currentLanguage].validationMessage);
                return;
            }
            
            console.log('Form data validated:', {
                name: userName,
                phone: userPhone,
                email: userEmail,
                language: currentLanguage
            });
            
            // Store user information
            localStorage.setItem('userInfo', JSON.stringify({
                name: userName,
                phone: userPhone,
                email: userEmail,
                language: currentLanguage,
                timestamp: new Date().toISOString()
            }));
            
            // Set context metadata for df-messenger
            const dfMessenger = document.querySelector('df-messenger');
            if (dfMessenger) {
                const metadata = {
                    customer_name: userName,
                    customer_phone: userPhone,
                    customer_email: userEmail,
                    customer_language: currentLanguage,
                    timestamp: new Date().toISOString()
                };
                
                try {
                    dfMessenger.setContext(metadata);
                    console.log('df-messenger context set:', metadata);
                } catch (error) {
                    console.log('Error setting df-messenger context:', error);
                }
            }
            
            // Đánh dấu đã sử dụng chatbot
            localStorage.setItem('hasUsedChatbot', 'true');
            
            // Hide form first
            const chatbotForm = document.getElementById('chatbotForm');
            chatbotForm.style.display = 'none';
            console.log('Form hidden');
            
            // Show chatbot immediately with multiple attempts
            console.log('Attempting to show chatbot...');
            showChatbot();
            
            // Additional attempts with delays
            setTimeout(() => {
                console.log('Second attempt to show chatbot...');
                showChatbot();
            }, 300);
            
            setTimeout(() => {
                console.log('Third attempt to show chatbot...');
                showChatbot();
            }, 800);
            
            // Final attempt and greeting
            setTimeout(() => {
                console.log('Final attempt and sending greeting...');
                showChatbot();
                
                // Robustly open df-messenger, then send greeting
                openDfMessenger();
                sendBotGreeting();
            }, 1500);
        });

        function closeWelcome() {
            document.getElementById('welcomeMessage').style.display = 'none';
        }

        function showDisclaimer() {
            alert(translations[currentLanguage].disclaimerText);
        }

        function showPrivacy() {
            alert(translations[currentLanguage].privacyText);
        }

        function skipForm() {
            console.log('=== Skip form clicked ===');
            
            // Mark as used but without storing user info
            localStorage.setItem('hasUsedChatbot', 'true');
            localStorage.setItem('userSkippedForm', 'true');
            
            // Hide form
            const chatbotForm = document.getElementById('chatbotForm');
            chatbotForm.style.display = 'none';
            console.log('Form hidden');
            
            // Show chatbot immediately with multiple attempts
            console.log('Attempting to show chatbot...');
            showChatbot();
            
            // Additional attempts with delays
            setTimeout(() => {
                console.log('Second attempt to show chatbot...');
                showChatbot();
            }, 300);
            
            setTimeout(() => {
                console.log('Third attempt to show chatbot...');
                showChatbot();
            }, 800);
            
            // Final attempt
            setTimeout(() => {
                console.log('Final attempt to show chatbot...');
                showChatbot();
                openDfMessenger();
            }, 1500);
        }

        function clearLocalStorage() {
            if (confirm(translations[currentLanguage].clearConfirm)) {
                // Clear all localStorage data
                localStorage.removeItem('userInfo');
                localStorage.removeItem('hasUsedChatbot');
                localStorage.removeItem('userSkippedForm');
                
                // Clear session storage
                sessionStorage.removeItem('greetingSent');
                sessionStorage.removeItem('userGreetingSent');
                
                // Hide all elements
                document.getElementById('chatIcon').style.display = 'none';
                document.getElementById('chatbotForm').style.display = 'none';
                document.getElementById('chatbot').style.display = 'none';
                document.getElementById('welcomeMessage').style.display = 'none';
                
                // Remove any existing custom bot messages
                const existingMessages = document.querySelectorAll('.custom-bot-message');
                existingMessages.forEach(msg => msg.remove());
                
                // Show success message and reload page
                alert(translations[currentLanguage].clearSuccess);
                
                // Reload page to reset state
                setTimeout(() => {
                    window.location.reload();
                }, 500);
            }
        }

        // Helper to robustly open the Dialogflow Messenger widget
        function openDfMessenger() {
            const dfMessenger = document.querySelector('df-messenger');
            if (!dfMessenger) return false;
            try {
                // Preferred API if available
                if (typeof dfMessenger.open === 'function') {
                    dfMessenger.open();
                    return true;
                }
            } catch (e) { console.log('df-messenger open() error', e); }

            try {
                // Set common attributes
                dfMessenger.setAttribute('open', 'true');
                dfMessenger.setAttribute('chat-opened', 'true');
            } catch (e) { /* ignore */ }

            try {
                const bubble = document.querySelector('df-messenger-chat-bubble');
                if (bubble) {
                    bubble.openChat();
                }
                
            } catch (e) { console.log('shadow DOM open attempt error', e); }

            // Dispatch open events as a last resort
            try {
                dfMessenger.dispatchEvent(new CustomEvent('df-chat-opened', { bubbles: true }));
                dfMessenger.dispatchEvent(new CustomEvent('df-messenger-loaded', { bubbles: true }));
            } catch (e) { /* ignore */ }

            return true;
        }
    </script>