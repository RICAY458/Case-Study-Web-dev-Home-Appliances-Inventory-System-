
// Function  (Add mode)
function openModal(modalId) {
    document.getElementById('modalTitle').innerText = "Add New Product";
    document.getElementById('edit-id').value = "";
    document.getElementById('product-name').value = "";
    document.getElementById('product-category').value = "";
    document.getElementById('product-price').value = "";
    document.getElementById('product-stock').value = "";
    document.getElementById(modalId).style.display = "block";
}

// Function for edit
function editProduct(id, name, category, price, stock) {
    document.getElementById('modalTitle').innerText = "Edit Product";
    document.getElementById('edit-id').value = id;
    document.getElementById('product-name').value = name;
    document.getElementById('product-category').value = category;
    document.getElementById('product-price').value = price;
    document.getElementById('product-stock').value = stock;
    document.getElementById('addProductModal').style.display = "block";
}

function closeModal() {
    document.getElementById('addProductModal').style.display = "none";
}

// Function for Delete confirmation
function confirmDelete(url) {
    if (confirm("Are you sure you want to delete this product?")) {
         window.location.href = url;
    }
}

window.onclick = function(event) {
    let modal = document.getElementById('addProductModal');
    if (event.target == modal) {
        closeModal();
    }
}