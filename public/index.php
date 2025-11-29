<?php

require_once '../src/init.php';

$request = str_replace($config['urls']['baseUrl'], '', $_SERVER['REQUEST_URI']);
$request = strtok($request, '?');

$templates = new League\Plates\Engine(TEMPLATE_DIR);

if ($request === '/' || $request === '/tapahtumat') {

    $tapahtumat = haeTapahtumat();
    echo $templates->render('tapahtumat', ['tapahtumat' => $tapahtumat]);

} else if ($request === '/tapahtuma') {

    $id = $_GET['id'] ?? null;
    $tapahtuma = $id !== null ? haeTapahtuma($id) : null;

    if ($tapahtuma) {
        echo $templates->render('tapahtuma', ['tapahtuma' => $tapahtuma]);
    } else {
        echo $templates->render('tapahtumanotfound');
    }

} else if ($request === '/lisaa_tili') {

    echo $templates->render('lisaa_tili');

} else {

    echo $templates->render('notfound');

}

?>
