<?php
// aboutus.php — FreshCatchMart
// Assumes header.php outputs the <head> and opens <body>, and footer.php closes </body></html>
$siteName = isset($siteName) ? $siteName : 'FreshCatchMart';
?>
<?php include('header.php'); ?>

<main class="about-container">
  <style>
    /* Page-specific styles (move to your main stylesheet if desired) */
    :root{
      --brand:#004f6e;
      --muted:#6b7280;
      --card-bg:#fff;
    }
    .about-container{max-width:1100px;margin:32px auto;padding:0 18px;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;}
    .hero{display:flex;gap:22px;align-items:center;flex-wrap:wrap;padding:22px 0}
    .hero-card{flex:1;min-width:260px;background:linear-gradient(180deg,rgba(255,255,255,0.95),#f8feff);padding:26px;border-radius:12px;box-shadow:0 12px 30px rgba(6,20,30,0.06)}
    .hero h1{margin:0 0 8px;color:var(--brand);font-size:30px;line-height:1.12}
    .lead{margin:0 0 14px;color:var(--muted)}
    .cta-row{display:flex;gap:12px;flex-wrap:wrap}
    .btn{display:inline-block;padding:10px 16px;border-radius:10px;text-decoration:none;font-weight:600}
    .btn-primary{background:var(--brand);color:#fff}
    .btn-outline{border:2px solid var(--brand);color:var(--brand);background:transparent}
    .hero-visual{width:340px;min-width:240px}
    .hero-visual img{width:100%;height:240px;object-fit:cover;border-radius:12px;display:block;box-shadow:0 12px 30px rgba(6,20,30,0.06)}

    .separator{height:1px;background:linear-gradient(90deg,transparent,#e9f3f6,transparent);margin:18px 0;border-radius:1px}
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
    .feature{background:var(--card-bg);padding:18px;border-radius:10px;box-shadow:0 8px 20px rgba(10,20,30,0.04)}
    .values{display:flex;gap:14px;flex-wrap:wrap;margin-top:8px}
    .value{flex:1;min-width:200px;background:linear-gradient(180deg,#fff,#fbfeff);padding:14px;border-radius:10px;box-shadow:0 6px 12px rgba(14,30,40,0.04)}
    .team{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
    .member{background:var(--card-bg);padding:12px;border-radius:10px;text-align:center;box-shadow:0 6px 12px rgba(10,20,30,0.04)}
    .member img{width:96px;height:96px;border-radius:50%;object-fit:cover}
    .testimonial{background:linear-gradient(90deg,#fff,#f8fdff);padding:14px;border-radius:10px}
    @media (max-width:880px){
      .grid{grid-template-columns:1fr}
      .team{grid-template-columns:1fr}
      .hero-visual img{height:200px}
      .hero h1{font-size:24px}
    }
  </style>

  <!-- HERO -->
  <section class="hero" aria-label="Introduction">
    <div class="hero-card" role="region" aria-labelledby="hero-heading">
      <h1 id="hero-heading">Fresh fish. Quality meat. Delivered to your door.</h1>
      <p class="lead">At <?php echo htmlspecialchars($siteName); ?> we partner with trusted fishermen and ethical farms to bring you fresh, traceable seafood and meat — handled with care and delivered chilled.</p>

      <div class="cta-row" role="group" aria-label="Primary actions">
        <a href="guestindex.php" class="btn btn-primary">Shop Fresh Now</a>
        <!-- <a href="contact.php" class="btn btn-outline">Contact Sales</a> -->
      </div>

      <p style="margin-top:10px;color:var(--muted);font-size:13px">Free delivery on orders above &#8377;499 within selected cities.</p>
    </div>

    <div class="hero-visual" aria-hidden="false">
  <img 
    src="assets/hero-fish.jpg" 
    alt="Fresh fish and meat on display"
    style="width:100%; height:100%; object-fit:cover;"
    onerror="this.onerror=null; this.src='../Customer/images/pic.jpg';"
/>


    </div>
  </section>

  <div class="separator" aria-hidden="true"></div>

  <!-- WHO / WHAT -->
  <section aria-label="Who and what we do">
    <div class="grid">
      <article class="feature" aria-labelledby="who-heading">
        <h3 id="who-heading" style="color:var(--brand);margin-top:0">Who we are</h3>
        <p>Founded with a simple idea — make premium, responsibly sourced meat and seafood accessible — <?php echo htmlspecialchars($siteName); ?> connects you directly with suppliers who follow strict quality and hygiene standards. From catch to kitchen, we control every step.</p>
      </article>

      <article class="feature" aria-labelledby="what-heading">
        <h3 id="what-heading" style="color:var(--brand);margin-top:0">What we do</h3>
        <p>We curate the freshest selections, perform rigorous quality checks, pack in temperature-controlled packaging and use fast delivery partners to ensure freshness on arrival. We offer single orders, subscription boxes and bulk options for businesses.</p>
      </article>
    </div>
  </section>

  <!-- VALUES -->
  <section style="margin-top:22px" aria-label="Our values">
    <h2 style="color:var(--brand);margin-bottom:12px">Our values</h2>
    <div class="values">
      <div class="value"><strong>Traceability</strong><p style="margin:8px 0 0;color:var(--muted);font-size:14px">Every product includes origin and handling details.</p></div>
      <div class="value"><strong>Quality first</strong><p style="margin:8px 0 0;color:var(--muted);font-size:14px">We inspect and pack to strict food-safety standards.</p></div>
      <div class="value"><strong>Responsible sourcing</strong><p style="margin:8px 0 0;color:var(--muted);font-size:14px">We partner with suppliers who practice sustainable fishing and humane farming.</p></div>
    </div>
  </section>

  <!-- WHY CHOOSE US -->
  <section style="margin-top:26px" aria-label="Why choose us">
    <h2 style="color:var(--brand);margin-bottom:12px">Why customers choose <?php echo htmlspecialchars($siteName); ?></h2>
    <div class="grid">
      <div class="feature"><h3 style="margin-top:0;color:var(--brand)">Freshness guaranteed</h3><p>Cold chain maintained from supplier to delivery. Easy returns or refunds if you're not satisfied.</p></div>
      <div class="feature"><h3 style="margin-top:0;color:var(--brand)">Expert cuts & cleaning</h3><p>Custom cuts and cleaning available — delivered ready to cook.</p></div>
    </div>
  </section>

 

  <!-- TESTIMONIALS -->
  <section style="margin-top:26px" aria-label="Testimonials">
    <h2 style="color:var(--brand);margin-bottom:12px">What customers say</h2>
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px;">
      <blockquote class="testimonial"><strong>“Unbeatable freshness — delivered right on time.”</strong><cite style="display:block;margin-top:8px;color:var(--muted)">— Ananya, Home Cook</cite></blockquote>
      <blockquote class="testimonial"><strong>“Great for our restaurant — consistent quality and fast bulk deliveries.”</strong><cite style="display:block;margin-top:8px;color:var(--muted)">— Chef Thomas, Seaside Bistro</cite></blockquote>
    </div>
  </section>


</main>

<?php include('footer.php'); ?>
