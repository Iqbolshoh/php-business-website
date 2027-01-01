<?php include 'check.php'; ?>
<?php
// Dashboard cards show live counts from the database.
$countOf = fn($sql) => (int) ($query->eQuery($sql)[0]['total'] ?? 0);
$cards = [
    ['label' => 'Products', 'count' => $countOf('SELECT COUNT(*) AS total FROM products'), 'icon' => 'fas fa-box-open', 'color' => 'bg-info', 'url' => 'products.php'],
    ['label' => 'Categories', 'count' => $countOf('SELECT COUNT(*) AS total FROM category'), 'icon' => 'fas fa-tags', 'color' => 'bg-success', 'url' => 'category.php'],
    ['label' => 'Unread messages', 'count' => $countOf("SELECT COUNT(*) AS total FROM messages WHERE status = 'no_checked'"), 'icon' => 'fas fa-envelope', 'color' => 'bg-warning', 'url' => 'messages.php'],
    ['label' => 'Banners', 'count' => $countOf('SELECT COUNT(*) AS total FROM banners'), 'icon' => 'fas fa-images', 'color' => 'bg-danger', 'url' => 'banner.php'],
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link href="../favicon.ico" rel="icon">
    <!-- css -->
    <?php include 'includes/css.php'; ?>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/header.php' ?>
        <div class="content-wrapper">

            <section class="content">
                <div class="container-fluid">

                    <div class="row">
                        <?php foreach ($cards as $card): ?>
                            <div class="col-lg-3 col-6">
                                <div class="small-box <?= $card['color'] ?>">
                                    <div class="inner">
                                        <h3><?= (int) $card['count'] ?></h3>
                                        <p><?= e($card['label']) ?></p>
                                    </div>
                                    <div class="icon">
                                        <i class="<?= $card['icon'] ?>"></i>
                                    </div>
                                    <a href="<?= $card['url'] ?>" class="small-box-footer">Manage <i
                                            class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </section>
        </div>

        <?php include 'includes/footer.php'; ?>
    </div>

    <!-- SCRIPTS -->
    <?php include 'includes/js.php' ?>
</body>

</html>