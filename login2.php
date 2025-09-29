<?php
session_start(); // Start session at the top

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // PHPMailer autoload
include 'connect.php'; // Your database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employeeid = trim($_POST["employeeid"]);
    $password = trim($_POST["password"]);

    // Prepare statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT email, password, role FROM users WHERE username = ?");
    if (!$stmt) {
        die("Database query failed: " . $conn->error);
    }

    $stmt->bind_param("s", $employeeid);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($email, $hashed_password, $role);
        $stmt->fetch();

        // Verify password
        if (password_verify($password, $hashed_password)) {
            // Generate 6-digit OTP
            $otp = rand(100000, 999999);

            // Store necessary info in session
            $_SESSION['otp'] = $otp;
            $_SESSION['email'] = $email;
            $_SESSION['employeeid'] = $employeeid;
            $_SESSION['role'] = $role;

            // Send OTP email
            if (send_otp($email, $otp)) {
                header("Location: verify_otp.html"); // Redirect to OTP verification
                exit();
            } else {
                echo "<script>alert('Failed to send OTP. Try again later.');</script>";
            }

        } else {
            echo "<script>alert('Invalid Employee ID or Password!');</script>";
        }
    } else {
        echo "<script>alert('Invalid Employee ID or Password!');</script>";
    }

    $stmt->close();
    $conn->close();
}

// Function to send OTP using PHPMailer
function send_otp($email, $otp) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'supithapathirana@gmail.com'; // SMTP username
        $mail->Password   = 'gvdk jhwf wlsm uknx';       // SMTP password (use App password)
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        // Sender & Recipient
        $mail->setFrom('taprogram99@gmail.com', 'TA Program');
        $mail->addAddress($email);

        // Email content
        $mail->isHTML(true);
        $mail->Subject = 'Your OTP Code';
        $mail->Body    = "Hello,<br><br>Your OTP for login is: <b>$otp</b><br><br>Do not share this OTP with anyone.";

        $mail->send();
        return true; // OTP sent successfully
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }
}
?>
