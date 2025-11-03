function loadCart() {
  const cartContainer = document.getElementById('cart-items');
  const totalElement = document.getElementById('cart-total');
  let cart = JSON.parse(localStorage.getItem('cart')) || [];

  cartContainer.innerHTML = '';
  let total = 0;

  if (cart.length === 0) {
    cartContainer.innerHTML = "<p>Your cart is empty. <a href='products.html'>Continue shopping</a></p>";
    document.querySelector('.cart-summary').style.display = 'none';
    return;
  }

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
        <button onclick="removeItem(${index})">Remove</button>
      </div>
    `;
  });

  totalElement.textContent = total;
}
function updateQuantity(index, change) {
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  cart[index].quantity += change;
  if (cart[index].quantity <= 0) cart.splice(index, 1);
  localStorage.setItem('cart', JSON.stringify(cart));
  loadCart();
}
function removeItem(index) {
  let cart = JSON.parse(localStorage.getItem('cart')) || [];
  cart.splice(index, 1);
  localStorage.setItem('cart', JSON.stringify(cart));
  loadCart();
}
document.getElementById('checkout-btn').addEventListener('click', () => {
  window.location.href = 'checkout.html';
});

loadCart();