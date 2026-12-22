<?php
/**
 * Shared appointment request form.
 * Expects $formId (string).
 * Optional $old and $formErrors when redisplaying failed post.
 */

declare(strict_types=1);

if (!defined('DQ_APP')) {
    http_response_code(403);
    exit('Forbidden');
}


$formId = $formId ?? 'appointment-form';

$old = $old ?? [];

$formErrors = $formErrors ?? [];

$showErrors = ($activeForm ?? '') === 'appointment';


$minDate = date('Y-m-d');

$maxDate = date('Y-m-d', strtotime('+6 months'));


/*
 Client services come from database
*/
$services = active_services();

?>

<form 
id="<?= e($formId) ?>"
class="ajax-form clinic-form"
method="post"
action="<?= e(url('contact')) ?>"
novalidate
data-error-generic="<?= e(t('form.error_generic')) ?>"
data-sending="<?= e(t('form.sending')) ?>">



<input type="hidden" name="form" value="appointment">

<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">





<div class="hp-field" aria-hidden="true">

<label for="<?= e($formId) ?>-hp">

<?= e(t('form.leave_blank')) ?>

</label>


<input 
type="text"
name="company_website"
id="<?= e($formId) ?>-hp"
tabindex="-1"
autocomplete="off"
value="">


</div>





<div class="form-alert"
data-form-alert
role="status"
aria-live="polite"
<?= $showErrors ? '' : 'hidden' ?>>


<?php if ($showErrors): ?>

<div class="alert alert-danger">

<?= e(t('form.check')) ?>

</div>

<?php endif; ?>


</div>






<div class="row g-3">





<div class="col-md-6">

<label class="form-label">

<?= e(t('appointment.owner')) ?>

</label>


<input
class="form-control"
name="owner_name"
required
maxlength="120"
value="<?= e($old['owner_name'] ?? '') ?>">


</div>







<div class="col-md-6">

<label class="form-label">

<?= e(t('form.phone')) ?>

</label>


<input
class="form-control"
name="phone"
type="tel"
required
maxlength="22"
value="<?= e($old['phone'] ?? '') ?>">


</div>







<div class="col-md-6">


<label class="form-label">

<?= e(t('form.animal')) ?>

</label>



<select 
class="form-select"
name="animal_type"
required>



<option value="">

Choose an animal

</option>


<?php foreach (animal_types() as $animal): ?>

<option 
value="<?= e($animal) ?>"
<?= (($old['animal_type'] ?? '') === $animal) ? 'selected' : '' ?>>


<?= e(t('animal.' . $animal)) ?>


</option>


<?php endforeach; ?>


</select>



</div>









<div class="col-md-6">


<label class="form-label">

<?= e(t('appointment.service')) ?>

</label>



<select 
class="form-select"
name="service_id"
required>



<option value="">

Choose a service

</option>




<?php foreach ($services as $service): ?>


<option 
value="<?= (int)$service['id'] ?>"
<?= ((int)($old['service_id'] ?? 0) === (int)$service['id']) ? 'selected' : '' ?>>


<?= e(localized($service,'title')) ?>


</option>



<?php endforeach; ?>



</select>



</div>








<div class="col-md-6">


<label class="form-label">

<?= e(t('appointment.date')) ?>

</label>



<input
class="form-control"
name="preferred_date"
type="date"
required
min="<?= e($minDate) ?>"
max="<?= e($maxDate) ?>"
value="<?= e($old['preferred_date'] ?? '') ?>">



</div>








<div class="col-12">


<label class="form-label">

<?= e(t('appointment.notes')) ?>

</label>



<textarea
class="form-control"
name="notes"
rows="3"
maxlength="2000"><?= e($old['notes'] ?? '') ?></textarea>



</div>








<div class="col-12">


<button class="btn btn-brand" type="submit">

<?= e(t('appointment.submit')) ?>


</button>



</div>




</div>



</form>