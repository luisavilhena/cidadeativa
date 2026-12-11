<?php
/**
 * Programas = iniciativas de 1º nível (ca-iniciativa sem página-mãe).
 * As iniciativas filhas são as "Ações da Iniciativa".
 *
 * Página do programa (single-ca-iniciativa.php):
 *   capa colorida (cor do programa) + dados + foto
 *   produtos (+ downloads)
 *   ações (filhas) na largura do contêiner, em 2 colunas
 *   coluna de até 850px: citação, texto de abertura + texto do editor
 *   (c-post-content, com o grid de imagens)
 *   e o carrossel "Nossos programas"
 *
 * @package cidade-ativa-3
 */

/**
 * Lê um texto fixo das páginas de programa (Iniciativas → Textos da página do programa).
 */
function ca3_program_text( $name ) {
	return function_exists( 'carbon_get_theme_option' ) ? carbon_get_theme_option( 'ca3_program_' . $name ) : '';
}

/**
 * Lê um campo do programa.
 */
function ca3_program_field( $post_id, $name ) {
	return function_exists( 'carbon_get_post_meta' ) ? carbon_get_post_meta( $post_id, 'ca3_prog_' . $name ) : '';
}

/**
 * Programa (iniciativa de 1º nível) ao qual a iniciativa pertence.
 */
function ca3_program_root( $post_id ) {
	$ancestors = get_post_ancestors( $post_id );

	return $ancestors ? (int) end( $ancestors ) : (int) $post_id;
}

/**
 * Cores sugeridas na paleta do campo "Cor da página" (famílias de cor do
 * Figma). A pessoa pode escolher qualquer outra.
 */
function ca3_program_color_palette() {
	return array(
		'azul'     => '#c5c7e4',
		'amarelo'  => '#fdba15',
		'verde'    => '#58b947',
		'rosa'     => '#ef58a0',
		'laranja'  => '#f36c21',
		'vermelho' => '#ef4656',
	);
}

/**
 * Converte o valor salvo em cor hex. Aceita os nomes antigos (ex.: "azul"),
 * de quando o campo era uma lista de cores.
 */
function ca3_program_color_hex( $value ) {
	$palette = ca3_program_color_palette();

	if ( isset( $palette[ $value ] ) ) {
		return $palette[ $value ];
	}

	return sanitize_hex_color( $value ) ? strtolower( $value ) : '';
}

/**
 * Cor da iniciativa (hex): a própria ou, se vazia, a do programa.
 */
function ca3_program_color( $post_id ) {
	$color = ca3_program_color_hex( ca3_program_field( $post_id, 'color' ) );

	if ( ! $color ) {
		$root  = ca3_program_root( $post_id );
		$color = $root !== (int) $post_id ? ca3_program_color_hex( ca3_program_field( $root, 'color' ) ) : '';
	}

	return $color ? $color : ca3_program_color_palette()['azul'];
}

/**
 * Estilo com a cor do programa (--program-main), para usar junto com a
 * classe "has-program". Os tons de hover e pressionado saem dela no CSS
 * (layout.css).
 */
function ca3_program_color_style( $post_id ) {
	return '--program-main: ' . ca3_program_color( $post_id ) . ';';
}

/**
 * Converte uma vez os valores antigos do campo "Cor da página" (nomes como
 * "azul") para hex, para o seletor de cor do admin mostrá-los certo.
 */
function ca3_migrate_program_colors() {
	if ( get_option( 'ca3_prog_color_hex_migrated' ) ) {
		return;
	}

	global $wpdb;
	foreach ( ca3_program_color_palette() as $name => $hex ) {
		$wpdb->update( $wpdb->postmeta, array( 'meta_value' => $hex ), array( 'meta_key' => '_ca3_prog_color', 'meta_value' => $name ) );
	}

	update_option( 'ca3_prog_color_hex_migrated', 1 );
}
add_action( 'admin_init', 'ca3_migrate_program_colors' );

/**
 * Cores para o rótulo "Ação" e o ">" do caminho (contraste com a capa),
 * além do padrão vermelho (#ef4656). Valores antigos (ex.: "laranja")
 * voltam ao padrão.
 */
function ca3_program_accent_options() {
	return array(
		'branco' => __( 'Branco', 'cidade-ativa-3' ),
		'preto'  => __( 'Preto', 'cidade-ativa-3' ),
	);
}

/**
 * Cor do "Ação" e do ">": a escolhida na página ou, se vazia e a página usa a
 * cor do programa, a escolhida no programa. Vazio = padrão (vermelho, no CSS).
 */
function ca3_program_accent( $post_id ) {
	$options = ca3_program_accent_options();
	$accent  = ca3_program_field( $post_id, 'accent' );

	if ( ! isset( $options[ $accent ] ) && ! ca3_program_field( $post_id, 'color' ) ) {
		$root   = ca3_program_root( $post_id );
		$accent = $root !== (int) $post_id ? ca3_program_field( $root, 'accent' ) : '';
	}

	return isset( $options[ $accent ] ) ? $accent : '';
}

/**
 * Título com a parte final em negrito (Figma: "Olhe o **Degrau**").
 * A parte em negrito vem do campo "Parte do nome em negrito" ou, se vazio,
 * é a última palavra.
 */
