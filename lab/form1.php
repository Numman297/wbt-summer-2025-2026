<?php require_once "form1_process.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Workspace</title>
    <link rel="stylesheet" href="form1.css">
</head>
<body>
    <form class="card" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <div class="card-header">
            <p><b>GET STARTED</b></p>
            <h1>Create your workspace</h1>
            <p>Please complete all fields below.</p>
        </div>

        <div class="field">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" placeholder="Jane Doe" value="<?php echo $fullname; ?>">
            <span class="error"><?php echo $nameErr; ?></span>
        </div>

        <div class="field">
            <label for="phone">Phone Number</label>
            <input type="number" id="phone" name="phone" placeholder="5551234567" value="<?php echo $phone; ?>">
            <span class="error"><?php echo $phoneErr; ?></span>
        </div>

        <div class="field">
            <label for="dob">Date of Birth</label>
            <input type="date" id="dob" name="dob" value="<?php echo $dob; ?>">
            <span class="error"><?php echo $dobErr; ?></span>
        </div>

        <div class="field">
            <label for="email">Work Email</label>
            <input type="email" id="email" name="email" placeholder="jane@company.com" value="<?php echo $email; ?>">
            <span class="error"><?php echo $emailErr; ?></span>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="At least 8 characters">
            <span class="error"><?php echo $passwordErr; ?></span>
        </div>

        <div class="checkbox-field">
            <input type="checkbox" id="updates" name="updates" <?php echo $updates ? "checked" : ""; ?>>
            <label for="updates">Email me product updates and tips</label>
        </div>

        <div class="checkbox-field">
            <input type="checkbox" id="terms" name="terms">
            <label for="terms">I agree to the Terms &amp; Privacy Policy</label>
        </div>
        <span class="error"><?php echo $termsErr; ?></span>

        <div class="buttons">
            <button type="submit" class="btn-primary">Create Workspace</button>
            <button type="reset" class="btn-secondary">Reset</button>
        </div>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && $isValid): ?>
    <div class="card summary">
        <h2>Registration received</h2>
        <table class="result-table">
            <tr><td>Full Name</td><td><?php echo $fullname; ?></td></tr>
            <tr><td>Phone Number</td><td><?php echo $phone; ?></td></tr>
            <tr><td>Date of Birth</td><td><?php echo $dob; ?></td></tr>
            <tr><td>Work Email</td><td><?php echo $email; ?></td></tr>
            <tr><td>Product Updates</td><td><?php echo $updates ? "Yes" : "No"; ?></td></tr>
        </table>
    </div>
    <?php endif; ?>
</body>
</html>
