<?php
declare(strict_types=1);
session_start();
date_default_timezone_set('Asia/Kolkata');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php', true, 303);
    exit;
}

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function clean(string $key): string
{
    return trim((string) ($_POST[$key] ?? ''));
}

$fields = [
    'full_name' => clean('full_name'),
    'date_of_birth' => clean('date_of_birth'),
    'gender' => clean('gender'),
    'email' => clean('email'),
    'mobile' => clean('mobile'),
    'address' => clean('address'),
    'city' => clean('city'),
    'state' => clean('state'),
    'pincode' => clean('pincode'),
    'usn' => clean('usn'),
    'college' => clean('college'),
    'course' => clean('course'),
    'semester' => clean('semester'),
    'qualification' => clean('qualification'),
    'score_type' => clean('score_type'),
    'score_value' => clean('score_value'),
    'reason' => clean('reason'),
];

$errors = [];
$requiredLabels = [
    'full_name' => 'Full name',
    'date_of_birth' => 'Date of birth',
    'gender' => 'Gender',
    'email' => 'Email address',
    'mobile' => 'Mobile number',
    'address' => 'Address',
    'city' => 'City',
    'state' => 'State / Union Territory',
    'pincode' => 'PIN code',
    'usn' => 'USN / Registration number',
    'college' => 'College name',
    'course' => 'Course / Department',
    'semester' => 'Current semester',
    'qualification' => 'Previous qualification',
    'score_type' => 'Score format',
    'score_value' => 'Percentage / CGPA',
    'reason' => 'Reason for applying',
];

foreach ($requiredLabels as $key => $label) {
    if ($fields[$key] === '') {
        $errors[$key] = $label . ' is required.';
    }
}

if ($fields['full_name'] !== '' && (strlen($fields['full_name']) < 2 || strlen($fields['full_name']) > 90)) {
    $errors['full_name'] = 'Full name must be between 2 and 90 characters.';
}

if ($fields['date_of_birth'] !== '') {
    $dob = DateTimeImmutable::createFromFormat('!Y-m-d', $fields['date_of_birth']);
    $dobErrors = DateTimeImmutable::getLastErrors();
    $dobValid = $dob !== false
        && ($dobErrors === false || ($dobErrors['warning_count'] === 0 && $dobErrors['error_count'] === 0))
        && $dob->format('Y-m-d') === $fields['date_of_birth'];
    if (!$dobValid || ($dobValid && $dob > new DateTimeImmutable('today'))) {
        $errors['date_of_birth'] = 'Enter a valid date of birth that is not in the future.';
    }
}

if ($fields['gender'] !== '' && !in_array($fields['gender'], ['Male', 'Female', 'Other'], true)) {
    $errors['gender'] = 'Select a valid gender option.';
}

if ($fields['email'] !== '' && (!filter_var($fields['email'], FILTER_VALIDATE_EMAIL) || strlen($fields['email']) > 150)) {
    $errors['email'] = 'Enter a valid email address (maximum 150 characters).';
}

if ($fields['mobile'] !== '' && !preg_match('/^[0-9]{10}$/', $fields['mobile'])) {
    $errors['mobile'] = 'Mobile number must contain exactly 10 digits.';
}

if ($fields['address'] !== '' && strlen($fields['address']) > 250) {
    $errors['address'] = 'Address must be 250 characters or fewer.';
}
if ($fields['city'] !== '' && strlen($fields['city']) > 80) {
    $errors['city'] = 'City must be 80 characters or fewer.';
}

