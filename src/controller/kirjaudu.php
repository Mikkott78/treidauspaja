<?php

function tarkistaKirjautuminen($email="", $salasana="") {

  // Haetaan käyttäjän tiedot sen sähköpostiosoitteella.
  require_once(MODEL_DIR . 'henkilo.php');
  $tiedot = haeHenkilo($email);   // palauttaa jo yhden rivin (fetch)

  // Tarkistetaan löytyikö käyttäjä ja täsmääkö salasana.
  if ($tiedot && password_verify($salasana, $tiedot['salasana'])) {
    return true;
  }

  // Käyttäjää ei löytynyt tai salasana oli väärin. 
  return false;
}

function logout() {

  $_SESSION = array();

  if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
      $params["path"], $params["domain"],
      $params["secure"], $params["httponly"]
    );
  }

  session_destroy();
}
?>
