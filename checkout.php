<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Checkout | Rooh Jewels</title>
 
  <script src="checkout.js" defer></script>
 
<style>

body {
  font-family: 'Poppins', sans-serif;
  background: #fff8f2;
  color: #4b3a2f;
  margin: 0;
  line-height: 1.6;
}


header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 20px;
  background: linear-gradient(135deg, #b78b7e, #d4a88c);
  color: white;
  position: sticky;
  top: 0;
  border-radius: 0 0 15px 15px;
}

header h1 {
  font-family: 'Playfair Display', serif;
  font-size: 1.8rem;
  margin: 0;
}

nav a {
  color: white;
  text-decoration: none;
  padding: 8px 12px;
  border-radius: 6px;
  font-weight: 600;
}

nav a:hover {
  background: rgba(255,255,255,0.2);
}


.about-intro {
  padding-top: 60px; /* gives space below the sticky header */
}


.btn, .confirm-btn, .newsletter button {
  background: #b78b7e;
  color: white;
  padding: 10px 20px;
  border-radius: 20px;
  border: none;
  cursor: pointer;
  font-weight: 600;
  text-decoration: none;
}

.btn:hover, .confirm-btn:hover, .newsletter button:hover {
  background: #d4a88c;
}


.about-intro, .featured, .newsletter, .cart-section {
  text-align: center;
  padding: 40px 15px;
  margin: 20px auto;
  max-width: 900px;
  border-radius: 12px;
  background: #fff2e0;
}

.about-intro h2, .featured h2 {
  color: #b78b7e;
}


.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 15px;
  margin-top: 20px;
}

.product {
  background: #fff8f2;
  padding: 15px;
  border-radius: 12px;
  text-align: center;
}

.product h3 {
  color: #b78b7e;
}

.price {
  font-weight: 600;
  color: #8c5b4d;
}


.cart-item {
  display: flex;
  justify-content: space-between;
  padding: 10px;
  margin: 10px auto;
  background: #fff2e0;
  border-radius: 10px;
  max-width: 700px;
}


.checkout-form input,
.checkout-form textarea,
.checkout-form select,
.newsletter input {
  width: 100%;
  padding: 8px;
  margin-top: 5px;
  border-radius: 6px;
  border: 1px solid #d4a88c;
}


footer {
  background: linear-gradient(135deg, #b78b7e, #d4a88c);
  color: white;
  text-align: center;
  padding: 15px;
  font-size: 0.9rem;
}


@media (max-width: 768px) {
  header {
    flex-direction: column;
  }
  nav {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .hero h2 {
    font-size: 1.5rem;
  }
}
</style>


</head>
<body>
  <header>
    <img src="logo.jpg" alt="Rooh Jewels Logo">
    <h1>💎 Rooh Jewels</h1>
    <nav>
      <a href="index.html">Home</a>
      <a href="products.html">Products</a>
      <a href="cart.html">Cart</a>
      <a href="logout.php">Logout</a>
    </nav>
    
  </header>

  <section class="checkout-section">
    <div class="checkout-container">
      <h2>Checkout 💖</h2>

      <form id="checkout-form">
        <label>Full Name</label>
        <input type="text" name="fullname" placeholder="Enter your name" required>
        <br><br>

        <label>Address</label>
        <textarea name="address" placeholder="Enter your shipping address" required></textarea>
        <br><br>

        <label>Payment Method</label>
        <select name="payment" id="paymentMethod" required>
          <option value="">-- Select Payment Option --</option>
          <option value="UPI">UPI</option>
          <option value="Card">Credit/Debit Card</option>
          <option value="COD">Cash on Delivery</option>
        </select>

        <div id="paymentSection"></div>

        <button type="submit" class="btn">Confirm Payment</button>
      </form>
    </div>
  </section>

  <footer>
    <p>© 2025 Rooh Jewels | Your Shine, Our Craft ✨</p>
  </footer>
</body>
</html>
