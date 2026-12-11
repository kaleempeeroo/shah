<?php

function shah_files() {
    
    wp_enqueue_script('slick', get_theme_file_uri('/js/slick.min.js'), array('jquery'), '1.0', true   );
    wp_enqueue_script('custom-zoom', get_theme_file_uri('/js/jquery.zoom.min.js'), 'JQuery', 1.5, TRUE);
    //wp_enqueue_script('ho', get_theme_file_uri('/js/ho.js'), array('jquery'), '1.0', true);
    wp_enqueue_script( 'bootstrap-js', get_theme_file_uri('/js/bootstrap.min.js'), '1.0', true);
    wp_enqueue_script('main', get_theme_file_uri('/js/main.js'), array('jquery'), '1.0', true);
    //wp_enqueue_script('nouislider', get_theme_file_uri('/js/nouislider.min.js'), array('jquery'), '1.0', true);
    wp_enqueue_script('compare-close', get_theme_file_uri('/js/compare-close.js'), array(), '1.0.0', true);
    
    wp_enqueue_style( 'bootstrap-css', get_theme_file_uri('/css/bootstrap.min.css'));    
    wp_enqueue_style('custom-google-fonts', '//fonts.googleapis.com/css?family=Montserrat:400,500,700');
    // this needs to be added on top for fa icons to work
    wp_enqueue_style('slick-theme-font', '//use.fontawesome.com/releases/v5.0.6/css/all.css');
    wp_enqueue_style('font-awesome', get_theme_file_uri('/css/font-awesome.min.css'));
    wp_enqueue_style('slick-styles', get_theme_file_uri('/css/slick.css'));
    wp_enqueue_style('slick-theme', get_theme_file_uri('/css/slick-theme.css'));    
    wp_enqueue_style('custom-styles', get_theme_file_uri('/css/style.css'));
    wp_enqueue_style('icon-styles', get_theme_file_uri('/css/social-icons.css'));    

  }

add_action('wp_enqueue_scripts', 'shah_files');

add_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
//add_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 40 );
//add_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );

// changing WooCommerce Single product title style here instead of using snippets in admin dashboard.
//add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
//add_action( 'woocommerce_single_product_summary', 'sgl_template_single_title', 5 );
//function sgl_template_single_title() {
//   the_title( '<h1 class="product-name">', '</h1>' );
//}

