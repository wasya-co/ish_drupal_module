$(document).ready(function() {
    // Newsletter submission handler
    $('#newsletter-form').on('submit', function(e) {
        e.preventDefault();
        const $emailInput = $(this).find('input[type="email"]');
        const email = $emailInput.val().trim();
        if (email) {
            // Simulate processing
            const $btn = $(this).find('button[type="submit"]');
            const originalText = $btn.text();
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing');
            setTimeout(() => {
                alert('Thanks for subscribing, ' + email + '! Your inbox is about to get a lot more ridiculous.');
                $emailInput.val('');
                $btn.prop('disabled', false).text(originalText);
            }, 800);
        }
    });
    // Smooth scrolling for navigation links
    $('a.nav-link[href^="#"]').on('click', function(e) {
        const target = $(this.getAttribute('href'));
        if (target.length) {
            e.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 80
            }, 600, 'swing');
        }
    });
    // Add subtle reveal animation to cards on scroll
    function checkVisibility() {
        $('.card').each(function() {
            const bottomOfObject = $(this).offset().top + 50;
            const bottomOfWindow = $(window).scrollTop() + $(window).height();
            if(bottomOfWindow > bottomOfObject) {
                $(this).animate({'opacity':'1'}, 500);
            }
        });
    }
    // Initial setup for animation
    $('.card').css('opacity', '0.9');
    $(window).on('scroll', checkVisibility);
    checkVisibility(); // Run once on load
});