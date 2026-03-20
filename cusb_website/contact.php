<?php include(__DIR__ . "/includes/header.php"); ?>

<section class="section-padding">
    <div class="container">

        <h2 class="section-title">Contact Us</h2>

        <form method="POST" class="contact-form">

            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <textarea name="message" placeholder="Your Message" required></textarea>

            <button type="submit" class="btn btn-primary">Send Message</button>

        </form>

    </div>
</section>

<?php include(__DIR__ . "/includes/footer.php"); ?>