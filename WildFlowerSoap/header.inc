<?php
// Banner, glass header and the phone menu.
// Before including, a page can set $wf_nav ('Shop', 'Our story' or 'Contact') to mark its link,
// and $wf_photo_header = true when the header floats over a hero photo.
include_once 'soap_helpers.php';
$wf_nav = isset($wf_nav) ? $wf_nav : '';
$wf_bag = wf_bag_count();
$wf_links = array('Shop' => 'shop.php', 'Our story' => 'aboutus.php', 'Contact' => 'contact.php');
?>
<div class="masthead<?php echo !empty($wf_photo_header) ? ' on-photo' : ''; ?>">
    <div class="banner">
        <div class="wrap banner-content">
            <span>Islandwide delivery, free over <?php echo wf_money(WF_FREE_DELIVERY); ?></span>
            <span class="banner-dot" aria-hidden="true">✿</span>
            <span>Use code <code><?php echo WF_PROMO_CODE; ?></code> for 10% off</span>
        </div>
    </div>

    <header class="wrap site-header">
        <div class="glass header-bar">
            <?php echo wf_wordmark(); ?>

            <nav class="navbar" aria-label="Main">
                <?php foreach ($wf_links as $label => $href): ?>
                    <a href="<?php echo $href; ?>"<?php echo $wf_nav === $label ? ' aria-current="page"' : ''; ?>><?php echo $label; ?></a>
                <?php endforeach; ?>
            </nav>

            <div class="nav-icon">
                <a href="shop.php#soap-search" class="round hide-sm" aria-label="Search soaps"><i class='bx bx-search'></i></a>
                <a href="login.html" class="round hide-sm" aria-label="Your account"><i class='bx bx-user'></i></a>
                <a href="cart-page.php" class="round bag-btn" aria-label="Your bag, <?php echo $wf_bag; ?> items">
                    <i class='bx bx-shopping-bag'></i>
                    <?php if ($wf_bag > 0): ?><span class="bag-count"><?php echo $wf_bag; ?></span><?php endif; ?>
                </a>
                <button type="button" class="round show-sm" id="menu-open" aria-label="Open menu" aria-controls="phone-menu" aria-expanded="false"><i class='bx bx-menu-alt-right'></i></button>
            </div>
        </div>
    </header>
</div>

<div class="phone-menu" id="phone-menu" hidden>
    <div class="glass phone-menu-sheet">
        <div class="phone-menu-top">
            <?php echo wf_wordmark(); ?>
            <button type="button" class="round dark" id="menu-close" aria-label="Close menu"><i class='bx bx-x'></i></button>
        </div>
        <nav aria-label="Menu">
            <a href="shop.php">Shop all soaps <i class='bx bx-right-arrow-alt'></i></a>
            <a href="aboutus.php">Our story <i class='bx bx-right-arrow-alt'></i></a>
            <a href="contact.php">Contact <i class='bx bx-right-arrow-alt'></i></a>
            <a href="cart-page.php">Your bag <span class="mono"><?php echo $wf_bag; ?></span></a>
            <a href="login.html">Log in <i class='bx bx-right-arrow-alt'></i></a>
        </nav>
        <div class="phone-menu-foot">
            <div class="chips"><span>Natural</span><span>Eco-friendly</span><span>Cruelty-free</span></div>
            <p>10 Dover Drive, Singapore 138683<br>info@wildflower.com</p>
        </div>
    </div>
</div>
