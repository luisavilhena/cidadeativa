<?php
/**
 * Tipos de conteúdo: Iniciativa (ca-iniciativa).
 * Mesmas chaves e URLs do tema antigo, para manter o conteúdo existente.
 *
 * @package cidade-ativa-3
 */

function ca3_register_iniciativa_post_types() {
	register_post_type(
		'ca-iniciativa',
		array(
			// No admin o nome é "Programa"; a chave e a URL continuam "iniciativa".
			'label'         => __( 'Programa', 'cidade-ativa-3' ),
			'labels'        => array(
				'name'               => __( 'Programas', 'cidade-ativa-3' ),
				'singular_name'      => __( 'Programa', 'cidade-ativa-3' ),
				'menu_name'          => __( 'Programas', 'cidade-ativa-3' ),
				'all_items'          => __( 'Todos os programas', 'cidade-ativa-3' ),
				'add_new'            => __( 'Adicionar programa', 'cidade-ativa-3' ),
				'add_new_item'       => __( 'Adicionar programa', 'cidade-ativa-3' ),
				'edit_item'          => __( 'Editar programa', 'cidade-ativa-3' ),
				'new_item'           => __( 'Novo programa', 'cidade-ativa-3' ),
				'view_item'          => __( 'Ver programa', 'cidade-ativa-3' ),
				'search_items'       => __( 'Pesquisar programas', 'cidade-ativa-3' ),
				'not_found'          => __( 'Nenhum programa encontrado.', 'cidade-ativa-3' ),
				'not_found_in_trash' => __( 'Nenhum programa na lixeira.', 'cidade-ativa-3' ),
				'parent_item_colon'  => __( 'Programa ascendente:', 'cidade-ativa-3' ),
			),
			'description'   => __( 'Programas da Cidade Ativa', 'cidade-ativa-3' ),
			'menu_icon'     => 'dashicons-megaphone',
			'supports'      => array( 'title', 'editor', 'revisions', 'page-attributes', 'excerpt', 'thumbnail' ),
			'public'        => true,
			'show_in_menu'  => 'cidade-ativa-iniciativas',
			'show_in_rest'  => true,
			'hierarchical'  => true,
			'has_archive'   => false,
			'capability_type' => 'page',
			'rewrite'       => array( 'slug' => 'iniciativa' ),
		)
	);
}
add_action( 'init', 'ca3_register_iniciativa_post_types', 0 );
