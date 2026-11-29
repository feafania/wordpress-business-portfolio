<?php
/**
 * Taxonomy archive for "project-type".
 *
 * @package Pixelcraft
 */

get_header();

$current = get_queried_object();
$types   = get_terms(
	array(
		'taxonomy'   => 'project-type',
		'hide_empty' => true,
	)
);
?>

<div class="container archive-projects">
	<?php pixelcraft_breadcrumbs(); ?>

	<header class="archive-header">
		<h1 class="archive-title">
			<?php
			/* translators: %s: project type name */
			printf( esc_html__( 'Projects: %s', 'pixelcraft' ), esc_html( $current->name ) );
			?>
		</h1>
		<?php if ( $current->description ) : ?>
			<p class="archive-description"><?php echo esc_html( $current->description ); ?></p>
		<?php endif; ?>
	</header>

	<nav class="project-filters" aria-label="<?php esc_attr_e( 'Filter projects by type', 'pixelcraft' ); ?>">
		<ul>
			<li>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>">
					<?php esc_html_e( 'All', 'pixelcraft' ); ?>
				</a>
			</li>
			<?php foreach ( $types as $type ) : ?>
				<li>
					<a href="<?php echo esc_url( get_term_link( $type ) ); ?>" <?php echo ( $type->term_id === $current->term_id ) ? 'aria-current="page"' : ''; ?>>
						<?php echo esc_html( $type->name ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>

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