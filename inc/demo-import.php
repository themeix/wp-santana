<?php
/**
 * One-click demo import: Appearance → Santana Demo Import.
 *
 * Creates the Home and Journal pages, sets the static front page and posts page,
 * switches plain permalinks to /%postname%/, sets the site logo, and adds the
 * demo journal posts with categories and featured images.
 *
 * Safe to run more than once: anything that already exists (matched by slug or
 * by an importer marker) is reused rather than duplicated.
 *
 * @package wp-santana
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/demo-content.php';

const WP_SANTANA_DEMO_OPTION = 'wp_santana_demo_imported';

/**
 * Copy an image bundled with the theme into the Media Library.
 *
 * @param string $file    File name inside assets/images.
 * @param string $title   Attachment title (also used as alt text).
 * @param int    $parent  Parent post ID.
 * @return int Attachment ID, or 0 on failure.
 */
function wp_santana_demo_sideload( $file, $title, $parent = 0 ) {
	$existing = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'meta_key'    => '_wp_santana_demo_file', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'  => $file, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'fields'      => 'ids',
			'numberposts' => 1,
		)
	);
	if ( $existing ) {
		return (int) $existing[0];
	}

	// Same file uploaded earlier by hand (e.g. "2026/12/beach-houses.jpg"): reuse it.
	$uploaded = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'fields'      => 'ids',
			'numberposts' => 1,
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				'relation' => 'OR',
				array(
					'key'   => '_wp_attached_file',
					'value' => $file,
				),
				array(
					'key'     => '_wp_attached_file',
					'value'   => '/' . $file,
					'compare' => 'LIKE',
				),
			),
		)
	);
	foreach ( $uploaded as $id ) {
		if ( basename( (string) get_post_meta( $id, '_wp_attached_file', true ) ) === $file ) {
			update_post_meta( $id, '_wp_santana_demo_file', $file );
			return (int) $id;
		}
	}

	$source = get_theme_file_path( 'assets/images/' . $file );
	if ( ! is_readable( $source ) ) {
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $file );
	if ( ! $tmp || ! copy( $source, $tmp ) ) {
		return 0;
	}

	$id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $tmp,
		),
		$parent,
		$title
	);

	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}

	update_post_meta( $id, '_wp_santana_demo_file', $file );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );

	return (int) $id;
}

/**
 * Find a page by slug or create it.
 *
 * @param string $slug  Page slug.
 * @param string $title Page title.
 * @param array  $log   Log lines (by reference).
 * @return int Page ID.
 */
function wp_santana_demo_page( $slug, $title, &$log ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'trash' !== $page->post_status ) {
		$log[] = sprintf( 'Page "%s" already exists — reused.', $title );
		return (int) $page->ID;
	}

	$id = wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_name'   => $slug,
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		$log[] = sprintf( 'Could not create page "%s": %s', $title, $id->get_error_message() );
		return 0;
	}

	update_post_meta( $id, '_wp_santana_demo', 1 );
	$log[] = sprintf( 'Created page "%s".', $title );
	return (int) $id;
}

/**
 * Run the import.
 *
 * @param array $args {
 *     @type bool $site_title Also set the site title and tagline.
 * }
 * @return string[] Log lines.
 */
function wp_santana_run_demo_import( $args = array() ) {
	$args = wp_parse_args( $args, array( 'site_title' => false ) );
	$log  = array();

	// 1. Pages + reading settings.
	$home    = wp_santana_demo_page( 'home', 'Home', $log );
	$journal = wp_santana_demo_page( 'journal', 'Journal', $log );
	if ( $home && $journal ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
		update_option( 'page_for_posts', $journal );
		$log[] = 'Set Home as the front page and Journal as the posts page.';
	}

	// 2. Pretty permalinks (the menu links to /journal/).
	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		$log[] = 'Switched permalinks from "Plain" to "Post name".';
	}

	// 3. Site identity.
	if ( $args['site_title'] ) {
		update_option( 'blogname', 'Santana & Company Real Estate' );
		update_option( 'blogdescription', 'Exceptional Properties. Personal Relationships.' );
		$log[] = 'Set the site title and tagline.';
	}

	if ( ! get_option( 'site_logo' ) ) {
		$logo = wp_santana_demo_sideload( 'santana-logo.png', 'Santana & Company Real Estate' );
		if ( $logo ) {
			update_option( 'site_logo', $logo );
			$log[] = 'Added the logo to the Media Library and set it as the site logo.';
		}
	} else {
		$log[] = 'A site logo is already set — left unchanged.';
	}

	// 4. Journal posts.
	foreach ( wp_santana_demo_posts() as $post ) {
		$found = get_posts(
			array(
				'name'        => $post['slug'],
				'post_type'   => 'post',
				'post_status' => array( 'publish', 'draft', 'pending', 'future', 'private' ),
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		if ( $found ) {
			if ( ! has_post_thumbnail( $found[0] ) ) {
				$image = wp_santana_demo_sideload( $post['image'], $post['title'], $found[0] );
				if ( $image ) {
					set_post_thumbnail( $found[0], $image );
					$log[] = sprintf( 'Post "%s" already exists — added its missing featured image.', $post['title'] );
					continue;
				}
			}
			$log[] = sprintf( 'Post "%s" already exists — skipped.', $post['title'] );
			continue;
		}

		$term = term_exists( $post['category'][0], 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( $post['category'][1], 'category', array( 'slug' => $post['category'][0] ) );
		}
		$term_id = is_array( $term ) ? (int) $term['term_id'] : 0;

		$id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $post['title'],
				'post_name'     => $post['slug'],
				'post_excerpt'  => $post['excerpt'],
				'post_content'  => $post['content'],
				'post_category' => $term_id ? array( $term_id ) : array(),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			$log[] = sprintf( 'Could not create post "%s": %s', $post['title'], $id->get_error_message() );
			continue;
		}
		update_post_meta( $id, '_wp_santana_demo', 1 );

		$image = wp_santana_demo_sideload( $post['image'], $post['title'], $id );
		if ( $image ) {
			set_post_thumbnail( $id, $image );
		}
		$log[] = sprintf( 'Created post "%s".', $post['title'] );
	}

	flush_rewrite_rules( false );
	update_option( WP_SANTANA_DEMO_OPTION, time(), false );

	return $log;
}

