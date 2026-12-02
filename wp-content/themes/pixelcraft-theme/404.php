<?php
/**
 * 404 template.
 *
 * @package Pixelcraft
 */

get_header();
?>

<div class="container" style="padding-block: 4rem;">
	<h1><?php esc_html_e( 'Page not found', 'pixelcraft' ); ?></h1>
	<p><?php esc_html_e( 'Sorry, we could not find that page. Try the main menu or go back to the home page.', 'pixelcraft' ); ?></p>
	<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'pixelcraft' ); ?></a>
</div>

<?php
get_footer();