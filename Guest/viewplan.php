<?php
// plan.php

include_once("header.php");
include_once("../dboperation.php");

$obj = new dboperation();
$sql = "SELECT * FROM tbl_plan ORDER BY amount ASC";
$result = $obj->executequery($sql);
$shopownerid = isset($_GET['shopowner_id']) ? intval($_GET['shopowner_id']) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Choose Your Plan - Fish & Meat Mart</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />

  <style>
    :root {
      --brand-primary: #004f6e;
      --brand-accent: #1eb854;
      --brand-bg: #f6fbfc;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--brand-bg);
      color: #333;
    }

    .section-title h2 {
      font-weight: 700;
      color: var(--brand-primary);
      font-size: 2.3rem;
    }

    .section-title p {
      color: #666;
    }

    /* Container adjustments for equal height */
    .pricing .row {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
    }

    .pricing .col-lg-4 {
      display: flex;
    }

    .pricing-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      padding: 45px 25px;
      text-align: center;
      position: relative;
      transition: all 0.4s ease-in-out;
      overflow: visible;
      width: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .pricing-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 28px rgba(0, 79, 110, 0.25);
    }

    .pricing-card.featured {
      border: 3px solid var(--brand-accent);
      z-index: 2;
    }

    .pricing-card.featured::before {
      content: "Most Popular";
      position: absolute;
      top: -14px;
      left: 50%;
      transform: translateX(-50%);
      background: var(--brand-accent);
      color: #fff;
      padding: 6px 20px;
      font-size: 14px;
      font-weight: 600;
      border-radius: 50px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.15);
      z-index: 5;
    }

    .pricing-card h3 {
      font-weight: 700;
      color: var(--brand-primary);
      margin-bottom: 12px;
      font-size: 1.4rem;
    }

    .pricing-card h4 {
      font-size: 36px;
      color: var(--brand-accent);
      font-weight: 700;
      margin: 10px 0;
    }

    .pricing-card h4 span {
      display: block;
      font-size: 15px;
      font-weight: 400;
      color: #555;
    }

    .pricing-card ul {
      list-style: none;
      padding: 0;
      margin: 25px 0;
      text-align: left;
      flex-grow: 1;
    }

    .pricing-card ul li {
      margin: 10px 0;
      font-size: 15px;
      color: #444;
    }

    .pricing-card ul li i {
      color: var(--brand-accent);
      margin-right: 8px;
    }

    .buy-btn {
      background: linear-gradient(45deg, var(--brand-primary), var(--brand-accent));
      color: #fff;
      padding: 10px 30px;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
      display: inline-block;
      margin-top: auto;
    }

    .buy-btn:hover {
      background: linear-gradient(45deg, var(--brand-accent), var(--brand-primary));
      transform: scale(1.05);
      color: #fff;
    }

    .icon {
      margin-bottom: 15px;
    }

    .icon i {
      font-size: 40px;
      color: var(--brand-primary);
      background: #eaf7f0;
      border-radius: 50%;
      padding: 15px;
      width: 70px;
      height: 70px;
      line-height: 40px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    /* Gradient backgrounds */
    .basic-card { background: linear-gradient(180deg, #ffffff, #f0f9ff); }
    .advanced-card { background: linear-gradient(180deg, #ffffff, #f9fff3); }
    .premium-card { background: linear-gradient(180deg, #ffffff, #fff6f0); }

  </style>
</head>
<body>

  <section id="pricing" class="pricing section py-5">
    <div class="container section-title text-center mb-5" data-aos="fade-up">
      <h2>Choose Your Plan</h2>
      <p>Find the best plan that fits your business goals and budget.</p>
    </div>

    <div class="container">
      <div class="row justify-content-center g-4" data-aos="zoom-in" data-aos-delay="100">
        <?php 
        if ($result->num_rows > 0): 
          $count = 0;
          while ($row = $result->fetch_assoc()):
            $count++;
            $plan_name = strtolower($row['plan_name']);
            $featured = ($count == 2) ? 'featured' : '';

            // Assign style and features based on plan name
            if (strpos($plan_name, 'basic') !== false) {
              $cardClass = 'basic-card';
              $icon = '<i class="fas fa-fish"></i>';
              $features = [
                'Up to 20 Product Listings',
                'Standard Customer Support',
                'Basic Analytics Dashboard',
                'Secure Payment Integration'
              ];
            } elseif (strpos($plan_name, 'advanced') !== false) {
              $cardClass = 'advanced-card';
              $icon = '<i class="fas fa-rocket"></i>';
              $features = [
                'Access to all features',
                '24/7 Priority Support',
                'Advanced Sales Analytics',
                'Promotional Tools & Ads',
                'Dedicated Account Manager'
              ];
            } elseif (strpos($plan_name, 'premium') !== false) {
              $cardClass = 'premium-card';
              $icon = '<i class="fas fa-crown"></i>';
              $features = [
                'Access to all features',
                'Priority Home Page Display',
                'Premium Customer Insights',
                'Personalized Growth Reports',
                'Exclusive Marketing Campaigns'
              ];
            } else {
              $cardClass = '';
              $icon = '<i class="bi bi-gem"></i>';
              $features = [
                'Access to all features',
                'Standard Support',
                'Analytics Overview'
              ];
            }
        ?>
            <div class="col-lg-4 col-md-6 d-flex">
              <div class="pricing-card <?php echo $featured . ' ' . $cardClass; ?>">
                <div class="icon"><?php echo $icon; ?></div>
                <h3><?php echo htmlspecialchars($row['plan_name']); ?></h3>
                <h4>
                  ₹<?php echo htmlspecialchars($row['amount']); ?>
                  <span>for <?php echo htmlspecialchars($row['days']); ?> days</span>
                </h4>

                <ul>
                  <?php foreach ($features as $f): ?>
                    <li><i class="bi bi-check-circle-fill"></i> <?php echo $f; ?></li>
                  <?php endforeach; ?>
                </ul>

                <a href="planpayment.php?shopowner_id=<?php echo $shopownerid; ?>&plan_id=<?php echo $row['plan_id']; ?>" class="buy-btn">
                  Select Plan
                </a>
              </div>
            </div>
        <?php 
          endwhile;
        else: 
        ?>
          <div class="col-12 text-center">
            <p>No plans available at the moment.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php include_once("footer.php"); ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>AOS.init();</script>
</body>
</html>
