// Modal Controls (for Add/Edit Forms)
let currentModal = null;

// Open Modal
function openModal(modalId) {
    currentModal = document.getElementById(modalId);
    if (currentModal) {
        currentModal.style.display = "block";
        // Reset form on open
        const form = currentModal.querySelector('form');
        if (form) form.reset();
        // Clear edit ID
        document.getElementById('edit-id').value = "";
    }
}

// Close Modal
function closeModal() {
    if (currentModal) currentModal.style.display = "none";
}

// Close Modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = "none";
    }
};

// Delete Confirmation
function confirmDelete(url) {
    if (confirm("Are you sure you want to delete this record?")) {
        window.location.href = url;
    }
}

// Populate Edit Form (for Products)
function editProduct(id, name, category, price, stock) {
    openModal('addProductModal');
    document.getElementById('modalTitle').textContent = "Edit Product";
    document.getElementById('edit-id').value = id;
    document.getElementById('product-name').value = name;
    document.getElementById('product-category').value = category;
    document.getElementById('product-price').value = price;
    document.getElementById('product-stock').value = stock;
}

// Populate Edit Form (for Users)
function editUser(id, username, fullname) {
    openModal('addUserModal');
    document.getElementById('userModalTitle').textContent = "Edit User";
    document.getElementById('user-edit-id').value = id;
    document.getElementById('user-username').value = username;
    document.getElementById('user-fullname').value = fullname;
}

// Check if user is logged in (client-side)
function checkLogin() {
    const isLoggedIn = <?php echo isset($_SESSION['id']) ? 'true' : 'false'; ?>;
    if (!isLoggedIn) {
        window.location.href = "../index.php";
    }
}
checkLogin();

// Add a function to handle logout
function logout() {
    window.location.href = "../logout.php"; // Redirect to logout script
}

// Run on page load for protected pages
window.addEventListener('load', function() {
    if (window.location.pathname.includes('pages/')) {
        checkLogin();

        // Create logout button
        const logoutButton = document.createElement('button');
        logoutButton.textContent = 'Logout';
        logoutButton.onclick = logout;
        logoutButton.style.cssText = `
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 8px 12px;
            background-color: #f44336;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
        `; // Basic styling - adjust as needed

        // Append the button to the body (or another appropriate element)
        document.body.appendChild(logoutButton);
    }
});