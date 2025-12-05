<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../src/init.php';

if (isset($_SESSION['user'])) {
  require_once MODEL_DIR . 'henkilo.php';
  $loggeduser = haeHenkilo($_SESSION['user']);
} else {
  $loggeduser = NULL;
}

$request = str_replace($config['urls']['baseUrl'], '', $_SERVER['REQUEST_URI']);
$request = strtok($request, '?');

$templates = new League\Plates\Engine(TEMPLATE_DIR);

switch ($request) {

  case '/':
    echo $templates->render('etusivu');
    break;

  case '/kurssit':
  case '/tapahtumat':
    require_once MODEL_DIR . 'kurssi.php';
    $kurssit = haeKurssit();
    echo $templates->render('tapahtumat', ['kurssit' => $kurssit]);
    break;

  case '/kurssi':
    require_once MODEL_DIR . 'kurssi.php';
    require_once MODEL_DIR . 'kurssi_ilmoittautuminen.php';

    $kurssi = haeKurssi($_GET['id'] ?? null);

    if ($kurssi) {
      if ($loggeduser) {
        $ilmoittautuminen = haeKurssiIlmoittautuminen(
          $loggeduser['idhenkilo'],
          $kurssi['idkurssi']
        );
      } else {
        $ilmoittautuminen = NULL;
      }

      $ilmoittautuneet = haeKurssiIlmoittautuneet($kurssi['idkurssi']);

      echo $templates->render('kurssi', [
        'kurssi'           => $kurssi,
        'ilmoittautuminen' => $ilmoittautuminen,
        'ilmoittautuneet'  => $ilmoittautuneet,
        'loggeduser'       => $loggeduser
      ]);
    } else {
      echo $templates->render('tapahtumanotfound');
    }
    break;

  case '/kurssi_ilmoittaudu':
    if ($_GET['id']) {
      require_once MODEL_DIR . 'kurssi_ilmoittautuminen.php';
      $idkurssi = $_GET['id'];
      if ($loggeduser) {
        lisaaKurssiIlmoittautuminen($loggeduser['idhenkilo'], $idkurssi);
      }
      header("Location: kurssi?id=$idkurssi");
    } else {
      header("Location: kurssit");
    }
    break;

  case '/kurssi_peru':
    if ($_GET['id']) {
      require_once MODEL_DIR . 'kurssi_ilmoittautuminen.php';
      $idkurssi = $_GET['id'];
      if ($loggeduser) {
        poistaKurssiIlmoittautuminen($loggeduser['idhenkilo'], $idkurssi);
      }
      header("Location: kurssi?id=$idkurssi");
    } else {
      header("Location: kurssit");
    }
    break;

  case '/tapahtuma':
    require_once MODEL_DIR . 'tapahtuma.php';
    require_once MODEL_DIR . 'ilmoittautuminen.php';
    $tapahtuma = haeTapahtuma($_GET['id']);
    if ($tapahtuma) {
      if ($loggeduser) {
        $ilmoittautuminen = haeIlmoittautuminen($loggeduser['idhenkilo'], $tapahtuma['idtapahtuma']);
      } else {
        $ilmoittautuminen = NULL;
      }
      $ilmoittautuneet = haeIlmoittautuneet($tapahtuma['idtapahtuma']);

      echo $templates->render('tapahtuma', [
        'tapahtuma'        => $tapahtuma,
        'ilmoittautuminen' => $ilmoittautuminen,
        'ilmoittautuneet'  => $ilmoittautuneet,
        'loggeduser'       => $loggeduser
      ]);
    } else {
      echo $templates->render('tapahtumanotfound');
    }
    break;

  case '/lisaa_tili':
    if (isset($_POST['laheta'])) {
      $formdata = cleanArrayData($_POST);
      require_once CONTROLLER_DIR . 'tili.php';
      $tulos = lisaaTili($formdata, $config['urls']['baseUrl']);

      if ($tulos['status'] == "200") {
        echo $templates->render('tili_luotu', ['formdata' => $formdata]);
        break;
      }
      echo $templates->render('lisaa_tili', ['formdata' => $formdata, 'error' => $tulos['error']]);
      break;
    } else {
      echo $templates->render('lisaa_tili', ['formdata' => [], 'error' => []]);
      break;
    }

  case "/kirjaudu":
    if (isset($_POST['laheta'])) {
      require_once CONTROLLER_DIR . 'kirjaudu.php';
      if (tarkistaKirjautuminen($_POST['email'], $_POST['salasana'])) {
        require_once MODEL_DIR . 'henkilo.php';
        $user = haeHenkilo($_POST['email']);
        if ($user['vahvistettu']) {
          session_regenerate_id();
          $_SESSION['user']  = $user['email'];
          $_SESSION['admin'] = $user['admin'];
          header("Location: " . $config['urls']['baseUrl']);
        } else {
          echo $templates->render('kirjaudu', [
            'error' => ['virhe' => 'Tili on vahvistamatta! Ole hyvä, ja vahvista tili sähköpostissa olevalla linkillä.']
          ]);
        }

      } else {
        echo $templates->render('kirjaudu', [
          'error' => ['virhe' => 'Väärä käyttäjätunnus tai salasana!']
        ]);
      }
    } else {
      echo $templates->render('kirjaudu', ['error' => []]);
    }
    break;

  case "/logout":
    require_once CONTROLLER_DIR . 'kirjaudu.php';
    logout();
    header("Location: " . $config['urls']['baseUrl']);
    break;

  case '/ilmoittaudu':
    if ($_GET['id']) {
      require_once MODEL_DIR . 'ilmoittautuminen.php';
      $idtapahtuma = $_GET['id'];
      if ($loggeduser) {
        lisaaIlmoittautuminen($loggeduser['idhenkilo'], $idtapahtuma);
      }
      header("Location: tapahtuma?id=$idtapahtuma");
    } else {
      header("Location: tapahtumat");
    }
    break;

  case '/peru':
    if ($_GET['id']) {
      require_once MODEL_DIR . 'ilmoittautuminen.php';
      $idtapahtuma = $_GET['id'];
      if ($loggeduser) {
        poistaIlmoittautuminen($loggeduser['idhenkilo'], $idtapahtuma);
      }
      header("Location: tapahtuma?id=$idtapahtuma");
    } else {
      header("Location: tapahtumat");
    }
    break;

  case "/vahvista":
    if (isset($_GET['key'])) {
      $key = $_GET['key'];
      require_once MODEL_DIR . 'henkilo.php';
      if (vahvistaTili($key)) {
        echo $templates->render('tili_aktivoitu');
      } else {
        echo $templates->render('tili_aktivointi_virhe');
      }
    } else {
      header("Location: " . $config['urls']['baseUrl']);
    }
    break;

  case "/tilaa_vaihtoavain":
    $formdata = cleanArrayData($_POST);
    if (isset($formdata['laheta'])) {
      require_once MODEL_DIR . 'henkilo.php';
      $user = haeHenkilo($formdata['email']);
      if ($user) {
        require_once CONTROLLER_DIR . 'tili.php';
        $tulos = luoVaihtoavain($formdata['email'], $config['urls']['baseUrl']);
        if ($tulos['status'] == "200") {
          echo $templates->render('tilaa_vaihtoavain_lahetetty');
          break;
        }
        echo $templates->render('virhe');
        break;
      } else {
        echo $templates->render('tilaa_vaihtoavain_lahetetty');
        break;
      }
    } else {
      echo $templates->render('tilaa_vaihtoavain_lomake');
    }
    break;

  case "/reset":
    $resetkey = $_GET['key'];

    require_once MODEL_DIR . 'henkilo.php';
    $rivi = tarkistaVaihtoavain($resetkey);
    if ($rivi) {
      if ($rivi['aikaikkuna'] < 0) {
        echo $templates->render('reset_virhe');
        break;
      }
    } else {
      echo $templates->render('reset_virhe');
      break;
    }

    $formdata = cleanArrayData($_POST);
    if (isset($formdata['laheta'])) {
      require_once CONTROLLER_DIR . 'tili.php';
      $tulos = resetoiSalasana($formdata, $resetkey);
      if ($tulos['status'] == "200") {
        echo $templates->render('reset_valmis');
        break;
      }
      echo $templates->render('reset_lomake', ['error' => $tulos['error']]);
      break;

    } else {
      echo $templates->render('reset_lomake', ['error' => '']);
      break;
    }

    break;

  case '/lisaa_kurssi':
    if (empty($loggeduser) || empty($loggeduser['admin'])) {
      echo $templates->render('admin_ei_oikeuksia');
      break;
    }

    require_once MODEL_DIR . 'kurssi.php';

    if (isset($_POST['laheta'])) {
      $formdata = cleanArrayData($_POST);
      lisaaKurssi($formdata);
      header("Location: kurssit");
      exit;
    }

    echo $templates->render('lisaa_kurssi');
    break;

  case '/admin':
    if (!empty($loggeduser['admin'])) {
      echo $templates->render('admin', ['loggeduser' => $loggeduser]);
    } else {
      echo $templates->render('admin_ei_oikeuksia');
    }
    break;

  default:
    echo $templates->render('notfound');
}

?>
