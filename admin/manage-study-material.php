v<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("location: ./index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Study Materials - Unique Academy</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
    }
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f3f4f6;
    margin: 0;
    
}
.manage-container {
    max-width: 1000px;
    margin: 0 auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    padding: 30px;
}
.page-title {
    text-align: center;
    font-size: 1.8rem;
    font-weight: bold;
    color: #333;
    border-bottom: 2px solid #667eea;
    padding-bottom: 15px;
    margin-bottom: 25px;
}
.toolbar {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    margin-bottom: 20px;
    gap: 10px;
}
.toolbar input, .toolbar select {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 1rem;
    width: 250px;
}
.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}
.btn-primary { background-color: #667eea; color: white; }
.btn-primary:hover { background-color: #5a6fd8; }
.btn-danger { background-color: #ef4444; color: white; }
.btn-danger:hover { background-color: #dc2626; }
.btn-warning { background-color: #fbbf24; color: #111827; }
.btn-warning:hover { background-color: #f59e0b; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
th, td {
    text-align: left;
    padding: 12px 15px;
    border-bottom: 1px solid #e5e7eb;
}
th {
    background-color: #f9fafb;
    color: #374151;
}
tr:hover {
    background-color: #f3f4f6;
}
.message {
    padding: 15px;
    border-radius: 5px;
    font-weight: 500;
    margin-bottom: 20px;
}
.message.success {
    background-color: #d1fae5;
    color: #065f46;
    border: 1px solid #a7f3d0;
}
.message.error {
    background-color: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}
@media (max-width: 768px) {
    table { display: block; overflow-x: auto; }
    .toolbar { flex-direction: column; align-items: stretch; }
    .toolbar input, .toolbar select { width: 100%; }
}

/* ===== Modal Styling ===== */
.modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background-color: rgba(0,0,0,0.5);
    justify-content: center;
    align-items: center;
    z-index: 999;
}
.modal-content {
    background: white;
    padding: 25px;
    border-radius: 10px;
    width: 90%;
    max-width: 500px;
    position: relative;
}
.modal-content h3 { margin-top: 0; }
.modal-content label { display:block; margin-top:10px; font-weight:600; }
.modal-content input, .modal-content select, .modal-content textarea {
    width:100%; padding:8px; border:1px solid #ddd; border-radius:6px;
}
.close-btn {
    position:absolute; top:10px; right:15px;
    font-size:20px; cursor:pointer; color:#555;
}
</style>
</head>
<body>

<div class="manage-container">
    <h2 class="page-title">📚 Manage Study Materials</h2>
    <div id="messageContainer"></div>

    <div class="toolbar">
        <div>
            <select id="filterClass">
                <option value="">All Classes</option>
                <option value="9">Class 9</option>
                <option value="10">Class 10</option>
                <option value="11">Class 11</option>
                <option value="12">Class 12</option>
            </select>
            <input type="text" id="searchBox" placeholder="Search by title or subject...">
        </div>
        <button class="btn btn-primary" id="refreshBtn">🔄 Refresh</button>
    </div>

    <table id="materialsTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Class</th>
                <th>Subject</th>
                <th>Uploaded By</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<!-- ===== Edit Modal ===== -->
<center><div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close-btn" id="closeModal">&times;</span>
    <h3>Edit Study Material</h3>
    <form id="editForm" enctype="multipart/form-data">
        <input type="hidden" id="editId" name="id">

        <label>Title *</label>
        <input type="text" id="editTitle" name="title" required>

        <label>Description</label>
        <textarea id="editDescription" name="description"></textarea>

        <label>Class *</label>
        <select id="editClass" name="class" required>
            <option value="9">Class 9</option>
            <option value="10">Class 10</option>
            <option value="11">Class 11</option>
            <option value="12">Class 12</option>
        </select>

        <label>Subject</label>
        
        <input type="text" id="editSubject" name="subject">

        <label>Replace File (optional)</label>
        <input type="file" id="editFile" name="document_file" accept=".pdf,.doc,.docx,.ppt,.pptx,.txt">

        <div style="margin-top:15px;text-align:right;">
            <button type="button" class="btn btn-danger" id="cancelEdit">Cancel</button>
            <button type="submit" class="btn btn-warning">Update</button>
        </div>
    </form>
  </div>
    </div></center>

<!-- ===== JS ===== -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
$(document).ready(function() {
    console.log("=== Manage Study Materials Loaded ===");

    loadMaterials();

    function loadMaterials() {
        let classFilter = $('#filterClass').val();
        let search = $('#searchBox').val().trim();

        $.ajax({
            url: './fetch-study-materials.php',
            type: 'GET',
            data: { class: classFilter, search: search },
            dataType: 'json',
            success: function(data) {
                console.log("Server response:", data);
                if (data.success) renderTable(data.materials);
                else showMessage(data.message || 'Failed to load study materials.', 'error');
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                showMessage('Failed to load study materials.', 'error');
            }
        });
    }

    function renderTable(materials) {
        let tbody = $('#materialsTable tbody');
        tbody.empty();

        if (!materials || materials.length === 0) {
            tbody.html('<tr><td colspan="7" style="text-align:center;color:#6b7280;">No study materials found.</td></tr>');
            return;
        }

        materials.forEach((m, i) => {
            let row = `
                <tr>
                    <td>${i + 1}</td>
                    <td>${m.title}</td>
                    <td>${m.class}</td>
                    <td>${m.subject || '-'}</td>
                    <td>${m.uploaded_by}</td>
                    <td>${m.uploaded_at}</td>
                    <td>
                        <a href="./admin/${m.file_path}" target="_blank" class="btn btn-primary">View</a>
                        <button class="btn btn-warning editBtn" data-material='${JSON.stringify(m)}'>Edit</button>
                        <button class="btn btn-danger deleteBtn" data-id="${m.id}">Delete</button>
                    </td>
                </tr>`;
            tbody.append(row);
        });
    }

    // ===== Edit =====
    $(document).on('click', '.editBtn', function() {
        let m = $(this).data('material');
        $('#editId').val(m.id);
        $('#editTitle').val(m.title);
        $('#editDescription').val(m.description || '');
        $('#editClass').val(m.class);
        $('#editSubject').val(m.subject || '');
        $('#editModal').fadeIn();
    });

    $('#closeModal, #cancelEdit').click(() => $('#editModal').fadeOut());

    $('#editForm').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
            url: './php/update-study-material.php',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    showMessage(data.message, 'success');
                    $('#editModal').fadeOut();
                    loadMaterials();
                } else showMessage(data.message, 'error');
            },
            error: function(xhr, status, error) {
                console.error('Update error:', xhr.responseText);
                showMessage('Failed to update material.', 'error');
            }
        });
    });

    // ===== Delete =====
    $(document).on('click', '.deleteBtn', function() {
        let id = $(this).data('id');
        if (!confirm('Are you sure you want to delete this study material?')) return;

        $.ajax({
            url: './php/delete-study-material.php',
            type: 'POST',
            data: { id },
            success: function(response) {
                try {
                    let data = JSON.parse(response);
                    if (data.success) {
                        showMessage(data.message, 'success');
                        loadMaterials();
                    } else showMessage(data.message, 'error');
                } catch {
                    showMessage('success!', 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('Delete error:', xhr.responseText);
                showMessage('Failed to delete material.', 'error');
            }
        });
    });

    // ===== Filter & Refresh =====
    $('#filterClass, #searchBox').on('change keyup', loadMaterials);
    $('#refreshBtn').click(() => { $('#filterClass').val(''); $('#searchBox').val(''); loadMaterials(); });

    function showMessage(msg, type) {
        $('#messageContainer').html(`<div class="message ${type}">${msg}</div>`);
        setTimeout(() => $('#messageContainer').html(''), 4000);
    }
});
</script>
</body>
</html>
