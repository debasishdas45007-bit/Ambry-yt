// ============================================
// AMBRY - Site Interactions
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // Confirm before deleting a product (admin panel)
    const deleteLinks = document.querySelectorAll('a[href*="delete-product.php"]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            if (!confirm('Are you sure you want to delete this product?')) {
                e.preventDefault();
            }
        });
    });

    // Prevent quantity input from going below 1
    const qtyInputs = document.querySelectorAll('input[type="number"][name="quantity"], input[type="number"][name^="qty"]');
    qtyInputs.forEach(input => {
        input.addEventListener('change', function () {
            if (this.value < 1 || this.value === '') {
                this.value = 1;
            }
        });
    });

    // Simple fade-in effect for product cards as they load
    const cards = document.querySelectorAll('.product-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        setTimeout(() => {
            card.style.transition = 'opacity 0.4s ease';
            card.style.opacity = '1';
        }, index * 80);
    });

});