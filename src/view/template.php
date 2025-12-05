<!DOCTYPE html>
<html lang="fi">
  <head>
    <title>treidauspaja - <?=$this->e($title)?></title>
    <link href="styles/styles.css" rel="stylesheet">
    <meta charset="UTF-8">    
  </head>
  <body>
        <header>
      <h1><a href="<?=BASEURL?>">TreidausPaja</a></h1>
      <div class="profile">
        <?php
          if (isset($_SESSION['user'])) {
            echo "<div>$_SESSION[user]</div>";
            echo "<div><a href='logout'>Kirjaudu ulos</a></div>";
            if (isset($_SESSION['admin']) && $_SESSION['admin']) {
              echo "<div><a href='admin'>Ylläpitosivut</a></div>";  
            }
          } else {
            echo "<div><a href='kirjaudu'>Kirjaudu</a></div>";
          }
        ?>
      </div>

    </header>


    <section>
      <?=$this->section('content')?>
    </section>
    <footer>
      <hr>
      <div>Treidauspaja by Mikko "MautonMansikka" Niemi</div>
    </footer>
  </body>
</html>
