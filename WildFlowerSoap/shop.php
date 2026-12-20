<?php
session_start();
include_once 'server_connection.php';
include_once 'soap_helpers.php';

$conn = OpenCon();
$soaps = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM soapinfo"), MYSQLI_ASSOC);
CloseCon($conn);

$wf_title = 'Shop · Wildflower Soap';
$wf_nav = 'Shop';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'head.inc'; ?>
    <link rel="stylesheet" href="shopstyle.css">
</head>
<body>
    <?php include 'header.inc'; ?>

    <main>
    <!-- shop -->
    <section class="wrap home-shop">
        <div class="home-shop-photo">
            <img src="images/heroshop.jpg" alt="A hand holding a soft lather against a pale background">
            <div class="glass home-text-shop">
                <span class="label moss">Browse and explore</span>
                <h1 class="display">Shop our soaps</h1>
                <p><?php echo count($soaps); ?> botanical bars, handmade with love &amp; labour.</p>
            </div>
        </div>
    </section>

    <section class="wrap shop-tools" aria-label="Search and sort">
        <label class="tool" id="soap-search">
            <i class='bx bx-search'></i>
            <span class="sr-only">Search soaps</span>
            <input type="search" id="search-input" placeholder="Search soaps" value="<?php echo wf_e(isset($_GET['q']) ? $_GET['q'] : ''); ?>">
        </label>
        <label class="tool">
            <span class="tool-name">Sort</span>
            <select id="sort-select">
                <option value="">Featured</option>
                <option value="low">Price, low to high</option>
                <option value="high">Price, high to low</option>
                <option value="name">Name, A to Z</option>
            </select>
        </label>
    </section>

    <section class="wrap">
        <div class="soap-grid products" id="soap-grid">
            <?php foreach ($soaps as $row) wf_soap_card($row); ?>
        </div>
        <p class="no-match" id="no-match" hidden>No soaps match that search. <button type="button" id="clear-search">Show all soaps</button></p>
    </section>
    </main>

    <?php include 'footer.inc'; ?>

    <script>
        // search and sort the cards already on the page
        const grid = document.getElementById('soap-grid');
        const cards = [...grid.querySelectorAll('.soap-card')];
        const searchInput = document.getElementById('search-input');
        const sortSelect = document.getElementById('sort-select');
        const noMatch = document.getElementById('no-match');

        function refreshShop() {
            const words = searchInput.value.trim().toLowerCase();
            let shown = 0;
            cards.forEach(card => {
                const hit = card.textContent.toLowerCase().includes(words);
                card.hidden = !hit;
                if (hit) shown++;
            });
            noMatch.hidden = shown > 0;

            const order = [...cards];
            const price = card => parseFloat(card.dataset.price);
            if (sortSelect.value === 'low') order.sort((a, b) => price(a) - price(b));
            if (sortSelect.value === 'high') order.sort((a, b) => price(b) - price(a));
            if (sortSelect.value === 'name') order.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name));
            order.forEach(card => grid.appendChild(card));
        }

        searchInput.addEventListener('input', refreshShop);
        sortSelect.addEventListener('change', refreshShop);
        document.getElementById('clear-search').addEventListener('click', () => {
            searchInput.value = '';
            refreshShop();
            searchInput.focus();
        });
        if (location.hash === '#soap-search') searchInput.focus();
        refreshShop();
    </script>
</body>
</html>
