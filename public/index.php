<?php
// Suoritetaan projektin alustusskripti.
require_once '../src/init.php';

// Siistitään polku urlin alusta ja poistetaan query-string.
// Esim: /~p38762/lanify/tapahtuma?id=1 -> /tapahtuma
$request = str_replace($config['urls']['baseUrl'], '', $_SERVER['REQUEST_URI']);
$request = strtok($request, '?');

// Reititys (alustavat polut)
if ($request === '/' || $request === '/tapahtumat') {
  echo '<h1>Kaikki tapahtumat</h1>';
} else if ($request === '/tapahtuma') {
  echo '<h1>Yksittäisen tapahtuman tiedot</h1>';
} else {
  echo '<h1>Pyydettyä sivua ei löytynyt :(</h1>';
}
?>