/* 
WordPress optimization specialist = RankYa
Automatically inserts social media share links to blog posts, below content.
Simply insert the code in wp-content > themes > yourCurrentTheme > functions.php

Download Automatic + Shortcode + css code from below:
https://www.rankya.com/wordpress/how-to-add-social-media-share-links-to-wordpress-without-a-plugin/?unapproved=68649&moderation-hash=4effde82275080481cb687925b15e143#comment-68649

*/
/*

We are not using this function that inserts social share icons
directly at the bottom of blog posts only.

function rankya_social_share_buttons($content) {
	$siteurlfromsettingsgeneral =  get_bloginfo( 'url' );
    $domainparts = parse_url($siteurlfromsettingsgeneral);
    $domain = isset($domainparts['host']) ? $domainparts['host'] : '';
    if (preg_match('/(?P<domain>[a-z0-9][a-z0-9\-]{1,63}\.[a-z\.]{2,6})$/i', $domain, $regs)) {
       $siteurlfromsettingsgeneral = strstr( $regs['domain'], '.', true );
    }
    if(is_single()){
        // Get singular which will allow to add the shortcode on WordPress Widget OR you could just use is_single
        $rankya_url = urlencode( get_permalink() );
        // get_the_title but add space %20
        $rankya_title = str_replace( ' ', '%20', get_the_title());
        // Core Web Vitals are important for shares
        $twitterURL = 'https://twitter.com/intent/tweet?text='.$rankya_title.'&amp;url='.$rankya_url.'&amp;via='.$siteurlfromsettingsgeneral.'';
        $facebookURL = 'https://www.facebook.com/sharer/sharer.php?u='.$rankya_url;
        $whatsappURL = 'whatsapp://send?text='.$rankya_title . ' ' . $rankya_url;
        $linkedInURL = 'https://www.linkedin.com/shareArticle?mini=true&url='.$rankya_url.'&amp;title='.$rankya_title;
		//if featured image set, use
		if ( has_post_thumbnail() && is_single() ) {
					$thumb_id = get_post_thumbnail_id();
					$thumb_url = wp_get_attachment_image_src($thumb_id,'full', true); 
					$pinterestNewURL = 'https://pinterest.com/pin/create/button/?url='.$rankya_url.'&amp;media='.$thumb_url[0].'&amp;description='.$rankya_title;
		} else{
			$pinterestNewURL = 'https://pinterest.com/pin/create/button/?url='.$rankya_url.'&amp;description='.$rankya_title;
			}
       // Add sharing button at the end of single posts add_filter( 'the_content', 'rankya_social_share_buttons'); OR you can also use it anywhere else, but pinterest image doesn't show in PAGES, so thus, comment pinterest line
        $content .= '<div class="social-share-div"><strong>Help others, share this content</strong><div class="share-buttons">';
        $content .= '<a class="buttonlink share-button-profile-twitter" href="'. $twitterURL .'" target="_blank" rel="nofollow noopener">Twitter</a>';
        $content .= '<a class="buttonlink share-button-profile-facebook" href="'.$facebookURL.'" target="_blank" rel="nofollow noopener">Facebook</a>';
        $content .= '<a class="buttonlink share-button-profile-whatsapp" href="'.$whatsappURL.'" target="_blank" rel="nofollow noopener">WhatsApp</a>';
        $content .= '<a class="buttonlink share-button-profile-pinterest" href="'.$pinterestNewURL.'" data-pin-custom="true" target="_blank" rel="nofollow noopener">Pin It</a>';
        $content .= '<a class="buttonlink share-button-profile-linkedin" href="'.$linkedInURL.'" target="_blank" rel="nofollow noopener">LinkedIn</a>';
        $content .= '</div></div>';
        return $content;
    } else {
        // if not is_singular return just the content include sharing button
        return $content;
    }
};
// filter below automatically will add buttons
add_filter( 'the_content', 'rankya_social_share_buttons');

/* 
WordPress Function to Add Social Media Share Links to WordPress Using Shortcode
WordPress optimization specialist = RankYa
Automatically inserts social media share links to blog posts, below content.
Simply insert the code in wp-content > themes > yourCurrentTheme > functions.php
Place it anywhere you want the Social Share Links to show (perhaps Sidebar Widget or Footer Widget) using below WordPress shortcode
[insertrankyasharebuttonshortcode]

We are using this function to insert shortcode directly on single product page.
Modified original version to check for page instead of post.
Can modify to check for specific Woocommerce ID as well.  Check youtube video comments.
*/

