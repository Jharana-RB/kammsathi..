<?php
session_start();
session_unset();
session_destroy();

// Check if coming from employer or jobseeker
if (isset($_SESSION['role']) && $_SESSION['role'] === 'employer') {
    // Employer logs out → redirect to login.php
    header("Location: login.php");
} else {
    // Jobseeker or guest → redirect to home.php
    header("Location: home.php");
}

exit();
?>
