document.addEventListener("DOMContentLoaded", () => {
  const paymentMethod = document.getElementById('paymentMethod');
  const paymentSection = document.getElementById('paymentSection');
  const checkoutForm = document.getElementById('checkout-form');

  paymentMethod.addEventListener('change', () => {
    paymentSection.innerHTML = '';

    if (paymentMethod.value === 'UPI') {
      paymentSection.innerHTML = `
        <label>UPI ID</label>
        <input type="text" name="upi_id" placeholder="example@upi" required>
      `;
    } else if (paymentMethod.value === 'Card') {
      paymentSection.innerHTML = `
        <label>Card Number</label>
        <input type="text" name="card_number" maxlength="16" placeholder="XXXX XXXX XXXX XXXX" required>
        <label>Expiry Date</label>
        <input type="month" name="expiry" required>
        <label>CVV</label>
        <input type="password" name="cvv" maxlength="3" required>
      `;
    } else if (paymentMethod.value === 'COD') {
      paymentSection.innerHTML = `
        <p style="margin-top:10px;color:#8c5b4d;font-weight:600;">
          You selected Cash on Delivery. Please keep exact change ready.
        </p>
      `;
    }
  });

  checkoutForm.addEventListener('submit', e => {
    e.preventDefault();

    const fullname = checkoutForm.fullname.value.trim();
    const address = checkoutForm.address.value.trim();
    const payment = paymentMethod.value;

    if (!fullname || !address || !payment) {
      alert("Please fill all required fields!");
      return;
    }

    if (payment === "UPI" && !checkoutForm.upi_id?.value.trim()) {
      alert("Please enter your UPI ID!");
      return;
    }

    if (payment === "Card" && (!checkoutForm.card_number?.value.trim() || !checkoutForm.expiry?.value || !checkoutForm.cvv?.value.trim())) {
      alert("Please fill all card details!");
      return;
    }

    alert("Payment successful! Thank you for shopping with Rooh Jewels 💎");
    localStorage.removeItem('cart');
    window.location.href = 'index.html';
  });
});
