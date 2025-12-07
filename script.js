$(document).ready(function() {
    
    // Form validation functions
    function validateName(name) {
        return name.length >= 3 && /^[a-zA-Z\s]+$/.test(name);
    }

    function validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    function validateContact(contact) {
        return /^[0-9]{10}$/.test(contact);
    }

    function validatePincode(pincode) {
        return /^[0-9]{6}$/.test(pincode);
    }

    // Real-time validation
    $('#fullName').on('blur', function() {
        const name = $(this).val().trim();
        if (!validateName(name)) {
            $('#nameError').text('Name must be at least 3 characters and contain only letters').fadeIn();
            $(this).css('border-color', '#e74c3c');
        } else {
            $('#nameError').text('').fadeOut();
            $(this).css('border-color', '#28a745');
        }
    });

    $('#email').on('blur', function() {
        const email = $(this).val().trim();
        if (!validateEmail(email)) {
            $('#emailError').text('Please enter a valid email address').fadeIn();
            $(this).css('border-color', '#e74c3c');
        } else {
            $('#emailError').text('').fadeOut();
            $(this).css('border-color', '#28a745');
        }
    });

    $('#contact').on('blur', function() {
        const contact = $(this).val().trim();
        if (!validateContact(contact)) {
            $('#contactError').text('Contact number must be exactly 10 digits').fadeIn();
            $(this).css('border-color', '#e74c3c');
        } else {
            $('#contactError').text('').fadeOut();
            $(this).css('border-color', '#28a745');
        }
    });

    $('#pincode').on('blur', function() {
        const pincode = $(this).val().trim();
        if (!validatePincode(pincode)) {
            $('#pincodeError').text('Pincode must be exactly 6 digits').fadeIn();
            $(this).css('border-color', '#e74c3c');
        } else {
            $('#pincodeError').text('').fadeOut();
            $(this).css('border-color', '#28a745');
        }
    });

    // Animate form sections on scroll
    $('.form-section').each(function(index) {
        $(this).css({
            'opacity': '0',
            'transform': 'translateX(-30px)'
        }).delay(index * 100).animate({
            'opacity': '1'
        }, 500, function() {
            $(this).css('transform', 'translateX(0)');
        });
    });

    // Form submission
    $('#registrationForm').on('submit', function(e) {
        e.preventDefault();
        
        // Validate checkboxes
        let materialChecked = $('input[name="material[]"]:checked').length > 0;
        let colorsChecked = $('input[name="colors[]"]:checked').length > 0;
        
        if (!materialChecked) {
            $('#materialError').text('Please select at least one material').fadeIn();
            $('input[name="material[]"]').first().focus();
            return false;
        } else {
            $('#materialError').text('').fadeOut();
        }
        
        if (!colorsChecked) {
            $('#colorError').text('Please select at least one color').fadeIn();
            $('input[name="colors[]"]').first().focus();
            return false;
        } else {
            $('#colorError').text('').fadeOut();
        }

        // Add loading state
        $('#submitBtn').addClass('loading').text('Submitting...');

        // Submit form via AJAX
        $.ajax({
            type: 'POST',
            url: 'submit.php',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                $('#submitBtn').removeClass('loading').text('Submit Enquiry');
                
                if (response.status === 'success') {
                    // Hide form and show success message
                    $('#registrationForm').fadeOut(500, function() {
                        $('#successMessage').fadeIn(500);
                    });
                    
                    // Scroll to top
                    $('html, body').animate({
                        scrollTop: 0
                    }, 500);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                $('#submitBtn').removeClass('loading').text('Submit Enquiry');
                console.error('AJAX Error:', error);
                console.log('Response:', xhr.responseText);
                alert('There was an error submitting the form. Please check console for details.');
            }
        });
    });

    // Reset button animation
    $('#resetBtn').on('click', function() {
        $('.error').text('').fadeOut();
        $('input, textarea, select').css('border-color', '#e0e0e0');
        
        // Animate reset
        $('#registrationForm').fadeOut(200, function() {
            $(this).fadeIn(200);
        });
    });

    // Hover effects for checkboxes and radio buttons
    $('.checkbox-group label, .radio-group label').hover(
        function() {
            $(this).stop().animate({
                backgroundColor: '#f8f9ff',
                paddingLeft: '15px'
            }, 200);
        },
        function() {
            $(this).stop().animate({
                backgroundColor: 'transparent',
                paddingLeft: '10px'
            }, 200);
        }
    );

    // Input field focus animation
    $('input, textarea, select').focus(function() {
        $(this).parent().find('label').animate({
            color: '#667eea'
        }, 200);
    }).blur(function() {
        $(this).parent().find('label').animate({
            color: '#333'
        }, 200);
    });

    // Character counter for textarea
    $('#enquiry').on('input', function() {
        const length = $(this).val().length;
        if (!$(this).next('.char-count').length) {
            $(this).after('<span class="char-count" style="font-size: 0.85em; color: #666;"></span>');
        }
        $(this).next('.char-count').text(length + ' characters');
    });
});