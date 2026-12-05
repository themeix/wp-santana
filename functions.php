<?php
/**
 * WP Santana theme functions.
 *
 * @package wp-santana
 */

defined( 'ABSPATH' ) || exit;

define( 'WP_SANTANA_VERSION', wp_get_theme()->get( 'Version' ) );

if ( is_admin() ) {
	require_once get_template_directory() . '/inc/demo-import.php';
}

/**
 * Theme setup.
 */
function wp_santana_setup() {
	load_theme_textdomain( 'wp-santana', get_template_directory() . '/languages' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/santana.css' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'wp_santana_setup' );

/**
 * Front-end assets.
 */
function wp_santana_enqueue_assets() {
	wp_enqueue_style(
		'wp-santana',
		get_theme_file_uri( 'assets/css/santana.css' ),
		array(),
		WP_SANTANA_VERSION
	);

	// GSAP (bundled, standard no-charge license: https://gsap.com/standard-license).
	$gsap_version = '3.15.1';
	$footer_defer = array(
		'in_footer' => true,
		'strategy'  => 'defer',
	);
	wp_enqueue_script( 'gsap', get_theme_file_uri( 'assets/js/vendor/gsap.min.js' ), array(), $gsap_version, $footer_defer );
	wp_enqueue_script( 'gsap-scrolltrigger', get_theme_file_uri( 'assets/js/vendor/ScrollTrigger.min.js' ), array( 'gsap' ), $gsap_version, $footer_defer );
	wp_enqueue_script( 'gsap-splittext', get_theme_file_uri( 'assets/js/vendor/SplitText.min.js' ), array( 'gsap' ), $gsap_version, $footer_defer );
	wp_enqueue_script(
		'wp-santana-motion',
		get_theme_file_uri( 'assets/js/santana-motion.js' ),
		array( 'gsap', 'gsap-scrolltrigger', 'gsap-splittext' ),
		WP_SANTANA_VERSION,
		$footer_defer
	);
}
add_action( 'wp_enqueue_scripts', 'wp_santana_enqueue_assets' );

/**
 * Flag <html> for motion before first paint, so animated content doesn't flash.
 * Skipped for visitors who prefer reduced motion; undone after 3s if the
 * animation script never loads.
 */
function wp_santana_motion_flag() {
	wp_print_inline_script_tag(
		"(function(d){if(!window.matchMedia||!matchMedia('(prefers-reduced-motion: no-preference)').matches)return;d.classList.add('santana-motion');setTimeout(function(){if(!window.santanaMotion)d.classList.remove('santana-motion');},3000);})(document.documentElement);"
	);
}
add_action( 'wp_head', 'wp_santana_motion_flag', 1 );

/**
 * Pattern category.
 */
function wp_santana_register_pattern_category() {
	register_block_pattern_category(
		'wp-santana',
		array( 'label' => __( 'Santana', 'wp-santana' ) )
	);
}
add_action( 'init', 'wp_santana_register_pattern_category' );

/**
 * Button style variations used by the design.
 */
function wp_santana_register_block_styles() {
	$button_styles = array(
		'outline-light' => __( 'Outline (light)', 'wp-santana' ),
		'dark'          => __( 'Dark', 'wp-santana' ),
		'ghost'         => __( 'Ghost', 'wp-santana' ),
		'white'         => __( 'White', 'wp-santana' ),
	);
	foreach ( $button_styles as $name => $label ) {
		register_block_style(
			'core/button',
			array(
				'name'  => $name,
				'label' => $label,
			)
		);
	}

	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'kicker',
			'label' => __( 'Kicker', 'wp-santana' ),
		)
	);
	register_block_style(
		'core/paragraph',
		array(
			'name'  => 'textlink',
			'label' => __( 'Underlined link', 'wp-santana' ),
		)
	);
	register_block_style(
		'core/list',
		array(
			'name'  => 'checklist',
			'label' => __( 'Checklist', 'wp-santana' ),
		)
	);
}
add_action( 'init', 'wp_santana_register_block_styles' );

/**
 * Email address that receives contact form messages.
 *
 * Defaults to the site admin email. Override with the `wp_santana_contact_recipient` filter.
 *
 * @return string
 */
function wp_santana_contact_recipient() {
	return apply_filters( 'wp_santana_contact_recipient', get_option( 'admin_email' ) );
}

/**
 * Inquiry types offered in the contact form.
 *
 * @return string[]
 */
