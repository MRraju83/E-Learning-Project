<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'pd_project');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Fetch current user data
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $user_name = $user['name'];
    $user_email = $user['email'];
    $user_image = 'uploads/' . $user['profile_image']; // Assuming the profile image is stored in the uploads folder
} else {
    // Fallback if user data is not found
    echo "<script>alert('User not found!'); window.location.href = 'index.php';</script>";
    exit();
}

// Handle form submission to update profile
if (isset($_POST['submit'])) {
    $new_name = $conn->real_escape_string($_POST['name']);
    $new_email = $conn->real_escape_string($_POST['email']);
    $old_pass = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['c_pass'];

    // Update the name and email
    if (!empty($new_name)) {
        $user_name = $new_name;
    }
    if (!empty($new_email)) {
        $user_email = $new_email;
    }

    // Handle password update if provided
    if (!empty($old_pass) && !empty($new_pass) && !empty($confirm_pass)) {
        // Ensure old password is correct
        if (password_verify($old_pass, $user['password'])) {
            if ($new_pass === $confirm_pass) {
                $new_pass = password_hash($new_pass, PASSWORD_BCRYPT); // Hash the new password
            } else {
                echo "<script>alert('New password and confirm password do not match!');</script>";
            }
        } else {
            echo "<script>alert('Old password is incorrect!');</script>";
        }
    } else {
        $new_pass = $user['password']; // Keep the existing password if not updating
    }

    // Handle image update if a new image is provided
    if (!empty($_FILES['profile']['name'])) {
        $profile_image = $_FILES['profile']['name'];
        $profile_tmp_name = $_FILES['profile']['tmp_name'];
        $profile_folder = 'uploads/' . basename($profile_image);

        if (move_uploaded_file($profile_tmp_name, $profile_folder)) {
            $user_image = $profile_image; // Use the new image
        } else {
            echo "<script>alert('Failed to upload profile image.');</script>";
        }
    } else {
        $user_image = $user['profile_image']; // Keep the existing image if not updating
    }

    // Update the user data in the database
    $update_query = "UPDATE users SET name = '$user_name', email = '$user_email', password = '$new_pass', profile_image = '$user_image' WHERE id = $user_id";
    if ($conn->query($update_query)) {
        echo "<script>alert('Profile updated successfully!'); window.location.href = 'profile.php';</script>";
    } else {
        echo "<script>alert('Error updating profile: " . $conn->error . "');</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>update</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<header class="header">
   
   <section class="flex">

      <a href="home.php" class="logo">Educa.</a>

      <form action="search.php" method="post" class="search-form">
         <input type="text" name="search_box" required placeholder="search courses..." maxlength="100">
         <button type="submit" class="fas fa-search"></button>
      </form>

      <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="search-btn" class="fas fa-search"></div>
         <div id="user-btn" class="fas fa-user"></div>
         <div id="toggle-btn" class="fas fa-sun"></div>
      </div>

      <div class="profile">
         <!-- <img src="images/pic-1.jpg" class="image" alt=""> -->
         <h3 class="name">Create account</h3>
         <p class="role">Saved for later</p>
         <!-- <a href="profile.htm" class="btn">view profile</a> -->
         <a href="#" class="btn" onclick="alert('Please login first'); return false;">View Profile</a>
         <div class="flex-btn">
            <a href="login.php" class="option-btn">login</a>
            <a href="register.php" class="option-btn">register</a>
         </div>
      </div>

   </section>

</header>   

<div class="side-bar">

   <div id="close-btn">
      <i class="fas fa-times"></i>
   </div>

   <!-- <div class="profile">
      <img src="images/pic-1.jpg" class="image" alt="">
      <h3 class="name">shaikh anas</h3>
      <p class="role">studen</p>
      <a href="profile.htm" class="btn">view profile</a>
   </div> -->

   <div class="profile">
      <h3 class="name">Hello Students </h3>
      <p class="role">Enhance your skills and knowledge</p>
   </div>

   <nav class="navbar">
      <a href="home.php"><i class="fas fa-home"></i><span>home</span></a>
      <a href="about.php"><i class="fas fa-question"></i><span>about</span></a>
      <a href="courses.php"><i class="fas fa-graduation-cap"></i><span>courses</span></a>
      <a href="teachers.php"><i class="fas fa-chalkboard-user"></i><span>teachers</span></a>
      <a href="contact.php"><i class="fas fa-headset"></i><span>contact us</span></a>
   </nav>

</div>

<section class="form-container">
   <form action="" method="post" enctype="multipart/form-data">
      <h3>update profile</h3>

      <!-- Update name -->
      <p>update name</p>
      <input type="text" name="name" placeholder="Enter new name" maxlength="50" class="box" value="<?= htmlspecialchars($user_name) ?>">

      <!-- Update email -->
      <p>update email</p>
      <input type="email" name="email" placeholder="Enter new email" maxlength="50" class="box" value="<?= htmlspecialchars($user_email) ?>">

      <!-- Previous password -->
      <p>previous password</p>
      <input type="password" name="old_pass" placeholder="Enter your old password" maxlength="20" class="box">

      <!-- New password -->
      <p>new password</p>
      <input type="password" name="new_pass" placeholder="Enter new password" maxlength="20" class="box">

      <!-- Confirm new password -->
      <p>confirm password</p>
      <input type="password" name="c_pass" placeholder="Confirm your new password" maxlength="20" class="box">

      <!-- Profile image update -->
      <p>update profile picture</p>
      <input type="file" name="profile" accept="image/*" class="box">

      <input type="submit" value="update profile" name="submit" class="btn">
   </form>
</section>










<footer class="footer">

   2025 by <span>development with own responce.</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

   
</body>
</html>