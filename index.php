<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
redirect_preferred_lang('');

$pagePath = '';
$pageTitle = t('meta.home_title');
$pageDescription = t('meta.home_desc');
$activeNav = 'home';

$categories = db()->query('SELECT * FROM service_categories ORDER BY sort_order, id')->fetchAll();
$services = db()->query('SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
$byCat = [];
foreach ($services as $service) {
    $byCat[(int) $service['category_id']][] = $service;
}
$posts = db()->query(
    'SELECT p.*, c.slug AS cat_slug, c.name_en AS cat_name_en, c.name_ar AS cat_name_ar, c.icon AS cat_icon
     FROM blog_posts p
     JOIN blog_categories c ON c.id = p.category_id
     WHERE p.is_published = 1 AND (p.published_at IS NULL OR p.published_at <= NOW())
     ORDER BY p.published_at DESC, p.id DESC
     LIMIT 3'
)->fetchAll();

$animals = [
    ['cat', '🐱', 'companion'],
    ['dog', '🐶', 'companion'],
    ['bird', '🐦', 'companion'],
    ['camel', '🐪', 'livestock'],
    ['horse', '🐴', 'livestock'],
    ['cattle', '🐄', 'livestock'],
    ['goat', '🐐', 'livestock'],
    ['sheep', '🐑', 'livestock'],
    ['Exotics', '🐢', 'exotics'],
];
require __DIR__ . '/includes/header.php';
?>
<style>.animal-row {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    list-style: none;
    padding: 0;
}

.animal-row li a {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    color: inherit;
    border-top-left-radius: 60px;
    border-top-right-radius: 60px;
}

.animal-image {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 50%;
    display: block;
}

@media (max-width: 600px) {
    .animal-row {
        gap: 14px;
        justify-content: center;
    }

    .animal-image {
        width: 65px;
        height: 65px;
    }
}


.home-clinic { --hc-green:#2c5a40; font-family:inherit; color:inherit; line-height:1.75; }
.home-clinic *, .home-clinic *::before, .home-clinic *::after { box-sizing:border-box; }
.home-clinic .hc-wrap { width:100%; max-width:1296px; margin:0 auto; padding:16px;background:#fff;border-radius:5px }
.home-clinic section { margin:0 0 3.5rem; }
.home-clinic h2 { margin:0 0 1rem; font-size:1.7rem; line-height:1.3; color:var(--hc-green); }
.home-clinic h3 { margin:0 0 .5rem; font-size:1.2rem; line-height:1.35; color:var(--hc-green); }
.home-clinic p { margin:0 0 1rem; }
.home-clinic ul { margin:0 0 1rem; padding-left:1.2rem; }
.home-clinic li { margin-bottom:.3rem; }
.home-clinic a { color:var(--hc-green); }

/* top line */
.home-clinic .hc-top { display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:.75rem 1.5rem; margin:1.5rem 0 3rem; }
.home-clinic .hc-motto { margin:0; font-weight:700; letter-spacing:.14em; color:var(--hc-green); }
.home-clinic .hc-btn { display:inline-block; padding:.65rem 1.4rem; font-weight:700; text-decoration:none; color:#fff !important; background:var(--hc-green); border-radius:4px; }

/* columns */
.home-clinic .hc-cols { display:grid; gap:2rem 2.5rem; }
.home-clinic .hc-cols-3 { grid-template-columns:repeat(3,1fr); }
.home-clinic .hc-cols-2 { grid-template-columns:repeat(2,1fr); }

/* photos */
.home-clinic .hc-photos { display:grid; grid-template-columns:repeat(5,1fr); gap:.75rem; margin-top:1.25rem; }
.home-clinic .hc-photos img { display:block; width:100%; aspect-ratio:3/4; object-fit:cover; }

.home-clinic .hc-lead { font-size:1.1rem; font-weight:700; color:var(--hc-green); }
.home-clinic .hc-center { text-align:center; }
.home-clinic .hc-plain-list { list-style:none; padding:0; }
.home-clinic .hc-plain-list li { margin-bottom:.6rem; }
.home-clinic blockquote { margin:0; }
.home-clinic blockquote p { font-style:italic; }
.home-clinic blockquote footer { font-weight:700; }

@media (max-width: 767.98px) {
  .home-clinic .hc-cols-3, .home-clinic .hc-cols-2 { grid-template-columns:1fr; }
  .home-clinic .hc-photos { grid-template-columns:repeat(2,1fr); }
  .home-clinic section { margin-bottom:2.5rem; }
  .home-clinic h2 { font-size:1.45rem; }
}

</style>
<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow">VETERINARY CLINIC – DQTEST LLC  AL BURAYMI · SULTANATE OF OMAN</p>
            <h1>
                <span class="slogan">Enrich  • Prevention • Health</span>
                <!--<span class="tagline">Companion Animals</span>-->
            </h1>
            <p class="lead-text">We belive in relieving pain and suffering in any Species – Great and Small ,adhere firmly to standard expertise treatments irrespective of the Species presented to our Clinic with atmost love and compassion.</p>
            <div class="hero-actions">
                <a class="btn btn-brand" href="https://dataduck.in/client-project/veterinary-clinic/en/contact#appointment" data-bs-toggle="modal" data-bs-target="#appointmentModal">
                    <i class="bi bi-calendar2-heart" aria-hidden="true"></i>
                    Book appointment                </a>
                <a class="btn btn-line" href="https://wa.me/96899349915?text=Veterinary%20Clinic%20%E2%80%93%20DQTEST" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                    WhatsApp the clinic                </a>
            </div>
        </div>
        <div class="hero-stage" aria-hidden="true">
            <span class="orb orb-a"></span>
            <span class="orb orb-b"></span>
            <img class="float-logo cat" src="https://dataduck.in/client-project/veterinary-clinic/assets/img/l1.jpg" alt="" width="150" height="150">
            <img class="float-logo camel" src="https://dataduck.in/client-project/veterinary-clinic/assets/img/l2.jpg" alt="" width="150" height="150">
            <img class="float-logo horse" src="https://dataduck.in/client-project/veterinary-clinic/assets/img/l3.jpg" alt="" width="150" height="150">
            <ul class="hero-pills">
                <li><i class="bi bi-heart"></i> Companion Animal</li>
                <li><i class="bi bi-moon"></i> Exotic</li>
                <li><i class="bi bi-heart"></i> Livestock</li>
            </ul>
        </div>
    </div>
    <div class="container">
        <h2 class="visually-hidden">Who we care for</h2>
        <ul class="animal-row">
    <li>
        <a href="/client-project/veterinary-clinic/en/services#companion">
            <img src="../assets/img/a1.png"
                 alt="Cat" class="animal-image">
            <span>Cats</span>
        </a>
    </li>

    <li>
        <a href="/client-project/veterinary-clinic/en/services#companion">
            <img src="../assets/img/a2.png"
                 alt="Dog" class="animal-image">
            <span>Dogs</span>
        </a>
    </li>

    <li>
        <a href="/client-project/veterinary-clinic/en/services#companion">
            <img src="../assets/img/a3.png"
                 alt="Bird" class="animal-image">
            <span>Birds</span>
        </a>
    </li>

    <li>
        <a href="/client-project/veterinary-clinic/en/services#livestock">
            <img src="../assets/img/a4.png"
                 alt="Camel" class="animal-image">
            <span>Camels</span>
        </a>
    </li>

    <li>
        <a href="/client-project/veterinary-clinic/en/services#livestock">
            <img src="../assets/img/a5.png"
                 alt="Horse" class="animal-image">
            <span>Horses</span>
        </a>
    </li>

    <li>
        <a href="/client-project/veterinary-clinic/en/services#livestock">
            <img src="../assets/img/a6.png"
                 alt="Cattle" class="animal-image">
            <span>Cows</span>
        </a>
    </li>
    
     <li>
        <a href="/client-project/veterinary-clinic/en/services#livestock">
            <img src="../assets/img/a7.png"
                 alt="Sheep" class="animal-image">
            <span>Sheep</span>
        </a>
    </li>

    <li>
        <a href="/client-project/veterinary-clinic/en/services#livestock">
            <img src="../assets/img/a8.png"
                 alt="Goat" class="animal-image">
            <span>Goats</span>
        </a>
    </li>

   

    <li>
        <a href="/client-project/veterinary-clinic/en/services#exotics">
            <img src="../assets/img/a9.png"
                 alt="Exotic Pets" class="animal-image">
            <span>Exotic Pets</span>
        </a>
    </li>
</ul>
    </div>
</section>

<section class="section" aria-labelledby="pillars-title">
    <div class="container">
        <!--<p class="eyebrow"><?= e(setting('slogan')) ?></p>-->
        <p class="eyebrow">ENRICH · PREVENT · HEAL</p>
        <h2 id="pillars-title"><?= e(t('home.pillars_title')) ?></h2>
        <p class="lead-text"><?= e(t('home.pillars_lead')) ?></p>

        <div class="accordion pillars-accordion mt-4" id="pillarsAccordion">
            <?php foreach (lang('home.pillars') as $i => $pillar):
                $isProtect = ($pillar['title'] === 'Protect' || $pillar['title'] === 'نحمي');
                $tone      = $isProtect ? 'blush' : 'mist';
                $headingId = 'pillarHeading' . $i;
                $collapseId = 'pillarCollapse' . $i;
                $isFirst   = ($i === 0);
            ?>
                <div class="accordion-item pillar-card <?= $tone ?>">
                    <h3 class="accordion-header" id="<?= $headingId ?>">
                        <button
                            class="accordion-button <?= $isFirst ? '' : 'collapsed' ?>"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#<?= $collapseId ?>"
                            aria-expanded="<?= $isFirst ? 'true' : 'false' ?>"
                            aria-controls="<?= $collapseId ?>">
                            <span class="icon-bubble me-3">
                                <i class="bi <?= e($pillar['icon']) ?>" aria-hidden="true"></i>
                            </span>
                            <span class="pillar-title"><?= e($pillar['title']) ?></span>
                        </button>
                    </h3>
                    <div
                        id="<?= $collapseId ?>"
                        class="accordion-collapse collapse <?= $isFirst ? 'show' : '' ?>"
                        aria-labelledby="<?= $headingId ?>"
                        data-bs-parent="#pillarsAccordion">
                        <div class="accordion-body">
                            <p class="mb-0"><?= nl2br(e($pillar['text'])) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!--<section class="section" aria-labelledby="services-title">
    <div class="container">
        <h2 id="services-title"><?= e(t('home.services_title')) ?></h2>
        <p class="lead-text"><?= e(t('home.services_lead')) ?></p>
        <div class="row g-4 mt-1">
            <?php foreach ($categories as $category): ?>
                <?php $isHerd = $category['slug'] === 'livestock'; ?>
                <div class="col-lg-6">
                    <div class="split-panel <?= $isHerd ? 'herd' : 'pets' ?>" id="<?= e($category['slug']) ?>">
                        <div class="panel-head">
                            <?php if ($isHerd): ?>
                                <?= picture('img/logo-camel.png', '', 72, 'panel-mark') ?>
                            <?php else: ?>
                                <?= picture('img/logo-cat.png', '', 72, 'panel-mark') ?>
                            <?php endif; ?>
                            <div>
                                <h3 class="mb-1"><?= e(localized($category, 'name')) ?></h3>
                                <p class="mb-0"><?= e($isHerd ? t('home.livestock_text') : t('home.pets_text')) ?></p>
                            </div>
                        </div>
                        <ul class="service-list">
                            <?php foreach (array_slice($byCat[(int) $category['id']] ?? [], 0, 4) as $service): ?>
                                <li>
                                    <a href="<?= e(url('services/' . $service['slug'])) ?>">
                                        <i class="bi <?= e(safe_icon((string) $service['icon'])) ?>" aria-hidden="true"></i>
                                        <span><?= e(localized($service, 'title')) ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <p class="mt-3 mb-0">
                            <a class="btn btn-brand" href="<?= e(url('services')) ?>#<?= e($category['slug']) ?>">
                                <?= e($isHerd ? t('home.see_livestock') : t('home.see_pets')) ?>
                            </a>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="why-title">
    <div class="container">
        <h2 id="why-title"><?= e(t('home.why_title')) ?></h2>
        <p class="lead-text"><?= e(t('home.why_lead')) ?></p>
        <div class="row g-4 mt-1">
            <?php foreach (lang('home.why') as $item): ?>
                <div class="col-md-6 col-xl-3">
                    <article class="soft-card why-card">
                        <div class="icon-bubble"><i class="bi <?= e($item['icon']) ?>" aria-hidden="true"></i></div>
                        <h3><?= e($item['title']) ?></h3>
                        <p class="mb-0"><?= e($item['text']) ?></p>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>-->


<div class="home-clinic">
<div class="hc-wrap">

  <div class="hc-top">
    <p class="hc-motto">ENRICH · PREVENTION · HEALTH</p>
    <a class="hc-btn" href="https://wa.me/96899349915" target="_blank" rel="noopener">WhatsApp – Book Appointment</a>
  </div>

  <section aria-labelledby="hc-promise-title">
    <h2 id="hc-promise-title">Our promise at every visit, to every visitor</h2>
    <p>
      Whether your visit is for a general check-up or a life-threatening emergency, our dedicated and efficient
      staff will attend to you with the utmost importance and care. We are committed to doing everything necessary
      to provide the highest standard of medical attention, valuing every life entrusted to us. With compassion,
      dedication, and unwavering effort, we strive to give our very best in the interest, welfare, and well-being
      of every person brought into our care.
    </p>
  </section>

  <section aria-label="Enrich, Prevention, Health">
    <div class="hc-cols hc-cols-3">
      <article>
        <h2>Enrich</h2>
        <p>
          We believe it is our foremost responsibility to keep every owner or caregiver fully informed about the
          condition and well-being of the individual under our care. By providing accurate, up-to-date, and relevant
          information, we empower caregivers to better understand the situation, evaluate available options, and make
          informed decisions.
        </p>
        <p>
          Our technical and medical staff are committed to communicating clearly and effectively, using simple, easily
          understandable language free from unnecessary jargon. We recognize that clear communication is essential to
          building trust and ensuring the best possible outcomes.
        </p>
        <p>
          Our goal is to deliver the most current and meaningful information that directly supports the health,
          welfare, and quality of life of those entrusted to our care. Through transparency, expertise, and compassion,
          we strive to partner with caregivers in achieving the best possible well-being for every individual.
        </p>
      </article>

      <article>
        <h2>Prevention</h2>
        <p>
          Prevention is a vital practice that should be embraced from the very beginning of ownership and continued
          throughout every stage of growth, development, performance, and aging. A proactive approach to preventive
          care plays a crucial role in ensuring optimal health, well-being, and quality of life.
        </p>
        <p>
          We provide comprehensive counseling and guidance on primary vaccinations, nutrition and feeding, housing,
          husbandry, maintenance, hygiene, and overall health management. Our recommendations are tailored to the
          specific needs of each species and individual, with a strong emphasis on minimizing stress and promoting
          physical and emotional well-being.
        </p>
        <p>
          Our team is committed to delivering clear, practical, and easy-to-understand advice, ensuring that caregivers
          and owners have the knowledge and confidence to make informed decisions for the health and welfare of those
          entrusted to their care.
        </p>
      </article>

      <article>
        <h2>Health</h2>
        <p>
          Our ultimate aim is to provide the highest quality healthcare to keep your loved one in the best possible
          health throughout their life. Our dedicated team explores every available option and utilizes the best
          resources and treatments to promote healing, recovery, and long-term well-being.
        </p>
        <p>
          We focus on delivering timely and effective care, striving to achieve the earliest possible recovery while
          ensuring the comfort and dignity of every patient during and after treatment. Through comprehensive pre-care
          and post-care support, we are committed to maintaining and enhancing health at every stage of life.
        </p>
      </article>
    </div>
  </section>

  <section aria-labelledby="hc-roof-title">
    <h2 id="hc-roof-title">Pets, Livestock, Camels &amp; Horses and Exotics – all under one roof.</h2>
    <div class="hc-photos">
      <img src="../assets/img/services/cons-dog.jpg" alt="Dog being examined" loading="lazy">
      <img src="../assets/img/services/cons-cat.jpg" alt="Cat being examined" loading="lazy">
      <img src="../assets/img/services/cons-birds.jpg" alt="Parrot being examined" loading="lazy">
      <img src="../assets/img/services/cons-livestock.jpg" alt="Livestock examination" loading="lazy">
      <img src="../assets/img/services/cons-horse.jpg" alt="Horse and foal" loading="lazy">
    </div>
  </section>

  <section aria-labelledby="hc-companion-title">
    <h2 id="hc-companion-title">Companion Animals and Birds</h2>
    <p>Comprehensive health care for <strong>Dogs, Cats, Parrots and Falcons</strong>, covering:</p>
    <ul>
      <li>General health check</li>
      <li>Routine vaccinations</li>
      <li>Routine dental works</li>
      <li>Health certificate and travel documentation</li>
      <li>Microchipping and ID certificates</li>
      <li>Deworming programs</li>
      <li>Medical and surgical treatments</li>
      <li>Physiotherapy</li>
      <li>Imaging and radiography</li>
      <li>In-house laboratory and pharmacy</li>
    </ul>
  </section>

  <section aria-labelledby="hc-livestock-title">
    <h2 id="hc-livestock-title">Livestock – Horses and Camels, Cattle, Sheep and Goats</h2>
    <p class="hc-lead">Strategic Livestock Healthcare – Protecting Animal Health, Welfare, and Performance for Life</p>
    <p>
      At the heart of every successful livestock operation is a healthy, productive animal. Our Strategic Livestock
      Healthcare Program is designed to provide comprehensive veterinary care that safeguards animal health, enhances
      welfare, and maximizes productivity throughout every stage of life.
    </p>

    <div class="hc-cols hc-cols-2" style="margin-top:2rem">
      <article>
        <h3>Farm Health &amp; Herd Management</h3>
        <p>Regular, organized farm visits allow us to monitor herd health, identify potential problems early, and develop customized health strategies for your operation.</p>
        <ul>
          <li>Scheduled farm visits and veterinary consultations</li>
          <li>Comprehensive herd health programs</li>
          <li>Disease prevention and control</li>
          <li>Health and productivity monitoring</li>
          <li>Professional livestock management advice</li>
        </ul>
      </article>

      <article>
        <h3>Laboratory &amp; Diagnostic Services</h3>
        <p>Timely and accurate diagnosis is essential for effective treatment and disease prevention.</p>
        <ul>
          <li>Full laboratory diagnostic services</li>
          <li>Ministry-approved Brucellosis testing</li>
          <li>Disease screening and monitoring</li>
          <li>Health certification support</li>
        </ul>
      </article>

      <article>
        <h3>Preventive Healthcare Programs</h3>
        <p>We focus on prevention to reduce disease risks and maintain peak animal performance.</p>
        <ul>
          <li>Routine vaccination programs</li>
          <li>Strategic deworming schedules</li>
          <li>Preventive health assessments</li>
          <li>Biosecurity recommendations</li>
        </ul>
      </article>

      <article>
        <h3>Reproductive &amp; Fertility Services</h3>
        <p>Our specialized reproductive management programs help maximize breeding efficiency and reproductive success.</p>
        <ul>
          <li>Reproduction control and breeding management</li>
          <li>Fertility evaluations and breeding soundness examinations</li>
          <li>Pregnancy and reproductive monitoring</li>
          <li>Infertility diagnosis and treatment</li>
        </ul>
      </article>

      <article>
        <h3>Camel &amp; Equine Reproductive Care</h3>
        <p>Specialized services designed to support breeding and fertility performance in camels and horses.</p>
        <ul>
          <li>Regular fertility examinations</li>
          <li>Infertility treatment programs</li>
          <li>Breeding management consultations</li>
          <li>Reproductive health optimization</li>
        </ul>
      </article>

      <article>
        <h3>Young Animal Care</h3>
        <p>Healthy beginnings create productive futures.</p>
        <ul>
          <li>Neonatal and young animal healthcare</li>
          <li>Growth and development monitoring</li>
          <li>Preventive health programs</li>
          <li>Vaccination and disease protection</li>
        </ul>
      </article>

      <article>
        <h3>Performance &amp; Sports Medicine</h3>
        <p>Helping racing and performance animals reach their full potential.</p>
        <ul>
          <li>Routine racing performance assessments for camels and horses</li>
          <li>Soundness examinations</li>
          <li>Performance enhancement consultations</li>
          <li>Early detection and management of performance-limiting conditions</li>
        </ul>
      </article>

      <article>
        <h3>Certification &amp; Transportation Services</h3>
        <p>Professional veterinary certification services for animal movement and trade.</p>
        <ul>
          <li>Pre-sale health examinations</li>
          <li>Pre-purchase veterinary evaluations</li>
          <li>Health and fitness certificates</li>
          <li>Federal travel and transportation documentation</li>
          <li>Compliance support for domestic and international animal movement</li>
        </ul>
      </article>
    </div>

    <h3 style="margin-top:2.5rem">We are chosen for</h3>
    <ul>
      <li>Experienced large animal veterinary professionals</li>
      <li>Comprehensive preventive and reproductive healthcare</li>
      <li>Specialized expertise in camels and horses</li>
      <li>Ministry-approved laboratory testing services</li>
      <li>On-farm veterinary support and herd health management</li>
      <li>Commitment to animal welfare, productivity, and profitability</li>
    </ul>
    <p class="hc-lead">Your Trusted Partner in Livestock Health</p>
  </section>

  <section aria-labelledby="hc-right-title">
    <h2 id="hc-right-title">You have reached the right place</h2>
    <ul>
      <li>Al Buraymi is a border town and is bubbling with a population of pets, livestock, camels and horses, with added interest in exotics as pets. We are right there to attend every need of yours.</li>
      <li>Arabic and English – we understand your language and feelings.</li>
      <li>Every species covered under one umbrella of professional care. You do not need a different clinic for the house cat and the goats. Tell us who is coming and we prepare for them.</li>
      <li>We bring our services to the door for farm animals.</li>
      <li>Our compassionate outlook, health and welfare of the being under care is our core interest.</li>
      <li>Our enriching approach keeps you well informed ahead of a problem.</li>
      <li>For emergency calls, we are there when you need us the most.</li>
    </ul>
  </section>

  <section aria-labelledby="hc-voices-title">
    <h2 id="hc-voices-title">How our clients feel about us</h2>
    <div class="hc-cols hc-cols-3">
      <blockquote>
        <p>“They talked to my daughter as carefully as they talked to me, and our cat left calmer than she arrived.”</p>
        <footer>Amina, Cat owner, Al Buraymi</footer>
      </blockquote>
      <blockquote>
        <p>“The farm visit was organised, the camels were handled quietly, and I understood the vaccine plan before they packed up.”</p>
        <footer>Said, Camel keeper</footer>
      </blockquote>
      <blockquote>
        <p>“We brought a goat that had gone off her feed. They explained the signs to watch, without rushing us.”</p>
        <footer>Maha, Family flock</footer>
      </blockquote>
    </div>
  </section>

  <section aria-labelledby="hc-contact-title">
    <h2 id="hc-contact-title">Call on us, visit us for more details / appointments</h2>
    <p>Call, send a WhatsApp message, or leave a note.</p>
    <p>
      <a href="tel:+96899349915"><strong>+968 99349915</strong></a>
      &nbsp;·&nbsp;
      <a href="https://wa.me/96899349915" target="_blank" rel="noopener">WhatsApp</a>
    </p>
    <p><strong>VETERINARY CLINIC – DQTEST LLC</strong><br>P.O. Box 182, P.C. 512, Al Buraymi, Oman</p>
  </section>

</div>
</div>



<section class="section" aria-labelledby="blog-title">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
                <h2 id="blog-title"><?= e(t('home.blog_title')) ?></h2>
                <p class="lead-text mb-0"><?= e(t('home.blog_lead')) ?></p>
            </div>
            <a class="btn btn-line" href="<?= e(url('blog')) ?>"><?= e(t('home.blog_all')) ?></a>
        </div>
        <div class="row g-4 mt-1">
            <?php foreach ($posts as $post): ?>
                <div class="col-md-4">
                    <?php require __DIR__ . '/includes/post-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="stories-title">
    <div class="container">
        <h2 id="stories-title"><?= e(t('home.stories_title')) ?></h2>
        <p class="small-note"><?= e(t('home.stories_note')) ?></p>
        <div class="row g-4">
            <?php foreach (lang('home.stories') as $story): ?>
                <div class="col-md-4">
                    <figure class="soft-card quote-card">
                        <i class="bi bi-quote" aria-hidden="true"></i>
                        <blockquote><p><?= e($story['quote']) ?></p></blockquote>
                        <figcaption>
                            <?= e($story['name']) ?>
                            <span><?= e($story['detail']) ?></span>
                        </figcaption>
                    </figure>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="visit-title">
    <div class="container">
        <div class="visit-band">
            <div>
                <h2 id="visit-title"><?= e(t('home.visit_title')) ?></h2>
                <p class="lead-text"><?= e(t('home.visit_lead')) ?></p>
                <p>
                    <a href="<?= e(tel_href(setting('phone'))) ?>"><?= e(setting('phone')) ?></a><br>
                    <?= e(setting('address')) ?>
                </p>
                <a class="btn btn-gold" href="<?= e(url('contact')) ?>"><?= e(t('home.visit_button')) ?></a>
            </div>
            <iframe class="map-frame" title="<?= e(t('a11y.map')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=<?= rawurlencode(setting('map_query') ?: 'Al Buraymi, Oman') ?>&z=13&output=embed"></iframe>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
