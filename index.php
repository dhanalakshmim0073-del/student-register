<?php
// Start a PHP session to receive validation errors and old input values
// sent back from process.php if server-side validation fails.
session_start();

// Clear session data when the user clicks "Submit Another Application".
if (isset($_GET['new']) && $_GET['new'] === '1') {
    unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['application'], $_SESSION['submission_success']);
    header('Location: index.php');
    exit;
}

// Generate a CSRF token to protect the form against cross-site request forgery.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Read one-time flash errors and previously entered values, then clear them.
$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

// Safely escape text before outputting it in HTML (prevents XSS attacks).
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Return the previously submitted value for a field (or a default value).
function old($key, $default = '') {
    global $old;
    return isset($old[$key]) ? e($old[$key]) : e($default);
}

// Check if a language checkbox was previously selected.
function isLanguageChecked($language) {
    global $old;
    if (!isset($old['languages']) || !is_array($old['languages'])) {
        return false;
    }
    return in_array($language, $old['languages'], true);
}

// Display the PHP validation error message for a specific field.
function fieldError($key) {
    global $errors;
    if (isset($errors[$key])) {
        return '<span class="error-text" role="alert">' . e($errors[$key]) . '</span>';
    }
    return '';
}

// Add an error CSS class when PHP marks a field invalid.
function errorClass($key) {
    global $errors;
    return isset($errors[$key]) ? ' input-error' : '';
}

// Shared option lists used for radio buttons, dropdowns, and checkboxes.
$genderOptions = ['Male', 'Female', 'Other'];

$qualificationOptions = [
    '10th / SSLC',
    '12th / PUC / HSC',
    'Diploma',
    'Undergraduate (UG)',
    'Postgraduate (PG)',
    'Other'
];

$courseOptions = [
    'B.C.A',
    'B.Sc (Computer Science)',
    'B.Tech / B.E',
    'B.Com',
    'B.B.A',
    'M.C.A',
    'M.Sc (Computer Science)',
    'M.Tech',
    'M.B.A',
    'Diploma in Computer Science'
];

$studyModeOptions = ['Regular', 'Distance'];

$languageOptions = ['English', 'Hindi', 'Kannada', 'Tamil', 'Telugu', 'Malayalam'];

