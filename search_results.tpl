<?php
$bc_html = '';
if (!empty($breadcrumbs)) {
  foreach ($breadcrumbs as $b) {
    $bc_html .= $b['separator'] . '<a href="' . $b['href'] . '">' . $b['text'] . '</a>';
  }
}
?>
<div id="ajax-meta"
     data-h1="<?php echo htmlspecialchars($heading_title, ENT_QUOTES, 'UTF-8'); ?>"
     data-doc-title="<?php echo htmlspecialchars($this->document->getTitle(), ENT_QUOTES, 'UTF-8'); ?>"
     data-search="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>"
     data-breadcrumb-html="<?php echo htmlspecialchars($bc_html, ENT_QUOTES, 'UTF-8'); ?>">
</div>
<?php if ($products) { ?>
  <div class="product-filter">
<div class="display">
  <b><?php echo $text_display; ?></b> <?php echo $text_list; ?> <b>/</b>
  <a onclick="display('grid');"><?php echo $text_grid; ?></a>
</div>
    <div class="limit"><b><?php echo $text_limit; ?></b>
      <select class="js-ajax-change">
        <?php foreach ($limits as $limits) { ?>
          <?php if ($limits['value'] == $limit) { ?>
            <option value="<?php echo $limits['href']; ?>" selected="selected"><?php echo $limits['text']; ?></option>
          <?php } else { ?>
            <option value="<?php echo $limits['href']; ?>"><?php echo $limits['text']; ?></option>
          <?php } ?>
        <?php } ?>
      </select>
    </div>
    <div class="sort"><b><?php echo $text_sort; ?></b>
      <select class="js-ajax-change">
        <?php foreach ($sorts as $sorts) { ?>
          <?php if ($sorts['value'] == $sort . '-' . $order) { ?>
            <option value="<?php echo $sorts['href']; ?>" selected="selected"><?php echo $sorts['text']; ?></option>
          <?php } else { ?>
            <option value="<?php echo $sorts['href']; ?>"><?php echo $sorts['text']; ?></option>
          <?php } ?>
        <?php } ?>
      </select>
    </div>
  </div>
  <div class="product-list">
    <?php foreach ($products as $product) { ?>
      <div>
        <?php if ($product['thumb']) { ?>
          <div class="image">
            <a href="<?php echo $product['href']; ?>">
              <img src="<?php echo $product['thumb']; ?>" title="<?php echo $product['name']; ?>" alt="<?php echo $product['name']; ?>" />
            </a>
          </div>
        <?php } ?>
        <div class="name"><a href="<?php echo $product['href']; ?>"><?php echo $product['name']; ?></a></div>
        <div class="description"><?php echo $product['description']; ?></div>
        <?php if ($product['price']) { ?>
          <div class="price">Цена:
            <?php if (!$product['special']) { ?>
              <?php echo $product['price']; ?>
            <?php } else { ?>
              <span class="price-old"><?php echo $product['price']; ?></span>
              <span class="price-new"><?php echo $product['special']; ?></span>
            <?php } ?>
            <?php if ($product['tax']) { ?>
              <br /><span class="price-tax"><?php echo $text_tax; ?> <?php echo $product['tax']; ?></span>
            <?php } ?>
          </div>
        <?php } ?>
        <div class="cart">
          <input type="button" value="<?php echo $button_cart; ?>" onclick="addToCart('<?php echo $product['product_id']; ?>');" class="button" />
        </div>
        <div class="wishlist">
          <a onclick="addToWishList('<?php echo $product['product_id']; ?>');"><?php echo $button_wishlist; ?></a>
        </div>
      </div>
    <?php } ?>
  </div>
  <div class="pagination"><?php echo $pagination; ?></div>
<?php } else { ?>
  <div class="content"><?php echo $text_empty; ?></div>
<?php } ?>
<div id="ajax-more"
     data-has-more="<?php echo (int)$ajax_has_more; ?>"
     data-next="<?php echo htmlspecialchars($ajax_next_url, ENT_QUOTES, 'UTF-8'); ?>"
     data-page="<?php echo (int)$ajax_page; ?>">
</div>

<div id="ajax-scroll-sentinel" style="height:1px;"></div>