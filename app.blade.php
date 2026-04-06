<!doctype html>
<html lang="en" data-bs-theme="dark">

    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"> -->

<head>
    
     <!-- 🔥 ADD HERE (Font Awesome) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv="X-UA-Compatible" content="IE=edge" /><![endif]-->
    <meta name="description" content="DashCore Powerful Responsive SaaS, Startup &amp; Technology HTML Template">
    <meta name="keywords"
        content="template, bootstrap, business, creative agency, services, e-commerce, shopping cart, mobile app showcase, multipurpose, shop, ui kit, marketing, seo, landing, html5, css3, javascript, touch, creative, babel, webpack">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="5studios">
    <meta property="og:title" content="Obejordev – Smart SaaS Solutions for Modern Businesses">
    <meta property="og:description"
        content="Automate, scale, and grow your business with Obejordev's cloud-based SaaS tools.">
    <meta property="og:url" content="https://obejordev.com">
    <meta property="og:type" content="website">

    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,300,400,600,700,900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Caveat" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <link rel="stylesheet" href="{{ asset('assets/back/plugins/tabler-icons/tabler-icons.css') }}">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        document.documentElement.setAttribute('data-bs-theme', 'dark');
        try { localStorage.setItem('dc-theme', 'dark'); } catch (e) {}
    </script>

    <link rel="icon" href="{{ asset('assets/front/img/Favicon-w.png') }}">
    <title>@yield('title', 'Obejordev – Smart SaaS Solutions for Modern Businesses')</title>
    <link rel="stylesheet" href="{{ asset('assets/front/css/dashcore.fc445a11655d0d2a6f4a.css') }}">
    <!-- UI Upgrade Assets -->
    <link rel="stylesheet" href="{{ asset('assets/front/css/new-animations.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/new-theme-style.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body>
    <style>
        /* Chat Widget Styles - Updated with hidden scrollbars */
        .chat-float {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff9100 0%, #ff6b35 100%);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 8px 25px rgba(255, 145, 0, 0.4);
            z-index: 10001;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            outline: none;
        }

        .chat-float:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 35px rgba(255, 145, 0, 0.6);
        }

        .chat-float.active {
            transform: scale(0.9);
        }

        /* Chat Widget Window - Modern Dark Design */
        .chat-widget {
            position: fixed;
            bottom: 100px;
            right: 24px;
            width: 400px;
            max-width: calc(100vw - 48px);
            height: 600px;
            background: #2c3e50;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            z-index: 10000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px) scale(0.95);
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            overflow: hidden;
            color: #fff;
        }

        .chat-widget.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }

        /* Chat Header - Dark with avatars */
        .chat-header {
            background: #2c3e50;
            color: #fff;
            padding: 30px 25px 20px;
            position: relative;
        }

        .chat-header::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 25px;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #ff9100 0%, #ff6b35 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chat-avatars {
            position: absolute;
            top: 20px;
            right: 70px;
            display: flex;
            gap: -8px;
        }

        .chat-avatar-small {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: 2px solid #2c3e50;
            margin-left: -8px;
            background: linear-gradient(135deg, #ff9100, #e74c3c, #9b59b6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: white;
        }

        .chat-avatar-small:nth-child(1) {
            background: linear-gradient(135deg, #ff9100, #ff6b35);
        }

        .chat-avatar-small:nth-child(2) {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }

        .chat-avatar-small:nth-child(3) {
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
        }

        .chat-greeting {
            margin-top: 60px;
        }

        .chat-greeting h2 {
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 10px 0;
            color: #fff;
            line-height: 1.2;
        }

        .chat-greeting p {
            font-size: 16px;
            color: #bdc3c7;
            margin: 0;
            line-height: 1.4;
        }

        .chat-close {
            position: absolute;
            top: 20px;
            right: 25px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #fff;
            font-size: 18px;
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: background 0.2s ease;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chat-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Chat Body - Scrollable without scrollbar */
        .chat-body {
            height: calc(100% - 140px);
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 0 0 20px 20px;
            overflow: hidden;
        }

        /* Welcome Form - Scrollable content */
        .welcome-form {
            padding: 30px 25px 40px 25px;
            /* Added extra bottom padding */
            background: #fff;
            color: #2c3e50;
            height: 100%;
            display: flex;
            flex-direction: column;
            border-radius: 0 0 20px 20px;
            overflow-y: auto;
            overflow-x: hidden;
            /* Hide scrollbar for Chrome, Safari and Opera */
            scrollbar-width: none;
            /* Firefox */
            -ms-overflow-style: none;
            /* IE and Edge */
        }

        .welcome-form::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari and Opera */
        }

        .recent-conversations {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            flex-shrink: 0;
        }

        .recent-conversations h4 {
            font-size: 16px;
            font-weight: 600;
            margin: 0 0 15px 0;
            color: #2c3e50;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .see-all-link {
            font-size: 14px;
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
        }

        .conversation-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #ecf0f1;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .conversation-item:last-child {
            border-bottom: none;
        }

        .conversation-item:hover {
            background: rgba(52, 152, 219, 0.05);
            border-radius: 8px;
            padding: 12px 8px;
        }

        .conversation-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3498db, #2980b9);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .conversation-content {
            flex: 1;
            min-width: 0;
        }

        .conversation-preview {
            font-size: 14px;
            color: #2c3e50;
            margin: 0 0 4px 0;
            font-weight: 500;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .conversation-meta {
            font-size: 12px;
            color: #7f8c8d;
            display: flex;
            gap: 8px;
        }

        .new-conversation-btn {
            background: #2c3e50;
            color: #fff;
            border: none;
            padding: 16px 24px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            flex-shrink: 0;
        }

        .new-conversation-btn:hover {
            background: #34495e;
            transform: translateY(-2px);
        }

        .quick-answers {
            margin-top: auto;
            flex-shrink: 0;
        }

        .quick-answers h4 {
            font-size: 16px;
            font-weight: 600;
            margin: 0 0 15px 0;
            color: #2c3e50;
        }

        .quick-answer-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #ecf0f1;
            border-radius: 25px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .quick-answer-input:focus {
            border-color: #3498db;
        }

        .quick-answer-input::placeholder {
            color: #95a5a6;
        }

        /* Form Styles */
        .form-group {
            width: 100%;
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 15px;
            border: 2px solid #ecf0f1;
            border-radius: 12px;
            font-size: 16px;
            transition: border-color 0.3s ease;
            outline: none;
            background: #fff;
            color: black;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        /* Add margin to the last form element */
        .start-chat-btn {
            background: #2c3e50;
            color: #fff;
            border: none;
            padding: 16px 30px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 20px;
            margin-bottom: 20px;
            /* Extra bottom margin */
        }

        .start-chat-btn:hover {
            background: #34495e;
            transform: translateY(-2px);
        }

        /* Chat Interface */
        .chat-interface {
            display: flex;
            height: 100%;
            flex-direction: column;
            background: #fff;
            border-radius: 0 0 20px 20px;
        }

        /* Chat Messages - Scrollable without scrollbar */
        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            overflow-x: hidden;
            background: #f8f9fa;
            /* Hide scrollbar for Chrome, Safari and Opera */
            scrollbar-width: none;
            /* Firefox */
            -ms-overflow-style: none;
            /* IE and Edge */
        }

        .chat-messages::-webkit-scrollbar {
            display: none;
            /* Chrome, Safari and Opera */
        }

        .message {
            margin-bottom: 15px;
            display: flex;
            gap: 10px;
        }

        .message.agent .message-content {
            background: #e9ecef;
            color: #2c3e50;
            border-radius: 18px 18px 18px 4px;
        }

        .message.user .message-content {
            background: #2c3e50;
            color: #fff;
            border-radius: 18px 18px 4px 18px;
            margin-left: auto;
        }

        .message-content {
            padding: 12px 16px;
            max-width: 80%;
            font-size: 14px;
            line-height: 1.4;
            color: black;
            background: #e9ecef;
            border-radius: 18px 18px 18px 4px;
        }

        .message-input-container {
            padding: 20px;
            background: #fff;
            border-top: 1px solid #ecf0f1;
            display: flex;
            gap: 10px;
            border-radius: 0 0 20px 20px;
            flex-shrink: 0;
            margin-bottom: 20px;
        }

        .message-input {
            flex: 1;
            padding: 12px 16px;
            border: 1px solid #ecf0f1;
            border-radius: 25px;
            outline: none;
            font-size: 14px;
            background: #f8f9fa;
            color: black;
        }

        .message-input:focus {
            border-color: #3498db;
            background: #fff;
        }

        .send-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #3498db;
            color: #fff;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .send-btn:hover {
            background: #2980b9;
            transform: scale(1.05);
        }

        .send-btn:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
            transform: none;
        }

        /* Closing banner */
        .closing-banner {
            background: #fff3cd;
            border-bottom: 1px solid #ffeaa7;
            color: #856404;
            padding: 12px 20px;
            text-align: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .chat-intro {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
        }

        .chat-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            margin: 0 auto 15px;
        }

        .chat-intro h4 {
            color: #2c3e50;
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 8px 0;
        }

        .chat-intro p {
            color: #6c757d;
            font-size: 13px;
            line-height: 1.4;
            margin: 0 0 15px 0;
        }

        .support-features {
            display: flex;
            justify-content: space-around;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
        }

        .feature {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 5px;
        }

        .feature i {
            color: #667eea;
            font-size: 18px;
        }

        .feature span {
            color: #6c757d;
            font-size: 11px;
            font-weight: 500;
        }

        /* Mobile Responsiveness with hidden scrollbars */
        @media (max-width: 768px) {
            .chat-widget {
                width: calc(100vw - 24px);
                right: 12px;
                bottom: 90px;
                height: calc(100vh - 120px);
                max-height: 600px;
            }

            .chat-float {
                right: 12px;
            }

            .chat-header {
                padding: 25px 20px 15px;
            }

            .chat-greeting h2 {
                font-size: 24px;
                margin-top: 50px;
            }

            .welcome-form {
                /* padding: 25px 20px; */
                padding: 25px 20px 50px 20px;
                /* More bottom padding on mobile */
                /* Ensure scrolling works on mobile */
                -webkit-overflow-scrolling: touch;
            }

            .start-chat-btn {
                margin-bottom: 30px;
                /* Even more space on mobile */
            }

            .chat-messages {
                padding: 15px;
                /* Smooth scrolling on mobile */
                -webkit-overflow-scrolling: touch;
            }

            .recent-conversations {
                padding: 15px;
                margin-bottom: 15px;
            }

            .conversation-item {
                padding: 10px 0;
            }

            .conversation-item:hover {
                padding: 10px 6px;
            }

            .message-input-container {
                padding: 15px;
            }
        }

        /* Extra small screens */
        @media (max-width: 480px) {
            .chat-widget {
                width: calc(100vw - 16px);
                right: 8px;
                bottom: 80px;
                height: calc(100vh - 100px);
                max-height: 550px;
            }

            .chat-float {
                right: 8px;
                width: 50px;
                height: 50px;
                font-size: 20px;
            }

            .chat-header {
                padding: 20px 15px 12px;
            }

            .chat-greeting h2 {
                font-size: 22px;
                margin-top: 45px;
            }

            .chat-greeting p {
                font-size: 14px;
            }

            .welcome-form {
                /* padding: 20px 15px; */
                padding: 20px 15px 60px 15px;
                /* Maximum bottom padding for small screens */

            }

            .start-chat-btn {
                margin-bottom: 40px;
            }

            .recent-conversations {
                padding: 12px;
            }

            .conversation-preview {
                font-size: 13px;
            }

            .conversation-meta {
                font-size: 11px;
            }
        }

        /* Scroll to top adjustment */
        .scroll-to-top {
            bottom: 100px;
            right: 24px;
            z-index: 9999;
        }

        /* Custom scrollbar for browsers that support it (optional fallback) */
        @supports not (scrollbar-width: none) {

            .welcome-form::-webkit-scrollbar,
            .chat-messages::-webkit-scrollbar {
                width: 0px;
                background: transparent;
            }
        }
    </style>
    <!--[if lt IE 8]>
  <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
  <![endif]-->

    @include('frontend.components.navbar')
    @yield('content')
    @include('frontend.components.footer')

    {{-- Chat Widget --}}
    {{-- <button class="chat-float" id="chatToggle" aria-label="Open chat">
        <i class="ti ti-message"></i>
    </button>

    @livewire('frontend.guest-chat-widget') --}}

    <script src="{{ asset('assets/front/js/dashcore.95cbb7260081cb946756.js') }}"></script>
    <script src="{{ asset('assets/front/js/loading.b6bb5062cb3673f443b3.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <script src="https://kit.fontawesome.com/d066f5fa29.js" crossorigin="anonymous"></script>
    <script src="https://sandbox.sdk.monnify.com/plugin/monnify.js"></script>
    <script type="module" src="https://cdn.jsdelivr.net/npm/emoji-picker-element@^1/index.js"></script>
    <script src="{{ asset('assets/front/js/new-app-script.js') }}"></script>


    @yield('customJs')

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        const notyf = new Notyf({
            position: {
                x: 'center',
                y: 'top'
            }
        });

        const LS_KEY = 'obejor_chat_v1';
        let activeChat = null;
        let chatChannel = null;

        const chatToggle = document.getElementById('chatToggle');
        const chatWidget = document.getElementById('chatWidget');
        const chatClose = document.getElementById('chatClose');
        const nameForm = document.getElementById('nameForm');
        const welcomeForm = document.getElementById('welcomeForm');
        const chatInterface = document.getElementById('chatInterface');
        const messageInput = document.getElementById('messageInput');
        const sendBtn = document.getElementById('sendMessage');
        const messagesWrap = document.getElementById('chatMessages');

        function appendMsg(side, text) {
            const div = document.createElement('div');
            div.className = 'message ' + (side === 'user' ? 'user' : 'agent');
            div.innerHTML = `<div class="message-content">${(text ?? '').toString()
                .replace(/</g, '&lt;').replace(/>/g, '&gt;')}</div>`;
            messagesWrap.appendChild(div);
            messagesWrap.scrollTop = messagesWrap.scrollHeight;
        }

        function restoreFromStorage() {
            try {
                const raw = localStorage.getItem(LS_KEY);
                if (!raw) return false;
                const saved = JSON.parse(raw);
                if (!saved?.uuid) return false;

                activeChat = saved;
                showInterface();
                // Keep widget hidden until user opens, but ready to receive
                subscribe(activeChat.uuid);
                return true;
            } catch { return false; }
        }

        // ---- UI events
        chatToggle?.addEventListener('click', () => {
            const isOpen = chatWidget.classList.toggle('active');
            chatToggle.classList.toggle('active', isOpen);
            // if reopened and we have a chat, restore the interface
            if (isOpen && activeChat) { showInterface(); }
        });

        chatClose?.addEventListener('click', () => {
            chatWidget.classList.remove('active');
            chatToggle.classList.remove('active');
            // DO NOT clear localStorage here; user didn't end the chat.
        });

        sendBtn?.addEventListener('click', sendMessage);
        messageInput?.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') { e.preventDefault(); sendMessage(); }
        });

    </script>
    @livewireScripts




    <!-- [mera] -->
    <script>
