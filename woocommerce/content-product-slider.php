<?php
/**
 * Custom template for displaying product content in a slider.
 */

if (!defined('ABSPATH')) {
    exit;
}

global $product;
$product_link = $product->get_permalink();

?>
<div class="product-widget">
	
	<!-- make product image clickable -->
	<?php echo '<a href="' . esc_url( $product_link ) . '">'; ?>

	<div class="product-img">
	<!-- get image 	-->
	<?php
	$product_id = get_the_ID(); 
	// 1. Get the product object using the product ID
	$product = wc_get_product( $product_id );

	if ( $product ) {
		// 2. Get the main featured image ID
		$image_id = $product->get_image_id();

		// 3. Get the URL from the image ID
		$image_url = wp_get_attachment_image_url( $image_id, 'full' );
	
		// Fetch terms from the custom 'product_cat' taxonomy
		$terms = get_the_terms( $product_id, 'product_cat' );
		
		// A product can be part of many categories.
		// Should display only 1 here usually.
		$categories = '';

		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				// Get the link to the category archive page
				$category_link = get_term_link( $term ); 
							
				$categories = $categories . ' ' . '<a class="product-category-url" href="' . esc_url( $category_link ) . '">' . esc_html( $term->name ) . '</a> ';
			}
		}
		
		$product_name = $product->get_name();
		
		// 1. Check if the product is actually on sale
		if ( $product->is_on_sale() ) {
			
			// 2. Fetch raw prices
			$old_price_raw = $product->get_regular_price(); // Old Price
			$new_price_raw = $product->get_sale_price();    // New Price

			// 3. Format with currency symbols
			$old_price = wc_price( $old_price_raw );
			$new_price = wc_price( $new_price_raw );

		} else {
			// Not on sale, just display the regular price
			$new_price = wc_price( $product->get_regular_price() );
			$old_price = '';
		}

	}	
	?>
	<img src="<?php echo $image_url ; ?>" alt="">
	</div>
	</a>
	
	<div class="product-body">
		<p class="product-category"><?php echo $categories; ?></p>
		<h3 class="product-name"><?php echo '<a href="' . esc_url( $product_link ) . '">' . esc_html( $product_name ) . '</a>'; ?></h3>
		<h4 class="product-price"><?php echo $new_price; ?> <del class="product-old-price"><?php echo $old_price; ?></del></h4>
	</div>
</div>