function rankyasharebuttonshortcode(){ 
	$siteurlfromsettingsgeneral =  get_bloginfo( 'url' );
    $domainparts = parse_url($siteurlfromsettingsgeneral);
    $domain = isset($domainparts['host']) ? $domainparts['host'] : '';
    if (preg_match('/(?P<domain>[a-z0-9][a-z0-9\-]{1,63}\.[a-z\.]{2,6})$/i', $domain, $regs)) {
       $siteurlfromsettingsgeneral = strstr( $regs['domain'], '.', true );
    }
  // We changed this to check if it is a page instead of is_single() 
  // as it was displaying only on posts. Can check is_product() as well for woocommerce
  // products page only. Check rankya youtube comments.  
	if(is_product()){
        // Get singular which will allow to add the shortcode on WordPress Widget OR you could just use is_single
        $rankya_url = urlencode( get_permalink() );
        // get_the_title but add space %20
        $rankya_title = str_replace( ' ', '%20', get_the_title());
        // Core Web Vitals are important for shares
        $twitterURL = 'https://twitter.com/intent/tweet?text='.$rankya_title.'&amp;url='.$rankya_url.'&amp;via='.$siteurlfromsettingsgeneral.'';
        $facebookURL = 'https://www.facebook.com/sharer/sharer.php?u='.$rankya_url;
        $whatsappURL = 'whatsapp://send?text='.$rankya_title . ' ' . $rankya_url;
        $linkedInURL = 'https://www.linkedin.com/shareArticle?mini=true&url='.$rankya_url.'&amp;title='.$rankya_title;
			  //if featured image set, use
			  if ( has_post_thumbnail() && is_single() ) {
						  $thumb_id = get_post_thumbnail_id();
						  $thumb_url = wp_get_attachment_image_src($thumb_id,'full', true); 
						  $pinterestNewURL = 'https://pinterest.com/pin/create/button/?url='.$rankya_url.'&amp;media='.$thumb_url[0].'&amp;description='.$rankya_title;
			  } else{
				  $pinterestNewURL = 'https://pinterest.com/pin/create/button/?url='.$rankya_url.'&amp;description='.$rankya_title;
				  }
       // Add sharing button anywhere
        $content = ''; 
        $content .= '<div class="social-share-div"><strong>Help others, share this content</strong><div class="share-buttons">';
        $content .= '<ul class="product-links">';
        $content .= '<li><a class="buttonlink share-button-profile-twitter" href="'. $twitterURL .'" target="_blank" rel="nofollow noopener">Twitter <i class="fa fa-twitter"></i></a></li>';
        $content .= '<li><a class="buttonlink share-button-profile-facebook" href="'.$facebookURL.'" target="_blank" rel="nofollow noopener">Facebook <i class="fa fa-facebook"></i></a></li>';
        $content .= '<li><a class="buttonlink share-button-profile-whatsapp" href="'.$whatsappURL.'" target="_blank" rel="nofollow noopener">WhatsApp <i class="fa fa-whatsapp"></i></a></li>';
        $content .= '<li><a class="buttonlink share-button-profile-pinterest" href="'.$pinterestNewURL.'" data-pin-custom="true" target="_blank" rel="nofollow noopener">Pin It <i class="fa fa-pinterest"></i></a></li>';
        $content .= '<li><a class="buttonlink share-button-profile-linkedin" href="'.$linkedInURL.'" target="_blank" rel="nofollow noopener">LinkedIn <i class="fa fa-linkedin"></i></a></li>';
        $content .= '</ul></div></div>';
	} //END if(is_singular()) check
        return $content;
}

add_shortcode('insertrankyasharebuttonshortcode', 'rankyasharebuttonshortcode');

/**
 * Change several of the breadcrumb defaults
 */
add_filter( 'woocommerce_breadcrumb_defaults', 'jk_woocommerce_breadcrumbs' );
function jk_woocommerce_breadcrumbs() {
    return array(
            'delimiter'   => ' ',
            'wrap_before' => '<ul class="breadcrumb-tree" itemprop="breadcrumb">',
            'wrap_after'  => '</ul>',
            'before'      => '<li>',
            'after'       => '</li>',
            'home'        => _x( 'Home', 'breadcrumb', 'woocommerce' ),
        );
}

/**
 * Rename "home" in breadcrumb
 */
add_filter( 'woocommerce_breadcrumb_defaults', 'wcc_change_breadcrumb_home_text' );
function wcc_change_breadcrumb_home_text( $defaults ) {
    // Change the breadcrumb home text from 'Home' to 'Apartment'
	$defaults['home'] = 'Shop Home';
	return $defaults;
}

/**
 * Replace the home link URL
 */
add_filter( 'woocommerce_breadcrumb_home_url', 'woo_custom_breadrumb_home_url' );
function woo_custom_breadrumb_home_url() {
    return get_permalink(wc_get_page_id('shop'));
}

/* Adds Reviews tab in single product page */
add_theme_support( 'woocommerce' );


add_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
add_action( 'woocommerce_product_additional_information', 'wc_display_product_attributes', 10 );


/* function referenced by cr-single-product-woocommerce.php 
   to override comments div to display our own custom css with a light colored
   box to surround comments and also format the date and include fa stars.
*/