$defaultAppDate = date('Y-m-d');
$maxPassingYear = (int)date('Y') + 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Application Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container nav-content">
            <a href="index.php" class="nav-brand">StudentPortal</a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Application Form</a></li>
                <li><a href="#personal-details">Personal</a></li>
                <li><a href="#educational-details">Education</a></li>
                <li><a href="#application-details">Course</a></li>
                <li><a href="#additional-details">Additional</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <h1>Online Application Form</h1>
            <p class="subtitle">Please complete all sections carefully. Fields marked with <span class="required-light">*</span> are mandatory.</p>
        </div>
    </header>

    <!-- Main Form Container -->
    <main class="container main-content">
        <div class="form-card">
            <!-- Server-side PHP validation error banner -->
            <?php if (!empty($errors)): ?>
                <div class="alert alert-error" role="alert">
                    <strong>Please fix the following errors returned by the server:</strong>
                    <ul>
                        <?php foreach ($errors as $message): ?>
                            <li><?php echo e($message); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Client-side JavaScript/jQuery validation error banner -->
            <div id="clientErrorBanner" class="alert alert-error hidden" role="alert"></div>

            <!--
                Form uses POST method to send all data to process.php.
                novalidate allows our custom JS/jQuery and PHP validation messages to show cleanly.
            -->
            <form id="applicationForm" action="process.php" method="POST" novalidate>
                <!-- Hidden CSRF Token checked by process.php -->
                <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">

                <!-- A. Personal Details -->
                <section id="personal-details" class="form-section">
                    <h2 class="section-title">A. Personal Details</h2>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="full_name">Full Name <span class="required">*</span></label>
                            <input
                                type="text"
                                id="full_name"
                                name="full_name"
                                class="form-control<?php echo errorClass('full_name'); ?>"
                                value="<?php echo old('full_name'); ?>"
                                placeholder="e.g. Rahul Sharma"
                                maxlength="100"
                                required
                            >
                            <?php echo fieldError('full_name'); ?>
                            <span class="error-text js-error" data-for="full_name"></span>
                        </div>

                        <div class="form-group">
                            <label for="dob">Date of Birth <span class="required">*</span></label>
                            <input
                                type="date"
                                id="dob"
                                name="dob"
                                class="form-control<?php echo errorClass('dob'); ?>"
                                value="<?php echo old('dob'); ?>"
                                max="<?php echo e(date('Y-m-d')); ?>"
                                required
                            >
                            <?php echo fieldError('dob'); ?>
                            <span class="error-text js-error" data-for="dob"></span>
                        </div>

                        <div class="form-group">
                            <span class="field-label">Gender <span class="required">*</span></span>
                            <div class="inline-options<?php echo isset($errors['gender']) ? ' options-error' : ''; ?>" data-group="gender">
                                <?php foreach ($genderOptions as $gender): ?>
                                    <label class="option-item">
                                        <input
                                            type="radio"
                                            name="gender"
                                            value="<?php echo e($gender); ?>"
                                            <?php echo (isset($old['gender']) && $old['gender'] === $gender) ? 'checked' : ''; ?>
                                            required
                                        >
                                        <span><?php echo e($gender); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <?php echo fieldError('gender'); ?>
                            <span class="error-text js-error" data-for="gender"></span>
                        </div>

                        <div class="form-group">
                            <label for="nationality">Nationality <span class="required">*</span></label>
                            <input
                                type="text"
                                id="nationality"
                                name="nationality"
                                class="form-control<?php echo errorClass('nationality'); ?>"
                                value="<?php echo old('nationality', 'Indian'); ?>"
                                placeholder="e.g. Indian"
                                maxlength="60"
                                required
                            >
                            <?php echo fieldError('nationality'); ?>
                            <span class="error-text js-error" data-for="nationality"></span>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control<?php echo errorClass('email'); ?>"
                                value="<?php echo old('email'); ?>"
                                placeholder="e.g. student@example.com"
                                maxlength="120"
                                required
                            >
                            <?php echo fieldError('email'); ?>
                            <span class="error-text js-error" data-for="email"></span>
                        </div>

                        <div class="form-group">
                            <label for="mobile">Mobile Number <span class="required">*</span></label>
                            <input
                                type="tel"
                                id="mobile"
                                name="mobile"
                                class="form-control<?php echo errorClass('mobile'); ?>"
                                value="<?php echo old('mobile'); ?>"
                                placeholder="10-digit mobile number"
                                maxlength="15"
                                required
                            >
                            <?php echo fieldError('mobile'); ?>
                            <span class="error-text js-error" data-for="mobile"></span>
                        </div>

                        <div class="form-group full-width">
                            <label for="address">Residential Address <span class="required">*</span></label>
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                class="form-control<?php echo errorClass('address'); ?>"
                                placeholder="House No., Street, City, State, PIN Code"
                                maxlength="500"
                                required
                            ><?php echo old('address'); ?></textarea>
                            <?php echo fieldError('address'); ?>
                            <span class="error-text js-error" data-for="address"></span>
                        </div>
                    </div>
                </section>

                <!-- B. Educational Details -->
                <section id="educational-details" class="form-section">
                    <h2 class="section-title">B. Educational Details</h2>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="qualification">Highest Qualification <span class="required">*</span></label>
                            <select
                                id="qualification"
                                name="qualification"
                                class="form-control<?php echo errorClass('qualification'); ?>"
                                required
                            >
                                <option value="">-- Select Highest Qualification --</option>
                                <?php foreach ($qualificationOptions as $qual): ?>
                                    <option
                                        value="<?php echo e($qual); ?>"
                                        <?php echo (isset($old['qualification']) && $old['qualification'] === $qual) ? 'selected' : ''; ?>
                                    >
                                        <?php echo e($qual); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php echo fieldError('qualification'); ?>
                            <span class="error-text js-error" data-for="qualification"></span>
                        </div>

                        <div class="form-group">
                            <label for="college_name">College / School Name <span class="required">*</span></label>
                            <input
                                type="text"
                                id="college_name"
                                name="college_name"
                                class="form-control<?php echo errorClass('college_name'); ?>"
                                value="<?php echo old('college_name'); ?>"
                                placeholder="e.g. St. Joseph's College"
                                maxlength="150"
                                required
                            >
                            <?php echo fieldError('college_name'); ?>
                            <span class="error-text js-error" data-for="college_name"></span>
                        </div>

                        <div class="form-group">
                            <label for="university_board">University / Board <span class="required">*</span></label>
                            <input
                                type="text"
                                id="university_board"
                                name="university_board"
                                class="form-control<?php echo errorClass('university_board'); ?>"
                                value="<?php echo old('university_board'); ?>"
                                placeholder="e.g. VTU / CBSE / Bangalore University"
                                maxlength="150"
                                required
                            >
                            <?php echo fieldError('university_board'); ?>
                            <span class="error-text js-error" data-for="university_board"></span>
                        </div>

                        <div class="form-group">
                            <label for="year_of_passing">Year of Passing <span class="required">*</span></label>
                            <input
                                type="number"
                                id="year_of_passing"
                                name="year_of_passing"
                                class="form-control<?php echo errorClass('year_of_passing'); ?>"
                                value="<?php echo old('year_of_passing'); ?>"
                                placeholder="e.g. <?php echo date('Y'); ?>"
                                min="1950"
                                max="<?php echo $maxPassingYear; ?>"
                                required
                            >
                            <?php echo fieldError('year_of_passing'); ?>
                            <span class="error-text js-error" data-for="year_of_passing"></span>
                        </div>

                        <div class="form-group full-width">
                            <label for="percentage_cgpa">Percentage / CGPA <span class="required">*</span></label>
                            <input
                                type="text"
                                id="percentage_cgpa"
                                name="percentage_cgpa"
                                class="form-control<?php echo errorClass('percentage_cgpa'); ?>"
                                value="<?php echo old('percentage_cgpa'); ?>"
                                placeholder="e.g. 85.5 or 8.6"
                                maxlength="10"
                                required
                            >
                            <small class="help-text">Enter percentage (0&ndash;100) or CGPA (0&ndash;10).</small>
                            <?php echo fieldError('percentage_cgpa'); ?>
                            <span class="error-text js-error" data-for="percentage_cgpa"></span>
                        </div>
                    </div>
                </section>

                <!-- C. Application Details -->
                <section id="application-details" class="form-section">
                    <h2 class="section-title">C. Application Details</h2>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="course">Course Applied For <span class="required">*</span></label>
                            <select
                                id="course"
                                name="course"
                                class="form-control<?php echo errorClass('course'); ?>"
                                required
                            >
                                <option value="">-- Select Course --</option>
                                <?php foreach ($courseOptions as $course): ?>
                                    <option
                                        value="<?php echo e($course); ?>"
                                        <?php echo (isset($old['course']) && $old['course'] === $course) ? 'selected' : ''; ?>
                                    >
                                        <?php echo e($course); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php echo fieldError('course'); ?>
                            <span class="error-text js-error" data-for="course"></span>
                        </div>

                        <div class="form-group">
                            <label for="application_date">Application Date <span class="required">*</span></label>
                            <input
                                type="date"
                                id="application_date"
                                name="application_date"
                                class="form-control<?php echo errorClass('application_date'); ?>"
                                value="<?php echo old('application_date', $defaultAppDate); ?>"
                                required
                            >
                            <?php echo fieldError('application_date'); ?>
                            <span class="error-text js-error" data-for="application_date"></span>
                        </div>

                        <div class="form-group full-width">
                            <span class="field-label">Study Mode <span class="required">*</span></span>
                            <div class="inline-options<?php echo isset($errors['study_mode']) ? ' options-error' : ''; ?>" data-group="study_mode">
                                <?php foreach ($studyModeOptions as $mode): ?>
                                    <label class="option-item">
                                        <input
                                            type="radio"
                                            name="study_mode"
                                            value="<?php echo e($mode); ?>"
                                            <?php echo (isset($old['study_mode']) && $old['study_mode'] === $mode) ? 'checked' : ''; ?>
                                            required
                                        >
                                        <span><?php echo e($mode); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <?php echo fieldError('study_mode'); ?>
                            <span class="error-text js-error" data-for="study_mode"></span>
                        </div>
                    </div>
                </section>

                <!-- D. Additional Details -->
                <section id="additional-details" class="form-section">
                    <h2 class="section-title">D. Additional Details</h2>

                    <div class="form-grid">
                        <div class="form-group full-width">
                            <span class="field-label">Languages Known <span class="required">*</span></span>
                            <div class="inline-options<?php echo isset($errors['languages']) ? ' options-error' : ''; ?>" data-group="languages">
                                <?php foreach ($languageOptions as $lang): ?>
                                    <label class="option-item">
                                        <input
                                            type="checkbox"
                                            name="languages[]"
                                            value="<?php echo e($lang); ?>"
                                            <?php echo isLanguageChecked($lang) ? 'checked' : ''; ?>
                                        >
                                        <span><?php echo e($lang); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <?php echo fieldError('languages'); ?>
                            <span class="error-text js-error" data-for="languages"></span>
                        </div>

                        <div class="form-group full-width">
                            <label for="other_language">Other Language (Optional)</label>
                            <input
                                type="text"
                                id="other_language"
                                name="other_language"
                                class="form-control<?php echo errorClass('other_language'); ?>"
                                value="<?php echo old('other_language'); ?>"
                                placeholder="e.g. Marathi, French"
                                maxlength="80"
                            >
                            <?php echo fieldError('other_language'); ?>
                        </div>

                        <div class="form-group">
                            <label for="hobbies">Hobbies (Optional)</label>
                            <textarea
                                id="hobbies"
                                name="hobbies"
                                rows="3"
                                class="form-control<?php echo errorClass('hobbies'); ?>"
                                placeholder="e.g. Reading, Coding, Sports, Music"
                                maxlength="300"
                            ><?php echo old('hobbies'); ?></textarea>
                            <?php echo fieldError('hobbies'); ?>
                        </div>

                        <div class="form-group">
                            <label for="interests">Personal Interests (Optional)</label>
                            <textarea
                                id="interests"
                                name="interests"
                                rows="3"
                                class="form-control<?php echo errorClass('interests'); ?>"
                                placeholder="e.g. Web Development, AI, Volunteering, Photography"
                                maxlength="300"
                            ><?php echo old('interests'); ?></textarea>
                            <?php echo fieldError('interests'); ?>
                        </div>
                    </div>
                </section>

                <!-- Submit and Reset Buttons -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Submit Application</button>
                    <button type="reset" class="btn btn-secondary">Reset Form</button>
                </div>
            </form>
        </div>
    </main>

    <footer class="page-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Online Application Form &mdash; HTML, CSS, JavaScript, jQuery &amp; PHP</p>
        </div>
    </footer>

    <!-- Load jQuery from official CDN (note: PHP validation still works if offline) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
