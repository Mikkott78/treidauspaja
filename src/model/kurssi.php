<?php

require_once HELPERS_DIR . 'DB.php';

function haeKurssit() {
  return DB::run('SELECT * FROM kurssi ORDER BY alkaa;')->fetchAll();
}

function haeKurssi($id) {
  return DB::run('SELECT * FROM kurssi WHERE idkurssi = ?;', [$id])->fetch();
}

function lisaaKurssi($data) {
  DB::run(
    'INSERT INTO kurssi (nimi, kuvaus, alkaa, loppuu) VALUES (?, ?, ?, ?)',
    [$data['nimi'], $data['kuvaus'], $data['alkaa'], $data['loppuu']]
  );
}
