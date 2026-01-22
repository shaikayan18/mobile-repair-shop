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
    <title>Manage Enquiries - MobifiXX Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1 class="page-title">Repair Enquiries</h1>
        
        <div class="filter-section">
            <button class="filter-btn active" data-status="all">All</button>
            <button class="filter-btn" data-status="pending">Pending</button>
            <button class="filter-btn" data-status="in-progress">In Progress</button>
            <button class="filter-btn" data-status="completed">Completed</button>
        </div>
        
        <div class="card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer Name</th>
                        <th>Mobile</th>
                        <th>Device</th>
                        <th>Issue</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="enquiriesTable">
                    <tr><td colspan="8" class="text-center">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <script src="js/admin.js"></script>
    <script>
        let allEnquiries = [];
        
        async function loadEnquiries() {
            try {
                const response = await fetch('../api/enquiries.php');
                const result = await response.json();
                
                if (result.success) {
                    allEnquiries = result.data;
                    displayEnquiries(allEnquiries);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
        
        function displayEnquiries(enquiries) {
            const tbody = document.getElementById('enquiriesTable');
            
            if (enquiries.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center">No enquiries found</td></tr>';
                return;
            }
            
            tbody.innerHTML = enquiries.map(e => `
                <tr>
                    <td>${e.id}</td>
                    <td>${e.customer_name}</td>
                    <td>${e.mobile_number}</td>
                    <td>${e.phone_brand} ${e.phone_model}</td>
                    <td>${e.issue_description.substring(0, 50)}...</td>
                    <td>
                        <select onchange="updateStatus(${e.id}, this.value)" class="status-select">
                            <option value="pending" ${e.status === 'pending' ? 'selected' : ''}>Pending</option>
                            <option value="in-progress" ${e.status === 'in-progress' ? 'selected' : ''}>In Progress</option>
                            <option value="completed" ${e.status === 'completed' ? 'selected' : ''}>Completed</option>
                            <option value="cancelled" ${e.status === 'cancelled' ? 'selected' : ''}>Cancelled</option>
                        </select>
                    </td>
                    <td>${new Date(e.created_at).toLocaleDateString()}</td>
                    <td>
                        <button onclick="deleteEnquiry(${e.id})" class="btn-delete">Delete</button>
                    </td>
                </tr>
            `).join('');
        }
        
        async function updateStatus(id, status) {
            try {
                const response = await fetch('../api/enquiries.php', {
                    method: 'PUT',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({id, status})
                });
                
                const result = await response.json();
                if (result.success) {
                    alert('Status updated successfully');
                    loadEnquiries();
                }
            } catch (error) {
                alert('Error updating status');
            }
        }
        
        async function deleteEnquiry(id) {
            if (!confirm('Are you sure you want to delete this enquiry?')) return;
            
            try {
                const response = await fetch('../api/enquiries.php', {
                    method: 'DELETE',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({id})
                });
                
                const result = await response.json();
                if (result.success) {
                    alert('Enquiry deleted successfully');
                    loadEnquiries();
                }
            } catch (error) {
                alert('Error deleting enquiry');
            }
        }
        
        // Filter functionality
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const status = this.dataset.status;
                const filtered = status === 'all' 
                    ? allEnquiries 
                    : allEnquiries.filter(e => e.status === status);
                displayEnquiries(filtered);
            });
        });
        
        loadEnquiries();
    </script>
</body>
</html>
