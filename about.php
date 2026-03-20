<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - EAT 'N' REPEAT </title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #feead4 0%, #f8f9fa 100%);
            min-height: 100vh;
            padding-top: 80px;
        }
        
        .navbar {
            background: linear-gradient(135deg, #fb4a36 0%, #f33520 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 24px;
        }
        
        .nav-link {
            color: white !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: #feead4 !important;
            transform: translateY(-2px);
        }
        
        .about-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .about-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .about-header h1 {
            color: #333;
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 3rem;
        }
        
        .about-header h1 span {
            color: #fb4a36;
        }
        
        .about-header p {
            color: #666;
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            margin-bottom: 60px;
        }
        
        .about-text {
            padding: 20px;
        }
        
        .about-text h2 {
            color: #333;
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 2.5rem;
        }
        
        .about-text p {
            color: #666;
            line-height: 1.8;
            margin-bottom: 20px;
            font-size: 16px;
        }
        
        .about-image {
            text-align: center;
        }
        
        .about-image img {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .features-section {
            background: white;
            padding: 60px 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 60px;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        
        .feature-item {
            text-align: center;
            padding: 30px 20px;
            background: #f8f9fa;
            border-radius: 15px;
            transition: all 0.3s ease;
        }
        
        .feature-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: #fb4a36;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 30px;
        }
        
        .feature-item h3 {
            color: #333;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .feature-item p {
            color: #666;
            line-height: 1.6;
        }
        
        .cta-section {
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(135deg, #fb4a36 0%, #f33520 100%);
            border-radius: 20px;
            color: white;
        }
        
        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .cta-section p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .cta-btn {
            background: white;
            color: #fb4a36;
            border: none;
            padding: 15px 30px;
            border-radius: 25px;
            font-size: 18px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .cta-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,255,255,0.3);
            color: #fb4a36;
        }
        
        @media (max-width: 768px) {
            .about-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .about-header h1 {
                font-size: 2.5rem;
            }
            
            .about-text h2 {
                font-size: 2rem;
            }
            
            .features-section {
                padding: 40px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">EAT 'N' REPEAT </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="menu.php">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reservations.php">Reservation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#review">Review</a>
                    </li>
                    <?php if (isset($_SESSION['userloggedin']) && $_SESSION['userloggedin']): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php"><i class="fas fa-shopping-cart"></i></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php"><i class="fas fa-user"></i></a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="about-container">
        <div class="about-header">
            <h1><span>ABOUT</span> US</h1>
            <p>Crafting Memorable Meals and Unforgettable Experiences</p>
        </div>

        <div class="about-content">
            <div class="about-text">
                <h2>Our Story</h2>
                <p>At <strong>EAT 'N' REPEAT </strong>, we are passionate about celebrating food. Our chefs bring a touch of creativity to every dish, ensuring a feast for your senses. Join us for an extraordinary dining experience that celebrates flavor and joy.</p>
                
                <p>Founded in 2024, EAT 'N' REPEAT has been at the forefront of culinary innovation. Our commitment to using the freshest ingredients, combined with our chefs' expertise, has earned us a reputation for excellence. We believe that dining is not just about eating; it's about experiencing the art of food.</p>
                
                <p>Whether you're looking for a romantic dinner, a family gathering, or a place to celebrate special occasions, EAT 'N' REPEAT offers the perfect ambiance and exquisite cuisine to make your visit unforgettable. Come and experience the joy of flavor with us!</p>
            </div>
            
            <div class="about-image">
                <img src="images/Burger.png" alt="Crafting Memorable Meals">
            </div>
        </div>

        <div class="features-section">
            <h2 style="text-align: center; margin-bottom: 40px; color: #333;">Why Choose EAT 'N' REPEAT?</h2>
            <div class="features-grid">
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Fresh Ingredients</h3>
                    <p>We use only the finest and freshest ingredients sourced from local suppliers to ensure the best quality in every dish.</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Expert Chefs</h3>
                    <p>Our experienced chefs bring creativity and passion to every dish, creating unique flavors that delight your taste buds.</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Made with Love</h3>
                    <p>Every dish is prepared with care and attention to detail, ensuring a memorable dining experience for our guests.</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Premium Quality</h3>
                    <p>We maintain the highest standards of quality in everything we do, from ingredients to service.</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Fast Service</h3>
                    <p>We value your time and ensure quick, efficient service without compromising on quality.</p>
                </div>
                
                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-smile"></i>
                    </div>
                    <h3>Happy Customers</h3>
                    <p>Our satisfied customers are our biggest achievement. We strive to exceed expectations every time.</p>
                </div>
            </div>
        </div>

        <div class="cta-section">
            <h2>Ready to Experience Great Food?</h2>
            <p>Join us for an unforgettable dining experience that will leave you craving for more.</p>
            <a href="menu.php" class="cta-btn">
                <i class="fas fa-burger"></i> Explore Our Menu
            </a>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background: #333; color: white; padding: 40px 0; margin-top: 60px;">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h4>Contact Us</h4>
                    <p>123 DELHI Road, DELHI 04</p>
                    <p>Email: info@eatnrepeat.com</p>
                    <p>Phone: +91 77 123123</p>
                </div>
                <div class="col-md-4">
                    <h4>Follow Us</h4>
                    <div class="social-icons">
                        <a href="#" style="color: white; margin-right: 15px;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="color: white; margin-right: 15px;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: white; margin-right: 15px;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="color: white;"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h4>Opening Hours</h4>
                    <p>Monday - Friday: 11:00 AM - 10:00 PM</p>
                    <p>Saturday - Sunday: 12:00 PM - 11:00 PM</p>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12 text-center">
                    <p>&copy; 2024 Authored by NIVI SINGHAL. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 