$states = [
    'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh',
    'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka',
    'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram',
    'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu',
    'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal',
    'Andaman and Nicobar Islands', 'Chandigarh', 'Dadra and Nagar Haveli and Daman and Diu',
    'Delhi', 'Jammu and Kashmir', 'Ladakh', 'Lakshadweep', 'Puducherry'
];
if ($fields['state'] !== '' && !in_array($fields['state'], $states, true)) {
    $errors['state'] = 'Select a valid state or Union Territory.';
}
if ($fields['pincode'] !== '' && !preg_match('/^[0-9]{6}$/', $fields['pincode'])) {
    $errors['pincode'] = 'PIN code must contain exactly 6 digits.';
}
if ($fields['usn'] !== '' && strlen($fields['usn']) > 30) {
    $errors['usn'] = 'USN / Registration number must be 30 characters or fewer.';
}
if ($fields['college'] !== '' && strlen($fields['college']) > 140) {
    $errors['college'] = 'College name must be 140 characters or fewer.';
}
if ($fields['course'] !== '' && strlen($fields['course']) > 120) {
    $errors['course'] = 'Course / Department must be 120 characters or fewer.';
}
if ($fields['semester'] !== '' && !in_array($fields['semester'], ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10'], true)) {
    $errors['semester'] = 'Select a valid semester.';
}
if ($fields['qualification'] !== '' && strlen($fields['qualification']) > 100) {
    $errors['qualification'] = 'Previous qualification must be 100 characters or fewer.';
}
if ($fields['score_type'] !== '' && !in_array($fields['score_type'], ['percentage', 'cgpa'], true)) {
    $errors['score_type'] = 'Choose Percentage or CGPA.';
}
if ($fields['score_value'] !== '') {
    if (!is_numeric($fields['score_value'])) {
        $errors['score_value'] = 'Enter a numeric percentage or CGPA.';
    } else {
        $score = (float) $fields['score_value'];
        $maximum = $fields['score_type'] === 'cgpa' ? 10 : 100;
        if (!in_array($fields['score_type'], ['percentage', 'cgpa'], true) || $score < 0 || $score > $maximum) {
            $errors['score_value'] = $fields['score_type'] === 'cgpa'
                ? 'CGPA must be between 0 and 10.'
                : 'Percentage must be between 0 and 100.';
        }
    }
}
if ($fields['reason'] !== '' && (strlen($fields['reason']) < 10 || strlen($fields['reason']) > 1000)) {
    $errors['reason'] = 'Reason for applying must be between 10 and 1,000 characters.';
}

// The optional photograph is validated and held in memory for this response only.
$photo = null;
if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $upload = $_FILES['profile_photo'];
    if ($upload['error'] !== UPLOAD_ERR_OK) {
        $errors['profile_photo'] = 'The photograph could not be uploaded. Please try again.';
    } elseif ($upload['size'] > 2 * 1024 * 1024) {
        $errors['profile_photo'] = 'Photograph must be 2 MB or smaller.';
    } elseif (!is_uploaded_file($upload['tmp_name'])) {
        $errors['profile_photo'] = 'The uploaded photograph is not valid.';
    } else {
        // getimagesize() reads the image header and detects its real MIME type.
        // Unlike finfo, it does not depend on PHP's optional Fileinfo extension,
        // so photograph uploads also work with a basic Windows PHP installation.
        $imageInfo = @getimagesize($upload['tmp_name']);
        $mime = is_array($imageInfo) ? (string) ($imageInfo['mime'] ?? '') : '';
        $allowedMimes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if ($imageInfo === false || !isset($allowedMimes[$mime])) {
            $errors['profile_photo'] = 'Upload a valid JPG, PNG or WEBP image.';
        } else {
            $imageBytes = file_get_contents($upload['tmp_name']);
            if ($imageBytes === false) {
                $errors['profile_photo'] = 'The photograph could not be read. Please try again.';
            } else {
                $photo = [
                    'mime' => $mime,
                    'data' => base64_encode($imageBytes),
                    'name' => basename((string) $upload['name']),
                ];
            }
        }
    }
}

if (!empty($errors)) {
    $_SESSION['old'] = $fields;
    $_SESSION['errors'] = $errors;
    header('Location: index.php', true, 303);
    exit;
}

$scoreLabel = $fields['score_type'] === 'cgpa'
    ? $fields['score_value'] . ' / 10 CGPA'
    : $fields['score_value'] . '%';
$semesterLabel = $fields['semester'] . ' Semester';
$dobLabel = (new DateTimeImmutable($fields['date_of_birth']))->format('d F Y');

