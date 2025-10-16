document.addEventListener("DOMContentLoaded", function () {
    let cartCount = localStorage.getItem("cartCount") ? parseInt(localStorage.getItem("cartCount")) : 0;
    let cartItems = localStorage.getItem("cartItems") ? JSON.parse(localStorage.getItem("cartItems")) : [];

    // Update cart count on page load
    updateCartCount();

    // Add event listener to all "Add to Cart" buttons
    document.querySelectorAll(".add-to-cart").forEach(button => {
        button.addEventListener("click", function () {
            let productCard = this.closest(".product-card");
            let productName = productCard.querySelector("h3").innerText;
            let productImage = productCard.querySelector("img").src;
            let productDescription = productCard.querySelector("p").innerText;

            let product = {
                name: productName,
                image: productImage,
                description: productDescription
            };

            cartItems.push(product);
            cartCount++;

            // Store updated cart data in local storage
            localStorage.setItem("cartCount", cartCount);
            localStorage.setItem("cartItems", JSON.stringify(cartItems));

            updateCartCount();
            alert(`${productName} added to cart!`);
        });
    });

    function updateCartCount() {
        let cartIcon = document.querySelector(".cart-count");
        if (cartIcon) {
            cartIcon.innerText = cartCount;
        }
    }
});

document.getElementById("checkout-form").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent default form submission

    let address = document.getElementById("address").value.trim();
    let payment = document.getElementById("payment").value;

    if (address === "") {
        alert("Please enter a valid shipping address.");
        return;
    }

    if (payment === "") {
        alert("Please select a payment method.");
        return;
    }

    // Clear the form and show the success message
    document.querySelector("main").innerHTML = `
        <h1>Order Placed Successfully!</h1>
        <p>Thank you for shopping with MedPlus. Your order will be delivered soon.</p>
        <a href="index.html" class="btn">Return to Home</a>
    `;
});

