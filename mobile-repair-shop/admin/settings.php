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
    <title>Shop Settings - MobifiXX Admin</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container">
        <h1 class="page-title">Shop Settings</h1>
        
        <div class="card">
            <h2>Update Shop Information</h2>
            <p class="text-muted">These settings control the information displayed on your website</p>
            
            <form id="settingsForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Shop Name</label>
                        <input type="text" id="shop_name" class="form-input" placeholder="MobifiXX">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Tagline</label>
                        <input type="text" id="shop_tagline" class="form-input" placeholder="You Break It We Fixx It">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" id="phone_number" class="form-input" placeholder="+91 99647 86858">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">WhatsApp Number (with country code)</label>
                        <input type="text" id="whatsapp_number" class="form-input" placeholder="919964786858">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" id="email" class="form-input" placeholder="info@mobifixx.com">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Business Hours</label>
                        <input type="text" id="business_hours" class="form-input" placeholder="Mon-Sat: 10:00 AM - 8:00 PM">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Shop Address</label>
                    <textarea id="address" class="form-textarea" rows="3" placeholder="Shop No. 123, Main Market, Your City - 123456"></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Google Maps Embed URL (optional)</label>
                    <input type="text" id="google_maps_embed" class="form-input" placeholder="Paste Google Maps embed URL">
                    <small class="text-muted">Go to Google Maps → Share → Embed a map → Copy HTML</small>
                </div>
                
                <button type="submit" class="btn-primary">Save Settings</button>
            </form>
        </div>
    </div>
    
    <script src="js/admin.js"></script>
    <script>
        const settingsForm = document.getElementById('settingsForm');
        
        async function loadSettings() {
            try {
                const response = await fetch('../api/settings.php');
                const result = await response.json();
                
                if (result.success) {
                    const settings = result.data;
                    Object.keys(settings).forEach(key => {
                        const input = document.getElementById(key);
                        if (input) {
                            input.value = settings[key] || '';
                        }
                    });
                }
            } catch (error) {
                console.error('Error loading settings:', error);
            }
        }
        
        settingsForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const settings = {
                shop_name: document.getElementById('shop_name').value,
                shop_tagline: document.getElementById('shop_tagline').value,
                phone_number: document.getElementById('phone_number').value,
                whatsapp_number: document.getElementById('whatsapp_number').value,
                email: document.getElementById('email').value,
                address: document.getElementById('address').value,
                business_hours: document.getElementById('business_hours').value,
                google_maps_embed: document.getElementById('google_maps_embed').value
            };
            
            try {
                for (const [key, value] of Object.entries(settings)) {
                    await fetch('../api/settings.php', {
                        method: 'PUT',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({key, value})
                    });
                }
                
                alert('Settings saved successfully!');
            } catch (error) {
                alert('Error saving settings');
            }
        });
        
        loadSettings();
    </script>
</body>
</html>
