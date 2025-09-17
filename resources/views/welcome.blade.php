<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to abang by SJJDO</title>
    <!-- Google Fonts - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap and other required CSS/JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        
        /* Smooth animations */
        * {
            transition: all 0.3s ease;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .navbar-nav .nav-link {
            transition: color 0.3s ease;
        }
        
        .navbar-nav .nav-link:hover {
            color: #007bff !important;
        }
        
        .map-container {
            height: 50vh;
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .map-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .hero-section {
            padding: 40px 0;
        }
        
        .hero-text {
            margin-bottom: 30px;
            animation: fadeInUp 1s ease-out;
        }
        
        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            animation: fadeInUp 1s ease-out 0.3s both;
        }
        
        .hero-buttons .btn {
            margin-bottom: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hero-buttons .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
        }
        
        .fas {
            transition: transform 0.3s ease, color 0.3s ease;
        }
        
        .card:hover .fas {
            transform: scale(1.1);
        }
        
        /* Keyframe animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        /* Scroll animations */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }
        
        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Mobile adjustments */
        @media (max-width: 991px) {
            .hero-section {
                padding: 20px 0;
            }
            .order-md-1 {
                order: 1;
            }
            .order-md-2 {
                order: 2;
            }
            h1.display-4 {
                font-size: 2.5rem;
            }
            .map-container {
                height: 40vh;
                margin-top: 20px;
            }
        }
        
        @media (max-width: 576px) {
            h1.display-4 {
                font-size: 2rem;
            }
            .map-container {
                height: 30vh;
            }
            .hero-buttons .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white">
        <div class="container">
            <a class="navbar-brand" href="#">
                <strong>Abang</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container mt-4">
        <div class="row hero-section">
            <div class="col-lg-6 order-md-2 order-lg-1">
                <div class="hero-text">
                    <h1 class="display-4 fw-bold text-primary">Abang Makes Waiting a Thing of the Past</h1>
                    <p class="lead text-muted">An interactive map experience to discover places and locations around you.</p>
                    <div class="hero-buttons mt-4">
                        <button class="btn btn-primary btn-lg px-4">Get Started</button>
                        <button class="btn btn-outline-secondary btn-lg px-4">Learn More</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-md-1 order-lg-2">
                <div class="map-container" id="map">
                    @include('shared.partials.map', ['drivers' => $drivers])
                </div>
            </div>
        </div>
    </div>







    <!-- About Us Section -->


    <!-- Jeepney Gallery Section -->



        <div class="container my-5"></div>
        <div class="row">
            <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Our Story">
                <div class="card-body p-4">
                <h3 class="fw-bold mb-3 text-primary">Our Story</h3>
                <p class="text-muted">Founded with a passion for innovation, Abang was created to solve the everyday frustrations of waiting in lines and not knowing service availability. Our team of dedicated professionals works tirelessly to improve the user experience and bring real-time information to your fingertips.</p>
                </div>
            </div>
            </div>
            <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Our Team">
                <div class="card-body p-4">
                <h3 class="fw-bold mb-3 text-primary">Our Team</h3>
                <p class="text-muted">We are a diverse group of developers, designers, and industry experts united by our commitment to creating technology that makes life easier. With backgrounds spanning multiple disciplines, our team brings a unique perspective to solving modern challenges.</p>
                </div>
            </div>
            </div>
        </div>
    </div>
        <div class="container my-5">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-bullseye text-primary me-3 fa-2x"></i>
                            <h3 class="fw-bold mb-0 text-primary">Our Mission</h3>
                        </div>
                        <p class="text-muted">To revolutionize how people interact with places and services around them. We aim to eliminate unnecessary waiting times and provide accurate, real-time information about locations, making daily life more efficient.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-eye text-primary me-3 fa-2x"></i>
                            <h3 class="fw-bold mb-0 text-primary">Our Vision</h3>
                        </div>
                        <p class="text-muted">To create a world where everyone has instant access to the information they need about places, making informed decisions effortlessly. We envision Abang becoming the go-to platform for discovering and engaging with locations globally.</p>
                    </div>
                </div>
            </div>
        </d
    <!-- Features Section -->
    <div class="container my-5">
        <div class="row g-4">
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-map-marker-alt text-primary mb-3 fa-3x"></i>
                        <h4 class="fw-bold text-primary">Real-Time Location Data</h4>
                        <p class="text-muted">Access up-to-date information about places and services around you with our interactive map interface.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-clock text-primary mb-3 fa-3x"></i>
                        <h4 class="fw-bold text-primary">Wait Time Estimates</h4>
                        <p class="text-muted">Plan your day efficiently with accurate waiting time predictions for various services and locations.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4 text-center">
                        <i class="fas fa-bell text-primary mb-3 fa-3x"></i>
                        <h4 class="fw-bold text-primary">Smart Notifications</h4>
                        <p class="text-muted">Receive personalized alerts about your favorite places and important updates in your area.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light py-4 mt-4">
        <div class="container text-center">
            <p class="text-muted mb-0">&copy; 2025 Abang. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html></div>