function rjs_comments_walker() {
  $rjs_comment_email = get_comment_author_email();
  $rjs_gravatar = get_avatar( $rjs_comment_email, 160 ); ?>

    <li class="rjs-comment" id="comment-<?php comment_ID() ?>">

          <div class="rjs-comment-authorinfo rjs-sans">
                  <h5><?php echo get_comment_author(); ?></h5>
                  <p class="rjs-comment-date"><?php echo strtoupper(date('d M Y',strtotime(get_comment_date()))); ?></p>
                  <p class="rjs-comment-rating">
                  <?php 
                      $stars_count = get_comment_meta( get_comment_ID(), 'rating', true ) ;
                      for ($x = 0; $x < 5; $x++) {
                        if ($x < $stars_count) echo '<i class="fa fa-star"></i>';
                        else  echo '<i class="fa fa-star-o"></i>';
                      }
                  ?>
                </p>
          </div>
         <div class="rjs-comment-reply">
          
                  <p class="rjs-comment-text"><?php echo get_comment_text(); ?></p>

                  <?php   /* Not allowing replies to comments 
                          comment_reply_link( [
                          'add_below' => true,
                          'depth'     => 20,
                          'max_depth' => 200,
                          'before'    => '<div class="reply">',
                          'after'     => '</div>'
                      ] ); */?>
          </div>
    </li>

<?php 
if ( ! function_exists( 'my_theme_handle_review_tab_scroll' ) ) {

function my_theme_handle_review_tab_scroll() {
echo '<script>console.log("My script is running!");</script>';

        ?>
        <script type="text/javascript">
            jQuery(document).ready(function($) {
                const reviewsHash = '#tab-reviews';

                function handleReviewsScroll() {
                    if (window.location.hash === reviewsHash) {
                        const tabLink = $('ul.wc-tabs a[href="' + reviewsHash + '"]');

                        if (tabLink.length) {
                            // Trigger the click event to open the tab
                            tabLink.trigger('click');

                            // Wait for the tab to open and then scroll smoothly
                            setTimeout(function() {
                                const tabContainer = $('.woocommerce-tabs');
                                if (tabContainer.length) {
                                    $('html, body').animate({
                                        scrollTop: tabContainer.offset().top - 50 // Adjust offset
                                    }, 800);
                                }
                            }, 500); // 500ms delay to ensure the tab is open
                        }
                    }
                }

                // Handle initial page load with the hash
                handleReviewsScroll();

                // Handle clicks on same-page anchor links
                $(window).on('hashchange', function() {
                    handleReviewsScroll();
                });
            });
        </script>
        <?php
}
}
add_action('wp_footer', 'my_theme_handle_review_tab_scroll');

}



/*
    This shortcode uses content-product.php <template>
    It is for index page for the sliders having only 1 column.
    That is, the second slider only, TOP SELLING.
    It queries DB 4 products having highest total_sales in DESC order.
*/

add_shortcode('latest_products', 'my_latest_products_shortcode');

function my_latest_products_shortcode($atts) {
    $atts = shortcode_atts( array(
        'limit' => 6,
    ), $atts, 'latest_products' );

    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => intval($atts['limit']),
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    $loop = new WP_Query($args);

    ob_start();

    if ($loop->have_posts()) {
        while ($loop->have_posts()) {
            $loop->the_post();
            wc_get_template_part('content', 'product');
        }
    } else {
        echo '<p>No latest products found.</p>';
    }

    wp_reset_postdata();
    return ob_get_clean();
}


/*
    This shortcode uses content-product.php <template>
    It is for index page for the sliders having only 1 column.
    That is, the first slider only, NEW PRODUCTS.
    It queries DB 6 products posted as latest date in DESC order.
*/

add_shortcode('top_selling_products_slider', 'custom_top_selling_products_slider_shortcode');

function custom_top_selling_products_slider_shortcode($atts) {
    ob_start();

    $atts = shortcode_atts(array(
        'limit' => 4,
    ), $atts, 'top_selling_products');

    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => $atts['limit'],
        'meta_key'       => 'total_sales', // This meta key holds the sales data
        'orderby'        => 'meta_value_num', // Sort by the numeric sales value
        'order'          => 'DESC', // Sort in descending order
    );

    $products = new WP_Query($args);

    if ($products->have_posts()) {
        while ($products->have_posts()) {
            $products->the_post();
            global $product;
            wc_get_template_part('content', 'product');
        }
    }
    wp_reset_postdata();

    return ob_get_clean();
}