$sections = [
    'Personal information' => [
        'Full name' => $fields['full_name'],
        'Date of birth' => $dobLabel,
        'Gender' => $fields['gender'],
        'Email address' => $fields['email'],
        'Mobile number' => '+91 ' . $fields['mobile'],
        'Address' => $fields['address'],
        'City' => $fields['city'],
        'State / Union Territory' => $fields['state'],
        'PIN code' => $fields['pincode'],
    ],
    'Academic information' => [
        'USN / Registration number' => $fields['usn'],
        'College name' => $fields['college'],
        'Course / Department' => $fields['course'],
        'Current semester' => $semesterLabel,
        'Previous qualification' => $fields['qualification'],
        'Percentage / CGPA' => $scoreLabel,
    ],
    'Additional information' => [
        'Reason for applying' => $fields['reason'],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e6f1e5">
    <meta name="robots" content="noindex, nofollow">
    <title>Application Submitted · CampusDesk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body class="confirmation-body">
    <div class="site-shell">
        <header class="topbar">
            <a class="brand" href="index.php" aria-label="CampusDesk home">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M3 9.2 12 4l9 5.2-9 5.1L3 9.2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M6.5 11.3v4.1c0 1.2 2.5 3 5.5 3s5.5-1.8 5.5-3v-4.1M21 9.4v5.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>
                <span><strong>Campus<span>Desk</span></strong><small>STUDENT SERVICES</small></span>
            </a>
            <div class="topbar-note"><span class="status-dot"></span> Submission complete</div>
        </header>

        <main class="confirmation-main">
            <section class="success-banner">
                <div class="success-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="m5 12.5 4.2 4.2L19.5 6.8" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg></div>
                <p class="eyebrow">APPLICATION RECEIVED</p>
                <h1>Submitted <span>successfully.</span></h1>
                <p>Your information passed the server-side checks. Review the details below or print a copy for your records.</p>
                <div class="submission-tag"><span class="status-dot"></span> Form processed successfully</div>
            </section>

            <section class="confirmation-card">
                <div class="confirmation-card-head">
                    <div><p class="eyebrow">SUBMISSION SUMMARY</p><h2>Application details</h2></div>
                    <div class="summary-monogram"><?= h(strtoupper(substr($fields['full_name'], 0, 1))) ?></div>
                </div>
                <?php if ($photo !== null): ?>
                    <div class="confirmed-photo-wrap">
                        <img class="confirmed-photo" src="data:<?= h($photo['mime']) ?>;base64,<?= h($photo['data']) ?>" alt="Uploaded profile photograph">
                        <span><strong><?= h($photo['name']) ?></strong><small>Uploaded photograph · preview only</small></span>
                    </div>
                <?php endif; ?>

                <?php foreach ($sections as $sectionTitle => $items): ?>
                    <div class="detail-section">
                        <h3><?= h($sectionTitle) ?></h3>
                        <dl class="detail-grid">
                            <?php foreach ($items as $label => $value): ?>
                                <div class="detail-item <?= $label === 'Reason for applying' || $label === 'Address' ? 'detail-wide' : '' ?>">
                                    <dt><?= h($label) ?></dt>
                                    <dd><?= nl2br(h($value)) ?></dd>
                                </div>
                            <?php endforeach; ?>
                        </dl>
                    </div>
                <?php endforeach; ?>

                <div class="confirmation-actions">
                    <a class="btn btn-reset" href="index.php"><span aria-hidden="true">←</span> Back to form</a>
                    <button class="btn btn-primary" type="button" id="printButton"><span>Print confirmation</span><span class="btn-arrow" aria-hidden="true">⎙</span></button>
                </div>
            </section>

            <section class="privacy-note confirmation-privacy">
                <span class="privacy-icon" aria-hidden="true">i</span>
                <p><strong>About this demo:</strong> The submitted details are shown in this response only. They are not written to a database or saved permanently on the server. The optional photograph is also processed in memory only.</p>
            </section>
        </main>

        <footer class="footer"><span>© <span id="currentYear"></span> CampusDesk · Student Registration Portal</span><span>Thank you for completing the application.</span></footer>
    </div>
</body>
</html>
