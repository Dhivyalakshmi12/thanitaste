<?php
include("connect.php");

if(isset($_POST['id']) && isset($_POST['name']) && isset($_POST['email']) && isset($_POST['contact']) && isset($_POST['address'])){
	$id = $_POST['id'];
	$name = $_POST['name'];
	$email = $_POST['email'];
	$contact = $_POST['contact'];
	$address= $_POST['address'];
	$result = mysqli_query($con, "INSERT INTO orders (id, name, email, contact, address) VALUES ('".mysqli_real_escape_string($con,$id)."', '".mysqli_real_escape_string($con,$name)."', '".mysqli_real_escape_string($con,$email)."', '".mysqli_real_escape_string($con,$contact)."', '".mysqli_real_escape_string($con,$address)."')");
	if($result) {
		// If this is an AJAX request, return JSON; otherwise redirect for normal form submit
		if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'){
			header('Content-Type: application/json');
			echo json_encode(['success' => true, 'message' => 'Order saved']);
			mysqli_close($con);
			exit();
		} else {
			echo "<script>alert('Order received successfully...Now Make the payment'); window.location='product.php';</script>";
			mysqli_close($con);
			exit();
		}
	} else {
		if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'){
			header('Content-Type: application/json');
			echo json_encode(['success' => false, 'message' => 'DB insert failed']);
			mysqli_close($con);
			exit();
		} else {
			echo "<script>alert('Something went wrong. Please try again.');</script>";
		}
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

	<!-- Right cart panel (fixed) -->
	<aside id="cart-panel" style="display:none;position:fixed;right:0;top:80px;width:300px;background:#fff;border-left:1px solid #e6e6e6;padding:12px;max-height:75vh;overflow:auto;z-index:1000;">
		<!-- Cart content will be rendered here by JS -->
	</aside>

	<!-- Floating cart toggle (icon with badge) -->
	<button id="cart-toggle" aria-label="Toggle cart" onclick="toggleCart()" style="position:fixed;right:12px;top:20vh;z-index:1100;background:#1976d2;color:#fff;border-radius:50%;width:52px;height:52px;border:none;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 24px rgba(25,118,210,0.18);">
		<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7 4h-2l-1 2h2l3.6 7.59-1.35 2.45C8.89 16.37 9.5 17 10.27 17h7.45v-2H10.9l.55-1h6.72c.75 0 1.19-.84.84-1.47L17.1 5H7z" fill="#fff"/></svg>
		<span id="cart-badge" style="position:absolute;right:-6px;top:-6px;background:#ff5722;color:#fff;border-radius:50%;padding:3px 6px;font-size:11px;display:none;">0</span>
	</button>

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
					<button class="read-more-btn" onclick="this.closest('.product-info').querySelector('.product-more').style.display='block'; this.style.display='none';">Read More</button>
					<div class="product-more" style="display:none;">
						
						<h4>How to Use:</h4>
						<p>Add a small amount to elevate the flavors of your favorite dishes easily. Ideal for enhancing snacks, meals, and more.</p>
						<h4>Benefits:</h4>
						<ul class="product-list">
							<li>Unlocks deep, natural flavor and aroma</li>
							<li>Absolutely free from synthetic chemicals and MSG</li>
							<li>Suitable for all dietary preferences</li>
							<li>Enhances taste while preserving nutritional quality</li>
						</ul>
						
						<button class="buy-now-btn" onclick="addToCart('Boost Your Taste Naturally',199)">Add to cart</button>
						<div id="order-form-modal" class="order-form-modal" style="display:none;">
							<form id="order-form" class="order-form" onsubmit="event.preventDefault(); saveOrder();" method="post" action="product.php">
								<h3 id="order-title">Order Details</h3>
								<input type="hidden" id="product_name" name="product_name" value="">
								<div id="order-products" style="font-size:0.95rem;color:#333;margin-bottom:8px"></div>
								<label for="orderid">Order ID:</label>
								<input type="text" id="orderid" name="id" value="" readonly>
								<label for="name">Name:</label>
								<input type="text" id="name" name="name" required>
								<label for="email">Email:</label>
								<input type="email" id="email" name="email" required>
								<label for="contact">Contact Number:</label>
								<input type="text" id="contact" name="contact" required>
								<label for="address">Address:</label>
								<textarea id="address" name="address" required></textarea>
								<div class="order-form-btns">
									<button type="button" onclick="closeOrderForm()">Cancel</button>
									<button type="submit">Proceed to Payment</button>
								</div>
							</form>
							<form id="payment-form" class="payment-form" style="display:none;" onsubmit="event.preventDefault(); finalizePayment();">
								<h3>Scan & Pay with GPay</h3>
								<img src="images/GooglePay_QR.png" alt="GPay QR" class="gpay-qr-img" style="max-width:180px;margin:12px auto;display:block;">
								<div class="order-form-btns">
									<button type="button" onclick="backToOrderForm()">Back</button>
									<button type="submit">I've Paid</button>
								</div>
							</form>
							<div id="payment-success-msg" style="display:none;color:#1976d2;margin-top:12px;font-weight:bold;text-align:center;">
								<div id="payment-success-text">ThaniTaste will contact you within 24hrs.</div>
								<div style="margin-top:10px;"><button class="btn" onclick="closePaymentSuccess()">Close</button></div>
							</div>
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
				<!--product 2-->
				<div class="product-card">
				<div class="product-img-wrap">
					<img src="images/garlic1.jpg" alt="Natural Flavor Enhancer" class="product-img">
				</div>
				<div class="product-info">
					<h2 class="product-name">Garlic Peel Powder</h2>
					<h3 class="product-sub">Natural Flavor Enhancer – Pure Taste, Naturally Created</h3>
					<p class="product-desc">A finely powdered spice blend made from clean, crisp-fried garlic peels, mixed with salt and chili powder. Ideal as a traditional podi when combined with oil or as a seasoning to add a bold, aromatic kick to snacks, rice, and other dishes—offering natural flavor with no artificial additives.</p>
					<button class="read-more-btn" onclick="this.closest('.product-info').querySelector('.product-more').style.display='block'; this.style.display='none';">Read More</button>
					<div class="product-more" style="display:none;">
					<h4>Benefits:</h4>
						<ul class="product-list">
							<li>Made from fried garlic peels, ground to fine powder	</li>
							<li>Balanced with salt and chili for vibrant taste</li>
							<li>Perfect as an oil-mixed podi or snack seasoning</li>
							<li>Chemical-free and naturally flavorful</li>
						</ul>
						<button class="buy-now-btn" onclick="addToCart('Garlic Peel Powder',149)">Add to cart</button>
					</div>
				</div>	
				<!--product 3 noodles masala-->
				<div class="product-card">
				<div class="product-img-wrap">
					<img src="images/maggi.jpg" alt="Natural Flavor Enhancer" class="product-img">
				</div>
				<div class="product-info">
					<h2 class="product-name">Noodle Masala</h2>
					<h3 class="product-sub">Natural Flavor Enhancer – Pure Taste, Naturally Created</h3>
					<p class="product-desc">Bring back nostalgic flavors with this vibrant blend inspired by classic masala tastes. Crafted from natural sources like the flavorful outer layers of onion and garlic, turmeric, and select spices, this blend instantly transforms snacks and meals with rich aroma and taste—no artificial additives required.</p>
					<button class="read-more-btn" onclick="this.closest('.product-info').querySelector('.product-more').style.display='block'; this.style.display='none';">Read More</button>
					<div class="product-more" style="display:none;">
						
						<h4>How to Use:</h4>
						<p>Add a small amount to elevate the flavors of your favorite dishes easily. Ideal for enhancing snacks, meals, and more.</p>
						<h4>Benefits:</h4>
						<ul class="product-list">
							<li>Delivers familiar, crave-worthy masala flavor</li>
							<li>Made with aromatic natural ingredient layers (onion, garlic, turmeric)</li>
							<li>Free from artificial colors, chemicals, and MSG</li>
							<li>Perfect for noodles, snacks, and stir fries</li>
						</ul>
						<button class="buy-now-btn" onclick="addToCart('Noodle Masala',99)">Add to cart</button>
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

	<script>
		// Simple cart stored in localStorage under key 'cart'
		function getCart() {
			try {
				return JSON.parse(localStorage.getItem('cart') || '[]');
			} catch (e) {
				return [];
			}
		}
		function saveCart(cart) {
			localStorage.setItem('cart', JSON.stringify(cart));
		}
		function addToCart(name, price) {
			const cart = getCart();
			const idx = cart.findIndex(i => i.name === name);
			if (idx > -1) {
				cart[idx].qty = (cart[idx].qty || 1) + 1;
			} else {
				cart.push({ name: name, price: price, qty: 1 });
			}
			saveCart(cart);
			renderCart();
			// ensure cart panel is visible on first add
			const panel = document.getElementById('cart-panel');
			if (panel) panel.style.display = 'block';
		}

		function toggleCart() {
			const panel = document.getElementById('cart-panel');
			if (!panel) return;
			panel.style.display = (panel.style.display === 'block') ? 'none' : 'block';
		}
		function removeFromCart(name) {
			let cart = getCart();
			cart = cart.filter(i => i.name !== name);
			saveCart(cart);
			renderCart();
		}
		function changeQty(name, delta) {
			const cart = getCart();
			const idx = cart.findIndex(i => i.name === name);
			if (idx > -1) {
				cart[idx].qty = Math.max(1, (cart[idx].qty || 1) + delta);
				saveCart(cart);
				renderCart();
			}
		}
		function clearCart() {
			saveCart([]);
			renderCart();
		}

		function clearCartConfirm() {
			if (!confirm('Empty the cart? This will remove all items.')) return;
			clearCart();
			const panel = document.getElementById('cart-panel'); if (panel) panel.style.display = 'none';
			const badge = document.getElementById('cart-badge'); if (badge) badge.style.display = 'none';
		}

		function renderCart() {
			const panel = document.getElementById('cart-panel');
			if (!panel) return;
			const cart = getCart();
            // update badge
            const badge = document.getElementById('cart-badge');
            if (badge) {
                const count = cart.reduce((s,i)=> s + (i.qty||0), 0);
                if (count) { badge.style.display = 'inline-block'; badge.textContent = count; } else { badge.style.display = 'none'; }
            }
			if (!cart.length) {
				panel.innerHTML = '<div class="cart-empty">Your cart is empty</div>';
				return;
			}
			let total = 0;
			let html = '<div class="cart-header"><h3>Your Cart</h3><button id="cart-clear-btn" class="btn btn-ghost">Clear</button></div><ul class="cart-list">';
			cart.forEach(item => {
				const subtotal = item.price * item.qty;
				total += subtotal;
				html += '<li class="cart-item">'
					+ '<div class="cart-item-left"> <strong>' + escapeHtml(item.name) + '</strong>'
					+ '<div class="cart-item-controls">'
					+ '<button onclick="changeQty(' + quoteJS(item.name) + ', -1)">-</button>'
					+ '<span class="cart-qty">' + item.qty + '</span>'
					+ '<button onclick="changeQty(' + quoteJS(item.name) + ', 1)">+</button>'
					+ '</div></div>'
					+ '<div class="cart-item-right">₹' + subtotal + '<br><button class="btn btn-small" onclick="removeFromCart(' + quoteJS(item.name) + ')">Remove</button></div>'
					+ '</li>';
			});
			html += '</ul>';
			html += '<div class="cart-footer">Total: ₹' + total + '<div class="cart-actions"><button id="cart-checkout-btn" class="btn">Checkout</button></div></div>';
			panel.innerHTML = html;
			// attach handlers after rendering
			const clearBtn = panel.querySelector('#cart-clear-btn');
			if (clearBtn) clearBtn.addEventListener('click', clearCartConfirm);
			const checkoutBtn = panel.querySelector('#cart-checkout-btn');
			if (checkoutBtn) checkoutBtn.addEventListener('click', openCheckout);
			// fallback: ensure onclick is set as well (some environments remove listeners)
			if (checkoutBtn) checkoutBtn.onclick = openCheckout;
		}

		// Delegated click handler as a safety net: if any element matching the checkout id/class is clicked,
		// call openCheckout. This helps when dynamic wiring fails.
		document.addEventListener('click', function(e){
			const btn = e.target.closest('#cart-checkout-btn, .cart-checkout-btn');
			if (btn) {
				e.preventDefault();
				openCheckout();
			}
		});

		function openCheckout() {
			// populate the order form with cart summary and open modal
			const cart = getCart();
			if (!cart.length) return alert('Your cart is empty');
			const prodNames = cart.map(i => i.name + ' x' + i.qty).join(', ');
			const total = cart.reduce((s,i)=> s + i.price * i.qty, 0);
			// set product_name to cart summary so server receives it (or used in client-only flow)
			const pn = document.getElementById('product_name');
			if (pn) pn.value = prodNames + ' | Total: ₹' + total;
			// populate products list area
			const prodArea = document.getElementById('order-products');
			if (prodArea) {
				prodArea.innerHTML = '<strong>Items:</strong> ' + prodNames + '<br><small>Total: ₹' + total + '</small>';
			}
			// set order id
			const oid = document.getElementById('orderid');
			if (oid) oid.value = 'ORD' + Date.now();
			// open modal
			const modal = document.getElementById('order-form-modal');
			if (modal) modal.style.display = 'block';
			// show order form step
			document.getElementById('order-form').style.display = 'flex';
			document.getElementById('payment-form').style.display = 'none';
			document.getElementById('upload-form').style.display = 'none';
		}

		// save order to server via AJAX and then advance to payment step
		function saveOrder() {
			const form = document.getElementById('order-form');
			const data = new FormData(form);
			fetch('product.php', {
				method: 'POST',
				headers: { 'X-Requested-With': 'XMLHttpRequest' },
				body: data
			}).then(r => r.json()).then(res => {
				if (res && res.success) {
					// advance to payment step
					showPaymentStep();
				} else {
					alert((res && res.message) ? res.message : 'Unable to save order. Try again.');
				}
			}).catch(err => {
				console.error(err);
				alert('Network error while saving order');
			});
		}

		function finalizePayment() {
			// show contact message, clear cart, hide modal
			// show success inside modal
			const payMsg = document.getElementById('payment-success-msg');
			if (payMsg) payMsg.style.display = 'block';
			// clear cart and badge immediately but keep modal open so message stays in the modal container
			clearCart();
			const panel = document.getElementById('cart-panel'); if (panel) panel.style.display = 'none';
			const badge = document.getElementById('cart-badge'); if (badge) badge.style.display = 'none';
		}

		function closePaymentSuccess() {
			// hide the success message and close modal; reset forms
			const payMsg = document.getElementById('payment-success-msg'); if (payMsg) payMsg.style.display = 'none';
			document.getElementById('order-form-modal').style.display = 'none';
			document.getElementById('order-form').reset();
			document.getElementById('payment-form').reset();
			document.getElementById('upload-form').reset();
		}
		

		// small helpers
	// return a JS single-quoted literal with single-quotes escaped
	function quoteJS(s) { return '\'' + String(s).replace(/\\/g,'\\\\').replace(/'/g, "\\'") + '\''; }
		function escapeHtml(str) {
			if (!str) return '';
			return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
		}

		// render cart on load
		document.addEventListener('DOMContentLoaded', function() {
			renderCart();
			// if cart has items show panel
			const panel = document.getElementById('cart-panel');
			const cart = getCart();
			if (panel && cart.length) panel.style.display = 'block';
		});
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
				<div class="footer-phone">Phone: <a href="tel:+91 88834 16720">7806977057, +91 88834 16720</a></div>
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
</body>
<script>
function showOrderForm(productName) {
	document.getElementById('order-form-modal').style.display = 'block';
	document.getElementById('order-form').style.display = 'flex';
	document.getElementById('payment-form').style.display = 'none';
	document.getElementById('upload-form').style.display = 'none';
	// Set unique order id and product name
	document.getElementById('orderid').value = 'ORD' + Date.now();
	if (productName) {
		var pn = document.getElementById('product_name');
		if (pn) pn.value = productName + ' | Single Item';
		var title = document.getElementById('order-title');
		if (title) title.textContent = 'Order Details - ' + productName;
		var prodArea = document.getElementById('order-products');
		if (prodArea) prodArea.innerHTML = '<strong>Items:</strong> ' + productName + '<br><small>Single item</small>';
	}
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
			// show success and clear cart
			document.getElementById('order-success-msg').style.display = 'block';
			setTimeout(function() {
				// hide modal
				document.getElementById('order-form-modal').style.display = 'none';
				document.getElementById('order-success-msg').style.display = 'none';
				// reset forms
				document.getElementById('order-form').reset();
				document.getElementById('payment-form').reset();
				document.getElementById('upload-form').reset();
				// clear cart and update UI
				clearCart();
				const panel = document.getElementById('cart-panel'); if (panel) panel.style.display = 'none';
				const badge = document.getElementById('cart-badge'); if (badge) badge.style.display = 'none';
			}, 2000);
}
</script>
</html>