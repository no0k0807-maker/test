<?php echo $header; ?><?php echo $column_left; ?><?php echo $column_right; ?>
<div id="content"><?php echo $content_top; ?>
  <div class="breadcrumb">
    <?php foreach ($breadcrumbs as $breadcrumb) { ?>
      <?php echo $breadcrumb['separator']; ?><a href="<?php echo $breadcrumb['href']; ?>"><?php echo $breadcrumb['text']; ?></a>
    <?php } ?>
  </div>

  <h1><?php echo $heading_title; ?></h1>
  <b><?php echo $text_critea; ?></b>

  <div class="content">
    <p><?php echo $entry_search; ?>
      <?php if ($search) { ?>
        <input type="text" name="search" size="50" value="<?php echo $search; ?>" />
      <?php } else { ?>
        <input type="text" name="search" size="50" value="<?php echo $search; ?>" onclick="this.value = '';" onkeydown="this.style.color = '000000'" style="color: #999;" />
      <?php } ?>

      <select name="category_id">
        <option value="0"><?php echo $text_category; ?></option>
        <?php foreach ($categories as $category_1) { ?>
          <?php if ($category_1['category_id'] == $category_id) { ?>
            <option value="<?php echo $category_1['category_id']; ?>" selected="selected"><?php echo $category_1['name']; ?></option>
          <?php } else { ?>
            <option value="<?php echo $category_1['category_id']; ?>"><?php echo $category_1['name']; ?></option>
          <?php } ?>

          <?php foreach ($category_1['children'] as $category_2) { ?>
            <?php if ($category_2['category_id'] == $category_id) { ?>
              <option value="<?php echo $category_2['category_id']; ?>" selected="selected">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $category_2['name']; ?></option>
            <?php } else { ?>
              <option value="<?php echo $category_2['category_id']; ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $category_2['name']; ?></option>
            <?php } ?>

            <?php foreach ($category_2['children'] as $category_3) { ?>
              <?php if ($category_3['category_id'] == $category_id) { ?>
                <option value="<?php echo $category_3['category_id']; ?>" selected="selected">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $category_3['name']; ?></option>
              <?php } else { ?>
                <option value="<?php echo $category_3['category_id']; ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $category_3['name']; ?></option>
              <?php } ?>
            <?php } ?>
          <?php } ?>
        <?php } ?>
      </select>

      <?php if ($sub_category) { ?>
        <input type="checkbox" name="sub_category" value="1" id="sub_category" checked="checked" />
      <?php } else { ?>
        <input type="checkbox" name="sub_category" value="1" id="sub_category" />
      <?php } ?>
      <label for="sub_category"><?php echo $text_sub_category; ?></label>
    </p>

    <?php if ($description) { ?>
      <input type="checkbox" name="description" value="1" id="description" checked="checked" />
    <?php } else { ?>
      <input type="checkbox" name="description" value="1" id="description" />
    <?php } ?>
    <label for="description"><?php echo $entry_description; ?></label>
  </div>

  <div class="buttons">
    <div class="center">
      <input type="button" value="<?php echo $button_search; ?>" id="button-search" class="button" />
    </div>
  </div>

  <h2><?php echo $text_search; ?></h2>

<div id="search-loading" style="display:none;">
  <div class="loader-inner">
    <div class="loader-title">Загружаю товары…</div>
  </div>
</div>

  <div id="search-results">
    <?php
      if (file_exists(DIR_TEMPLATE . $this->config->get('config_template') . '/template/product/search_results.tpl')) {
        include(DIR_TEMPLATE . $this->config->get('config_template') . '/template/product/search_results.tpl');
      } else {
        include(DIR_TEMPLATE . 'default/template/product/search_results.tpl');
      }
    ?>
  </div>

  <?php echo $content_bottom; ?>
