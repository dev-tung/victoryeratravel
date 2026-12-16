(function () {
  document.querySelectorAll('.service-form').forEach(function (form) {
    var status = form.querySelector('.service-form__status');
    var button = form.querySelector('button[type="submit"]');
    var buttonLabel = button.textContent;

    // A second date (check-out, return) can't be before the first one.
    form.querySelectorAll('[data-after]').forEach(function (field) {
      var first = document.getElementById(field.getAttribute('data-after'));
      if (!first) return;
      first.addEventListener('change', function () {
        field.min = first.value || first.min;
        if (field.value && first.value && field.value < first.value) field.value = '';
      });
    });

    // Flights: the return date only matters for return trips.
    var trip = form.elements.trip;
    var returnDate = form.elements.return_date;
    if (trip && returnDate) {
      var returnLabel = returnDate.closest('label');
      var syncTrip = function () {
        var isReturn = trip.value === 'Return';
        returnLabel.hidden = !isReturn;
        returnDate.required = isReturn;
        if (!isReturn) returnDate.value = '';
      };
      trip.addEventListener('change', syncTrip);
      syncTrip();
    }

    var showStatus = function (message, success) {
      status.textContent = message;
      status.classList.toggle('is-success', success);
      status.hidden = false;
    };
    var clearErrors = function () {
      form.querySelectorAll('.service-form__error').forEach(function (error) { error.remove(); });
      form.querySelectorAll('[aria-invalid]').forEach(function (field) { field.removeAttribute('aria-invalid'); });
    };

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      if (form.classList.contains('is-submitting')) return;
      clearErrors();
      form.classList.add('is-submitting');
      button.disabled = true;
      button.textContent = 'Sending…';
      var data = new FormData(form);
      data.append('ajax', '1');
      fetch(form.getAttribute('action'), { method: 'POST', body: data, credentials: 'same-origin' })
        .then(function (response) { return response.json(); })
        .then(function (result) {
          showStatus(result.message, result.status === 'sent');
          var first = null;
          Object.keys(result.errors || {}).forEach(function (name) {
            var field = form.elements[name];
            if (!field) return;
            var error = document.createElement('small');
            error.className = 'service-form__error';
            error.textContent = result.errors[name];
            field.setAttribute('aria-invalid', 'true');
            field.closest('label').appendChild(error);
            first = first || field;
          });
          if (result.status === 'sent') {
            form.reset();
            if (trip) trip.dispatchEvent(new Event('change'));
          }
          (first || status).scrollIntoView({ behavior: 'smooth', block: 'center' });
          if (first) first.focus({ preventScroll: true });
        })
        .catch(function () {
          showStatus('Your request could not be sent. Please check your connection or contact us by WhatsApp, Zalo or email.', false);
          status.scrollIntoView({ behavior: 'smooth', block: 'center' });
        })
        .then(function () {
          form.classList.remove('is-submitting');
          button.disabled = false;
          button.textContent = buttonLabel;
        });
    });
  });
})();
