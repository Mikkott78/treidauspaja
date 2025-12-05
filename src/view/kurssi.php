<?php $this->layout('template', ['title' => $kurssi['nimi']]) ?>

<?php
  $start = new DateTime($kurssi['alkaa']);
  $end   = new DateTime($kurssi['loppuu']);
?>

<h1><?= $this->e($kurssi['nimi']) ?></h1>
<div><?= nl2br($this->e($kurssi['kuvaus'])) ?></div>
<div>Alkaa: <?= $start->format('j.n.Y') ?></div>
<div>Loppuu: <?= $end->format('j.n.Y') ?></div>

<?php if ($loggeduser): ?>
  <?php if (!$ilmoittautuminen): ?>
    <div class="flexarea">
      <a href="kurssi_ilmoittaudu?id=<?= $kurssi['idkurssi'] ?>" class="button">Ilmoittaudu</a>
    </div>
  <?php else: ?>
    <div class="flexarea">
      <div>Olet ilmoittautunut kurssille.</div>
      <a href="kurssi_peru?id=<?= $kurssi['idkurssi'] ?>" class="button">Peru ilmoittautuminen</a>
    </div>
  <?php endif; ?>
<?php endif; ?>

<?php if (!empty($ilmoittautuneet)): ?>
  <h2>Ilmoittautuneet</h2>
  <ul>
    <?php foreach ($ilmoittautuneet as $ilm): ?>
      <li>
        <?= $this->e($ilm['nimi']) ?>
        (<?= $this->e($ilm['discord']) ?>)
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
