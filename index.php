<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Student Registration Form</title>
    <!-- Custom Stylesheet (cache-busted) -->
    <link rel="stylesheet" href="css/style.css?v=6">
    <!-- jQuery 3.7.1 from official CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
            integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
            crossorigin="anonymous"></script>
</head>
<body>
    <!-- Live Animated Particle Background -->
    <canvas id="bg-canvas" aria-hidden="true"></canvas>

    <main class="page-wrapper">
        <!-- Main Card Container -->
        <section class="card" aria-labelledby="page-title">
            <header class="card-header">
                <span class="portal-badge">Academic Portal &bull; Admissions</span>
                <h1 id="page-title">Student Registration Form</h1>
                <p class="subtitle">Please fill in all required fields (<span class="required-mark">*</span>) to complete your registration.</p>
            </header>

            <!-- Live Completion Progress Bar -->
            <div class="progress-wrapper" id="progress-wrapper" aria-label="Form completion progress">
                <div class="progress-meta">
                    <span class="progress-label">Form Completion</span>
                    <span class="progress-percent" id="progress-percent">0%</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>
            </div>

            <!-- General Error Banner (hidden by default, shown on server/network error) -->
            <div id="form-alert" class="alert-banner" role="alert" hidden></div>

            <!-- Registration Form (novalidate lets our jQuery script handle validation consistently) -->
            <form id="registration-form" action="process.php" method="POST" enctype="multipart/form-data" novalidate>
                <div class="form-grid">
                    <!-- Full Name -->
                    <div class="form-group full-width">
                        <label for="full_name">Full Name <span class="required-mark" aria-hidden="true">*</span></label>
                        <input type="text" id="full_name" name="full_name" placeholder="e.g., Abdul Kader Sanish" autocomplete="name" required>
                        <span class="error-message" id="error-full_name" role="alert"></span>
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email">Email Address <span class="required-mark" aria-hidden="true">*</span></label>
                        <input type="email" id="email" name="email" placeholder="e.g., aarav@example.com" autocomplete="email" required>
                        <span class="error-message" id="error-email" role="alert"></span>
                    </div>

                    <!-- 10-Digit Mobile Number -->
                    <div class="form-group">
                        <label for="mobile">Mobile Number (10 digits) <span class="required-mark" aria-hidden="true">*</span></label>
                        <input type="tel" id="mobile" name="mobile" placeholder="e.g., 9876543210" maxlength="10" inputmode="numeric" autocomplete="tel-national" required>
                        <span class="error-message" id="error-mobile" role="alert"></span>
                    </div>

                    <!-- Date of Birth -->
                    <div class="form-group">
                        <label for="dob">Date of Birth <span class="required-mark" aria-hidden="true">*</span></label>
                        <input type="date" id="dob" name="dob" max="<?php echo date('Y-m-d'); ?>" required>
                        <span class="error-message" id="error-dob" role="alert"></span>
                    </div>

                    <!-- Course Dropdown -->
                    <div class="form-group">
                        <label for="course">Course <span class="required-mark" aria-hidden="true">*</span></label>
                        <select id="course" name="course" required>
                            <option value="">-- Select a Course --</option>
                            <option value="Bachelor of Engineering (B.E) in Computer Science and Engineering">Bachelor of Engineering (B.E) in Computer Science and Engineering</option>
                            <option value="B.Sc. Computer Science">B.Sc. Computer Science</option>
                            <option value="BCA">BCA (Bachelor of Computer Applications)</option>
                            <option value="B.Tech Information Technology">B.Tech Information Technology</option>
                            <option value="MCA">MCA (Master of Computer Applications)</option>
                            <option value="B.Com">B.Com (Bachelor of Commerce)</option>
                            <option value="BBA">BBA (Bachelor of Business Administration)</option>
                        </select>
                        <span class="error-message" id="error-course" role="alert"></span>
                    </div>

                    <!-- Gender Radio Group -->
                    <div class="form-group full-width">
                        <fieldset class="fieldset-group">
                            <legend>Gender <span class="required-mark" aria-hidden="true">*</span></legend>
                            <div class="options-row">
                                <label class="option-label" for="gender_male">
                                    <input type="radio" id="gender_male" name="gender" value="Male">
                                    <span>Male</span>
                                </label>
                                <label class="option-label" for="gender_female">
                                    <input type="radio" id="gender_female" name="gender" value="Female">
                                    <span>Female</span>
                                </label>
                                <label class="option-label" for="gender_other">
                                    <input type="radio" id="gender_other" name="gender" value="Other">
                                    <span>Other</span>
                                </label>
                            </div>
                        </fieldset>
                        <span class="error-message" id="error-gender" role="alert"></span>
                    </div>

                    <!-- Address -->
                    <div class="form-group full-width">
                        <label for="address">Address <span class="required-mark" aria-hidden="true">*</span></label>
                        <textarea id="address" name="address" rows="3" placeholder="Enter your full residential address" autocomplete="street-address" required></textarea>
                        <span class="error-message" id="error-address" role="alert"></span>
                    </div>

                    <!-- Skills Checkboxes (at least one required) -->
                    <div class="form-group full-width">
                        <fieldset class="fieldset-group">
                            <legend>Skills (Select at least one) <span class="required-mark" aria-hidden="true">*</span></legend>
                            <div class="options-grid">
                                <label class="option-label" for="skill_html">
                                    <input type="checkbox" id="skill_html" name="skills[]" value="HTML/CSS">
                                    <span>HTML / CSS</span>
                                </label>
                                <label class="option-label" for="skill_js">
                                    <input type="checkbox" id="skill_js" name="skills[]" value="JavaScript">
                                    <span>JavaScript</span>
                                </label>
                                <label class="option-label" for="skill_php">
                                    <input type="checkbox" id="skill_php" name="skills[]" value="PHP">
                                    <span>PHP</span>
                                </label>
                                <label class="option-label" for="skill_python">
                                    <input type="checkbox" id="skill_python" name="skills[]" value="Python">
                                    <span>Python</span>
                                </label>
                                <label class="option-label" for="skill_sql">
                                    <input type="checkbox" id="skill_sql" name="skills[]" value="SQL">
                                    <span>SQL</span>
                                </label>
                                <label class="option-label" for="skill_git">
                                    <input type="checkbox" id="skill_git" name="skills[]" value="Git">
                                    <span>Git</span>
                                </label>
                            </div>
                        </fieldset>
                        <span class="error-message" id="error-skills" role="alert"></span>
                    </div>

                    <!-- Passport Photo Upload -->
                    <div class="form-group full-width">
                        <label for="photo">Passport Photo (JPG or PNG, max 2 MB) <span class="required-mark" aria-hidden="true">*</span></label>
                        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,.jpg,.jpeg,.png" required>
                        <div class="photo-preview-box" id="photo-preview-box" hidden>
                            <img id="photo-preview-img" src="" alt="Selected passport photo preview">
                            <div class="photo-preview-info">
                                <span id="photo-preview-name" class="photo-file-name"></span>
                                <span id="photo-preview-size" class="photo-file-size"></span>
                            </div>
                        </div>
                        <span class="field-hint">Accepted formats: .jpg, .jpeg, .png up to 2 MB.</span>
                        <span class="error-message" id="error-photo" role="alert"></span>
                    </div>

                    <!-- Comments (Optional) -->
                    <div class="form-group full-width">
                        <label for="comments">Additional Comments <span class="optional-tag">(Optional)</span></label>
                        <textarea id="comments" name="comments" rows="2" placeholder="Any extra information you would like to share..."></textarea>
                        <span class="error-message" id="error-comments" role="alert"></span>
                    </div>

                    <!-- Declaration Checkbox -->
                    <div class="form-group full-width">
                        <label class="declaration-label" for="declaration">
                            <input type="checkbox" id="declaration" name="declaration" value="1" required>
                            <span>I hereby declare that all the information provided above is true and accurate to the best of my knowledge. <span class="required-mark" aria-hidden="true">*</span></span>
                        </label>
                        <span class="error-message" id="error-declaration" role="alert"></span>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="form-actions">
                    <button type="submit" id="submit-btn" class="btn btn-primary">Submit Registration</button>
                </div>
            </form>

            <!-- Registration Summary Container (populated via AJAX on success) -->
            <div id="summary-container" hidden></div>
        </section>
    </main>

    <!-- Custom jQuery Validation and AJAX Script (cache-busted) -->
    <script src="js/script.js?v=5"></script></script>
</body>
</html>
