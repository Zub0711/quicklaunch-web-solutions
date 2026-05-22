<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - QuickLaunch</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<header class="header">
    <div class="logo">
        <img src="assets/images/logo.png" alt="QuickLaunch Logo">
        <div class="logo-text">
            <h1>Quick<span>Launch</span></h1>
            <p>WEB SOLUTIONS</p>
        </div>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
        <a href="demo.php">Demo</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<main>

<section class="contact-page">

    <h2>Let’s Build Your Website</h2>

    <!-- 🔥 ALERT MESSAGE -->
    <?php if(isset($_GET['status'])): ?>

        <?php if($_GET['status'] == "success"): ?>
            <div id="alertBox" class="alert success">
                ✅ Message sent! I’ll get back to you soon.
            </div>
        <?php endif; ?>

        <?php if($_GET['status'] == "error"): ?>
            <div id="alertBox" class="alert error">
                ❌ Something went wrong. Try WhatsApp.
            </div>
        <?php endif; ?>

    <?php endif; ?>

    <p>Message me today and get your business online in just 2–3 days.</p>

    <p class="trust">
        ✔ Fast delivery • ✔ Affordable pricing • ✔ No hassle
    </p>

    

    <!-- FLEX CONTAINER -->
    <div class="contact-container">

        <!-- LEFT CARD -->
        <div class="contact-card">

            <h3>Contact Me</h3>

            <p>📞 064 728 9125</p>
            <p>✉️ zubairhoosain@hotmail.com</p>

            <a href="https://wa.me/27647289125?text=Hi%20I%20would%20like%20a%20website%20for%20my%20business"
               target="_blank"
               class="btn">
               💬 Message on WhatsApp
            </a>

        </div>

        <!-- RIGHT CARD -->
        <div class="contact-card">

            <h3>Send a Message</h3>
            <p class="form-sub">Prefer email? Fill this out.</p>

            <!-- 🔥 IMPORTANT: send.php -->
            <form method="POST" action="send.php">

                <input type="text" name="name" placeholder="Your Name" required>

                <input type="email" name="email" placeholder="Your Email" required>

                <textarea name="message" placeholder="Tell me about your business..." required></textarea>

                <button type="submit" class="btn">Send Message</button>

            </form>

        </div>

    </div>

</section>

        </main>
<footer>
    <p>© 2026 QuickLaunch Web Solutions</p>
    <p>WhatsApp: 064 728 9125 | Email: zubairhoosain@hotmail.com</p>
</footer>

<!-- 🔥 LINK YOUR JS FILE -->
<script src="assets/js/main.js"></script>

</body>
</html>