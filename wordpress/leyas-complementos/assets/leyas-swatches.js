/* Leyas Complementos – seletor visual de cor e de capacidade (ou qualquer atributo de variação).
 * Mantém o <select> nativo do WooCommerce (oculto) como fonte da verdade e dispara "change",
 * assim preço, imagem, estoque e SKU da variação continuam sendo atualizados pelo próprio WooCommerce. */
(function ($) {
  'use strict';
  if (typeof LeyasSwatches === 'undefined' || !LeyasSwatches.attributes) { return; }
  var cfg = LeyasSwatches;

  function buildOne($form, attr) {
    var $select = $form.find('select[name="' + attr.attribute + '"]');
    if (!$select.length || $select.data('leyasSwatches')) { return; }
    $select.data('leyasSwatches', true).addClass('leyas-sr-only').attr('aria-hidden', 'true').attr('tabindex', '-1');
    var $wrap = $('<div class="leyas-swatches" role="radiogroup"></div>').attr('aria-label', attr.label);

    $select.find('option').each(function () {
      var val = $(this).val();
      if (!val) { return; }
      var term = attr.terms[val] || { name: $(this).text(), hex: '' };
      var $b = $('<button type="button" class="leyas-swatch" role="radio" aria-checked="false"></button>')
        .attr('data-value', val).attr('aria-label', term.name);
      if (attr.type === 'color') {
        var $dot = $('<span class="leyas-swatch__dot" aria-hidden="true"></span>');
        if (term.hex) { $dot.css('background-color', term.hex); } else { $dot.addClass('leyas-swatch__dot--none'); }
        $b.append($dot);
      } else {
        $b.addClass('leyas-swatch--text');
      }
      $b.append($('<span class="leyas-swatch__name"></span>').text(term.name));
      $wrap.append($b);
    });
    $select.after($wrap);

    $wrap.on('click', '.leyas-swatch', function () {
      var $b = $(this);
      if ($b.hasClass('is-disabled')) { return; }
      var val = $b.hasClass('is-selected') ? '' : String($b.data('value'));
      $select.val(val).trigger('change');
      sync();
    });
    $wrap.on('keydown', '.leyas-swatch', function (e) {
      var keys = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 };
      if (!keys[e.key]) { return; }
      e.preventDefault();
      var $all = $wrap.find('.leyas-swatch'), i = $all.index(this) + keys[e.key];
      $all.eq((i + $all.length) % $all.length).trigger('focus');
    });

    function sync() {
      var current = $select.val();
      var anyEnabled = $select.find('option.enabled').length > 0;
      $wrap.find('.leyas-swatch').each(function () {
        var $b = $(this), v = String($b.data('value'));
        var $opt = $select.find('option').filter(function () { return $(this).val() === v; });
        var enabled = $opt.length && !$opt.prop('disabled') && ($opt.hasClass('enabled') || !anyEnabled);
        var name = $b.attr('aria-label');
        $b.toggleClass('is-disabled', !enabled).attr('aria-disabled', enabled ? 'false' : 'true');
        $b.attr('title', enabled ? name : name + ' (' + cfg.i18n.unavailable + ')');
        $b.toggleClass('is-selected', v === current).attr('aria-checked', v === current ? 'true' : 'false');
      });
    }
    $form.on('woocommerce_update_variation_values reset_data check_variations', function () { setTimeout(sync, 0); });
    sync();
  }

  function build($form) {
    $.each(cfg.attributes, function (_, attr) { buildOne($form, attr); });
  }

  $(function () { $('form.variations_form').each(function () { build($(this)); }); });
  $(document.body).on('wc_variation_form', function (e) { build($(e.target)); });
})(jQuery);