function ca3_program_title_html( $title, $post_id = null ) {
	$title    = trim( $title );
	$emphasis = $post_id ? trim( (string) ca3_program_field( $post_id, 'title_bold' ) ) : '';

	if ( '' !== $emphasis && strlen( $emphasis ) < strlen( $title ) && substr( $title, -strlen( $emphasis ) ) === $emphasis ) {
		return esc_html( rtrim( substr( $title, 0, -strlen( $emphasis ) ) ) ) . ' <strong>' . esc_html( $emphasis ) . '</strong>';
	}

	$space = strrpos( $title, ' ' );

	if ( false === $space ) {
		return '<strong>' . esc_html( $title ) . '</strong>';
	}

	return esc_html( substr( $title, 0, $space ) ) . ' <strong>' . esc_html( substr( $title, $space + 1 ) ) . '</strong>';
}

/**
 * Frase do card (subtítulo); se vazia, o resumo do post.
 */
function ca3_program_subtitle( $post_id ) {
	$subtitle = ca3_program_field( $post_id, 'subtitle' );

	return $subtitle ? $subtitle : get_the_excerpt( $post_id );
}

/**
 * Dados da capa: os campos fixos (com rótulo de "Textos da página do
 * programa") seguidos de "Outros dados". Os vazios não aparecem.
 *
 * @return array Linhas com item e conteudo.
 */
function ca3_program_cover_data( $post_id ) {
	$rows = array();

	foreach ( array( 'year', 'status', 'actions_done', 'people_impacted', 'people_engaged', 'reach' ) as $name ) {
		$value = trim( (string) ca3_program_field( $post_id, $name ) );
		if ( '' !== $value ) {
			$rows[] = array(
				'name'     => $name,
				'item'     => ca3_program_text( 'label_' . $name ),
				'conteudo' => $value,
			);
		}
	}

	return array_merge( $rows, ca3_program_rows( $post_id, 'data', 'conteudo' ) );
}

/**
 * Linhas não vazias de um campo complexo.
 */
function ca3_program_rows( $post_id, $name, $required ) {
	return array_values(
		array_filter(
			(array) ca3_program_field( $post_id, $name ),
			function ( $row ) use ( $required ) {
				return isset( $row[ $required ] ) && '' !== trim( $row[ $required ] );
			}
		)
	);
}

/**
 * Downloads da iniciativa (campo do tema antigo, ca_iniciativa_downloads).
 */
function ca3_program_downloads( $post_id ) {
	if ( ! function_exists( 'carbon_get_post_meta' ) ) {
		return array();
	}

	return array_values(
		array_filter(
			(array) carbon_get_post_meta( $post_id, 'ca_iniciativa_downloads' ),
			function ( $row ) {
				return ! empty( $row['file'] );
			}
		)
	);
}

/**
 * Ações da iniciativa: as iniciativas filhas publicadas.
 * Primeiro as escolhidas em "Ordem das Ações da Iniciativa", na ordem arrastada;
 * depois as demais, pelo campo "Ordem" (atributos da página) e data.
 */
function ca3_program_actions( $post_id ) {
	$actions = get_posts(
		array(
			'post_type'   => 'ca-iniciativa',
			'post_parent' => $post_id,
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);

	$chosen = function_exists( 'carbon_get_post_meta' ) ? (array) carbon_get_post_meta( $post_id, 'ca3_prog_actions_order' ) : array();
	$order  = array_flip( array_map( 'intval', wp_list_pluck( $chosen, 'id' ) ) );

	if ( ! $order ) {
		return $actions;
	}

	$first = array();
	$rest  = array();

	foreach ( $actions as $action ) {
		if ( isset( $order[ $action->ID ] ) ) {
			$first[ $order[ $action->ID ] ] = $action;
		} else {
			$rest[] = $action;
		}
	}

	ksort( $first );

	return array_merge( array_values( $first ), $rest );
}

/**
 * Campo "Ordem das Ações da Iniciativa": só lista as iniciativas filhas da página em edição.
 */
function ca3_program_actions_order_options( $args ) {
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	// Busca/paginação do campo via REST: o ID da página vem do referer (post.php?post=ID).
	if ( ! $post_id ) {
		$referer = wp_get_referer();
		if ( $referer ) {
			parse_str( (string) wp_parse_url( $referer, PHP_URL_QUERY ), $query );
			$post_id = isset( $query['post'] ) ? absint( $query['post'] ) : 0;
		}
	}

	$args['post_parent'] = $post_id ? $post_id : -1; // Página nova: ainda sem filhas.

	return $args;
}
add_filter( 'carbon_fields_association_field_options_ca3_prog_actions_order_post_ca-iniciativa', 'ca3_program_actions_order_options' );

/**
 * Programas do carrossel "Nossos programas": os marcados para aparecer,
 * na ordem do campo "Ordem" (atributos da página).
 */
function ca3_programs_for_carousel() {
	return get_posts(
		array(
			'post_type'   => 'ca-iniciativa',
			'post_parent' => 0,
			'post_status' => 'publish',
			'numberposts' => -1,
			'meta_key'    => '_ca3_prog_in_carousel',
			'meta_value'  => 'yes',
			'orderby'     => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
		)
	);
}
