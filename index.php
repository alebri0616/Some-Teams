<?php
require  __DIR__ . ('/data.php');


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-6">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=BBH+Sans+Bogle&display=swap" rel="stylesheet">
</head>
<body>
   <nav>
       <div class="element">
       <b> <a href="index.php">Home</a></b>
     </div>
     <div class="element">
        <b><a href= "about.php">About</a></b>
     </div>
   </nav>
    <header>
     <div class="header_image">
<b><h1>Womens Champions League</h1></b>
     </div>
    </header>
    <div class="container">
       <?php foreach ($teams as $team => $value) {
          ?> <div class="card"><img src= <?php echo ($value['logo'])?> alt=<?php echo $team ?>>
          <div class="container2">
            
          <p>
            League:  <b><?php echo ($value['league']) ?></b>
          </p>
         <p>
            Ranking: <b><?php echo ($value['uefa-coefficient-ranking']) ?></b>
          </p>
           <p>
            City: <b><?php echo ($value['city']) ?></b>
          </p>
         <p>
            Official Site: <a href=<?php echo ($value['url'])   ?>><?php echo ($value['url']) ?></a>
          </p>
          Opponent:
          <br>
            <?php foreach ($value['opponents'] as $opponentValue) {
                echo "<br>" . $opponentValue;
            }
            ?>
          </div>

          </div><?php
       }
       ?>
    </div>
    <footer>
     &copy; Womens Champions League
    </footer>
</body>
</html>