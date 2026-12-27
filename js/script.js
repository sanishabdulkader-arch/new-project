/**
 * js/script.js
 * Client-side jQuery validation and AJAX (FormData) submission
 * for the Student Registration Form.
 */
$(document).ready(function () {
    const $form = $('#registration-form');
    const $submitBtn = $('#submit-btn');
    const $alertBanner = $('#form-alert');
    const $summaryContainer = $('#summary-container');
    const $progressWrapper = $('#progress-wrapper');
    const $progressFill = $('#progress-fill');
    const $progressPercent = $('#progress-percent');
    const $photoPreviewBox = $('#photo-preview-box');
    const $photoPreviewImg = $('#photo-preview-img');

    /**
     * Calculate and animate the live form completion progress bar (10 required items).
     */
    function updateProgress() {
        let completed = 0;
        const totalRequired = 10;

        if ($.trim($('#full_name').val()) !== '') completed++;
        if ($.trim($('#email').val()) !== '') completed++;
        if (/^[0-9]{10}$/.test($.trim($('#mobile').val()))) completed++;
        if ($('#dob').val() !== '') completed++;
        if ($('input[name="gender"]:checked').length > 0) completed++;
        if ($('#course').val() !== '') completed++;
        if ($.trim($('#address').val()) !== '') completed++;
        if ($('input[name="skills[]"]:checked').length > 0) completed++;
        if ($('#photo')[0].files && $('#photo')[0].files.length > 0) completed++;
        if ($('#declaration').is(':checked')) completed++;

        const percent = Math.round((completed / totalRequired) * 100);
        $progressFill.css('width', percent + '%');
        $progressPercent.text(percent + '%');
    }

    /**
     * Clear all previous validation error messages and styling.
     */
    function clearErrors() {
        $('.error-message').text('');
        $('.is-invalid').removeClass('is-invalid');
        $alertBanner.prop('hidden', true).text('');
    }

    /**
     * Show an error message below a specific field.
     */
    function showFieldError(fieldName, message) {
        $('#error-' + fieldName).text(message);
        const $input = $('[name="' + fieldName + '"]');
        if ($input.length) {
            $input.addClass('is-invalid');
        }
    }

    /**
     * Validate all required fields on the client side.
     * Returns true if all fields are valid, false otherwise.
     */
    function validateForm() {
        clearErrors();
        let isValid = true;

        // 1. Full Name
        const fullName = $.trim($('#full_name').val());
        if (fullName === '') {
            showFieldError('full_name', 'Full name is required.');
            isValid = false;
        } else if (fullName.length < 2 || fullName.length > 100) {
            showFieldError('full_name', 'Full name must be between 2 and 100 characters.');
            isValid = false;
        }

        // 2. Email
        const email = $.trim($('#email').val());
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (email === '') {
            showFieldError('email', 'Email address is required.');
            isValid = false;
        } else if (!emailPattern.test(email)) {
            showFieldError('email', 'Please enter a valid email address.');
            isValid = false;
        }

        // 3. 10-Digit Mobile Number
        const mobile = $.trim($('#mobile').val());
        if (mobile === '') {
            showFieldError('mobile', 'Mobile number is required.');
            isValid = false;
        } else if (!/^[0-9]{10}$/.test(mobile)) {
            showFieldError('mobile', 'Mobile number must be exactly 10 digits.');
            isValid = false;
        }

        // 4. Date of Birth
        const dob = $('#dob').val();
        if (dob === '') {
            showFieldError('dob', 'Date of birth is required.');
            isValid = false;
        } else {
            const selectedDate = new Date(dob);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            if (isNaN(selectedDate.getTime()) || selectedDate >= today) {
                showFieldError('dob', 'Date of birth must be a valid date in the past.');
                isValid = false;
            }
        }

        // 5. Gender (radio)
        if ($('input[name="gender"]:checked').length === 0) {
            showFieldError('gender', 'Please select your gender.');
            isValid = false;
        }

        // 6. Course (dropdown)
        if ($('#course').val() === '') {
            showFieldError('course', 'Please select a course.');
            isValid = false;
        }

        // 7. Address
        const address = $.trim($('#address').val());
        if (address === '') {
            showFieldError('address', 'Address is required.');
            isValid = false;
        } else if (address.length < 5) {
            showFieldError('address', 'Please enter a complete address (at least 5 characters).');
            isValid = false;
        }

        // 8. Skills (at least one checkbox)
        if ($('input[name="skills[]"]:checked').length === 0) {
            showFieldError('skills', 'Please select at least one skill.');
            isValid = false;
        }

        // 9. Passport Photo (JPG/PNG, max 2 MB)
        const photoInput = $('#photo')[0];
        if (!photoInput.files || photoInput.files.length === 0) {
            showFieldError('photo', 'Passport photo is required.');
            isValid = false;
        } else {
            const file = photoInput.files[0];
            const allowedTypes = ['image/jpeg', 'image/png'];
            const maxBytes = 2 * 1024 * 1024; // 2 MB

            if (!allowedTypes.includes(file.type)) {
                showFieldError('photo', 'Only JPG and PNG images are allowed.');
                isValid = false;
            } else if (file.size > maxBytes) {
                showFieldError('photo', 'Photo size must be 2 MB or less.');
                isValid = false;
            }
        }

        // 10. Declaration Checkbox
        if (!$('#declaration').is(':checked')) {
            showFieldError('declaration', 'You must agree to the declaration before submitting.');
            isValid = false;
        }

        return isValid;
    }

    // Handle Form Submission with jQuery AJAX + FormData
    $form.on('submit', function (e) {
        e.preventDefault();

        // Run client-side validation first
        if (!validateForm()) {
            $alertBanner.text('Please fix the highlighted errors below and try again.').prop('hidden', false);
            return;
        }

        // Build FormData object (required for sending files via AJAX)
        const formData = new FormData(this);

        $submitBtn.prop('disabled', true).text('Submitting...');

        $.ajax({
            url: 'process.php',
            type: 'POST',
            data: formData,
            processData: false, // Do not convert FormData to query string
            contentType: false, // Let browser set multipart/form-data boundary
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    // Hide the form & progress bar, and display the registration summary
                    $form.prop('hidden', true);
                    $progressWrapper.prop('hidden', true);
                    $alertBanner.prop('hidden', true);
                    $summaryContainer.html(response.summaryHtml).prop('hidden', false);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    displayServerErrors(response.errors || {});
                }
            },
            error: function (xhr, status) {
                // Handle HTTP 422 validation errors or unexpected server errors
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    displayServerErrors(xhr.responseJSON.errors);
                } else {
                    const detail = xhr.responseText ? xhr.responseText.replace(/<[^>]*>/g, '').trim().slice(0, 180) : status;
                    $alertBanner.text('Server error (HTTP ' + xhr.status + '): ' + detail).prop('hidden', false);
                }
            },
            complete: function () {
                $submitBtn.prop('disabled', false).text('Submit Registration');
            }
        });
    });

    /**
     * Display validation errors returned by process.php while keeping entered data.
     */
    function displayServerErrors(errors) {
        clearErrors();
        $.each(errors, function (field, message) {
            if (field === 'general') {
                $alertBanner.text(message).prop('hidden', false);
            } else {
                showFieldError(field, message);
            }
        });

        if ($alertBanner.prop('hidden')) {
            $alertBanner.text('Please correct the errors below and submit again.').prop('hidden', false);
        }
    }

    // Clear a field's error message automatically and update progress bar when user edits
    $form.on('input change', 'input, select, textarea', function () {
        const fieldName = $(this).attr('name');
        if (fieldName) {
            const cleanName = fieldName.replace('[]', '');
            $('#error-' + cleanName).text('');
            $('[name="' + fieldName + '"]').removeClass('is-invalid');
        }
        updateProgress();
    });

    // Show a live thumbnail preview when the user selects a JPG/PNG photo
    $('#photo').on('change', function () {
        const file = this.files && this.files[0];
        if (file && ['image/jpeg', 'image/png'].includes(file.type)) {
            const reader = new FileReader();
            reader.onload = function (event) {
                $photoPreviewImg.attr('src', event.target.result);
                $('#photo-preview-name').text(file.name);
                $('#photo-preview-size').text((file.size / 1024).toFixed(1) + ' KB');
                $photoPreviewBox.prop('hidden', false);
            };
            reader.readAsDataURL(file);
        } else {
            $photoPreviewBox.prop('hidden', true);
            $photoPreviewImg.attr('src', '');
        }
    });

    // Event delegation for "Print Summary" button inside dynamically loaded summary
    $summaryContainer.on('click', '#print-btn', function () {
        window.print();
    });

    // Event delegation for "New Registration" button
    $summaryContainer.on('click', '#new-reg-btn', function () {
        $form[0].reset();
        clearErrors();
        $photoPreviewBox.prop('hidden', true);
        $photoPreviewImg.attr('src', '');
        updateProgress();
        $summaryContainer.prop('hidden', true).empty();
        $progressWrapper.prop('hidden', false);
        $form.prop('hidden', false);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    /**
     * Live Background Animation (Crimson & Ember Particle Network on HTML5 Canvas)
     * Respects the user's reduced-motion setting.
     */
    (function initBackgroundAnimation() {
        const canvas = document.getElementById('bg-canvas');
        if (!canvas || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        const ctx = canvas.getContext('2d');
        const particles = [];
        const particleCount = 28;
        const maxDistance = 130;

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }

        function createParticle() {
            return {
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                vx: (Math.random() - 0.5) * 0.6,
                vy: (Math.random() - 0.5) * 0.6,
                radius: Math.random() * 2 + 1.2,
                isWhite: Math.random() <= 0.3
            };
        }

        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        for (let i = 0; i < particleCount; i++) {
            particles.push(createParticle());
        }

        const cycleMs = 12000; // 12s smooth Red -> Blue -> Red cycle
        const rootStyle = document.documentElement.style;
        let lastCssSync = 0;

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            // Smoothly oscillate between 0 (red) and 1 (blue) using shared wall-clock time
            const now = Date.now();
            const elapsed = now % cycleMs;
            const blend = 0.5 - 0.5 * Math.cos((elapsed / cycleMs) * Math.PI * 2);

            // Interpolate from Crimson Red (220, 38, 38) to Royal Blue (37, 99, 235)
            const r = Math.round(220 + (37 - 220) * blend);
            const g = Math.round(38 + (99 - 38) * blend);
            const b = Math.round(38 + (235 - 38) * blend);

            // Throttle CSS variable updates to ~8x/sec to prevent full-page 60fps style recalc lag
            if (now - lastCssSync >= 120) {
                lastCssSync = now;
                rootStyle.setProperty('--theme-blend', blend.toFixed(3));
                rootStyle.setProperty('--theme-rgb', r + ', ' + g + ', ' + b);
            }

            for (let i = 0; i < particles.length; i++) {
                const p = particles[i];
                p.x += p.vx;
                p.y += p.vy;

                // Bounce gently off screen edges
                if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
                if (p.y < 0 || p.y > canvas.height) p.vy *= -1;

                // Draw particle dot
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.radius, 0, Math.PI * 2);
                ctx.fillStyle = p.isWhite
                    ? 'rgba(255, 255, 255, 0.45)'
                    : 'rgba(' + r + ', ' + g + ', ' + b + ', 0.78)';
                ctx.fill();

                // Connect nearby particles with animated red-to-blue lines
                for (let j = i + 1; j < particles.length; j++) {
                    const p2 = particles[j];
                    const dx = p.x - p2.x;
                    const dy = p.y - p2.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);

                    if (dist < maxDistance) {
                        const alpha = (1 - dist / maxDistance) * 0.3;
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(p2.x, p2.y);
                        ctx.strokeStyle = 'rgba(' + r + ', ' + g + ', ' + b + ', ' + alpha.toFixed(3) + ')';
                        ctx.lineWidth = 1;
                        ctx.stroke();
                    }
                }
            }

            requestAnimationFrame(animate);
        }

        requestAnimationFrame(animate);
    })();
});
