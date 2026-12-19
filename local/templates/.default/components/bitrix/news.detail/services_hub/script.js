$(function () {
  var TEXT_MORE = 'Показать ещё',
      TEXT_HIDE = 'Скрыть',
      DURATION  = 300;

  $('.hub-options').each(function () {
    var $block = $(this);
    var $more = $block.find('.hub-options__more');
    var $rows = $block.find('.hub-options__row--hidden');
    if (!$more.length || !$rows.length) return;

    var opened = false;

    $more.on('click', function (e) {
      e.preventDefault();
      opened = !opened;
      $more.text(opened ? TEXT_HIDE : TEXT_MORE);

      if (opened) {
        $rows.stop(true, true)
             .removeClass('hub-options__row--hidden')
             .hide()
             .slideDown(DURATION);
      } else {
        $rows.stop(true, true).slideUp(DURATION, function () {
          $(this).addClass('hub-options__row--hidden').css('display', '');
        });
      }
    });
  });
});
$(function () {
  var TEXT_MORE = 'Показать ещё',
      TEXT_HIDE = 'Скрыть',
      DURATION = 300,
      VISIBLE = 4;

  $('.hub-info__item').each(function () {
    var $item = $(this);
    var $more = $item.find('.hub-info__more');
    if (!$more.length) return;


    if (!$item.hasClass('hub-info--js')) {
      $item.addClass('hub-info--js');
      $item.find('th, td').wrapInner('<div class="hub-info__cell"></div>');
    }

    var hiddenEls = [];
    $item.find('table').each(function () {

      var $rows = $(this).find('tr').filter(function () {
        return $(this).children('td').length > 0;
      });

      var groups = [];
      var pending = 0;
      var current = null;
      $rows.each(function () {
        var $tr = $(this);
        if (pending === 0) {
          current = [];
          groups.push(current);
        }
        current.push(this);
        var span = 0;
        $tr.children('td[rowspan], th[rowspan]').each(function () {
          span = Math.max(span, (parseInt($(this).attr('rowspan'), 10) || 1) - 1);
        });
        pending = Math.max(pending - 1, span);
      });
      $.each(groups.slice(VISIBLE), function (i, group) {
        hiddenEls = hiddenEls.concat(group);
      });
    });

    if (!hiddenEls.length) return; 
    var $hidden = $(hiddenEls);
    var $cells = $hidden.find('.hub-info__cell');
    $hidden.addClass('hub-info__row--hidden');
    $more.removeClass('hub-info__more--hidden');

    var opened = false;
    $more.on('click', function (e) {
      e.preventDefault();
      opened = !opened;
      $more.text(opened ? TEXT_HIDE : TEXT_MORE);

      if (opened) {
        $cells.stop(true, true);
        $hidden.removeClass('hub-info__row--hidden');
        $cells.hide().slideDown(DURATION);
      } else {
        $cells.stop(true, true);
        $cells.slideUp(DURATION).promise().done(function () {
          $hidden.addClass('hub-info__row--hidden');
          $cells.css('display', '');
        });
      }
    });
  });
});
