<?php
require_once "form1db.php";

$nameErr = $phoneErr = $dobErr = $emailErr = $passwordErr = $termsErr = "";
$fullname = $phone = $dob = $email = $password = "";
$updates = 1;
$isValid = false;

function cleanInput($data)
{
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (empty($_POST["fullname"])) {
        $nameErr = "Enter your full name";
    } else {
        $fullname = cleanInput($_POST["fullname"]);
        if (!preg_match("/^[a-zA-Z-' ]+$/", $fullname)) {
            $nameErr = "Use letters, spaces, hyphens and apostrophes only";
        } elseif (strlen($fullname) < 3) {
            $nameErr = "Name must be at least 3 characters";
        }
    }

    if (empty($_POST["phone"])) {
        $phoneErr = "Enter your phone number";
    } else {
        $phone = cleanInput($_POST["phone"]);
        if (!preg_match("/^[0-9]{10}$/", $phone)) {
            $phoneErr = "Phone number must be 10 digits";
        }
    }

    if (empty($_POST["dob"])) {
        $dobErr = "Enter your date of birth";
    } else {
        $dob = cleanInput($_POST["dob"]);
        $today = new DateTime("today");
        $birth = DateTime::createFromFormat("!Y-m-d", $dob);
        if (!$birth || $birth->format("Y-m-d") !== $dob) {
            $dobErr = "Enter a valid date";
        } elseif ($birth > $today) {
            $dobErr = "Date of birth cannot be in the future";
        } elseif ($birth->diff($today)->y < 18) {
            $dobErr = "You must be at least 18 years old";
        }
    }

    if (empty($_POST["email"])) {
        $emailErr = "Enter your email address";
    } else {
        $email = cleanInput($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Enter a valid email address";
        }
    }

    if (empty($_POST["password"])) {
        $passwordErr = "Enter a password";
    } else {
        $password = $_POST["password"];
        if (strlen($password) < 8) {
            $passwordErr = "Password must be at least 8 characters";
        } elseif (!preg_match("/[A-Za-z]/", $password) || !preg_match("/[0-9]/", $password)) {
            $passwordErr = "Password must contain at least one letter and one number";
        }
    }

    if (!isset($_POST["terms"])) {
        $termsErr = "You must agree to the Terms & Privacy Policy";
    }

    $updates = isset($_POST["updates"]) ? 1 : 0;
    $isValid = !$nameErr && !$phoneErr && !$dobErr && !$emailErr && !$passwordErr && !$termsErr;

      /* ---------- Save to database ---------- */
    if ($isValid) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO form1 (fullname, phone, dob, email, password, updates)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param(
            $stmt, "ssssss",
            $fullname, $phone, $dob, $email, $passwordHash, $updates
        );

        if (!mysqli_stmt_execute($stmt)) {
            $dbErr = "Could not save registration: " . mysqli_stmt_error($stmt);
            $isValid = false;
        }
        mysqli_stmt_close($stmt);
    }

}
?>
