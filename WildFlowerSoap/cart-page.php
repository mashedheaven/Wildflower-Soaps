<?php
// Author: Rizwan Ahamed
session_start();
include_once 'server_connection.php';
include_once 'soap_helpers.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

$conn = OpenCon();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : '';

    // quantity changes sent by sendData() below, answered with fresh totals
    if (strpos($type, 'application/json') !== false) {
        $data = json_decode(file_get_contents('php://input'), true);
        $name = isset($data['name']) ? (string) $data['name'] : '';
        $quantity = isset($data['quantity']) ? (int) $data['quantity'] : 0;
        if (isset($_SESSION['cart'][$name])) {
            if ($quantity > 0) {
                $_SESSION['cart'][$name] = min(99, $quantity);
            } else {
                unset($_SESSION['cart'][$name]);
            }
        }
        $lines = wf_bag_lines($conn);
        $totals = wf_bag_totals($lines);
        $line_total = 0;
        foreach ($lines as $line) {
            if ($line['soap']['name'] === $name) $line_total = $line['total'];
        }
        CloseCon($conn);
        header('Content-Type: application/json');
        echo json_encode(array(
            'quantity' => isset($_SESSION['cart'][$name]) ? $_SESSION['cart'][$name] : 0,
            'line'     => wf_money($line_total),
            'count'    => wf_bag_count(),
            'subtotal' => wf_money($totals['subtotal']),
            'discount' => '−' . wf_money($totals['discount']),
            'total'    => wf_money($totals['total']),
            'to_free'  => wf_money($totals['to_free']),
            'free'     => $totals['to_free'] <= 0,
            'progress' => $totals['progress'],
        ));
        exit;
    }

    // form posts: add from a product or card, change a line, remove a line, apply a code
    if (isset($_POST['add'])) {
        $soap = wf_soap($conn, $_POST['add']);
        if ($soap !== null) {
            $name = $soap['name'];
            $quantity = isset($_POST['quantity']) ? max(1, (int) $_POST['quantity']) : 1;
            $have = isset($_SESSION['cart'][$name]) ? $_SESSION['cart'][$name] : 0;
            $_SESSION['cart'][$name] = min(99, $have + $quantity);
        }
    } elseif (isset($_POST['line'], $_POST['qty']) && isset($_SESSION['cart'][$_POST['line']])) {
        $quantity = (int) $_POST['qty'];
        if ($quantity > 0) {
            $_SESSION['cart'][$_POST['line']] = min(99, $quantity);
        }
    } elseif (isset($_POST['remove'])) {
        unset($_SESSION['cart'][$_POST['remove']]);
    } elseif (isset($_POST['promo'])) {
        $ok = strcasecmp(trim($_POST['promo']), WF_PROMO_CODE) === 0;
        $_SESSION['promo'] = $ok;
        $_SESSION['promo_note'] = $ok ? '' : "That code didn't work. Check the spelling and try again.";
    }
    CloseCon($conn);
    // back to a plain GET so a refresh doesn't add the soap twice
    header('Location: cart-page.php');
    exit;
}

$lines = wf_bag_lines($conn);
$totals = wf_bag_totals($lines);
$suggest = array();
if (empty($lines)) {
    $suggest = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM soapinfo LIMIT 3"), MYSQLI_ASSOC);
}
CloseCon($conn);

$promo_note = isset($_SESSION['promo_note']) ? $_SESSION['promo_note'] : '';
unset($_SESSION['promo_note']);

$wf_title = 'Your bag · Wildflower Soap';
$wf_hide_tabbar = !empty($lines);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'head.inc'; ?>
    <link rel="stylesheet" href="cart-page.css">
