<?php

require_once HELPERS_DIR . 'DB.php';

function haeKurssiIlmoittautuminen($idhenkilo, $idkurssi) {
  return DB::run(
    'SELECT * FROM kurssi_ilmoittautuminen WHERE idhenkilo = ? AND idkurssi = ?',
    [$idhenkilo, $idkurssi]
  )->fetch();
}

function haeKurssiIlmoittautuneet($idkurssi) {
  return DB::run(
    'SELECT h.nimi, h.discord
     FROM kurssi_ilmoittautuminen ki
     JOIN henkilo h ON h.idhenkilo = ki.idhenkilo
     WHERE ki.idkurssi = ?
     ORDER BY h.nimi',
    [$idkurssi]
  )->fetchAll();
}

function lisaaKurssiIlmoittautuminen($idhenkilo, $idkurssi) {
  DB::run(
    'INSERT INTO kurssi_ilmoittautuminen (idhenkilo, idkurssi) VALUES (?, ?)',
    [$idhenkilo, $idkurssi]
  );
  return DB::lastInsertId();
}

function poistaKurssiIlmoittautuminen($idhenkilo, $idkurssi) {
  return DB::run(
    'DELETE FROM kurssi_ilmoittautuminen WHERE idhenkilo = ? AND idkurssi = ?',
    [$idhenkilo, $idkurssi]
  )->rowCount();
}
