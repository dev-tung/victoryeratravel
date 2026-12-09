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