/*
    This shortcode uses content-product-slider.php <template>
    It is for index page for the sliders having 3 columns with 3 products each.
    That is, the last slider only, NEW PRODUCTS.
    It queries DB for 3 products having highest total_sales in DESC order.
    If category if provided as an args, then add Category in query.

*/

add_shortcode('top_selling_category_products_slider', 'custom_top_selling_category_products_slider_shortcode');

function custom_top_selling_category_products_slider_shortcode($atts) {
    ob_start();

    // Define the default attributes, including a new 'category_slug'
    $atts = shortcode_atts(array(
        'limit' => 3,
        'category_slug' => '', // New attribute for the category slug
    ), $atts, 'top_selling_products_slider');

    // Build the query arguments
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => $atts['limit'],
        'meta_key'       => 'total_sales',
        'orderby'        => 'meta_value_num',
        'order'          => 'DESC',
    );

    // Add a taxonomy query if a category slug is provided
    if (!empty($atts['category_slug'])) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => $atts['category_slug'],
            ),
        );
    }

    $products = new WP_Query($args);

    if ($products->have_posts()) {
        while ($products->have_posts()) {
            $products->the_post();
            global $product;
            wc_get_template_part('content', 'product-slider');
        }
    }
    wp_reset_postdata();

    return ob_get_clean();
}



/* Add a JS script in footer so that Wishlist updates automatically as products are added using AJAX 

    It sends an AJAX request to the server at the specified URL using a standard WordPress file (admin-ajax.php).
    The format of the URL is such that it is independent of the site url structure, kind of a constant.
    The action represents a specific ID of the request contained at the server DB of the question we are asking it.
    Return the response in JSON, ie, count = x;
    If the response is successful, replace the HTML element for the counter => .wishlist-count-top with the new value.
    AJAX refreshes only this HTML element instead of the whole page reload.
    Enable AJAX in YITH settings in WP dashboard.
*/

add_action( 'wp_footer', 'yith_wishlist_ajax_update_script' );

function yith_wishlist_ajax_update_script() {
    ?>
    <script type="text/javascript">
        jQuery(document).on('added_to_wishlist removed_from_wishlist', function() {
            var counter = jQuery('.wishlist-count-top');
            jQuery.ajax({
                url: yith_wcwl_l10n.ajax_url,
                data: { action: 'yith_wcwl_update_wishlist_count' },
                dataType: 'json',
                success: function(data) {
                    counter.html(data.count);
                }
            });
        });
    </script>
    <?php
}

/* 
    WooCommerce Cart section.

    Uses Woocommerce in built Fragments to refresh HTML part given by the class .cart-count-top, instead of page reload
    YITH Wishlist does not use this Fragments feature and needs JQuery to refresh, as above.
    Enable AJAX in WooCommerce settings in WP dashboard.
*/

// 1. Ensure the cart count updates via AJAX
add_filter( 'woocommerce_add_to_cart_fragments', 'refresh_cart_count_fragment' );

