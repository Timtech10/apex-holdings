<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Apex Holdings Investment Program</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: black;
      overflow: hidden;
      position: relative;
      color: white;
    }
    .starry-background {
      position: absolute;
      width: 100%;
      height: 100%;
      background: url('https://example.com/starry-background.gif') no-repeat center center;
      background-size: cover;
      opacity: 0.1;
      z-index: -1;
      animation: moveStars 20s linear infinite;
    }
    @keyframes moveStars {
      from { background-position: 0 0; }
      to { background-position: 100% 100%; }
    }
    header {
      background: url('https://images.unsplash.com/photo-1556157382-97eda2d62296?auto=format&fit=crop&w=1600&q=80') no-repeat center center/cover;
      color: white;
      text-align: center;
      padding: 120px 0;
      position: relative;
    }
    header::after {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.65);
    }
    header .container {
      position: relative;
      z-index: 2;
    }
    .package-card img {
      height: 200px;
      object-fit: cover;
    }
    section {
      padding: 80px 0;
    }
    footer {
      background: #111;
      color: #ccc;
      padding: 40px 0;
    }
    footer a { color: #ccc; text-decoration: none; }
    footer a:hover { color: #fff; }
  </style>
</head>
<body>

<div class="starry-background"></div>

<!-- HERO SECTION -->
<header>
  <div class="container">
    <h1 class="display-4 fw-bold">Apex Holdings Investment Program</h1>
    <p class="lead">Join us to earn daily profits, enjoy bonuses, and grow with our structured investment packages designed for your financial success.</p>
    <a href="#packages" class="btn btn-primary btn-lg mt-3">View Packages</a>
  </div>
</header>

<!-- GENERAL INFO SECTION -->
<section id="info" class="animate__animated animate__fadeIn">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Program Highlights</h2>
    <div class="row justify-content-center">
      <div class="col-md-8">
        <img src="https://example.com/highlights-image.jpg" class="img-fluid mb-4" alt="Program Highlights">
        <ul class="list-group list-group-flush fs-5">
          <li class="list-group-item"><i class="fa fa-check text-success"></i> Registration bonus <strong>$10</strong> (valid for 4 days)</li>
          <li class="list-group-item"><i class="fa fa-check-double text-success"></i> Profit drops every 24 hours</li>
          <li class="list-group-item"><i class="fa fa-check text-success"></i> Daily profit range: <strong>5.5% to 8%</strong></li>
          <li class="list-group-item"><i class="fa fa-check text-success"></i> Minimum deposit: <strong>$20</strong></li>
          <li class="list-group-item"><i class="fa fa-check text-success"></i> Minimum withdrawal: <strong>$2</strong></li>
          <li class="list-group-item"><i class="fa fa-check text-success"></i> Withdrawal charge: <strong>10%</strong></li>
        </ul>
        <p class="mt-3 text-muted text-center">*Profit from bonus can be withdrawn alongside funded profits after 4 days.</p>
      </div>
    </div>
  </div>
</section>

<!-- PACKAGES SECTION -->
<section id="packages" class="bg-light animate__animated animate__fadeIn">
  <div class="container">
    <h2 class="fw-bold text-center mb-5">Investment Packages</h2>
    <img src="https://example.com/packages-image.jpg" class="img-fluid mb-4" alt="Investment Packages">
    <div class="row g-4">

      <!-- Silver -->
      <div class="col-md-4">
        <div class="card package-card shadow border-0">
          <img src="https://images.unsplash.com/photo-1631869076167-dc609c53489e?auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Silver Package">
          <div class="card-body text-center">
            <h4 class="fw-bold">Silver Package</h4>
            <p>Deposit: <strong>$20 - $49</strong></p>
            <p>Daily Earning: <strong>5%</strong></p>
            <p>Duration: <strong>35 days</strong></p>
            <p class="mt-2">Ideal for beginners looking to start their investment journey with minimal risk and steady returns.</p>
          </div>
        </div>
      </div>

      <!-- Gold -->
      <div class="col-md-4">
        <div class="card package-card shadow border-0">
          <img src="https://images.unsplash.com/photo-1581092334671-b8ef2bcce1b1?auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Gold Package">
          <div class="card-body text-center">
            <h4 class="fw-bold">Gold Package</h4>
            <p>Deposit: <strong>$50 - $99</strong></p>
            <p>Daily Earning: <strong>6%</strong></p>
            <p>Duration: <strong>40 days</strong></p>
            <p class="mt-2">Perfect for those who want to increase their earnings with a moderate investment and enjoy higher returns.</p>
          </div>
        </div>
      </div>

      <!-- Diamond -->
      <div class="col-md-4">
        <div class="card package-card shadow border-0">
          <img src="https://images.unsplash.com/photo-1554224155-3a586e6e5e9a?auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Diamond Package">
          <div class="card-body text-center">
            <h4 class="fw-bold">Diamond Package</h4>
            <p>Deposit: <strong>$100 - $199</strong></p>
            <p>Daily Earning: <strong>6.5%</strong></p>
            <p>Duration: <strong>45 days</strong></p>
            <p class="mt-2">A great choice for serious investors looking for higher returns and a longer investment duration.</p>
          </div>
        </div>
      </div>

      <!-- Premium -->
      <div class="col-md-6">
        <div class="card package-card shadow border-0">
          <img src="https://images.unsplash.com/photo-1610465299995-3bdb59f6a94d?auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Premium Package">
          <div class="card-body text-center">
            <h4 class="fw-bold">Premium Package</h4>
            <p>Deposit: <strong>$200 - $499</strong></p>
            <p>Daily Earning: <strong>7.5%</strong></p>
            <p>Duration: <strong>55 days</strong></p>
            <p class="mt-2">Designed for investors who want to maximize their profits with a substantial investment.</p>
          </div>
        </div>
      </div>

      <!-- Executive -->
      <div class="col-md-6">
        <div class="card package-card shadow border-0">
          <img src="https://images.unsplash.com/photo-1592833157331-25d4d8892171?auto=format&fit=crop&w=800&q=80" class="card-img-top" alt="Executive Package">
          <div class="card-body text-center">
            <h4 class="fw-bold">Executive Package</h4>
            <p>Deposit: <strong>$500 - $1000</strong></p>
            <p>Daily Earning: <strong>8%</strong></p>
            <p>Duration: <strong>65 days</strong></p>
            <p class="mt-2">The ultimate package for high-stakes investors seeking substantial returns and exclusive benefits.</p>
          </div>
        </div>
      </div>

    </div>
    <p class="text-center mt-4 text-muted">*All packages can be recycled unlimited times.</p>
  </div>
</section>

<!-- INVITATION BONUS SECTION -->
<section id="invitation" class="animate__animated animate__fadeIn">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Invitation & Team Rewards</h2>
    <img src="https://example.com/invitation-image.jpg" class="img-fluid mb-4" alt="Invitation Rewards">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <ul class="list-group fs-5">
          <li class="list-group-item"><strong>Level A:</strong> 10% commission on referrals</li>
          <li class="list-group-item"><strong>Level B:</strong> 3% commission on referrals</li>
          <li class="list-group-item"><strong>Level C:</strong> 1% commission on referrals</li>
        </ul>
        <h4 class="mt-4 fw-bold text-center">Team Weekly Rewards</h4>
        <ul class="list-group fs-5">
          <li class="list-group-item">Invite 10 Level A members → Weekly salary <strong>$15</strong></li>
          <li class="list-group-item">Invite 50 Level A members → Weekly salary <strong>$100</strong></li>
          <li class="list-group-item">Invite 300 Level A members → Weekly salary <strong>$500</strong></li>
          <li class="list-group-item">Invite 1000 Level A members → Weekly salary <strong>$1500</strong></li>
        </ul>
        <p class="mt-3 text-muted text-center">Other supports are available for deserving teams to host offline events and open regional offices.</p>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="text-center">
  <div class="container">
    <p>&copy; 2025 Apex Holdings. All Rights Reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Smooth scrolling
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      document.querySelector(this.getAttribute('href')).scrollIntoView({
        behavior: 'smooth'
      });
    });
  });
</script>
</body>
</html>
