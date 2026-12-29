<?php
// Start a PHP session to verify the CSRF token and share validation results
// between index.php, process.php, and result.php (no database required).
session_start();

// Allow only POST form submissions. Redirect direct browser visits back to index.php.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Check CSRF token to make sure the request came from our form.
$submittedToken = $_POST['csrf_token'] ?? '';
$sessionToken   = $_SESSION['csrf_token'] ?? '';
if ($sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
    $_SESSION['errors'] = ['form' => 'Invalid or expired form session. Please submit the form again.'];
    header('Location: index.php');
    exit;
}

// Helper function to remove surrounding whitespace and null bytes from input.
function cleanInput($value) {
    return trim(str_replace("\0", '', (string)$value));
}

// Helper function to strictly validate a date in YYYY-MM-DD format.
function isValidDate($dateString) {
    $date = DateTime::createFromFormat('Y-m-d', $dateString);
    return $date !== false && $date->format('Y-m-d') === $dateString;
}

// Server-side allowed lists (prevents tampered radio/dropdown/checkbox values).
$allowedGenders = ['Male', 'Female', 'Other'];

$allowedQualifications = [
    '10th / SSLC',
    '12th / PUC / HSC',
    'Diploma',
    'Undergraduate (UG)',
    'Postgraduate (PG)',
    'Other'
];

