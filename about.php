<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
redirect_preferred_lang('about');

$pagePath = 'about';
$pageTitle = t('meta.about_title');
$pageDescription = t('meta.about_desc');
$activeNav = 'about';
$crumbCurrent = t('about.crumb');

require __DIR__ . '/includes/header.php';
?>

<style>
/* ---------- Base (existing) ---------- */
.about-clinic .about-section {
    margin-bottom: 3.25rem;
}

.about-clinic .about-heading {
    margin-bottom: 1.25rem;
}

.about-clinic .about-card {
    height: 100%;
    padding: 1.75rem;
    background: #fff;
    border: 1px solid rgba(40, 75, 55, .12);
    border-radius: 18px;
    box-shadow: 0 8px 28px rgba(25, 55, 35, .06);
}

.about-clinic .about-section > .about-card {
    height: auto;
}

.about-clinic .about-card h3 {
    margin-bottom: 1rem;
}

.about-clinic .about-image {
    display: block;
    width: 100%;
    height: auto;
    object-fit: cover;
    border-radius: 16px;
}

/* ---------- Section label (small eyebrow above headings) ---------- */
.about-clinic .eyebrow {
    display: inline-block;
    margin-bottom: .6rem;
    padding: .25rem .8rem;
    font-size: .78rem;
    font-weight: 600;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: #2c5a40;
    background: rgba(44, 90, 64, .09);
    border-radius: 999px;
}

.about-clinic .section-title {
    text-align: center;
    margin-bottom: .5rem;
}

.about-clinic .section-sub {
    max-width: 640px;
    margin: 0 auto 2rem;
    text-align: center;
    opacity: .8;
}

/* ---------- Our Story / Founder ---------- */
.about-clinic .story-photo {
    position: relative;
    max-width: 360px;
    margin: 0 auto;
}

.about-clinic .story-photo img {
    aspect-ratio: 4 / 5;
    object-position: center top;
    box-shadow: 0 18px 40px rgba(25, 55, 35, .18);
}

.about-clinic .story-photo::before {
    content: "";
    position: absolute;
    inset: 16px -14px -14px 16px;
    border: 2px solid rgba(44, 90, 64, .25);
    border-radius: 18px;
    z-index: -1;
}

.about-clinic .founder-name {
    margin-bottom: .25rem;
}

.about-clinic .founder-quals {
    margin-bottom: 1.25rem;
    font-weight: 600;
    color: #2c5a40;
}

.about-clinic .org-tags {
    display: flex;
    flex-wrap: wrap;
    gap: .5rem;
    margin: 1.25rem 0 1.5rem;
    padding: 0;
    list-style: none;
}

.about-clinic .org-tags li {
    padding: .3rem .85rem;
    font-size: .85rem;
    font-weight: 600;
    color: #2c5a40;
    background: #f5f8f3;
    border: 1px solid rgba(40, 75, 55, .15);
    border-radius: 999px;
}

.about-clinic .stat-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: .75rem;
    margin-bottom: 1.5rem;
}

.about-clinic .stat {
    padding: .9rem 1rem;
    background: #f5f8f3;
    border-radius: 14px;
}

.about-clinic .stat strong {
    display: block;
    font-size: 1.5rem;
    line-height: 1.2;
    color: #2c5a40;
}

.about-clinic .stat span {
    font-size: .88rem;
    opacity: .8;
}

/* ---------- Credentials ---------- */
.about-clinic .credential-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 130px;
    padding: .9rem;
    background: #fff;
    border: 1px solid rgba(40, 75, 55, .12);
    border-radius: 14px;
    box-shadow: 0 4px 14px rgba(25, 55, 35, .04);
    transition: transform .2s ease, box-shadow .2s ease;
}

.about-clinic .credential-logo:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 26px rgba(25, 55, 35, .12);
}

.about-clinic .credential-logo img {
    display: block;
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
}

/* ---------- Distinction ---------- */
.about-clinic .distinction-card {
    position: relative;
    display: flex;
    gap: 1.25rem;
    align-items: flex-start;
    height: auto;
    background: #f5f8f3;
}

.about-clinic .distinction-card + .distinction-card {
    margin-top: 1.5rem;
}

.about-clinic .distinction-card .d-icon {
    flex: 0 0 76px;
    width: 76px;
    height: 76px;
    object-fit: contain;
}

.about-clinic .distinction-card .d-icon.d-icon-wide {
    flex-basis: 110px;
    width: 110px;
    height: auto;
}

.about-clinic .distinction-card h3 {
    margin-bottom: .5rem;
}

.about-clinic .distinction-card p {
    margin-bottom: 0;
}