function wp_santana_inquiry_types() {
	return array(
		__( 'Looking to Purchase', 'wp-santana' ),
		__( 'Looking to Sell', 'wp-santana' ),
		__( 'Property Valuation', 'wp-santana' ),
		__( 'General Question', 'wp-santana' ),
	);
}

/**
 * [santana_contact_form] shortcode: renders the contact form.
 *
 * @return string
 */
function wp_santana_contact_form_shortcode() {
	$status  = isset( $_GET['santana_contact'] ) ? sanitize_key( wp_unslash( $_GET['santana_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$notices = array(
		'sent'    => __( 'Thank you — your message has been sent. We will respond promptly. Prefer to talk? Call 941-226-9664.', 'wp-santana' ),
		'missing' => __( 'Please add your name, a valid email, and a short message so we can reply.', 'wp-santana' ),
		'error'   => __( 'Sorry, your message could not be sent. Please call 941-226-9664 or email us directly.', 'wp-santana' ),
	);

	ob_start();
	?>
	<form class="santana-contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="wp_santana_contact" />
		<?php wp_nonce_field( 'wp_santana_contact', 'wp_santana_contact_nonce' ); ?>
		<div class="santana-hp" aria-hidden="true">
			<label for="cf-website"><?php esc_html_e( 'Website', 'wp-santana' ); ?></label>
			<input id="cf-website" name="website" type="text" tabindex="-1" autocomplete="off" />
		</div>
		<div class="f-grid">
			<div class="field">
				<label for="cf-name"><?php esc_html_e( 'Full Name *', 'wp-santana' ); ?></label>
				<input id="cf-name" name="name" type="text" autocomplete="name" required />
			</div>
			<div class="field">
				<label for="cf-email"><?php esc_html_e( 'Email Address *', 'wp-santana' ); ?></label>
				<input id="cf-email" name="email" type="email" autocomplete="email" required />
			</div>
			<div class="field">
				<label for="cf-phone"><?php esc_html_e( 'Phone Number', 'wp-santana' ); ?></label>
				<input id="cf-phone" name="phone" type="tel" autocomplete="tel" />
			</div>
			<div class="field">
				<label for="cf-type"><?php esc_html_e( 'Inquiry Type', 'wp-santana' ); ?></label>
				<select id="cf-type" name="type">
					<?php foreach ( wp_santana_inquiry_types() as $type ) : ?>
						<option><?php echo esc_html( $type ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field full">
				<label for="cf-msg"><?php esc_html_e( 'Message or Property Request *', 'wp-santana' ); ?></label>
				<textarea id="cf-msg" name="message" placeholder="<?php esc_attr_e( 'Tell us about the property, neighborhood, or goals you have in mind…', 'wp-santana' ); ?>" required></textarea>
			</div>
		</div>
		<div class="wp-block-button santana-submit"><button class="wp-block-button__link wp-element-button" type="submit"><?php esc_html_e( 'Send Message', 'wp-santana' ); ?></button></div>
		<?php if ( isset( $notices[ $status ] ) ) : ?>
			<div class="santana-sent is-<?php echo esc_attr( $status ); ?>" role="status"><?php echo esc_html( $notices[ $status ] ); ?></div>
		<?php endif; ?>
	</form>
	<?php
	return ob_get_clean();
}
add_shortcode( 'santana_contact_form', 'wp_santana_contact_form_shortcode' );

/**
 * Handle contact form submissions (logged-in and anonymous visitors).
 */
function wp_santana_handle_contact() {
	$back = wp_get_referer();
	$back = $back ? $back : home_url( '/' );
	$back = remove_query_arg( 'santana_contact', strtok( $back, '#' ) );

	$redirect = static function ( $status ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'santana_contact', $status, $back ) . '#contact' );
		exit;
	};

	if ( ! isset( $_POST['wp_santana_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wp_santana_contact_nonce'] ) ), 'wp_santana_contact' ) ) {
		$redirect( 'error' );
	}

	// Honeypot: bots fill hidden fields. Pretend success.
	if ( ! empty( $_POST['website'] ) ) {
		$redirect( 'sent' );
	}

	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$type    = isset( $_POST['type'] ) ? sanitize_text_field( wp_unslash( $_POST['type'] ) ) : '';
	$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( ! in_array( $type, wp_santana_inquiry_types(), true ) ) {
		$type = __( 'General Question', 'wp-santana' );
	}

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		$redirect( 'missing' );
	}

	/* translators: 1: inquiry type, 2: sender name. */
	$subject = sprintf( __( 'Website inquiry — %1$s — %2$s', 'wp-santana' ), $type, $name );
	$body    = sprintf(
		"Name: %s\nEmail: %s\nPhone: %s\nInquiry type: %s\n\n%s\n",
		$name,
		$email,
		$phone ? $phone : '—',
		$type,
		$message
	);
	$headers = array( sprintf( 'Reply-To: %s <%s>', $name, $email ) );

	$sent = wp_mail( wp_santana_contact_recipient(), $subject, $body, $headers );

	$redirect( $sent ? 'sent' : 'error' );
}
add_action( 'admin_post_nopriv_wp_santana_contact', 'wp_santana_handle_contact' );
add_action( 'admin_post_wp_santana_contact', 'wp_santana_handle_contact' );

