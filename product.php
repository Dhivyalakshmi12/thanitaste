<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ThaniTaste</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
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
		<img class="slider-image active" src="images/img5.png" alt="Food 1">
		<img class="slider-image" src="images/img5.png" alt="Food 2">
		<img class="slider-image" src="images/img5.png" alt="Food 3">
		<div class="slider-content">
		<div class="slider-quote" id="slider-quote">
			<h2 style="font-weight: bold">Boost Your Taste Naturally.</h2>
		</div></div>


		</section>

		<!-- Usage Tips Section -->
		
		<!-- Product Card Section -->
		<section class="product-card-section">
			<div class="product-card">
				<div class="product-img-wrap">
					<img src="images/img5.png" alt="Natural Flavor Enhancer" class="product-img">
				</div>
				<div class="product-info">
					<h2 class="product-name">Boost Your Taste Naturally</h2>
					<h3 class="product-sub">Natural Flavor Enhancer – Pure Taste, Naturally Created</h3>
					<p class="product-desc">Experience a breakthrough in natural taste enhancement with our flavor booster, crafted from nature’s powerful ingredients. This blend awakens the true essence of flavor in every dish, delivering complexity and depth without any artificial additives.</p>
					<button class="read-more-btn" onclick="document.getElementById('product-more').style.display='block';this.style.display='none';">Read More</button>
					<div id="product-more" style="display:none;">
						<h4>Key Ingredients:</h4>
						<ul class="product-list">
							<li>Carefully extracted essence from onion and garlic outer layers</li>
							<li>Selected aromatic spices for a vibrant aroma</li>
							<li>Soya sauce for rich, bold umami notes</li>
						</ul>
						<h4>How to Use:</h4>
						<p>Add a small amount to elevate the flavors of your favorite dishes easily. Ideal for enhancing snacks, meals, and more.</p>
						<h4>Benefits:</h4>
						<ul class="product-list">
							<li>Unlocks deep, natural flavor and aroma</li>
							<li>Absolutely free from synthetic chemicals and MSG</li>
							<li>Suitable for all dietary preferences</li>
							<li>Enhances taste while preserving nutritional quality</li>
						</ul>
						<h4>Packaging/Size Information:</h4>
						<p>Available in 50gms, 100gms and 200gms packs (sealed) to maintain freshness and quality.</p>
						<button class="buy-now-btn" onclick="showOrderForm()">Buy Now</button>
						<div id="order-form-modal" class="order-form-modal" style="display:none;">
							<form id="order-form" class="order-form" onsubmit="event.preventDefault(); showPaymentStep();">
								<h3>Order Details</h3>
								<label for="orderid">Order ID:</label>
								<input type="text" id="orderid" name="orderid" value="ORD${Date.now()}" readonly>
								<label for="name">Name:</label>
								<input type="text" id="name" name="name" required>
								<label for="address">Address:</label>
								<textarea id="address" name="address" required></textarea>
								<label for="quantity">Quantity Type:</label>
								<select id="quantity" name="quantity" required>
									<option value="">Select</option>
									<option value="50gms">50gms</option>
									<option value="100gms">100gms</option>
									<option value="200gms">200gms</option>
								</select>
								<div class="order-form-btns">
									<button type="button" onclick="closeOrderForm()">Cancel</button>
									<button type="submit">Confirm & Pay Now</button>
								</div>
							</form>
							<form id="payment-form" class="payment-form" style="display:none;" onsubmit="event.preventDefault(); showUploadStep();">
								<h3>Scan & Pay with GPay</h3>
								<img src="images/GooglePay_QR.png" alt="GPay QR" class="gpay-qr-img" style="max-width:180px;margin:12px auto;display:block;">
								<div class="order-form-btns">
									<button type="button" onclick="backToOrderForm()">Back</button>
									<button type="submit">I've Paid</button>
								</div>
							</form>
							<form id="upload-form" class="upload-form" style="display:none;" onsubmit="event.preventDefault(); submitOrder();">
								<h3>Upload Payment Screenshot</h3>
								<input type="file" id="screenshot" name="screenshot" accept="image/*" required>
								<div class="order-form-btns">
									<button type="button" onclick="backToPaymentForm()">Back</button>
									<button type="submit">Submit</button>
								</div>
								<div id="order-success-msg" style="display:none;color:#1976d2;margin-top:10px;font-weight:bold;">Order submitted! Thank you for your purchase.</div>
							</form>
						</div>
					</div>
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
		<section class="usage-tips-section">
			<div class="usage-tips-container">
				<h2 class="usage-tips-title">Unlock a World of Flavor with Every Pinch</h2>
				<p class="usage-tips-desc">Transform everyday dishes into extraordinary experiences with our natural flavor enhancer. Just a pinch unlocks hidden layers of taste and aroma, turning simple meals into memorable flavors.</p>
				<h4 class="usage-tips-sub">Usage Tips / Directions to Use</h4>
				<ul class="usage-tips-list">
					<li>Elevate your morning snacks by sprinkling on roasted chickpeas or spiced nuts</li>
					<li>Infuse your homemade dips and dressings with a bold, natural kick</li>
					<li>Add to rice bowls or grain salads for an unexpected burst of flavor</li>
					<li>Stir into creamy soups or curries to deepen richness without overpowering</li>
					<li>Sprinkle on fresh popcorn or roasted seeds for a gourmet twist.</li>
				</ul>
			</div>
		</section>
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
</body>
<script>
function showOrderForm() {
	document.getElementById('order-form-modal').style.display = 'block';
	document.getElementById('order-form').style.display = 'flex';
	document.getElementById('payment-form').style.display = 'none';
	document.getElementById('upload-form').style.display = 'none';
	// Set unique order id
	document.getElementById('orderid').value = 'ORD' + Date.now();
}
function closeOrderForm() {
	document.getElementById('order-form-modal').style.display = 'none';
}
function showPaymentStep() {
	document.getElementById('order-form').style.display = 'none';
	document.getElementById('payment-form').style.display = 'flex';
}
function backToOrderForm() {
	document.getElementById('payment-form').style.display = 'none';
	document.getElementById('order-form').style.display = 'flex';
}
function showUploadStep() {
	document.getElementById('payment-form').style.display = 'none';
	document.getElementById('upload-form').style.display = 'flex';
}
function backToPaymentForm() {
	document.getElementById('upload-form').style.display = 'none';
	document.getElementById('payment-form').style.display = 'flex';
}
function submitOrder() {
	document.getElementById('order-success-msg').style.display = 'block';
	setTimeout(function() {
		document.getElementById('order-form-modal').style.display = 'none';
		document.getElementById('order-success-msg').style.display = 'none';
		document.getElementById('order-form').reset();
		document.getElementById('payment-form').reset();
		document.getElementById('upload-form').reset();
	}, 2500);
}
</script>
</html>