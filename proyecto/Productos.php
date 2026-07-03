<?php 
$products= [ 'Televisor', 'Radio', 'Celular', 'Heladera', 'Cocina'
]
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
</head>
<body>
      <header>
        <h1>Beatifull Home Page</h1>
    </header>
    <main>
        <h2>List of Products</h2>
         <ul>
            <?php foreach($products as $produc): ?>
            <li><?= $produc ?></li>
            <?php endforeach; ?>
         </ul>
    </main>
    <footer>
        <p style="text-align: center;">2026 - Derechos reservados</p>
    </footer>
</body>
</html>