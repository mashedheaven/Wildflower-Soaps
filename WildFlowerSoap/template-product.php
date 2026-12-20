<?php
// Author: Rizwan Ahamed
session_start();
include_once 'server_connection.php';
include_once 'soap_helpers.php';

// the soap named in ?param=, plus a few others to suggest
$name = isset($_GET["param"]) ? $_GET["param"] : '';
$conn = OpenCon();
$row = wf_soap($conn, $name);
$others = array();
if ($row !== null) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM soapinfo WHERE name <> ? LIMIT 4");
    mysqli_stmt_bind_param($stmt, "s", $row['name']);
    mysqli_stmt_execute($stmt);
    $others = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}
$bag = wf_bag_totals(wf_bag_lines($conn));
CloseCon($conn);

$wf_title = ($row ? $row['name'] . ' · ' : '') . 'Wildflower Soap';
$wf_nav = 'Shop';
$wf_hide_tabbar = $row !== null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'head.inc'; ?>
    <link rel="stylesheet" href="template-product.css">
</head>
<body>
    <?php include 'header.inc'; ?>

    <main class="main-section">
    <?php if ($row === null): ?>
        <section class="wrap missing">
            <div class="panel">
                <span class="label">Not found</span>
                <h1 class="display">We couldn't find that soap</h1>
                <p>It may have sold out or been renamed.</p>
                <a href="shop.php" class="btn btn-primary">Back to the shop <i class='bx bx-right-arrow-alt'></i></a>
            </div>
        </section>
    <?php else: ?>
        <nav class="wrap crumbs" aria-label="Breadcrumb">
            <a href="home.php">Home</a> <span aria-hidden="true">/</span>
            <a href="shop.php">Shop</a> <span aria-hidden="true">/</span>
            <span aria-current="page"><?php echo wf_e($row['name']); ?></span>
        </nav>

        <section class="wrap product">
            <div class="imagedesContainer">
                <img src="<?php echo wf_e(trim($row['imglink'])); ?>" alt="<?php echo wf_e($row['name']); ?> soap bar">
                <div class="glass photo-chips">
                    <span><small>Made</small>By hand</span>
                    <span><small>Base</small>Plant oils</span>
                </div>
            </div>

            <div class="product-info">
                <span class="label moss">Vegan · handmade in Singapore</span>
                <h1 class="display"><?php echo wf_e($row['name']); ?></h1>
                <div class="product-price"><?php echo wf_money($row['price']); ?></div>
                <div class="descr">
                    <p><?php echo nl2br(wf_e($row['description'])); ?></p>
                </div>

                <form method="post" action="cart-page.php" class="add-row" id="add-form">
                    <input type="hidden" name="add" value="<?php echo wf_e($row['name']); ?>">
                    <div class="stepper" role="group" aria-label="Quantity">
                        <button type="button" data-step="-1" aria-label="One fewer"><i class='bx bx-minus'></i></button>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="99" aria-label="Quantity">
                        <button type="button" data-step="1" aria-label="One more"><i class='bx bx-plus'></i></button>
                    </div>
                    <button type="submit" class="btn btn-primary addtocart" data-price="<?php echo (float) $row['price']; ?>">
                        Add to bag · <span id="add-total"><?php echo wf_money($row['price']); ?></span> <i class='bx bx-shopping-bag'></i>
                    </button>
                </form>

                <div class="nudge-text delivery-note">
                    <i class='bx bxs-truck'></i>
                    <?php if ($bag['to_free'] > 0): ?>
                        <span>Add <?php echo wf_money($bag['to_free']); ?> more for free islandwide delivery.</span>
                    <?php else: ?>
                        <span>Your bag ships free, islandwide.</span>
                    <?php endif; ?>
                </div>

                <details class="more" open>
                    <summary>What it's made with <i class='bx bx-chevron-down'></i></summary>
                    <p>Plant-based oils, botanicals and essential oils. No synthetic fragrances, colours or harsh preservatives, and nothing tested on animals.</p>
                </details>
                <details class="more">
                    <summary>Delivery <i class='bx bx-chevron-down'></i></summary>
                    <p>Islandwide delivery across Singapore, free on orders over <?php echo wf_money(WF_FREE_DELIVERY); ?>. Wrapped in biodegradable, recycled packaging.</p>
                </details>
            </div>
        </section>

        <?php if (!empty($others)): ?>
        <section class="wrap pairs">
            <span class="label">You may also like</span>
            <h2 class="section-title">More from the collection</h2>
            <div class="soap-grid">
                <?php foreach ($others as $other) wf_soap_card($other); ?>
            </div>
        </section>
        <?php endif; ?>
    <?php endif; ?>
    </main>

    <?php include 'footer.inc'; ?>

    <?php if ($row !== null): ?>
    <script>
        // quantity stepper keeps the button total in step
        const quantity = document.getElementById('quantity');
        const addButton = document.querySelector('.addtocart');
        const addTotal = document.getElementById('add-total');
        const unitPrice = parseFloat(addButton.dataset.price);

        function showTotal() {
            const n = Math.min(99, Math.max(1, parseInt(quantity.value) || 1));
            quantity.value = n;
            const total = unitPrice * n;
            addTotal.textContent = 'S$' + (Number.isInteger(total) ? total : total.toFixed(2));
        }

        document.querySelectorAll('.stepper [data-step]').forEach(button => {
            button.addEventListener('click', () => {
                quantity.value = (parseInt(quantity.value) || 1) + parseInt(button.dataset.step);
                showTotal();
            });
        });
        quantity.addEventListener('change', showTotal);
    </script>
    <?php endif; ?>
</body>
</html>
