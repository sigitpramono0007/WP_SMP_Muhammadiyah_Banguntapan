<?php
$size = isset( $args['size'] ) ? $args['size'] : 'small';
?>
<article <?php post_class( array( 'overlay-card', 'overlay-card--' . $size ) ); ?>>
	<a class="overlay-card__link" href="<?php the_permalink(); ?>">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'featured' === $size ? 'large' : 'smp-card',
				array(
					'class' => 'overlay-card__image',
					'alt'   => '',
				)
			);
		} else {
			echo '<span class="overlay-card__image overlay-card__image--empty"></span>';
		}
		?>
		<div class="overlay-card__body">
			<h3 class="overlay-card__title"><?php the_title(); ?></h3>
			<time class="overlay-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time>
		</div>
	</a>
</article>
