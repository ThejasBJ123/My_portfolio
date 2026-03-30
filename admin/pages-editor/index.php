<?php 
require_once '../includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle Text Settings
    if (isset($_POST['settings'])) {
        foreach ($_POST['settings'] as $key => $value) {
            $stmt = $pdo->prepare("INSERT INTO site_settings (meta_key, meta_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE meta_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
    }

    // Handle About Image Upload
    if (isset($_FILES['about_image']) && $_FILES['about_image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['about_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $folder = '../../uploads/site/';
            if (!is_dir($folder)) mkdir($folder, 0777, true);
            
            $new_name = 'about_me_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['about_image']['tmp_name'], $folder . $new_name)) {
                $image_path = 'site/' . $new_name; // Relative to uploads/
                $stmt = $pdo->prepare("INSERT INTO site_settings (meta_key, meta_value) VALUES ('about_image', ?) ON DUPLICATE KEY UPDATE meta_value = ?");
                $stmt->execute([$image_path, $image_path]);
            }
        }
    }

    echo "<div class='alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4' role='alert'>
            <strong>✨ Success!</strong> Your website content and images have been updated.
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
          </div>";
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Pages Content Editor</h4>
    <div class="d-flex gap-2">
        <a href="../../about.php" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3"> About Page</a>
        <a href="../../index.php" target="_blank" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm"><i class="fas fa-external-link-alt me-1"></i> View Live Site</a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-white border-bottom-0 p-0">
        <ul class="nav nav-tabs nav-fill" id="pageTabs" role="tablist">
            <li class="nav-item">
                <button class="nav-link active py-3 fw-bold" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button">Home Page</button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-3 fw-bold" id="about-tab" data-bs-toggle="tab" data-bs-target="#about" type="button">About Page</button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-3 fw-bold" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button">Contact Page</button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-3 fw-bold" id="designs-tab" data-bs-toggle="tab" data-bs-target="#designs" type="button">Designs Page</button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-3 fw-bold" id="skills-tab" data-bs-toggle="tab" data-bs-target="#skills" type="button">Skills Page</button>
            </li>
            <li class="nav-item">
                <button class="nav-link py-3 fw-bold" id="headerfooter-tab" data-bs-toggle="tab" data-bs-target="#headerfooter" type="button">Header & Footer</button>
            </li>
        </ul>
    </div>
    
    <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data">
            <div class="tab-content" id="pageTabsContent">
                <!-- Home Page Tab -->
                <div class="tab-pane fade show active" id="home" role="tabpanel">
                    <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-home me-2"></i> Hero Section</h6>
                    <div class="mb-3">
                        <label class="form-label">Hero Title</label>
                        <input type="text" name="settings[hero_title]" class="form-control" value="<?php echo getSetting('hero_title'); ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Hero Tagline</label>
                        <textarea name="settings[hero_tagline]" class="form-control" rows="2"><?php echo getSetting('hero_tagline'); ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Spline 3D Embed Code</label>
                        <textarea name="settings[hero_spline]" class="form-control font-monospace" rows="3" placeholder="<iframe src='...'></iframe>"><?php echo getSetting('hero_spline'); ?></textarea>
                        <div class="form-text small">Paste the full iframe code from Spline.design here.</div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-chart-bar me-2"></i> Homepage Stats Offset</h6>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label small">Project Offset</label>
                            <input type="number" name="settings[base_projects]" class="form-control" value="<?php echo getSetting('base_projects', '0'); ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small">Design Offset</label>
                            <input type="number" name="settings[base_designs]" class="form-control" value="<?php echo getSetting('base_designs', '0'); ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small">Likes Offset</label>
                            <input type="number" name="settings[base_likes]" class="form-control" value="<?php echo getSetting('base_likes', '0'); ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label small">Visitor Offset</label>
                            <input type="number" name="settings[base_visitors]" class="form-control" value="<?php echo getSetting('base_visitors', '0'); ?>">
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-concierge-bell me-2"></i> Services Section</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Services Title</label>
                            <input type="text" name="settings[services_title]" class="form-control" value="<?php echo getSetting('services_title', 'My Services'); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Services Intro</label>
                            <input type="text" name="settings[services_intro]" class="form-control" value="<?php echo getSetting('services_intro', 'Specializing in high-performance digital solutions'); ?>">
                        </div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="card p-3 bg-light border-0">
                                <label class="fw-bold small mb-2">Service 1</label>
                                <input type="text" name="settings[service1_title]" class="form-control mb-2" value="<?php echo getSetting('service1_title', 'Web Development'); ?>">
                                <textarea name="settings[service1_desc]" class="form-control small" rows="2"><?php echo getSetting('service1_desc', 'Building responsive, fast, and secure websites.'); ?></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card p-3 bg-light border-0">
                                <label class="fw-bold small mb-2">Service 2</label>
                                <input type="text" name="settings[service2_title]" class="form-control mb-2" value="<?php echo getSetting('service2_title', 'UI/UX Design'); ?>">
                                <textarea name="settings[service2_desc]" class="form-control small" rows="2"><?php echo getSetting('service2_desc', 'Creating intuitive and visually stunning interfaces.'); ?></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card p-3 bg-light border-0">
                                <label class="fw-bold small mb-2">Service 3</label>
                                <input type="text" name="settings[service3_title]" class="form-control mb-2" value="<?php echo getSetting('service3_title', 'AI Applications'); ?>">
                                <textarea name="settings[service3_desc]" class="form-control small" rows="2"><?php echo getSetting('service3_desc', 'Integrating AI capabilities for smart automation.'); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-th-large me-2"></i> Section Titles</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label small">Featured Projects Title</label>
                            <input type="text" name="settings[featured_title]" class="form-control" value="<?php echo getSetting('featured_title', 'Recent Highlight'); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small">Experience Title</label>
                            <input type="text" name="settings[exp_title]" class="form-control" value="<?php echo getSetting('exp_title', 'Work Experience'); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small">Experience Intro</label>
                            <input type="text" name="settings[exp_intro]" class="form-control" value="<?php echo getSetting('exp_intro', 'My professional journey so far'); ?>">
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3 text-primary"><i class="fab fa-github me-2"></i> GitHub Contributions</h6>
                    <div class="mb-3 form-check form-switch ps-5">
                        <input class="form-check-input" type="checkbox" name="settings[show_github_contributions]" value="1" <?php echo getSetting('show_github_contributions', '1') == '1' ? 'checked' : ''; ?>>
                        <label class="form-check-label fw-bold small">Enable GitHub Contributions Graphic</label>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">GitHub Username</label>
                        <input type="text" name="settings[github_username]" class="form-control" value="<?php echo getSetting('github_username', 'thejasbj'); ?>" placeholder="e.g. thejasbj">
                    </div>
                </div>

                <!-- About Page Tab -->
                <div class="tab-pane fade" id="about" role="tabpanel">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-user mb-2"></i> Bio Details</h6>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Main Heading</label>
                                <input type="text" name="settings[about_title]" class="form-control" value="<?php echo getSetting('about_title', 'About Me'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Lead Paragraph</label>
                                <textarea name="settings[about_lead]" class="form-control" rows="3"><?php echo getSetting('about_lead'); ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Detailed Description</label>
                                <textarea name="settings[about_description]" class="form-control" rows="5"><?php echo getSetting('about_description'); ?></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-image mb-2"></i> Profile Image</h6>
                            <div class="card bg-light border-0 p-3 mb-3 text-center">
                                <?php 
                                $current_about_img = getSetting('about_image');
                                if($current_about_img): 
                                ?>
                                    <img src="<?php echo get_image_url($current_about_img); ?>" class="img-fluid rounded shadow-sm mb-3" style="max-height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="py-4 text-muted small">No custom image uploaded</div>
                                <?php endif; ?>
                                <input type="file" name="about_image" class="form-control form-control-sm">
                                <div class="form-text small">Recommended: JPG/PNG, 500x500px</div>
                            </div>

                            <hr class="my-3">
                            <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-chart-line mb-2"></i> Stats & Assets</h6>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Experience Badge (e.g. 4+)</label>
                                <input type="text" name="settings[exp_badge]" class="form-control" value="<?php echo getSetting('exp_badge', '4+'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Client Count (e.g. 20+)</label>
                                <input type="text" name="settings[client_count]" class="form-control" value="<?php echo getSetting('client_count', '20+'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Project Offset (Add to real count)</label>
                                <input type="number" name="settings[project_offset]" class="form-control" value="<?php echo getSetting('project_offset', '0'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Resume Link</label>
                                <input type="text" name="settings[resume_path]" class="form-control" value="<?php echo getSetting('resume_path', 'uploads/resume.pdf'); ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Page Tab -->
                <div class="tab-pane fade" id="contact" role="tabpanel">
                    <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-address-book me-2"></i> Contact Info</h6>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Contact Heading</label>
                        <input type="text" name="settings[contact_title]" class="form-control" value="<?php echo getSetting('contact_title', 'Get in Touch'); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Contact Intro</label>
                        <textarea name="settings[contact_intro]" class="form-control" rows="3"><?php echo getSetting('contact_intro'); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">Email Address</label>
                            <input type="email" name="settings[email_address]" class="form-control" value="<?php echo getSetting('email_address'); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">WhatsApp Number</label>
                            <input type="text" name="settings[whatsapp_number]" class="form-control" value="<?php echo getSetting('whatsapp_number'); ?>">
                        </div>
                    </div>
                </div>

                <!-- Designs Page Tab -->
                <div class="tab-pane fade" id="designs" role="tabpanel">
                    <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-paint-brush me-2"></i> Design Showcase Settings</h6>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Page Heading</label>
                        <input type="text" name="settings[designs_title]" class="form-control" value="<?php echo getSetting('designs_title', 'Design Showcase'); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Page Sub-heading</label>
                        <input type="text" name="settings[designs_subtitle]" class="form-control" value="<?php echo getSetting('designs_subtitle', 'A blend of creativity and aesthetics'); ?>">
                    </div>
                </div>

                <!-- Skills Page Tab -->
                <div class="tab-pane fade" id="skills" role="tabpanel">
                    <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-code me-2"></i> Skills Page Settings</h6>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Page Heading</label>
                        <input type="text" name="settings[skills_title]" class="form-control" value="<?php echo getSetting('skills_title', 'Skills & Expertise'); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Page Sub-heading</label>
                        <input type="text" name="settings[skills_subtitle]" class="form-control" value="<?php echo getSetting('skills_subtitle', 'My technical toolkit and proficiency levels'); ?>">
                    </div>
                </div>

                <!-- Header & Footer Tab -->
                <div class="tab-pane fade" id="headerfooter" role="tabpanel">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-heading me-2"></i> Header Settings</h6>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Site Title (SEO)</label>
                                <input type="text" name="settings[site_name]" class="form-control" value="<?php echo getSetting('site_name', 'THEJAS BJ Portfolio'); ?>">
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label fw-bold small">Logo Text (Part 1)</label>
                                    <input type="text" name="settings[logo_text_1]" class="form-control" value="<?php echo getSetting('logo_text_1', 'THEJAS'); ?>">
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label fw-bold small">Logo Text (Part 2)</label>
                                    <input type="text" name="settings[logo_text_2]" class="form-control" value="<?php echo getSetting('logo_text_2', 'BJ'); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Primary Color</label>
                                <div class="d-flex gap-2 align-items-center">
                                    <input type="color" name="settings[primary_color]" class="form-control form-control-color" value="<?php echo getSetting('primary_color', '#007bff'); ?>" title="Choose your primary color">
                                    <input type="text" readonly class="form-control bg-light" value="<?php echo getSetting('primary_color', '#007bff'); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Custom Header Scripts (e.g. Analytics, CSS)</label>
                                <textarea name="settings[header_scripts]" class="form-control font-monospace text-dark" rows="5" placeholder="<script>...</script>"><?php echo getSetting('header_scripts'); ?></textarea>
                            </div>
                            
                            <h6 class="fw-bold mb-3 mt-4 text-primary"><i class="fas fa-file-alt me-2"></i> Resume Button Settings</h6>
                            <div class="mb-3 form-check form-switch ps-5">
                                <input class="form-check-input" type="checkbox" name="settings[show_resume_btn]" value="1" <?php echo getSetting('show_resume_btn', '1') == '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold small">Show Resume Button in Header</label>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Active Resume Source</label>
                                <select name="settings[resume_source]" class="form-select" id="resumeSourceSelector">
                                    <option value="local" <?php echo getSetting('resume_source') == 'local' ? 'selected' : ''; ?>>Local File (Uploads folder)</option>
                                    <option value="drive" <?php echo getSetting('resume_source') == 'drive' ? 'selected' : ''; ?>>Google Drive Link</option>
                                    <option value="cloudinary" <?php echo getSetting('resume_source') == 'cloudinary' ? 'selected' : ''; ?>>Cloudinary Link</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">Local File Path / URL</label>
                                <input type="text" name="settings[resume_path]" class="form-control" value="<?php echo getSetting('resume_path', 'uploads/resume.pdf'); ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small"><i class="fab fa-google-drive me-1"></i> Google Drive Link</label>
                                <input type="text" name="settings[resume_drive_link]" class="form-control" value="<?php echo getSetting('resume_drive_link'); ?>" placeholder="https://drive.google.com/...">
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold small"><i class="fas fa-cloud me-1"></i> Cloudinary Link</label>
                                <input type="text" name="settings[resume_cloudinary_link]" class="form-control" value="<?php echo getSetting('resume_cloudinary_link'); ?>" placeholder="https://res.cloudinary.com/...">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-shoe-prints me-2"></i> Footer Settings</h6>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Footer Copyright Text</label>
                                <input type="text" name="settings[footer_text]" class="form-control" value="<?php echo getSetting('footer_text', 'All rights reserved.'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Custom Footer Scripts</label>
                                <textarea name="settings[footer_scripts]" class="form-control font-monospace" rows="5" placeholder="<script>...</script>"><?php echo getSetting('footer_scripts'); ?></textarea>
                            </div>
                            <h6 class="fw-bold mb-3 mt-4 text-primary"><i class="fas fa-envelope-open-text me-2"></i> Newsletter Settings</h6>
                            <div class="mb-3 form-check form-switch ps-5">
                                <input class="form-check-input" type="checkbox" name="settings[enable_newsletter]" value="1" <?php echo getSetting('enable_newsletter', '1') == '1' ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold small">Enable Newsletter Section</label>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Newsletter Title</label>
                                <input type="text" name="settings[newsletter_title]" class="form-control" value="<?php echo getSetting('newsletter_title', 'Newsletter'); ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Newsletter Description</label>
                                <textarea name="settings[newsletter_desc]" class="form-control" rows="2"><?php echo getSetting('newsletter_desc', 'Subscribe to receive updates about my latest projects and tech insights.'); ?></textarea>
                            </div>
                            
                            <h6 class="fw-bold mb-3 mt-4 text-primary"><i class="fas fa-share-alt me-2"></i> Social Links</h6>
                            <div class="row g-2">
                                <div class="col-6 mb-2">
                                    <label class="small">Facebook</label>
                                    <input type="text" name="settings[facebook_url]" class="form-control form-control-sm" value="<?php echo getSetting('facebook_url'); ?>">
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="small">Twitter</label>
                                    <input type="text" name="settings[twitter_url]" class="form-control form-control-sm" value="<?php echo getSetting('twitter_url'); ?>">
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="small">LinkedIn</label>
                                    <input type="text" name="settings[linkedin_url]" class="form-control form-control-sm" value="<?php echo getSetting('linkedin_url'); ?>">
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="small">GitHub</label>
                                    <input type="text" name="settings[github_url]" class="form-control form-control-sm" value="<?php echo getSetting('github_url'); ?>">
                                </div>
                                <div class="col-12">
                                    <label class="small">Instagram</label>
                                    <input type="text" name="settings[instagram_url]" class="form-control form-control-sm" value="<?php echo getSetting('instagram_url'); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-5 text-center">
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm border-0">
                    <i class="fas fa-save me-2"></i> Publish Changes
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .nav-tabs .nav-link { 
        border: none; 
        color: #94a3b8; 
        border-bottom: 3px solid transparent; 
        transition: 0.3s;
    }
    .nav-tabs .nav-link.active { 
        color: var(--primary-blue); 
        border-bottom: 3px solid var(--primary-blue); 
        background: transparent; 
    }
    .nav-tabs .nav-link:hover:not(.active) { 
        color: #64748b; 
        background: #f8fafc; 
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selector = document.getElementById('resumeSourceSelector');
    const localRow = document.querySelector('input[name="settings[resume_path]"]').closest('.mb-3');
    const driveRow = document.querySelector('input[name="settings[resume_drive_link]"]').closest('.mb-3');
    const cloudinaryRow = document.querySelector('input[name="settings[resume_cloudinary_link]"]').closest('.mb-4');

    function toggleRows() {
        const val = selector.value;
        localRow.style.display = (val === 'local') ? 'block' : 'none';
        driveRow.style.display = (val === 'drive') ? 'block' : 'none';
        cloudinaryRow.style.display = (val === 'cloudinary') ? 'block' : 'none';
    }

    if(selector) {
        selector.addEventListener('change', toggleRows);
        toggleRows(); // Initial run
    }
});
</script>

<?php require_once '../includes/admin-footer.php'; ?>