</div>
<script type="text/javascript">
(function($){
  // ====== Тексты (безопасно для JS) ======
  var TEXT_DISPLAY = <?php echo json_encode($text_display); ?>;
  var TEXT_LIST    = <?php echo json_encode($text_list); ?>;
  var TEXT_GRID    = <?php echo json_encode($text_grid); ?>;
  // ====== helpers URL ======
  function addAjaxParam(url){
    if (!url) return url;
    if (url.indexOf('ajax=1') !== -1) return url;
    return url + (url.indexOf('?') === -1 ? '?' : '&') + 'ajax=1';
  }
  function removeAjaxParam(url){
    if (!url) return url;
    url = url.replace(/([?&])ajax=1(&|$)/, '$1');
    url = url.replace(/[?&]$/, '');
    url = url.replace(/\?&/g, '?').replace(/\?$/g, '');
    return url;
  }
  function cleanUrl(url){
    if (!url) return url;
    url = removeAjaxParam(url);
    // description=true|1
    url = url.replace(/([?&])description=(true|1)(&|$)/, '$1');
    url = url.replace(/[?&]$/, '');
    // дефолтный sort/order
    url = url.replace(/([?&])sort=p\.sort_order(&|$)/, '$1');
    url = url.replace(/([?&])order=ASC(&|$)/, '$1');
    url = url.replace(/[?&]$/, '');
    url = url.replace(/\?&/g, '?').replace(/\?$/g, '');
	// 1) SEO: /page-1 в конце или перед ?
url = url.replace(/\/page-1(?=\/|\?|$)/, '');
url = url.replace(/([?&])page=1(&|$)/, '$1');
url = url.replace(/[?&]$/, '').replace(/\?&/g, '?').replace(/\?$/g, '');
    return url;
  }
  function encodeSearchTerm(term){
    term = $.trim(term || '');
    if (!term) return '';
    var enc = encodeURIComponent(term);
    enc = enc.replace(/%20/g, '+').replace(/%2B/g, '+');
    return enc;
  }
  // ====== loader (по центру) + scroll ======
  function showLoader(){
    var $l = $('#search-loading');
    if ($l.length) $l.addClass('is-loading').show();
  }
  function hideLoader(){
    var $l = $('#search-loading');
    if ($l.length) $l.removeClass('is-loading').hide();
  }
  function scrollToResults(){
    var $to = $('#search-results');
    if (!$to.length) return;
    // чуть выше, чтобы заголовок не прилипал к верху
    var top = $to.offset().top - 10;
    $('html, body').stop(true).animate({ scrollTop: top }, 250);
  }
  // ====== list/grid (как в category.tpl, но только внутри #search-results) ======
  window.display = function(view) {
    var $root = $('#search-results');
    if (!$root.length) return;
    if (view === 'list') {
      $root.find('.product-grid').attr('class', 'product-list');
      $root.find('.product-list > div').each(function(index, element) {
        var $el = $(element);
        var html  = '<div class="right">';
        html += '  <div class="cart">' + ($el.find('.cart').html() || '') + '</div>';
        html += '  <div class="wishlist">' + ($el.find('.wishlist').html() || '') + '</div>';
        html += '</div>';
        html += '<div class="left">';
        var image = $el.find('.image').html();
        if (image != null) html += '<div class="image">' + image + '</div>';
        var price = $el.find('.price').html();
        if (price != null) html += '<div class="price">' + price  + '</div>';
        html += '  <div class="name">' + ($el.find('.name').html() || '') + '</div>';
        html += '  <div class="description">' + ($el.find('.description').html() || '') + '</div>';
        var rating = $el.find('.rating').html();
        if (rating != null) html += '<div class="rating">' + rating + '</div>';
        html += '</div>';
        $el.html(html);
      });
$root.find('.product-filter .display').html(
  '<b>' + TEXT_DISPLAY + '</b> ' + TEXT_LIST + ' <b>/</b> ' +
  '<a onclick="display(\'grid\'); return false;">' + TEXT_GRID + '</a>'
);
      $.totalStorage('display', 'list');
    } else {
      $root.find('.product-list').attr('class', 'product-grid');
      $root.find('.product-grid > div').each(function(index, element) {
        var $el = $(element);
        var html = '';
        var image = $el.find('.image').html();
        if (image != null) html += '<div class="image">' + image + '</div>';
        html += '<div class="name">' + ($el.find('.name').html() || '') + '</div>';
        html += '<div class="description">' + ($el.find('.description').html() || '') + '</div>';
        var price = $el.find('.price').html();
        if (price != null) html += '<div class="price">' + price  + '</div>';
        var rating = $el.find('.rating').html();
        if (rating != null) html += '<div class="rating">' + rating + '</div>';
        html += '<div class="cart">' + ($el.find('.cart').html() || '') + '</div>';
        html += '<div class="wishlist">' + ($el.find('.wishlist').html() || '') + '</div>';
        $el.html(html);
      });
$root.find('.product-filter .display').html(
  '<b>' + TEXT_DISPLAY + '</b> ' +
  '<a onclick="display(\'list\'); return false;">' + TEXT_LIST + '</a>' +
  ' <b>/</b> ' + TEXT_GRID
);
      $.totalStorage('display', 'grid');
    }
    if (typeof window.name_scroll === 'function') {
      $(document).ready(window.name_scroll);
    }
  };
  // ====== AJAX загрузка ======
  function loadAjax(url, push, doScroll){
    if (!url) return;
    showLoader();
    $.ajax({
      url: addAjaxParam(url),
      type: 'GET',
      dataType: 'html',
      success: function(html){
        $('#search-results').html(html);
        // meta (h1, crumbs, title, input)
        var $meta = $('#search-results').find('#ajax-meta');
        if ($meta.length) {
          var h1 = $meta.data('h1');
          var bc = $meta.data('breadcrumb-html');
          var docTitle = $meta.data('doc-title');
          var s = $meta.data('search');
          if (h1) $('#content h1:first').text(h1);
          if (typeof bc !== 'undefined') $('.breadcrumb:first').html(bc);
          if (docTitle) document.title = docTitle;
          if (typeof s !== 'undefined') {
            $('#content input[name="search"]').val(s);
            $('#search input[name="search"], .search input[name="search"]').val(s);
          }
        }
        // применяем view
        var view = $.totalStorage('display') || 'list';
        window.display(view);
        if (push) {
          var clean = cleanUrl(url);
          history.pushState({url: clean}, '', clean);
        }
        if (doScroll) scrollToResults();
      },
      error: function(){
        window.location = url;
      },
      complete: function(){
        hideLoader();
      }
    });
  }
  // ====== events ======
  $('#content input[name="search"]').off('keydown.ajax').on('keydown.ajax', function(e){
    if (e.keyCode == 13) {
      e.preventDefault();
      $('#button-search').trigger('click');
    }
  });
  $('select[name="category_id"]').off('change.ajax').on('change.ajax', function(){
    if (this.value == '0') {
      $('input[name="sub_category"]').attr('disabled', 'disabled').prop('checked', false);
    } else {
      $('input[name="sub_category"]').removeAttr('disabled');
    }
  }).trigger('change');
  $('#button-search').off('click.ajax').on('click.ajax', function(){
    var search = $('#content input[name="search"]').val();
    var term = encodeSearchTerm(search);
    var url = '/search';
    if (term) url += '/' + term;
    var qs = [];
    var category_id = $('#content select[name="category_id"]').val();
    if (category_id && parseInt(category_id,10) > 0) qs.push('category_id=' + encodeURIComponent(category_id));
    if ($('#content input[name="sub_category"]:checked').val()) qs.push('sub_category=true');
    if (qs.length) url += '?' + qs.join('&');
    loadAjax(url, true, true); // скролл после поиска
  });
  $(document).off('click.ajaxPag', '#search-results .pagination a')
    .on('click.ajaxPag', '#search-results .pagination a', function(e){
      e.preventDefault();
      var url = $(this).attr('href');
      if (url) loadAjax(cleanUrl(url), true, true); // скролл после пагинации
    });
  $(document).off('change.ajaxSel', '#search-results .js-ajax-change')
    .on('change.ajaxSel', '#search-results .js-ajax-change', function(){
      var url = $(this).val();
      if (url) loadAjax(cleanUrl(url), true, true); // скролл после сорт/лимит
    });
  window.addEventListener('popstate', function(e){
    var url = (e.state && e.state.url) ? e.state.url : window.location.href;
    loadAjax(url, false, true); // скролл при back/forward тоже удобно
  });
  $(function(){
    var view = $.totalStorage('display') || 'list';
    window.display(view);
  });
})(jQuery);
</script>
<?php echo $footer; ?>