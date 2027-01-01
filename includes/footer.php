<footer id="footer" class="footer position-relative dark-background">

    <div class="container footer-top">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6 col-sm-12 footer-about mb-4">
                <a href="./" class="d-flex align-items-center">
                    <span class="sitename">Iqbolshoh</span>
                </a>
                <div class="footer-contact pt-3">
                    <p><strong>Location:</strong> <?= e($siteAddress) ?></p>
                    <p class="mt-3"><strong>Phone:</strong> <a href="tel:<?= e($sitePhoneLink) ?>"><?= e($sitePhone) ?></a></p>
                    <p><strong>Email:</strong> <a href="mailto:<?= e($siteEmail) ?>"><?= e($siteEmail) ?></a></p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 footer-links mb-4">
                <h4>Useful Links</h4>
                <ul>
                    <li><i class="bi bi-chevron-right"></i> <a href="./">Home</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="about.php">About Us</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="products.php">Products</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="services.php">Services</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="contact.php">Contact</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-12 footer-follow mb-4">
                <h4>Follow Us</h4>
                <p>We will keep you updated with the latest products and offers. Follow us on social media!</p>
                <div class="social-links d-flex">
                    <?php foreach ($socialLinks as $network => $link): ?>
                        <a href="<?= e($link['url']) ?>" target="_blank" rel="noopener" aria-label="<?= ucfirst($network) ?>"><i class="bi <?= $link['icon'] ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span> <strong class="px-1 sitename"> <a href="https://iqbolshoh.uz/"> Iqbolshoh.uz</a></strong> <span>All rights reserved</span></p>
    </div>

    <style>
        footer .sitename {
            color: var(--accent-color);
        }

        .footer .footer-about .footer-contact a {
            color: inherit;
            font-size: inherit;
            font-weight: inherit;
            font-family: inherit;
        }

        .footer .footer-about .footer-contact a:hover {
            color: var(--accent-color);
        }
    </style>

</footer>