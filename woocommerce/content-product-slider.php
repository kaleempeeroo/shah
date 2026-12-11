<?php
/**
 * Custom template for displaying product content in a slider.
 * This template is used for 3rd slider on index page.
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

		/* Checks if product is a variable type.
		* If it is, then get all variations prices.
		* Display the lowest old/new prices if on sale.
		* Otherwise display only new price if not on sale.
		NOT TESTED YET on variable products!!!
		* */
		
		if ( $product->is_type( 'variable' ) ) {

			$min_price     = null;
			$old_price_raw = 0;
			$new_price_raw = 0;

			/* Loop over all variations for a variable product */

			foreach ( $product->get_children() as $child_id ) {
				$variation = wc_get_product( $child_id );
				if ( ! $variation || ! $variation->exists() ) {
					continue;
				}

				/* get active = actual price */
				/* on looping, it will not enter below if other variation prices are higher than already set in $min_active and $reg_for_min (old price) */
				$active_price = floatval( $variation->get_price() );
				if ( $active_price > 0 && ( is_null( $min_price ) || $active_price < $min_price ) ) {
					/* set min_active for the actual variation price, ie, sale price */
					$min_price     = $active_price;
					/* set minimum old price */
					$old_price_raw = floatval( $variation->get_regular_price() );
					$new_price_raw = $active_price;
				}
			}
	
			/* if we have a valid actual price
				display both prices for the lowest variation product.
			*/
			if ( $old_price_raw > $new_price_raw && $new_price_raw > 0 )
			/* if on sale display old price */
			{
				$old_price = wc_price( $old_price_raw );
				$new_price = wc_price( $new_price_raw );
			} else {
				$new_price = wc_price( $new_price_raw );
				$old_price = '';
			}
		/* else if not a variable product but a single product */
		} elseif ( $product->is_on_sale() ) {
			$old_price_raw = floatval( $product->get_regular_price() );
			$new_price_raw = floatval( $product->get_sale_price() );
			
			$old_price = ( $old_price_raw > 0 ) ? wc_price( $old_price_raw ) : '';
			$new_price = wc_price( $new_price_raw );
		} else {	
			/* if not on sale set old price empty so that Rs 0.00 does not appear in slider */		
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
		<h4 class="product-price"><?php echo $new_price; ?><?php if ( ! empty( $old_price ) ) : ?> <del class="product-old-price"><?php echo $old_price; ?></del><?php endif; ?></h4>
	</div>
</div>