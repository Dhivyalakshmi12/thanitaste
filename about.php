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
		<img class="slider-image active" src="images/slider-4.png" alt="Food 1">
		<img class="slider-image" src="images/slider-4.png" alt="Food 2">
		<img class="slider-image" src="images/slider-4.png" alt="Food 3">
		<div class="slider-content">
		<div class="slider-quote" id="slider-quote">
			<h2 style="font-weight: bold">Boost Your Taste Naturally.</h2>
		</div></div>

					</section>
					<section class="natural-difference-section">
			<div class="nd-container">
					<div class="nd-image-wrap">
							<img src="images/founder.jpg" alt="Founder image" class="nd-image">
					</div>
					<div class="nd-content">
							<h2 class="nd-title">Meet Our Founder</h2>
							<p class="nd-desc">
									Our founder, <strong>V.S SRI DEVI</strong>, started this journey with a simple vision — to bring back the true taste of nature to every kitchen. 
                					With years of experience in food innovation and a deep passion for natural ingredients, he has built a brand that values purity, authenticity, and quality above all.
                			<br><br>
                					Under his leadership, we continue to craft products made from real, natural sources — without artificial flavors or preservatives — so you can enjoy food as nature intended.
							</p>
					</div>
			</div>
	</section>

					<!-- How We Work Section -->
					<section class="how-we-work-section">
						<div class="hww-container">
							<h2 class="hww-title">How We Work</h2>
							<div class="hww-steps">
								<div class="hww-step">
									<div class="hww-step-icon">🌱</div>
									<div class="hww-step-title">Sourcing</div>
									<div class="hww-step-desc">We partner with local farmers to source the freshest, most flavorful natural ingredients.</div>
								</div>
								<div class="hww-step">
									<div class="hww-step-icon">🧑‍🍳</div>
									<div class="hww-step-title">Traditional Methods</div>
									<div class="hww-step-desc">Inspired by time-honored recipes, we use gentle processes to preserve taste and nutrients.</div>
								</div>
								<div class="hww-step">
									<div class="hww-step-icon">🔬</div>
									<div class="hww-step-title">Quality & Safety</div>
									<div class="hww-step-desc">Every batch is tested for purity, ensuring a chemical-free, healthy product for your family.</div>
								</div>
								<div class="hww-step">
									<div class="hww-step-icon">🌏</div>
									<div class="hww-step-title">Sustainability</div>
									<div class="hww-step-desc">We upcycle kitchen by-products, reduce waste, and support a greener planet.</div>
								</div>
							</div>
						</div>
					</section>

			<!-- Who We Are Section -->
			<section class="who-we-are-section">
				<div class="who-container">
					<div class="who-icon-col">
						<img src="images/slider-5.png" alt="Natural Flavors" class="who-icon-img">
					</div>
					<div class="who-content-col">
						<h2 class="who-title">Who We Are?</h2>
						<p class="who-desc">
							At <b>Thani Taste</b>, we believe in bringing authentic, natural flavors back to your kitchen. Our journey started with a simple goal—to create a flavor enhancer without chemicals that enhances every meal with real taste and aroma.
						</p>
						<p class="who-desc">
							Our product is made from carefully chosen natural ingredients, inspired by traditional cooking methods. We focus on quality, purity, and creating a healthier choice for families who love great food.
						</p>
						<p class="who-desc">
							We focus on sustainable practices that unlock the natural taste and nutrients hidden in everyday kitchen by products, supporting farmers by giving these valuable resources a new purpose.
						</p>
					</div>
				</div>
			</section>
	<script>
		// Slider logic
		const images = document.querySelectorAll('.slider-image');
		const quotes = [
			'Boost Your Taste Naturally.',
			'Natural Flavor Enhancer-Pure Taste, Zero Chemicals.',
			'Bringing flavors to your table.'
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
				<div class="footer-phone">Phone: <a href="tel:+918883416720">7806977057,+91 88834 16720</a></div>
				<div class="footer-email">Email: <a href="mailto:thanitasteofficial@gmail.com">thanitasteofficial@gmail.com</a></div>
			</div>
			<div class="footer-links-vertical">
				<div class="footer-links-title">Quick Links</div>
				<a href="product.php">Products</a>
				<a href="about.php">About</a>
				<a href="contact.php">Contact</a>
				<a href="login.php">Login</a>
			</div>
			<div class="footer-social">
                <a href="https://www.instagram.com/thani_taste_25" title="Instagram" class="footer-social-icon" target="_blank">
                <img src="https://cdn-icons-png.flaticon.com/512/174/174855.png" 
                alt="Instagram" 
                style="width:28px;height:28px;filter:invert(1);">
                </a>
            </div>
		</div>
	<div class="footer-bottom">
		&copy; 2025 ThaniTaste. All rights reserved.
	</div>
</footer>
</body>
</html>