<?php
$fields = ["full_name", "email", "phone", "dob", "gender", "course", "qualification", "address"];
$values = array_fill_keys($fields, "");
$errors = [];
$submitted = false;

function escape_html($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    foreach ($fields as $field) {
        $values[$field] = trim((string)($_POST[$field] ?? ""));
    }

    foreach (["full_name", "email", "phone", "gender", "course", "qualification", "address"] as $required) {
        if ($values[$required] === "") {
            $errors[] = "Please complete the " . str_replace("_", " ", $required) . " field.";
        }
    }
    if ($values["email"] !== "" && !filter_var($values["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if ($values["phone"] !== "" && !preg_match("/^[0-9+() .-]{7,20}$/", $values["phone"])) {
        $errors[] = "Please enter a valid phone number.";
    }
    if ($values["dob"] !== "" && strtotime($values["dob"]) === false) {
        $errors[] = "Please enter a valid date of birth.";
    }
    if (!isset($_POST["confirm"])) {
        $errors[] = "Please confirm that the information is correct.";
    }

    $submitted = count($errors) === 0;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Online student application and registration form">
  <title>Student Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <a class="brand" href="index.php">BIT Student Registration</a>
    <span class="header-note">Online Application Form</span>
  </header>
  <main class="page-wrap">
    <section class="intro-card">
      <p class="eyebrow">Student Application</p>
      <h1>Registration Form</h1>
      <p>Enter your details below. Required fields are marked with an asterisk (*).</p>
    </section>

    <?php if ($submitted): ?>
      <section class="result-card" aria-live="polite">
        <div class="success-mark" aria-hidden="true">✓</div>
        <h2>Application received successfully!</h2>
        <p class="muted">Here are the details you submitted:</p>
        <dl class="details-grid">
          <dt>Full name</dt><dd><?= escape_html($values["full_name"]) ?></dd>
          <dt>Email</dt><dd><?= escape_html($values["email"]) ?></dd>
          <dt>Phone</dt><dd><?= escape_html($values["phone"]) ?></dd>
          <dt>Date of birth</dt><dd><?= escape_html($values["dob"] ?: "Not provided") ?></dd>
          <dt>Gender</dt><dd><?= escape_html($values["gender"]) ?></dd>
          <dt>Course applied for</dt><dd><?= escape_html($values["course"]) ?></dd>
          <dt>Previous qualification</dt><dd><?= escape_html($values["qualification"]) ?></dd>
          <dt>Address</dt><dd><?= nl2br(escape_html($values["address"])) ?></dd>
        </dl>
        <p class="privacy-note">This demonstration displays your submission and does not save it to a database.</p>
        <a class="button" href="index.php">Submit another application</a>
      </section>
    <?php else: ?>
      <?php if ($errors): ?>
        <section class="error-card" role="alert">
          <h2>Please check the form</h2>
          <ul><?php foreach ($errors as $error): ?><li><?= escape_html($error) ?></li><?php endforeach; ?></ul>
        </section>
      <?php endif; ?>

      <form id="registration-form" class="form-card" method="post" action="index.php" novalidate>
        <div class="form-grid">
          <div class="form-field">
            <label for="full_name">Full name <span>*</span></label>
            <input id="full_name" name="full_name" type="text" autocomplete="name" value="<?= escape_html($values["full_name"]) ?>" required>
          </div>
          <div class="form-field">
            <label for="email">Email address <span>*</span></label>
            <input id="email" name="email" type="email" autocomplete="email" value="<?= escape_html($values["email"]) ?>" required>
          </div>
          <div class="form-field">
            <label for="phone">Phone number <span>*</span></label>
            <input id="phone" name="phone" type="tel" autocomplete="tel" value="<?= escape_html($values["phone"]) ?>" required>
          </div>
          <div class="form-field">
            <label for="dob">Date of birth</label>
            <input id="dob" name="dob" type="date" value="<?= escape_html($values["dob"]) ?>">
          </div>
          <div class="form-field">
            <label for="gender">Gender <span>*</span></label>
            <select id="gender" name="gender" required>
              <option value="">Select an option</option>
              <?php foreach (["Female", "Male", "Non-binary", "Prefer not to say"] as $option): ?>
                <option value="<?= escape_html($option) ?>" <?= $values["gender"] === $option ? "selected" : "" ?>><?= escape_html($option) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field">
            <label for="course">Course applied for <span>*</span></label>
            <select id="course" name="course" required>
              <option value="">Select a course</option>
              <?php foreach (["Computer Science Engineering", "Information Science Engineering", "Electronics and Communication Engineering", "Mechanical Engineering", "Civil Engineering", "Other"] as $option): ?>
                <option value="<?= escape_html($option) ?>" <?= $values["course"] === $option ? "selected" : "" ?>><?= escape_html($option) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-field full-width">
            <label for="qualification">Previous qualification <span>*</span></label>
            <input id="qualification" name="qualification" type="text" placeholder="For example, 12th standard / PUC" value="<?= escape_html($values["qualification"]) ?>" required>
          </div>
          <div class="form-field full-width">
            <label for="address">Address <span>*</span></label>
            <textarea id="address" name="address" rows="4" maxlength="300" required><?= escape_html($values["address"]) ?></textarea>
            <small><span id="character-count">0</span>/300 characters</small>
          </div>
        </div>
        <label class="check-row"><input type="checkbox" name="confirm" value="yes" required> <span>I confirm that the information provided is correct. *</span></label>
        <button class="button" type="submit">Submit Application</button>
        <p class="privacy-note">For this classroom demo, submitted details are shown on screen and are not stored.</p>
      </form>
    <?php endif; ?>
  </main>
  <footer>Web Theory Lab · Student Registration</footer>
  <script src="https://code.jquery.com/jquery-3.8.0.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
