<?php
/**
 * Project card used in archives and on the home page.
 *
 * @package Pixelcraft
 */

$terms = get_the_terms( get_the_ID(), 'project-type' );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'project-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="project-card__image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php
			the_post_thumbnail(
				'pixelcraft-card',
				array(
					'loading'  => 'lazy',
					'sizes'    => '(min-width: 1024px) 380px, (min-width: 640px) 50vw, 100vw',
				)
			);
			?>
		</a>
	<?php endif; ?>

	<div class="project-card__body">
		<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
			<p class="project-card__type"><?php echo esc_html( $terms[0]->name ); ?></p>
		<?php endif; ?>

		<h2 class="project-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<p class="project-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
	</div>
</article>