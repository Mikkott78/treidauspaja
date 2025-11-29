<?php

function lisaaTili($formdata, $baseurl = '') {

  // Tuodaan henkilo-mallin funktiot, joilla voidaan lisätä
  // henkilön tiedot tietokantaan.
  require_once MODEL_DIR . 'henkilo.php';

  // Alustetaan virhetaulukko, joka palautetaan lopuksi joko
  // tyhjänä tai virheillä täytettynä.
  $error = [];

  // Tarkistetaan onko nimi määritelty ja se täyttää mallin.
  if (!isset($formdata['nimi']) || !$formdata['nimi']) {
    $error['nimi'] = "Anna nimesi.";
  } else {
    if (!preg_match("/^[- '\p{L}]+$/u", $formdata["nimi"])) {
      $error['nimi'] = "Syötä nimesi ilman erikoismerkkejä.";
    }
  }

  // Tarkistetaan, että discord-tunnus on määritelty ja se on
  // muodossa tunnus#0000.
  if (!isset($formdata['discord']) || !$formdata['discord']) {
    $error['discord'] = "Anna discord-tunnuksesi muodossa tunnus#0000.";
  } else {
    if (!preg_match("/^.+#\d{4}$/", $formdata['discord'])) {
      $error['discord'] = "Discord-tunnuksesi muoto on virheellinen.";
    }
  }

  // Tarkistetaan, että sähköpostiosoite on määritelty, se on
  // oikeassa muodossa eikä jo käytössä.
  if (!isset($formdata['email']) || !$formdata['email']) {
    $error['email'] = "Anna sähköpostiosoitteesi.";
  } else {
    if (!filter_var($formdata['email'], FILTER_VALIDATE_EMAIL)) {
      $error['email'] = "Sähköpostiosoite on virheellisessä muodossa.";
    } else {
      if (haeHenkiloSahkopostilla($formdata['email'])) {
        $error['email'] = "Sähköpostiosoite on jo käytössä.";
      }
    }
  }

  // Jos virheitä löytyi, palautetaan 400 ja virhelista.
  if ($error) {
    return [
      "status" => 400,
      "data"   => $formdata,
      "error"  => $error
    ];
  }

  // Ei virheitä → lisätään tiedot tietokantaan.
  $nimi     = $formdata['nimi'];
  $email    = $formdata['email'];
  $discord  = $formdata['discord'];
  $salasana = password_hash($formdata['salasana1'], PASSWORD_DEFAULT);

  // Lisätään henkilö tietokantaan.
  $idhenkilo = lisaaHenkilo($nimi, $email, $discord, $salasana);

  // Jos lisäys ei onnistunut, palautetaan 500.
  if (!$idhenkilo) {
    return [
      "status" => 500,
      "data"   => $formdata
    ];
  }

  // Luodaan käyttäjälle aktivointiavain ja muodostetaan aktivointilinkki.
  require_once HELPERS_DIR . "secret.php";
  $avain = generateActivationCode($email);
  $url   = 'https://' . $_SERVER['HTTP_HOST'] . $baseurl . "/vahvista?key=$avain";

  // Päivitetään aktivointiavain tietokantaan ja lähetetään
  // käyttäjälle sähköpostia.
  if (paivitaVahvavain($email, $avain) && lahetaVahvavain($email, $url)) {
    return [
      "status" => 200,
      "id"     => $idhenkilo,
      "data"   => $formdata
    ];
  } else {
    return [
      "status" => 500,
      "data"   => $formdata
    ];
  }
}

function lahetaVahvavain($email, $url) {
  $message = "Hei!\n\n" .
             "Olet rekisteröitynyt Lanify-palveluun tällä\n" .
             "sähköpostiosoitteella. Klikkaamalla alla olevaa\n" .
             "linkkiä vahvistat käyttämäsi sähköpostiosoitteen\n" .
             "ja pääset käyttämään Lanify-palvelua.\n\n" .
             "$url\n\n" .
             "Jos et ole rekisteröitynyt Lanify palveluun, niin\n" .
             "silloin tämä sähköposti on tullut sinulle\n" .
             "vahingossa. Siinä tapauksessa ole hyvä ja\n" .
             "poista tämä viesti.\n\n" .
             "Terveisin, Lanify-palvelu";
  return mail($email, 'Lanify-tilin aktivointilinkki', $message);
}

function lahetaVaihtoavain($email,$url) {
  $message = "Hei!\n\n" .
             "Olet pyytänyt tilisi salasanan vaihtoa, klikkaamalla\n" .
             "alla olevaa linkkiä pääset vaihtamaan salasanasi.\n" .
             "Linkki on voimassa 30 minuuttia.\n\n" .
             "$url\n\n" .
             "Jos et ole pyytänyt tilisi salasanan vaihtoa, niin\n" .
             "voit poistaa tämän viestin turvallisesti.\n\n" .
             "Terveisin, Lanify-palvelu";
  return mail($email,'Lanify-tilin salasanan vaihtaminen',$message);
}

function luoVaihtoavain($email, $baseurl='') {

  // Luodaan käyttäjälle vaihtoavain ja muodostetaan
  // vaihtolinkki.
  require_once(HELPERS_DIR . "secret.php");
  $avain = generateResetCode($email);
  $url = 'https://' . $_SERVER['HTTP_HOST'] . $baseurl . "/reset?key=$avain";

  // Tuodaan henkilo-mallin funktiot, joilla voidaan lisätä
  // vaihtoavaimen tiedot kantaan.
  require_once(MODEL_DIR . 'henkilo.php');

  // Lisätään vaihtoavain tietokantaan ja lähetetään
  // käyttäjälle sähköpostia. Jos tämä onnistui, niin palautetaan
  // palautusarvona vaihtoavain ja sähköpostiosoite. Muuten
  // palautetaan virhekoodi, joka ilmoittaa, että jokin lisäyksessä
  // epäonnistui.
  if (asetaVaihtoavain($email,$avain) && lahetaVaihtoavain($email,$url)) {
    return [
      "status"   => 200,
      "email"    => $email,
      "resetkey" => $avain
    ];
  } else {
    return [
      "status" => 500,
      "email"   => $email
    ];
  }

}


?>
