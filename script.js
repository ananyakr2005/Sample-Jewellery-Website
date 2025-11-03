document.addEventListener("DOMContentLoaded", () => {
  const cartContainer = document.getElementById("cart-items");
  const totalElement = document.getElementById("cart-total");
  const popup = document.getElementById("checkoutPopup");
  const openBtn = document.querySelector(".checkout-btn");
  const closeBtn = document.querySelector(".close-btn");
  const checkoutForm = document.getElementById("checkoutForm");
  const paymentMethod = document.getElementById("paymentMethod");
  const paymentSection = document.getElementById("paymentSection");

  
  function loadCart() {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    cartContainer.innerHTML = "";
    let total = 0;

    if (cart.length === 0) {
      cartContainer.innerHTML = "<p>Your cart is empty. <a href='products.html'>Continue Shopping</a></p>";
      document.querySelector(".cart-summary").style.display = "none";
      return;
    }

    document.querySelector(".cart-summary").style.display = "block";

    cart.forEach((item, index) => {
      total += item.price * item.quantity;
      cartContainer.innerHTML += `
        <div class="cart-item">
          <div>
            <h3>${item.name}</h3>
            <p>Price: ₹${item.price}</p>
            <p>Quantity: 
              <button onclick="updateQuantity(${index}, -1)">−</button>
              ${item.quantity}
              <button onclick="updateQuantity(${index}, 1)">+</button>
            </p>
          </div>
          <button class="remove" onclick="removeItem(${index})">Remove</button>
        </div>`;
    });

    totalElement.textContent = total;
  }

  window.updateQuantity = (index, change) => {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    cart[index].quantity += change;
    if (cart[index].quantity <= 0) cart.splice(index, 1);
    localStorage.setItem("cart", JSON.stringify(cart));
    loadCart();
  };

  window.removeItem = (index) => {
    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    cart.splice(index, 1);
    localStorage.setItem("cart", JSON.stringify(cart));
    loadCart();
  };


  openBtn.addEventListener("click", () => popup.style.display = "flex");
  closeBtn.addEventListener("click", () => popup.style.display = "none");
  window.addEventListener("click", e => { if (e.target === popup) popup.style.display = "none"; });


  paymentMethod.addEventListener("change", () => {
    paymentSection.innerHTML = "";

    if (paymentMethod.value === "upi") {
      paymentSection.innerHTML = `
        <label>UPI ID</label>
        <input type="text" name="upi_id" placeholder="example@upi" required>
      `;
    } else if (paymentMethod.value === "card") {
      paymentSection.innerHTML = `
        <label>Card Number</label>
        <input type="text" name="card_number" maxlength="16" placeholder="XXXX XXXX XXXX XXXX" required>
        <label>Expiry Date</label>
        <input type="month" name="expiry" required>
        <label>CVV</label>
        <input type="password" name="cvv" maxlength="3" required>
      `;
    }
  });

  checkoutForm.addEventListener("submit", e => {
    e.preventDefault();
    const fullname = checkoutForm.fullname.value.trim();
    const address = checkoutForm.address.value.trim();
    const payment = paymentMethod.value;

    if (!fullname || !address || !payment) {
      alert("Please fill all required fields!");
      return;
    }

    if (payment === "upi" && !checkoutForm.upi_id?.value.trim()) {
      alert("Please enter your UPI ID!");
      return;
    }

    if (payment === "card" && (!checkoutForm.card_number?.value.trim() || !checkoutForm.expiry?.value || !checkoutForm.cvv?.value.trim())) {
      alert("Please fill all card details!");
      return;
    }

    alert("Payment successful! 💎 Thank you for shopping with Rooh Jewels ✨");
    localStorage.removeItem("cart");
    popup.style.display = "none";
    checkoutForm.reset();
    paymentSection.innerHTML = "";
    loadCart();
  });

  loadCart();
});