function refresh_cart_count_fragment( $fragments ) {
    
     if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        error_log('inside count top ');   
        return $fragments;
    }
    $unique_items = 0;
    $cart_contents = WC()->cart->get_cart();
    $unique_items  = count( $cart_contents );
    $sub_total     = WC()->cart->get_cart_subtotal();
    $cart_count    = WC()->cart->get_cart_contents_count();
   // Cart dropdown replacement HTML in header section 
   ob_start();
   ?>
    <div class="cart-dropdown"> <!-- This MUST match your header class -->
    <div class="cart-list">
    <!-- Your dropdown items loop here -->
    <?php
    foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
        $product = $cart_item['data'];
        $qty = $cart_item['quantity'];
        $line_total = WC()->cart->get_product_subtotal( $product, $qty );	
        //$cart_count = WC()->cart->get_cart_contents_count();
        //$unique_items = count( WC()->cart->get_cart() );
        //$sub_total = WC()->cart->get_cart_subtotal();
        $name = $product->get_name(); // Returns name including variation attributes
        $thumbnail = wp_make_link_relative(wp_get_attachment_image_url( $product->get_image_id(), 'full' )); // Get the URL		
        // creating a selector for each item in cart.
        // This will match similar selector in header.php						
        $selector = 'div.product-widget-id-' . $cart_item_key;
       
        ?>
        
             <div class="product-widget product-widget-id-<?php echo $cart_item_key; ?>" >
                
                <div class="product-img">
                    <img src="<?php echo $thumbnail; ?>" alt="">
                </div>

                <div class="product-body">
                    <h3 class="product-name"><a href="#"><?php echo $name; ?></a></h3>
                    <h4 class="product-price price-block-<?php echo $cart_item_key; ?>">
                        <span class="qty">
                            <?php echo $qty; ?>x
                        </span> 
                        <?php echo $line_total; ?>
                    </h4>
                </div>
             
                <!-- close button (x) will send remove request to cart for chosen item -->
                <a href="<?php echo wc_get_cart_remove_url($cart_item_key); ?>" class="delete">
                    <i class="fa fa-close"></i>
                </a>
            
            </div>
            
        <?php              
    }   
    ?>
        <div class="cart-summary">
            <small><?php echo ($unique_items) ? $unique_items : 'No '; ?> Item(s) selected</small>
            <h5>SUBTOTAL: <?php echo $sub_total; ?></h5>
        </div>
        <div class="cart-btns">
            <a href="<?php echo esc_url( wc_get_cart_url() ); ?>">View Cart</a>
            <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>">Checkout <i class="fa fa-arrow-circle-right"></i></a>
        </div>
    </div> <!-- cart-list DIV -->
    </div> <!-- cart-dropdown DIV -->

    <?php
    $fragments['.cart-dropdown'] = ob_get_clean();

    // Cart Count for total number of items in header section
    $fragments['span.cart-count-top'] = '<span class="cart-count-top">' . WC()->cart->get_cart_contents_count() . '</span>';

    return $fragments;
}

// replacing in page-cart2.php body
add_filter( 'woocommerce_add_to_cart_fragments', function( $fragments ) {
    ob_start();
    ?>
    <!-- This matches the count inside your <h2> above -->
    <h2 class="cart-title">
        Your Cart (<?php echo WC()->cart->get_cart_contents_count(); ?> items)
    </h2>
    <?php
    $fragments['h2.cart-title'] = ob_get_clean();    
    
    return $fragments;
});

add_action( 'wp_enqueue_scripts', function() {
    // Force the AJAX fragment script to load even on non-standard pages
    wp_enqueue_script( 'wc-cart-fragments' );
}, 99 );

/**
 * Get the quantity of a specific product ID currently in the cart
 */
function get_cart_quantity_by_id( $product_id ) {
    // Safety check: Is WooCommerce active?
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return 0;
    }

    $count = 0;
    foreach ( WC()->cart->get_cart() as $cart_item ) {
        if ( $cart_item['product_id'] == $product_id || $cart_item['variation_id'] == $product_id ) {
            $count += $cart_item['quantity'];
        }
    }
    return $count;
}

// filter to intercept each cart item before they are output to the screen,
// on cart page. It seems like the product name column, while the next filter
// down is for the quantity column.

add_filter( 'woocommerce_get_item_data', 'intercept_cart_item_data', 10, 2 );

function intercept_cart_item_data( $item_data, $cart_item ) {
    // 1. Get the Product Object
    $product = $cart_item['data'];
    $stock = $product->get_stock_quantity();

    // 2. Add custom data to the display array
    // Custom values will appear in product name column usually.
    $item_data[] = array(
        'key'   => 'Current Stock',
        'value' => $stock ? $stock : 'In Stock',
    );

    // 3. Example: Add a custom message if stock is low
    if ( $product->managing_stock() && $stock < 5 ) {
        $item_data[] = array(
            'key'   => 'Status',
            'value' => '<span style="color:red;">Limited Stock!</span>',
        );
    }

    return $item_data;
}

// filter to intercept quantity column of each cart item before being displayed.
// We are custom designing the quantity with +/- buttons.

add_filter( 'woocommerce_cart_item_quantity', 'custom_cart_item_quantity_input', 10, 3 );

