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
				<li><a href="#">Home</a></li>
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
		</div></div>

	</section>


	<!-- Natural Difference Section -->
	<section class="natural-difference-section">
			<div class="nd-container">
					<div class="nd-image-wrap">
							<img src="images/a1.jpg" alt="Natural Ingredients" class="nd-image">
					</div>
					<div class="nd-content">
							<h2 class="nd-title">Discover the Natural Difference</h2>
							<p class="nd-desc">
									Enhance your meals with our natural flavor enhancer, made using the essence of carefully selected natural ingredients, including the flavorful outer layers of onion and garlic. This unique blend unlocks rich, authentic taste and aroma without any artificial additives.
							</p>
					</div>
			</div>
	</section>


	<!-- Our Promise Section -->
	<section class="promise-section">
		<div class="promise-container">
			<h2 class="promise-title">Our Promise to You</h2>
			<div class="promise-features">
				<div class="promise-feature">
					<span class="promise-icon">🌿</span>
					<div>
						<div class="promise-feature-title">100% Natural</div>
						<div class="promise-feature-desc">No chemicals, no artificial flavors—just pure, natural taste in every sprinkle.</div>
					</div>
				</div>
				<div class="promise-feature">
					<span class="promise-icon">👨‍👩‍👧‍👦</span>
					<div>
						<div class="promise-feature-title">Family Friendly</div>
						<div class="promise-feature-desc">Safe and healthy for all ages, making every meal a moment to cherish.</div>
					</div>
				</div>
				<div class="promise-feature">
					<span class="promise-icon">🌱</span>
					<div>
						<div class="promise-feature-title">Sustainably Sourced</div>
						<div class="promise-feature-desc">We support local farmers and upcycle kitchen by-products for a greener planet.</div>
					</div>
				</div>
				<div class="promise-feature">
					<span class="promise-icon">⭐</span>
					<div>
						<div class="promise-feature-title">Unmatched Flavor</div>
						<div class="promise-feature-desc">Unlock rich aroma and authentic taste in Indian and international cuisines.</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Why Choose Section -->
<section class="why-choose-section">
	<div class="why-choose-container">
		<h2 class="why-choose-title">Why Choose Our Flavor Enhancer?</h2>
		<ul class="why-choose-list">
			<li><span class="why-icon">🌱</span> Made with natural extracts inspired by traditional cooking</li>
			<li><span class="why-icon">🍲</span> Enhances authentic taste for Indian and international cuisines</li>
			<li><span class="why-icon">🚫</span> Free from chemicals and artificial additives</li>
			<li><span class="why-icon">🌿</span> Adds a delightful aroma and natural richness to every meal.</li>
		</ul>
	</div>
		</section>

<!-- Call to Action Section -->
<section class="cta-section">
	<button class="cta-btn">Try It Now – Taste the Natural Difference</button>
</section>

	<script>
		// Slider logic
		const images = document.querySelectorAll('.slider-image');
		const quotes = [
			'Boost Your Taste Naturally',
			'Natural Flavor Enhancer-Pure Taste, Zero Chemicals',
			'Bringing flavors to your table'
		];
		const quoteBox = document.getElementById('slider-quote');
		let idx = 0;
		// Initialize the first quote
		quoteBox.textContent = quotes[0];
		setInterval(() => {
			images[idx].classList.remove('active');
			idx = (idx + 1) % images.length;
			images[idx].classList.add('active');
			quoteBox.textContent = quotes[idx % quotes.length];
		}, 3500);

	</script>

	<script>
	// Redirect to login.html after 2 minutes of scrolling
	let scrollTimerStarted = false;
	let scrollTimeout;
	function startLoginRedirectTimer() {
		if (!scrollTimerStarted) {
			scrollTimerStarted = true;
			scrollTimeout = setTimeout(function() {
				window.location.href = 'login.html';
			}, 120000); // 2 minutes = 120000 ms
		}
	}
	window.addEventListener('scroll', startLoginRedirectTimer, { once: true });
	</script>


<footer class="footer">
	<div class="footer-wave">
		<svg viewBox="0 0 1440 100" width="100%" height="100" preserveAspectRatio="none"><path fill="#1976d2" fill-opacity="1" d="M0,64L48,58.7C96,53,192,43,288,53.3C384,64,480,96,576,96C672,96,768,64,864,53.3C960,43,1056,53,1152,69.3C1248,85,1344,107,1392,117.3L1440,128L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path></svg>
	</div>
		<!-- <h2 style="text-align: center;font-weight: bold;">Stay Updated...</h2> -->
		<div class="footer-container">
			<div class="footer-brand-info">
				<img src="images/logo.png" alt="ThaniTaste Logo" class="footer-logo">
				<div class="footer-brand-text">
					<span class="footer-title"><span class="logo-thani"style="color: #000;">THANI</span> <span class="logo-taste">TASTE</span></span>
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
				<a href="#" title="Instagram" class="footer-social-icon"><img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/instagram.svg" alt="Instagram" style="width:28px;height:28px;filter:invert(1);"></a>
				<a href="#" title="Facebook" class="footer-social-icon"><img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/facebook.svg" alt="Facebook" style="width:28px;height:28px;filter:invert(1);"></a>
				<a href="#" title="Twitter" class="footer-social-icon"><img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/twitter.svg" alt="Twitter" style="width:28px;height:28px;filter:invert(1);"></a>
			</div>
		</div>
	<div class="footer-bottom">
		&copy; 2025 ThaniTaste. All rights reserved.
	</div>
</footer></body>
</html>