document.querySelectorAll('.feature-item').forEach(item => {
    item.addEventListener('mouseenter', () => {
        document.querySelectorAll('.feature-item').forEach(i => i.classList.remove('active'));
        item.classList.add('active');
    });
});
</script>
<script>
    const items = document.querySelectorAll('.feature-item');
    const preview = document.getElementById('featurePreviewImage');

    items.forEach(item => {
        item.addEventListener('mouseenter', () => {

            // Active class
            items.forEach(i => i.classList.remove('active'));
            item.classList.add('active');

            // Change image with animation
            const newImage = item.getAttribute('data-image');

            preview.classList.add('fade');

            setTimeout(() => {
                preview.src = newImage;
                preview.classList.remove('fade');
            }, 200);
        });
    });
</script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll(".counter");

    counters.forEach(counter => {
        const target = +counter.getAttribute("data-target");
        let count = 0;

        const update = () => {
            const increment = target / 100;

            if (count < target) {
                count += increment;
                counter.innerText = Math.floor(count);
                requestAnimationFrame(update);
            } else {
                counter.innerText = target;
            }
        };

        update();
    });
});

</script>
<script>
  AOS.init({
    duration: 900,
    once: true
  });
</script>
<script>
const steps = document.querySelectorAll('.process-flow__step');

const revealSteps = () => {
    steps.forEach((step, index) => {
        const top = step.getBoundingClientRect().top;

        if (top < window.innerHeight - 50) {
            setTimeout(() => {
                step.classList.add('active');
            }, index * 200); // stagger effect 🔥
        }
    });
};

window.addEventListener('scroll', revealSteps);

</script>
</body>

</html>
