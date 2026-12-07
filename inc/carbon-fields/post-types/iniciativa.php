<?php
/**
 * Campos das Iniciativas.
 * Os nomes dos campos são os mesmos do tema antigo, para manter os dados salvos.
 *
 * @package cidade-ativa-3
 */

use Carbon_Fields\Container;
use Carbon_Fields\Field;

Container::make( 'post_meta', __( 'Downloads', 'cidade-ativa-3' ) )
	->where( 'post_type', '=', 'ca-iniciativa' )
	->add_fields(
		array(
			Field::make( 'complex', 'ca_iniciativa_downloads', __( 'Arquivos', 'cidade-ativa-3' ) )
				->add_fields(
					array(
						Field::make( 'text', 'name', __( 'Nome do arquivo', 'cidade-ativa-3' ) ),
						Field::make( 'image', 'thumbnail', __( 'Thumbnail', 'cidade-ativa-3' ) )->set_value_type( 'url' ),
						Field::make( 'file', 'file', __( 'Arquivo', 'cidade-ativa-3' ) )->set_value_type( 'url' ),
					)
				),
		)
	);
