// Shopping Cart JavaScript Functionality
//3ndak tnssa panier rah hiyta chario
// Global variables
let currentProduct = null;

// Function to open cart modal with product information
function openCart(productName, productPrice, productImage) {
    currentProduct = {
        name: productName,
        price: productPrice,
        image: productImage
    };
    
    // Update modal content
    document.getElementById('cartProductName').textContent = productName;
    document.getElementById('cartProductPrice').textContent = productPrice + ' MAD';
    document.getElementById('cartProductImage').src = productImage;
    document.getElementById('quantity').value = 1;
    
    // Show modal
    document.getElementById('cartModal').style.display = 'block';
    document.body.style.overflow = 'hidden'; // Prevent background scrolling
}

// Function to close cart modal
function closeCart() {
    document.getElementById('cartModal').style.display = 'none';
    document.body.style.overflow = 'auto'; // Restore scrolling
    currentProduct = null;
}

// Function to proceed to checkout
function proceedToCheckout() {
    const quantity = document.getElementById('quantity').value;
    
    if (currentProduct && quantity > 0) {
        // Here you can add your checkout logic
        // For now, we'll show an alert with the order details
        const totalPrice = parseFloat(currentProduct.price) * parseInt(quantity);
        
        alert(`Commande confirmée!\n\n` +
              `Produit: ${currentProduct.name}\n` +
              `Prix unitaire: ${currentProduct.price} MAD\n` +
              `Quantité: ${quantity}\n` +
              `Total: ${totalPrice.toFixed(2)} MAD\n\n` +
              `Merci pour votre achat!`);
        
        closeCart();
    }
}

// Function to handle buy button clicks
function handleBuyClick(event, productName, productPrice, productImage) {
    event.preventDefault(); // Prevent default link behavior
    openCart(productName, productPrice, productImage);
}

// Close modal when clicking outside of it
window.onclick = function(event) {
    const modal = document.getElementById('cartModal');
    if (event.target === modal) {
        closeCart();
    }
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeCart();
    }
});

// Initialize cart functionality when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners to all buy buttons
    const buyButtons = document.querySelectorAll('.buy-button');
    buyButtons.forEach(button => {
        // Extract product info from the button's parent elements
        const productCard = button.closest('.product, .product-card');
        if (productCard) {
            const productName = productCard.querySelector('h2, h3, .product-title')?.textContent || 'Produit';
            const productPrice = productCard.querySelector('.price, .product-price')?.textContent.replace('MAD', '').trim() || '0';
            const productImage = productCard.querySelector('img')?.src || '';
            
            button.addEventListener('click', function(event) {
                handleBuyClick(event, productName, productPrice, productImage);
            });
        }
    });
    
    // Add close button functionality
    const closeBtn = document.querySelector('.close-cart');
    if (closeBtn) {
        closeBtn.addEventListener('click', closeCart);
    }
});
