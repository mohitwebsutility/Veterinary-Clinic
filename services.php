<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
redirect_preferred_lang('services');

$pagePath = 'services';
$pageTitle = t('meta.services_title');
$pageDescription = t('meta.services_desc');
$activeNav = 'services';
$crumbCurrent = t('services.crumb');

$categories = db()->query('SELECT * FROM service_categories ORDER BY sort_order, id')->fetchAll();
$services = db()->query('SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll();
$byCat = [];
foreach ($services as $service) {
    $byCat[(int) $service['category_id']][] = $service;
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <?php require __DIR__ . '/includes/crumbs.php'; ?>

        <h1>Our Veterinary Services</h1>

        <p class="lead-text">
            Compassionate veterinary care for companion animals,
            birds, livestock, camels, horses and exotic animals.
        </p>

        <div class="jump-row">
            <a class="btn btn-line" href="#consultation">Consultation</a>
            <a class="btn btn-line" href="#surgery">Surgery</a>
            <a class="btn btn-line" href="#radiology">Radiology</a>
            <a class="btn btn-line" href="#laboratory">Laboratory</a>
            <a class="btn btn-line" href="#pharmacy">Pharmacy</a>
            <a class="btn btn-line" href="#identification">ID &amp; Travel</a>
            <a class="btn btn-line" href="#laser-therapy">Laser Therapy</a>
            <a class="btn btn-line" href="#dental-care">Dental Care</a>
            <a class="btn btn-line" href="#grooming">Grooming</a>
        </div>
    </div>
</section>


<!-- ===================== 1. CONSULTATION ===================== -->
<section class="section svc" id="consultation">
    <div class="container">
        <header class="svc-head">
            <span class="svc-num">01</span>
            <div>
                <h2>Comprehensive Veterinary Consultation Services</h2>
                <p class="svc-lead">Compassionate, individualized veterinary care for animals great and small.</p>
            </div>
        </header>

        <div class="species-gallery" aria-label="Species we treat">
            <figure><img src="../assets/img/services/cons-cat.jpg" alt="Cat being examined" loading="lazy"><figcaption>Cats</figcaption></figure>
            <figure><img src="../assets/img/services/cons-dog.jpg" alt="Dog being examined with a stethoscope" loading="lazy"><figcaption>Dogs</figcaption></figure>
            <figure><img src="../assets/img/services/cons-livestock.jpg" alt="Livestock examination" loading="lazy"><figcaption>Livestock</figcaption></figure>
            <figure><img src="../assets/img/services/cons-birds.jpg" alt="Bird examination" loading="lazy"><figcaption>Birds &amp; Exotics</figcaption></figure>
            <figure><img src="../assets/img/services/cons-horse.jpg" alt="Horse and foal" loading="lazy"><figcaption>Horses &amp; Camels</figcaption></figure>
        </div>

        <div class="svc-card">
            <p>
                From routine health check-ups to the management of the most complex
                medical conditions, our consultation services are delivered by highly
                experienced and exceptionally qualified veterinarians who are driven by
                compassion, patience, and a genuine love for the animals they care for.
            </p>
            <p>
                We provide expert consultation and clinical guidance for all species,
                including companion animals such as dogs, cats, birds, and other pets,
                as well as livestock, camels, horses, and exotic animals. Every patient
                receives individualized attention and care tailored to their unique needs.
            </p>
            <p>
                Our team is committed to partnering with animal owners and caretakers,
                ensuring they receive clear, reliable, and up-to-date information to make
                informed decisions regarding their animal's health, welfare, and quality of life.
            </p>

            <h3>Consultation Options</h3>
            <p class="mb-3">For your convenience, consultation services are available through multiple channels:</p>
            <ul class="check-list cols-2">
                <li>Free walk-in consultations</li>
                <li>Prior appointments via WhatsApp</li>
                <li>Telephone consultations</li>
                <li>Email consultations</li>
                <li>Online inquiries through our contact forms</li>
            </ul>

            <p class="mt-4 mb-0">
                Whether you seek preventive healthcare advice, a second opinion, diagnostic
                support, treatment recommendations, or long-term health management, our
                veterinarians are always ready to provide professional guidance and
                compassionate care you can trust.
            </p>
        </div>

        <h3 class="svc-sub">Why Choose Our Consultation Services?</h3>
        <ul class="why-grid">
            <li>Highly qualified and experienced veterinarians</li>
            <li>Expertise across companion animals, livestock, equines, camels, birds, and exotics</li>
            <li>Compassionate, patient-centered approach</li>
            <li>Accessible through multiple communication channels</li>
            <li>Evidence-based advice and personalized care plans</li>
            <li>Commitment to animal health, welfare, and lifelong well-being</li>
        </ul>

        <blockquote class="pull-quote">Your animal's health is our priority, and your peace of mind is our commitment.</blockquote>
    </div>
</section>


<!-- ===================== 2. SURGERY ===================== -->
<section class="section svc" id="surgery">
    <div class="container">
        <header class="svc-head">
            <span class="svc-num">02</span>
            <div>
                <h2>Advanced Veterinary Surgery Services</h2>
                <p class="svc-lead">Surgical assessment, treatment and recovery support tailored to each patient.</p>
            </div>
        </header>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <img src="../assets/img/services/surgery-main.jpg"
                     alt="Veterinary surgery in progress"
                     class="svc-img fill"
                     loading="lazy">
            </div>
            <div class="col-lg-7">
                <div class="svc-card h-100">
                    <p>
                        Our team of highly skilled and qualified veterinary surgeons is recognized
                        among the best in the region, combining extensive experience with the latest
                        advancements in veterinary surgical care. Every surgical procedure is carefully
                        evaluated on an individual basis, ensuring that the most appropriate and
                        effective treatment approach is selected for each patient.
                    </p>
                    <p class="mb-0">
                        From routine soft tissue surgeries to advanced orthopedic procedures, we employ
                        modern surgical techniques and state-of-the-art equipment to deliver optimal
                        outcomes while prioritizing patient safety, comfort, and recovery.
                    </p>
                </div>
            </div>
        </div>

        <div class="svc-card mt-4">
            <h3>Our surgical expertise includes</h3>
            <ul class="check-list cols-3">
                <li>General and Soft Tissue Surgery</li>
                <li>Advanced Orthopedic Surgery</li>
                <li>Endoscopic Procedures</li>
                <li>Laparoscopic (Minimally Invasive) Surgery</li>
                <li>CO₂ Laser Surgery</li>
                <li>Emergency and Trauma Surgery</li>
                <li>Reconstructive and Corrective Procedures</li>
                <li>Tumor and Mass Removal Surgeries</li>
                <li>Dental and Oral Surgical Procedures</li>
            </ul>
            <p class="mt-4 mb-0">
                At every stage, from pre-surgical evaluation and anesthesia to post-operative care
                and rehabilitation, our veterinarians and support team provide exceptional attention,
                compassion, and professional care to ensure the best possible outcome for your animal.
            </p>
        </div>

        <h3 class="svc-sub">Why Choose Our Surgical Services?</h3>
        <ul class="why-grid">
            <li>Experienced and highly qualified veterinary surgeons</li>
            <li>Latest surgical technologies and minimally invasive techniques</li>
            <li>Individualized surgical planning for every patient</li>
            <li>Advanced anesthesia monitoring and pain management</li>
            <li>Faster recovery with modern endoscopic, laparoscopic, and laser procedures</li>
            <li>Comprehensive post-operative care and follow-up support</li>
        </ul>

        <blockquote class="pull-quote">
            We are committed to delivering safe, advanced, and compassionate surgical care for companion
            animals, livestock, horses, camels, birds, and exotic species, helping them return to health
            and quality of life as quickly as possible.
        </blockquote>

        <!-- Trauma & Orthopedic -->
        <div class="svc-block" id="orthopedic">
            <div class="svc-block-head">
                <span class="svc-tag">We offer facilities for</span>
                <h3>Trauma and Orthopedic Surgery</h3>
            </div>

            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="gallery g-2">
                        <img src="../assets/img/services/ortho-drill.jpg" alt="Orthopedic surgery with surgical drill" loading="lazy">
                        <img src="../assets/img/services/ortho-xray.jpg" alt="X-ray showing bone plate fixation" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6">
                    <p>
                        Our Trauma and Orthopedic Surgery department is equipped to manage a wide range of
                        musculoskeletal injuries and disorders, from emergency trauma cases to complex
                        orthopedic conditions. Led by highly skilled veterinary surgeons and supported by
                        advanced diagnostic and surgical technologies, we provide comprehensive treatment
                        tailored to each patient's specific needs.
                    </p>
                    <p class="mb-0">
                        Whether treating fractures, joint disorders, ligament injuries, or developmental
                        orthopedic conditions, our goal is to restore mobility, relieve pain, and enable a
                        rapid return to a healthy, active life.
                    </p>
                </div>
            </div>

            <h4>Our Trauma and Orthopedic Surgical Services Include</h4>
            <ul class="check-list cols-3">
                <li>Fracture Repair and Bone Reconstruction</li>
                <li>Internal and External Skeletal Fixation</li>
                <li>Joint Surgery and Reconstruction</li>
                <li>Cruciate Ligament Repair</li>
                <li>Patellar Luxation Correction</li>
                <li>Hip and Elbow Disorder Management</li>
                <li>Arthrodesis (Joint Fusion Procedures)</li>
                <li>Corrective Surgery for Limb Deformities</li>
                <li>Tendon and Ligament Repair</li>
                <li>Management of Traumatic Injuries and Road Traffic Accidents</li>
                <li>Wound Reconstruction Associated with Orthopedic Trauma</li>
                <li>Minimally Invasive Orthopedic Procedures</li>
                <li>Post-Trauma Rehabilitation and Recovery Programs</li>
            </ul>

            <p class="mt-4">
                Our surgeons utilize modern fixation techniques, advanced implants, and evidence-based
                orthopedic protocols to achieve optimal healing and long-term function. Every patient
                benefits from thorough pre-surgical evaluation, comprehensive pain management, and
                dedicated post-operative care designed to maximize recovery and comfort.
            </p>
            <p class="block-quote">From emergency trauma care to advanced orthopedic reconstruction, we are committed to helping animals regain mobility, function, and quality of life through exceptional surgical expertise and compassionate care.</p>
        </div>

        <!-- Endoscopy & Laparoscopy -->
        <div class="svc-block" id="endoscopy">
            <div class="svc-block-head">
                <span class="svc-tag">Minimally invasive</span>
                <h3>Endoscopy and Laparoscopic (Minimally Invasive) Surgery</h3>
            </div>

            <div class="gallery g-3">
                <figure><img src="../assets/img/services/endo-scope.jpg" alt="Endoscope examination of a cat" loading="lazy"><figcaption>Endoscopy</figcaption></figure>
                <figure><img src="../assets/img/services/lap-monitor.jpg" alt="Laparoscopy monitor" loading="lazy"><figcaption>HD laparoscopy system</figcaption></figure>
                <figure><img src="../assets/img/services/lap-bird.jpg" alt="Laparoscopic procedure on a bird" loading="lazy"><figcaption>Avian laparoscopy</figcaption></figure>
            </div>

            <p class="mt-4">
                Our Endoscopy and Laparoscopic Surgery services bring the latest advancements in veterinary
                medicine to provide safer, less invasive, and more precise diagnostic and surgical procedures.
                Using specialized high-definition cameras and advanced instrumentation, our surgeons can
                examine and treat many conditions through tiny incisions, minimizing trauma and enhancing recovery.
            </p>
            <p>
                These minimally invasive techniques offer numerous benefits, including reduced pain, smaller
                surgical wounds, lower risk of complications, shorter hospitalization periods, and a faster
                return to normal activity.
            </p>

            <h4>Our Endoscopic and Laparoscopic Services Include</h4>
            <ul class="check-list cols-2">
                <li>Diagnostic Endoscopy of the Gastrointestinal Tract</li>
                <li>Foreign Body Retrieval without Open Surgery</li>
                <li>Examination and Biopsy of Internal Organs</li>
                <li>Respiratory Tract Endoscopy</li>
                <li>Rhinoscopy and Airway Evaluation</li>
                <li>Cystoscopy and Urinary Tract Assessment</li>
                <li>Laparoscopic Spay (Keyhole Sterilization)</li>
                <li>Laparoscopic-Assisted Surgical Procedures</li>
                <li>Liver, Kidney, and Abdominal Organ Biopsies</li>
                <li>Investigation of Chronic Gastrointestinal and Respiratory Disorders</li>
                <li>Minimally Invasive Exploration of the Abdominal and Thoracic Cavities</li>
            </ul>

            <p class="mt-4">
                Our experienced surgeons carefully assess each patient to determine the most appropriate
                treatment approach, ensuring the highest standards of safety, comfort, and clinical excellence.
                By combining advanced technology with exceptional surgical expertise, we help animals recover
                more quickly while minimizing stress and discomfort.
            </p>

            <h4>Benefits of Minimally Invasive Surgery</h4>
            <ul class="why-grid compact">
                <li>Smaller incisions and improved cosmetic outcomes</li>
                <li>Less pain and reduced tissue trauma</li>
                <li>Lower risk of infection and surgical complications</li>
                <li>Faster recovery and shorter hospitalization</li>
                <li>Enhanced visualization and surgical precision</li>
                <li>Earlier return to normal activity and quality of life</li>
            </ul>

            <p class="block-quote">Whether for advanced diagnostics or surgical treatment, our endoscopic and laparoscopic capabilities allow us to provide state-of-the-art veterinary care with greater comfort, safety, and efficiency for our patients.</p>
        </div>

        <!-- CO2 Laser -->
        <div class="svc-block" id="co2-laser">
            <div class="svc-block-head">
                <span class="svc-tag">Precision surgery</span>
                <h3>CO₂ Laser Surgery</h3>
            </div>

            <div class="row g-4 align-items-center">
                <div class="col-md-5 col-lg-4">
                    <div class="device-frame">
                        <img src="../assets/img/services/co2-device.jpg" alt="CO₂ surgical laser unit" loading="lazy">
                    </div>
                </div>
                <div class="col-md-7 col-lg-8">
                    <p>
                        Our advanced <strong>CO₂ Laser Surgery</strong> service represents the latest innovation in
                        veterinary surgical care, offering a highly precise, minimally traumatic alternative to
                        conventional surgical techniques. Using focused laser energy, our experienced veterinary
                        surgeons can perform a wide range of procedures with exceptional accuracy while minimizing
                        tissue damage and bleeding.
                    </p>
                    <p class="mb-0">
                        CO₂ laser technology allows for simultaneous cutting and sealing of blood vessels and nerve
                        endings, resulting in reduced pain, decreased swelling, lower risk of infection, and faster
                        healing for many patients.
                    </p>
                </div>
            </div>

            <h4>Our CO₂ Laser Surgical Applications Include</h4>
            <ul class="check-list cols-2">
                <li>Soft Tissue Surgical Procedures</li>
                <li>Tumor and Mass Removal</li>
                <li>Skin and Eyelid Surgery</li>
                <li>Oral and Dental Surgical Procedures</li>
                <li>Ear Canal and Ear Mass Surgery</li>
                <li>Reconstructive and Plastic Surgery</li>
                <li>Wound Revision and Management</li>
                <li>Excision of Cysts and Growths</li>
                <li>Treatment of Chronic Non-Healing Wounds</li>
                <li>Selected Respiratory and Upper Airway Procedures</li>
            </ul>

            <h4>Benefits of CO₂ Laser Surgery</h4>
            <ul class="why-grid compact">
                <li>Greater surgical precision and accuracy</li>
                <li>Reduced bleeding during surgery</li>
                <li>Less tissue trauma and swelling</li>
                <li>Lower risk of post-operative infection</li>
                <li>Reduced pain and discomfort</li>
                <li>Faster healing and recovery times</li>
                <li>Shorter anesthesia and hospitalization periods in many cases</li>
                <li>Improved overall patient comfort</li>
            </ul>

            <p class="mt-4">
                Every patient undergoes a thorough pre-surgical evaluation to determine the most appropriate
                surgical approach. Our veterinary surgeons combine advanced laser technology with extensive
                clinical expertise to deliver safer, more effective, and more comfortable surgical care.
            </p>
            <p class="block-quote">By incorporating state-of-the-art CO₂ laser technology into our surgical services, we are able to provide a higher standard of care, promoting faster recovery and better outcomes for companion animals, livestock, horses, camels, birds, and exotic species.</p>
        </div>

        <!-- Recovery -->
        <div class="recovery-strip">
            <img src="../assets/img/services/recovery-cages.jpg" alt="Warm, monitored post-operative recovery kennels" loading="lazy">
            <div>
                <span class="svc-tag">After surgery</span>
                <h3>Warm, Monitored Recovery</h3>
                <p class="mb-0">
                    Post-operative patients recover in climate-controlled, oxygen-supported kennels with
                    continuous monitoring, pain management and follow-up care.
                </p>
            </div>
        </div>
    </div>
</section>


<!-- ===================== 3. RADIOLOGY ===================== -->
<section class="section svc" id="radiology">
    <div class="container">
        <header class="svc-head">
            <span class="svc-num">03</span>
            <div>
                <h2>Radiology and Diagnostic Imaging Services</h2>
                <p class="svc-lead">Diagnostic imaging to support investigation and treatment planning.</p>
            </div>
        </header>

        <div class="gallery g-4">
            <figure><img src="../assets/img/services/rad-xray-table.jpg" alt="Digital X-ray table" loading="lazy"><figcaption>Digital X-ray</figcaption></figure>
            <figure><img src="../assets/img/services/rad-cat-xray.jpg" alt="Cat positioned for an X-ray" loading="lazy"><figcaption>Imaging in clinic</figcaption></figure>
            <figure><img src="../assets/img/services/rad-us-portable.jpg" alt="Portable ultrasound unit" loading="lazy"><figcaption>Portable ultrasound</figcaption></figure>
            <figure><img src="../assets/img/services/rad-us-field.jpg" alt="Ultrasound scan of a cat" loading="lazy"><figcaption>Ultrasound scanning</figcaption></figure>
        </div>

        <div class="svc-card mt-4">
            <p>
                We offer advanced radiology and diagnostic imaging services designed to support accurate
                diagnosis, early disease detection, and effective treatment planning. Our comprehensive
                imaging solutions include <strong>Ultrasound Scanning with Color Doppler</strong>,
                <strong>2D, 3D, and 4D imaging</strong>, providing detailed evaluation of internal organs,
                reproductive health, musculoskeletal conditions, and vascular structures.
            </p>
            <p>
                For large animal and field-based veterinary care, we provide
                <strong>portable ultrasound imaging services for farm animals, camels, and horses</strong>,
                enabling on-site diagnostic assessments with convenience and precision. We also offer
                <strong>Digital X-Ray and Portable X-Ray services</strong>, allowing high-quality imaging both
                at our facility and during outdoor farm visits, ensuring rapid diagnosis and timely medical
                intervention wherever your animals are located.
            </p>
            <p class="mb-0">
                Our experienced team combines advanced technology with professional expertise to deliver
                reliable diagnostic information that supports better clinical decisions and improved animal
                health outcomes.
            </p>
        </div>

        <h3 class="svc-sub">Key Services</h3>
        <ul class="why-grid">
            <li>Color Doppler Ultrasound</li>
            <li>2D, 3D, and 4D Ultrasound Imaging</li>
            <li>Portable Ultrasound for Farm Animals, Camels, and Horses</li>
            <li>Digital X-Ray Imaging</li>
            <li>Portable X-Ray Services for On-Site and Outdoor Farm Visits</li>
            <li>Diagnostic Imaging for Reproductive, Medical, and Musculoskeletal Conditions</li>
        </ul>

        <blockquote class="pull-quote">"Bringing advanced diagnostic imaging directly to your animals, wherever they are."</blockquote>
    </div>
</section>


<!-- ===================== 4. LABORATORY ===================== -->
<section class="section svc" id="laboratory">
    <div class="container">
        <header class="svc-head">
            <span class="svc-num">04</span>
            <div>
                <h2>Laboratory Services</h2>
                <p class="svc-lead">Diagnostic testing to support timely clinical decisions.</p>
            </div>
        </header>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <img src="../assets/img/services/laboratory.jpg"
                     alt="In-house veterinary laboratory"
                     class="svc-img fill"
                     loading="lazy">
            </div>
            <div class="col-lg-6">
                <div class="svc-card h-100">
                    <p>
                        Our fully equipped <strong>In-House Laboratory</strong> provides comprehensive diagnostic
                        testing with rapid turnaround times to support accurate diagnosis and timely treatment
                        decisions. We perform laboratory examinations of
                        <strong>blood, urine, stool, skin, and ear samples</strong>, enabling our veterinarians
                        to quickly identify health conditions and develop the most effective treatment plans
                        without unnecessary delays.
                    </p>
                    <p class="mb-0">
                        By combining advanced diagnostic techniques with experienced laboratory professionals,
                        we deliver reliable results that help ensure prompt intervention, improved patient
                        outcomes, and optimal animal health and welfare.
                    </p>
                </div>
            </div>
        </div>

        <h3 class="svc-sub">Our Laboratory Services Include</h3>
        <ul class="why-grid">
            <li>Complete Blood Analysis</li>
            <li>Urine Examination and Urinalysis</li>
            <li>Stool and Parasitological Testing</li>
            <li>Skin Scraping and Dermatological Investigations</li>
            <li>Ear Cytology and Infection Screening</li>
            <li>Rapid Diagnostic Testing</li>
            <li>Monitoring of Ongoing Medical Conditions</li>
        </ul>

        <blockquote class="pull-quote">"Fast, accurate diagnostics for timely treatment and better health outcomes."</blockquote>
    </div>
</section>


<!-- ===================== 5. PHARMACY ===================== -->
<section class="section svc" id="pharmacy">
    <div class="container">
        <header class="svc-head">
            <span class="svc-num">05</span>
            <div>
                <h2>Pharmacy</h2>
                <p class="svc-lead">Veterinary medicines and animal healthcare products.</p>
            </div>
        </header>

        <div class="gallery g-3 wide">
            <img src="../assets/img/services/pharmacy-1.jpg" alt="Veterinary pharmacy shelves" loading="lazy">
            <img src="../assets/img/services/pharmacy-2.jpg" alt="Veterinary medicines and supplements" loading="lazy">
            <img src="../assets/img/services/pharmacy-3.jpg" alt="Pet healthcare products" loading="lazy">
        </div>

        <div class="svc-card mt-4">
            <p>
                Our fully stocked <strong>In-House Veterinary Pharmacy</strong> ensures immediate access to
                essential medications, emergency drugs, and prescription treatments, enabling timely and
                uninterrupted patient care. We maintain a comprehensive inventory of
                <strong>veterinary medicines, nutritional supplements, vitamins, and immunological products</strong>
                for a wide range of species, including <strong>companion animals, pets, birds, livestock,
                camels, horses, and exotic animals</strong>.
            </p>
            <p>
                In addition to pharmaceuticals, we offer a carefully selected range of
                <strong>pet supplies, accessories, healthcare products, and wellness essentials</strong>,
                providing pet owners and livestock caretakers with convenient access to everything needed to
                support the health, comfort, and well-being of their animals.
            </p>
            <p class="mb-0">
                Our pharmacy is committed to delivering high-quality products, professional guidance, and
                reliable availability, ensuring that every patient receives the right treatment at the right time.
            </p>
        </div>

        <h3 class="svc-sub">Our Pharmacy Services Include</h3>
        <ul class="why-grid">
            <li>Emergency and Critical Care Medications</li>
            <li>Prescription Veterinary Medicines</li>
            <li>Vitamins and Nutritional Supplements</li>
            <li>Vaccines and Immunological Products</li>
            <li>Companion Animal and Pet Healthcare Products</li>
            <li>Livestock, Camel, and Equine Medications</li>
            <li>Exotic Animal Medications and Supplements</li>
            <li>Pet Supplies and Accessories</li>
            <li>Preventive Healthcare and Wellness Products</li>
        </ul>

        <blockquote class="pull-quote">"Complete pharmaceutical care and quality animal healthcare products, all under one roof."</blockquote>
    </div>
</section>


<!-- ===================== 6. ID & TRAVEL ===================== -->
<section class="section svc" id="identification">
    <div class="container">
        <header class="svc-head">
            <span class="svc-num">06</span>
            <div>
                <h2>ID Certification and Travel Documentation</h2>
                <p class="svc-lead">Animal identification and guidance for travel documentation.</p>
            </div>
        </header>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <img src="../assets/img/services/id-scan.jpg"
                     alt="Scanning a cat's microchip"
                     class="svc-img fill"
                     loading="lazy">
            </div>
            <div class="col-lg-7">
                <div class="svc-card h-100">
                    <p>
                        As an <strong>approved veterinary institution for animal identification and travel
                        certification</strong>, we provide comprehensive services to ensure your pets and animals
                        meet all health and regulatory requirements for domestic and international travel. Our team
                        assists with the issuance of <strong>official health certificates for border crossing and
                        animal transportation</strong>, ensuring full compliance with applicable federal and
                        international regulations.
                    </p>
                    <p class="mb-0">
                        We offer <strong>RFID Microchip Identification (Microchipping)</strong> for pets and a wide
                        range of animal species, including <strong>dogs, cats, birds, parrots, falcons, livestock,
                        camels, horses, and exotic animals</strong>. Microchipping provides a permanent and reliable
                        form of identification, enhancing animal safety and traceability.
                    </p>
                </div>
            </div>
        </div>

        <div class="petstrack-card">
            <img src="../assets/img/services/petstrack.png" alt="PETStrack microchip database" loading="lazy">
            <p class="mb-0">
                To add further value, all pets microchipped through our facility receive
                <strong>complimentary registration with the PETStrack Microchip Database</strong>, helping owners
                reunite quickly with their animals should they become lost.
            </p>
        </div>

        <p class="mt-4">
            Our experienced team stays updated with current travel regulations and documentation requirements,
            providing a seamless and stress-free process for animal owners planning local or international travel.
        </p>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="svc-card h-100">
                    <h3>Our Services Include</h3>
                    <ul class="check-list">
                        <li>Official Health Certificates for Animal Travel</li>
                        <li>Border Crossing and Export Documentation</li>
                        <li>RFID Microchip Identification</li>
                        <li>Pet, Bird, Falcon, Equine, Camel, Livestock, and Exotic Animal Microchipping</li>
                        <li>Travel Compliance Consultation</li>
                        <li>Federal and International Regulatory Guidance</li>
                        <li>Complimentary PETStrack Microchip Registration</li>
                        <li>Identity Verification and Traceability Solutions</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="svc-card trust-card h-100">
                    <h3>Why Pet Owners Trust Us</h3>
                    <ul class="check-list">
                        <li>Approved and compliant certification services</li>
                        <li>Permanent RFID identification solutions</li>
                        <li>Expert guidance on travel requirements</li>
                        <li>Free PETStrack database registration</li>
                        <li>Fast, reliable documentation for domestic and international travel</li>
                        <li>Comprehensive support for pets, birds, livestock, camels, horses, and exotic animals</li>
                    </ul>
                </div>
            </div>
        </div>

        <blockquote class="pull-quote">"Secure identification, certified documentation, and hassle-free travel for your animals."</blockquote>
    </div>
</section>


<!-- ===================== 7. LASER THERAPY ===================== -->
<section class="section svc" id="laser-therapy">
    <div class="container">
        <header class="svc-head">
            <span class="svc-num">07</span>
            <div>
                <h2>Laser Therapy</h2>
                <p class="svc-lead">Veterinary laser therapy as part of an individualized care plan.</p>
            </div>
        </header>

        <div class="row g-4 align-items-center">
            <div class="col-lg-4">
                <div class="gallery g-2 stack">
                    <img src="../assets/img/services/laser-device.jpg" alt="Veterinary therapeutic laser for companion animals" loading="lazy">
                    <img src="../assets/img/services/laser-therapy-device.jpg" alt="Professional veterinary laser therapy unit" loading="lazy">
                </div>
            </div>
            <div class="col-lg-8">
                <div class="svc-card h-100">
                    <p>
                        <strong>Veterinary Laser Therapy</strong> is an advanced, non-invasive treatment modality
                        that promotes healing, reduces pain and inflammation, and accelerates recovery in both
                        companion animals and performance animals. This specialized therapy can be used as a
                        standalone treatment or in combination with conventional medical and surgical therapies
                        to enhance patient outcomes.
                    </p>
                    <p class="mb-0">
                        Using a <strong>high-power veterinary therapeutic laser</strong>, our experienced team
                        delivers targeted treatment that stimulates tissue repair, improves circulation, reduces
                        inflammation, and supports faster recovery from injuries, wounds, and chronic
                        musculoskeletal conditions. Laser therapy has proven highly effective in speeding wound
                        healing, relieving pain, and restoring mobility, allowing animals to return more quickly
                        to their normal activities and athletic performance.
                    </p>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-lg-6">
                <div class="svc-card h-100">
                    <h3>Laser Therapy for Dogs and Cats</h3>
                    <p>We provide laser therapy for the management of a wide range of conditions, including:</p>
                    <img src="../assets/img/services/laser-dog-cat.png" alt="Treatment areas for dogs and cats" class="diagram" loading="lazy">
                    <ul class="check-list cols-2">
                        <li>Gingivitis and Periodontal Disease</li>
                        <li>Sinusitis and Rhinitis</li>
                        <li>Acute and Chronic Otitis</li>
                        <li>Cystitis</li>
                        <li>Degenerative Joint Disease (DJD)</li>
                        <li>Hip Dysplasia</li>
                        <li>Arthritis</li>
                        <li>Anal Gland Disorders</li>
                        <li>Dermatological Conditions</li>
                        <li>Lick Granuloma</li>
                        <li>Soft Tissue Injuries and Wound Healing</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="svc-card h-100">
                    <h3>Laser Therapy for Horses</h3>
                    <p>Laser therapy is widely used in equine medicine to support recovery, improve performance, and manage chronic conditions, including:</p>
                    <img src="../assets/img/services/laser-horse.png" alt="Treatment areas for horses" class="diagram" loading="lazy">
                    <ul class="check-list cols-2">
                        <li>Navicular Disease</li>
                        <li>Synovitis</li>
                        <li>Tenosynovitis</li>
                        <li>Degenerative Joint Disease (DJD) of the Carpus</li>
                        <li>Stifle Injuries</li>
                        <li>Osteoarthritis</li>
                        <li>Hock Injuries</li>
                        <li>Back and Musculoskeletal Disorders</li>
                        <li>Tendon and Ligament Injuries</li>
                        <li>Chronic Lameness Conditions</li>
                    </ul>
                </div>
            </div>
        </div>

        <h3 class="svc-sub">Benefits of Veterinary Laser Therapy</h3>
        <ul class="why-grid">
            <li>Non-invasive and drug-free treatment</li>
            <li>Reduces pain and inflammation</li>
            <li>Accelerates tissue repair and wound healing</li>
            <li>Improves circulation and cellular regeneration</li>
            <li>Enhances recovery following injury or surgery</li>
            <li>Supports mobility and athletic performance</li>
            <li>Safe, painless, and well tolerated by animals</li>
        </ul>

        <blockquote class="pull-quote">"Advanced laser technology for faster healing, improved mobility, and enhanced quality of life for your animals."</blockquote>
    </div>
</section>


<!-- ===================== 8. DENTAL ===================== -->
<section class="section svc" id="dental-care">
    <div class="container">
        <header class="svc-head">
            <span class="svc-num">08</span>
            <div>
                <h2>Dental Care and Oral Health Services</h2>
                <p class="svc-lead">Helping pets maintain healthy teeth, gums and oral hygiene.</p>
            </div>
        </header>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="gallery g-2 stack tall">
                    <img src="../assets/img/services/dental-station.jpg" alt="Dedicated veterinary dental station" loading="lazy">
                    <img src="../assets/img/services/dental-cat.jpg" alt="Dental cleaning on a cat" loading="lazy">
                </div>
            </div>
            <div class="col-lg-7">
                <div class="svc-card h-100">
                    <p>
                        Dental care and oral hygiene are fundamental to the health, comfort, and well-being of
                        your pet dog or cat. Every pet parent should embrace regular dental care as an essential
                        part of responsible pet ownership. The oral cavity and teeth are often a reflection of your
                        pet's overall health, and maintaining good oral hygiene can help prevent pain, infection,
                        bad breath, and a variety of dental and systemic health problems.
                    </p>
                    <p>
                        At our clinic, we are committed to educating pet owners about the importance of oral health
                        and providing practical guidance on the best dental care practices for their pets. Our
                        veterinarians will enrich you with expert advice on maintaining healthy teeth and gums,
                        ensuring your pet enjoys fresh breath and optimal oral health throughout their life.
                    </p>
                    <p class="mb-0">
                        We provide professional dental healthcare services through our
                        <strong>dedicated dental station</strong>, equipped with state-of-the-art facilities
                        designed for both preventive dental maintenance and advanced treatment of dental diseases.
                        Whether your pet requires routine dental care, plaque and tartar removal, periodontal
                        treatment, or comprehensive oral health management, our team is committed to delivering
                        the highest standard of care.
                    </p>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-lg-6">
                <div class="svc-card h-100">
                    <h3>Our Dental Services Include</h3>
                    <ul class="check-list">
                        <li>Comprehensive Oral and Dental Examinations</li>
                        <li>Preventive Dental Care and Oral Hygiene Programs</li>
                        <li>Professional Teeth Cleaning and Polishing</li>
                        <li>Plaque and Tartar Removal</li>
                        <li>Gum Health Assessment and Periodontal Care</li>
                        <li>Treatment of Dental and Oral Diseases</li>
                        <li>Bad Breath (Halitosis) Management</li>
                        <li>Pet Owner Education on Home Dental Care</li>
                        <li>Long-Term Oral Health Monitoring</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="svc-card trust-card h-100">
                    <h3>Benefits of Regular Dental Care</h3>
                    <ul class="check-list">
                        <li>Maintains healthy teeth and gums</li>
                        <li>Prevents plaque and tartar buildup</li>
                        <li>Reduces bad breath and oral infections</li>
                        <li>Enhances comfort and quality of life</li>
                        <li>Supports overall health and well-being</li>
                        <li>Helps prevent tooth loss and periodontal disease</li>
                        <li>Promotes fresh breath and a clean, healthy mouth</li>
                    </ul>
                </div>
            </div>
        </div>

        <p class="mt-4 mb-0">
            Our goal is to keep dental plaque and tartar under control, maintain healthy gums, and help your pet
            enjoy fresh breath and strong, gleaming teeth throughout their life.
        </p>

        <blockquote class="pull-quote">"Healthy gums, fresh breath, and sparkling teeth are the foundation of a healthier, happier pet."</blockquote>
    </div>
</section>


<!-- ===================== 9. GROOMING ===================== -->
<section class="section svc" id="grooming">
    <div class="container">
        <header class="svc-head">
            <span class="svc-num">09</span>
            <div>
                <h2>Grooming Services</h2>
                <p class="svc-lead">Professional grooming and coat care for cats and dogs.</p>
            </div>
        </header>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <img src="../assets/img/services/grooming.jpg"
                     alt="Professional pet grooming"
                     class="svc-img fill"
                     loading="lazy">
            </div>
            <div class="col-lg-7">
                <div class="svc-card h-100">
                    <p>
                        Grooming is an essential component of your pet's overall health, hygiene, and well-being.
                        Whether you own a cat or a dog, regular grooming at the appropriate intervals is
                        fundamental to maintaining healthy skin and coat condition, preventing discomfort, and
                        enhancing your pet's quality of life.
                    </p>
                    <p>
                        At our facility, grooming goes beyond appearance. We believe in educating pet owners about
                        the importance of routine grooming and providing expert guidance on the best grooming
                        practices for their pets. A well-groomed pet is healthier, happier, and a source of pride
                        for every responsible pet parent.
                    </p>
                    <p class="mb-0">
                        Our comprehensive grooming program is designed for both <strong>cats and dogs</strong> and
                        can be customized according to your pet's needs. Services may be selected individually or
                        as part of a complete grooming package.
                    </p>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-lg-6">
                <div class="svc-card h-100">
                    <h3>Our Grooming Services Include</h3>
                    <ul class="check-list">
                        <li>Premium bath with high-quality shampoos</li>
                        <li>Professional blow drying and coat conditioning</li>
                        <li>Deodorizing spray application</li>
                        <li>Ear cleaning and hygiene care</li>
                        <li>Nail trimming and paw care</li>
                        <li>Full body hair clipping and coat management</li>
                        <li>Breed-specific styling and hair dressing</li>
                        <li>Skin and coat health assessment</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="svc-card h-100">
                    <h3>Specialized Therapeutic Grooming</h3>
                    <p>We offer a selection of medicated shampoos specifically chosen according to your pet's skin condition, including:</p>
                    <ul class="check-list">
                        <li>Antibacterial shampoos</li>
                        <li>Antifungal shampoos</li>
                        <li>Insecticidal and anti-parasitic shampoos</li>
                        <li>Therapeutic skin care treatments</li>
                    </ul>
                    <p class="mb-0 mt-3">
                        These treatments help manage skin disorders while promoting a healthy, clean, and
                        comfortable coat.
                    </p>
                </div>
            </div>
        </div>

        <div class="svc-card mt-4">
            <h3>Professional Clipping and Styling</h3>
            <p>
                Our grooming team provides <strong>full-body hair clipping services for both cats and dogs</strong>,
                with or without sedation depending on the pet's temperament, level of cooperation, and overall
                welfare requirements. Animal comfort and safety remain our highest priorities throughout the
                grooming process.
            </p>
            <p class="mb-0">
                We also offer <strong>specialized grooming and breed-specific styling</strong> performed by our
                <strong>dedicated Certified Pet Groomer</strong>, ensuring that every pet receives professional
                care tailored to recognized breed standards and individual owner preferences.
            </p>
        </div>

        <h3 class="svc-sub">Benefits of Regular Grooming</h3>
        <ul class="why-grid">
            <li>Maintains healthy skin and coat condition</li>
            <li>Reduces shedding, matting, and unpleasant odors</li>
            <li>Helps prevent skin infections and parasite infestations</li>
            <li>Promotes ear and nail health</li>
            <li>Improves comfort and overall well-being</li>
            <li>Enables early detection of health concerns</li>
            <li>Enhances appearance and breed presentation</li>
            <li>Strengthens the bond between pets and their caregivers</li>
        </ul>

        <blockquote class="pull-quote">"A well-groomed pet is a healthy, happy, and confident companion. Our beloved pets deserve to look and feel their very best, every day."</blockquote>
    </div>
</section>


<section class="section">
    <div class="container narrow text-center">
        <h2>Book a Veterinary Appointment</h2>

        <p>
            Contact our team to discuss your animal's healthcare needs
            or arrange a consultation.
        </p>

        <a class="btn btn-brand" href="<?= e(url('contact')) ?>#appointment">
            <?= e(t('nav.book')) ?>
        </a>
    </div>
</section>

<style>
/* Anchor offset so section titles are not hidden under a sticky header */
.svc { scroll-margin-top: 90px; }

/* ---------- Section header ---------- */
.svc-head {
    display: flex;
    align-items: center;
    gap: 1.1rem;
    margin-bottom: 1.75rem;
    padding-bottom: 1.25rem;
    border-bottom: 2px solid rgba(44, 90, 64, .14);
}

.svc-num {
    flex: 0 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 3.4rem;
    height: 3.4rem;
    font-size: 1.15rem;
    font-weight: 700;
    color: #fff;
    background: #2c5a40;
    border-radius: 16px;
    box-shadow: 0 8px 18px rgba(25, 55, 35, .22);
}

.svc-head h2 { margin-bottom: .25rem; }
.svc-lead    { margin: 0; opacity: .8; }

/* ---------- Cards & text ---------- */
.svc-card {
    padding: 1.75rem;
    background: #fff;
    border: 1px solid rgba(40, 75, 55, .12);
    border-radius: 18px;
    box-shadow: 0 8px 28px rgba(25, 55, 35, .06);
}

.svc-card h3 { margin-bottom: 1rem; }
.svc-card p:last-child { margin-bottom: 0; }
.svc-card.trust-card { background: #f5f8f3; }

.svc-sub {
    margin: 2rem 0 1rem;
}

.svc h4 {
    margin: 2rem 0 1rem;
    font-size: 1.1rem;
    color: #2c5a40;
}

/* ---------- Images ---------- */
.svc-img {
    display: block;
    width: 100%;
    height: auto;
    object-fit: cover;
    border-radius: 18px;
    box-shadow: 0 12px 30px rgba(25, 55, 35, .14);
}

.svc-img.fill { height: 100%; min-height: 260px; }

.gallery {
    display: grid;
    gap: 1rem;
}

.gallery.g-2 { grid-template-columns: repeat(2, 1fr); }
.gallery.g-3 { grid-template-columns: repeat(3, 1fr); }
.gallery.g-4 { grid-template-columns: repeat(4, 1fr); }
.gallery.stack { grid-template-columns: 1fr; }

.gallery img {
    display: block;
    width: 100%;
    height: 100%;
    aspect-ratio: 4 / 3;
    object-fit: cover;
    border-radius: 14px;
    box-shadow: 0 8px 22px rgba(25, 55, 35, .12);
}

.gallery.wide img { aspect-ratio: 16 / 10; }
.gallery.tall img { aspect-ratio: 5 / 4; }

.gallery figure {
    position: relative;
    margin: 0;
    overflow: hidden;
    border-radius: 14px;
}

.gallery figure img { box-shadow: none; border-radius: 0; }

.gallery figcaption,
.species-gallery figcaption {
    position: absolute;
    left: 0; right: 0; bottom: 0;
    padding: 1.4rem .8rem .6rem;
    font-size: .85rem;
    font-weight: 600;
    color: #fff;
    background: linear-gradient(to top, rgba(10, 30, 18, .75), transparent);
}

.species-gallery {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: .85rem;
    margin-bottom: 1.5rem;
}

.species-gallery figure {
    position: relative;
    margin: 0;
    overflow: hidden;
    border-radius: 16px;
    box-shadow: 0 10px 24px rgba(25, 55, 35, .14);
}

.species-gallery img {
    display: block;
    width: 100%;
    aspect-ratio: 3 / 4;
    object-fit: cover;
    transition: transform .4s ease;
}

.species-gallery figure:hover img { transform: scale(1.06); }

.device-frame {
    padding: 1rem;
    background: #fff;
    border: 1px solid rgba(40, 75, 55, .12);
    border-radius: 18px;
    box-shadow: 0 8px 24px rgba(25, 55, 35, .08);
}

.device-frame img { display: block; width: 100%; height: auto; border-radius: 10px; }

.diagram {
    display: block;
    width: 100%;
    max-height: 230px;
    margin: 0 auto 1.25rem;
    object-fit: contain;
}

/* ---------- Lists ---------- */
.check-list {
    display: grid;
    gap: .6rem 1.5rem;
    margin: 0;
    padding: 0;
    list-style: none;
}

.check-list.cols-2 { grid-template-columns: repeat(2, 1fr); }
.check-list.cols-3 { grid-template-columns: repeat(3, 1fr); }

.check-list li {
    position: relative;
    padding-left: 2rem;
    line-height: 1.55;
}

.check-list li::before {
    content: "✓";
    position: absolute;
    left: 0;
    top: .15rem;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 1.35rem;
    height: 1.35rem;
    font-size: .75rem;
    font-weight: 700;
    color: #fff;
    background: #2c5a40;
    border-radius: 50%;
}

/* "Why choose / benefits" tiles */
.why-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: .85rem;
    margin: 0;
    padding: 0;
    list-style: none;
}

.why-grid li {
    position: relative;
    padding: .9rem 1rem .9rem 2.9rem;
    line-height: 1.5;
    background: #f5f8f3;
    border: 1px solid rgba(40, 75, 55, .1);
    border-radius: 14px;
}

.why-grid li::before {
    content: "✔";
    position: absolute;
    left: 1rem;
    top: .95rem;
    font-size: 1rem;
    color: #2c5a40;
}

.why-grid.compact { grid-template-columns: repeat(2, 1fr); }

/* ---------- Quotes ---------- */
.pull-quote {
    margin: 2rem 0 0;
    padding: 1.25rem 1.5rem;
    font-size: 1.1rem;
    font-weight: 600;
    line-height: 1.6;
    text-align: center;
    color: #2c5a40;
    background: #f5f8f3;
    border-left: 5px solid #2c5a40;
    border-radius: 14px;
}

.block-quote {
    margin: 1.5rem 0 0;
    padding-left: 1rem;
    font-weight: 600;
    color: #2c5a40;
    border-left: 4px solid rgba(44, 90, 64, .35);
}

/* ---------- Sub-blocks inside Surgery ---------- */
.svc-block {
    margin-top: 2.5rem;
    padding: 1.75rem;
    background: #fff;
    border: 1px solid rgba(40, 75, 55, .12);
    border-radius: 20px;
    box-shadow: 0 8px 28px rgba(25, 55, 35, .06);
    scroll-margin-top: 90px;
}

.svc-block-head { margin-bottom: 1.25rem; }
.svc-block-head h3 { margin: .35rem 0 0; }

.svc-tag {
    display: inline-block;
    padding: .22rem .75rem;
    font-size: .75rem;
    font-weight: 600;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: #2c5a40;
    background: rgba(44, 90, 64, .09);
    border-radius: 999px;
}

.recovery-strip {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-top: 2.5rem;
    padding: 1rem;
    background: #f5f8f3;
    border-radius: 20px;
}

.recovery-strip img {
    flex: 0 0 200px;
    width: 200px;
    height: 200px;
    object-fit: cover;
    border-radius: 14px;
}

.recovery-strip h3 { margin: .4rem 0 .5rem; }

/* ---------- PETStrack ---------- */
.petstrack-card {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-top: 1.5rem;
    padding: 1.25rem 1.5rem;
    background: #f5f8f3;
    border: 1px dashed rgba(44, 90, 64, .35);
    border-radius: 18px;
}

.petstrack-card img {
    flex: 0 0 150px;
    width: 150px;
    height: auto;
    object-fit: contain;
}

/* ---------- Responsive ---------- */
@media (max-width: 991.98px) {
    .species-gallery { grid-template-columns: repeat(3, 1fr); }
    .gallery.g-4 { grid-template-columns: repeat(2, 1fr); }
    .check-list.cols-3 { grid-template-columns: repeat(2, 1fr); }
    .why-grid { grid-template-columns: repeat(2, 1fr); }
    .gallery.stack { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 575.98px) {
    .svc-head { gap: .8rem; }
    .svc-num { width: 2.8rem; height: 2.8rem; font-size: 1rem; border-radius: 12px; }
    .svc-head h2 { font-size: 1.25rem; }

    .svc-card, .svc-block { padding: 1.2rem; }

    .species-gallery { grid-template-columns: repeat(2, 1fr); }
    .gallery.g-3, .gallery.g-2 { grid-template-columns: 1fr; }
    .gallery.g-4 { grid-template-columns: repeat(2, 1fr); }
    .gallery.stack { grid-template-columns: 1fr; }

    .check-list.cols-2, .check-list.cols-3,
    .why-grid, .why-grid.compact { grid-template-columns: 1fr; }

    .recovery-strip, .petstrack-card { flex-direction: column; align-items: flex-start; }
    .recovery-strip img { width: 100%; flex-basis: auto; height: 200px; }
    .petstrack-card img { width: 140px; flex-basis: auto; }

    .pull-quote { font-size: 1rem; padding: 1rem; text-align: left; }
}
</style>
<?php require __DIR__ . '/includes/footer.php'; ?>
