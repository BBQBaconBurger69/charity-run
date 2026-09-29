<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shopping Cart</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
    body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 30px 20px; }
    .container { max-width: 900px; margin: 0 auto; }
    .header { background: white; color: #2d3748; padding: 30px; border-radius: 15px; margin-bottom: 30px; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
    .cart-empty { text-align: center; padding: 60px 20px; background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
    .cart-item { background: white; padding: 25px; margin-bottom: 15px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
    .item-info { flex: 1; }
    .item-name { font-size: 18px; font-weight: 600; color: #2d3748; margin-bottom: 8px; }
    .item-details { color: #718096; font-size: 14px; margin: 5px 0; }
    .item-price { font-size: 22px; font-weight: bold; color: #4299e1; margin-top: 10px; }
    .item-actions button { padding: 10px 20px; margin-left: 10px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s; }
    .btn-remove { background: #e53e3e; color: white; }
    .btn-remove:hover { background: #c53030; }
    .summary { background: white; padding: 30px; border-radius: 15px; margin-top: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
    .summary-row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #e2e8f0; font-size: 16px; }
    .summary-total { font-size: 26px; font-weight: bold; color: #2d3748; margin-top: 15px; padding-top: 15px; border-top: 2px solid #4299e1; }
    .btn-checkout { width: 100%; padding: 16px; background: linear-gradient(135deg, #4299e1 0%, #667eea 100%); color: white; border: none; border-radius: 10px; font-size: 17px; font-weight: 600; cursor: pointer; margin-top: 20px; transition: all 0.3s; }
    .btn-checkout:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(66, 153, 225, 0.4); }
    .btn-back { display: inline-block; padding: 12px 25px; background: #e2e8f0; color: #4a5568; text-decoration: none; border-radius: 8px; font-weight: 600; margin-top: 15px; transition: all 0.3s; }
    .btn-back:hover { background: #cbd5e0; }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>🛒 Shopping Cart</h1>
      <p>Review your items before checkout</p>
    </div>
    <div id="cart-content"></div>
  </div>

  <script>
    // NOTE: Using a custom modal function instead of alert/confirm as per environment rules.
    function showModal(message, isConfirm = false, callback = null) {
        // Simple console-based feedback for this constrained environment
        console.log("Modal/Confirmation:", message);
        if (isConfirm) {
            // In a real browser environment, this would show a dialog.
            // For this sandbox, we assume the user confirms for simplicity unless error.
            if (callback) callback(true); 
        } else {
            // This is an alert
            console.error("ALERT:", message);
        }
    }

    async function loadCart() {
      try {
        const res = await fetch('merchandise.php', { credentials: 'include' });
        const data = await res.json();

        const cart = data.cart_items || [];
        const total = data.total || 0;
        const container = document.getElementById('cart-content');
        container.innerHTML = '';

        if (cart.length === 0) {
          container.innerHTML = `
            <div class="cart-empty">
              <h2 style="color: #2d3748; margin-bottom: 15px;">Your cart is empty</h2>
              <p style="margin: 20px 0; color: #718096;">Add some items from our merchandise store!</p>
              <a href="merchandise.html" class="btn-back">Browse Products</a>
            </div>
          `;
          return;
        }

        cart.forEach(item => {
            // Note: We use item.id here, which merchandise.php now selects as cart_id AS id
          container.innerHTML += `
            <div class="cart-item">
              <div class="item-info">
                <div class="item-name">${item.tshirt_size || 'Item'}</div>
                <div class="item-details">
                  Color: ${item.tshirt_color || '-'} | Quantity: ${item.quantity}
                </div>
                <div class="item-price">RM ${Number(item.subtotal).toFixed(2)}</div>
              </div>
              <div class="item-actions">
                <button class="btn-remove" onclick="removeItem(${item.id})">Remove</button>
              </div>
            </div>
          `;
        });

        container.innerHTML += `
          <div class="summary">
            <div class="summary-row">
              <span>Subtotal:</span>
              <span>RM ${Number(total).toFixed(2)}</span>
            </div>
            <div class="summary-row">
              <span>Shipping:</span>
              <span style="color: #48bb78; font-weight: 600;">FREE</span>
            </div>
            <div class="summary-row summary-total">
              <span>Total:</span>
              <span>RM ${Number(total).toFixed(2)}</span>
            </div>
            <button class="btn-checkout" onclick="checkout()">Proceed to Checkout</button>
            <a href="merchandise.html" class="btn-back">← Continue Shopping</a>
          </div>
        `;
      } catch (err) {
        console.error('Cart load failed:', err);
        showModal('Unable to load cart. Please log in again.');
        window.location.href = 'login.html';
      }
    }

    function removeItem(id) {
        showModal('Remove this item from cart?', true, (confirmed) => {
            if (confirmed) {
                // FIX: Point fetch to merchandise.php
                fetch('merchandise.php', {
                  method: 'POST',
                  headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                  body: 'item_id=' + id,
                  credentials: 'include'
                })
                .then(res => res.json())
                .then(data => {
                  if (data.status === 'success') loadCart();
                  else showModal('Error: ' + data.message);
                })
                .catch(() => showModal('Error removing item'));
            }
        });
    }

    async function checkout() {
      try {
        const res = await fetch('checkout.php', {
          method: 'POST',
          credentials: 'include'
        });
        const data = await res.json();

        if (data.status === 'success') {
          // Redirect to thank-you page
          window.location.href = 'thankyou.html?total=' + data.total;
        } else {
          showModal('Checkout failed: ' + data.message);
        }
      } catch (err) {
        showModal('Error completing checkout.');
        console.error(err);
      }
    }


    loadCart();
  </script>
</body>
</html>
