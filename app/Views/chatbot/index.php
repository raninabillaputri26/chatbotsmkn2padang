<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>DUO AI - Chatbot SMK Negeri 2 Padang</title>
<link rel="stylesheet" href="/css/chatbot.css">
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="logo-title">
        <img src="/img/logo.png" alt="Logo SMK Negeri 2 Padang" class="logo-smk">
        <div class="title-text">
            <h1 class="duo-ai">DUO AI</h1>
            <span class="subjudul">Chatbot SMK Negeri 2 Padang</span>
        </div>
    </div>
    <button id="clear-chat" class="clear-btn">
        <svg xmlns="http://www.w3.org/2000/svg" height="16" width="16" fill="#fff" viewBox="0 0 448 512">
            <path d="M135.2 17.7C140.8 7.3 151.9 0 164.1 0h119.8c12.2 
            0 23.3 7.3 28.9 17.7L328 32H432c8.8 
            0 16 7.2 16 16s-7.2 16-16 16h-16l-21.2 
            371.5c-1.5 26.1-23.1 46.5-49.3 
            46.5H102.5c-26.2 0-47.8-20.4-49.3-46.5L32 
            64H16C7.2 64 0 56.8 0 
            48s7.2-16 16-16H120l15.2-14.3zM160 
            128v288c0 8.8 7.2 16 16 
            16s16-7.2 16-16V128c0-8.8-7.2-16-16-16s-16 
            7.2-16 16zm96 0v288c0 
            8.8 7.2 16 16 16s16-7.2 
            16-16V128c0-8.8-7.2-16-16-16s-16 
            7.2-16 16z"/>
        </svg>
        Hapus Chat
    </button>
</header>

<!-- CHAT CONTAINER -->
<div class="chat-container">
    <div id="chat-window">
        <div class="bot-message">Hai! Ada yang bisa DUO bantu?</div>
    </div>
    <form id="chat-form">
        <input type="text" id="q" placeholder="Ketik pertanyaanmu di sini.." autocomplete="off">
        <button type="submit" class="send-btn">
            <!-- Pesawat kertas tegak -->
            <svg xmlns="http://www.w3.org/2000/svg" height="22" width="22" viewBox="0 0 512 512" fill="#fff">
                <path d="M16 464 496 256 16 48l0 176 320 32-320 32z"/>
            </svg>
        </button>
    </form>
</div>

<script src="/js/chatbot.js"></script>
</body>
</html>
