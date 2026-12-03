<?php
/**
 * Single project template.
 *
 * @package Pixelcraft
 */

get_header();

while ( have_posts() ) :
	the_post();

	$id          = get_the_ID();
	$project_url = get_post_meta( $id, 'project_url', true );
	$repo_url    = get_post_meta( $id, 'repo_url', true );
	$client      = get_post_meta( $id, 'client_name', true );
	$features    = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $id, 'project_features', true ) ) ) );
	$tech        = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $id, 'project_tech', true ) ) ) );
	$terms       = get_the_terms( $id, 'project-type' );
	?>

	<article id="post-<?php the_ID(); ?>" <?php post_class( 'container single-project' ); ?>>
		<?php pixelcraft_breadcrumbs(); ?>

		<header class="single-project__header">
			<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
				<p class="project-card__type">
					<?php
					$links = array();
					foreach ( $terms as $term ) {
						$links[] = '<a href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a>';
					}
					echo wp_kses_post( implode( ', ', $links ) );
					?>
				</p>
			<?php endif; ?>
			<h1 class="single-project__title"><?php the_title(); ?></h1>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="single-project__image">
                <?php
                the_post_thumbnail(
                	'pixelcraft-card-lg',
                	array(
                		'loading'       => 'eager',
                		'fetchpriority' => 'high',
                		'sizes'         => '(min-width: 1200px) 1136px, 100vw',
                	)
                );
?>			</div>
		<?php endif; ?>

		<div class="single-project__layout">
			<div class="single-project__content">
				<h2><?php esc_html_e( 'About the project', 'pixelcraft' ); ?></h2>
				<?php the_content(); ?>

				<?php if ( $features ) : ?>
					<h2><?php esc_html_e( 'Key features', 'pixelcraft' ); ?></h2>
					<ul>
						<?php foreach ( $features as $feature ) : ?>
							<li><?php echo esc_html( $feature ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<aside class="single-project__meta" aria-label="<?php esc_attr_e( 'Project details', 'pixelcraft' ); ?>">
				<h2><?php esc_html_e( 'Project details', 'pixelcraft' ); ?></h2>
				<dl>
					<?php if ( $client ) : ?>
						<dt><?php esc_html_e( 'Client', 'pixelcraft' ); ?></dt>
						<dd><?php echo esc_html( $client ); ?></dd>
					<?php endif; ?>

					<?php if ( $tech ) : ?>
						<dt><?php esc_html_e( 'Tech stack', 'pixelcraft' ); ?></dt>
						<dd>
							<ul class="tech-list">
								<?php foreach ( $tech as $item ) : ?>
									<li><?php echo esc_html( $item ); ?></li>
								<?php endforeach; ?>
							</ul>
						</dd>
					<?php endif; ?>
				</dl>

				<?php if ( $project_url ) : ?>
					<a class="btn" href="<?php echo esc_url( $project_url ); ?>" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'Visit live site', 'pixelcraft' ); ?>
						<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'pixelcraft' ); ?></span>
					</a>
				<?php endif; ?>

				<?php if ( $repo_url ) : ?>
					<a class="btn btn--outline" href="<?php echo esc_url( $repo_url ); ?>" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'View repository', 'pixelcraft' ); ?>
						<span class="screen-reader-text"><?php esc_html_e( '(opens in a new tab)', 'pixelcraft' ); ?></span>
					</a>
				<?php endif; ?>
			</aside>
		</div>

		<nav class="single-project__nav" aria-label="<?php esc_attr_e( 'More projects', 'pixelcraft' ); ?>">
			<?php
			previous_post_link( '<span class="nav-prev">%link</span>', '&larr; %title' );
			next_post_link( '<span class="nav-next">%link</span>', '%title &rarr;' );
			?>
		</nav>
	</article>

<?php endwhile; ?>

<?php
get_footer();