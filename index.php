<?php
require  __DIR__ . ('/data.php');


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <header>
     <div class="element">
        <a href="index.php">Home</a>
     </div>
     <div class="element">
        <a href="about.php">About</a>
     </div>
    </header>
    <div>
    <img src=<?php echo $teams['Barcelona']['league']   ?> alt="image">
    </div>
    
</body>
</html>