function custom_cart_item_quantity_input( $product_quantity, $cart_item_key, $cart_item ) {
    // 1. Get the current quantity and max stock
    $qty = $cart_item['quantity'];
    $max_value = $cart_item['data']->get_max_purchase_quantity();

    // 2. Build your custom HTML (matching your previous design)
    $html = '<div class="input-number" data-cart-item-key="' . $cart_item_key . '">';
    $html .= '<input type="number" name="cart[' . $cart_item_key . '][qty]" value="' . $qty . '" max="' . $max_value . '" min="1" class="qty-input">';
    $html .= '<span class="qty-up">+</span>';
    $html .= '<span class="qty-down">-</span>';
    $html .= '</div>';

    return $html;
}
/* WooCommerce will show both choices to a customer spending over Rs 5,000. 
To hide the flat rate and automatically show only Free Shipping when they cross Rs 5,000
*/ 
add_filter( 'woocommerce_package_rates', 'shah_hide_flat_rate_when_free_is_available', 100, 2 );
function shah_hide_flat_rate_when_free_is_available( $rates, $package ) {
    $free = array();
    foreach ( $rates as $rate_id => $rate ) {
        if ( 'free_shipping' === $rate->method_id ) {
            $free[ $rate_id ] = $rate;
            break;
        }
    }
    return ! empty( $free ) ? $free : $rates;
}


add_action( 'woocommerce_shop_loop_header', 'opendiv', 5 );

function opendiv () {
    echo '<div id="shop_div">';
}


add_action( 'woocommerce_after_main_content', 'closediv', 5 );

function closediv () {
    echo '</div>';
}

/**
 * Completely remove the default sidebar from WooCommerce shop archives
 */
function shah_remove_woocommerce_sidebar() {
    if ( is_shop() || is_product_category() || is_product_tag() ) {
        remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
    }
}
add_action( 'wp', 'shah_remove_woocommerce_sidebar' );

/**
 * Sync Appearance -> Customize -> Additional CSS with css/additional-css.css
 */
function shah_sync_customizer_css_to_file( $post_id, $post, $update ) {
    if ( 'custom_css' !== $post->post_type || wp_is_post_revision( $post_id ) ) {
        return;
    }

    // Only sync CSS belonging to the active theme
    if ( get_stylesheet() !== $post->post_name ) {
        return;
    }

    $css_file = get_stylesheet_directory() . '/css/additional-css.css';
    file_put_contents( $css_file, $post->post_content );
}
add_action( 'save_post', 'shah_sync_customizer_css_to_file', 10, 3 );

/**
 * Load css/additional-css.css on the frontend and override database Customizer CSS
 */
function shah_load_synced_additional_css() {
    $css_file = get_stylesheet_directory() . '/css/additional-css.css';
    if ( file_exists( $css_file ) ) {
        wp_enqueue_style(
            'shah-synced-additional-css',
            get_stylesheet_directory_uri() . '/css/additional-css.css',
            array(),
            filemtime( $css_file )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'shah_load_synced_additional_css', 999 );

// 1. Prevent duplicate inline <style> output on the live frontend
add_filter( 'wp_get_custom_css', function( $css ) {
    if ( ! is_customize_preview() && ! is_admin() ) {
        return '';
    }
    $css_file = get_stylesheet_directory() . '/css/additional-css.css';
    return file_exists( $css_file ) ? file_get_contents( $css_file ) : $css;
} );

// 2. Populate the Appearance -> Customize -> Additional CSS editor box from css/additional-css.css
add_filter( 'customize_value_custom_css', function( $value ) {
    $css_file = get_stylesheet_directory() . '/css/additional-css.css';
    return file_exists( $css_file ) ? file_get_contents( $css_file ) : $value;
} );

/* Testing which template is used by woocommerce plugin to display page */

/*
add_action( 'wp_head', function() {
    if ( current_user_can( 'administrator' ) ) {
        global $template;
        echo '<div style="background:#000;color:#0f0;padding:8px;z-index:99999;position:relative;font-size:13px;">Active Template: ' . esc_html( $template ) . '</div>';
    }
});

*/

/* Testing get prices  */

/*
add_filter( 'woocommerce_get_price_html', function( $price_html, $product ) {
    if ( ! is_admin() && ! is_product() ) {
        return $price_html . ' <!-- PRICE_FILTER_ACTIVE -->';
    }
    return $price_html;
}, 99999, 2 );
*/

