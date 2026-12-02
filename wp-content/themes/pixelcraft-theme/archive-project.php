<?php
/**
 * Archive template for the "project" post type.
 *
 * @package Pixelcraft
 */

get_header();

$types = get_terms(
	array(
		'taxonomy'   => 'project-type',
		'hide_empty' => true,
	)
);
?>

<div class="container archive-projects">
	<?php pixelcraft_breadcrumbs(); ?>

	<header class="archive-header">
		<h1 class="archive-title"><?php esc_html_e( 'Our Projects', 'pixelcraft' ); ?></h1>
		<p class="archive-description">
			<?php esc_html_e( 'A selection of websites, apps and online stores we have built for our clients.', 'pixelcraft' ); ?>
		</p>
	</header>

	<?php if ( $types && ! is_wp_error( $types ) ) : ?>
		<nav class="project-filters" aria-label="<?php esc_attr_e( 'Filter projects by type', 'pixelcraft' ); ?>">
			<ul>
				<li>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>" <?php echo is_post_type_archive( 'project' ) ? 'aria-current="page"' : ''; ?>>
						<?php esc_html_e( 'All', 'pixelcraft' ); ?>
					</a>
				</li>
				<?php foreach ( $types as $type ) : ?>
                	<li>
                		<a
                			href="<?php echo esc_url( get_term_link( $type ) ); ?>"
                			<?php if ( is_tax( 'project-type', $type->slug ) ) : ?>
                				aria-current="page"
                			<?php endif; ?>
                		>
                			<?php echo esc_html( $type->name ); ?>
                		</a>
                	</li>
                <?php endforeach; ?>
			</ul>
		</nav>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="project-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/project-card' );
			endwhile;
			?>
		</div>

		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No projects found.', 'pixelcraft' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();