.about-clinic .certificate-frame {
    padding: .75rem;
    background: #fff;
    border: 1px solid rgba(40, 75, 55, .12);
    border-radius: 18px;
    box-shadow: 0 12px 32px rgba(25, 55, 35, .1);
}

.about-clinic .certificate-frame img {
    border-radius: 10px;
}

.about-clinic .certificate-frame figcaption {
    padding: .6rem .25rem 0;
    font-size: .85rem;
    text-align: center;
    opacity: .75;
}

/* ---------- Heading with round photo ---------- */
.about-clinic .heading-with-photo {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.25rem;
}

.about-clinic .heading-with-photo .about-heading {
    margin: 0;
}

.about-clinic .round-photo {
    flex: 0 0 84px;
    width: 84px;
    height: 84px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid #fff;
    box-shadow: 0 6px 18px rgba(25, 55, 35, .2);
}

/* ---------- Facilities list ---------- */
.about-clinic .facility-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: .75rem 1.5rem;
    margin: 1.25rem 0 0;
    padding: 0;
    list-style: none;
}

.about-clinic .facility-list li {
    position: relative;
    padding: .65rem .9rem .65rem 2.6rem;
    line-height: 1.5;
    background: #f5f8f3;
    border-radius: 12px;
}

.about-clinic .facility-list li::before {
    content: "✓";
    position: absolute;
    left: .8rem;
    top: 50%;
    transform: translateY(-50%);
    display: flex;
    align-items: center;
    justify-content: center;
    width: 1.4rem;
    height: 1.4rem;
    font-size: .8rem;
    font-weight: 700;
    color: #fff;
    background: #2c5a40;
    border-radius: 50%;
}

/* ---------- Species chips ---------- */
.about-clinic .species-chips {
    display: flex;
    flex-wrap: wrap;
    gap: .5rem;
    margin-top: 1.25rem;
}

.about-clinic .species-chips span {
    padding: .35rem .9rem;
    font-size: .9rem;
    font-weight: 600;
    color: #2c5a40;
    background: #f5f8f3;
    border: 1px solid rgba(40, 75, 55, .15);
    border-radius: 999px;
}

/* ---------- Commitment + CTA (kept as edited) ---------- */
.about-clinic .about-cta {
    padding: 2.5rem 1.5rem;
    text-align: center;
    background: #f5f8f3;
    border-radius: 20px;
}

.about-clinic .about-cta p {
    max-width: 720px;
    margin: 0 auto 1.5rem;
}

/* ---------- Responsive ---------- */
@media (max-width: 767.98px) {
    .about-clinic .about-section {
        margin-bottom: 2.25rem;
    }

    .about-clinic .about-card {
        padding: 1.2rem;
    }

    .about-clinic .about-heading {
        margin-bottom: 1rem;
    }

    .about-clinic .about-cta {
        padding: 2rem 1rem;
    }

    .about-clinic .facility-list {
        grid-template-columns: 1fr;
    }

    .about-clinic .credential-logo {
        height: 105px;
    }

    .about-clinic .story-photo::before {
        display: none;
    }

    .about-clinic .distinction-card {
        flex-direction: column;
    }

    .about-clinic .heading-with-photo .round-photo {
        flex-basis: 64px;
        width: 64px;
        height: 64px;
    }

    h2#appointment-title{
        color: #fffff !important;
    }
}
</style>

<section class="page-hero">
    <div class="container">
        <?php require __DIR__ . '/includes/crumbs.php'; ?>

        <h1>🐾 About Our Clinic</h1>
        <p class="lead-text">VETERINARY CLINIC -DQTEST LLC</p>
    </div>
</section>

