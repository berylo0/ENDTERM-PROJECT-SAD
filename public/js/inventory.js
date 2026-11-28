/**
 * Inventory Management JavaScript
 */

// Open Add Product Modal
function openAddProductModal() {
    document.getElementById('addProductModal').style.display = 'flex';
}

// Close Add Product Modal
function closeAddProductModal() {
    document.getElementById('addProductModal').style.display = 'none';
    document.getElementById('addProductModal').querySelector('form').reset();
}

// Open Update Stock Modal
function openUpdateStockModal(productId, productName, currentStock) {
    document.getElementById('update_product_id').value = productId;
    document.getElementById('update_product_name').textContent = productName;
    document.getElementById('current_stock').textContent = currentStock;
    document.getElementById('quantity').value = currentStock;
    document.getElementById('updateStockModal').style.display = 'flex';
}

// Close Update Stock Modal
function closeUpdateStockModal() {
    document.getElementById('updateStockModal').style.display = 'none';
    document.getElementById('updateStockModal').querySelector('form').reset();
}

// Confirm Delete
function confirmDelete(productId, productName) {
    if (confirm(`Are you sure you want to delete "${productName}"?\n\nThis action cannot be undone.`)) {
        document.getElementById('delete_product_id').value = productId;
        document.getElementById('deleteForm').submit();
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    const addModal = document.getElementById('addProductModal');
    const updateModal = document.getElementById('updateStockModal');
    
    if (event.target === addModal) {
        closeAddProductModal();
    }
    
    if (event.target === updateModal) {
        closeUpdateStockModal();
    }
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeAddProductModal();
        closeUpdateStockModal();
    }
});

// Auto-dismiss alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 300);
        }, 5000);
    });
});
