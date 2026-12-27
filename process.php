<?php
/**
 * process.php
 * Handles server-side validation, image verification, XSS escaping,
 * and returns a JSON response for the Student Registration Form.
 */

// Always return JSON so jQuery AJAX can parse the response cleanly
ini_set('display_errors', '0');
date_default_timezone_set('Asia/Kolkata');
header('Content-Type: application/json; charset=UTF-8');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'errors'  => ['general' => 'Invalid request method. Please submit the form.']
    ]);
    exit;
}

/**
 * Helper function to escape output and prevent Cross-Site Scripting (XSS).
 */
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Helper for string length that works even if the mbstring extension is not enabled.
 */
function strLength(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

$errors = [];

// 1. Collect and trim text inputs
$fullName    = trim($_POST['full_name'] ?? '');
$email       = trim($_POST['email'] ?? '');
$mobile      = trim($_POST['mobile'] ?? '');
$dob         = trim($_POST['dob'] ?? '');
$gender      = trim($_POST['gender'] ?? '');
$course      = trim($_POST['course'] ?? '');
$address     = trim($_POST['address'] ?? '');
$skills      = $_POST['skills'] ?? [];
$comments    = trim($_POST['comments'] ?? '');
$declaration = $_POST['declaration'] ?? '';

// Allowed whitelist values for radio, dropdown, and checkboxes
$allowedGenders = ['Male', 'Female', 'Other'];
$allowedCourses = [
    'Bachelor of Engineering (B.E) in Computer Science and Engineering',
    'B.Sc. Computer Science',
    'BCA',
    'B.Tech Information Technology',
    'MCA',
    'B.Com',
    'BBA'
];
$allowedSkills = ['HTML/CSS', 'JavaScript', 'PHP', 'Python', 'SQL', 'Git'];

// 2. Validate Full Name
if ($fullName === '') {
    $errors['full_name'] = 'Full name is required.';
} elseif (strLength($fullName) < 2 || strLength($fullName) > 100) {
    $errors['full_name'] = 'Full name must be between 2 and 100 characters.';
}

// 3. Validate Email
if ($email === '') {
    $errors['email'] = 'Email address is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

// 4. Validate 10-digit Mobile Number
if ($mobile === '') {
    $errors['mobile'] = 'Mobile number is required.';
} elseif (!preg_match('/^[0-9]{10}$/', $mobile)) {
    $errors['mobile'] = 'Mobile number must be exactly 10 digits.';
}

// 5. Validate Date of Birth
if ($dob === '') {
    $errors['dob'] = 'Date of birth is required.';
} else {
    $dobDate = DateTime::createFromFormat('Y-m-d', $dob);
    $today   = new DateTime('today');
    if (!$dobDate || $dobDate->format('Y-m-d') !== $dob) {
        $errors['dob'] = 'Please enter a valid date of birth.';
    } elseif ($dobDate >= $today) {
        $errors['dob'] = 'Date of birth must be in the past.';
    }
}

// 6. Validate Gender
if ($gender === '' || !in_array($gender, $allowedGenders, true)) {
    $errors['gender'] = 'Please select a valid gender.';
}

// 7. Validate Course
if ($course === '' || !in_array($course, $allowedCourses, true)) {
    $errors['course'] = 'Please select a valid course.';
}

// 8. Validate Address
if ($address === '') {
    $errors['address'] = 'Address is required.';
} elseif (strLength($address) < 5) {
    $errors['address'] = 'Please enter a complete address (at least 5 characters).';
}

// 9. Validate Skills (must be an array with at least one valid skill)
if (!is_array($skills) || count($skills) === 0) {
    $errors['skills'] = 'Please select at least one skill.';
} else {
    // Keep only skills that exist in our allowed list
    $validSkills = array_values(array_intersect($skills, $allowedSkills));
    if (count($validSkills) === 0) {
        $errors['skills'] = 'Please select at least one valid skill.';
    }
    $skills = $validSkills;
}

// 10. Validate Declaration Checkbox
if ($declaration !== '1') {
    $errors['declaration'] = 'You must agree to the declaration before submitting.';
}

// 11. Validate Passport Photo (real MIME type + size <= 2 MB, no permanent save)
$photoDataUri = '';
$maxFileSize  = 2 * 1024 * 1024; // 2 MB in bytes

if (!isset($_FILES['photo']) || $_FILES['photo']['error'] === UPLOAD_ERR_NO_FILE) {
    $errors['photo'] = 'Passport photo is required.';
} elseif ($_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    if ($_FILES['photo']['error'] === UPLOAD_ERR_INI_SIZE || $_FILES['photo']['error'] === UPLOAD_ERR_FORM_SIZE) {
        $errors['photo'] = 'Photo must not exceed 2 MB.';
    } else {
        $errors['photo'] = 'Failed to upload photo. Please try again.';
    }
} else {
    $tmpPath  = $_FILES['photo']['tmp_name'];
    $fileSize = $_FILES['photo']['size'];

    if ($fileSize <= 0 || $fileSize > $maxFileSize) {
        $errors['photo'] = 'Photo size must be 2 MB or less.';
    } else {
// Check the real file type using finfo if available, otherwise rely on getimagesize()
        $imageInfo = @getimagesize($tmpPath);
        $realMime  = '';
        if (function_exists('finfo_open')) {
            $finfo    = finfo_open(FILEINFO_MIME_TYPE);
            $realMime = $finfo ? finfo_file($finfo, $tmpPath) : '';
            if ($finfo) {
                finfo_close($finfo);
            }
        } elseif ($imageInfo !== false && isset($imageInfo['mime'])) {
            $realMime = $imageInfo['mime'];
        }

        $allowedMimes = ['image/jpeg', 'image/png'];

        if (!in_array($realMime, $allowedMimes, true) || $imageInfo === false) {
            $errors['photo'] = 'Invalid file type. Only real JPG and PNG images are allowed.';
        } else {
            // Read image bytes from temporary file and convert to Base64 data URI
            // This lets us display the photo in the summary without saving it permanently
            $imageBytes   = file_get_contents($tmpPath);
            $photoDataUri = 'data:' . $realMime . ';base64,' . base64_encode($imageBytes);
        }
    }
}

// If any validation errors occurred, return them with HTTP 422
if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'errors'  => $errors
    ]);
    exit;
}

