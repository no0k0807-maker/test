<?php
class ControllerProductSearch extends Controller {
	public function index() {
		$this->language->load('product/search');
		$is_ajax = (isset($this->request->get['ajax']) && (int)$this->request->get['ajax'] == 1);
		// Получаем поисковый запрос и корректируем +
		if (isset($this->request->get['search'])) {
			$search = $this->request->get['search'];
			$search = str_replace('+', ' ', $search);
			$search = trim($search);
			$this->request->get['search'] = $search;
		}
		$this->load->model('catalog/category');
		$this->load->model('catalog/product');
		$this->load->model('tool/image');
		// Получаем поисковый запрос
		if (isset($this->request->get['search'])) {
			$search = trim($this->request->get['search']);
		} else {
			$search = '';
		}
		// Обрабатываем пробелы и пустые запросы
		if (empty($search) && isset($this->request->get['route']) && $this->request->get['route'] == 'product/search') {
			$this->data['search'] = '';
		}
		// ============ РЕДИРЕКТ СО СТАРЫХ ССЫЛОК ============
		if (!$is_ajax) {
    $this->redirectOldSearchUrls();
}
		if (isset($this->request->get['tag'])) {
			$tag = $this->request->get['tag'];
		} elseif (isset($this->request->get['search']) && !empty(trim($this->request->get['search']))) {
			$tag = $this->request->get['search'];
		} else {
			$tag = '';
		}
		// ============ ОБРАБОТКА ПУСТОГО ПОИСКА ============
		if (empty($search) && empty($tag) && !isset($this->request->get['category_id'])) {
			if (isset($this->request->get['_route_'])) {
				$route = $this->request->get['_route_'];
				if ($route == 'search' || strpos($route, 'search/') === 0) {
					// ok
				}
			}
		}
		// defaults
		$description  = '1';
		$sub_category = '1';
					// дефолты
$default_sort  = 'p.sort_order';
$default_order = 'ASC';
		$category_id = isset($this->request->get['category_id']) ? (int)$this->request->get['category_id'] : 0;
$sort  = isset($this->request->get['sort']) ? $this->request->get['sort'] : $default_sort;
$order = isset($this->request->get['order']) ? $this->request->get['order'] : $default_order;
		$page = isset($this->request->get['page']) ? (int)$this->request->get['page'] : 1;
		if ($page < 1) $page = 1;
		$limit = isset($this->request->get['limit']) ? (int)$this->request->get['limit'] : (int)$this->config->get('config_catalog_limit');
		if ($limit < 1) $limit = (int)$this->config->get('config_catalog_limit');
		if ($limit > 100) $limit = 100;
		// ====== TITLE ======
		if (empty($search) && empty($tag) && $category_id == 0) {
			$meta_title = $this->config->get('config_meta_title');
			if (!empty($meta_title)) {
				$this->document->setTitle($meta_title);
			} else {
				$this->document->setTitle('Поиск - ' . $this->config->get('config_name'));
			}
		} elseif ($category_id > 0 && !empty($search)) {
			$category_info = $this->model_catalog_category->getCategory($category_id);
			$category_name = $category_info ? $category_info['name'] : '';
			$base_title = $this->config->get('config_meta_title') ?: $this->config->get('config_name');
			$this->document->setTitle('Поиск: ' . $search . ' в ' . $category_name . ' | ' . $base_title . ($page > 1 ? ' - стр. №' . $page : ''));
		} elseif ($category_id > 0) {
			$category_info = $this->model_catalog_category->getCategory($category_id);
			$category_name = $category_info ? $category_info['name'] : '';
			$base_title = $this->config->get('config_meta_title') ?: $this->config->get('config_name');
			$this->document->setTitle($category_name . ' | ' . $base_title . ($page > 1 ? ' - стр. №' . $page : ''));
		} elseif (!empty($search)) {
			$base_title = $this->config->get('config_meta_title') ?: $this->config->get('config_name');
			$this->document->setTitle('Поиск: ' . $search . ' | ' . $base_title . ($page > 1 ? ' - стр. №' . $page : ''));
		} elseif (!empty($tag)) {
			$base_title = $this->config->get('config_meta_title') ?: $this->config->get('config_name');
			$this->document->setTitle('Тег: ' . $tag . ' | ' . $base_title . ($page > 1 ? ' - стр. №' . $page : ''));
		} else {
			$meta_title = $this->config->get('config_meta_title');
			if (!empty($meta_title)) {
				$this->document->setTitle($meta_title);
			} else {
				$this->document->setTitle('Поиск - ' . $this->config->get('config_name'));
			}
		}
		// Header fix
		$this->response->addHeader('Content-Type: text/html; charset=UTF-8');
		$this->document->addScript('catalog/view/javascript/jquery/jquery.total-storage.min.js');
		// Breadcrumbs
		$this->data['breadcrumbs'] = array();
		$this->data['breadcrumbs'][] = array(
			'text'      => $this->language->get('text_home'),
			'href'      => $this->url->link('common/home'),
			'separator' => false
		);
		$url = '';
		if (isset($this->request->get['search']) && !empty(trim($this->request->get['search']))) {
			$url .= '&search=' . urlencode(html_entity_decode($this->request->get['search'], ENT_QUOTES, 'UTF-8'));
		}
		if (isset($this->request->get['tag'])) {
			$url .= '&tag=' . urlencode(html_entity_decode($this->request->get['tag'], ENT_QUOTES, 'UTF-8'));
		}
		if (isset($this->request->get['category_id'])) {
			$url .= '&category_id=' . (int)$this->request->get['category_id'];
		}
		if (isset($this->request->get['sort'])) {
			$url .= '&sort=' . $this->request->get['sort'];
		}
		if (isset($this->request->get['order'])) {
			$url .= '&order=' . $this->request->get['order'];
		}
		if (isset($this->request->get['page'])) {
			$url .= '&page=' . (int)$this->request->get['page'];
		}
if (isset($this->request->get['limit']) && (int)$this->request->get['limit'] > 0) {
    $limit = (int)$this->request->get['limit'];
} else {
    $limit = 25;
}
		$this->data['breadcrumbs'][] = array(
			'text'      => $this->language->get('heading_title'),
			'href'      => $this->url->link('product/search', $url),
			'separator' => $this->language->get('text_separator')
		);
		// Heading title display
		if (isset($this->request->get['search']) && !empty(trim($this->request->get['search']))) {
			$display_title = $this->language->get('heading_title') . ' - ' . $this->request->get['search'];
			if ($category_id > 0) {
				$category_info = $this->model_catalog_category->getCategory($category_id);
				if ($category_info) {
					$display_title .= ' (' . $category_info['name'] . ')';
				}
			}
			$this->data['heading_title'] = $display_title;
		} else {
			$this->data['heading_title'] = $this->language->get('heading_title');
			if ($category_id > 0) {
				$category_info = $this->model_catalog_category->getCategory($category_id);
				if ($category_info) {
					$this->data['heading_title'] .= ' - ' . $category_info['name'];
				}
			}
		}
		// Language strings
		$this->data['text_empty'] = $this->language->get('text_empty');
		$this->data['text_critea'] = $this->language->get('text_critea');
		$this->data['text_search'] = $this->language->get('text_search');
		$this->data['text_keyword'] = $this->language->get('text_keyword');
		$this->data['text_category'] = $this->language->get('text_category');
		$this->data['text_sub_category'] = $this->language->get('text_sub_category');
		$this->data['text_quantity'] = $this->language->get('text_quantity');
		$this->data['text_manufacturer'] = $this->language->get('text_manufacturer');
		$this->data['text_model'] = $this->language->get('text_model');
		$this->data['text_price'] = $this->language->get('text_price');
		$this->data['text_tax'] = $this->language->get('text_tax');
		$this->data['text_points'] = $this->language->get('text_points');
		$this->data['text_compare'] = sprintf($this->language->get('text_compare'), (isset($this->session->data['compare']) ? count($this->session->data['compare']) : 0));
		$this->data['text_display'] = $this->language->get('text_display');
		$this->data['text_list'] = $this->language->get('text_list');
		$this->data['text_grid'] = $this->language->get('text_grid');
		$this->data['text_sort'] = $this->language->get('text_sort');
		$this->data['text_limit'] = $this->language->get('text_limit');
		$this->data['entry_search'] = $this->language->get('entry_search');
		$this->data['entry_description'] = $this->language->get('entry_description');
		$this->data['button_search'] = $this->language->get('button_search');
		$this->data['button_cart'] = $this->language->get('button_cart');
		$this->data['button_wishlist'] = $this->language->get('button_wishlist');
		$this->data['button_compare'] = $this->language->get('button_compare');
		$this->data['compare'] = $this->url->link('product/compare');
		// ====== CATEGORIES TREE (3 LEVEL) WITH CACHE (12h) ======
		$this->data['categories'] = array();
		$ttl_cat = 43200; // 12 часов
		$store_id = (int)$this->config->get('config_store_id');
		$lang_id  = (int)$this->config->get('config_language_id');
		$cat_cache_key = 'search.cat_tree.' . md5('s'.$store_id.'|l'.$lang_id);
		$cached_cat = $this->cache->get($cat_cache_key);
		if (is_array($cached_cat) && isset($cached_cat['exp'], $cached_cat['v']) && $cached_cat['exp'] >= time()) {
			$this->data['categories'] = $cached_cat['v'];
		} else {
			$categories_1 = $this->model_catalog_category->getCategories(0);
			foreach ($categories_1 as $category_1) {
				$level_2_data = array();
				$categories_2 = $this->model_catalog_category->getCategories($category_1['category_id']);
				foreach ($categories_2 as $category_2) {
					$level_3_data = array();
					$categories_3 = $this->model_catalog_category->getCategories($category_2['category_id']);
					foreach ($categories_3 as $category_3) {
						$level_3_data[] = array(
							'category_id' => $category_3['category_id'],
							'name'        => $category_3['name'],
						);
					}
					$level_2_data[] = array(
						'category_id' => $category_2['category_id'],
						'name'        => $category_2['name'],
						'children'    => $level_3_data
					);
				}
				$this->data['categories'][] = array(
					'category_id' => $category_1['category_id'],
					'name'        => $category_1['name'],
					'children'    => $level_2_data
				);
			}
			$this->cache->set($cat_cache_key, array(
				'exp' => time() + $ttl_cat,
				'v'   => $this->data['categories']
			));
		}
		$this->data['products'] = array();
		// Results only if has query/tag/category
		if ((!empty($search) && !empty(trim($search))) || !empty($tag) || $category_id > 0) {
			$data = array(
				'filter_name'         => $search,
				'filter_tag'          => $tag,
				'filter_description'  => $description,
				'filter_category_id'  => $category_id,
				'filter_sub_category' => $sub_category,
				'sort'                => $sort,
				'order'               => $order,
				'start'               => ($page - 1) * $limit,
				'limit'               => $limit
			);
			$product_total = $this->model_catalog_product->getTotalProducts($data);
			$results = $this->model_catalog_product->getProducts($data);
			foreach ($results as $result) {
				if ($result['image']) {
					$image = $this->model_tool_image->resize($result['image'], $this->config->get('config_image_product_width'), $this->config->get('config_image_product_height'));
				} else {
					$image = false;
				}
				if (($this->config->get('config_customer_price') && $this->customer->isLogged()) || !$this->config->get('config_customer_price')) {
					$price = $this->currency->format($this->tax->calculate($result['price'], $result['tax_class_id'], $this->config->get('config_tax')));
				} else {
					$price = false;
				}
				if ((float)$result['special']) {
					$special = $this->currency->format($this->tax->calculate($result['special'], $result['tax_class_id'], $this->config->get('config_tax')));
				} else {
					$special = false;
				}
				if ($this->config->get('config_tax')) {
					$tax = $this->currency->format((float)$result['special'] ? $result['special'] : $result['price']);
				} else {
					$tax = false;
				}
				if ($this->config->get('config_review_status')) {
					$rating = (int)$result['rating'];
				} else {
					$rating = false;
				}
				$this->data['products'][] = array(
					'product_id'  => $result['product_id'],
					'thumb'       => $image,
					'name'        => $result['name'],
					'description' => html_entity_decode($result['description'], ENT_QUOTES, 'UTF-8'),
					'price'       => $price,
					'special'     => $special,
					'tax'         => $tax,
					'rating'      => $result['rating'],
					'reviews'     => sprintf($this->language->get('text_reviews'), (int)$result['reviews']),
					'href'        => $this->url->link('product/product',
						'product_id=' . $result['product_id'] .
						'&search=' . urlencode(html_entity_decode($search, ENT_QUOTES, 'UTF-8')) .
						($category_id > 0 ? '&category_id=' . $category_id : '') .
						(isset($this->request->get['limit']) && $this->request->get['limit'] != $this->config->get('config_catalog_limit') ? '&limit=' . (int)$this->request->get['limit'] : '')
					)
				);
			}
			// ============ SORT LINKS ============
			$this->data['sorts'] = array();
			$search_term_for_url = '';
			$category_slug = '';
			if (!empty($search) && !empty(trim($search))) {
				$search_term_for_url = $this->formatSearchTermForUrl($search);
			} elseif (!empty($tag)) {
				$search_term_for_url = $this->formatSearchTermForUrl($tag);
			}
			if ($category_id > 0) {
				$category_slug = $this->getCategorySlug($category_id);
			}
			if ($category_id > 0) {
				$base_search_url = '/search/' . $category_slug;
				if (!empty($search_term_for_url)) {
					$base_search_url .= '/' . $search_term_for_url;
				}
			} else {
				$base_search_url = (!empty($search_term_for_url)) ? '/search/' . $search_term_for_url : '/search';
			}
			if (isset($this->request->get['limit']) && (int)$this->request->get['limit'] != (int)$this->config->get('config_catalog_limit')) {
				$base_search_url .= '/limit-' . (int)$this->request->get['limit'];
			}
			$protocol = ($this->request->server['HTTPS'] ? HTTPS_SERVER : HTTP_SERVER);
			$sort_url = $protocol . ltrim($base_search_url, '/');

			$this->data['sorts'][] = array(
  'text'  => $this->language->get('text_default'),
  'value' => $default_sort . '-' . $default_order,
  'href'  => $sort_url // БЕЗ ?sort=...&order=...
);
			$this->data['sorts'][] = array(
				'text'  => $this->language->get('text_name_asc'),
				'value' => 'pd.name-ASC',
				'href'  => $sort_url . '?sort=pd.name&order=ASC'
			);
			$this->data['sorts'][] = array(
				'text'  => $this->language->get('text_name_desc'),
				'value' => 'pd.name-DESC',
				'href'  => $sort_url . '?sort=pd.name&order=DESC'
			);
			$this->data['sorts'][] = array(
				'text'  => $this->language->get('text_price_asc'),
				'value' => 'p.price-ASC',
				'href'  => $sort_url . '?sort=p.price&order=ASC'
			);
			$this->data['sorts'][] = array(
				'text'  => $this->language->get('text_price_desc'),
				'value' => 'p.price-DESC',
				'href'  => $sort_url . '?sort=p.price&order=DESC'
			);
			if ($this->config->get('config_review_status')) {
				$this->data['sorts'][] = array(
					'text'  => $this->language->get('text_rating_desc'),
					'value' => 'rating-DESC',
					'href'  => $sort_url . '?sort=rating&order=DESC'
				);
				$this->data['sorts'][] = array(
					'text'  => $this->language->get('text_rating_asc'),
					'value' => 'rating-ASC',
					'href'  => $sort_url . '?sort=rating&order=ASC'
				);
			}
			$this->data['sorts'][] = array(
				'text'  => $this->language->get('text_model_asc'),
				'value' => 'p.model-ASC',
				'href'  => $sort_url . '?sort=p.model&order=ASC'
			);
			$this->data['sorts'][] = array(
				'text'  => $this->language->get('text_model_desc'),
				'value' => 'p.model-DESC',
				'href'  => $sort_url . '?sort=p.model&order=DESC'
			);
			// ============ LIMIT LINKS ============
			$this->data['limits'] = array();
			$limits = array_unique(array((int)$this->config->get('config_catalog_limit'), 25, 50, 75, 100));
			sort($limits);
			foreach ($limits as $value) {
				$search_term_for_url = '';
				$category_slug = '';
				if (!empty($search) && !empty(trim($search))) {
					$search_term_for_url = $this->formatSearchTermForUrl($search);
				} elseif (!empty($tag)) {
					$search_term_for_url = $this->formatSearchTermForUrl($tag);
				}
				if ($category_id > 0) {
					$category_slug = $this->getCategorySlug($category_id);
				}
				if ($category_id > 0) {
					$limit_url = '/search/' . $category_slug;
					if (!empty($search_term_for_url)) {
						$limit_url .= '/' . $search_term_for_url;
					}
				} else {
					$limit_url = (!empty($search_term_for_url)) ? '/search/' . $search_term_for_url : '/search';
				}
				if ((int)$value != (int)$this->config->get('config_catalog_limit')) {
					$limit_url .= '/limit-' . (int)$value;
				}
				$query_params = '';
				if (isset($this->request->get['sort'])) {
					$query_params .= '?sort=' . $this->request->get['sort'];
					if (isset($this->request->get['order'])) {
						$query_params .= '&order=' . $this->request->get['order'];
					}
				}
				$full_limit_url = ($this->request->server['HTTPS'] ? HTTPS_SERVER : HTTP_SERVER) . ltrim($limit_url, '/') . $query_params;
				$this->data['limits'][] = array(
					'text'  => $value,
					'value' => $value,
					'href'  => $full_limit_url
				);
			}
			// ============ SEO PAGINATION ============
			$pagination = new Pagination();
			$pagination->total = $product_total;
			$pagination->page = $page;
			$pagination->limit = $limit;
			$pagination->text = $this->language->get('text_pagination');
			$search_term_for_url = '';
			$category_slug = '';
			if (!empty($search) && !empty(trim($search))) {
				$search_term_for_url = $this->formatSearchTermForUrl($search);
			} elseif (!empty($tag)) {
				$search_term_for_url = $this->formatSearchTermForUrl($tag);
			}
			if ($category_id > 0) {
				$category_slug = $this->getCategorySlug($category_id);
			}
			if ($category_id > 0) {
				$base_url = '/search/' . $category_slug;
				if (!empty($search_term_for_url)) {
					$base_url .= '/' . $search_term_for_url;
				}
			} else {
				$base_url = (!empty($search_term_for_url)) ? '/search/' . $search_term_for_url : '/search';
			}
			if (isset($this->request->get['limit']) && (int)$this->request->get['limit'] != (int)$this->config->get('config_catalog_limit')) {
				$base_url .= '/limit-' . (int)$this->request->get['limit'];
			}
			$pagination->url = $base_url . '/page-{page}';
			$params = array();
			if (isset($this->request->get['sort'])) {
				$params['sort'] = $this->request->get['sort'];
			}
			if (isset($this->request->get['order'])) {
				$params['order'] = $this->request->get['order'];
			}
			if (!empty($tag) && empty($search)) {
				$params['tag'] = $tag;
			}
			if (!empty($params)) {
				$pagination->url .= '?' . http_build_query($params);
			}
			$this->data['pagination'] = $pagination->render();
		}
		// pass vars to view
		$this->data['search'] = $search;
		$this->data['description'] = $description;
		$this->data['category_id'] = $category_id;
		$this->data['sub_category'] = $sub_category;
		$this->data['sort'] = $sort;
		$this->data['order'] = $order;
		$this->data['limit'] = $limit;
		
// ================= AJAX MODE: отдаём только результаты (без header/footer/колонок) =================
$is_ajax = isset($this->request->get['ajax']) && (int)$this->request->get['ajax'] == 1;

if ($is_ajax) {
    $this->response->addHeader('Content-Type: text/html; charset=UTF-8');

    // meta для JS: title / h1 / breadcrumbs html
    $this->data['ajax_document_title'] = $this->document->getTitle();
    $this->data['ajax_heading_title']  = $this->data['heading_title'];

    // Собираем HTML крошек как на полной странице
    $bc_html = '';
    if (!empty($this->data['breadcrumbs']) && is_array($this->data['breadcrumbs'])) {
        foreach ($this->data['breadcrumbs'] as $breadcrumb) {
            $sep  = isset($breadcrumb['separator']) ? $breadcrumb['separator'] : '';
            $href = isset($breadcrumb['href']) ? $breadcrumb['href'] : '#';
            $text = isset($breadcrumb['text']) ? $breadcrumb['text'] : '';
            $bc_html .= $sep . '<a href="' . $href . '">' . $text . '</a>';
        }
    }
    $this->data['ajax_breadcrumbs_html'] = $bc_html;

    // partial-шаблон
    if (file_exists(DIR_TEMPLATE . $this->config->get('config_template') . '/template/product/search_results.tpl')) {
        $this->template = $this->config->get('config_template') . '/template/product/search_results.tpl';
    } else {
        $this->template = 'default/template/product/search_results.tpl';
    }

    $this->children = array(); // важно: без children
    $this->response->setOutput($this->render());
    return;
}
// ========================
		if (file_exists(DIR_TEMPLATE . $this->config->get('config_template') . '/template/product/search.tpl')) {
			$this->template = $this->config->get('config_template') . '/template/product/search.tpl';
		} else {
			$this->template = 'default/template/product/search.tpl';
		}
		$this->children = array(
			'common/column_left',
			'common/column_right',
			'common/content_top',
			'common/content_bottom',
			'common/footer',
			'common/header'
		);
		$this->response->setOutput($this->render());
	}
	/**
	 * Форматирование поискового запроса для URL
	 */
	private function formatSearchTermForUrl($term) {
    $term = strip_tags($term);
    $term = trim($term);
    if ($term === '') return '';
    // Кодируем как PATH (пробел станет %20)
    $term = rawurlencode($term);
    // Делаем красивый вид:
    // пробелы (%20) -> +
    // плюс (%2B) тоже -> + (чтобы не появлялось land%2Brover)
    $term = str_replace(array('%20', '%2B'), '+', $term);
    return $term;
}
	/**
	 * Получение slug категории для URL (с кешем 24ч)
	 */
	private function getCategorySlug($category_id) {
		$category_id = (int)$category_id;
		if ($category_id <= 0) return '';
		$ttl = 86400; // 24 часа
		$lang_id  = (int)$this->config->get('config_language_id');
		$store_id = (int)$this->config->get('config_store_id');
		$key = 'search.cat_slug.' . md5('c'.$category_id.'|l'.$lang_id.'|s'.$store_id);
		$cached = $this->cache->get($key);
		if (is_array($cached) && isset($cached['exp'], $cached['v']) && $cached['exp'] >= time()) {
			return (string)$cached['v'];
		}
		$query = $this->db->query("SELECT keyword FROM " . DB_PREFIX . "url_alias WHERE query = 'category_id=" . $category_id . "' LIMIT 1");
		$slug = $query->num_rows ? (string)$query->row['keyword'] : '';
		$this->cache->set($key, array('exp' => time() + $ttl, 'v' => $slug));
		return $slug;
	}
	/**
	 * РЕДИРЕКТ СО СТАРЫХ ССЫЛОК ПОИСКА
	 */
	private function redirectOldSearchUrls() {
		if (isset($this->request->get['_route_'])) {
			$route = $this->request->get['_route_'];
			if ($route == 'search' || strpos($route, 'search/') === 0) {
				return;
			}
		}
		if (isset($this->request->get['route']) && $this->request->get['route'] == 'product/search') {
			$has_redirect = false;
			$new_url = '';
			$category_slug = '';
			if (isset($this->request->get['category_id']) && (int)$this->request->get['category_id'] > 0) {
				$category_slug = $this->getCategorySlug((int)$this->request->get['category_id']);
			}
			if (isset($this->request->get['search'])) {
				$search_term = trim($this->request->get['search']);
				if (empty($search_term) || $search_term === '%20') {
					if (!empty($category_slug)) {
						$new_url = '/search/' . $category_slug;
						$has_redirect = true;
					} else {
						$new_url = '/search/';
						$has_redirect = true;
					}
				} else {
					$search_term_for_url = $this->formatSearchTermForUrl($search_term);
					if (!empty($search_term_for_url)) {
						if (!empty($category_slug)) {
							$new_url = '/search/' . $category_slug . '/' . $search_term_for_url;
						} else {
							$new_url = '/search/' . $search_term_for_url;
						}
						$has_redirect = true;
					} elseif (!empty($category_slug)) {
						$new_url = '/search/' . $category_slug;
						$has_redirect = true;
					} else {
						$new_url = '/search/';
						$has_redirect = true;
					}
				}
			} elseif (!empty($category_slug)) {
				$new_url = '/search/' . $category_slug;
				$has_redirect = true;
			}
			if (!$has_redirect) {
				$new_url = '/search/';
				$has_redirect = true;
			}
			if ($has_redirect && !empty($new_url)) {
				if (isset($this->request->get['limit']) && (int)$this->request->get['limit'] != (int)$this->config->get('config_catalog_limit')) {
					$new_url .= '/limit-' . (int)$this->request->get['limit'];
				}
				if (isset($this->request->get['page']) && (int)$this->request->get['page'] > 1) {
					$new_url .= '/page-' . (int)$this->request->get['page'];
				}
				$query_params = array();
				if (isset($this->request->get['sort'])) {
					$query_params['sort'] = $this->request->get['sort'];
				}
				if (isset($this->request->get['order'])) {
					$query_params['order'] = $this->request->get['order'];
				}
				if (!empty($query_params)) {
					$new_url .= '?' . http_build_query($query_params);
				}
				$redirect_url = ($this->request->server['HTTPS'] ? HTTPS_SERVER : HTTP_SERVER) . ltrim($new_url, '/');
				header('HTTP/1.1 301 Moved Permanently');
				header('Location: ' . $redirect_url);
				exit();
			}
		}
	}
}
?>