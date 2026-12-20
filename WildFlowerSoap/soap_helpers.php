<?php
// Small shared pieces for the Wildflower pages: escaping, prices, the bag, and the soap card.
// The delivery threshold and promo code come from the site banner.

const WF_FREE_DELIVERY = 60;
const WF_PROMO_CODE = 'rizzler';
const WF_PROMO_RATE = 0.10;

function wf_e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function wf_money($value)
{
    $value = round((float) $value, 2);
    return 'S$' . (floor($value) == $value ? number_format($value, 0) : number_format($value, 2));
}

function wf_soap_link($name)
{
    return 'template-product.php?param=' . urlencode($name);
}

function wf_bag_count()
{
    return empty($_SESSION['cart']) ? 0 : (int) array_sum($_SESSION['cart']);
}

// One soap row by name, or null when it isn't in soapinfo.
function wf_soap($conn, $name)
{
    $stmt = mysqli_prepare($conn, "SELECT * FROM soapinfo WHERE name = ?");
    mysqli_stmt_bind_param($stmt, "s", $name);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return $row ?: null;
}

// Turns $_SESSION['cart'] (name => quantity) into priced lines. Names no longer in soapinfo are dropped.
function wf_bag_lines($conn)
{
    $lines = array();
    if (empty($_SESSION['cart'])) {
        return $lines;
    }
    foreach ($_SESSION['cart'] as $name => $quantity) {
        $quantity = (int) $quantity;
        $row = $quantity > 0 ? wf_soap($conn, $name) : null;
        if ($row === null) {
            unset($_SESSION['cart'][$name]);
            continue;
        }
        $lines[] = array('soap' => $row, 'qty' => $quantity, 'total' => $row['price'] * $quantity);
    }
    return $lines;
}

function wf_bag_totals($lines)
{
    $subtotal = 0;
    foreach ($lines as $line) {
        $subtotal += $line['total'];
    }
    $discount = !empty($_SESSION['promo']) ? round($subtotal * WF_PROMO_RATE, 2) : 0;
    return array(
        'subtotal' => $subtotal,
        'discount' => $discount,
        'total'    => $subtotal - $discount,
        'to_free'  => max(0, WF_FREE_DELIVERY - $subtotal),
        'progress' => min(100, round($subtotal / WF_FREE_DELIVERY * 100)),
    );
}

// The five-petal mark from the logo, next to the name.
function wf_wordmark($light = false)
{
    $petals = '';
    foreach (array(array(12, 6.4), array(17.33, 10.27), array(15.29, 16.53), array(8.71, 16.53), array(6.67, 10.27)) as $p) {
        $petals .= "<circle cx=\"$p[0]\" cy=\"$p[1]\" r=\"4.3\"></circle>";
    }
    $tone = $light ? ' wordmark-light' : '';
    return "<a href=\"home.php\" class=\"wordmark$tone\" aria-label=\"Wildflower Soap home\">"
        . "<svg aria-hidden=\"true\" viewBox=\"0 0 24 24\"><g class=\"petals\">$petals</g><circle cx=\"12\" cy=\"12\" r=\"3\" class=\"pollen\"></circle></svg>"
        . "<span>Wildflower<em> soap</em></span></a>";
}

// The product card used on home, shop, the empty bag and "you may also like".
function wf_soap_card($row)
{
    $name = wf_e($row['name']);
    $link = wf_e(wf_soap_link($row['name']));
    $img = wf_e(trim($row['imglink']));
    $about = isset($row['description']) ? wf_e($row['description']) : '';
    $price = wf_money($row['price']);
    echo "
        <article class=\"soap-card\" data-name=\"$name\" data-price=\"" . (float) $row['price'] . "\">
            <div class=\"soap-photo\">
                <a href=\"$link\"><img src=\"$img\" alt=\"$name soap bar\" loading=\"lazy\"></a>
                <form method=\"post\" action=\"cart-page.php\" class=\"quick-add\">
                    <input type=\"hidden\" name=\"add\" value=\"$name\">
                    <input type=\"hidden\" name=\"quantity\" value=\"1\">
                    <button type=\"submit\" class=\"glass round\" aria-label=\"Add $name to bag\"><i class='bx bx-plus'></i></button>
                </form>
            </div>
            <div class=\"soap-meta\">
                <div>
                    <h3><a href=\"$link\">$name</a></h3>
                    <p>$about</p>
                </div>
                <span class=\"soap-price\">$price</span>
            </div>
        </article>";
}
