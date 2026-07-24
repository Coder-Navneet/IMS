<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://kit.fontawesome.com/6f6f092acc.js" crossorigin="anonymous"></script>
</head>

<body class="">
    <?php include "include/header.php" ?>

    <div class="hero ">
        <div class="">

            <?php include   "./sidemenu.php" ?>
        </div>

        <div class="w-100">

            <?php
            if (isset($_GET['product'])) {
                include "product.php";
            } else if (isset($_GET['categories'])) {
                include 'categories.php';
            } else if (isset($_GET['stock'])) {
                include 'stock.php';
            } else if (isset($_GET['transactions'])) {
                include 'transactions.php';
            } else {
                include "dashboard.php";
            }
            ?>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>