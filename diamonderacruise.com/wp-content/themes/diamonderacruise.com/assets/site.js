document.documentElement.classList.add('js');
document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('.menu-toggle');
    var navigation = document.getElementById('primary-nav');
    var video = document.querySelector('.hero video');
    if (video && window.matchMedia('(prefers-reduced-motion: no-preference)').matches && !(navigator.connection && navigator.connection.saveData)) {
        var playback = video.play();
        if (playback) {
            playback.catch(function (error) {
                console.warn('Cruise video could not play; showing the poster instead.', error);
            });
        }
    }
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
        var revealSelector = [
            '.topbar-inner > *',
            '.site-header .brand',
            '.navigation > a',
            '.hero-content > *',
            '.hero-bottom > *',
            '.page-hero-content > *',
            '.intro-strip .wrap > *',
            '.split > *',
            '.section-heading',
            '.fleet-card',
            '.feature-card',
            '.mission > *',
            '.facts-inner > *',
            '.facts-grid > div',
            '.gallery-grid > a',
            '.transport-layout > *',
            '.transport-gallery img',
            '.testimonial .wrap > *',
            '.faq-layout > *',
            '.faq-list details',
            '.tour-highlights > *',
            '.before-book > *',
            '.before-book-details > *',
            '.itinerary-intro > *',
            '.timeline article',
            '.inclusions > div',
            '.narrow > *',
            '.policy-list > div',
            '.contact-layout > *',
            '.booking-layout > *',
            '.booking-form',
            '.footer-grid > div',
            '.footer-bottom > *',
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
        // Mirrors the server-side checks in dec_handle_booking().
        var requiredMessages = {
            ship: 'Please choose a cruise.',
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
        // Mirrors dec_package_needs_pickup(): only Ha Noi packages include hotel pick-up.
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
            if (field.name === 'date' && field.min && value < field.min) {
                return 'The departure date cannot be in the past.';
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
        var submitIcon = submitButton.querySelector('svg') ? submitButton.querySelector('svg').outerHTML : '';

        // Live total for ships sold online. Mirrors dec_booking_quote() in booking-payment.php.
        var prices = JSON.parse(bookingForm.getAttribute('data-prices') || '{}');
        var priceFormat = JSON.parse(bookingForm.getAttribute('data-price-format') || '{}');
        var bookingTotal = bookingForm.querySelector('.booking-total');
        var isPayable = false;
        var formatPrice = function (amount) {
            var parts = amount.toFixed(priceFormat.decimals).split('.');
            var number = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, priceFormat.thousand) + (parts[1] ? priceFormat.decimal + parts[1] : '');
            return {
                left: priceFormat.symbol + number,
                right: number + priceFormat.symbol,
                left_space: priceFormat.symbol + ' ' + number,
                right_space: number + ' ' + priceFormat.symbol
            }[priceFormat.position] || number + ' ' + priceFormat.symbol;
        };
        var updateBookingTotal = function () {
            var elements = bookingForm.elements;
            var rules = prices[elements.ship.value] && prices[elements.ship.value].packages[elements['package'].value];
            var adult = rules ? rules.adult : 0;
            isPayable = adult > 0;
            submitLabel = (isPayable ? 'Continue to payment ' : 'Send booking enquiry ') + submitIcon;
            if (!bookingForm.classList.contains('is-submitting')) {
                submitButton.innerHTML = submitLabel;
            }
            if (!bookingTotal) {
                return;
            }
            var count = function (name) {
                return /^\d+$/.test(elements[name].value) ? +elements[name].value : 0;
            };
            var adults = count('adults');
            var children = count('children');
            var infants = count('infants');
            bookingTotal.hidden = !isPayable || !adults;
            if (bookingTotal.hidden) {
                return;
            }
            var child = rules.child;
            var paidInfants = Math.max(0, infants - 1);
            var lines = [['Adults (9+)', adults + ' × ' + formatPrice(adult)]];
            if (children) {
                lines.push(['Children (5–8)', children + ' × ' + formatPrice(child)]);
            }
            if (infants) {
                lines.push(['Children (0–4)', paidInfants ? '1 free, ' + paidInfants + ' × ' + formatPrice(rules.infant_extra) : '1 free']);
            }
            var list = bookingTotal.querySelector('dl');
            list.textContent = '';
            lines.forEach(function (line) {
                var term = document.createElement('dt');
                var detail = document.createElement('dd');
                term.textContent = line[0];
                detail.textContent = line[1];
                list.append(term, detail);
            });
            bookingTotal.querySelector('strong').textContent = formatPrice(adults * adult + children * child + paidInfants * rules.infant_extra);
        };
        ['ship', 'package', 'adults', 'children', 'infants'].forEach(function (name) {
            bookingForm.elements[name].addEventListener('input', updateBookingTotal);
            bookingForm.elements[name].addEventListener('change', updateBookingTotal);
        });
        updateBookingTotal();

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
            submitButton.innerHTML = loading ? '<span class="button-spinner" aria-hidden="true"></span> ' + (isPayable ? 'Preparing payment…' : 'Sending…') : submitLabel;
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
                    if (result.status === 'payment' && result.redirect) {
                        showBookingStatus(result.message, true);
                        window.location.assign(result.redirect);
                        // Keep the form locked while the payment page loads.
                        return new Promise(function () {});
                    }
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
                        updateBookingTotal();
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

    var dropdownToggle = document.querySelector('.nav-dropdown-toggle');
    var dropdown = document.querySelector('.nav-dropdown');
    if (dropdownToggle && dropdown && window.matchMedia('(max-width: 850px)').matches) {
        dropdownToggle.addEventListener('click', function (event) {
            if (window.matchMedia('(max-width: 850px)').matches) {
                event.preventDefault();
                dropdown.classList.toggle('is-open');
            }
        });
    }
});
