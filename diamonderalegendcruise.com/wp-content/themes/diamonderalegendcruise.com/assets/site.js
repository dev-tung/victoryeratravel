document.documentElement.classList.add('js');
document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('.menu-toggle');
    var navigation = document.getElementById('primary-nav');
    var video = document.querySelector('.hero video');
    if (video && window.matchMedia('(prefers-reduced-motion: no-preference)').matches && !(navigator.connection && navigator.connection.saveData)) {
        var playback = video.play();
        if (playback) {
            playback.catch(function (error) {
                console.warn('Legend video could not play; showing the poster instead.', error);
            });
        }
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
        var revealSelector = [
            '.hero-content > *',
            '.hero-bottom > *',
            '.page-hero-content > *',
            '.split > *',
            '.section-heading',
            '.signature-card',
            '.tier-card',
            '.day-night',
            '.deck-card',
            '.deck-row > *',
            '.material-grid > div',
            '.gallery-grid > a',
            '.journey-layout > div',
            '.journey-steps li',
            '.transport-layout > *',
            '.transport-gallery img',
            '.faq-layout > *',
            '.faq-list details',
            '.itinerary-intro > *',
            '.timeline article',
            '.before-book > *',
            '.narrow > *',
            '.policy-list > div',
            '.contact-layout > *',
            '.booking-layout > *',
            '.footer-grid > div',
            '.cta .wrap > *'
        ].join(',');
        var revealElements = Array.prototype.slice.call(document.querySelectorAll(revealSelector));
        if (revealElements.length) {
            var revealDelays = new WeakMap();
            var revealObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -32px 0px' });

            revealElements.forEach(function (element) {
                var parent = element.parentElement;
                var delay = revealDelays.get(parent) || 0;
                element.style.setProperty('--motion-delay', Math.min(delay, 360) + 'ms');
                revealDelays.set(parent, delay + 80);
                element.classList.add('motion-reveal');
            });
            document.documentElement.classList.add('motion-ready');
            revealElements.forEach(function (element) {
                revealObserver.observe(element);
            });
        }
    }

    // Day/dusk comparison: the range input sets how much of the dusk image is uncovered.
    Array.prototype.forEach.call(document.querySelectorAll('.day-night'), function (compare) {
        var range = compare.querySelector('input[type="range"]');
        var update = function () {
            compare.style.setProperty('--reveal', range.value + '%');
        };
        range.addEventListener('input', update);
        update();
    });

    // Lightbox for gallery and deck images; links still open the image directly without JavaScript.
    var lightbox = document.querySelector('.lightbox');
    var lightboxLinks = Array.prototype.slice.call(document.querySelectorAll('.gallery-grid a, .deck-media a'));
    if (lightbox && typeof lightbox.showModal === 'function' && lightboxLinks.length) {
        var lightboxImage = lightbox.querySelector('img');
        var lightboxCaption = lightbox.querySelector('figcaption');
        var lightboxIndex = 0;
        var showImage = function (index) {
            lightboxIndex = (index + lightboxLinks.length) % lightboxLinks.length;
            var link = lightboxLinks[lightboxIndex];
            lightboxImage.src = link.getAttribute('href');
            lightboxImage.alt = link.querySelector('img').alt;
            lightboxCaption.textContent = link.getAttribute('data-caption') || '';
        };
        lightboxLinks.forEach(function (link, index) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                showImage(index);
                lightbox.showModal();
            });
        });
        lightbox.querySelector('.lightbox-close').addEventListener('click', function () {
            lightbox.close();
        });
        lightbox.querySelector('.lightbox-prev').addEventListener('click', function () {
            showImage(lightboxIndex - 1);
        });
        lightbox.querySelector('.lightbox-next').addEventListener('click', function () {
            showImage(lightboxIndex + 1);
        });
        lightbox.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft') {
                showImage(lightboxIndex - 1);
            } else if (event.key === 'ArrowRight') {
                showImage(lightboxIndex + 1);
            } else if (event.key === 'Escape') {
                event.preventDefault();
                lightbox.close();
            }
        });
        // A click on the backdrop lands on the dialog element itself.
        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) {
                lightbox.close();
            }
        });
    }

    var contactToggle = document.querySelector('.contact-toggle');
    var contactOptions = document.getElementById('quick-contact-options');
    if (contactToggle && contactOptions) {
        contactToggle.addEventListener('click', function () {
            var expanded = contactToggle.getAttribute('aria-expanded') === 'true';
            contactToggle.setAttribute('aria-expanded', String(!expanded));
            contactToggle.setAttribute('aria-label', expanded ? 'Show quick contact options' : 'Hide quick contact options');
            contactToggle.closest('.contact-float').classList.toggle('is-collapsed', expanded);
        });
    }
    var backToTop = document.querySelector('.back-to-top');
    if (backToTop) {
        var updateBackToTopVisibility = function () {
            backToTop.classList.toggle('is-visible', window.scrollY > 300);
        };
        updateBackToTopVisibility();
        window.addEventListener('scroll', updateBackToTopVisibility, { passive: true });
    }
    var bookingForm = document.querySelector('.booking-form');
    if (bookingForm) {
        // Mirrors the server-side checks in del_handle_booking().
        var requiredMessages = {
            first_name: 'Please enter your first name.',
            last_name: 'Please enter your last name.',
            email: 'Please enter your email address.',
            phone: 'Please enter your phone number.',
            country: 'Please enter your country of residence.',
            date: 'Please choose a departure date.',
            adults: 'Please enter the number of adults.',
            children: 'Please enter the number of children aged 5–8 (0 if none).',
            infants: 'Please enter the number of children aged 0–4 (0 if none).',
            package: 'Please choose a transfer preference.',
            pickup: 'Please enter your hotel name and address in Ha Noi for pick-up.'
        };
        // Mirrors del_package_needs_pickup(): only Ha Noi packages include hotel pick-up.
        var pickupNeeded = function () {
            return /^hanoi_/.test(bookingForm.elements['package'].value);
        };
        var bookingFieldError = function (field) {
            var value = field.value.trim();
            if (field.name === 'pickup') {
                return !value && pickupNeeded() ? requiredMessages.pickup : '';
            }
            if (!value) {
                return requiredMessages[field.name];
            }
            if (field.name === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                return 'Please enter a valid email address, e.g. name@example.com.';
            }
            if (field.name === 'phone' && !/^\+?[0-9 ().-]{6,50}$/.test(value)) {
                return 'Please enter a valid phone number (at least 6 digits), e.g. +84 824 352 222.';
            }
            if (field.name === 'date') {
                var minDate = field.min || field.getAttribute('data-min');
                if (minDate && value < minDate) {
                    return field.getAttribute('data-min-message') || 'The departure date cannot be in the past.';
                }
            }
            if (field.type === 'number' && (!/^\d+$/.test(value) || +value < +field.min || +value > +field.max)) {
                return 'Please enter a whole number from ' + field.min + ' to ' + field.max + '.';
            }
            return '';
        };
        var showFieldError = function (field, message) {
            var label = field.closest('label');
            var error = label.querySelector('.field-error');
            if (!message) {
                field.removeAttribute('aria-invalid');
                if (error) {
                    error.remove();
                }
                return;
            }
            if (!error) {
                error = document.createElement('span');
                error.className = 'field-error';
                label.appendChild(error);
            }
            error.textContent = message;
            field.setAttribute('aria-invalid', 'true');
        };
        var bookingFields = Array.prototype.filter.call(bookingForm.elements, function (field) {
            return requiredMessages.hasOwnProperty(field.name);
        });
        var bookingSummary = document.createElement('p');
        bookingSummary.className = 'form-status form-status--error';
        bookingSummary.setAttribute('role', 'alert');
        bookingSummary.hidden = true;
        bookingForm.querySelector('h3').after(bookingSummary);
        var submitButton = bookingForm.querySelector('button[type="submit"]');
        var submitLabel = submitButton.innerHTML;

        bookingFields.forEach(function (field) {
            var revalidate = function () {
                if (field.hasAttribute('aria-invalid')) {
                    showFieldError(field, bookingFieldError(field));
                    bookingSummary.hidden = !bookingForm.querySelector('[aria-invalid="true"]');
                }
            };
            field.addEventListener('input', revalidate);
            field.addEventListener('change', revalidate);
            field.addEventListener('blur', function () {
                if (field.value.trim()) {
                    showFieldError(field, bookingFieldError(field));
                }
            });
        });
        // Switching package changes whether the pick-up address is needed.
        bookingForm.elements['package'].addEventListener('change', function () {
            var pickup = bookingForm.elements.pickup;
            if (pickup.hasAttribute('aria-invalid')) {
                showFieldError(pickup, bookingFieldError(pickup));
                bookingSummary.hidden = !bookingForm.querySelector('[aria-invalid="true"]');
            }
        });
        // Before the first departure, an earlier date is announced in an alert and cleared as soon as it is chosen.
        var dateField = bookingForm.elements.date;
        if (dateField.hasAttribute('data-min-message')) {
            var checkFirstDeparture = function (event) {
                // While a year is typed digit by digit, browsers report 0002, 0020, 0202…; wait for four digits unless the field is left.
                var typingYear = event.type === 'change' && dateField.value.slice(0, 4) < '1000';
                if (dateField.value && dateField.value < dateField.getAttribute('data-min') && !typingYear) {
                    var message = dateField.getAttribute('data-min-message');
                    dateField.value = '';
                    showFieldError(dateField, message);
                    window.alert(message);
                }
            };
            dateField.addEventListener('change', checkFirstDeparture);
            dateField.addEventListener('blur', checkFirstDeparture);
        }

        var showBookingStatus = function (message, success) {
            var serverStatus = bookingForm.querySelector('.form-status[role="status"]');
            if (serverStatus) {
                serverStatus.remove();
            }
            bookingSummary.textContent = message;
            bookingSummary.className = 'form-status ' + (success ? 'form-status--success' : 'form-status--error');
            bookingSummary.hidden = false;
        };
        var setBookingLoading = function (loading) {
            bookingForm.classList.toggle('is-submitting', loading);
            bookingForm.setAttribute('aria-busy', String(loading));
            submitButton.classList.toggle('is-loading', loading);
            submitButton.disabled = loading;
            submitButton.innerHTML = loading ? '<span class="button-spinner" aria-hidden="true"></span> Sending…' : submitLabel;
        };
        var showInvalidFields = function (invalid, message) {
            showBookingStatus(message || (invalid.length === 1 ? 'Please correct the highlighted field below.' : 'Please correct the ' + invalid.length + ' highlighted fields below.'), false);
            if (invalid.length) {
                invalid[0].scrollIntoView({ block: 'center' });
                invalid[0].focus({ preventScroll: true });
            } else {
                bookingSummary.scrollIntoView({ block: 'center' });
            }
        };

        bookingForm.addEventListener('submit', function (event) {
            event.preventDefault();
            if (bookingForm.classList.contains('is-submitting')) {
                return;
            }
            var invalid = bookingFields.filter(function (field) {
                var message = bookingFieldError(field);
                showFieldError(field, message);
                return message;
            });
            if (invalid.length) {
                showInvalidFields(invalid);
                return;
            }
            bookingSummary.hidden = true;
            setBookingLoading(true);
            var data = new FormData(bookingForm);
            data.append('ajax', '1');
            // getAttribute: the hidden <input name="action"> shadows bookingForm.action.
            fetch(bookingForm.getAttribute('action'), { method: 'POST', body: data, credentials: 'same-origin' })
                .then(function (response) {
                    return response.json();
                })
                .then(function (result) {
                    if (result.status === 'invalid') {
                        // Server-side errors the browser checks did not catch.
                        var serverInvalid = [];
                        var otherMessage = '';
                        Object.keys(result.errors).forEach(function (name) {
                            var field = bookingForm.elements[name];
                            if (field && requiredMessages.hasOwnProperty(name)) {
                                showFieldError(field, result.errors[name]);
                                serverInvalid.push(field);
                            } else {
                                otherMessage = result.errors[name];
                            }
                        });
                        showInvalidFields(serverInvalid, serverInvalid.length ? '' : otherMessage);
                        return;
                    }
                    showBookingStatus(result.message, result.status === 'sent');
                    bookingSummary.scrollIntoView({ block: 'center' });
                    if (result.status === 'sent') {
                        bookingForm.reset();
                    }
                })
                .catch(function () {
                    showBookingStatus('Your enquiry could not be sent. Please check your connection or contact us by phone or email.', false);
                })
                .then(function () {
                    setBookingLoading(false);
                });
        });
    }
    if (!toggle || !navigation) {
        return;
    }

    toggle.addEventListener('click', function () {
        var open = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', String(!open));
        navigation.classList.toggle('is-open', !open);
    });

    navigation.addEventListener('click', function (event) {
        if (event.target.closest('a')) {
            toggle.setAttribute('aria-expanded', 'false');
            navigation.classList.remove('is-open');
        }
    });
});