/**
 * Block templates run do_shortcode() before nested patterns are expanded, so
 * shortcodes inside theme patterns would print literally. Render them here.
 *
 * @param string $content Rendered shortcode block content.
 * @return string
 */
function wp_santana_render_shortcode_block( $content ) {
	return do_shortcode( $content );
}
add_filter( 'render_block_core/shortcode', 'wp_santana_render_shortcode_block' );

/**
 * Post cards: show a placeholder photo when a post has no featured image,
 * so journal grids keep their shape.
 *
 * @param string   $content  Rendered block.
 * @param array    $block    Parsed block.
 * @param WP_Block $instance Block instance (carries postId context).
 * @return string
 */
function wp_santana_featured_image_fallback( $content, $block, $instance ) {
	if ( '' !== trim( $content ) ) {
		return $content;
	}
	$class = isset( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'article-card__ph' ) || empty( $instance->context['postId'] ) ) {
		return $content;
	}
	$post_id = (int) $instance->context['postId'];

	return sprintf(
		'<figure class="wp-block-post-featured-image article-card__ph is-fallback"><a href="%1$s" tabindex="-1" aria-hidden="true"><img src="%2$s" alt="" loading="lazy" decoding="async" /></a></figure>',
		esc_url( get_permalink( $post_id ) ),
		esc_url( get_theme_file_uri( 'assets/images/beach-houses.jpg' ) )
	);
}
add_filter( 'render_block_core/post-featured-image', 'wp_santana_featured_image_fallback', 10, 3 );

/**
 * Show reading time as "5 Min Read", matching the design.
 *
 * @param string $content Rendered block.
 * @return string
 */
function wp_santana_time_to_read_label( $content ) {
	if ( ! preg_match( '/(\d+)/', wp_strip_all_tags( $content ), $m ) ) {
		return $content;
	}
	/* translators: %d: minutes to read. */
	$label = sprintf( __( '%d Min Read', 'wp-santana' ), (int) $m[1] );

	return preg_replace( '/(<div[^>]*>).*(<\/div>)/s', '${1}' . esc_html( $label ) . '${2}', $content, 1 );
}
add_filter( 'render_block_core/post-time-to-read', 'wp_santana_time_to_read_label' );

/**
 * Site Logo block: when no logo is chosen in the Site Editor,
 * show the logo bundled with the theme.
 *
 * @param string $content Rendered block.
 * @param array  $block   Parsed block.
 * @return string
 */
function wp_santana_site_logo_fallback( $content, $block ) {
	if ( '' !== trim( $content ) ) {
		// Serve the original PNG only: responsive variants include square crops,
		// and image-optimisation plugins may swap in WebP copies without transparency.
		return preg_replace( '/\s(?:srcset|sizes|data-webp-src)="[^"]*"/', '', $content );
	}
	$width = isset( $block['attrs']['width'] ) ? (int) $block['attrs']['width'] : 320;
	$class = isset( $block['attrs']['className'] ) ? ' ' . $block['attrs']['className'] : '';

	return sprintf(
		'<div class="wp-block-site-logo%1$s"><a href="%2$s" class="custom-logo-link" rel="home"><img class="custom-logo" src="%3$s" alt="%4$s" width="%5$d" height="%6$d" decoding="async" /></a></div>',
		esc_attr( $class ),
		esc_url( home_url( '/' ) ),
		esc_url( get_theme_file_uri( 'assets/images/santana-logo.png' ) ),
		esc_attr( get_bloginfo( 'name' ) ),
		$width,
		(int) round( $width * 131 / 908 )
	);
}
add_filter( 'render_block_core/site-logo', 'wp_santana_site_logo_fallback', 10, 2 );
