<?php
/**
 * Listo
 *
 * @link https://contactform7.com/listo/
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_filter( 'wpcf7_form_tag_data_option', 'wpcf7_listo', 10, 3 );

function wpcf7_listo( $data, $options, $args ) {
	$args = wp_parse_args( $args, array() );

	if ( $contact_form = wpcf7_get_current_contact_form() ) {
		$args['locale'] = $contact_form->locale();
	}

	foreach ( (array) $options as $option ) {
		$option = explode( '.', $option );
		$type = $option[0];

		if ( '' === $type ) {
			continue;
		}

		if ( isset( $option[1] ) ) {
			$args['group'] = $option[1];
		} else {
			unset( $args['group'] );
		}

		$ability = wp_get_ability(
			sprintf(
				'listo/get-%s',
				str_replace( '_', '-', $type )
			)
		);

		if ( $ability ) {
			$list = $ability->execute( $args );

			if ( ! is_wp_error( $list ) ) {
				$data = array_merge( (array) $data, $list );
			}
		} elseif ( function_exists( 'listo' ) ) {
			$list = listo( $type, $args );

			if ( $list ) {
				$data = array_merge( (array) $data, $list );
			}
		}
	}

	return $data;
}