// Generate a unique reference number and current timestamp (e.g., 27 Dec 2026, 10:45 PM)
$referenceNumber = 'REG-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
$submittedAt     = date('d M Y, g:i A');

// Escape all user-provided values before inserting into HTML
$safeName     = escapeHtml($fullName);
$safeEmail    = escapeHtml($email);
$safeMobile   = escapeHtml($mobile);
$safeDob      = escapeHtml($dob);
$safeGender   = escapeHtml($gender);
$safeCourse   = escapeHtml($course);
$safeAddress  = nl2br(escapeHtml($address));
$safeSkills   = escapeHtml(implode(', ', $skills));
$safeComments = $comments !== '' ? nl2br(escapeHtml($comments)) : '<em>None provided</em>';
$safeRef      = escapeHtml($referenceNumber);
$safeTime     = escapeHtml($submittedAt);

// Build the neatly styled registration summary HTML
$summaryHtml = <<<HTML
<div class="summary-wrapper">
    <div class="summary-badge" role="status">
        <span class="badge-icon" aria-hidden="true">&#10003;</span>
        <div>
            <h2>Registration Successful</h2>
            <p>Your application has been verified and recorded.</p>
        </div>
    </div>

    <div class="summary-meta">
        <div><strong>Reference No:</strong> <span class="ref-code">{$safeRef}</span></div>
        <div><strong>Date &amp; Time:</strong> {$safeTime}</div>
    </div>

    <div class="summary-body">
        <div class="summary-photo-box">
            <img src="{$photoDataUri}" alt="Uploaded passport photo of {$safeName}" class="summary-photo">
            <span class="photo-caption">Passport Photo</span>
        </div>

        <dl class="summary-details">
            <div class="detail-row">
                <dt>Full Name</dt>
                <dd>{$safeName}</dd>
            </div>
            <div class="detail-row">
                <dt>Email Address</dt>
                <dd>{$safeEmail}</dd>
            </div>
            <div class="detail-row">
                <dt>Mobile Number</dt>
                <dd>{$safeMobile}</dd>
            </div>
            <div class="detail-row">
                <dt>Date of Birth</dt>
                <dd>{$safeDob}</dd>
            </div>
            <div class="detail-row">
                <dt>Gender</dt>
                <dd>{$safeGender}</dd>
            </div>
            <div class="detail-row">
                <dt>Course</dt>
                <dd>{$safeCourse}</dd>
            </div>
            <div class="detail-row">
                <dt>Skills</dt>
                <dd>{$safeSkills}</dd>
            </div>
            <div class="detail-row">
                <dt>Address</dt>
                <dd>{$safeAddress}</dd>
            </div>
            <div class="detail-row">
                <dt>Comments</dt>
                <dd>{$safeComments}</dd>
            </div>
        </dl>
    </div>

    <div class="summary-actions no-print">
        <button type="button" id="print-btn" class="btn btn-secondary">Print Summary</button>
        <button type="button" id="new-reg-btn" class="btn btn-primary">New Registration</button>
    </div>
</div>
HTML;

// Return success JSON
echo json_encode([
    'success'     => true,
    'summaryHtml' => $summaryHtml
]);
