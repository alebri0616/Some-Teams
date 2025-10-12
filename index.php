<?php include __DIR__ . '/header.php'; 

?>
    <div class="container">
       <?php foreach ($teams as $team => $value) {
          ?> <div class="card"><img src= <?php echo ($value['logo'])?> alt=<?php echo $team ?>>
          
          <div class="container2">
            
          <p>
            <u>League</u> <br> <b><?php echo ($value['league']) ?></b>
          </p>
         <p>
            <u>Ranking</u> <br> <b><?php echo ($value['uefa-coefficient-ranking']) ?></b>
          </p>
           <p>
            <u>City</u> <br> <b><?php echo ($value['city']) ?></b>
          </p>
         <p>
            <u>Official Site</u> <br> <a href=<?php echo ($value['url'])   ?>><?php echo ($value['url']) ?></a>
          </p>
          <div class="opponentslist">
           <u>Upcoming Opponents</u>
          <br>
            <?php foreach ($value['opponents'] as $opponentValue) {
                echo "<br>" . $opponentValue;
            }
            ?>
          </div>
            </div>
          </div><?php
       }
       ?>
    </div>
    <?php include __DIR__ . '/footer.php'; 

?>
   