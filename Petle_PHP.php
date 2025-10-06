<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petle</title>
</head>
<body>
    <?php
    for ($i=1; $i < 11; $i++) { 
      echo $i . "<br>";
    }

    echo "<br>";

    $j = 0;
    while ($j < 11) {
      echo $j . "<br>";
      $j++;
    }

    echo "<br>";

    $y = 1;
    do {
      echo $y . "<br>";
      $y++;
    } while ($y < 11);

    ?>
</body>
</html>