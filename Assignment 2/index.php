<?php
session_start();

date_default_timezone_set('Asia/Kolkata');

$old = $_SESSION['old'] ?? [];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['old'], $_SESSION['errors']);

function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function oldValue(string $key): string
{
    global $old;
    return h($old[$key] ?? '');
}

function oldSelected(string $key, string $value): string
{
    global $old;
    return (($old[$key] ?? '') === $value) ? 'selected' : '';
}

function fieldError(string $key): void
{
    global $errors;
    if (isset($errors[$key])) {
        echo '<small class="field-error" id="error-' . h($key) . '" role="alert">' . h($errors[$key]) . '</small>';
    } else {
        echo '<small class="field-error" id="error-' . h($key) . '" role="alert"></small>';
    }
}

$today = date('Y-m-d');
$states = [
    'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh',
    'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka',
    'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram',
    'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim', 'Tamil Nadu',
    'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand', 'West Bengal',
    'Andaman and Nicobar Islands', 'Chandigarh', 'Dadra and Nagar Haveli and Daman and Diu',
    'Delhi', 'Jammu and Kashmir', 'Ladakh', 'Lakshadweep', 'Puducherry'
];
$semesters = range(1, 10);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#e6f1e5">
    <meta name="description" content="Student Registration Portal - submit your personal and academic information securely.">
    <title>Student Registration Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>
    <div class="site-shell">
        <header class="topbar">
            <a class="brand" href="index.php" aria-label="Student Registration Portal home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M3 9.2 12 4l9 5.2-9 5.1L3 9.2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M6.5 11.3v4.1c0 1.2 2.5 3 5.5 3s5.5-1.8 5.5-3v-4.1M21 9.4v5.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </span>
                <span><strong>Campus<span>Desk</span></strong><small>STUDENT SERVICES</small></span>
            </a>
            <div class="topbar-note"><span class="status-dot"></span> Online registration <span class="topbar-divider">/</span> Academic intake</div>
        </header>

        <main>
            <section class="intro-grid">
                <div class="intro-copy">
                    <p class="eyebrow"><span class="eyebrow-line"></span> STUDENT APPLICATION · 2026–27</p>
                    <h1>Your next chapter<br><span>starts here.</span></h1>
                    <p class="intro-text">Complete the form below with your personal and academic details. Review your information before submitting your application.</p>
                    <div class="intro-points">
                        <span><b>01</b> Personal details</span>
                        <span><b>02</b> Academic background</span>
                        <span><b>03</b> Application details</span>
                    </div>
                </div>
                <aside class="intro-card" aria-label="Registration guidance">
                    <div class="intro-card-orb orb-one"></div>
                    <div class="intro-card-orb orb-two"></div>
                    <div class="intro-card-content">
                        <span class="card-kicker">APPLICATION CHECKLIST</span>
                        <div class="checklist-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M7 3.8h7l4 4V20a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 6 20V5.3A1.5 1.5 0 0 1 7.5 3.8Z" stroke="currentColor" stroke-width="1.6"/><path d="M14 4v4h4M9 13h6M9 16.5h6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </div>
                        <h2>Before you begin</h2>
                        <p>Keep these details handy to make your application quick and accurate.</p>
                        <ul>
                            <li><span class="mini-check">✓</span> Personal and contact information</li>
                            <li><span class="mini-check">✓</span> College and academic details</li>
                            <li><span class="mini-check">✓</span> Photograph (optional, JPG/PNG/WEBP)</li>
                        </ul>
                        <div class="card-foot"><span class="card-foot-line"></span><span>Usually takes 3–5 minutes</span></div>
                    </div>
                </aside>
            </section>

            <section class="form-heading">
                <div>
                    <p class="eyebrow">APPLICATION FORM</p>
                    <h2>Student registration</h2>
                    <p class="form-subtitle">Fields marked with <span class="required-star">*</span> are mandatory.</p>
                </div>
                <div class="secure-note"><span class="secure-lock" aria-hidden="true">⌑</span><span>Information is processed<br><strong>for this submission only</strong></span></div>
            </section>

            <?php if (!empty($errors)): ?>
                <div class="server-alert" role="alert">
                    <span class="alert-symbol">!</span>
                    <div><strong>Please review the highlighted fields.</strong><p>Some information needs attention before the form can be submitted. Your text entries have been kept where possible.</p></div>
                </div>
            <?php endif; ?>

            <form id="registrationForm" class="registration-form" action="process.php" method="POST" enctype="multipart/form-data" novalidate>
                <section class="form-section" aria-labelledby="personal-heading">
                    <div class="section-heading">
                        <span class="section-icon sage-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M20 20a8 8 0 0 0-16 0M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        </span>
                        <div><h3 id="personal-heading">Personal information</h3><p>Tell us a little about yourself.</p></div>
                        <span class="section-number">01</span>
                    </div>
                    <div class="form-grid">
                        <div class="field span-2">
                            <label for="full_name">Full name <span class="required-star">*</span></label>
                            <input class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>" type="text" id="full_name" name="full_name" placeholder="Enter your full name" value="<?= oldValue('full_name') ?>" autocomplete="name" maxlength="90" required aria-describedby="error-full_name">
                            <?php fieldError('full_name'); ?>
                        </div>
                        <div class="field">
                            <label for="date_of_birth">Date of birth <span class="required-star">*</span></label>
                            <input class="form-control <?= isset($errors['date_of_birth']) ? 'is-invalid' : '' ?>" type="date" id="date_of_birth" name="date_of_birth" max="<?= h($today) ?>" value="<?= oldValue('date_of_birth') ?>" required aria-describedby="error-date_of_birth">
                            <?php fieldError('date_of_birth'); ?>
                        </div>
                        <div class="field">
                            <label for="gender">Gender <span class="required-star">*</span></label>
                            <select class="form-control <?= isset($errors['gender']) ? 'is-invalid' : '' ?>" id="gender" name="gender" required aria-describedby="error-gender">
                                <option value="">Select gender</option>
                                <option value="Male" <?= oldSelected('gender', 'Male') ?>>Male</option>
                                <option value="Female" <?= oldSelected('gender', 'Female') ?>>Female</option>
                                <option value="Other" <?= oldSelected('gender', 'Other') ?>>Other</option>
                            </select>
                            <?php fieldError('gender'); ?>
                        </div>
                        <div class="field">
                            <label for="email">Email address <span class="required-star">*</span></label>
                            <input class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" type="email" id="email" name="email" placeholder="you@example.com" value="<?= oldValue('email') ?>" autocomplete="email" maxlength="150" required aria-describedby="error-email">
                            <?php fieldError('email'); ?>
                        </div>
                        <div class="field">
                            <label for="mobile">Mobile number <span class="required-star">*</span></label>
                            <div class="input-with-prefix"><span>+91</span><input class="form-control <?= isset($errors['mobile']) ? 'is-invalid' : '' ?>" type="tel" id="mobile" name="mobile" placeholder="10-digit mobile number" value="<?= oldValue('mobile') ?>" inputmode="numeric" maxlength="10" pattern="[0-9]{10}" autocomplete="tel-national" required aria-describedby="error-mobile"></div>
                            <?php fieldError('mobile'); ?>
                        </div>
                        <div class="field span-2">
                            <label for="address">Address <span class="required-star">*</span></label>
                            <textarea class="form-control textarea-control <?= isset($errors['address']) ? 'is-invalid' : '' ?>" id="address" name="address" rows="2" placeholder="House / street / area" maxlength="250" required aria-describedby="error-address"><?= oldValue('address') ?></textarea>
                            <?php fieldError('address'); ?>
                        </div>
                        <div class="field">
                            <label for="city">City <span class="required-star">*</span></label>
                            <input class="form-control <?= isset($errors['city']) ? 'is-invalid' : '' ?>" type="text" id="city" name="city" placeholder="Your city" value="<?= oldValue('city') ?>" maxlength="80" required aria-describedby="error-city">
                            <?php fieldError('city'); ?>
                        </div>
                        <div class="field">
                            <label for="state">State / Union Territory <span class="required-star">*</span></label>
                            <select class="form-control <?= isset($errors['state']) ? 'is-invalid' : '' ?>" id="state" name="state" required aria-describedby="error-state">
                                <option value="">Select state / UT</option>
                                <?php foreach ($states as $state): ?>
                                    <option value="<?= h($state) ?>" <?= oldSelected('state', $state) ?>><?= h($state) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php fieldError('state'); ?>
                        </div>
                        <div class="field">
                            <label for="pincode">PIN code <span class="required-star">*</span></label>
                            <input class="form-control <?= isset($errors['pincode']) ? 'is-invalid' : '' ?>" type="text" id="pincode" name="pincode" placeholder="6-digit PIN code" value="<?= oldValue('pincode') ?>" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" required aria-describedby="error-pincode">
                            <?php fieldError('pincode'); ?>
                        </div>
                    </div>
                </section>

                <section class="form-section" aria-labelledby="academic-heading">
                    <div class="section-heading">
                        <span class="section-icon teal-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M3 9.2 12 4l9 5.2-9 5.1L3 9.2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M6.5 11.3v4.1c0 1.2 2.5 3 5.5 3s5.5-1.8 5.5-3v-4.1M21 9.4v5.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        </span>
                        <div><h3 id="academic-heading">Academic information</h3><p>Share your current education details.</p></div>
                        <span class="section-number">02</span>
                    </div>
                    <div class="form-grid">
                        <div class="field">
                            <label for="usn">USN / Registration number <span class="required-star">*</span></label>
                            <input class="form-control <?= isset($errors['usn']) ? 'is-invalid' : '' ?>" type="text" id="usn" name="usn" placeholder="e.g. 1XX24CS000" value="<?= oldValue('usn') ?>" maxlength="30" required aria-describedby="error-usn">
                            <?php fieldError('usn'); ?>
                        </div>
                        <div class="field">
                            <label for="college">College name <span class="required-star">*</span></label>
                            <input class="form-control <?= isset($errors['college']) ? 'is-invalid' : '' ?>" type="text" id="college" name="college" placeholder="Enter your college name" value="<?= oldValue('college') ?>" maxlength="140" required aria-describedby="error-college">
                            <?php fieldError('college'); ?>
                        </div>
                        <div class="field span-2">
                            <label for="course">Course / Department <span class="required-star">*</span></label>
                            <input class="form-control <?= isset($errors['course']) ? 'is-invalid' : '' ?>" type="text" id="course" name="course" placeholder="e.g. B.E. Computer Science and Engineering" value="<?= oldValue('course') ?>" maxlength="120" required aria-describedby="error-course">
                            <?php fieldError('course'); ?>
                        </div>
                        <div class="field">
                            <label for="semester">Current semester <span class="required-star">*</span></label>
                            <select class="form-control <?= isset($errors['semester']) ? 'is-invalid' : '' ?>" id="semester" name="semester" required aria-describedby="error-semester">
                                <option value="">Select semester</option>
                                <?php foreach ($semesters as $semester): ?>
                                    <option value="<?= $semester ?>" <?= oldSelected('semester', (string) $semester) ?>><?= $semester ?><?= $semester === 1 ? 'st' : ($semester === 2 ? 'nd' : ($semester === 3 ? 'rd' : 'th')) ?> Semester</option>
                                <?php endforeach; ?>
                            </select>
                            <?php fieldError('semester'); ?>
                        </div>
                        <div class="field">
                            <label for="qualification">Previous qualification <span class="required-star">*</span></label>
                            <input class="form-control <?= isset($errors['qualification']) ? 'is-invalid' : '' ?>" type="text" id="qualification" name="qualification" placeholder="e.g. 12th / PUC / Diploma" value="<?= oldValue('qualification') ?>" maxlength="100" required aria-describedby="error-qualification">
                            <?php fieldError('qualification'); ?>
                        </div>
                        <div class="field">
                            <label for="score_type">Score format <span class="required-star">*</span></label>
                            <select class="form-control <?= isset($errors['score_type']) ? 'is-invalid' : '' ?>" id="score_type" name="score_type" required aria-describedby="error-score_type">
                                <option value="">Select format</option>
                                <option value="percentage" <?= oldSelected('score_type', 'percentage') ?>>Percentage (%)</option>
                                <option value="cgpa" <?= oldSelected('score_type', 'cgpa') ?>>CGPA (out of 10)</option>
                            </select>
                            <?php fieldError('score_type'); ?>
                        </div>
                        <div class="field">
                            <label for="score_value">Percentage / CGPA <span class="required-star">*</span></label>
                            <input class="form-control <?= isset($errors['score_value']) ? 'is-invalid' : '' ?>" type="number" id="score_value" name="score_value" placeholder="Choose score format first" value="<?= oldValue('score_value') ?>" min="0" max="100" step="0.01" required aria-describedby="error-score_value score-hint">
                            <small class="field-hint" id="score-hint">Enter a value from 0 to 100 (percentage) or 0 to 10 (CGPA).</small>
                            <?php fieldError('score_value'); ?>
                        </div>
                    </div>
                </section>

                <section class="form-section last-section" aria-labelledby="additional-heading">
                    <div class="section-heading">
                        <span class="section-icon coral-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3.5 14.3 9l5.7 2.8-5.7 2.3L12 20l-2.3-5.9L4 11.8 9.7 9 12 3.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m19 3 .5 1.5L21 5l-1.5.5L19 7l-.5-1.5L17 5l1.5-.5L19 3Z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
                        </span>
                        <div><h3 id="additional-heading">Additional information</h3><p>One last detail before you submit.</p></div>
                        <span class="section-number">03</span>
                    </div>
                    <div class="form-grid">
                        <div class="field span-2">
                            <label for="reason">Reason for applying <span class="required-star">*</span></label>
                            <textarea class="form-control textarea-control <?= isset($errors['reason']) ? 'is-invalid' : '' ?>" id="reason" name="reason" rows="4" placeholder="Tell us briefly why you are applying..." maxlength="1000" required aria-describedby="error-reason"><?= oldValue('reason') ?></textarea>
                            <?php fieldError('reason'); ?>
                            <small class="field-hint">A short explanation is enough (10–1,000 characters).</small>
                        </div>
                        <div class="field span-2">
                            <label for="profile_photo">Upload profile photograph <span class="optional-label">OPTIONAL</span></label>
                            <div class="upload-box" id="uploadBox">
                                <input type="file" id="profile_photo" name="profile_photo" accept="image/jpeg,image/png,image/webp" aria-describedby="error-profile_photo">
                                <div class="upload-symbol" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 16V4m0 0L7.5 8.5M12 4l4.5 4.5M4 15.5v3A1.5 1.5 0 0 0 5.5 20h13a1.5 1.5 0 0 0 1.5-1.5v-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </div>
                                <div class="upload-copy"><strong>Choose a photograph</strong><span>JPG, PNG or WEBP · Maximum 2 MB</span><small id="fileName">No file selected</small></div>
                                <img id="photoPreview" class="photo-preview" alt="Selected profile photograph preview" hidden>
                            </div>
                            <?php fieldError('profile_photo'); ?>
                        </div>
                    </div>
                </section>

                <div class="form-actions">
                    <p><span class="required-star">*</span> Please check that your details are accurate.</p>
                    <div class="action-buttons">
                        <button class="btn btn-reset" type="reset"><span aria-hidden="true">↺</span> Reset form</button>
                        <button class="btn btn-primary" type="submit"><span>Submit application</span><span class="btn-arrow" aria-hidden="true">↗</span></button>
                    </div>
                </div>
            </form>

            <section class="privacy-note">
                <span class="privacy-icon" aria-hidden="true">i</span>
                <p><strong>Demo application:</strong> This assignment validates and displays your submission. It does not save registration data permanently or send it to a database.</p>
            </section>
        </main>

        <footer class="footer">
            <span>© <span id="currentYear"></span> CampusDesk · Student Registration Portal</span>
            <span>Built with HTML · CSS · JavaScript · jQuery · PHP</span>
        </footer>
    </div>
</body>
</html>
