<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Accessories - MobifiXX Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 class="page-title" style="margin-bottom: 0;">Manage Accessories</h1>
            <button onclick="showAddForm()" class="btn-primary">+ Add New Accessory</button>
        </div>
        
        <!-- Add/Edit Form -->
        <div id="accessoryForm" class="card" style="display: none;">
            <h2 id="formTitle">Add New Accessory</h2>
            <form id="accessoryFormElement">
                <input type="hidden" id="accessoryId">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Category *</label>
                        <select id="accessoryCategory" class="form-select" required>
                            <option value="">Select category</option>
                            <option value="Back Covers">Back Covers</option>
                            <option value="Pouches">Premium Pouches</option>
                            <option value="Tempered Glass">Tempered Glass</option>
                            <option value="Chargers & Cables">Chargers & Cables</option>
                            <option value="Earphones">Earphones</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Product Name *</label>
                        <input type="text" id="accessoryName" class="form-input" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Price (₹)</label>
                        <input type="number" id="accessoryPrice" class="form-input" placeholder="299">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea id="accessoryDescription" class="form-textarea"></textarea>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn-primary">Save Accessory</button>
                    <button type="button" onclick="hideForm()" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
        
        <!-- Accessories List -->
        <div class="card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Product Name</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="accessoriesTable">
                    <tr><td colspan="5" class="text-center">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        let editingId = null;
        
        async function loadAccessories() {
            try {
                const response = await fetch('../api/accessories.php');
                const result = await response.json();
                
                if (result.success) {
                    displayAccessories(result.data);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
        
        function displayAccessories(accessories) {
            const tbody = document.getElementById('accessoriesTable');
            
            if (accessories.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No accessories found</td></tr>';
                return;
            }
            
            tbody.innerHTML = accessories.map(a => `
                <tr>
                    <td>${a.category}</td>
                    <td><strong>${a.name}</strong><br><small>${a.description ? a.description.substring(0, 50) + '...' : ''}</small></td>
                    <td>₹${a.price || 'N/A'}</td>
                    <td>${a.is_available ? '✅ Available' : '❌ Out of Stock'}</td>
                    <td>
                        <button onclick="editAccessory(${a.id})" class="btn-secondary" style="padding: 0.5rem 1rem; margin-right: 0.5rem;">Edit</button>
                        <button onclick="deleteAccessory(${a.id})" class="btn-delete">Delete</button>
                    </td>
                </tr>
            `).join('');
        }
        
        function showAddForm() {
            document.getElementById('formTitle').textContent = 'Add New Accessory';
            document.getElementById('accessoryFormElement').reset();
            document.getElementById('accessoryId').value = '';
            document.getElementById('accessoryForm').style.display = 'block';
            editingId = null;
        }
        
        function hideForm() {
            document.getElementById('accessoryForm').style.display = 'none';
        }
        
        async function editAccessory(id) {
            try {
                const response = await fetch(`../api/accessories.php?id=${id}`);
                const result = await response.json();
                
                if (result.success) {
                    const accessory = result.data;
                    document.getElementById('formTitle').textContent = 'Edit Accessory';
                    document.getElementById('accessoryId').value = accessory.id;
                    document.getElementById('accessoryCategory').value = accessory.category;
                    document.getElementById('accessoryName').value = accessory.name;
                    document.getElementById('accessoryPrice').value = accessory.price || '';
                    document.getElementById('accessoryDescription').value = accessory.description || '';
                    document.getElementById('accessoryForm').style.display = 'block';
                    editingId = id;
                }
            } catch (error) {
                alert('Error loading accessory');
            }
        }
        
        document.getElementById('accessoryFormElement').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const data = {
                category: document.getElementById('accessoryCategory').value,
                name: document.getElementById('accessoryName').value,
                description: document.getElementById('accessoryDescription').value,
                price: document.getElementById('accessoryPrice').value || null,
                is_available: 1
            };
            
            try {
                const method = editingId ? 'PUT' : 'POST';
                if (editingId) data.id = editingId;
                
                const response = await fetch('../api/accessories.php', {
                    method: method,
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                if (result.success) {
                    alert(editingId ? 'Accessory updated!' : 'Accessory added!');
                    hideForm();
                    loadAccessories();
                }
            } catch (error) {
                alert('Error saving accessory');
            }
        });
        
        async function deleteAccessory(id) {
            if (!confirm('Delete this accessory?')) return;
            
            try {
                const response = await fetch('../api/accessories.php', {
                    method: 'DELETE',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({id})
                });
                
                const result = await response.json();
                if (result.success) {
                    alert('Accessory deleted!');
                    loadAccessories();
                }
            } catch (error) {
                alert('Error deleting accessory');
            }
        }
        
        loadAccessories();
    </script>
</body>
</html>
