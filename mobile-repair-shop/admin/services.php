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
    <title>Manage Services - MobifiXX Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h1 class="page-title" style="margin-bottom: 0;">Manage Services</h1>
            <button onclick="showAddForm()" class="btn-primary">+ Add New Service</button>
        </div>
        
        <!-- Add/Edit Form -->
        <div id="serviceForm" class="card" style="display: none;">
            <h2 id="formTitle">Add New Service</h2>
            <form id="serviceFormElement">
                <input type="hidden" id="serviceId">
                
                <div class="form-group">
                    <label class="form-label">Service Name *</label>
                    <input type="text" id="serviceName" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Description *</label>
                    <textarea id="serviceDescription" class="form-textarea" required></textarea>
                </div>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Brands Supported</label>
                        <input type="text" id="serviceBrands" class="form-input" placeholder="Samsung, Redmi, Vivo, Oppo, Realme, Apple">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Starting Price (₹)</label>
                        <input type="number" id="servicePrice" class="form-input" placeholder="999">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Repair Time</label>
                        <input type="text" id="serviceTime" class="form-input" placeholder="30-60 minutes">
                    </div>
                </div>
                
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn-primary">Save Service</button>
                    <button type="button" onclick="hideForm()" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
        
        <!-- Services List -->
        <div class="card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Service Name</th>
                        <th>Price From</th>
                        <th>Repair Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="servicesTable">
                    <tr><td colspan="5" class="text-center">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        let editingId = null;
        
        async function loadServices() {
            try {
                const response = await fetch('../api/services.php');
                const result = await response.json();
                
                if (result.success) {
                    displayServices(result.data);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
        
        function displayServices(services) {
            const tbody = document.getElementById('servicesTable');
            
            if (services.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No services found</td></tr>';
                return;
            }
            
            tbody.innerHTML = services.map(s => `
                <tr>
                    <td><strong>${s.name}</strong><br><small>${s.description.substring(0, 60)}...</small></td>
                    <td>₹${s.price_from || 'N/A'}</td>
                    <td>${s.repair_time || 'N/A'}</td>
                    <td>${s.is_active ? '✅ Active' : '❌ Inactive'}</td>
                    <td>
                        <button onclick="editService(${s.id})" class="btn-secondary" style="padding: 0.5rem 1rem; margin-right: 0.5rem;">Edit</button>
                        <button onclick="deleteService(${s.id})" class="btn-delete">Delete</button>
                    </td>
                </tr>
            `).join('');
        }
        
        function showAddForm() {
            document.getElementById('formTitle').textContent = 'Add New Service';
            document.getElementById('serviceFormElement').reset();
            document.getElementById('serviceId').value = '';
            document.getElementById('serviceForm').style.display = 'block';
            editingId = null;
        }
        
        function hideForm() {
            document.getElementById('serviceForm').style.display = 'none';
        }
        
        async function editService(id) {
            try {
                const response = await fetch(`../api/services.php?id=${id}`);
                const result = await response.json();
                
                if (result.success) {
                    const service = result.data;
                    document.getElementById('formTitle').textContent = 'Edit Service';
                    document.getElementById('serviceId').value = service.id;
                    document.getElementById('serviceName').value = service.name;
                    document.getElementById('serviceDescription').value = service.description;
                    document.getElementById('serviceBrands').value = service.brands_supported || '';
                    document.getElementById('servicePrice').value = service.price_from || '';
                    document.getElementById('serviceTime').value = service.repair_time || '';
                    document.getElementById('serviceForm').style.display = 'block';
                    editingId = id;
                }
            } catch (error) {
                alert('Error loading service');
            }
        }
        
        document.getElementById('serviceFormElement').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const data = {
                name: document.getElementById('serviceName').value,
                description: document.getElementById('serviceDescription').value,
                brands_supported: document.getElementById('serviceBrands').value,
                price_from: document.getElementById('servicePrice').value || null,
                repair_time: document.getElementById('serviceTime').value,
                is_active: 1
            };
            
            try {
                const method = editingId ? 'PUT' : 'POST';
                if (editingId) data.id = editingId;
                
                const response = await fetch('../api/services.php', {
                    method: method,
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                if (result.success) {
                    alert(editingId ? 'Service updated!' : 'Service added!');
                    hideForm();
                    loadServices();
                }
            } catch (error) {
                alert('Error saving service');
            }
        });
        
        async function deleteService(id) {
            if (!confirm('Delete this service?')) return;
            
            try {
                const response = await fetch('../api/services.php', {
                    method: 'DELETE',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({id})
                });
                
                const result = await response.json();
                if (result.success) {
                    alert('Service deleted!');
                    loadServices();
                }
            } catch (error) {
                alert('Error deleting service');
            }
        }
        
        loadServices();
    </script>
</body>
</html>
