<?php
include("connect.php");

if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['message'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $result = mysqli_query($con, "INSERT INTO feedback (name, email, message) VALUES ('$name', '$email', '$message')");
    if($result) {
        echo "<script>alert('Submitted!'); window.location='login.html';</script>";
        exit();
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
    }
    mysqli_close($con);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThaniTaste</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Header Section -->
    <header class="header">
        <div class="logo">
            <img src="images/logo.png" alt="ThaniTaste Logo">
            <span class="site-name"><span class="logo-thani">THANI</span> <span class="logo-taste">TASTE</span></span>
        </div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
				<li><a href="product.php">Products</a></li>
				<li><a href="about.php">About</a></li>
				<li><a href="contact.php">Contact</a></li>
				<li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </header>

    <!-- Slider Section -->
    <section class="slider-section">
        <img class="slider-image active" src="images/slider-3.jpg" alt="Food 1">
        <img class="slider-image" src="images/slider-3.jpg" alt="Food 2">
        <img class="slider-image" src="images/slider-3.jpg" alt="Food 3">
        <div class="slider-content">
            <div class="slider-quote" id="slider-quote">
                <h2 style="font-weight: bold">Boost Your Taste Naturally.</h2>
            </div>
        </div>

    </section>

    <!-- Comments Section -->
    <section class="comments-section">
        <div class="comments-container with-image big">
            <div class="comments-content-col">
                <h2 class="comments-title">Share Your Experience</h2>
                <p class="comments-intro">We love hearing from our users! Read what others have shared and post your own
                    comment below.</p>
                <div class="comments-slider-container">
                    <div class="comments-slider-arrows">
                        <button class="comments-slider-arrow left" onclick="slideComment(-1)">&#8592;</button>
                    </div>
                    <div class="comments-slider" id="comments-slider">
                        <div class="comment-card">
                            <div class="comment-user">Priya S.</div>
                            <div class="comment-text">A game-changer! Adds amazing flavor with just a small pinch.
                                Perfect for all my dishes.</div>
                        </div>
                        <div class="comment-card">
                            <div class="comment-user">Rahul M.</div>
                            <div class="comment-text">Love that it’s all-natural and chemical-free. The aroma and taste
                                are wonderful!</div>
                        </div>
                        <div class="comment-card">
                            <div class="comment-user">Anjali K.</div>
                            <div class="comment-text">Finally, a flavor enhancer I can trust for my family’s health and
                                taste buds.</div>
                        </div>
                        <div class="comment-card">
                            <div class="comment-user">Neeraj T.</div>
                            <div class="comment-text">Makes cooking simple and more delicious. I’m hooked on this
                                product!</div>
                        </div>
                    </div>
                    <div class="comments-slider-arrows">
                        <button class="comments-slider-arrow right" onclick="slideComment(1)">&#8594;</button>
                    </div>
                </div>
                <form class="comment-form" id="comment-form" method="post" action="contact.php">
                    <input type="text" name="name" id="comment-user" placeholder="Your Name" required>
                    <input type="email" name="email" id="comment-email" placeholder="Your Email" required>
                    <textarea name="message" id="comment-text" placeholder="Write your comment..." required></textarea>
                    <button type="submit">Post Comment</button>
                </form>
            </div>
            <div class="comments-image-col">
                <img src="images/img6.png" alt="Happy Customer" class="comments-side-image">
            </div>
        </div>
    </section>
    <script>
        let currentCommentIndex = 0;
        const slider = document.getElementById('comments-slider');
        const commentCards = slider.children;

        function showComment(index) {
            for (let i = 0; i < commentCards.length; i++) {
                commentCards[i].style.display = (i === index) ? 'block' : 'none';
            }
        }

        function slideComment(direction) {
            const total = commentCards.length;
            currentCommentIndex = (currentCommentIndex + direction + total) % total;
            showComment(currentCommentIndex);
        }

        // Show the first comment on load
        showComment(currentCommentIndex);

        function addCommentToSlider() {
            const user = document.getElementById('comment-user').value.trim();
            const text = document.getElementById('comment-text').value.trim();
            if (!user || !text) return;
            const card = document.createElement('div');
            card.className = 'comment-card';
            card.innerHTML = `<div class='comment-user'></div><div class='comment-text'></div>`;
            card.querySelector('.comment-user').textContent = user;
            card.querySelector('.comment-text').textContent = text;
            slider.appendChild(card);
            // Move to the new comment
            currentCommentIndex = slider.children.length - 1;
            showComment(currentCommentIndex);
            document.getElementById('comment-form').reset();
        }
    </script>
    <!-- Contact Section -->
    <section class="contact-main-section">
        <div class="contact-main-container">
            <div class="contact-details-col">
                <h2 class="contact-title">Get in Touch with Us</h2>
                <p class="contact-desc">We’d love to hear from you! Whether you have questions, feedback, or want to
                    learn more about our natural flavor enhancer, feel free to reach out.</p>
                <ul class="contact-details-list">
                    <li><strong>Email:</strong> <a href="mailto:support@thanitaste.com">support@thanitaste.com</a></li>
                    <li><strong>Phone:</strong> <a href="tel:+919876543210">+91-9876543210</a></li>
                    <li><strong>Address:</strong> 123 Flavor Street, Chennai, Tamil Nadu, India</li>
                    <li class="contact-socials">
                        <strong>Social Media:</strong>
                        <a href="#" title="Instagram" class="contact-social-icon"><img
                                src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/instagram.svg"
                                alt="Instagram"></a>
                        <a href="#" title="Facebook" class="contact-social-icon"><img
                                src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/facebook.svg"
                                alt="Facebook"></a>
                        <a href="#" title="Twitter" class="contact-social-icon"><img
                                src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/twitter.svg"
                                alt="Twitter"></a>
                    </li>
                </ul>
            </div>
            <div class="contact-form-col">
                <form class="contact-form-main" id="contact-form-main"
                    onsubmit="event.preventDefault(); submitContactForm();">
                    <label for="contact-name">Name:</label>
                    <input type="text" id="contact-name" name="name" required>
                    <label for="contact-email">Email:</label>
                    <input type="email" id="contact-email" name="email" required>
                    <label for="contact-message">Message:</label>
                    <textarea id="contact-message" name="message" rows="4" required></textarea>
                    <button type="submit">Submit</button>
                    <div id="contact-form-success" style="display:none;color:#1976d2;margin-top:10px;font-weight:bold;">
                        Thank you for contacting us!</div>
                </form>
            </div>
        </div>
    </section>
    <script>
        function submitContactForm() {
            document.getElementById('contact-form-main').reset();
            document.getElementById('contact-form-success').style.display = 'block';
            setTimeout(function () {
                document.getElementById('contact-form-success').style.display = 'none';
            }, 3000);
        }
    </script>
    <footer class="footer">
        <div class="footer-wave">
            <svg viewBox="0 0 1440 100" width="100%" height="100" preserveAspectRatio="none">
                <path fill="#1976d2" fill-opacity="1"
                    d="M0,64L48,58.7C96,53,192,43,288,53.3C384,64,480,96,576,96C672,96,768,64,864,53.3C960,43,1056,53,1152,69.3C1248,85,1344,107,1392,117.3L1440,128L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z">
                </path>
            </svg>
        </div>
        <!-- <h2 style="text-align: center;font-weight: bold;">Stay Updated...</h2> -->
        <div class="footer-container">
            <div class="footer-brand-info">
                <img src="images/logo.png" alt="ThaniTaste Logo" class="footer-logo">
                <div class="footer-brand-text">
                    <span class="footer-title"><span class="logo-thani" style="color: #000;">THANI</span> <span
                            class="logo-taste">TASTE</span></span>
                    <p class="footer-tagline">Boost Your Taste Naturally</p>
                </div>
            </div>
            <div class="footer-contact">
                <div class="footer-contact-title">Contact Us</div>
                <div class="footer-address">123 Flavor Street,<br>Chennai, Tamil Nadu, India</div>
                <div class="footer-phone">Phone: <a href="tel:+919876543210">+91 98765 43210</a></div>
                <div class="footer-email">Email: <a href="mailto:info@thanitaste.com">info@thanitaste.com</a></div>
            </div>
            <div class="footer-links-vertical">
                <div class="footer-links-title">Quick Links</div>
                <a href="product.php">Products</a>
				<a href="about.php">About</a>
				<a href="contact.php">Contact</a>
				<a href="login.php">Login</a>
            </div>
            <div class="footer-social">
                <a href="#" title="Instagram" class="footer-social-icon"><img
                        src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/instagram.svg" alt="Instagram"
                        style="width:28px;height:28px;filter:invert(1);"></a>
                <a href="#" title="Facebook" class="footer-social-icon"><img
                        src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/facebook.svg" alt="Facebook"
                        style="width:28px;height:28px;filter:invert(1);"></a>
                <a href="#" title="Twitter" class="footer-social-icon"><img
                        src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/twitter.svg" alt="Twitter"
                        style="width:28px;height:28px;filter:invert(1);"></a>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2025 ThaniTaste. All rights reserved.
        </div>
    </footer>
</body>

</html>