document.addEventListener('DOMContentLoaded', () => {
    const cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
    const cartTableBody = document.querySelector('tbody');
    const cartTotalElement = document.querySelector('footer span:last-child');

    function renderCart() {
        cartTableBody.innerHTML = '';
        let total = 0;

        cartItems.forEach(item => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>
                    <div class="product">
                        <img src="/images/products/product-${item.id}.png" alt="" class="product-image" style="width: 100px; height: auto;"/>
                        <p class="produto-nome">${item.name}</p>
                    </div>
                </td>
                <td>R$ ${item.price.toFixed(2)}</td>
                <td>
                    <div class="qty">
                        <button class="decrease-qty" data-product-id="${item.id}"><i class='bx bx-minus'></i></button>
                        <span>${item.quantity}</span>
                        <button class="increase-qty" data-product-id="${item.id}"><i class='bx bx-plus'></i></button>
                    </div>
                </td>
                <td>R$ ${(item.price * item.quantity).toFixed(2)}</td>
                <td>
                    <button class="remove" data-product-id="${item.id}"><i class='bx bx-x'></i></button>
                </td>
            `;
            cartTableBody.appendChild(row);
            total += item.price * item.quantity;
        });

        cartTotalElement.textContent = `R$ ${total.toFixed(2)}`;
    }

    function updateCart() {
        localStorage.setItem('cartItems', JSON.stringify(cartItems));
        renderCart();
    }

    cartTableBody.addEventListener('click', (event) => {
        const target = event.target.closest('button');
        if (!target) return;

        const productId = target.dataset.productId;
        const itemIndex = cartItems.findIndex(item => item.id == productId);
        if (itemIndex === -1) return;

        if (target.classList.contains('decrease-qty')) {
            if (cartItems[itemIndex].quantity > 1) {
                cartItems[itemIndex].quantity -= 1;
            } else {
                cartItems.splice(itemIndex, 1);
            }
        } else if (target.classList.contains('increase-qty')) {
            cartItems[itemIndex].quantity += 1;
        } else if (target.classList.contains('remove')) {
            cartItems.splice(itemIndex, 1);
        }

        updateCart();
    });


    renderCart();
});
