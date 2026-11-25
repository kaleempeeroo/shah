<?php
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
remove_action( 'woocommerce_product_thumbnails', 'woocommerce_show_product_thumbnails', 20 );


add_action( 'woocommerce_before_single_product_summary', 'hey', 20 );
// removed below action and images displaying correctly.
//add_action( 'woocommerce_product_thumbnails', 'hey', 10 );
 
//add_action( 'woocommerce_product_thumbnails', 'hey', 20 );
 
function hey () {

	?>
				
			<!-- Product main img -->
			
			<div id="custom-wrapper" style="width:50%;left:50px;position:relative;display:inline-block;padding-top:100px;">
				<?php 
					global $product;
				?>
						
					<!-- Product main img -->
				<!-- <div class="col-md-10 col-md-push-1"> -->
						<div id="product-main-img">
							<div class="product-preview">
							<?php 	
								//echo $product->get_image();
								
								// Get the main featured image ID
								$main_image_id  = $product->get_image_id();
    							
								// Get the URL for main featured image
								$main_image_url = wp_get_attachment_url($main_image_id);
	
								// Output main featured image
						   	    echo '<img src="' . esc_url($main_image_url) . '"/><i class="fas fa-search"></i>';
	
								if ( $product->is_on_sale() ) {
									echo '<span class="onsale">Sale!</span>';
								}
								
							?>							
						</div> <!-- /Featured main img DIV -->						

						<?php 
							 // 3. Fetch all additional gallery image IDs
							$gallery_image_ids = $product->get_gallery_image_ids();

							if (!empty($gallery_image_ids)) {

								foreach ($gallery_image_ids as $gallery_image_id) {
									// Get the full URL for each image ID
									$gallery_image_url = wp_get_attachment_url($gallery_image_id);
									//$gallery_image_data = wp_get_attachment_image_src($gallery_image_id, array(1024,1024));
									// 3. Extract the image source URL from the array index
										//if ($gallery_image_data) {
										//	$gallery_image_url = $gallery_image_data[0]; // This is your 100px image URL link
										

						?>
									<!-- Output other gallery images -->
									<div class="product-preview">										
										<img src=<?php echo esc_url($gallery_image_url) ; ?> alt="">
										<?php     
											if ( $product->is_on_sale() ) {
												echo '<span class="onsale">Sale!</span>';
											}
										?>
										<i class="fas fa-search"></i>
							</div>

									<!--
							<div class="product-preview">
									 <img src=<?php //echo get_theme_file_uri('/img/') ; ?>product03.png alt="">
							</div>

							<div class="product-preview">
									 <img src=<?//php echo get_theme_file_uri('/img/') ; ?>product06.png alt="">
							</div>

							<div class="product-preview">
									 <img src=<?//php echo get_theme_file_uri('/img/') ; ?>product08.png alt="">
					</div>
									-->
							<?php 
									//	}
								} // end for loop
							} // end if

						?>
					</div> <!-- /main imgs DIV -->
				<!-- </div>  /col-md-10 DIV -->
				<!-- /Product main img section -->

			
					<!-- Product thumb imgs -->
					<!-- Controls thumbnails img x-axis position -->
					<div class="col-md-2 thumb">
						<div id="product-imgs">
							<div class="product-preview">
								<?php //$product = wc_get_product( get_the_ID() );

								// 1. Get the featured image attachment ID
								$main_image_id = $product->get_image_id();

								// 2. Fetch the image data array specifically for the 100px WooCommerce size
								$image_data = wp_get_attachment_image_src($main_image_id, array(100,100));
								
								// Get 100*100 for thumbnail image.
								// style product-preview container as AI in css
								// Do same for other gallery images below
								// If actual product image is small, then background will appear else not
								
								// 3. Extract the image source URL from the array index
								if ($image_data) {
									$main_image_url = $image_data[0]; // This is your 100px image URL link
								}
									echo '<img src="' . esc_url($main_image_url) . '"/>';
								?>		
							</div> <!-- /Featured thumbnail img DIV-->

							<?php 
								// 3. Fetch all additional gallery image IDs
								$gallery_image_ids = $product->get_gallery_image_ids();
	
								// Get 100*100 for thumbnail image.
								// style product-preview container as AI in css
								// Do same for other gallery images below

								if (!empty($gallery_image_ids)) {

									foreach ($gallery_image_ids as $gallery_image_id) {
										// Get the full URL for each image ID
										//$gallery_image_url = wp_get_attachment_url($attachment_id);
										// 2. Fetch the image data array specifically for the 100px WooCommerce size
										$gallery_image_data = wp_get_attachment_image_src($gallery_image_id, array(100,100));

										// Get 100*100 for thumbnail image.
										// style product-preview container as AI in css
										// Do same for other gallery images below
										// If actual product image is small, then background will appear else not

										// 3. Extract the image source URL from the array index
										if ($gallery_image_data) {
											$gallery_image_url = $gallery_image_data[0]; // This is your 100px image URL link
										}

							?>
							<div class="product-preview">
								<img src=<?php echo esc_url($gallery_image_url) ; ?> alt="">
							</div>

							<!--
							<div class="product-preview">
							  <img src=<?//php echo get_theme_file_uri('/img/') ; ?>product03.png alt="">
							</div>

							<div class="product-preview">
							  <img src=<?//php echo get_theme_file_uri('/img/') ; ?>product06.png alt="">
						</div>

							 <div class="product-preview">
							  <img src=<?//php echo get_theme_file_uri('/img/') ; ?>product08.png alt="">
					</div>
							 -->
							<?php 
									} // end for loop
								} // end if 
							?>
						</div> 	<!-- /Product imgs DIV -->
					</div> 	<!-- /col-md-2 -->
					<!-- /Product thumb imgs Section -->
				</div>
				<!-- /Product images wrapper DIV -->

<?php
}