<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}

$adminUsername = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MobifiXX Admin</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #F5F5F5;
        }
        
        .header {
            background: #1A1A1A;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .header h1 {
            color: #FF6B00;
            font-size: 1.5rem;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        .user-info {
            font-size: 0.95rem;
        }
        
        .btn-logout {
            padding: 0.5rem 1.25rem;
            background: #FF6B00;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s ease;
        }
        
        .btn-logout:hover {
            background: #E65C00;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .page-title {
            font-size: 2rem;
            color: #1A1A1A;
            margin-bottom: 2rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        
        .stat-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #FF6B00;
        }
        
        .stat-card h3 {
            color: #666;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1A1A1A;
        }
        
        .quick-actions {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }
        
        .quick-actions h2 {
            margin-bottom: 1.5rem;
            color: #1A1A1A;
        }
        
        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .action-btn {
            padding: 1rem;
            background: #FF6B00;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: block;
        }
        
        .action-btn:hover {
            background: #E65C00;
            transform: translateY(-2px);
        }
        
        .recent-enquiries {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .recent-enquiries h2 {
            margin-bottom: 1.5rem;
            color: #1A1A1A;
        }
        
        .enquiry-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .enquiry-table th {
            background: #F5F5F5;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #666;
            border-bottom: 2px solid #E0E0E0;
        }
        
        .enquiry-table td {
            padding: 1rem;
            border-bottom: 1px solid #E0E0E0;
        }
        
        .status-badge {
            padding: 0.375rem 0.875rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-pending {
            background: #FFF3CD;
            color: #856404;
        }
        
        .status-in-progress {
            background: #CCE5FF;
            color: #004085;
        }
        
        .status-completed {
            background: #D4EDDA;
            color: #155724;
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .container {
                padding: 1rem;
            }
            
            .enquiry-table {
                font-size: 0.85rem;
            }
            
            .enquiry-table th,
            .enquiry-table td {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>MobifiXX Admin Panel</h1>
        <div class="header-right">
            <div class="user-info">Welcome, <strong><?php echo htmlspecialchars($adminUsername); ?></strong></div>
            <button class="btn-logout" onclick="logout()">Logout</button>
        </div>
    </div>
    
    <div class="container">
        <h1 class="page-title">Dashboard</h1>
        
        <div class="stats-grid" id="statsGrid">
            <div class="stat-card">
                <h3>Total Enquiries</h3>
                <div class="stat-number" id="totalEnquiries">-</div>
            </div>
            <div class="stat-card">
                <h3>Pending</h3>
                <div class="stat-number" id="pendingEnquiries">-</div>
            </div>
            <div class="stat-card">
                <h3>In Progress</h3>
                <div class="stat-number" id="inProgressEnquiries">-</div>
            </div>
            <div class="stat-card">
                <h3>Completed</h3>
                <div class="stat-number" id="completedEnquiries">-</div>
            </div>
        </div>
        
        <div class="quick-actions">
            <h2>Quick Actions</h2>
            <div class="action-buttons">
                <a href="services.php" class="action-btn">Manage Services</a>
                <a href="accessories.php" class="action-btn">Manage Accessories</a>
                <a href="mobiles.php" class="action-btn">Manage Mobiles</a>
                <a href="enquiries.php" class="action-btn">View Enquiries</a>
                <a href="settings.php" class="action-btn">Shop Settings</a>
                <a href="../public/index.html" class="action-btn" style="background: #2D2D2D;">View Website</a>
            </div>
        </div>
        
        <div class="recent-enquiries">
            <h2>Recent Repair Enquiries</h2>
            <table class="enquiry-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Device</th>
                        <th>Issue</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="enquiriesTableBody">
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem;">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        async function loadDashboardData() {
            try {
                const response = await fetch('../api/enquiries.php');
                const result = await response.json();
                
                if (result.success && result.data) {
                    const enquiries = result.data;
                    
                    // Update stats
                    document.getElementById('totalEnquiries').textContent = enquiries.length;
                    document.getElementById('pendingEnquiries').textContent = 
                        enquiries.filter(e => e.status === 'pending').length;
                    document.getElementById('inProgressEnquiries').textContent = 
                        enquiries.filter(e => e.status === 'in-progress').length;
                    document.getElementById('completedEnquiries').textContent = 
                        enquiries.filter(e => e.status === 'completed').length;
                    
                    // Display recent enquiries (last 10)
                    const tbody = document.getElementById('enquiriesTableBody');
                    tbody.innerHTML = '';
                    
                    const recentEnquiries = enquiries.slice(0, 10);
                    
                    if (recentEnquiries.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem;">No enquiries yet</td></tr>';
                        return;
                    }
                    
                    recentEnquiries.forEach(enquiry => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${enquiry.customer_name}</td>
                            <td>${enquiry.mobile_number}</td>
                            <td>${enquiry.phone_brand} ${enquiry.phone_model}</td>
                            <td>${enquiry.issue_description.substring(0, 50)}...</td>
                            <td><span class="status-badge status-${enquiry.status}">${enquiry.status}</span></td>
                            <td>${new Date(enquiry.created_at).toLocaleDateString()}</td>
                        `;
                        tbody.appendChild(row);
                    });
                }
            } catch (error) {
                console.error('Error loading dashboard data:', error);
            }
        }
        
        async function logout() {
            try {
                await fetch('../api/auth.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'logout'
                    })
                });
                
                window.location.href = 'index.php';
            } catch (error) {
                console.error('Logout error:', error);
                window.location.href = 'index.php';
            }
        }
        
        // Load dashboard data on page load
        loadDashboardData();
    </script>
</body>
</html>
