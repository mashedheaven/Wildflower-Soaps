<?php
session_start();
include_once 'server_connection.php';
include_once 'soap_helpers.php';

$conn = OpenCon();
$soaps = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM soapinfo"), MYSQLI_ASSOC);
$clients = mysqli_fetch_all(mysqli_query($conn, "SELECT imglink FROM client"), MYSQLI_ASSOC);
CloseCon($conn);

$values = array(
    array('bx-leaf', 'Natural', 'Plant oils, botanicals and essential oils'),
    array('bx-recycle', 'Eco-friendly', 'Biodegradable, recycled packaging'),
    array('bx-heart', 'Cruelty-free', 'Never tested on animals'),
    array('bx-hand', 'Handmade', 'Small batches, traditional methods'),
);

$wf_title = 'Wildflower Soap';
$wf_photo_header = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'head.inc'; ?>
    <link rel="stylesheet" href="homestyle.css">
</head>
<body>
    <?php include 'header.inc'; ?>

    <main>
    <!-- homepage -->
    <section class="home">
        <img class="home-photo" src="images/herohomebtm.jpg" alt="A cut bar of soap with dried rosebuds on cream paper">
        <div class="wrap home-inner">
            <div class="glass home-text">
                <span class="label moss">Welcome to Wildflower Soap</span>
                <h1 class="display">Botanical soap, handmade with <em>love</em> &amp; labour.</h1>
                <p>Vegan artisan soap, handcrafted in Singapore in small batches.</p>
                <div class="home-btns">
                    <a href="shop.php" class="btn btn-primary">Shop now <i class='bx bx-right-arrow-alt'></i></a>
                    <a href="aboutus.php" class="btn btn-light">Our story</a>
                </div>
            </div>

            <?php if (!empty($soaps)): $pick = $soaps[0]; ?>
            <a href="<?php echo wf_e(wf_soap_link($pick['name'])); ?>" class="glass home-pick hide-sm">
                <img src="<?php echo wf_e(trim($pick['imglink'])); ?>" alt="">
                <span>
                    <span class="label moss">From the collection</span>
                    <span class="home-pick-name"><?php echo wf_e($pick['name']); ?></span>
                    <span class="home-pick-price"><?php echo wf_money($pick['price']); ?></span>
                </span>
                <i class='bx bx-right-arrow-alt'></i>
            </a>
            <?php endif; ?>
        </div>
    </section>

    <section class="wrap promises" aria-label="What goes into every bar">
        <ul>
            <?php foreach ($values as $value): ?>
            <li>
                <span class="promise-icon"><i class='bx <?php echo $value[0]; ?>'></i></span>
                <span><b><?php echo $value[1]; ?></b><?php echo $value[2]; ?></span>
            </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="wrap product">
        <div class="product-head">
            <div>
                <span class="label">Our collection</span>
                <h2 class="section-title">Fresh off the drying rack</h2>
            </div>
            <div class="product-controls">
                <a href="shop.php">See all <?php echo count($soaps); ?> soaps</a>
                <button type="button" class="pre-btn" aria-label="Previous soaps"><i class='bx bx-chevron-left'></i></button>
                <button type="button" class="nxt-btn" aria-label="Next soaps"><i class='bx bx-chevron-right'></i></button>
            </div>
        </div>
        <div class="products">
            <?php foreach ($soaps as $row) wf_soap_card($row); ?>
        </div>
    </section>

    <section class="wrap home-bottom">
        <div class="panel story">
            <div class="story-photo">
                <img src="images/aboutusbg.jpg" alt="Seven soap bars lined up on white marble" loading="lazy">
            </div>
            <div class="story-text">
                <span class="label">Since 2019</span>
                <h2 class="section-title">Vegan artisan soap, handcrafted in Singapore in small batches.</h2>
                <p>We make our soaps by hand using traditional methods, with plant-based oils, botanicals and essential oils that nourish your skin and senses. Each bar is unique and crafted with care.</p>
                <div><a href="aboutus.php" class="btn btn-ghost">Read our story <i class='bx bx-right-arrow-alt'></i></a></div>
            </div>
        </div>
    </section>

    <?php if (!empty($clients)): ?>
    <section class="wrap clients">
        <div>
            <span class="label">Trusted by</span>
            <h2 class="our-clients">Our clients</h2>
        </div>
        <ul class="client-list">
            <?php foreach ($clients as $client): ?>
            <li class="client-image"><img src="<?php echo wf_e(trim($client['imglink'])); ?>" alt="" loading="lazy"></li>
            <?php endforeach; ?>
        </ul>
    </section>
    <?php endif; ?>
    </main>

    <?php include 'footer.inc'; ?>
    <script src="script.js"></script>
</body>
</html>
