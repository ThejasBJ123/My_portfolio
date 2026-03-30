<?php 
require_once '../includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if toggles were unchecked
    $checkboxes = ['show_real_data', 'enable_dark_mode', 'enable_preloader', 'enable_scroll_progress', 'show_resume_btn', 'enable_newsletter', 'enable_welcome_toast'];
    foreach ($checkboxes as $cb) {
        if (!isset($_POST['settings'][$cb])) {
            $stmt = $pdo->prepare("INSERT INTO site_settings (meta_key, meta_value) VALUES (?, '0') ON DUPLICATE KEY UPDATE meta_value = '0'");
            $stmt->execute([$cb]);
        }
    }
    
    foreach ($_POST['settings'] as $key => $value) {
        $stmt = $pdo->prepare("INSERT INTO site_settings (meta_key, meta_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE meta_value = ?");
        $stmt->execute([$key, $value, $value]);
    }
    echo "<div class='alert alert-success'>Settings updated successfully!</div>";
    
    // Refresh settings
    $stmt = $pdo->query("SELECT meta_key, meta_value FROM site_settings");
    while ($row = $stmt->fetch()) {
        $settings[$row['meta_key']] = $row['meta_value'];
    }
}
?>

<h4 class="fw-bold mb-4">Site Settings</h4>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4">
            <form method="POST">
                <h6 class="fw-bold mb-3">General Information</h6>
                <div class="mb-3">
                    <label class="form-label">Site Name</label>
                    <input type="text" name="settings[site_name]" class="form-control" value="<?php echo getSetting('site_name'); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Hero Title</label>
                    <input type="text" name="settings[hero_title]" class="form-control" value="<?php echo getSetting('hero_title'); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Hero Tagline</label>
                    <input type="text" name="settings[hero_tagline]" class="form-control" value="<?php echo getSetting('hero_tagline'); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Currency Symbol</label>
                    <input type="text" name="settings[currency_symbol]" class="form-control" value="<?php echo getSetting('currency_symbol', '₹'); ?>">
                </div>
                
                <h6 class="fw-bold mt-4 mb-3">Social Links & Contact</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">WhatsApp Number</label>
                        <input type="text" name="settings[whatsapp_number]" class="form-control" value="<?php echo getSetting('whatsapp_number'); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="settings[email_address]" class="form-control" value="<?php echo getSetting('email_address'); ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">LinkedIn URL</label>
                    <input type="url" name="settings[linkedin_url]" class="form-control" value="<?php echo getSetting('linkedin_url'); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">GitHub Username</label>
                    <input type="text" name="settings[github_username]" class="form-control" value="<?php echo getSetting('github_username'); ?>">
                </div>
                
                <h6 class="fw-bold mt-4 mb-3">Floating Action Button (FAB)</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">FAB Icon (FontAwesome class)</label>
                        <input type="text" name="settings[fab_icon]" class="form-control" placeholder="fab fa-whatsapp" value="<?php echo getSetting('fab_icon', 'fab fa-whatsapp'); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">FAB Background Color</label>
                        <input type="color" name="settings[fab_color]" class="form-control form-control-color w-100" value="<?php echo getSetting('fab_color', '#25d366'); ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">FAB Link (Use كامل URL, or phone link)</label>
                    <input type="text" name="settings[fab_link]" class="form-control" placeholder="https://wa.me/yournumber" value="<?php echo getSetting('fab_link', 'https://wa.me/' . getSetting('whatsapp_number')); ?>">
                    <small class="text-muted">Example: <code>https://wa.me/123456789</code> or <code>tel:+123456789</code></small>
                </div>

                <h6 class="fw-bold mt-4 mb-3"><i class="fas fa-cloud me-2"></i> Cloud Storage (Cloudinary)</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label small text-muted">Cloud Name</label>
                        <input type="text" name="settings[cloudinary_cloud_name]" class="form-control" value="<?php echo getSetting('cloudinary_cloud_name'); ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small text-muted">API Key</label>
                        <input type="text" name="settings[cloudinary_api_key]" class="form-control" value="<?php echo getSetting('cloudinary_api_key'); ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label small text-muted">API Secret</label>
                        <input type="password" name="settings[cloudinary_api_secret]" class="form-control" value="<?php echo getSetting('cloudinary_api_secret'); ?>">
                    </div>
                </div>

                <h6 class="fw-bold mt-4 mb-3"><i class="fas fa-qrcode me-2"></i> Payment Settings (Shop)</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">UPI ID / Payment Number</label>
                        <input type="text" name="settings[payment_upi_id]" class="form-control" placeholder="e.g. user@okhdfcbank" value="<?php echo getSetting('payment_upi_id'); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-muted">UPI QR Code (Image URL)</label>
                        <div class="input-group">
                            <input type="text" name="settings[payment_qr_code]" class="form-control" id="qrInput" value="<?php echo getSetting('payment_qr_code'); ?>">
                            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('uploadQr').click()">Upload</button>
                        </div>
                        <input type="file" id="uploadQr" class="d-none" onchange="uploadImage(this, 'qrInput')">
                        <small class="text-muted">Upload or paste direct image link.</small>
                    </div>
                </div>
                
                <h6 class="fw-bold mt-4 mb-3">Branding & Theme</h6>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small">Primary Color</label>
                        <input type="color" name="settings[primary_color]" class="form-control form-control-color w-100" value="<?php echo getSetting('primary_color', '#007bff'); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Secondary Color</label>
                        <input type="color" name="settings[secondary_color]" class="form-control form-control-color w-100" value="<?php echo getSetting('secondary_color', '#6c757d'); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Background Color</label>
                        <input type="color" name="settings[bg_color]" class="form-control form-control-color w-100" value="<?php echo getSetting('bg_color', '#ffffff'); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Card Radius (px)</label>
                        <input type="number" name="settings[card_radius]" class="form-control" value="<?php echo getSetting('card_radius', '15'); ?>">
                    </div>
                    <div class="col-12 mt-2">
                        <label class="form-label small">Font Family</label>
                        <select name="settings[font_family]" class="form-select">
                            <option value="Outfit" <?php echo getSetting('font_family') == 'Outfit' ? 'selected' : ''; ?>>Outfit (Modern, Clean)</option>
                            <option value="Inter" <?php echo getSetting('font_family') == 'Inter' ? 'selected' : ''; ?>>Inter (Standard, Professional)</option>
                            <option value="Poppins" <?php echo getSetting('font_family') == 'Poppins' ? 'selected' : ''; ?>>Poppins (Geometric, Friendly)</option>
                            <option value="Roboto" <?php echo getSetting('font_family') == 'Roboto' ? 'selected' : ''; ?>>Roboto (Neutral)</option>
                        </select>
                    </div>
                </div>

                <h6 class="fw-bold mt-4 mb-3"><i class="fas fa-magic me-2"></i> Feature Management</h6>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="settings[enable_dark_mode]" id="enableDarkMode" value="1" <?php echo getSetting('enable_dark_mode', '1') == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="enableDarkMode">Enable Dark Mode Toggle</label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="settings[enable_preloader]" id="enablePreloader" value="1" <?php echo getSetting('enable_preloader', '1') == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="enablePreloader">Enable Page Preloader</label>
                        </div>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="settings[enable_scroll_progress]" id="enableScrollProgress" value="1" <?php echo getSetting('enable_scroll_progress', '1') == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="enableScrollProgress">Enable Scroll Progress Bar</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="settings[enable_newsletter]" value="1" <?php echo getSetting('enable_newsletter', '1') == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label">Enable Newsletter Section</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="settings[enable_welcome_toast]" value="1" <?php echo getSetting('enable_welcome_toast', '1') == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label">Enable Welcome Toast</label>
                        </div>
                        <label class="form-label small">Welcome Message</label>
                        <textarea name="settings[welcome_message]" class="form-control" rows="2"><?php echo getSetting('welcome_message', 'Welcome to my portfolio! Glad you are here.'); ?></textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Resume File URL</label>
                        <input type="text" name="settings[resume_url]" class="form-control" placeholder="Cloudinary or Google Drive Link" value="<?php echo getSetting('resume_url'); ?>">
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="settings[show_resume_btn]" value="1" <?php echo getSetting('show_resume_btn', '1') == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label">Show CV Button in Header</label>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold mt-4 mb-3"><i class="fas fa-chart-line me-2"></i> Homepage Stats Offset</h6>
                <div class="row g-3 mb-4">
                    <div class="col-12 mb-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="settings[show_real_data]" id="showRealData" value="1" <?php echo getSetting('show_real_data') == '1' ? 'checked' : ''; ?>>
                            <label class="form-check-label fw-bold" for="showRealData">Show Real Data Only (Ignore offsets below)</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Project Offset</label>
                        <input type="number" name="settings[base_projects]" class="form-control" value="<?php echo getSetting('base_projects', '0'); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Design Offset</label>
                        <input type="number" name="settings[base_designs]" class="form-control" value="<?php echo getSetting('base_designs', '0'); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Likes Offset</label>
                        <input type="number" name="settings[base_likes]" class="form-control" value="<?php echo getSetting('base_likes', '0'); ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">Visitor Offset</label>
                        <input type="number" name="settings[base_visitors]" class="form-control" value="<?php echo getSetting('base_visitors', '0'); ?>">
                    </div>
                </div>

                <script>
                // Handle switch logic to clear/preserve values if needed
                document.getElementById('showRealData').addEventListener('change', function() {
                    if(this.checked) {
                        // Optional: could visual dark or disable the inputs
                        document.querySelectorAll('input[name^="settings[base_"]').forEach(el => el.style.opacity = '0.5');
                    } else {
                        document.querySelectorAll('input[name^="settings[base_"]').forEach(el => el.style.opacity = '1');
                    }
                });
                if(document.getElementById('showRealData').checked) {
                    document.querySelectorAll('input[name^="settings[base_"]').forEach(el => el.style.opacity = '0.5');
                }
                </script>

                <button type="submit" class="btn btn-primary px-5 rounded-pill">Save All Settings</button>
            </form>
        </div>
    </div>
</div>

<?php require_once '../includes/admin-footer.php'; ?>