<main class="section about-clinic">
    <div class="container">

        <!-- Our Story + Founder -->
        <section class="about-section" id="founder-profile" aria-labelledby="our-story-title">
            <div class="row g-5 align-items-center">
                <div class="col-md-5 col-lg-4">
                    <div class="story-photo">
                        <img
                            src="../assets/img/about/about-founder.jpg"
                            alt="Dr. Thirugnanam Ganesh with a patient"
                            class="about-image"
                            loading="lazy"
                        >
                    </div>
                </div>

                <div class="col-md-7 col-lg-8">
                    <div class="about-card">
                        <span class="eyebrow">Our Story</span>
                        <h2 class="about-heading text-dark" id="our-story-title">
                            Welcome to Veterinary Clinic – DQTEST LLC
                        </h2>

                        <h3 class="founder-name">Dr. Thirugnanam Ganesh</h3>
                        <p class="founder-quals">
                            BVSc., MVSc (Vet. Med.), CFV., FECAVA Cert. SA.A&amp;A.
                        </p>

                        <p>
                            Welcome to <strong>Veterinary Clinic – DQTEST LLC</strong>,
                            proudly led by
                            <strong>Dr. Thirugnanam Ganesh, BVSc., MVSc (Vet. Med.),
                            CFV., FECAVA Cert. SA.A&amp;A.</strong>
                            Dr. Ganesh is a highly qualified, internationally recognized
                            veterinarian with clinical wisdom of over five decades.
                        </p>

                        <p class="mb-0">
                            He holds memberships in prestigious organizations
                        </p>

                        <ul class="org-tags">
                            <li>AVMA</li>
                            <li>FVMA</li>
                            <li>ISFM</li>
                            <li>VES</li>
                            <li>FECAVA</li>
                            <li>IVSM</li>
                            <li>KVFSU</li>
                        </ul>

                        <div class="stat-row">
                            <div class="stat">
                                <strong>50+ Years</strong>
                                <span>of clinical experience</span>
                            </div>
                            <div class="stat">
                                <strong>#1 in Oman</strong>
                                <span>Cat Friendly Clinic</span>
                            </div>
                        </div>

                        <a class="btn btn-brand"
                           href="../assets/img/pdffile.pdf"
                           target="_blank"
                           rel="noopener">
                            View Founder Profile
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Memberships & certifications -->
        <section class="about-section" aria-labelledby="credentials-title">
            <h2 class="section-title" id="credentials-title">
                Professional Memberships &amp; Certifications
            </h2>
            <p class="section-sub">
                Recognised by leading veterinary and feline-care bodies worldwide.
            </p>
            <div class="row g-3 justify-content-center">
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="credential-logo">
                        <img src="../assets/img/about/cred-avma.jpg"
                             alt="American Veterinary Medical Association – Member"
                             loading="lazy">
                    </div>
                </div>

                <!--<div class="col-6 col-md-4 col-lg-3">
                    <div class="credential-logo">
                        <img src="../assets/img/about/cred-aafp.jpg"
                             alt="American Association of Feline Practitioners – Member"
                             loading="lazy">
                    </div>
                </div>-->
                
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="credential-logo">
                        <img src="../assets/img/about/feline.jpeg"
                             alt="American Association of Feline Practitioners – Member"
                             loading="lazy">
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="credential-logo">
                        <img src="../assets/img/about/cred-fecava.jpg"
                             alt="FECAVA Certificate in Small Animal Anaesthesia and Analgesia"
                             loading="lazy">
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="credential-logo">
                        <img src="../assets/img/about/cred-ves.png"
                             alt="VES"
                             loading="lazy">
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="credential-logo">
                        <img src="../assets/img/about/cred-isvm.png"
                             alt="ISVM"
                             loading="lazy">
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="credential-logo">
                        <img src="../assets/img/about/cred-icc.png"
                             alt="International Cat Care"
                             loading="lazy">
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="credential-logo">
                        <img src="../assets/img/about/cred-cfv.png"
                             alt="Cat Friendly Veterinarian – Feline Veterinary Medical Association"
                             loading="lazy">
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Distinction -->
        <section class="about-section" aria-labelledby="distinction-title">
            <h2 class="section-title" id="distinction-title">
                🌟 Our Distinction
            </h2>
            <p class="section-sub">
                Oman's first and only Cat Friendly Clinic and Cat Friendly Veterinarian.
            </p>

            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <figure class="certificate-frame mb-0">
                        <img
                            src="../assets/img/about/cat-friendly-certificate.png"
                            alt="Cat Friendly Clinic Bronze Certificate – Veterinary Clinic DQTEST"
                            class="about-image"
                            loading="lazy"
                        >
                        <figcaption>Cat Friendly Clinic – Bronze Certificate</figcaption>
                    </figure>
                </div>

                <div class="col-lg-7">
                    <article class="about-card distinction-card">
                        <img src="../assets/img/about/cat-friendly-badge.png"
                             alt="Cat Friendly – The Standards of Feline Care"
                             class="d-icon"
                             loading="lazy">
                        <div>
                            <h3>Cat Friendly Clinic</h3>
                            <p>We are proud to be the first and only Cat Friendly Clinic in Oman, offering specialized feline care .We offer comprehensive services for all Companion Animals,Large animals ,Small ruminants,Birds and Exotic pets.</p>
                        </div>
                    </article>

                    <article class="about-card distinction-card">
                        <img src="../assets/img/about/cred-cfv.png"
                             alt="Cat Friendly Veterinarian"
                             class="d-icon d-icon-wide"
                             loading="lazy">
                        <div>
                            <h3>Dr. T. Ganesh</h3>
                            <p>
                                <strong>DR.T.GANESH</strong> is the first and only
                                Certified <strong>Cat Friendly Veterinarian</strong>
                                in <strong>Oman</strong>.
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- Facilities -->
        <section class="about-section" aria-labelledby="facilities-title">
            <div class="about-card">
                <div class="heading-with-photo">
                    <img src="../assets/img/about/facilities.jpg"
                         alt="Veterinary surgery in progress"
                         class="round-photo"
                         loading="lazy">
                    <h2 class="about-heading text-dark" id="facilities-title">
                        🩺 Advanced Medical &amp; Surgical Facilities
                    </h2>
                </div>

                <p class="mb-0">
                    Our clinic is equipped with state-of-the-art technology
                    to provide complete veterinary care, including:
                </p>

                <ul class="facility-list">
                    <li>Routine health checks</li>
                    <li>Vaccinations &amp; travel health certificates (authorized by MOA)</li>
                    <li>Microchip ID with free registration via Petstrack</li>
                    <li>Digital X-ray and Ultrasound scanning – Color Doppler+Echo</li>
                    <li>Laser Therapy and CO2 Laser Surgery</li>
                    <li>Endoscopy &amp; Laparoscopic Surgery</li>
                    <li>Orthopedic Surgery</li>
                    <li>Dental Care with a dedicated Dental Station</li>
                    <li>In-house Laboratory and Pharmacy</li>
                    <li>Pet Grooming Facilities</li>
                </ul>
            </div>
        </section>

        <!-- Large animals -->
        <section class="about-section" aria-labelledby="large-animal-title">
            <div class="about-card">
                <div class="heading-with-photo">
                    <img src="../assets/img/about/large-animal1.jpg"
                         alt="Large animal veterinary care"
                         class="round-photo"
                         loading="lazy">
                    <h2 class="about-heading text-dark" id="large-animal-title">
                        Specialized Large Animal Care + Farm Visits.
                    </h2>
                </div>

                <p class="mb-0">
                    Our facilities cater to the health and well-being
                    of <strong>camels, horses, cattle, sheep, and goats</strong>,
                    following professional standards with compassion
                    and dedication to their welfare.
                </p>

                <div class="species-chips">
                    <span>🐪 Camels</span>
                    <span>🐎 Horses</span>
                    <span>🐄 Cattle</span>
                    <span>🐑 Sheep</span>
                    <span>🐐 Goats</span>
                </div>
            </div>
        </section>

        <!-- Birds & exotic pets -->
        <section class="about-section" aria-labelledby="exotic-pets-title">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="about-card">
                        <div class="heading-with-photo">
                            <img src="../assets/img/about/felcon2.jpg"
                             alt="Large animal veterinary care"
                             class="round-photo"
                             loading="lazy">
                            <h2 class="about-heading text-dark" id="exotic-pets-title">
                                 Birds &amp; Exotic Pets
                            </h2>
                        </div>

                        <p class="mb-0">
                            We extend our expertise to
                            <strong>birds and exotic pets</strong>,
                            ensuring their unique needs are met with
                            specialized care and attention.
                        </p>
                    </div>
                </div>

                <div class="col-lg-6">
                    <img
                        src="../assets/img/about/birds-exotic.jpg"
                        alt="Birds and exotic pets"
                        class="about-image"
                        loading="lazy"
                    >
                </div>
            </div>
        </section>

        <!-- Our Commitment (unchanged) -->
        <section class="about-section"
                 aria-labelledby="commitment-title">
            <div class="about-card">
                <h2 class="about-heading text-dark" id="commitment-title">
                    ❤️ Our Commitment
                </h2>

                <p>
                    We combine compassionate care with cutting-edge
                    veterinary medicine to ensure the health, comfort,
                    and well-being of every patient. Whether it’s
                    preventive care, advanced surgery, or everyday wellness,
                    we are here to support your furry, feathered, and
                    scaled family members.
                </p>
            </div>
        </section>

        <!-- Book Appointment (unchanged) -->
        <section class="about-section" aria-labelledby="appointment-title">
            <div class="about-cta">
                <h2 class="about-heading text-dark" id="appointment-title">
                    Book Appointment
                </h2>

                <p>
                    Contact our clinic to arrange veterinary care for your
                    companion animals, livestock, birds, or exotic pets.
                </p>

                <a
                    class="btn btn-brand"
                    href="<?= e(url('contact')) ?>#appointment"
                    data-bs-toggle="modal"
                    data-bs-target="#appointmentModal"
                >
                    <?= e(t('nav.book')) ?>
                </a>
            </div>
        </section>

    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
