/* Add / Edit Deal form: inline checks and social link rows. The server repeats every check. */
(function ($) {
  var form = $('#dealform');
  if (!form.length) return;

  // Same rules as gw_deal_phone() in deal_form_helpers.php: any country, several numbers and names allowed.
  function validPhone(value) {
    return value === '' || (value.replace(/[^0-9]/g, '').length >= 6 && value.length <= 255);
  }

  function show(input, message) {
    var field = input.closest('.gwd-field');
    var note = field.children('small');
    if (!note.length) note = $('<small>').appendTo(field);
    if (note.data('hint') === undefined) note.data('hint', note.text());
    note.text(message || note.data('hint')).toggleClass('gwd-error', !!message);
    input.toggleClass('gwd-invalid', !!message).attr('aria-invalid', message ? 'true' : null);
    return !message;
  }

  function check(input) {
    var value = $.trim(input.val());
    var message = '';
    if (input.prop('disabled')) return true;
    if (input.prop('required') && value === '') {
      message = 'This field is required.';
    } else if (input.hasClass('gwd-phone')) {
      if (!validPhone(value)) message = 'Enter a phone number with at least 6 digits.';
    } else if (input[0].validity && !input[0].validity.valid) {
      message = input[0].validationMessage;
    } else if (input.is('#txtBPincode') && !/^\d*$/.test(value)) {
      message = 'Numbers only.';
    } else if (input.is('#history_to_date') && $('#historydate').val() > value) {
      message = 'To Date must be the same as or after From Date.';
    }
    return show(input, message);
  }

  var watched = '.gwd-phone, #txtemail, #txtdob, #txtBPincode, #dealType, #historydate, #history_to_date';
  form.on('change', watched, function () { check($(this)); if (this.id === 'historydate') check($('#history_to_date')); });

  $('#gwdAddSocial').on('click', function () {
    $($('#gwdSocialTpl').html()).appendTo('#gwdSocial').find('input').first().focus();
  });
  form.on('click', '.gwd-remove', function () { $(this).closest('.gwd-social-row').remove(); });

  form.on('submit', function (e) {
    var ok = true;
    form.find(watched).filter('input:not([readonly]), select').each(function () { if (!check($(this))) ok = false; });
    form.find('.gwd-social-row').each(function () {
      var inputs = $(this).find('input');
      var filled = inputs.filter(function () { return $.trim(this.value) !== ''; });
      inputs.removeClass('gwd-invalid');
      if (filled.length === 1) { inputs.not(filled).addClass('gwd-invalid'); ok = false; }
    });
    if (!ok) {
      e.preventDefault();
      form.find('.gwd-invalid').first().focus();
      return;
    }
    // Disable after the browser has collected the form, so the button's own value is still sent.
    var button = form.find('.gwd-btn-save');
    setTimeout(function () { button.prop('disabled', true); }, 0);
  });
  $(window).on('pageshow', function () { form.find('.gwd-btn-save').prop('disabled', false); });
})(jQuery);
