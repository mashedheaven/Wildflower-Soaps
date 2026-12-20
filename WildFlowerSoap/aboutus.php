<?php
session_start();
include_once 'soap_helpers.php';

$creators = array(
    array('images/owner1.jpg', 'Rizz'),
    array('images/owner2.jpg', 'Daf'),
    array('images/owner3.jpg', 'Gocool'),
    array('images/owner4.jpg', 'Ang Ku Kuat'),
);
$values = array(
    array('bx-leaf', 'Natural', 'We use only natural and organic ingredients that are safe for your skin and health. We avoid synthetic fragrances, colours, preservatives and other harsh chemicals.'),
    array('bx-recycle', 'Eco-friendly', 'We care about the environment and strive to minimise our impact on it. We use biodegradable packaging, recycled materials and renewable resources, and support local farmers and suppliers who practise sustainable agriculture.'),
    array('bx-heart', 'Cruelty-free', 'We love animals and do not test our products on them. We also do not use any animal-derived ingredients or products that are tested on animals by other companies.'),
    array('bx-hand', 'Handmade', 'We make our soaps by hand in small batches using traditional methods. Each soap is unique and crafted with care and attention to detail.'),
);

$wf_title = 'Our story · Wildflower Soap';
$wf_nav = 'Our story';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'head.inc'; ?>
    <link rel="stylesheet" href="aboutusstyle.css">
</head>
<body>
    <?php include 'header.inc'; ?>

    <main>
    <!-- about us -->
    <section class="wrap about-hero">
        <div class="about-photo">
            <img src="images/aboutusbg.jpg" alt="Seven soap bars lined up on white marble">
            <div class="glass about-card">
                <span class="label moss">Our story · since 2019</span>
                <h1 class="display">Soap that's good for you <em>and</em> the planet.</h1>
            </div>
        </div>
    </section>

    <section class="wrap story">
        <div class="story-lead">
            <span class="label">Our story</span>
            <p class="lead">Welcome to Wildflower, your online destination for natural and organic soaps. We are a small, friend-owned business based in Kallang Pudding, Singapore, passionate about creating high-quality products that are good for you and the planet.</p>
        </div>
        <div class="story-body">
            <p>We started Wildflower in 2019 after discovering the benefits of using natural ingredients for our skin and health. We wanted to share our love of soap making with others who appreciate handmade, eco-friendly and cruelty-free products. Our soaps are made with plant-based oils, botanicals, essential oils and other natural ingredients that nourish your skin and senses.</p>
            <p>At Wildflower, we believe that soap should be more than just a cleansing product. It should be a source of joy, relaxation and wellness. That's why we offer a variety of scents, colours, shapes and sizes to suit your preferences and needs.</p>
        </div>
    </section>

    <section class="wrap values">
        <div class="values-head">
            <span class="label">Our values</span>
            <h2 class="section-title">What guides our work</h2>
            <p>We are committed to providing you with the best quality products and service possible. We value your satisfaction, feedback and loyalty.</p>
        </div>
        <ul>
            <?php foreach ($values as $value): ?>
            <li class="panel">
                <span class="value-icon"><i class='bx <?php echo $value[0]; ?>'></i></span>
                <h3><?php echo $value[1]; ?></h3>
                <p><?php echo $value[2]; ?></p>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="wrap image">
        <span class="label">The people</span>
        <h2 class="section-title creator-img">Our creators</h2>
        <ul class="creators">
            <?php foreach ($creators as $creator): ?>
            <li>
                <img class="picture" src="<?php echo $creator[0]; ?>" alt="<?php echo $creator[1]; ?>" loading="lazy">
                <span class="glass"><?php echo $creator[1]; ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="wrap about-cta">
        <div class="cta-panel">
            <div>
                <span class="label">Say hello</span>
                <h2 class="section-title">We'd love to hear from you</h2>
                <p>Tel +65 9313 4274 · info@wildflower.com · facebook.com/wildflowersoap · instagram.com/wildflowersoap</p>
            </div>
            <div class="cta-btns">
                <a href="shop.php" class="btn btn-pollen shop-btn">Shop now <i class='bx bx-right-arrow-alt'></i></a>
                <a href="contact.php" class="btn btn-light">Contact us</a>
            </div>
        </div>
    </section>
    </main>

    <?php include 'footer.inc'; ?>
</body>
</html>