</head>
<body>
    <?php include 'header.inc'; ?>

    <main class="cart-section">
    <?php if (empty($lines)): ?>
        <section class="wrap empty">
            <div class="panel empty-panel">
                <svg role="img" aria-label="An empty soap dish with a few bubbles" width="260" height="170" viewBox="0 0 260 170">
                    <ellipse cx="130" cy="138" rx="112" ry="18" fill="#E4EADF"></ellipse>
                    <path d="M30 118 Q130 168 230 118 L222 132 Q130 176 38 132 Z" fill="#FFFFFF" stroke="#C9D1C3" stroke-width="2"></path>
                    <g fill="none" stroke-width="2">
                        <circle cx="96" cy="70" r="20" stroke="#7F9579"></circle>
                        <circle cx="140" cy="44" r="12" stroke="#7F9579"></circle>
                        <circle cx="170" cy="80" r="16" stroke="#7F9579"></circle>
                        <circle cx="122" cy="96" r="7" stroke="#E9B949"></circle>
                        <circle cx="190" cy="40" r="6" stroke="#E9B949"></circle>
                    </g>
                </svg>
                <h1 class="display">Your bag is empty</h1>
                <p>Nothing on the soap dish yet. Every bar is handmade in small batches, so have a look at what's in stock.</p>
                <div class="empty-btns">
                    <a href="shop.php" class="btn btn-primary">Shop soaps <i class='bx bx-right-arrow-alt'></i></a>
                    <a href="login.html" class="btn btn-ghost">Log in</a>
                </div>
            </div>
        </section>

        <?php if (!empty($suggest)): ?>
        <section class="wrap start-here">
            <span class="label">From the collection</span>
            <h2 class="section-title">A good place to start</h2>
            <div class="soap-grid">
                <?php foreach ($suggest as $soap) wf_soap_card($soap); ?>
            </div>
        </section>
        <?php endif; ?>
    <?php else: ?>
        <section class="wrap bag-head">
            <div>
                <span class="label">Shopping bag</span>
                <h1 class="display title">Your bag</h1>
            </div>
            <a href="shop.php" class="keep-shopping"><i class='bx bx-left-arrow-alt'></i> Keep shopping</a>
        </section>

        <section class="wrap bag-body">
            <div class="bag-lines">
                <div class="nudge">
                    <div class="nudge-text">
                        <i class='bx bxs-truck'></i>
                        <span id="free-note"><?php if ($totals['to_free'] > 0): ?>You're <b><?php echo wf_money($totals['to_free']); ?></b> away from free islandwide delivery.<?php else: ?>Your order ships free, islandwide.<?php endif; ?></span>
                    </div>
                    <div class="nudge-bar" role="progressbar" aria-label="Progress to free delivery" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?php echo $totals['progress']; ?>">
                        <span id="free-bar" style="width: <?php echo $totals['progress']; ?>%"></span>
                    </div>
                </div>

                <ul class="products">
                    <?php foreach ($lines as $line):
                        $soap = $line['soap'];
                        $name = wf_e($soap['name']);
                        $link = wf_e(wf_soap_link($soap['name']));
                    ?>
                    <li class="bag-line" data-name="<?php echo $name; ?>">
                        <a href="<?php echo $link; ?>" class="bag-photo"><img src="<?php echo wf_e(trim($soap['imglink'])); ?>" alt="<?php echo $name; ?>"></a>
                        <div class="product-info">
                            <span class="label"><?php echo wf_money($soap['price']); ?> each</span>
                            <a href="<?php echo $link; ?>" class="bag-name"><?php echo $name; ?></a>
                        </div>
                        <form method="post" class="quantity-container" aria-label="Quantity of <?php echo $name; ?>">
                            <input type="hidden" name="line" value="<?php echo $name; ?>">
                            <button type="submit" name="qty" value="<?php echo $line['qty'] - 1; ?>" class="quantity-changers-minus" aria-label="One fewer"<?php echo $line['qty'] <= 1 ? ' disabled' : ''; ?>><i class='bx bx-minus'></i></button>
                            <span class="quantity-p" aria-live="polite"><?php echo $line['qty']; ?></span>
                            <button type="submit" name="qty" value="<?php echo $line['qty'] + 1; ?>" class="quantity-changers-plus" aria-label="One more"><i class='bx bx-plus'></i></button>
                        </form>
                        <div class="line-end">
                            <span class="line-total"><?php echo wf_money($line['total']); ?></span>
                            <form method="post">
                                <button type="submit" name="remove" value="<?php echo $name; ?>" class="clear-button">Remove</button>
                            </form>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <aside class="panel summary">
                <h2>Order summary</h2>
                <form method="post" class="promo">
                    <label for="promo" class="sr-only">Promo code</label>
                    <input type="text" id="promo" name="promo" placeholder="Promo code" value="<?php echo !empty($_SESSION['promo']) ? WF_PROMO_CODE : ''; ?>" autocomplete="off">
                    <button type="submit">Apply</button>
                </form>
                <?php if ($promo_note): ?><p class="promo-note" role="alert"><?php echo wf_e($promo_note); ?></p><?php endif; ?>
                <div class="sum-row"><span>Subtotal</span><span id="sum-subtotal"><?php echo wf_money($totals['subtotal']); ?></span></div>
                <?php if (!empty($_SESSION['promo'])): ?>
                <div class="sum-row moss"><span><code><?php echo WF_PROMO_CODE; ?></code> · 10% off</span><span id="sum-discount">−<?php echo wf_money($totals['discount']); ?></span></div>
                <?php endif; ?>
                <div class="sum-total"><span>Total</span><span id="sum-total"><?php echo wf_money($totals['total']); ?></span></div>
                <a href="checkoutpage.php" class="btn btn-primary btn-full checkout-button">Checkout <i class='bx bx-right-arrow-alt'></i></a>
                <p class="secure"><i class='bx bx-lock-alt'></i> Secure checkout</p>
            </aside>
        </section>

        <div class="glass bag-bar show-sm">
            <div>
                <span class="label">Total</span>
                <span class="bag-bar-total" id="bar-total"><?php echo wf_money($totals['total']); ?></span>
            </div>
            <a href="checkoutpage.php" class="btn btn-primary">Checkout <i class='bx bx-right-arrow-alt'></i></a>
        </div>
    <?php endif; ?>
    </main>

    <?php include 'footer.inc'; ?>

    <script>
        // change quantities in place; the forms still work if this script doesn't run
        document.querySelectorAll('.quantity-container').forEach(form => {
            const line = form.closest('.bag-line');
            const shown = form.querySelector('.quantity-p');
            const minus = form.querySelector('.quantity-changers-minus');
            const plus = form.querySelector('.quantity-changers-plus');

            form.addEventListener('submit', (event) => {
                event.preventDefault();
                const quantity = parseInt(event.submitter.value);
                if (quantity < 1) return;
                sendData(line.dataset.name, quantity, (reply) => {
                    shown.textContent = reply.quantity;
                    minus.value = reply.quantity - 1;
                    plus.value = reply.quantity + 1;
                    minus.disabled = reply.quantity <= 1;
                    line.querySelector('.line-total').textContent = reply.line;
                    showTotals(reply);
                });
            });
        });

        function showTotals(reply) {
            document.getElementById('sum-subtotal').textContent = reply.subtotal;
            document.getElementById('sum-total').textContent = reply.total;
            document.getElementById('bar-total').textContent = reply.total;
            const discount = document.getElementById('sum-discount');
            if (discount) discount.textContent = reply.discount;
            document.getElementById('free-bar').style.width = reply.progress + '%';
            document.getElementById('free-note').innerHTML = reply.free
                ? 'Your order ships free, islandwide.'
                : `You're <b>${reply.to_free}</b> away from free islandwide delivery.`;
            document.querySelectorAll('.bag-count').forEach(badge => badge.textContent = reply.count);
        }

        function sendData(name, quantity, done) {
            const xhr = new XMLHttpRequest();
            xhr.open("POST", "cart-page.php", true);
            xhr.setRequestHeader("Content-Type", "application/json");
            xhr.onreadystatechange = function () {
                if (xhr.readyState == XMLHttpRequest.DONE && xhr.status == 200) {
                    done(JSON.parse(xhr.responseText));
                }
            };
            xhr.send(JSON.stringify({ name: name, quantity: quantity }));
        }
    </script>
</body>
</html>
