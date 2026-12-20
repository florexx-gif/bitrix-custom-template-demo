$(document).on('click', '.faq__question', function () {
    var $button = $(this);
    var $answer = $('#' + $button.attr('aria-controls'));
    var willOpen = $button.attr('aria-expanded') !== 'true';

    $answer.stop(true, true);

    if (willOpen) {
        $answer.removeAttr('hidden').hide().slideDown(200);
    } else {
        $answer.slideUp(200, function () {
            if ($button.attr('aria-expanded') !== 'true') {
                $answer.prop('hidden', true);
            }
        });
    }

    $button.attr('aria-expanded', willOpen ? 'true' : 'false').toggleClass('active', willOpen);
});
