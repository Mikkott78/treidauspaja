<?php $this->layout('template', ['title' => 'Lisää kurssi']) ?>

<h1>Lisää kurssi</h1>

<form method="post">
  <div>
    <label>Nimi</label>
    <input type="text" name="nimi" required>
  </div>

  <div>
    <label>Kuvaus</label>
    <input type="text" name="kuvaus" required>
  </div>

  <div>
    <label>Alkaa</label>
    <input type="date" name="alkaa" required>
  </div>

  <div>
    <label>Loppuu</label>
    <input type="date" name="loppuu" required>
  </div>

  <input type="submit" name="laheta" value="Tallenna kurssi">
</form>
