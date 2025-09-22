<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
  <title>Pharmhabit</title>
  <link rel="icon" type="image/x-icon" href="images (1).png">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    .header { 
      padding: 70px;
      text-align: center;
      color: white;
      background: #008080;
      
    }

    .carousel-inner img {
      width: 100%;
      height: 400px;
      object-fit: cover;
    }

    .topnav a:hover {
      background-color: #ddd;
      color: black;
    }

    .topnav {
      overflow: hidden;
      background-color: black;
      display: flex;
      justify-content: center;
    }

    .topnav a {
      padding: 14px 16px;
      color: white;
      text-align: center;
      text-decoration: none;
    }

    .card {
      background-color: white;
      padding: 20px;
      margin-top: 20px;
    }

    .card h3 {
      color: #008080;
    }

    footer {
      padding: 10px;
      font-family: slovic;
      background: #008080;
      margin-top: 20px;
      text-align: center;
    }

    .features {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-around;
      margin-top: 30px;
    }

    .feature {
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      padding: 20px;
      transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
      margin: 15px;
      flex: 1 1 250px;
      max-width: 300px;
    }

    .feature:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .feature h3 {
      color: #008080;
      margin-bottom: 10px;
    }

    .content {
      padding: 40px;
      max-width: 1100px;
      margin: auto;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="header">
    <h1 style="font-family:Bodoni MT;font-weight: 700;">PHARMHABIT</h1>
    <br>
    <p> Where Hope Meet Expertise</p>
  </div>

  <div class="topnav">
    <a href="login.php">Log In</a>
    <a href="sign in.php">Sign In</a>
    <a href="aboutus.php">About Us</a>
    <a href="doctorconsultancy.php" style="float:center">Doctor consultancy</a>
    <a href="medicine.php">Medicine</a>
  </div>

  <br><br>
  <div id="pharmacyCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#pharmacyCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#pharmacyCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#pharmacyCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="Online-1024x681.png" class="d-block w-100" alt="Pharmacy Business">
      </div>
      <div class="carousel-item">
        <img src="GettyImages-922526264_OPTIMIZED.avif" class="d-block w-100" alt="Pharmacy Image 2">
      </div>
      <div class="carousel-item">
        <img src="image3.jpg" class="d-block w-100" alt="Pharmacy Image 3">
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#pharmacyCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#pharmacyCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>

  <br><br>

  <h2 style="font-family:Bodoni MT;"><center>HEALTH IS WEALTH</center></h2><br>
  <div class="content">
    <p> We bring healthcare to your fingertips. 
      Whether you're looking for prescription medications, wellness products, 
      or expert healthcare advice, we are here to serve you with convenience and reliability.
      We believe healthcare should be accessible and stress-free. That’s why we’ve built a trusted 
      online pharmacy where you can safely and conveniently purchase medications, wellness products,
      and healthcare essentials all from the comfort of your home.</p>
  </div>

  <div class="content">
    <div class="features">
      <div class="feature">
        <h3>Wide Range of Products</h3>
        <p>From common painkillers to specialty prescriptions, find everything you need in one place.</p>
      </div>

      <div class="feature">
        <h3>Fast & Safe Delivery</h3>
        <p>Get your medicines delivered safely and quickly with our nationwide shipping services.</p>
      </div>

      <div class="feature">
        <h3>Certified Pharmacists</h3>
        <p>Our team of licensed pharmacists ensures every order is handled with care and accuracy.</p>
      </div>

      <div class="feature">
        <h3>Secure Online Orders</h3>
        <p>Enjoy a seamless and secure checkout experience. Your privacy and data are always protected.</p>
      </div>
    </div>
  </div>

  <footer>
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px; background: #008080;">
      <div style="color: white; font-size: 18px;">📞 Contact: +91 1234567890</div>
      <div style="color: white; font-size: 18px;">All Rights Reserved</div>
      <div style="color: white; font-size: 18px;">🔗 Follow Us: @pharmhabit</div>
    </div>
  </footer>

</body>
</html>
