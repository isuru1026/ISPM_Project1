<?php
session_start(); // Start session

// Check if the user is logged in by checking if 'employeeid' exists in the session
if (isset($_SESSION['employeeid'])) {
    $employeeid = $_SESSION['employeeid'];

    include 'connect.php'; // Database connection file

    // Fetch user data from the 'users' table
    $sql = "SELECT employeeid, username, position, email FROM users WHERE employeeid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $employeeid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $userData = $result->fetch_assoc();
        // Store user data in variables for the HTML page
        $username = $userData['username'];
        $email = $userData['email'];
        $position = $userData['position'];
    } else {
        echo "No user data found.";
        exit(); // Stop further execution
    }

    // Initialize quiz data variables with default values
    $firstAttemptScore = "N/A";
    $firstAttemptStatus = "No quiz attempt yet";
    $lastAttemptScore = "N/A";
    $lastAttemptStatus = "No quiz attempt yet";

    // Fetch quiz data from the 'marks' table
    $sql = "SELECT first_attempt_score, first_attempt_status, last_attempt_score, last_attempt_status FROM marks WHERE employeeid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $employeeid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $quizData = $result->fetch_assoc();
        $firstAttemptScore = $quizData['first_attempt_score'];
        $firstAttemptStatus = $quizData['first_attempt_status'];
        $lastAttemptScore = $quizData['last_attempt_score'];
        $lastAttemptStatus = $quizData['last_attempt_status'];
    } else {
        $firstAttemptScore = "N/A";
        $firstAttemptStatus = "No quiz attempt yet";
        $lastAttemptScore = "N/A";
        $lastAttemptStatus = "No quiz attempt yet";
    }

    // Get beginner progress from the session
    $beginnerProgress = isset($_SESSION['beginnerProgress']) ? $_SESSION['beginnerProgress'] : 0;

    $stmt->close();
    $conn->close();
} else {
    // If the user is not logged in, redirect to the login page
    header("Location: login2.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>User Profile</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <!-- Custom Styles -->
  <link rel="stylesheet" href="css/style.css">
  <!-- Responsive -->
  <link rel="stylesheet" href="css/responsive.css">
  <!-- Favicon -->
  <link rel="icon" href="images/fevicon.png" type="image/gif" />
  <!-- Scrollbar Custom CSS -->
  <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
  <!-- Fancybox -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
  
  <!-- Enhanced Design CSS -->
  <style>
    /* General Styles */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f0f2f5;
      margin: 0;
      padding: 0;
    }

    /* Profile Container */
    .profile-container {
      max-width: 1000px;
      margin: 50px auto;
      padding: 40px;
      background-color: #ffffff;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
      border-radius: 20px;
      transition: transform 0.3s;
    }

    .profile-container:hover {
      transform: translateY(-5px);
    }

    /* Profile Header */
    .profile-header {
      display: flex;
      align-items: center;
      margin-bottom: 30px;
    }

    .profile-picture {
      border-radius: 50%;
      width: 150px;
      height: 150px;
      object-fit: cover;
      border: 4px solid #007BFF;
      box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
      transition: transform 0.3s;
    }

    .profile-picture:hover {
      transform: scale(1.05);
    }

    .profile-info {
      margin-left: 30px;
    }

    .profile-info h2 {
      margin: 0;
      font-size: 28px;
      color: #333333;
    }

    .profile-info p {
      margin: 8px 0;
      color: #555555;
      font-size: 16px;
    }

    /* Profile Sections */
    .profile-section {
      margin-bottom: 30px;
    }

    .profile-section h3 {
      font-size: 22px;
      color: #007BFF;
      border-bottom: 2px solid #007BFF;
      display: inline-block;
      padding-bottom: 5px;
      margin-bottom: 15px;
    }

    .profile-section p {
      font-size: 16px;
      color: #555555;
      line-height: 1.6;
    }

    /* Quiz Progress */
    .quiz-progress {
      background-color: #e9ecef;
      border-radius: 10px;
      overflow: hidden;
      margin-bottom: 15px;
    }

    .quiz-progress-bar {
      height: 20px;
      width: 0%;
      background: linear-gradient(90deg, #28a745, #007BFF);
      transition: width 1s ease-in-out;
      text-align: center;
      color: white;
      line-height: 20px;
      border-radius: 10px 0 0 10px;
    }

    .quiz-progress-score {
      font-size: 16px;
      color: #333333;
    }

    /* Start Quiz Button */
    .start-quiz {
      background: linear-gradient(45deg, #ff7e5f, #feb47b);
      color: white;
      border: none;
      padding: 12px 25px;
      font-size: 16px;
      border-radius: 30px;
      cursor: pointer;
      transition: background 0.5s, transform 0.2s;
    }

    .start-quiz:hover {
      background: linear-gradient(45deg, #feb47b, #ff7e5f);
      transform: scale(1.05);
    }

    /* Logout Button */
    .logout-button {
      background-color: #ffffff;
      color: #dc3545 !important;
      padding: 10px 20px;
      border: 2px solid #dc3545;
      border-radius: 25px;
      margin-left: 15px;
      transition: background-color 0.3s, color 0.3s, transform 0.2s, box-shadow 0.3s;
      font-weight: bold;
      font-size: 16px;
      display: flex;
      align-items: center;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      text-decoration: none;
    }

    .logout-button i {
      margin-right: 8px;
      font-size: 18px;
    }

    .logout-button:hover {
      background-color: #f8f9fa;
      color: #dc3545;
      transform: translateY(-2px) scale(1.02);
      box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
    }

    /* Footer Styles */
    footer {
      background-color: #343a40;
      color: #ffffff;
      padding: 40px 0;
    }

    .footer h3 {
      color: #ffffff;
    }

    .footer_form input.enter {
      width: 70%;
      padding: 10px;
      border: none;
      border-radius: 25px;
      margin-right: 10px;
    }

    .footer_form button.submit {
      padding: 10px 20px;
      border: none;
      border-radius: 25px;
      background-color: #007BFF;
      color: white;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .footer_form button.submit:hover {
      background-color: #0056b3;
    }

    .location_icon li {
      display: inline-block;
      margin-right: 15px;
    }

    .location_icon li a {
      color: #ffffff;
      font-size: 20px;
      transition: color 0.3s;
    }

    .location_icon li a:hover {
      color: #007BFF;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
      .profile-container {
        padding: 20px;
      }

      .profile-header {
        flex-direction: column;
        align-items: center;
        text-align: center;
      }

      .profile-info {
        margin-left: 0;
        margin-top: 20px;
      }

      .logout-button {
        margin-left: 0;
        margin-top: 10px;
      }
    }
  </style>
</head>
<body>

<!-- Header -->
<header>
    <div class="header">
       <div class="container-fluid">
          <div class="row">
             <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col logo_section">
                <div class="full">
                   <div class="center-desk">
                      <div class="logo">
                         <a href="index.html"><img src="images/log1.png" alt="Logo" /></a>
                      </div>
                   </div>
                </div>
             </div>
             <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
                <div class="header_information">
                   <nav class="navigation navbar navbar-expand-md navbar-dark ">
                      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample04" aria-controls="navbarsExample04" aria-expanded="false" aria-label="Toggle navigation">
                      <span class="navbar-toggler-icon"></span>
                      </button>
                      <div class="collapse navbar-collapse" id="navbarsExample04">
                         <ul class="navbar-nav mr-auto">
                            <li class="nav-item active">
                               <a class="nav-link" href="about.html"> About Us  </a>
                            </li> 
                            <li class="nav-item">
                               <a class="nav-link" href="ourwork.html">Our Work</a>
                            </li>
                            <li class="nav-item">
                               <a class="nav-link" href="contact.html">Contact Us</a>
                            </li>
                            <!-- Highlighted Logout Button -->
                            <li class="nav-item">
                               <a class="nav-link logout-button" href="logout.php" onclick="return confirm('Are you sure you want to logout?');">
                                 <i class="fa fa-sign-out"></i> Logout
                               </a>
                            </li>
                         </ul>
                      </div>
                   </nav>
                </div>
             </div>
          </div>
       </div>
    </div>
</header>

<!-- Profile Container -->
<div class="profile-container">
  <!-- Profile Header: Picture and Basic Info -->
  <div class="profile-header">
    <img src="images/cross_img.jpg" alt="Profile Picture" class="profile-picture">
    <div class="profile-info">
      <h2>Welcome <?php echo htmlspecialchars($username); ?></h2> <!-- Employee Name -->
      <p>Employee ID: <?php echo htmlspecialchars($employeeid); ?></p> <!-- Employee ID -->
      <p>Email: <?php echo htmlspecialchars($email); ?></p>     
      <p>Position: <?php echo htmlspecialchars($position); ?></p> <!-- Employee Position -->
    </div>
  </div>

  <!-- Employee Details Section -->
  <div class="profile-section">
    <h3>Employee Details</h3>
    <p>The employee with the username <strong><?php echo htmlspecialchars($username); ?></strong> is registered with the email address <strong><?php echo htmlspecialchars($email); ?></strong>. They are identified by the employee ID <strong><?php echo htmlspecialchars($employeeid); ?></strong> and hold the position of <strong><?php echo htmlspecialchars($position); ?></strong> within the organization.</p>
  </div>

  <!-- Security Awareness Knowledge Check Section -->
  <div class="profile-section">
    <h3>Security Awareness Knowledge Check</h3>
    <p>This quiz checks your current security knowledge. No pressure—just answer honestly to help us guide future training!</p>
    <a href="quiz.html"><button class="start-quiz">Start Quiz</button></a>
  </div>

  <!-- Quiz Progress Section -->
  <div class="profile-section">
      <h3>Quiz Progress</h3>
      <div class="quiz-progress">
          <div class="quiz-progress-bar"><?php echo htmlspecialchars($beginnerProgress); ?>%</div>
      </div>
      <p class="quiz-progress-score">Quiz Progress: <?php echo htmlspecialchars($beginnerProgress); ?>%</p>
      <p class="first Attempt Score">First Attempt Score: <?php echo htmlspecialchars($firstAttemptScore ); ?> / 20</p>
      <p class="first Attempt Status">First Attempt Status: <?php echo htmlspecialchars($firstAttemptStatus ); ?></p>
      <p class="last Attempt Score">Last Attempt Score: <?php echo htmlspecialchars($lastAttemptScore ); ?> / 20</p>
      <p class="last Attempt Status">Last Attempt Status: <?php echo htmlspecialchars($lastAttemptStatus ); ?></p>
    </div>

  <!-- Future Learning Path Section -->
  <div class="profile-section">
        <h3>Future Learning Path</h3>
        <!-- Dynamically set the link based on the first_attempt_status -->
        <?php
         if ($firstAttemptStatus == 'Expert' || $lastAttemptStatus == 'Expert') {
            // Expert level, show the Generate Certificate button
            echo '<a href="E-certificate/certificate.php"><button class="start-quiz">Generate Certificate</button></a>';
         } elseif ($firstAttemptStatus == 'Intermediate') {
            // Intermediate level, show the Continue Learning button
            echo '<a href="intermediate.html"><button class="start-quiz">Continue Learning</button></a>';
         } elseif ($firstAttemptStatus == 'Beginner') {
            // Beginner level, show the Continue Learning button
            echo '<a href="beginner.html"><button class="start-quiz">Continue Learning</button></a>';
         } else {
            // Default fallback (if no valid status is found)
            echo '<a href="#"><button class="start-quiz" disabled>No Learning Path Available</button></a>';
         }
         ?>
    </div>
</div>

<!-- Footer -->
<footer>
     <div class="footer">
        <div class="container">
           <div class="row border-top">
              <div class="col-md-6 padding_bottom1">
                 <h3>Subscribe Now</h3>
                 <form class="footer_form">
                    <input class="enter" placeholder="Enter your email" type="email" name="email" required>
                    <button class="submit" type="submit">Submit</button>
                 </form>
              </div>
              <div class="col-md-6">
                 <div class="row">
                    <div class="col-md-5 offset-md-1">
                       <ul class="location_icon">
                          <li> <a href="#"><i class="fa fa-facebook-f"></i></a></li>
                          <li> <a href="#"><i class="fa fa-twitter"></i></a></li>
                          <li> <a href="#"><i class="fa fa-instagram"></i></a></li>
                          <li> <a href="#"><i class="fa fa-linkedin"></i></a></li>
                       </ul>
                    </div>
                    <div class="col-md-6">
                       <ul class="location_icon">
                          <li><a href="#"><i class="fa fa-map-marker"></i></a></li>
                          <li><a href="#"><i class="fa fa-phone"></i></a></li>
                          <li><a href="#"><i class="fa fa-envelope"></i></a></li>
                       </ul>
                    </div>
                 </div>
              </div>
           </div>
        </div>
     </div>
  </footer>

<script>
  document.addEventListener("DOMContentLoaded", function () {
     // Retrieve progress values from PHP
     const beginnerProgress = <?php echo isset($beginnerProgress) ? $beginnerProgress : 0; ?>;

     // Find the progress bar and progress score text elements
     const progressBar = document.querySelector('.quiz-progress-bar');
     const quizProgressScore = document.querySelector('.quiz-progress-score');

     // Set the progress bar's width and text content to the beginnerProgress value
     progressBar.style.width = beginnerProgress + '%';
     progressBar.textContent = beginnerProgress + '%';

     // Update the text under the progress bar to reflect the progress
     quizProgressScore.textContent = 'Quiz Progress: ' + beginnerProgress + '%';
  });
</script>

<!-- Optional JavaScript -->
<script src="js/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery.mCustomScrollbar.concat.min.js"></script>

</body>
</html>
