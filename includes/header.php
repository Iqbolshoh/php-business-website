<?php
// Contact details shared by the header and the footer.
$contact_boxData = $query->select('contact_box', '*', 'ORDER BY id');
$contactData = $query->select('contact');

$siteAddress = $contact_boxData[0]['value'] ?? '';
$sitePhone = $contact_boxData[1]['value'] ?? '';
$sitePhoneLink = preg_replace('/[^\d+]/', '', $sitePhone);
$siteEmail = $contact_boxData[2]['value'] ?? '';

$socialBases = [
    'twitter' => ['https://twitter.com/', 'bi-twitter-x'],
    'facebook' => ['https://facebook.com/', 'bi-facebook'],
    'instagram' => ['https://instagram.com/', 'bi-instagram'],
    'linkedin' => ['https://linkedin.com/in/', 'bi-linkedin'],
];
$socialLinks = [];
foreach ($socialBases as $network => [$base, $icon]) {
    $handle = trim((string) ($contactData[0][$network] ?? ''));
    if ($handle !== '') {
        $socialLinks[$network] = ['url' => $base . rawurlencode($handle), 'icon' => $icon];
    }
}
?>

<header id="header" class="header sticky-top">

    <div class="topbar d-flex align-items-center dark-background">
        <div class="container d-flex justify-content-center justify-content-md-between">
            <div class="contact-info d-flex align-items-center">
                <i class="bi bi-envelope d-flex align-items-center">
                    <a href="mailto:<?= e($siteEmail) ?>"><?= e($siteEmail) ?></a>
                </i>
                <i class="bi bi-phone d-flex align-items-center ms-4">
                    <span>
                        <a href="tel:<?= e($sitePhoneLink) ?>"><?= e($sitePhone) ?></a>
                    </span>
                </i>
            </div>
            <div class="social-links d-none d-md-flex align-items-center">
                <?php foreach ($socialLinks as $network => $link): ?>
                    <a href="<?= e($link['url']) ?>" class="<?= $network ?>" aria-label="<?= ucfirst($network) ?>"><i class="bi <?= $link['icon'] ?>"></i></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="branding">
        <div class="container position-relative d-flex align-items-center justify-content-between">
            <a href="./" class="logo d-flex align-items-center">
                <h1 class="sitename">Iqbolshoh<br></h1>
            </a>

            <?php $current_page = basename($_SERVER['PHP_SELF']); ?>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="./" class="<?= ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="about.php" class="<?= ($current_page == 'about.php') ? 'active' : ''; ?>">About Us</a></li>
                    <li><a href="services.php" class="<?= ($current_page == 'services.php') ? 'active' : ''; ?>">Services</a></li>
                    <li><a href="products.php" class="<?= ($current_page == 'products.php') ? 'active' : ''; ?>">Products</a></li>
                    <li><a href="contact.php" class="<?= ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

        </div>
    </div>

</header>
