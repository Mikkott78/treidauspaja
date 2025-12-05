<?php

require_once HELPERS_DIR . 'DB.php';

function haeKurssit() {
  return DB::run('SELECT * FROM kurssi ORDER BY alkaa;')->fetchAll();
}

function haeKurssi($id) {
  return DB::run('SELECT * FROM kurssi WHERE idkurssi = ?;', [$id])->fetch();
}

?>
