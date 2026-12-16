<?php
// Курсы НБ РК с кэшем на 30 минут. Отдаёт JSON для виджета на сайте.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=600');
$cache = sys_get_temp_dir() . '/botpro_rates.json';
if (file_exists($cache) && time() - filemtime($cache) < 1800) { readfile($cache); exit; }
$ch = curl_init('https://www.nationalbank.kz/rss/get_rates.cfm?fdate=' . date('d.m.Y'));
curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 6, CURLOPT_FOLLOWLOCATION => true]);
$xml = curl_exec($ch); curl_close($ch);
$out = [];
if ($xml && ($x = @simplexml_load_string($xml))) {
  foreach ($x->item as $it) {
    $c = (string)$it->title;
    if (in_array($c, ['USD', 'EUR', 'RUB'], true)) {
      $q = max(1, (float)$it->quant);
      $out[$c] = ['rate' => round((float)$it->description / $q, 2), 'change' => round((float)$it->change / $q, 2)];
    }
  }
}
if (count($out) === 3) {
  $j = json_encode($out); file_put_contents($cache, $j, LOCK_EX); echo $j; exit;
}
if (file_exists($cache)) { readfile($cache); exit; }   // устаревший кэш лучше, чем ничего
http_response_code(502); echo '{}';
