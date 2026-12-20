<?php
// Footer, the phone tab bar, and the menu toggle.
// A page with its own sticky action bar on phones sets $wf_hide_tabbar = true.
include_once 'soap_helpers.php';
$wf_nav = isset($wf_nav) ? $wf_nav : '';
$wf_bag = wf_bag_count();
$wf_here = basename($_SERVER['PHP_SELF']);
?>
<footer class="site-footer">
    <div class="wrap footer-info">
        <div class="first-info">
            <?php echo wf_wordmark(true); ?>
            <p>Vegan botanical soap, handmade in small batches in Singapore.</p>
            <p>10 Dover Drive, Singapore 138683<br>+65 9313 4274<br><a href="mailto:info@wildflower.com">info@wildflower.com</a></p>
        </div>

        <div class="footer-col">
            <h4>Shop</h4>
            <a href="shop.php">All soaps</a>
            <a href="cart-page.php">Your bag</a>
        </div>

        <div class="footer-col">
            <h4>Help</h4>
            <a href="contact.php">Contact us</a>
            <a href="aboutus.php">Our story</a>
        </div>

        <div class="footer-col">
            <h4>Account</h4>
            <a href="login.html">Log in</a>
            <a href="signup.html">Create account</a>
        </div>
    </div>

    <div class="wrap end-text">
        <span>© 2020 Wildflower Soap. All rights reserved. Designed by Tong Lee Millionaire.</span>
        <span class="mono">Natural · Eco-friendly · Cruelty-free</span>
    </div>
</footer>

<?php if (empty($wf_hide_tabbar)): ?>
<nav class="glass tabbar" aria-label="Phone">
    <?php
        $wf_tabs = array(
            array('Home', 'bx-home-alt', 'home.php'),
            array('Shop', 'bx-grid-alt', 'shop.php'),
            array('Bag', 'bx-shopping-bag', 'cart-page.php'),
            array('You', 'bx-user', 'login.html'),
        );
        foreach ($wf_tabs as $tab):
            $on = $wf_here === $tab[2] || ($tab[0] === 'Shop' && $wf_here === 'template-product.php');
    ?>
        <a href="<?php echo $tab[2]; ?>" class="<?php echo $on ? 'on' : ''; ?>"<?php echo $on ? ' aria-current="page"' : ' aria-label="' . $tab[0] . '"'; ?>>
            <i class='bx <?php echo $tab[1]; ?>'></i><?php if ($on) echo $tab[0]; ?>
            <?php if ($tab[0] === 'Bag' && !$on && $wf_bag > 0): ?><span class="bag-count"><?php echo $wf_bag; ?></span><?php endif; ?>
        </a>
    <?php endforeach; ?>
</nav>
<?php endif; ?>

<script>
    // phone menu
    const phoneMenu = document.getElementById('phone-menu');
    const menuOpen = document.getElementById('menu-open');
    function toggleMenu(show) {
        phoneMenu.hidden = !show;
        menuOpen.setAttribute('aria-expanded', show);
        document.body.classList.toggle('menu-up', show);
        (show ? document.getElementById('menu-close') : menuOpen).focus();
    }
    menuOpen.addEventListener('click', () => toggleMenu(true));
    document.getElementById('menu-close').addEventListener('click', () => toggleMenu(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !phoneMenu.hidden) toggleMenu(false);
    });
</script>
