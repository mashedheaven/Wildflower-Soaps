<?php
session_start();
include_once 'server_connection.php';
include_once 'soap_helpers.php';

$sent = false;
if (isset($_POST['submit'])) {
    $con = OpenCon();
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = isset($_POST['subject']) ? $_POST['subject'] : '';
    $message = $_POST['message'];

    $stmt = mysqli_prepare($con, "INSERT INTO userenquire(name, email, subject, message) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $subject, $message);
    $sent = mysqli_stmt_execute($stmt);
    CloseCon($con);
}

$wf_title = 'Enquiry sent · Wildflower Soap';
$wf_nav = 'Contact';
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
    <?php if ($sent): ?>
        <section class="panel done-panel">
            <span class="done-tick"><i class='bx bx-envelope'></i></span>
            <span class="label moss">Enquiry sent</span>
            <h1 class="display">Thank you, <?php echo wf_e(strtok(trim($name), ' ')); ?>!</h1>
            <p>Your feedback, suggestions and comments have been invaluable in shaping our business. We appreciate your interest and will get back to you at <b><?php echo wf_e($email); ?></b> as soon as possible.</p>
            <div class="done-btns">
                <a href="shop.php" class="btn btn-primary">Browse soaps <i class='bx bx-right-arrow-alt'></i></a>
                <a href="home.php" class="btn btn-ghost">Back home</a>
            </div>
        </section>
    <?php else: ?>
        <section class="panel done-panel">
            <span class="done-tick oops"><i class='bx bx-x'></i></span>
            <h1 class="display">Your message didn't send</h1>
            <p>Please try again, or reach us at +65 9313 4274 or info@wildflower.com.</p>
            <div class="done-btns"><a href="contact.php" class="btn btn-primary">Back to the form</a></div>
        </section>
    <?php endif; ?>
    </main>

    <?php include 'footer.inc'; ?>
</body>
</html>
