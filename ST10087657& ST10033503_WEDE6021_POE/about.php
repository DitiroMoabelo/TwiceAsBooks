<?php

include 'DBConn.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>about</title>

   
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'header.php'; ?>

<div class="heading">
   <h3>about us</h3>
</div>

<section class="about">

   <div class="flex">

      <div class="image">
         <img src="images/about.png" alt="">
      </div>

      <div class="content">
         <h3>why choose us?</h3>
         <p>Twice as books is a premium online destination for pre-owned books and academic books at Twice as books we are passionate about providing affordable learning resources to students and book lovers worldwide we also make sure books are easily accesible.</p>
         <p>As students ourselves we understand the financial burden that books may have on people that is why we offer a wide range of books that are in a excellent condition ensuring that you recieve good quality books at a fraction of the original cost</p>
         <a href="contact.php" class="btn">contact us</a>
      </div>

   </div>

</section>

<section class="reviews">

   <h1 class="title">client's reviews</h1>

   <div class="box-container">

      <div class="box">
         <img src="images/celia.jpg" alt="">
         <p>"Twice as books is a lifesaver for a student like me who are on tight budget the options of the pre-owned books is great and the prices are very affordable.I was able to find the textbooks i needed for this semester without spending too much"</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Celia Kunutu</h3>
      </div>
         
      <div class="box">
         <img src="images/alfred.jpg" alt="">
         <p>Twice as books is my got to retailer for all my academic book needs The website is user friendly making it easy to find the right books easily>The quality of the pre-owned books is great and their shipping is fast aand reliable.Twice as books is big W in my books!</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Alfred Magongwa</h3>
      </div>

      <div class="box">
         <img src="images/jack.jpg" alt="">
         <p>Twice as books customer services is the best I had a question about one of my books and the customer support team was so quick to help me and provide me with the information I needed.It is great seeing a store that cares about customer satisfaction.I will be purchasing again. </p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Jack Mabaso</h3>
      </div>

      <div class="box">
         <img src="images/will.jpg" alt="">
         <p>TwiceAsBooks is a game-changer for textbook shopping. Not only do they offer great prices and an impressive selection, but the fact that they prioritize environmental sustainability is incredible. By purchasing pre-owned books, I feel like I'm doing my part in reducing waste. I highly recommend TwiceAsBooks to anyone looking for affordable, quality textbooks.</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Will Smith</h3>
      </div>

      <div class="box">
         <img src="images/leshole.jpg" alt="">
         <p>As a graduate student, I appreciate the wide collection of academic books available at TwiceAsBooks. They have a wide range of subjects covered, and I always find the titles I need for my research and coursework. The prices are incredibly reasonable, and I can save a significant amount of money by buying pre-owned books. Thank you, TwiceAsBooks, for making my academic journey more affordable!</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Leshole Mabitsela</h3>
      </div>

      <div class="box">
         <img src="images/monada.jpg" alt="">
         <p>Twice as books delivery and shipping is so quick and reliable it even shipped to Limpopo I am beyond happy with my order</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>King Monada</h3>
      </div>
<!--(W3Schools. 2023)--> <!--On how to do 5 star rating.-->
   </div>

</section>

<?php include 'footer.php'; ?>


<script src="js/script.js"></script>

</body>
</html>

<!--

How to - star rating (no date) Tutorials. Available at: https://www.w3schools.com/howto/howto_css_star_rating.asp (Accessed: 22 June 2023). 

-->