<?php
// Author: Rizwan Ahamed
session_start();
include_once 'server_connection.php';
include_once 'soap_helpers.php';

$conn = OpenCon();
$lines = wf_bag_lines($conn);
$totals = wf_bag_totals($lines);
CloseCon($conn);

$wf_title = 'Checkout · Wildflower Soap';
$wf_hide_tabbar = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'head.inc'; ?>
    <link rel="stylesheet" href="checkoutpage.css">
</head>
<body>
    <?php include 'header.inc'; ?>

    <main class="checkout_page_main">
    <?php if (empty($lines)): ?>
        <section class="wrap nothing">
            <div class="panel">
                <span class="label">Checkout</span>
                <h1 class="display">There's nothing to check out yet</h1>
                <p>Your bag is empty. Add a soap or two and come back.</p>
                <a href="shop.php" class="btn btn-primary">Shop soaps <i class='bx bx-right-arrow-alt'></i></a>
            </div>
        </section>
    <?php else: ?>
        <section class="wrap checkout-head">
            <div>
                <span class="label">Checkout</span>
                <h1 class="display checkout" id="step-title">Where should we send it?</h1>
            </div>
            <ol class="steps" aria-label="Checkout steps">
                <li class="on" id="step-1" aria-current="step"><span>1</span>Details</li>
                <li class="step-line" aria-hidden="true"></li>
                <li id="step-2"><span>2</span>Payment</li>
                <li class="step-line" aria-hidden="true"></li>
                <li><span>3</span>Done</li>
            </ol>
        </section>

        <section class="wrap checkout-body">
            <form method="post" action="checkout-confirmation.php" class="form-container" id="checkout-form">

                <div class="step-panel" id="details">
                    <section class="panel box">
                        <h2><span class="num">1</span>Contact</h2>
                        <div class="field">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" autocomplete="email" required>
                            <span class="hint">We'll send your order confirmation here.</span>
                        </div>
                    </section>

                    <section class="panel box">
                        <h2><span class="num">2</span>Billing address</h2>
                        <div class="field">
                            <label for="name">Full name</label>
                            <input type="text" id="name" name="name" autocomplete="name" required>
                        </div>
                        <div class="field">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" autocomplete="street-address" required>
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" value="Singapore" autocomplete="address-level2" required>
                            </div>
                            <div class="field">
                                <label for="postalcode">Postal code</label>
                                <input type="text" id="postalcode" name="postalcode" inputmode="numeric" autocomplete="postal-code" required>
                            </div>
                        </div>
                    </section>

                    <button type="button" class="btn btn-primary btn-full" id="to-payment">Continue to payment <i class='bx bx-right-arrow-alt'></i></button>
                </div>

                <div class="step-panel" id="payment">
                    <section class="panel box">
                        <div class="box-head">
                            <h2><span class="num">3</span>Payment info</h2>
                            <button type="button" class="edit-details" id="to-details"><i class='bx bx-left-arrow-alt'></i> Edit details</button>
                        </div>

                        <div class="card-art" aria-hidden="true">
                            <div class="card-face">
                                <span class="wordmark-mini">Wildflower<em> soap</em></span>
                                <span class="mono" id="art-number">•••• •••• •••• ••••</span>
                                <span class="card-foot"><span id="art-name">Name on card</span><span class="mono" id="art-exp">MM/YY</span></span>
                            </div>
                        </div>

                        <div class="field">
                            <label for="cardname">Name on card</label>
                            <input type="text" id="cardname" name="cardname" autocomplete="cc-name" required>
                        </div>
                        <div class="field">
                            <label for="card">Card number</label>
                            <input type="text" id="card" name="card" inputmode="numeric" autocomplete="cc-number" pattern="[0-9 ]{12,23}" required>
                        </div>
                        <div class="field-row">
                            <div class="field">
                                <label for="exp_date">Expiry date</label>
                                <input type="text" id="exp_date" name="exp_date" placeholder="MM/YY" autocomplete="cc-exp" required>
                            </div>
                            <div class="field">
                                <label for="cvv">CVV</label>
                                <input type="text" id="cvv" name="cvv" inputmode="numeric" autocomplete="cc-csc" pattern="[0-9]{3,4}" required>
                            </div>
                        </div>
                    </section>

                    <button type="submit" name="submit" value="Purchase" class="btn btn-primary btn-full purchase-btn">Pay <?php echo wf_money($totals['total']); ?> <i class='bx bx-lock-alt'></i></button>
                </div>
            </form>

            <aside class="panel cart-section summary">
                <h2 class="title2">Order summary</h2>
                <?php foreach ($lines as $line): ?>
                <div class="row-cart">
                    <img src="<?php echo wf_e(trim($line['soap']['imglink'])); ?>" alt="">
                    <div>
                        <p><?php echo wf_e($line['soap']['name']); ?></p>
                        <span class="mono">QTY <?php echo $line['qty']; ?></span>
                    </div>
                    <span class="price-item"><?php echo wf_money($line['total']); ?></span>
                </div>
                <?php endforeach; ?>
                <div class="sum-line"></div>
                <div class="sum-row"><span>Subtotal</span><span><?php echo wf_money($totals['subtotal']); ?></span></div>
                <?php if ($totals['discount'] > 0): ?>
                <div class="sum-row moss"><span><code><?php echo WF_PROMO_CODE; ?></code> · 10% off</span><span>−<?php echo wf_money($totals['discount']); ?></span></div>
                <?php endif; ?>
                <div class="sum-row"><span>Delivery</span><span><?php echo $totals['to_free'] > 0 ? 'Islandwide' : 'Free'; ?></span></div>
                <div class="cart-total"><span>Total</span><span><?php echo wf_money($totals['total']); ?></span></div>
                <a href="cart-page.php" class="edit-bag">Edit bag</a>
            </aside>
        </section>
    <?php endif; ?>
    </main>

    <?php include 'footer.inc'; ?>

    <?php if (!empty($lines)): ?>
    <script>
        // two steps on one form: details first, then payment
        const form = document.getElementById('checkout-form');
        const details = document.getElementById('details');
        const payment = document.getElementById('payment');
        const stepTitle = document.getElementById('step-title');
        form.classList.add('stepped');

        function showStep(two) {
            details.hidden = two;
            payment.hidden = !two;
            document.getElementById('step-1').classList.toggle('done', two);
            document.getElementById('step-1').toggleAttribute('aria-current', !two);
            document.getElementById('step-2').classList.toggle('on', two);
            document.getElementById('step-2').toggleAttribute('aria-current', two);
            stepTitle.textContent = two ? 'How would you like to pay?' : 'Where should we send it?';
            (two ? document.getElementById('cardname') : document.getElementById('email')).focus();
            window.scrollTo({ top: 0 });
        }

        document.getElementById('to-payment').addEventListener('click', () => {
            const missing = [...details.querySelectorAll('input')].find(input => !input.checkValidity());
            if (missing) {
                missing.reportValidity();
                return;
            }
            showStep(true);
        });
        document.getElementById('to-details').addEventListener('click', () => showStep(false));
        payment.hidden = true;

        // the little card mirrors what's typed
        const card = document.getElementById('card');
        card.addEventListener('input', () => {
            const digits = card.value.replace(/\D/g, '').slice(0, 19);
            card.value = digits.replace(/(\d{4})(?=\d)/g, '$1 ');
            document.getElementById('art-number').textContent = digits ? '•••• •••• •••• ' + digits.slice(-4) : '•••• •••• •••• ••••';
        });
        document.getElementById('cardname').addEventListener('input', (event) => {
            document.getElementById('art-name').textContent = event.target.value || 'Name on card';
        });
        document.getElementById('exp_date').addEventListener('input', (event) => {
            document.getElementById('art-exp').textContent = event.target.value || 'MM/YY';
        });
    </script>
    <?php endif; ?>
</body>
</html>
