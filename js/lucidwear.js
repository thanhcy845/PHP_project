// Modern LUCID WEAR JavaScript - Enhanced UI Functionality
$(document).ready(function() {
    // Modern navbar scroll effect
    $(window).scroll(function() {
        const scrollTop = $(this).scrollTop();

        // Add scrolled class to navbar for modern effect
        if (scrollTop > 50) {
            $('.navbar').addClass('scrolled');
            $('.back-to-top').fadeIn();
        } else {
            $('.navbar').removeClass('scrolled');
            $('.back-to-top').fadeOut();
        }
    });

    // Smooth scroll back to top with modern easing
    $('.back-to-top').click(function(e) {
        e.preventDefault();
        $('html, body').animate({
            scrollTop: 0
        }, 600, 'easeInOutCubic');
        return false;
    });

    // Smooth scroll for anchor links
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        const target = $(this.getAttribute('href'));
        if (target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 80
            }, 600, 'easeInOutCubic');
        }
    });

    // Card animation observers removed for better UX (no fade-in effects)

    // Enhanced search functionality with visual feedback
    $('.navbar .form-control[type="search"]').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        if (searchTerm.length > 2) {
            $(this).addClass('searching');
        } else {
            $(this).removeClass('searching');
        }
    });

    // Modern dropdown behavior (animations removed)
    $('.dropdown').on('show.bs.dropdown', function() {
        // Dropdown animations disabled for better UX
    });

    // Enhanced cart functionality with loading states
    $('.btn[href*="addcart"]').on('click', function(e) {
        const $btn = $(this);
        const originalText = $btn.html();

        // Add loading state
        $btn.html('<i class="fas fa-spinner fa-spin"></i> Đang thêm...');
        $btn.prop('disabled', true);

        // Simulate loading (remove this in production)
        setTimeout(() => {
            $btn.html('<i class="fas fa-check"></i> Đã thêm!');
            setTimeout(() => {
                $btn.html(originalText);
                $btn.prop('disabled', false);
            }, 1500);
        }, 800);
    });

    // Responsive navigation improvements
    $('.navbar-toggler').on('click', function() {
        $(this).toggleClass('active');
    });

    // Close mobile menu when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.navbar').length) {
            $('.navbar-collapse').removeClass('show');
            $('.navbar-toggler').removeClass('active');
        }
    });

    // Initialize Bootstrap components
    $('[data-bs-toggle="tooltip"]').tooltip();
    $('[data-bs-toggle="popover"]').popover();

    // Enhanced product image interactions
    $('.card-img-top, .product-image').hover(
        function() {
            $(this).css('transform', 'scale(1.05)');
        },
        function() {
            $(this).css('transform', 'scale(1)');
        }
    );

    // Add custom easing function for smooth animations
    $.easing.easeInOutCubic = function(x) {
        return x < 0.5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2;
    };

    // Performance optimization: Debounce scroll events
    let scrollTimeout;
    $(window).on('scroll', function() {
        if (scrollTimeout) {
            clearTimeout(scrollTimeout);
        }
        scrollTimeout = setTimeout(function() {
            // Additional scroll-based animations can be added here
        }, 10);
    });

    // Modern form enhancements
    $('.form-control').on('focus', function() {
        $(this).parent().addClass('focused');
    }).on('blur', function() {
        $(this).parent().removeClass('focused');
    });

    // Add ripple effect to buttons (optional modern touch)
    $('.btn').on('click', function(e) {
        const $btn = $(this);
        const ripple = $('<span class="ripple"></span>');
        const size = Math.max($btn.outerWidth(), $btn.outerHeight());
        const x = e.pageX - $btn.offset().left - size / 2;
        const y = e.pageY - $btn.offset().top - size / 2;

        ripple.css({
            width: size,
            height: size,
            left: x,
            top: y
        }).appendTo($btn);

        setTimeout(() => ripple.remove(), 600);
    });
});