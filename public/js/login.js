$(function () {
    // Check initial state (for autofill)
    $('.form-control').each(function () {
        if ($(this).val() !== "") {
            $(this).addClass('active');
        }
    });

    // Label focus behavior
    $('.form-control').on('focusout change blur', function () {
        var $text_val = $(this).val();
        if ($text_val === "") {
            $(this).removeClass('active');
        } else {
            $(this).addClass('active');
        }
    });

    $('.form-control').on('focus', function () {
        $(this).addClass('active');
    });
});