<?php
// Start the PHP session to read the validated application details saved by process.php.
session_start();

// Redirect back to the form if someone opens result.php directly without submitting.
if (empty($_SESSION['application']) || !is_array($_SESSION['application'])) {
    header('Location: index.php');
    exit;
}

$app = $_SESSION['application'];
$showSuccessBanner = !empty($_SESSION['submission_success']);
unset($_SESSION['submission_success']);

// Safely display submitted text using htmlspecialchars() to prevent XSS attacks.
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Convert YYYY-MM-DD dates into a readable format like "14 May 2004".
function formatDisplayDate($dateString) {
    $date = DateTime::createFromFormat('Y-m-d', $dateString);
    return $date ? $date->format('d M Y') : $dateString;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Result - Online Application Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container nav-content">
            <a href="index.php" class="nav-brand">StudentPortal</a>
            <ul class="nav-links">
                <li><a href="index.php?new=1">New Application</a></li>
                <li><a href="result.php" class="active">Application Result</a></li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <header class="page-header">
        <div class="container">
            <h1>Online Application Form</h1>
            <p class="subtitle">Submitted Application Summary</p>
        </div>
    </header>

    <!-- Main Result Card (jQuery applies a smooth fade-in effect on load) -->
    <main class="container main-content">
        <div class="form-card result-card">
            <?php if ($showSuccessBanner): ?>
                <div class="alert alert-success" role="status">
                    <strong>Application Submitted Successfully!</strong>
                    <p>Thank you, <?php echo e($app['full_name']); ?>. Your registration details have been verified and recorded.</p>
                </div>
            <?php else: ?>
                <div class="alert alert-info" role="status">
                    <strong>Application Submitted Successfully!</strong>
                    <p>Showing the summary of your most recent submitted application.</p>
                </div>
            <?php endif; ?>

            <div class="summary-meta">
                <div>
                    <span class="meta-label">Application ID:</span>
                    <strong class="meta-value"><?php echo e($app['application_id']); ?></strong>
                </div>
                <div>
                    <span class="meta-label">Submitted On:</span>
                    <strong class="meta-value"><?php echo e($app['submitted_at']); ?></strong>
                </div>
            </div>

            <!-- A. Personal Details -->
            <section class="summary-section">
                <h2 class="section-title">A. Personal Details</h2>
                <table class="details-table">
                    <tbody>
                        <tr>
                            <th>Applicant Name</th>
                            <td><?php echo e($app['full_name']); ?></td>
                        </tr>
                        <tr>
                            <th>Date of Birth</th>
                            <td><?php echo e(formatDisplayDate($app['dob'])); ?></td>
                        </tr>
                        <tr>
                            <th>Gender</th>
                            <td><?php echo e($app['gender']); ?></td>
                        </tr>
                        <tr>
                            <th>Nationality</th>
                            <td><?php echo e($app['nationality']); ?></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td><?php echo e($app['email']); ?></td>
                        </tr>
                        <tr>
                            <th>Mobile Number</th>
                            <td><?php echo e($app['mobile']); ?></td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td><?php echo nl2br(e($app['address'])); ?></td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <!-- B. Educational Details -->
            <section class="summary-section">
                <h2 class="section-title">B. Educational Details</h2>
                <table class="details-table">
                    <tbody>
                        <tr>
                            <th>Highest Qualification</th>
                            <td><?php echo e($app['qualification']); ?></td>
                        </tr>
                        <tr>
                            <th>College / School Name</th>
                            <td><?php echo e($app['college_name']); ?></td>
                        </tr>
                        <tr>
                            <th>University / Board</th>
                            <td><?php echo e($app['university_board']); ?></td>
                        </tr>
                        <tr>
                            <th>Year of Passing</th>
                            <td><?php echo e($app['year_of_passing']); ?></td>
                        </tr>
                        <tr>
                            <th>Percentage / CGPA</th>
                            <td><?php echo e($app['percentage_cgpa']); ?></td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <!-- C. Application Details -->
            <section class="summary-section">
                <h2 class="section-title">C. Application Details</h2>
                <table class="details-table">
                    <tbody>
                        <tr>
                            <th>Course Applied For</th>
                            <td><?php echo e($app['course']); ?></td>
                        </tr>
                        <tr>
                            <th>Application Date</th>
                            <td><?php echo e(formatDisplayDate($app['application_date'])); ?></td>
                        </tr>
                        <tr>
                            <th>Study Mode</th>
                            <td><?php echo e($app['study_mode']); ?></td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <!-- D. Additional Details -->
            <section class="summary-section">
                <h2 class="section-title">D. Additional Details</h2>
                <table class="details-table">
                    <tbody>
                        <tr>
                            <th>Languages Known</th>
                            <td><?php echo e($app['languages']); ?></td>
                        </tr>
                        <tr>
                            <th>Hobbies</th>
                            <td><?php echo nl2br(e($app['hobbies'])); ?></td>
                        </tr>
                        <tr>
                            <th>Personal Interests</th>
                            <td><?php echo nl2br(e($app['interests'])); ?></td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <div class="form-actions">
                <a href="index.php?new=1" class="btn btn-primary">Submit Another Application</a>
            </div>
        </div>
    </main>

    <footer class="page-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Online Application Form &mdash; HTML, CSS, JavaScript, jQuery &amp; PHP</p>
        </div>
    </footer>

    <!-- Load jQuery for the fade-in effect on result.php -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
