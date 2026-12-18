/* Cadastro Leyas – formulário simples com prévia ao vivo e grade cor × capacidade. */
(function ($) {
  'use strict';
  var $form = $('#lc-form');

  // Filtro da lista (Todos / Rascunhos / Publicados)
  $('.lc-filter').on('click', 'button', function () {
    var f = $(this).data('f');
    $(this).addClass('is-on').siblings().removeClass('is-on');
    $('.lc-card').each(function () { $(this).toggle(f === 'all' || $(this).data('st') === f); });
  });

  if (!$form.length) { return; }
  var cfg = JSON.parse($('#lc-cfg').text());
  var m = cfg.moeda;

  function num(v) {
    v = String(v || '').replace(/[^\d,.-]/g, '');
    if (m.dec === ',') { v = v.replace(/\./g, '').replace(',', '.'); }
    var n = parseFloat(v);
    return isNaN(n) ? null : n;
  }
  function brl(n) {
    var p = n.toFixed(2).split('.');
    p[0] = p[0].replace(/\B(?=(\d{3})+(?!\d))/g, m.mil);
    return m.simbolo + ' ' + p.join(m.dec);
  }
  function esc(s) { return $('<div>').text(s).html(); }

  /* ---------- Grade cor × capacidade ---------- */
  function buildGrid() {
    var $t = $('#lc-grade').empty();
    if (!cfg.caps.length || !cfg.cores.length) {
      $t.append('<tr><td class="lc-help">Cadastre pelo menos uma capacidade e uma cor nos campos abaixo e salve.</td></tr>');
      return;
    }
    var head = '<thead><tr><th>Capacidade</th><th>Preço da linha</th>';
    cfg.cores.forEach(function (c) {
      head += '<th><label class="lc-colhead" title="Marcar/desmarcar coluna"><input type="checkbox" class="lc-col" data-cor="' + esc(c.slug) + '"><i style="background:' + esc(c.hex || '#ccc') + '"></i>' + esc(c.nome) + '</label></th>';
    });
    $t.append(head + '</tr></thead>');
    var $b = $('<tbody>');
    cfg.caps.forEach(function (cap) {
      var row = cfg.grade[cap.slug] || {};
      var $tr = $('<tr>').append('<th>' + esc(cap.nome) + '</th>')
        .append('<td><input type="text" inputmode="decimal" class="lc-rowprice" placeholder="R$" aria-label="Preço para todas as cores de ' + esc(cap.nome) + '"></td>');
      cfg.cores.forEach(function (c) {
        var cell = row[c.slug];
        var on = !!cell, price = cell && cell.preco ? String(cell.preco).replace('.', m.dec) : '';
        var base = 'grade[' + cap.slug + '][' + c.slug + ']';
        $tr.append('<td class="lc-cell' + (on ? ' is-on' : '') + '" data-cor="' + esc(c.slug) + '">' +
          '<label class="lc-chk"><input type="checkbox" name="' + base + '[on]" value="1"' + (on ? ' checked' : '') + ' aria-label="' + esc(cap.nome + ' ' + c.nome) + '"></label>' +
          '<input type="text" inputmode="decimal" class="lc-cellprice" name="' + base + '[preco]" value="' + esc(price) + '" placeholder="0,00">' +
          (cell && cell.estoque === 'outofstock' ? '<label class="lc-esg"><input type="checkbox" name="' + base + '[esgotado]" value="1" checked> esgotado</label>' : '<label class="lc-esg"><input type="checkbox" name="' + base + '[esgotado]" value="1"> esgotado</label>') +
          '</td>');
      });
      $b.append($tr);
    });
    $t.append($b);
  }

  $(document).on('change', '.lc-cell input[type=checkbox][name$="[on]"]', function () {
    $(this).closest('.lc-cell').toggleClass('is-on', this.checked);
    update();
  });
  $(document).on('input', '.lc-rowprice', function () {
    var v = $(this).val();
    $(this).closest('tr').find('.lc-cell').each(function () {
      var $c = $(this);
      $c.find('.lc-cellprice').val(v);
      if (v && !$c.find('input[name$="[on]"]').prop('checked')) {
        $c.find('input[name$="[on]"]').prop('checked', true); $c.addClass('is-on');
      }
    });
    update();
  });
  $(document).on('change', '.lc-col', function () {
    var cor = $(this).data('cor'), on = this.checked;
    $('.lc-cell[data-cor="' + cor + '"]').each(function () {
      $(this).toggleClass('is-on', on).find('input[name$="[on]"]').prop('checked', on);
    });
    update();
  });
  $(document).on('input', '.lc-cellprice', function () {
    var $c = $(this).closest('.lc-cell');
    if (this.value && !$c.hasClass('is-on')) { $c.addClass('is-on').find('input[name$="[on]"]').prop('checked', true); }
    update();
  });

  /* ---------- Tipo ---------- */
  function tipo() { return $form.find('input[name=tipo]:checked').val(); }
  function showTipo() {
    var t = tipo();
    $form.find('[data-show]').each(function () { $(this).toggle($(this).data('show') === t); });
    $form.find('.lc-tipo label').each(function () { $(this).toggleClass('is-on', $(this).find('input').prop('checked')); });
    update();
  }
  $form.on('change', 'input[name=tipo]', showTipo);

  /* ---------- Fotos (biblioteca de mídia do WordPress) ---------- */
  var frameMain, frameGal;
  $('#lc-foto').on('click', function () {
    if (!frameMain) {
      frameMain = wp.media({ title: 'Foto principal do produto', library: { type: 'image' }, button: { text: 'Usar esta foto' }, multiple: false });
      frameMain.on('select', function () {
        var a = frameMain.state().get('selection').first().toJSON();
        var url = (a.sizes && (a.sizes.medium || a.sizes.full) || a).url;
        $('#lc-imagem').val(a.id);
        $('#lc-foto').html('<img src="' + esc(url) + '" alt="">');
        $('#lc-prev-img').html('<img src="' + esc(url) + '" alt="">');
      });
    }
    frameMain.open();
  });
  function renderGal() {
    var $l = $('#lc-galeria-list').empty();
    cfg.galeria.forEach(function (g, i) {
      $l.append('<span class="lc-thumb"><img src="' + esc(g.url) + '" alt=""><button type="button" data-i="' + i + '" aria-label="Remover foto">×</button></span>');
    });
    $('#lc-galeria').val(cfg.galeria.map(function (g) { return g.id; }).join(','));
  }
  $('#lc-galeria-add').on('click', function () {
    if (!frameGal) {
      frameGal = wp.media({ title: 'Mais fotos do produto', library: { type: 'image' }, button: { text: 'Adicionar' }, multiple: true });
      frameGal.on('select', function () {
        frameGal.state().get('selection').each(function (att) {
          var a = att.toJSON(); var url = (a.sizes && (a.sizes.thumbnail || a.sizes.full) || a).url;
          cfg.galeria.push({ id: a.id, url: url });
        });
        renderGal();
      });
    }
    frameGal.open();
  });
  $('#lc-galeria-list').on('click', 'button', function () { cfg.galeria.splice($(this).data('i'), 1); renderGal(); });

  /* ---------- Prévia ---------- */
  function update() {
    $('#lc-prev-name').text($('#lc-nome').val() || 'Nome do produto');
    var cat = $('#lc-cat option:selected');
    $('#lc-prev-cat').text(cat.val() !== '0' ? cat.text().replace(/^—\s*/, '') : '');
    var $dots = $('#lc-prev-dots').empty(), price = '', btn = 'Adicionar';
    if (tipo() === 'cores') {
      var prices = [], cores = {}, n = 0;
      $('.lc-cell.is-on').each(function () {
        n++; cores[$(this).data('cor')] = 1;
        var p = num($(this).find('.lc-cellprice').val()); if (p !== null) { prices.push(p); }
      });
      cfg.cores.forEach(function (c) { if (cores[c.slug]) { $dots.append($('<i>').css('background', c.hex || '#ccc').attr('title', c.nome)); } });
      if (prices.length) {
        var min = Math.min.apply(null, prices), max = Math.max.apply(null, prices);
        price = (min !== max ? '<small>a partir de</small>' : '') + brl(min);
      }
      btn = Object.keys(cores).length ? 'Escolher cor' : 'Ver opções';
      $('#lc-count').text(n ? n + (n === 1 ? ' combinação marcada' : ' combinações marcadas') : 'Nenhuma combinação marcada');
    } else {
      var r = num($('#lc-preco').val()), s = num($('#lc-promo').val());
      if (r !== null) { price = (s !== null && s < r) ? '<s>' + brl(r) + '</s> ' + brl(s) : brl(r); }
    }
    $('#lc-prev-price').html(price || '<span class="lc-muted">Sem preço</span>');
    $('#lc-prev-btn').text(btn);
  }
  $form.on('input change', 'input, select, textarea', update);

  // Aviso ao sair sem salvar
  var dirty = false;
  $form.on('input change', function () { dirty = true; });
  $form.on('submit', function () { dirty = false; });
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

  buildGrid(); renderGal(); showTipo();
})(jQuery);