$allowedCourses = [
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

$allowedStudyModes = ['Regular', 'Distance'];

$allowedLanguages = ['English', 'Hindi', 'Kannada', 'Tamil', 'Telugu', 'Malayalam'];

// Read all submitted form values from $_POST.
$fullName        = cleanInput($_POST['full_name'] ?? '');
$dob             = cleanInput($_POST['dob'] ?? '');
$gender          = cleanInput($_POST['gender'] ?? '');
$nationality     = cleanInput($_POST['nationality'] ?? '');
$email           = cleanInput($_POST['email'] ?? '');
$mobileRaw       = cleanInput($_POST['mobile'] ?? '');
$address         = cleanInput($_POST['address'] ?? '');

$qualification   = cleanInput($_POST['qualification'] ?? '');
$collegeName     = cleanInput($_POST['college_name'] ?? '');
$universityBoard = cleanInput($_POST['university_board'] ?? '');
$yearOfPassing   = cleanInput($_POST['year_of_passing'] ?? '');
$percentageCgpa  = cleanInput($_POST['percentage_cgpa'] ?? '');

$course          = cleanInput($_POST['course'] ?? '');
$applicationDate = cleanInput($_POST['application_date'] ?? '');
$studyMode       = cleanInput($_POST['study_mode'] ?? '');

$rawLanguages    = $_POST['languages'] ?? [];
$selectedLangs   = is_array($rawLanguages) ? array_map('cleanInput', $rawLanguages) : [];
$otherLanguage   = cleanInput($_POST['other_language'] ?? '');
$hobbies         = cleanInput($_POST['hobbies'] ?? '');
$interests       = cleanInput($_POST['interests'] ?? '');

// Strip spaces and hyphens from the mobile number before checking digits.
$mobileDigits = preg_replace('/[\s\-]+/', '', $mobileRaw);

// Keep entered values so the user does not have to retype everything on error.
$old = [
    'full_name'        => $fullName,
    'dob'              => $dob,
    'gender'           => $gender,
    'nationality'      => $nationality,
    'email'            => $email,
    'mobile'           => $mobileRaw,
    'address'          => $address,
    'qualification'    => $qualification,
    'college_name'     => $collegeName,
    'university_board' => $universityBoard,
    'year_of_passing'  => $yearOfPassing,
    'percentage_cgpa'  => $percentageCgpa,
    'course'           => $course,
    'application_date' => $applicationDate,
    'study_mode'       => $studyMode,
    'languages'        => $selectedLangs,
    'other_language'   => $otherLanguage,
    'hobbies'          => $hobbies,
    'interests'        => $interests
];

// Collect all validation errors here.
$errors = [];

// ---------------------------------------------------------
// A. Validate Personal Details
// ---------------------------------------------------------
if ($fullName === '') {
    $errors['full_name'] = 'Full Name is required.';
} elseif (strlen($fullName) < 2 || strlen($fullName) > 100) {
    $errors['full_name'] = 'Full Name must be between 2 and 100 characters.';
} elseif (!preg_match("/^[a-zA-Z\s.'-]+$/", $fullName)) {
    $errors['full_name'] = 'Full Name may contain only letters, spaces, dots, apostrophes, and hyphens.';
}

if ($dob === '') {
    $errors['dob'] = 'Date of Birth is required.';
} elseif (!isValidDate($dob)) {
    $errors['dob'] = 'Please enter a valid Date of Birth.';
} else {
    $dobDate = new DateTime($dob);
    $today   = new DateTime('today');
    if ($dobDate > $today) {
        $errors['dob'] = 'Date of Birth cannot be in the future.';
    } elseif ((int)$dobDate->format('Y') < 1900) {
        $errors['dob'] = 'Please enter a valid Date of Birth.';
    }
}

if ($gender === '' || !in_array($gender, $allowedGenders, true)) {
    $errors['gender'] = 'Please select a valid Gender (Male, Female, or Other).';
}

if ($nationality === '') {
    $errors['nationality'] = 'Nationality is required.';
} elseif (strlen($nationality) < 2 || strlen($nationality) > 60) {
    $errors['nationality'] = 'Nationality must be between 2 and 60 characters.';
} elseif (!preg_match("/^[a-zA-Z\s-]+$/", $nationality)) {
    $errors['nationality'] = 'Nationality may contain only letters and spaces.';
}

if ($email === '') {
    $errors['email'] = 'Email Address is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid Email Address (e.g. student@example.com).';
} elseif (strlen($email) > 120) {
    $errors['email'] = 'Email Address must not exceed 120 characters.';
}

if ($mobileRaw === '') {
    $errors['mobile'] = 'Mobile Number is required.';
} elseif (!preg_match('/^[0-9]{10}$/', $mobileDigits)) {
    $errors['mobile'] = 'Please enter a valid 10-digit Mobile Number.';
}

if ($address === '') {
    $errors['address'] = 'Residential Address is required.';
} elseif (strlen($address) < 5 || strlen($address) > 500) {
    $errors['address'] = 'Residential Address must be between 5 and 500 characters.';
}

// ---------------------------------------------------------
// B. Validate Educational Details
// ---------------------------------------------------------
if ($qualification === '' || !in_array($qualification, $allowedQualifications, true)) {
    $errors['qualification'] = 'Please select a valid Highest Qualification.';
}

if ($collegeName === '') {
    $errors['college_name'] = 'College / School Name is required.';
} elseif (strlen($collegeName) < 2 || strlen($collegeName) > 150) {
    $errors['college_name'] = 'College / School Name must be between 2 and 150 characters.';
}

if ($universityBoard === '') {
    $errors['university_board'] = 'University / Board is required.';
} elseif (strlen($universityBoard) < 2 || strlen($universityBoard) > 150) {
    $errors['university_board'] = 'University / Board must be between 2 and 150 characters.';
}

$maxYear = (int)date('Y') + 1;
if ($yearOfPassing === '') {
    $errors['year_of_passing'] = 'Year of Passing is required.';
} elseif (!ctype_digit($yearOfPassing) || (int)$yearOfPassing < 1950 || (int)$yearOfPassing > $maxYear) {
    $errors['year_of_passing'] = 'Year of Passing must be a 4-digit year between 1950 and ' . $maxYear . '.';
}

$scoreValue = rtrim($percentageCgpa, ' %');
if ($percentageCgpa === '') {
    $errors['percentage_cgpa'] = 'Percentage / CGPA is required.';
} elseif (!is_numeric($scoreValue) || (float)$scoreValue < 0 || (float)$scoreValue > 100) {
    $errors['percentage_cgpa'] = 'Percentage / CGPA must be a number between 0 and 100.';
}

// ---------------------------------------------------------
// C. Validate Application Details
// ---------------------------------------------------------
if ($course === '' || !in_array($course, $allowedCourses, true)) {
    $errors['course'] = 'Please select a valid Course Applied For.';
}

if ($applicationDate === '') {
    $errors['application_date'] = 'Application Date is required.';
} elseif (!isValidDate($applicationDate)) {
    $errors['application_date'] = 'Please enter a valid Application Date.';
}

if ($studyMode === '' || !in_array($studyMode, $allowedStudyModes, true)) {
    $errors['study_mode'] = 'Please select a valid Study Mode (Regular or Distance).';
}

// ---------------------------------------------------------
// D. Validate Additional Details
// ---------------------------------------------------------
$validSelectedLangs = [];
foreach ($selectedLangs as $lang) {
    if (in_array($lang, $allowedLanguages, true)) {
        $validSelectedLangs[] = $lang;
    }
}

if ($otherLanguage !== '' && strlen($otherLanguage) > 80) {
    $errors['other_language'] = 'Other Language must not exceed 80 characters.';
}

$finalLanguages = $validSelectedLangs;
if ($otherLanguage !== '') {
    $finalLanguages[] = $otherLanguage;
}

if (empty($finalLanguages)) {
    $errors['languages'] = 'Please select at least one Language Known (or enter Other Language).';
}

if ($hobbies !== '' && strlen($hobbies) > 300) {
    $errors['hobbies'] = 'Hobbies must not exceed 300 characters.';
}

if ($interests !== '' && strlen($interests) > 300) {
    $errors['interests'] = 'Personal Interests must not exceed 300 characters.';
}

// ---------------------------------------------------------
// If Validation Failed, Redirect Back to index.php
// ---------------------------------------------------------
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = $old;
    header('Location: index.php');
    exit;
}

// ---------------------------------------------------------
// If Valid, Save Details in Session & Redirect to result.php
// ---------------------------------------------------------
$applicationId = 'APP-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

$_SESSION['application'] = [
    'application_id'   => $applicationId,
    'submitted_at'     => date('d M Y, h:i A'),
    'full_name'        => $fullName,
    'dob'              => $dob,
    'gender'           => $gender,
    'nationality'      => $nationality,
    'email'            => $email,
    'mobile'           => $mobileDigits,
    'address'          => $address,
    'qualification'    => $qualification,
    'college_name'     => $collegeName,
    'university_board' => $universityBoard,
    'year_of_passing'  => $yearOfPassing,
    'percentage_cgpa'  => $percentageCgpa,
    'course'           => $course,
    'application_date' => $applicationDate,
    'study_mode'       => $studyMode,
    'languages'        => implode(', ', $finalLanguages),
    'hobbies'          => $hobbies !== '' ? $hobbies : 'Not provided',
    'interests'        => $interests !== '' ? $interests : 'Not provided'
];

$_SESSION['submission_success'] = true;

// Regenerate CSRF token after successful submission.
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// Post/Redirect/Get pattern prevents duplicate form submission when refreshing result.php.
header('Location: result.php');
exit;
?>
