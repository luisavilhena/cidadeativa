<?php
/**
 * Card de programa (c-program-card): foto (campo "Imagem do card" ou a
 * imagem destacada), nome (última palavra em negrito), cata-vento e frase. Borda e cata-vento na cor do programa
 * (qualquer cor, via --program-main).
 *
 * @package cidade-ativa-3
 */

$post_id = get_the_ID();
?>
<a class="c-program-card has-program" style="<?php echo esc_attr( ca3_program_color_style( $post_id ) ); ?>" href="<?php the_permalink(); ?>">
	<span class="c-program-card__media">
		<?php
		$card_image = (int) ca3_program_field( $post_id, 'card_image' );
		$image_attr = array( 'class' => 'c-program-card__image', 'alt' => '' );
		if ( $card_image ) {
			echo wp_get_attachment_image( $card_image, 'medium_large', false, $image_attr );
		} else {
			the_post_thumbnail( 'medium_large', $image_attr );
		}
		?>
	</span>
	<span class="c-program-card__body">
		<span class="c-program-card__head">
			<span class="c-program-card__title"><?php echo ca3_program_title_html( get_the_title(), $post_id ); ?></span>
			<?php echo ca3_icon( 'pinwheel', 'c-program-card__icon' ); ?>
		</span>
		<span class="c-program-card__text"><?php echo esc_html( ca3_program_subtitle( $post_id ) ); ?></span>
	</span>
</a>
