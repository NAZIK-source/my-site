<?php
// Telegram-бот BotPro.kz (webhook). Отвечает по готовым сценариям и принимает заявки.
// Токен, chat_id владельца и WEBHOOK_SECRET лежат в lead.config.php (в git не попадает).
require __DIR__ . '/lead.config.php';
if (defined('WEBHOOK_SECRET') && ($_SERVER['HTTP_X_TELEGRAM_BOT_API_SECRET_TOKEN'] ?? '') !== WEBHOOK_SECRET) { http_response_code(403); exit; }
$u = json_decode(file_get_contents('php://input'), true);
if (!is_array($u)) { exit; }

function tg($method, $params) {
  $ch = curl_init('https://api.telegram.org/bot' . BOT_TOKEN . '/' . $method);
  curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10,
    CURLOPT_POSTFIELDS => json_encode($params, JSON_UNESCAPED_UNICODE), CURLOPT_HTTPHEADER => ['Content-Type: application/json']]);
  $r = curl_exec($ch); curl_close($ch); return $r;
}
function say($chat, $text, $kb = null) {
  $p = ['chat_id' => $chat, 'text' => $text, 'disable_web_page_preview' => true];
  if ($kb) { $p['reply_markup'] = $kb; }
  tg('sendMessage', $p);
}
function menu() {
  return ['inline_keyboard' => [
    [['text' => '💰 Цены', 'callback_data' => 'prices'], ['text' => '🛠 Услуги', 'callback_data' => 'services']],
    [['text' => '⏱ Сроки', 'callback_data' => 'terms'], ['text' => '🎬 Примеры', 'callback_data' => 'cases']],
    [['text' => '📝 Оставить заявку', 'callback_data' => 'lead']],
    [['text' => '💬 Написать напрямую', 'url' => 'https://t.me/Eeei111']],
  ]];
}
$T = [
  'hello' => "Здравствуйте! Это BotPro.kz: делаем сайты, Telegram и WhatsApp боты, QR-меню и настраиваем рекламу для бизнеса в Казахстане.\n\nВыберите, что интересует:",
  'prices' => "Цены (запуск, один раз):\n• Сайт Старт: 150 000 ₸\n• Сайт Бизнес: 300 000 ₸\n• Сайт под ключ: 500 000 ₸\n• Telegram-бот на заказ: от 200 000 ₸\n• Бот + ИИ-помощник: от 400 000 ₸\n• Бот в WhatsApp или Instagram: от 150 000 ₸\n• Заявки под ключ (реклама + сайт + бот): от 200 000 ₸\n• QR-меню для заведения: 200 000 ₸, дальше от 15 000 ₸/мес\n• Поддержка: 20 000 ₸/мес\n\nЦена фиксируется до начала работы. Бюджет на рекламу клиент платит напрямую рекламным системам.\nПодробнее: https://botpro.kz/#prices",
  'services' => "Что делаем:\n• Сайты и лендинги под заявки\n• Боты в Telegram и WhatsApp: заявки, ответы клиентам, записи\n• QR-меню с вызовом официанта и оплатой по QR\n• Реклама: настройка Instagram, TikTok, Google\n• Личные кабинеты, админки, интеграции (в том числе 1С), мобильные приложения\n\nВсе услуги: https://botpro.kz/#services",
  'terms' => "Сроки:\n• Лендинг: 3–7 дней\n• Сайт: 7–14 дней\n• Telegram-бот: 3–10 дней\n• QR-меню: 5–7 дней\n\nТочный срок называем в предложении после обсуждения задачи.",
  'cases' => "Примеры работ:\n• Сайт и бот КТ ТРОН: https://kttron.kz\n• Магазин AquaPrice: https://aquaprice.kz\n• StroyPrice: https://stroyprice.kz\n• Демо QR-меню: https://botpro.kz/qr-menu/\n• Демо WhatsApp-бота и рекламы: https://botpro.kz/wa-demo/\n\nВсе кейсы: https://botpro.kz/#cases",
  'ask' => "📝 Оставьте заявку: ответьте на это сообщение одним текстом. Напишите, что нужно сделать, и телефон или e-mail для связи.",
  'thanks' => "Спасибо, заявка принята ✅ Свяжемся с вами в течение рабочего дня.",
  'fallback' => "Не совсем понял вопрос. Выберите нужное в меню или оставьте заявку, и мы ответим лично:",
];

