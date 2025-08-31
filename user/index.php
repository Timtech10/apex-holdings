<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Apex Holdings Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #0c0c0c;
      color: #f1f1f1;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      background-color: #1a1a1a;
      border: none;
      border-radius: 15px;
      color: #fff;
    }
    .card-title {
      font-weight: bold;
    }
    .highlight {
      color: #ffd700; /* gold accent */
    }
    .nav-link.active {
      background-color: #ffd700 !important;
      color: #000 !important;
      border-radius: 10px;
    }
    .table-dark th, .table-dark td {
      vertical-align: middle;
    }
    .chart-box {
      background: #1a1a1a;
      border-radius: 15px;
      padding: 20px;
    }
    .package-card {
      background-color: #2a2a2a;
      border-radius: 15px;
      padding: 20px;
      text-align: center;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold highlight" href="#">Apex Holdings</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="#">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Deposit</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Withdraw</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">

  <!-- Welcome Section -->
  <div class="text-center mb-4">
    <h2 class="highlight">Welcome to Apex Holdings Trading</h2>
    <p class="lead">Empowering individuals to achieve substantial returns through AI-driven strategies and expert market analysis.</p>
  </div>

  <!-- Investment Overview -->
  <div class="row g-4 mb-4">
    <div class="col-md-4">
      <div class="card p-3 text-center">
        <h5 class="card-title">Total Balance</h5>
        <h3 class="highlight">$5,200</h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 text-center">
        <h5 class="card-title">Daily Profit</h5>
        <h3 class="highlight">$275</h3>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card p-3 text-center">
        <h5 class="card-title">Pending Withdrawals</h5>
        <h3 class="highlight">$1,000</h3>
      </div>
    </div>
  </div>

  <!-- Performance and Assets -->
  <div class="row g-4 mb-4">
    <div class="col-md-6">
      <div class="chart-box text-center">
        <h5>Trading Success Rate</h5>
        <h1 class="highlight display-5">98%</h1>
        <p>Proven proprietary trading strategies delivering exceptional results.</p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="chart-box">
        <h5 class="text-center">Multi-Asset Trading Coverage</h5>
        <ul class="list-group list-group-flush mt-3">
          <li class="list-group-item bg-dark text-white">Forex</li>
          <li class="list-group-item bg-dark text-white">Binary Options</li>
          <li class="list-group-item bg-dark text-white">Futures</li>
          <li class="list-group-item bg-dark text-white">Spot Trading</li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Recent Transactions -->
  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title mb-3">Recent Transactions</h5>
      <table class="table table-dark table-hover">
        <thead>
          <tr>
            <th>Date</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>22 Aug 2025</td>
            <td>Deposit</td>
            <td>$500</td>
            <td><span class="badge bg-success">Completed</span></td>
          </tr>
          <tr>
            <td>21 Aug 2025</td>
            <td>Profit</td>
            <td>$50</td>
            <td><span class="badge bg-info">Credited</span></td>
          </tr>
          <tr>
            <td>20 Aug 2025</td>
            <td>Withdrawal</td>
            <td>$100</td>
            <td><span class="badge bg-warning text-dark">Pending</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Strategy Section -->
  <div class="card p-4 mb-4">
    <h4 class="highlight">How We Generate Profits</h4>
    <p>
      Our revenue streams are derived from disciplined trading gains and nominal transaction fees.
      With AI-driven analysis, expert traders, and strict risk management protocols,
      Apex Holdings ensures consistent returns while protecting capital.
    </p>
  </div>

  <!-- Package Overview -->
  <div class="row g-4 mb-4">
    <div class="col-md-12">
      <h4 class="highlight text-center">Investment Packages</h4>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="package-card">
            <h5>Silver Package</h5>
            <p>Investment: $20 - $49</p>
            <p>Daily Earnings: 5%</p>
            <p>Duration: 35 days</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="package-card">
            <h5>Gold Package</h5>
            <p>Investment: $50 - $99</p>
            <p>Daily Earnings: 6%</p>
            <p>Duration: 40 days</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="package-card">
            <h5>Diamond Package</h5>
            <p>Investment: $100 - $199</p>
            <p>Daily Earnings: 6.5%</p>
            <p>Duration: 45 days</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="package-card">
            <h5>Premium Package</h5>
            <p>Investment: $200 - $499</p>
            <p>Daily Earnings: 7.5%</p>
            <p>Duration: 55 days</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="package-card">
            <h5>Executive Package</h5>
            <p>Investment: $500 - $1000</p>
            <p>Daily Earnings: 8%</p>
            <p>Duration: 65 days</p>
          </div>
        </div>
      </div>
      <p class="mt-4">Each package can be recycled unlimited times.</p>
    </div>
  </div>

  <!-- Bonus and Rewards Section -->
  <div class="card p-4 mb-4">
    <h4 class="highlight">Bonuses and Rewards</h4>
    <p>Registration Bonus: $10 (valid for 4 days)</p>
    <p>Withdrawal Charge: 10%</p>
    <h5>Invitation Bonus:</h5>
    <ul>
      <li>Level A: 10% commission</li>
      <li>Level B: 3% commission</li>
      <li>Level C: 1% commission</li>
    </ul>
    <h5>Team Rewards:</h5>
    <ul>
      <li>Invite 10 Level A members: Weekly Salary $15</li>
      <li>Invite 50 Level A members: Weekly Salary $100</li>
      <li>Invite 300 Level A members: Weekly Salary $500</li>
      <li>Invite 1000 Level A members: Weekly Salary $1500</li>
    </ul>
    <p>Other support available for deserving teams to host their members offline and open offices in their region.</p>
  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
