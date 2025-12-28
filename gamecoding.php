
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>video playlist</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>

<header class="header">
   
   <section class="flex">

      <a href="home.htm" class="logo">Educa.</a>

      <form action="search.htm" method="post" class="search-form">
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
      <a href="feedback.php"><i class="fas fa-headset"></i><span>Student feedback</span></a>
   </nav>

</div>

<section class="playlist-details">

   <h1 class="heading">playlist details for game coding</h1>
   <div class="row">
      <div class="column">
         <form action="" method="post" class="save-playlist">
            <button type="submit"><i class="far fa-bookmark"></i> <span>save playlist</span></button>
         </form>
   
         <div class="thumb">
            <img src="https://www.mooc.org/hubfs/game-development-programming-languages.jpg" alt="">
            <span>10 videos</span>
         </div>
      </div>
      <div class="column">
         <div class="tutor">
            <img src="images/pic-2.jpg" alt="">
            <div>
               <h3>Mr. pakr</h3>
               <span>21-10-2024</span>
            </div>
         </div>
   
         <div class="details">
            <h3>complete game coding tutorial</h3>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Illum minus reiciendis, error sunt veritatis exercitationem deserunt velit doloribus itaque voluptate.</p>
            <a href="teacher_profile.php" class="inline-btn">view profile</a>
         </div>
      </div>
   </div>

</section>

<section class="playlist-videos">
    <h1 class="heading">Game Coding Playlist</h1>
 
    <div class="box-container">
 
        <div class="box">
            <iframe width="340" height="315" src="https://www.youtube.com/embed/j48LtUkZRjU?list=PLPV2KyIb3jR5QFsefuO2RlAgWEz6EvVi6" 
               title="Game Coding Tutorial 1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
            </iframe>
            <h3>video 1</h3>
         </div>
 
         <div class="box">
            <iframe width="340" height="315" src="https://www.youtube.com/embed/IlKaB1etrik?list=PLPV2KyIb3jR5QFsefuO2RlAgWEz6EvVi6" 
               title="Game Coding Tutorial 2" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
            </iframe>
            <h3>video 2</h3>
         </div>
 
       <div class="box">
        <iframe width="340" height="315" src="https://www.youtube.com/embed/9ZEu_I-ido4?list=PLPV2KyIb3jR5QFsefuO2RlAgWEz6EvVi6" 
           title="Game Coding Tutorial 3" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
        </iframe>
        <h3>video 3</h3>
     </div>
 
     <div class="box">
        <iframe width="340" height="315" src="https://www.youtube.com/embed/Au8oX5pu5u4?list=PLPV2KyIb3jR5QFsefuO2RlAgWEz6EvVi6" 
           title="Game Coding Tutorial 4" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
        </iframe>
        <h3>video 4</h3>
     </div>
 
    </div>
 </section>






<footer class="footer">

   2025 by <span>development with own responce.</span> | all rights reserved!

</footer>

<!-- custom js file link  -->
<script src="js/script.js"></script>

   
</body>
</html>