/**
 * Register the admin screen.
 */
function wp_santana_demo_menu() {
	add_theme_page(
		__( 'Santana Demo Import', 'wp-santana' ),
		__( 'Santana Demo Import', 'wp-santana' ),
		'manage_options',
		'wp-santana-demo',
		'wp_santana_demo_screen'
	);
}
add_action( 'admin_menu', 'wp_santana_demo_menu' );

/**
 * Admin screen.
 */
function wp_santana_demo_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$log      = get_transient( 'wp_santana_demo_log' );
	$imported = get_option( WP_SANTANA_DEMO_OPTION );
	delete_transient( 'wp_santana_demo_log' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Santana Demo Import', 'wp-santana' ); ?></h1>

		<?php if ( $log ) : ?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Demo import finished.', 'wp-santana' ); ?></strong>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank"><?php esc_html_e( 'View site →', 'wp-santana' ); ?></a></p>
				<ul style="list-style:disc;margin-left:20px">
					<?php foreach ( $log as $line ) : ?>
						<li><?php echo esc_html( $line ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<p><?php esc_html_e( 'Set up this site to look like the Santana demo in one click. The homepage design itself comes from the theme; this adds the pages, settings and sample content around it.', 'wp-santana' ); ?></p>
		<ul style="list-style:disc;margin-left:20px">
			<li><?php esc_html_e( 'Creates the "Home" and "Journal" pages and sets them as the front page and posts page.', 'wp-santana' ); ?></li>
			<li><?php esc_html_e( 'Switches permalinks to "Post name" if they are still "Plain".', 'wp-santana' ); ?></li>
			<li><?php esc_html_e( 'Adds the Santana logo as the site logo (unless one is already set).', 'wp-santana' ); ?></li>
			<li><?php esc_html_e( 'Adds 3 journal posts with categories and featured images.', 'wp-santana' ); ?></li>
		</ul>
		<p><?php esc_html_e( 'Nothing is deleted. Running it again skips anything that already exists.', 'wp-santana' ); ?></p>

		<?php if ( $imported ) : ?>
			<p><em>
			<?php
			/* translators: %s: date and time of the last import. */
			printf( esc_html__( 'Last imported: %s', 'wp-santana' ), esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $imported ) ) );
			?>
			</em></p>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="wp_santana_demo_import" />
			<?php wp_nonce_field( 'wp_santana_demo_import' ); ?>
			<p><label><input type="checkbox" name="site_title" value="1" <?php checked( ! $imported ); ?> />
				<?php esc_html_e( 'Also set the site title to "Santana & Company Real Estate"', 'wp-santana' ); ?></label></p>
			<?php submit_button( $imported ? __( 'Run Demo Import Again', 'wp-santana' ) : __( 'Import Demo', 'wp-santana' ), 'primary large' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Handle the import button.
 */
function wp_santana_demo_handle() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You are not allowed to do this.', 'wp-santana' ), 403 );
	}
	check_admin_referer( 'wp_santana_demo_import' );

	$log = wp_santana_run_demo_import(
		array( 'site_title' => ! empty( $_POST['site_title'] ) )
	);
	set_transient( 'wp_santana_demo_log', $log, 5 * MINUTE_IN_SECONDS );

	wp_safe_redirect( admin_url( 'themes.php?page=wp-santana-demo' ) );
	exit;
}
add_action( 'admin_post_wp_santana_demo_import', 'wp_santana_demo_handle' );

/**
 * Nudge admins to run the import until they have.
 */
function wp_santana_demo_notice() {
	if ( get_option( WP_SANTANA_DEMO_OPTION ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes' ), true ) ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p><strong>%1$s</strong> %2$s <a class="button button-primary" style="margin-left:8px" href="%3$s">%4$s</a></p></div>',
		esc_html__( 'WP Santana is active.', 'wp-santana' ),
		esc_html__( 'Import the demo pages, logo and journal posts in one click.', 'wp-santana' ),
		esc_url( admin_url( 'themes.php?page=wp-santana-demo' ) ),
		esc_html__( 'Open Demo Import', 'wp-santana' )
	);
}
add_action( 'admin_notices', 'wp_santana_demo_notice' );
