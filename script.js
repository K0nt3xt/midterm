let isEditMode = false;
let currentEditId = null;

document.addEventListener('DOMContentLoaded', function() {
    loadUsers();
    setupEventListeners();
});

function setupEventListeners() {
    // Submit form
    document.getElementById('userForm').addEventListener('submit', handleFormSubmit);

    // Cancel button
    document.getElementById('cancelBtn').addEventListener('click', resetForm);

    // Image file input change
    document.getElementById('imageFile').addEventListener('change', handleImagePreview);
}

function handleImagePreview(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const previewImg = document.getElementById('previewImg');
            const placeholder = document.getElementById('uploadPlaceholder');

            previewImg.src = event.target.result;
            previewImg.style.display = 'block';
            placeholder.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
}

async function loadUsers() {
    try {
        const response = await fetch('read.php');
        const result = await response.json();

        if (result.success) {
            displayUsers(result.data);
        } else {
            showToast('Không thể tải dữ liệu', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Lỗi kết nối đến server', 'error');
    }
}

function displayUsers(users) {
    const tbody = document.getElementById('usersTableBody');

    if (users.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="no-data">Chưa có người dùng nào</td></tr>';
        return;
    }

    tbody.innerHTML = users.map(user => {
        // Tạo avatar từ chữ cái đầu email nếu không có ảnh
        const firstLetter = user.admin_email.charAt(0).toUpperCase();
        const avatarHtml = user.images
            ? `<img src="${escapeHtml(user.images)}" alt="Avatar" class="user-avatar" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
               <div class="user-avatar-placeholder" style="display: none;">${firstLetter}</div>`
            : `<div class="user-avatar-placeholder">${firstLetter}</div>`;

        return `
            <tr>
                <td data-label="ID">${user.admin_id}</td>
                <td data-label="Ảnh">
                    ${avatarHtml}
                </td>
                <td data-label="Email">${escapeHtml(user.admin_email)}</td>
                <td data-label="Thao tác">
                    <div class="action-buttons">
                        <button class="btn btn-edit" onclick="editUser(${user.admin_id}, '${escapeHtml(user.admin_email)}', '${escapeHtml(user.images || '')}')">
                            Sửa
                        </button>
                        <button class="btn btn-delete" onclick="confirmDelete(${user.admin_id})">
                            Xóa
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}

async function handleFormSubmit(e) {
    e.preventDefault();

    const formData = new FormData();
    const adminId = document.getElementById('admin_id').value;
    const email = document.getElementById('admin_email').value;
    const password = document.getElementById('admin_password').value;
    const imageFile = document.getElementById('imageFile').files[0];
    const imageUrl = document.getElementById('images').value;

    // Validate
    if (!email) {
        showToast('Email không được để trống', 'error');
        return;
    }

    if (!isEditMode && !password) {
        showToast('Mật khẩu không được để trống', 'error');
        return;
    }

    formData.append('admin_email', email);
    if (password) {
        formData.append('admin_password', password);
    }

    // Ưu tiên file upload, nếu không có thì dùng URL
    if (imageFile) {
        formData.append('imageFile', imageFile);
    } else if (imageUrl) {
        formData.append('images', imageUrl);
    }

    const url = isEditMode ? 'update.php' : 'create.php';

    if (isEditMode) {
        formData.append('admin_id', adminId);
    }

    try {
        const response = await fetch(url, {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            showToast(result.message, 'success');
            resetForm();
            loadUsers();
        } else {
            showToast(result.message, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Lỗi kết nối đến server', 'error');
    }
}

function editUser(id, email, images) {
    isEditMode = true;
    currentEditId = id;

    document.getElementById('admin_id').value = id;
    document.getElementById('admin_email').value = email;
    document.getElementById('admin_password').value = '';
    document.getElementById('images').value = images;

    // Show preview if image exists
    if (images) {
        const previewImg = document.getElementById('previewImg');
        const placeholder = document.getElementById('uploadPlaceholder');
        previewImg.src = images;
        previewImg.style.display = 'block';
        placeholder.style.display = 'none';
    }

    document.getElementById('formTitle').textContent = 'Chỉnh sửa Người dùng';
    document.getElementById('btnText').textContent = 'Cập nhật';
    document.getElementById('cancelBtn').style.display = 'inline-flex';
    document.getElementById('passwordHint').textContent = '(Để trống nếu không muốn thay đổi mật khẩu)';
    document.getElementById('admin_password').removeAttribute('required');

    document.querySelector('.form-container').scrollIntoView({ behavior: 'smooth' });
}

function confirmDelete(id) {
    if (confirm('Bạn có chắc chắn muốn xóa người dùng này?')) {
        deleteUser(id);
    }
}

async function deleteUser(id) {
    const formData = new FormData();
    formData.append('admin_id', id);

    try {
        const response = await fetch('delete.php', {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            showToast(result.message, 'success');
            loadUsers();
        } else {
            showToast(result.message, 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        showToast('Lỗi kết nối đến server', 'error');
    }
}

function resetForm() {
    isEditMode = false;
    currentEditId = null;

    document.getElementById('userForm').reset();
    document.getElementById('admin_id').value = '';
    document.getElementById('formTitle').textContent = 'Thêm Người dùng Mới';
    document.getElementById('btnText').textContent = 'Thêm Người dùng';
    document.getElementById('cancelBtn').style.display = 'none';
    document.getElementById('passwordHint').textContent = '';
    document.getElementById('admin_password').setAttribute('required', '');

    // Reset image preview
    const previewImg = document.getElementById('previewImg');
    const placeholder = document.getElementById('uploadPlaceholder');
    previewImg.style.display = 'none';
    previewImg.src = '';
    placeholder.style.display = 'block';
}

function showToast(message, type = 'info') {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = `toast ${type}`;

    setTimeout(() => toast.classList.add('show'), 100);

    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}