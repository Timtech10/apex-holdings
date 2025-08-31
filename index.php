<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apex Holdings - Your Trusted Investment Partner</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --primary-color: #0056b3;
            --secondary-color: #17a2b8;
            --dark-color: #343a40;
            --light-color: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 120px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/a0d24f59-3d97-472c-8ee2-c322a9bbc938.png') no-repeat center center/cover;
            opacity: 0.1;
        }
        
        .nav-link {
            color: white !important;
            margin: 0 10px;
            font-weight: 500;
        }
        
        .nav-link:hover {
            color: var(--secondary-color) !important;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-outline-light:hover {
            color: var(--primary-color) !important;
        }
        
        .section {
            padding: 80px 0;
        }
        
        .section-title {
            position: relative;
            margin-bottom: 50px;
            text-align: center;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: var(--primary-color);
        }
        
        .how-it-works-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            margin-bottom: 30px;
            text-align: center;
            padding: 30px 20px;
        }
        
        .how-it-works-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        
        .icon-box {
            width: 80px;
            height: 80px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 30px;
            margin: 0 auto 20px;
        }
        
        .plan-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            margin-bottom: 30px;
            overflow: hidden;
        }
        
        .plan-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 86, 179, 0.2);
        }
        
        .plan-header {
            background: var(--primary-color);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .plan-body {
            padding: 30px;
        }
        
        .feature-list {
            list-style: none;
            padding-left: 0;
        }
        
        .feature-list li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .stat-box {
            text-align: center;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .stat-number {
            font-size: 40px;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .testimonial-card {
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .testimonial-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 20px;
        }
        
        .contact-form {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        footer {
            background: var(--dark-color);
            color: white;
            padding: 40px 0 20px;
        }
        
        .footer-links {
            list-style: none;
            padding-left: 0;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: #adb5bd;
            text-decoration: none;
        }
        
        .footer-links a:hover {
            color: white;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            color: white;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            background: var(--primary-color);
            transform: translateY(-5px);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .hero-section {
                padding: 100px 0;
            }
            
            .section {
                padding: 60px 0;
            }
            
            .testimonial-content {
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top"> 
        <div class="container">
          <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="./img/logo1.jpeg" alt="APEX HOLDINGS" style="height: 65px; width: auto; border-radius: 10px; margin-right: 10px;">
            <span style="font-weight: bold; font-size: 22px; color: #000;">Apex-Holdings</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>


            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#plans">Plans</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">Testimonials</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
                    </li>
                </ul>
                <button class="btn btn-outline-light ms-lg-3">Login</button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInDown">Empower Your Financial Future with Apex Holdings</h1>
                    <p class="lead mb-4 animate__animated animate__fadeInUp">Join thousands of satisfied investors and watch your wealth grow effortlessly with our secure and reliable investment platform.</p>
                    <div class="d-flex gap-3 animate__animated animate__fadeInUp">
                        <a href="#" class="btn btn-primary btn-lg px-4">Start Investing Now</a>
                        <a href="#how-it-works" class="btn btn-outline-light btn-lg px-4">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-6 animate__animated animate__fadeIn">
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/3d817097-d769-446a-83dc-3f7807f9ae20.png" alt="Happy investors watching their portfolio growth on digital devices" class="img-fluid d-none d-lg-block rounded-3 shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="section bg-light">
        <div class="container">
            <h2 class="section-title animate__animated animate__fadeIn">How It Works</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="how-it-works-card animate__animated" data-animation="fadeInUp">
                        <div class="icon-box">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h3>Sign Up</h3>
                        <p>Create your free account in minutes. No hidden fees or complex paperwork.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="how-it-works-card animate__animated" data-animation="fadeInUp" data-delay="0.2s">
                        <div class="icon-box">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Choose Your Plan</h3>
                        <p>Select from our tailored investment packages that match your financial goals.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="how-it-works-card animate__animated" data-animation="fadeInUp" data-delay="0.4s">
                        <div class="icon-box">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h3>Start Earning</h3>
                        <p>Sit back and watch your investments grow with our expert management.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Investment Plans Section -->
<section id="plans" class="section">
    <div class="container">
        <h2 class="section-title animate__animated animate__fadeIn">Investment Plans</h2>
        <div class="row">

            <!-- Silver Package -->
            <div class="col-md-4">
                <div class="plan-card animate__animated" data-animation="fadeInLeft">
                    <div class="plan-header">
                        <h3>Silver Package</h3>
                        <h4>Daily 5%</h4>
                    </div>
                    <div class="plan-body">
                        <ul class="feature-list">
                            <li><i class="fas fa-check text-success me-2"></i> Investment: 20 USDT – 49 USDT</li>
                            <li><i class="fas fa-check text-success me-2"></i> Daily profit: 5%</li>
                            <li><i class="fas fa-check text-success me-2"></i> Duration: 35 days</li>
                            <li><i class="fas fa-check text-success me-2"></i> Profit drops every 24 hours</li>
                            <li><i class="fas fa-check text-success me-2"></i> Withdrawal charge: 10%</li>
                        </ul>
                        <a href="#" class="btn btn-primary w-100 mt-3">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Gold Package -->
            <div class="col-md-4">
                <div class="plan-card animate__animated" data-animation="fadeInUp">
                    <div class="plan-header">
                        <h3>Gold Package</h3>
                        <h4>Daily 6%</h4>
                    </div>
                    <div class="plan-body">
                        <ul class="feature-list">
                            <li><i class="fas fa-check text-success me-2"></i> Investment: 50 USDT – 99 USDT</li>
                            <li><i class="fas fa-check text-success me-2"></i> Daily profit: 6%</li>
                            <li><i class="fas fa-check text-success me-2"></i> Duration: 40 days</li>
                            <li><i class="fas fa-check text-success me-2"></i> Profit drops every 24 hours</li>
                            <li><i class="fas fa-check text-success me-2"></i> Withdrawal charge: 10%</li>
                        </ul>
                        <a href="#" class="btn btn-primary w-100 mt-3">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Diamond Package -->
            <div class="col-md-4">
                <div class="plan-card animate__animated" data-animation="fadeInRight">
                    <div class="plan-header">
                        <h3>Diamond Package</h3>
                        <h4>Daily 6.5%</h4>
                    </div>
                    <div class="plan-body">
                        <ul class="feature-list">
                            <li><i class="fas fa-check text-success me-2"></i> Investment: 100 USDT – 199 USDT</li>
                            <li><i class="fas fa-check text-success me-2"></i> Daily profit: 6.5%</li>
                            <li><i class="fas fa-check text-success me-2"></i> Duration: 45 days</li>
                            <li><i class="fas fa-check text-success me-2"></i> Profit drops every 24 hours</li>
                            <li><i class="fas fa-check text-success me-2"></i> Withdrawal charge: 10%</li>
                        </ul>
                        <a href="#" class="btn btn-primary w-100 mt-3">Get Started</a>
                    </div>
                </div>
            </div>

        </div>

        <div class="row mt-4">
            <!-- Premium Package -->
            <div class="col-md-6">
                <div class="plan-card animate__animated" data-animation="fadeInLeft">
                    <div class="plan-header">
                        <h3>Premium Package</h3>
                        <h4>Daily 7.5%</h4>
                    </div>
                    <div class="plan-body">
                        <ul class="feature-list">
                            <li><i class="fas fa-check text-success me-2"></i> Investment: 200 USDT – 499 USDT</li>
                            <li><i class="fas fa-check text-success me-2"></i> Daily profit: 7.5%</li>
                            <li><i class="fas fa-check text-success me-2"></i> Duration: 55 days</li>
                            <li><i class="fas fa-check text-success me-2"></i> Profit drops every 24 hours</li>
                            <li><i class="fas fa-check text-success me-2"></i> Withdrawal charge: 10%</li>
                        </ul>
                        <a href="#" class="btn btn-primary w-100 mt-3">Get Started</a>
                    </div>
                </div>
            </div>

            <!-- Executive Package -->
            <div class="col-md-6">
                <div class="plan-card animate__animated" data-animation="fadeInRight">
                    <div class="plan-header">
                        <h3>Executive Package</h3>
                        <h4>Daily 8%</h4>
                    </div>
                    <div class="plan-body">
                        <ul class="feature-list">
                            <li><i class="fas fa-check text-success me-2"></i> Investment: 500 USDT – 1000 USDT</li>
                            <li><i class="fas fa-check text-success me-2"></i> Daily profit: 8%</li>
                            <li><i class="fas fa-check text-success me-2"></i> Duration: 65 days</li>
                            <li><i class="fas fa-check text-success me-2"></i> Profit drops every 24 hours</li>
                            <li><i class="fas fa-check text-success me-2"></i> Withdrawal charge: 10%</li>
                        </ul>
                        <a href="#" class="btn btn-primary w-100 mt-3">Get Started</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Extra Info -->
        <div class="text-center mt-5 animate__animated animate__fadeInUp">
            <h5 class="text-success">🎁 Registration Bonus: $10 (valid for first 4 days)</h5>
            <p class="text-muted">Bonus profit withdrawable alongside funded profits after 4 days. Each package can be recycled unlimited times.</p>
            <h6 class="mt-3">Invitation Bonus</h6>
            <p>Level A: 10% • Level B: 3% • Level C: 1%</p>
            <p>Team Rewards: Invite 10 members = $15 weekly • 50 = $100 weekly • 300 = $500 weekly • 1000 = $1500 weekly</p>
            <p class="text-muted">Deserving teams receive support to host offline meetings and open offices in their regions.</p>
        </div>
    </div>
</section>



    <!-- About Us / Benefits Section -->
    <section id="about" class="section bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="section-title animate__animated animate__fadeIn">Why Choose Apex Holdings</h2>
                    <div class="pe-lg-5">
                        <div class="d-flex mb-4 animate__animated" data-animation="fadeInRight">
                            <div class="me-4">
                                <div class="icon-box" style="width: 60px; height: 60px;">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                            </div>
                            <div>
                                <h4>Top-Tier Security</h4>
                                <p class="mb-0">Your investments are protected with bank-level encryption and multi-factor authentication.</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4 animate__animated" data-animation="fadeInRight" data-delay="0.1s">
                            <div class="me-4">
                                <div class="icon-box" style="width: 60px; height: 60px;">
                                    <i class="fas fa-chart-pie"></i>
                                </div>
                            </div>
                            <div>
                                <h4>Diversified Portfolio</h4>
                                <p class="mb-0">We invest across multiple asset classes to maximize returns and minimize risk.</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4 animate__animated" data-animation="fadeInRight" data-delay="0.2s">
                            <div class="me-4">
                                <div class="icon-box" style="width: 60px; height: 60px;">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                            </div>
                            <div>
                                <h4>Expert Management</h4>
                                <p class="mb-0">Our team of financial experts with 20+ years experience manages your investments.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 animate__animated" data-animation="fadeInLeft">
                    <div class="p-4 p-lg-5 rounded-4 bg-white shadow-sm">
                        <h3 class="mb-4">Company Legitimacy</h3>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="border p-3 h-100 rounded-3">
                                    <h5 class="text-primary"><i class="fas fa-file-contract me-2"></i> Business Registration</h5>
                                    <p class="mb-0">Apex Holdings LLC, registered in Delaware, USA</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="border p-3 h-100 rounded-3">
                                    <h5 class="text-primary"><i class="fas fa-certificate me-2"></i> License</h5>
                                    <p class="mb-0">Licensed by Financial Investment Authority (FIA)</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="border p-3 h-100 rounded-3">
                                    <h5 class="text-primary"><i class="fas fa-shield-virus me-2"></i> Security</h5>
                                    <p class="mb-0">Audited by CyberSecure Inc. annually</p>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="border p-3 h-100 rounded-3">
                                    <h5 class="text-primary"><i class="fas fa-award me-2"></i> Certifications</h5>
                                    <p class="mb-0">ISO 27001 Certified for Information Security</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="section" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white;">
        <div class="container">
            <h2 class="section-title text-white animate__animated animate__fadeIn">Our Achievements</h2>
            <div class="row text-center">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="stat-box bg-white bg-opacity-10 border border-white border-opacity-10 rounded-4 animate__animated" data-animation="zoomIn">
                        <div class="stat-number counter">10000</div><span>+</span>
                        <p class="mb-0">Total Investors</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="stat-box bg-white bg-opacity-10 border border-white border-opacity-10 rounded-4 animate__animated" data-animation="zoomIn" data-delay="0.2s">
                        <div class="stat-number counter">5</div><span>M+</span>
                        <p class="mb-0">Total Deposits (USD)</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box bg-white bg-opacity-10 border border-white border-opacity-10 rounded-4 animate__animated" data-animation="zoomIn" data-delay="0.4s">
                        <div class="stat-number counter">365</div><span>+</span>
                        <p class="mb-0">Days Running</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="section bg-light">
        <div class="container">
            <h2 class="section-title animate__animated animate__fadeIn">What Our Investors Say</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="testimonial-card animate__animated" data-animation="fadeInLeft">
                        <div class="d-flex align-items-start">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/199e5987-035f-4bd9-b0bd-6c36044a852c.png" alt="Portrait of Sarah J., a satisfied investor from New York" class="testimonial-img">
                            <div>
                                <h5>Sarah J.</h5>
                                <div class="text-warning mb-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p class="mb-0">"Apex Holdings has transformed my financial future. The returns have been consistent and the customer support is excellent. I couldn't be happier with my decision to invest with them."</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="testimonial-card animate__animated" data-animation="fadeInRight">
                        <div class="d-flex align-items-start">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/ce0195e9-fec8-4b90-a2c5-e06eba59817a.png" alt="Portrait of Mark T., a retired investor from Florida" class="testimonial-img">
                            <div>
                                <h5>Mark T.</h5>
                                <div class="text-warning mb-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p class="mb-0">"As a retiree, I needed a reliable income stream. Apex Holdings has provided just that with their Standard Plan. The returns are consistent, and the support team is always there to help."</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="testimonial-card animate__animated" data-animation="fadeInLeft">
                        <div class="d-flex align-items-start">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/78e3d5bc-8c73-4524-84db-be4735960b46.png" alt="Portrait of Linda M., a business owner from Texas" class="testimonial-img">
                            <div>
                                <h5>Linda M.</h5>
                                <div class="text-warning mb-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                                <p class="mb-0">"I was skeptical at first, but after seeing the results from my first investment, I quickly scaled up. The Premium Plan has been a game-changer for my business's cash flow."</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="testimonial-card animate__animated" data-animation="fadeInRight">
                        <div class="d-flex align-items-start">
                            <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/7c0d2054-c0e0-4d65-8e7f-8c912b32f69d.png" alt="Portrait of David K., a young professional from California" class="testimonial-img">
                            <div>
                                <h5>David K.</h5>
                                <div class="text-warning mb-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <p class="mb-0">"The referral program is fantastic! I've earned over $5,000 just by recommending Apex Holdings to friends while my own investments continue to grow. It's a win-win!"</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section">
        <div class="container">
            <h2 class="section-title animate__animated animate__fadeIn">Frequently Asked Questions</h2>
            <div class="row">
                <div class="col-lg-6">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item mb-3 border-0 rounded-3 overflow-hidden shadow-sm animate__animated" data-animation="fadeInUp">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    How do I withdraw my funds?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    You can withdraw funds anytime through your account dashboard. Simply navigate to the "Withdraw" section, enter the amount, select your preferred withdrawal method, and submit your request. Withdrawals are typically processed within 24-48 hours.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3 border-0 rounded-3 overflow-hidden shadow-sm animate__animated" data-animation="fadeInUp" data-delay="0.1s">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    What are the risks involved in investing?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    All investments carry some degree of risk. We provide detailed risk assessments for each plan, with our Premium Plan having the lowest risk profile due to its diversified approach. However, past performance is not indicative of future results, and we recommend only investing what you can afford.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3 border-0 rounded-3 overflow-hidden shadow-sm animate__animated" data-animation="fadeInUp" data-delay="0.2s">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Is there a minimum investment amount?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, each plan has a specific minimum investment amount: $500 for Basic, $1,000 for Standard, and $5,000 for Premium. These minimums help ensure proper portfolio diversification and risk management for all our investors.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="accordion" id="faqAccordion2">
                        <div class="accordion-item mb-3 border-0 rounded-3 overflow-hidden shadow-sm animate__animated" data-animation="fadeInUp" data-delay="0.3s">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    How does the referral program work?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion2">
                                <div class="accordion-body">
                                    Our referral program pays you $100 for every friend who signs up and makes a qualifying deposit using your unique referral link. You'll find your referral link in the "Referral" section of your account. There's no limit to how much you can earn!
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3 border-0 rounded-3 overflow-hidden shadow-sm animate__animated" data-animation="fadeInUp" data-delay="0.4s">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    What payment methods do you accept?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion2">
                                <div class="accordion-body">
                                    We accept bank transfers, credit/debit cards (Visa, Mastercard, American Express), and major cryptocurrencies (Bitcoin, Ethereum, USDT). Some payment methods may have additional fees or processing times.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3 border-0 rounded-3 overflow-hidden shadow-sm animate__animated" data-animation="fadeInUp" data-delay="0.5s">
                            <h2 class="accordion-header" id="headingSix">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                    How is my investment protected?
                                </button>
                            </h2>
                            <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordion2">
                                <div class="accordion-body">
                                    Your investment is protected through multiple layers of security: segregated client accounts, insurance coverage, regular third-party audits, and our ISO 27001 certification for information security. We never use client funds for operational expenses.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section bg-light">
        <div class="container">
            <h2 class="section-title animate__animated animate__fadeIn">Contact Us</h2>
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="contact-form animate__animated" data-animation="fadeInLeft">
                        <h3 class="mb-4">Send Us a Message</h3>
                        <form>
                            <div class="mb-3">
                                <label for="name" class="form-label">Your Name</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" class="form-control" id="subject" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" rows="4" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="ps-lg-5 animate__animated" data-animation="fadeInRight">
                        <h3 class="mb-4">Contact Information</h3>
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <div class="icon-box" style="width: 60px; height: 60px;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                            </div>
                            <div>
                                <h4>Address</h4>
                                <p class="mb-0">123 Investment Lane, Suite 100<br>Finance City, FC 12345, USA</p>
                            </div>
                        </div>
                        <div class="d-flex mb-4">
                            <div class="me-4">
                                <div class="icon-box" style="width: 60px; height: 60px;">
                                    <i class="fas fa-envelope"></i>
                                </div>
                            </div>
                            <div>
                                <h4>Email</h4>
                                <p class="mb-0">support@apexholdings.com<br>info@apexholdings.com</p>
                            </div>
                        </div>
                        <div class="d-flex">
                            <div class="me-4">
                                <div class="icon-box" style="width: 60px; height: 60px;">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                            </div>
                            <div>
                                <h4>Phone</h4>
                                <p class="mb-0">+1 (800) 555-0199 (Toll-Free)<br>+1 (800) 555-0200 (Support)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h4 class="text-white mb-4">Apex Holdings</h4>
                    <p>Your trusted partner for secure and profitable investments. We're committed to helping you achieve your financial goals through smart investment strategies.</p>
                    <div class="d-flex mt-4">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-2 mb-4 mb-md-0">
                    <h5 class="text-white mb-4">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#how-it-works">How It Works</a></li>
                        <li><a href="#plans">Plans</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#testimonials">Testimonials</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-2 mb-4 mb-md-0">
                    <h5 class="text-white mb-4">Legal</h5>
                    <ul class="footer-links">
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Risk Disclosure</a></li>
                        <li><a href="#">AML Policy</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                    </ul>
                </div>
                <div class="col-md-4 col-lg-4">
                    <h5 class="text-white mb-4">Newsletter</h5>
                    <p>Subscribe to our newsletter for the latest updates and investment tips.</p>
                    <form>
                        <div class="input-group mb-3">
                            <input type="email" class="form-control" placeholder="Your Email" required>
                            <button class="btn btn-primary" type="submit">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>
            <hr class="my-4 bg-secondary">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">© 2023 Apex Holdings. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/25ba5d6c-4b2b-4aa1-aa5f-4c2af24233d9.png" alt="Payment method icons including Visa, Mastercard, and Bitcoin" class="img-fluid d-none d-md-inline">
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="btn btn-primary btn-lg rounded-circle back-to-top">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Waypoints for counter animation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
    <!-- Custom JS -->
    <script>
        // Enable Bootstrap tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Navbar background change on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('bg-dark');
                navbar.classList.add('shadow');
            } else {
                navbar.classList.remove('bg-dark');
                navbar.classList.remove('shadow');
            }
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Back to top button
        const backToTopButton = document.querySelector('.back-to-top');
        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTopButton.style.display = 'block';
            } else {
                backToTopButton.style.display = 'none';
            }
        });
        
        // Counter animation with waypoints
        document.addEventListener('DOMContentLoaded', function() {
            const counterElements = document.querySelectorAll('.counter');
            
            counterElements.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const increment = target / 200;
                
                const updateCount = () => {
                    const currentCount = +counter.innerText;
                    
                    if (currentCount < target) {
                        counter.innerText = Math.ceil(currentCount + increment);
                        setTimeout(updateCount, 10);
                    } else {
                        counter.innerText = target;
                    }
                };
                
                const waypoint = new Waypoint({
                    element: counter.closest('.stat-box'),
                    handler: function() {
                        updateCount();
                        this.destroy();
                    },
                    offset: '90%'
                });
            });
        });
        
        // Animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const animateElements = document.querySelectorAll('[data-animation]');
            
            const handleScroll = function() {
                animateElements.forEach(element => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;
                    const delay = element.getAttribute('data-delay') || 0;
                    
                    if (elementPosition < windowHeight - 100) {
                        setTimeout(function() {
                            element.classList.add('animate__animated');
                            element.classList.add(`animate__${element.getAttribute('data-animation')}`);
                        }, delay * 1000);
                    }
                });
            };
            
            // Initial check
            handleScroll();
            
            // Check on scroll
            window.addEventListener('scroll', handleScroll);
        });
        
        // Contact form submission
        const contactForm = document.querySelector('#contact form');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                // In a real application, you would send the form data to the server here
                alert('Thank you for your message! We will get back to you soon.');
                this.reset();
            });
        }
    </script>
</body>
</html>
