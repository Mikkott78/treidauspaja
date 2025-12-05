<?php $this->layout('template', ['title' => 'Kurssit']) ?>

<h1>Kurssit</h1>

<div class="tapahtumat">
<?php foreach ($kurssit as $k): ?>

  <?php
    $start = new DateTime($k['alkaa']);
    $end   = new DateTime($k['loppuu']);
  ?>

  <div>
    <div><?= $this->e($k['nimi']) ?></div>
    <div><?= $start->format('j.n.Y') ?> - <?= $end->format('j.n.Y') ?></div>
    <div><a href="kurssi?id=<?= $k['idkurssi'] ?>" class="button">Tiedot</a></div>
  </div>

<?php endforeach; ?>
</div>
