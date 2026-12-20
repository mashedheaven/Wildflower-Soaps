<?php
// author: Dafid Bin Marzuki
session_start();
include_once 'server_connection.php';
include_once 'soap_helpers.php';

$con = OpenCon();
$placed = false;
$failed = false;
$order = null;

if (isset($_POST['submit'])) {
    $lines = wf_bag_lines($con);
    $totals = wf_bag_totals($lines);

    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $postalcode = $_POST['postalcode'];

    $cardname = $_POST['cardname'];
    $card = $_POST['card'];
    $exp_date = $_POST['exp_date'];
    $cvv = $_POST['cvv'];

    $purchase_string = '';
    foreach ($lines as $line) {
        $purchase_string .= $line['soap']['name'] . '+' . $line['qty'];
    }

    if (!empty($lines)) {
        $stmt = mysqli_prepare($con, "INSERT INTO purchase_history(name, email, address, city, postalcode, cardname, card, exp_date, cvv, purchase_string) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssssssss", $name, $email, $address, $city, $postalcode, $cardname, $card, $exp_date, $cvv, $purchase_string);

        if (mysqli_stmt_execute($stmt)) {
            $placed = true;
            $order = array(
                'number'  => mysqli_insert_id($con),
                'first'   => strtok(trim($name), ' '),
                'email'   => $email,
                'address' => $address . ', ' . $city . ' ' . $postalcode,
                'lines'   => $lines,
                'totals'  => $totals,
            );
            unset($_SESSION['cart'], $_SESSION['promo']);
        } else {
            $failed = true;
        }
    }
}
CloseCon($con);

$wf_title = 'Order confirmed · Wildflower Soap';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'head.inc'; ?>
    <link rel="stylesheet" href="contactstyle.css">
</head>
<body>
    <?php include 'header.inc'; ?>

    <main class="wrap confirmation">
    <?php if ($placed): ?>
        <section class="panel done-panel">
            <span class="done-tick"><i class='bx bx-check'></i></span>
            <span class="label moss"><?php echo $order['number'] ? 'Order no. ' . (int) $order['number'] : 'Order placed'; ?></span>
            <h1 class="display">Thank you, <?php echo wf_e($order['first']); ?>!</h1>
            <p>Your soaps are being wrapped. We'll send the details to <b><?php echo wf_e($order['email']); ?></b>. Come back soon!</p>

            <div class="order-card">
                <?php foreach ($order['lines'] as $line): ?>
                <div class="order-line">
                    <img src="<?php echo wf_e(trim($line['soap']['imglink'])); ?>" alt="">
                    <span><?php echo wf_e($line['soap']['name']); ?> <span class="mono">× <?php echo $line['qty']; ?></span></span>
                    <b><?php echo wf_money($line['total']); ?></b>
                </div>
                <?php endforeach; ?>
                <?php if ($order['totals']['discount'] > 0): ?>
                <div class="order-line moss"><span><code><?php echo WF_PROMO_CODE; ?></code> · 10% off</span><b>−<?php echo wf_money($order['totals']['discount']); ?></b></div>
                <?php endif; ?>
                <div class="order-total"><span>Total</span><span><?php echo wf_money($order['totals']['total']); ?></span></div>
                <div class="order-ship"><i class='bx bxs-truck'></i><span>Delivering to <?php echo wf_e($order['address']); ?></span></div>
            </div>

            <div class="done-btns">
                <a href="shop.php" class="btn btn-primary">Keep shopping <i class='bx bx-right-arrow-alt'></i></a>
                <a href="home.php" class="btn btn-ghost">Back home</a>
            </div>
        </section>
    <?php elseif ($failed): ?>
        <section class="panel done-panel">
            <span class="done-tick oops"><i class='bx bx-x'></i></span>
            <h1 class="display">We couldn't place that order</h1>
            <p>Nothing was charged and your bag is still here. Please try again in a moment.</p>
            <div class="done-btns"><a href="checkoutpage.php" class="btn btn-primary">Back to checkout</a></div>
        </section>
    <?php else: ?>
        <section class="panel done-panel">
            <span class="label">Checkout</span>
            <h1 class="display">No order to confirm</h1>
            <p>Head to your bag to check out.</p>
            <div class="done-btns"><a href="cart-page.php" class="btn btn-primary">Go to your bag</a></div>
        </section>
    <?php endif; ?>
    </main>

    <?php include 'footer.inc'; ?>
</body>
</html>
