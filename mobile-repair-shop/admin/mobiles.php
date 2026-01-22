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
    <title>Manage Mobiles - MobifiXX Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 class="page-title" style="margin-bottom: 0;">Manage Mobile Sales</h1>
            <button onclick="showAddForm()" class="btn-primary">+ Add New Mobile</button>
        </div>
        
        <!-- Add/Edit Form -->
        <div id="mobileForm" class="card" style="display: none;">
            <h2 id="formTitle">Add New Mobile</h2>
            <form id="mobileFormElement">
                <input type="hidden" id="mobileId">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Brand *</label>
                        <select id="mobileBrand" class="form-select" required>
                            <option value="">Select brand</option>
                            <option value="Samsung">Samsung</option>
                            <option value="Redmi">Redmi</option>
                            <option value="Vivo">Vivo</option>
                            <option value="Oppo">Oppo</option>
                            <option value="Realme">Realme</option>
                            <option value="Apple">Apple</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Model Name *</label>
                        <input type="text" id="mobileModel" class="form-input" placeholder="e.g., Galaxy S21" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Condition *</label>
                        <select id="mobileCondition" class="form-select" required>
                            <option value="new">New</option>
                            <option value="used">Used</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Price (₹)</label>
                        <input type="number" id="mobilePrice" class="form-input" placeholder="Leave blank for 'Price on Request'">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea id="mobileDescription" class="form-textarea" placeholder="Specifications, features, warranty details"></textarea>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn-primary">Save Mobile</button>
                    <button type="button" onclick="hideForm()" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
        
        <!-- Mobiles List -->
        <div class="card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Brand</th>
                        <th>Model</th>
                        <th>Condition</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="mobilesTable">
                    <tr><td colspan="6" class="text-center">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        let editingId = null;
        
        async function loadMobiles() {
            try {
                const response = await fetch('../api/mobiles.php');
                const result = await response.json();
                
                if (result.success) {
                    displayMobiles(result.data);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
        
        function displayMobiles(mobiles) {
            const tbody = document.getElementById('mobilesTable');
            
            if (mobiles.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">No mobiles found</td></tr>';
                return;
            }
            
            tbody.innerHTML = mobiles.map(m => `
                <tr>
                    <td>${m.brand}</td>
                    <td><strong>${m.model}</strong><br><small>${m.description ? m.description.substring(0, 40) + '...' : ''}</small></td>
                    <td><span style="padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.85rem; background: ${m.condition === 'new' ? '#28a745' : '#FF6B00'}; color: white;">${m.condition === 'new' ? 'New' : 'Used'}</span></td>
                    <td>${m.price ? '₹' + m.price : 'Price on Request'}</td>
                    <td>${m.is_available ? '✅ Available' : '❌ Sold'}</td>
                    <td>
                        <button onclick="editMobile(${m.id})" class="btn-secondary" style="padding: 0.5rem 1rem; margin-right: 0.5rem;">Edit</button>
                        <button onclick="deleteMobile(${m.id})" class="btn-delete">Delete</button>
                    </td>
                </tr>
            `).join('');
        }
        
        function showAddForm() {
            document.getElementById('formTitle').textContent = 'Add New Mobile';
            document.getElementById('mobileFormElement').reset();
            document.getElementById('mobileId').value = '';
            document.getElementById('mobileForm').style.display = 'block';
            editingId = null;
        }
        
        function hideForm() {
            document.getElementById('mobileForm').style.display = 'none';
        }
        
        async function editMobile(id) {
            try {
                const response = await fetch(`../api/mobiles.php?id=${id}`);
                const result = await response.json();
                
                if (result.success) {
                    const mobile = result.data;
                    document.getElementById('formTitle').textContent = 'Edit Mobile';
                    document.getElementById('mobileId').value = mobile.id;
                    document.getElementById('mobileBrand').value = mobile.brand;
                    document.getElementById('mobileModel').value = mobile.model;
                    document.getElementById('mobileCondition').value = mobile.condition;
                    document.getElementById('mobilePrice').value = mobile.price || '';
                    document.getElementById('mobileDescription').value = mobile.description || '';
                    document.getElementById('mobileForm').style.display = 'block';
                    editingId = id;
                }
            } catch (error) {
                alert('Error loading mobile');
            }
        }
        
        document.getElementById('mobileFormElement').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const data = {
                brand: document.getElementById('mobileBrand').value,
                model: document.getElementById('mobileModel').value,
                condition: document.getElementById('mobileCondition').value,
                price: document.getElementById('mobilePrice').value || null,
                description: document.getElementById('mobileDescription').value,
                is_available: 1
            };
            
            try {
                const method = editingId ? 'PUT' : 'POST';
                if (editingId) data.id = editingId;
                
                const response = await fetch('../api/mobiles.php', {
                    method: method,
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                if (result.success) {
                    alert(editingId ? 'Mobile updated!' : 'Mobile added!');
                    hideForm();
                    loadMobiles();
                }
            } catch (error) {
                alert('Error saving mobile');
            }
        });
        
        async function deleteMobile(id) {
            if (!confirm('Delete this mobile listing?')) return;
            
            try {
                const response = await fetch('../api/mobiles.php', {
                    method: 'DELETE',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({id})
                });
                
                const result = await response.json();
                if (result.success) {
                    alert('Mobile deleted!');
                    loadMobiles();
                }
            } catch (error) {
                alert('Error deleting mobile');
            }
        }
        
        loadMobiles();
    </script>
</body>
</html>
