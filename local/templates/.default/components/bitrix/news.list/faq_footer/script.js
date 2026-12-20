$(document).on('click', '.faq__question', function () {
    var $button = $(this);
    var $answer = $('#' + $button.attr('aria-controls'));
    var willOpen = $button.attr('aria-expanded') !== 'true';
    $answer.stop(true, true)[willOpen ? 'slideDown' : 'slideUp'](200);
    $button.attr('aria-expanded', willOpen ? 'true' : 'false').toggleClass('active', willOpen);
});
