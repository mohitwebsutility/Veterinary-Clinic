<?php
declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/forms.php';

redirect_preferred_lang('contact');

$pagePath = 'contact';
$pageTitle = t('meta.contact_title');
$pageDescription = t('meta.contact_desc');
$activeNav = 'contact';
$crumbCurrent = t('contact.crumb');


$old = [];
$formErrors = [];
$activeForm = '';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $activeForm = (string) ($_POST['form'] ?? '');


    if ($activeForm === 'contact') {

        $result = process_contact($_POST);

    } elseif ($activeForm === 'appointment') {

        $result = process_appointment($_POST);

    } else {

        $result = [
            'ok' => false,
            'message' => t('form.error_generic'),
            'errors' => []
        ];

    }



    if (wants_json()) {

        json_response(
            $result,
            $result['ok'] ? 200 : 422
        );

    }



    if ($result['ok']) {

        flash('form_ok', $result['message']);

        redirect(
            url('contact') .
            ($activeForm === 'appointment'
            ? '#appointment'
            : '#message')
        );

    }


    $old = $_POST;
    $formErrors = $result['errors'] ?? [];
    $formMessage = $result['message'];

}



$notice = flash('form_ok');

$contactErrors = $activeForm === 'contact';



require __DIR__ . '/includes/header.php';

?>



<section class="page-hero">

<div class="container">

<?php require __DIR__ . '/includes/crumbs.php'; ?>





<section class="section">

    <div class="container">

        <div class="row g-3">

            <?php

            $tiles = [

                [
                    'bi-geo-alt',
                    'Address',
                    'P.O. Box 182, P.C. 512, Al Buraymi, Oman',
                    ''
                ],

                [
                    'bi-telephone',
                    'Phone',
                    '+96877471050',
                    'tel:+96877471050'
                ],

                [
                    'bi-whatsapp',
                    'WhatsApp',
                    '+968 9934 9915',
                    'https://wa.me/96899349915'
                ],

                [
                    'bi-envelope',
                    'Email',
                    'veterinaryclinicdqtestllc@gmail.com',
                    'mailto:veterinaryclinicdqtestllc@gmail.com'
                ],

                [
                    'bi-clock',
                    'Opening hours',
                    'Saturday–Thursday: 8:00–13:00 and 17:00–20:00. Friday: Holiday.',
                    ''
                ]

            ];

            foreach ($tiles as [$icon, $label, $value, $href]):

            ?>

                <div class="col-md-6 col-xl-4">

                    <article class="soft-card info-tile">

                        <div class="icon-bubble">
                            <i class="bi <?= e($icon) ?>"></i>
                        </div>

                        <h2 class="h3">
                            <?= e($label) ?>
                        </h2>

                        <?php if ($href !== ''): ?>

                            <p>
                                <a
                                    href="<?= e($href) ?>"
                                    <?php if (str_starts_with($href, 'https://wa.me/')): ?>
                                        target="_blank"
                                        rel="noopener noreferrer"
                                    <?php endif; ?>
                                >
                                    <?= e($value) ?>
                                </a>
                            </p>

                        <?php else: ?>

                            <p>
                                <?= e($value) ?>
                            </p>

                        <?php endif; ?>

                    </article>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section class="section" id="message">

    <div class="container">

        <div class="row g-4">

            <div class="col-lg-6">

                <div class="soft-card">

                    <h2>
                        Send a message
                    </h2>

                    <p>
                        Contact us for appointments, enquiries, or animal healthcare support.
                    </p>

                    <form
                        id="contact-form"
                        class="ajax-form clinic-form"
                        method="post"
                        action="<?= e(url('contact')) ?>"
                    >

                        <input type="hidden" name="form" value="contact">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e(csrf_token()) ?>"
                        >

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label" for="contact-name">
                                    Name
                                </label>

                                <input
                                    class="form-control"
                                    id="contact-name"
                                    name="name"
                                    type="text"
                                    autocomplete="name"
                                    value="<?= e((string) ($old['name'] ?? '')) ?>"
                                    required
                                >

                            </div>

                            <div class="col-md-6">

                                <label class="form-label" for="contact-phone">
                                    Phone
                                </label>

                                <input
                                    class="form-control"
                                    id="contact-phone"
                                    name="phone"
                                    type="tel"
                                    autocomplete="tel"
                                    value="<?= e((string) ($old['phone'] ?? '')) ?>"
                                    required
                                >

                            </div>

                            <div class="col-md-6">

                                <label class="form-label" for="contact-email">
                                    Email
                                </label>

                                <input
                                    class="form-control"
                                    id="contact-email"
                                    name="email"
                                    type="email"
                                    autocomplete="email"
                                    value="<?= e((string) ($old['email'] ?? '')) ?>"
                                    required
                                >

                            </div>

                            <div class="col-md-6">

                                <label class="form-label" for="contact-animal">
                                    Animal
                                </label>

                                <select
                                    class="form-select"
                                    id="contact-animal"
                                    name="animal_type"
                                    required
                                >

                                    <option value="">Choose an animal</option>

                                    <?php
                                    $animals = [
                                        'Cat',
                                        'Dog',
                                        'Bird',
                                        'Camel',
                                        'Goat',
                                        'Sheep',
                                        'Horse',
                                        'Other'
                                    ];

                                    $selectedAnimal = (string) ($old['animal_type'] ?? '');
                                    ?>

                                    <?php foreach ($animals as $animal): ?>

                                        <option
                                            value="<?= e($animal) ?>"
                                            <?= $selectedAnimal === $animal ? 'selected' : '' ?>
                                        >
                                            <?= e($animal) ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="col-12">

                                <label class="form-label" for="contact-message">
                                    Message
                                </label>

                                <textarea
                                    class="form-control"
                                    id="contact-message"
                                    name="message"
                                    rows="5"
                                    required
                                ><?= e((string) ($old['message'] ?? '')) ?></textarea>

                            </div>

                            <div class="col-12">

                                <button class="btn btn-brand" type="submit">
                                    Send Message
                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

            <div class="col-lg-6" id="appointment">

                <div class="soft-card">

                    <h2>
                        Request an appointment
                    </h2>

                    <p>
                        Choose a preferred day. It is a request, not a confirmed booking, until we reply.
                    </p>

                    <?php

                    $formId = 'appointment-page-form';

                    require __DIR__ . '/includes/appointment-form.php';

                    ?>

                </div>

            </div>

        </div>

        <div class="mt-4">

            <h2>
                Find the clinic
            </h2>

            <iframe
                class="map-frame"
                title="Clinic location"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                src="https://maps.google.com/maps?q=Al%20Buraymi%20Oman&z=14&output=embed"
            ></iframe>

        </div>

    </div>

</section>




<?php require __DIR__ . '/includes/footer.php'; ?>