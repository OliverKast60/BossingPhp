<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cours.css">
    <title>Document</title>
</head>
<body>
    <h1>Inclures les pages php</h1>
    <?php 
        echo "<h2>Menus avec include</h2>";
        include 'menu.php';

        echo "<h2>Menus avec include_once</h2>";
        include_once 'menu.php';

        echo "<h2>Menus avec require</h2>";
        require 'menu.php';

        echo "<h2>Menus avec require_once</h2>";
        require_once 'menu.php';

    ?>
</body>
</html>
