<?php
/**
 * The booking form. It appears inside book.php and at the top of the contact and audit pages.
 *
 * What happens when it is sent:
 *   1. The fields go to /send-lead.php, which emails them to the address in config.php.
 *   2. The form is replaced by the Calendly calendar, with the name and email already filled in.
 *   3. When a time is booked, the visitor is taken to the thank-you page.
 */
$lead_class = $lead_class ?? 'rv';
$lead_style = $lead_style ?? '--i:1';
$lead_message = $lead_message ?? false;   // true on the contact page only: adds the optional message box
?>
<form class="lead <?= keach_e($lead_class) ?>" id="lead" novalidate action="/send-lead.php" method="post" data-calendly="<?= keach_e(KEACH_CALENDLY) ?>" data-thanks="<?= keach_e(KEACH_THANKS_PATH) ?>" style="<?= keach_e($lead_style) ?>">
      <h3>Book your free audit call</h3>
      <div class="field"><label for="f-name">Your name</label><input id="f-name" name="name" autocomplete="name" required><span class="err">Please enter your name.</span></div>
      <div class="field"><label for="f-biz">Business name</label><input id="f-biz" name="business" autocomplete="organization" required><span class="err">Please enter your business name.</span></div>
      <div class="field"><label for="f-email">Email</label><input id="f-email" name="email" type="email" inputmode="email" autocomplete="email" required><span class="err">Please enter an email address we can reply to.</span></div>
      <div class="field"><label for="f-phone">Phone</label><input id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required><span class="err">Please enter a phone number we can reach you on.</span></div>
      <div class="field"><label for="f-site">Website <small>(optional)</small></label><input id="f-site" name="website" inputmode="url" autocomplete="url" placeholder="yourbusiness.com"></div>
      <div class="field"><label for="f-goal">What do you want more of?</label>
        <select id="f-goal" name="goal"><option>Booked appointments</option><option>Phone calls</option><option>Online orders</option><option>Walk-in customers</option><option>Not sure yet</option></select></div>
<?php if ($lead_message): ?>
      <div class="field full"><label for="f-msg">Message <small>(optional)</small></label><textarea id="f-msg" name="message" rows="4" maxlength="2000" placeholder="Anything you want us to know before the call"></textarea></div>
<?php endif; ?>
      <div class="hp-field" aria-hidden="true"><label for="f-company">Leave this field empty</label><input id="f-company" name="company_site" tabindex="-1" autocomplete="off"></div>
      <input type="hidden" name="ts" value="<?= time() ?>">
<?php if (($_GET['form'] ?? '') === 'error'): ?>
      <p class="form-error" role="alert">Please check your name, business, email and phone number, then try again.</p>
<?php endif; ?>
      <button class="btn btn-ink" type="submit">Choose a time <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true"><path d="M3 9h12M10 4l5 5-5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
      <p class="fine">Next you pick a time on our calendar. We don’t share your details.</p>
    </form>