function notify_owner($from, $text) {
  $name = trim(($from['first_name'] ?? '') . ' ' . ($from['last_name'] ?? ''));
  $link = isset($from['username']) ? '@' . $from['username'] : '<a href="tg://user?id=' . (int)$from['id'] . '">профиль</a>';
  $msg = "🔔 Заявка из Telegram-бота\n👤 " . htmlspecialchars($name) . ' ' . $link . "\n💬 " . htmlspecialchars($text) . "\n🕒 " . date('d.m.Y H:i');
  tg('sendMessage', ['chat_id' => CHAT_ID, 'text' => $msg, 'parse_mode' => 'HTML']);
}

if (isset($u['callback_query'])) {
  $cq = $u['callback_query']; $chat = $cq['message']['chat']['id'] ?? null; $d = $cq['data'] ?? '';
  tg('answerCallbackQuery', ['callback_query_id' => $cq['id']]);
  if ($chat && isset($T[$d]) && $d !== 'hello') {
    if ($d === 'ask' || $d === 'lead') {
      tg('sendMessage', ['chat_id' => $chat, 'text' => $T['ask'], 'reply_markup' => ['force_reply' => true, 'input_field_placeholder' => 'Что нужно и как с вами связаться']]);
    } else { say($chat, $T[$d], menu()); }
  } elseif ($chat && $d === 'lead') {
    tg('sendMessage', ['chat_id' => $chat, 'text' => $T['ask'], 'reply_markup' => ['force_reply' => true, 'input_field_placeholder' => 'Что нужно и как с вами связаться']]);
  }
  exit;
}

$m = $u['message'] ?? null;
if (!$m || ($m['chat']['type'] ?? '') !== 'private') { exit; }
$chat = $m['chat']['id']; $text = trim($m['text'] ?? '');
if ($text === '') { say($chat, $T['fallback'], menu()); exit; }
$l = mb_strtolower($text);

$isReply = isset($m['reply_to_message']['text']) && mb_strpos($m['reply_to_message']['text'], 'Оставьте заявку') !== false;
$hasPhone = preg_match('/\+?\d[\d\s\-\(\)]{8,}\d/', $text) || preg_match('/[\w.\-]+@[\w\-]+\.\w{2,}/', $text);
if ($isReply || ($hasPhone && mb_strlen($text) > 8 && mb_strpos($text, '/') !== 0)) {
  notify_owner($m['from'], $text);
  say($chat, $T['thanks'], menu());
  exit;
}
if (mb_strpos($l, '/start') === 0 || preg_match('/^(привет|здравствуй|добрый|салам|сәлем|hello|hi)/u', $l) || $l === '/menu') { say($chat, $T['hello'], menu()); exit; }
if (preg_match('/цен|стоим|сколько|прайс|тариф|бюджет|₸|тенге/u', $l)) { say($chat, $T['prices'], menu()); exit; }
if (preg_match('/срок|как долго|быстро|когда готов/u', $l)) { say($chat, $T['terms'], menu()); exit; }
if (preg_match('/пример|портфолио|кейс|работы|демо/u', $l)) { say($chat, $T['cases'], menu()); exit; }
if (preg_match('/сайт|бот|whatsapp|ватсап|вацап|инстаграм|instagram|реклам|qr|меню|услуг|приложени|1с/u', $l)) { say($chat, $T['services'], menu()); exit; }
if (preg_match('/заявк|связ|позвон|заказать|хочу/u', $l)) {
  tg('sendMessage', ['chat_id' => $chat, 'text' => $T['ask'], 'reply_markup' => ['force_reply' => true, 'input_field_placeholder' => 'Что нужно и как с вами связаться']]);
  exit;
}
say($chat, $T['fallback'], menu());
