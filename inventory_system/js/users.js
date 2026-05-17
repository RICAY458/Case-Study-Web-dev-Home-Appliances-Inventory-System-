function openModal(modalId) {
    document.getElementById('userModalTitle').innerText = "Add New User";
    document.getElementById('user-edit-id').value = "";
    document.getElementById('user-username').value = "";
    document.getElementById('user-fullname').value = "";
    document.getElementById('user-password').value = "";
    
    document.getElementById('user-password').required = true;
    
    document.getElementById(modalId).style.display = "block";
}

function editUser(id, username, fullname) {
    document.getElementById('userModalTitle').innerText = "Edit User";
    document.getElementById('user-edit-id').value = id;
    document.getElementById('user-username').value = username;
    document.getElementById('user-fullname').value = fullname;
    
    document.getElementById('user-password').value = "";
    document.getElementById('user-password').required = false;
    
    document.getElementById('addUserModal').style.display = "block";
}

function closeModal() {
    document.getElementById('addUserModal').style.display = "none";
}

function confirmDelete(url) {
    if (confirm("Are you sure you want to delete this user? This cannot be undone?")) {
        window.location.href = url;
    }
}

window.onclick = function(event) {
    let modal = document.getElementById('addUserModal');
    if (event.target == modal) {
        closeModal();
    }
}
