<?php
session_start();
include_once 'soap_helpers.php';

$wf_title = 'Contact · Wildflower Soap';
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

    <main>
    <!-- contact us -->
    <section class="wrap contact-head">
        <span class="label">Contact</span>
        <h1 class="display">We'd love to hear from you</h1>
        <p>Questions, comments, suggestions or complaints, we're here to help. Drop us a note and we'll get back to you shortly.</p>
    </section>

    <section class="wrap container">
        <div class="left-side">
            <div class="details">
                <span class="detail-icon"><i class='bx bx-map'></i></span>
                <div>
                    <div class="topic">Address</div>
                    <div class="text-one">10 Dover Drive</div>
                    <div class="text-two">Singapore 138683</div>
                </div>
            </div>
            <div class="details">
                <span class="detail-icon"><i class='bx bx-phone'></i></span>
                <div>
                    <div class="topic">Phone</div>
                    <div class="text-one"><a href="tel:+6593134274">+65 9313 4274</a></div>
                    <div class="text-two"><a href="tel:+6567823922">+65 6782 3922</a></div>
                </div>
            </div>
            <div class="details">
                <span class="detail-icon"><i class='bx bx-envelope'></i></span>
                <div>
                    <div class="topic">Email</div>
                    <div class="text-one"><a href="mailto:enquiry@wildflower.com">enquiry@wildflower.com</a></div>
                    <div class="text-two"><a href="mailto:info@wildflower.com">info@wildflower.com</a></div>
                </div>
            </div>
            <div class="contact-photo">
                <img src="images/herohome2.jpeg" alt="A bar of soap on a plate with a wooden brush and a candle" loading="lazy">
            </div>
        </div>

        <div class="panel right-side">
            <h2 class="topic-text">Drop an enquiry</h2>
            <form method="post" action="confirmation.php">
                <div class="field-row">
                    <div class="field">
                        <label for="name">Your name</label>
                        <input type="text" id="name" name="name" autocomplete="name" required>
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" autocomplete="email" required>
                    </div>
                </div>
                <div class="field">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" required>
                </div>
                <div class="field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" required></textarea>
                </div>
                <button type="submit" name="submit" value="Send Now" class="btn btn-primary">Send now <i class='bx bx-send'></i></button>
            </form>
        </div>
    </section>
    </main>

    <?php include 'footer.inc'; ?>
</body>
</html>
