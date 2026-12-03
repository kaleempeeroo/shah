/* Adding specs tab on Single Product page 

add_filter( 'woocommerce_product_tabs', 'add_specs_product_tab' );

function add_specs_product_tab( $tabs ) {

    $tabs['specs'] = array(
        'title'    => __( 'Specs', 'your-textdomain' ),
        'priority' => 25,
        'callback' => 'render_specs_tab_content'
    );

    return $tabs;
}
*/
/* Getting the specs attributes from product dashboard 

function render_specs_tab_content() {
    $content = get_post_meta( get_the_ID(), 'General', true ) 
				. ' ' . get_post_meta( get_the_ID(), 'Processor', true )
				. ' ' . get_post_meta( get_the_ID(), 'Memory', true )
				. ' ' . get_post_meta( get_the_ID(), 'Storage', true )
				. ' ' . get_post_meta( get_the_ID(), 'Display', true )
				. ' ' . get_post_meta( get_the_ID(), 'Graphics', true )
				. ' ' . get_post_meta( get_the_ID(), 'Keyboard', true )

		;

    if ( ! $content ) {
        echo '<p>No specifications added.</p>';
        return;
    }

    echo wpautop( wp_kses_post( $content ) );
}
*/
/**
 * WooCommerce Product Specs Tab
 *
 * Reads Custom Fields:
 * General
 * Processor
 * Memory
 * Storage
 * Display
 * Graphics
 * Keyboard
 *
 * Expected Custom Field format:
 *
 * CPU Options|Intel Core 13th Generation processors
 * Available Variants|Core i7
 * Architecture|Hybrid multi-core design
 */


/**
 * Add Specs tab to Single Product page
 */
add_filter( 'woocommerce_product_tabs', 'add_specs_product_tab' );

function add_specs_product_tab( $tabs ) {

    $tabs['specs'] = array(
        'title'    => __( 'Specs', 'your-textdomain' ),
        'priority' => 25,
        'callback' => 'render_specs_tab_content'
    );

    return $tabs;
}


/**
 * Convert a Custom Field into
 * the required HTML specification block.
 */
function render_spec_section( $title, $content ) {

    if ( empty( trim( $content ) ) ) {
        return '';
    }

    $lines = preg_split(
        '/\r\n|\r|\n/',
        $content
    );

    $rows = '';

    foreach ( $lines as $line ) {

        $line = trim( $line );

        if ( empty( $line ) ) {
            continue;
        }

        /*
         * Split at the first |
         *
         * Example:
         * CPU Options|Intel Core i7
         */

        $parts = explode(
            '|',
            $line,
            2
        );

        /*
         * Ignore lines that don't
         * contain Label|Value
         */

        if ( count( $parts ) !== 2 ) {
            continue;
        }

        $label = trim( $parts[0] );
        $value = trim( $parts[1] );

        if (
            empty( $label )
            || empty( $value )
        ) {
            continue;
        }

        $rows .= '<dt>'
            . esc_html( $label )
            . '</dt>';

        $rows .= '<dd>'
            . esc_html( $value )
            . '</dd>';
    }

    /*
     * If there are no valid rows,
     * don't display the section.
     */

    if ( empty( $rows ) ) {
        return '';
    }

    return '
        <br>
        <ul class="tr">
            <li class="th">
                <b>' . esc_html( $title ) . '</b>
            </li>

            <li class="td">
                <dl>
                    ' . $rows . '
                </dl>
            </li>
        </ul>
    ';
}


/**
 * Get Custom Fields and display
 * Technical Specifications.
 */
function render_specs_tab_content() {

    $product_id = get_the_ID();

    /*
     * Define the specification sections
     * in the order they should appear.
     */

    $spec_sections = array(

		// General 
		
        'General'   => 'General',
		
		'Look'      => 'Physical Characteristics',
		
		// Laptop

        'Processor' => 'Processor',

        'Memory'    => 'Memory (RAM)',

        'Storage'   => 'Storage',

        'Display'   => 'Display',

        'Graphics'  => 'Graphics',

        'Keyboard'  => 'Keyboard & Input',
		
		'AudioVisual'=> 'Audio & Camera',
		
		'Connectivity'=> 'Connectivity',
		
		'Interface'   => 'Ports & Interfaces',
		
		'Battery'     => 'Battery & Power',
		
		'OS'          => 'Operating System',
				
		// Router
		
		'Protocols'  =>  'Layer & Protocols',
		
		'Performance' => 'Performance',
		
		'Ports'		  => 'Ports and Interfaces',
		
		'Software'   => 'Software and Features',
		
		'Antennas'   => 'Wireless and Antennas',
		
		'Hardware'   => 'Hardware & Form Factor',
		
		'Management'   => 'Management Interface',
		
		'Network_Interfaces'   => 'Network Interfaces',
		
		// Monitors
		
		'Advanced_Sync'   => 'Advanced Sync',
		
		'Backlight_Dimming'   => 'Backlight & Dimming',
		
		'Colour_Contrast'   => 'Colour & Contrast',
		
		'Audio'   => 'Integrated Audio',
		
		'Panel'   => 'Panel Specifications',
		
		'Stand'   => 'Stand Ergonomics',
		
		'Video'   => 'Video Interfaces',
		
		// Projectors
		
		'Keystone'   =>  'Keystone & Alignment',
		
		'Lamp' => 'Lamp & Lifespan',
		
		'Projection'  => 'Projection Performance',
		
		'Optical' => 'Optical Specifications',
		
		'Control_Interfaces' => 'Control Interfaces',
		
		// Printers
		
		'Print Specifications' => 'Print Specifications',
		
		'Scan Specifications' => 'Scan Specifications',
		
		'Copy & Fax Specifications' => 'Copy & Fax Specifications',
		
		'Paper Handling' => 'Paper Handling',
		
		'Processor & Memory' => 'Processor & Memory',
		
		'Control Panel & Security' => 'Control Panel & Security',
		
		'Connectivity & Interfaces' => 'Connectivity & Interfaces',
		
		'Toner Consumables' => 'Toner Consumables',
		
		'Dimensions & Environment' => 'Dimensions & Environment'
		

		
		
    );


    $output = '';


    foreach (
        $spec_sections as $field_name => $section_title
    ) {

        $content = get_post_meta(
            $product_id,
            $field_name,
            true
        );

        if ( empty( $content ) ) {
            continue;
        }

        $output .= render_spec_section(
            $section_title,
            $content
        );

    }


    /*
     * No specifications found.
     */

    if ( empty( $output ) ) {

        echo '<p>No specifications added.</p>';

        return;

    }


    echo $output;

}