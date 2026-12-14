<?php
// Приём заявок с сайта -> Telegram. Токен и chat_id в lead.config.php (см. lead.config.example.php)
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo '{"ok":false}'; exit; }
$cfg = __DIR__ . '/lead.config.php';
if (!file_exists($cfg)) { http_response_code(500); echo '{"ok":false}'; exit; }
require $cfg;
$in = json_decode(file_get_contents('php://input'), true) ?: [];
$name = trim(strip_tags($in['name'] ?? ''));
$contact = trim(strip_tags($in['contact'] ?? ''));
$site = mb_substr(trim(strip_tags($in['site'] ?? '')), 0, 200);
if (mb_strlen($name) < 2 || mb_strlen($contact) < 5 || mb_strlen($name) > 100 || mb_strlen($contact) > 200) {
  http_response_code(400); echo '{"ok":false}'; exit;
}
// простой лимит: 1 заявка в 30 сек с одного IP
$ip = $_SERVER['REMOTE_ADDR'] ?? 'x';
$f = sys_get_temp_dir() . '/botpro_' . md5($ip);
if (file_exists($f) && time() - filemtime($f) < 30) { http_response_code(429); echo '{"ok":false}'; exit; }
touch($f);
$text = "🔔 Новая заявка с BotPro.kz\n👤 " . $name . "\n📞 " . $contact . ($site !== '' ? "\n🔗 " . $site : '') . "\n🕒 " . date('d.m.Y H:i');
$ch = curl_init('https://api.telegram.org/bot' . BOT_TOKEN . '/sendMessage');
curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10,
  CURLOPT_POSTFIELDS => ['chat_id' => CHAT_ID, 'text' => $text]]);
$res = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
echo ($code === 200) ? '{"ok":true}' : '{"ok":false}';
