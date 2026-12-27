<?php
// Скопируйте в lead.config.php и впишите свои данные
define('BOT_TOKEN', '123456:ABC...');   // токен бота из @BotFather
define('CHAT_ID',   '123456789');       // ваш chat_id (узнать у @userinfobot)
// ИИ-консультант (chat.php). Ключ из Google AI Studio; без ключа чат работает на сценариях
// define('GEMINI_API_KEY', '');
// define('GEMINI_MODEL', 'gemini-3.8-flash'); // необязательно
// define('CHAT_DAY_LIMIT', 300);                   // потолок ИИ-сообщений в сутки на весь сайт
// Claude (платный, быстрее и стабильнее): ключ из console.anthropic.com. Если задан, используется первым
// define('ANTHROPIC_API_KEY', '');
// define('ANTHROPIC_MODEL', 'claude-haiku-5-5');
