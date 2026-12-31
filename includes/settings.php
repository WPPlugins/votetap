<?php
/**
 * Site defaults and validation.
 *
 * @package VoteTap
 */

namespace VoteTap;

defined( 'ABSPATH' ) || exit;

function defaults() {
	$scope = array( 'on' => false, 'style' => 'inherit', 'align' => 'left', 'pos' => 'after' );
	return array(
		'style'  => 'A',
		'size'   => 'mid',
		'motion' => true,
		'totals' => 'always',
		'access' => 'everyone',
		'change' => true,
		'undo'   => true,
		'deleteOnUninstall' => false,
		'texts'  => array( 'positive' => '', 'negative' => '', 'question' => '' ),
		'scopes' => array(
			'post'    => array_merge( $scope, array( 'on' => true ) ),
			'page'    => $scope,
			'comment' => $scope,
		),
	);
}

function validate( $input ) {
	$out = defaults();
	if ( ! is_array( $input ) ) {
		return $out;
	}
	$styles = array( 'A', 'B', 'C', 'D', 'E', 'F' );
	$fields = array(
		'style'  => $styles,
		'size'   => array( 'small', 'mid', 'large' ),
		'totals' => array( 'always', 'after', 'never' ),
		'access' => array( 'everyone', 'members' ),
	);
	foreach ( $fields as $key => $allowed ) {
		if ( isset( $input[ $key ] ) && in_array( $input[ $key ], $allowed, true ) ) {
			$out[ $key ] = $input[ $key ];
		}
	}
	foreach ( array( 'change', 'undo', 'motion', 'deleteOnUninstall' ) as $key ) {
		if ( isset( $input[ $key ] ) && is_bool( $input[ $key ] ) ) {
			$out[ $key ] = $input[ $key ];
		}
	}
	foreach ( array_keys( $out['texts'] ) as $key ) {
		$value = $input['texts'][ $key ] ?? '';
		if ( is_string( $value ) ) {
			$out['texts'][ $key ] = wp_html_excerpt( sanitize_text_field( $value ), 'question' === $key ? 68 : 22, '' );
		}
	}
	foreach ( $out['scopes'] as $name => $default ) {
		$choices = array(
			'on'    => array( true, false ),
			'style' => array_merge( $styles, array( 'inherit' ) ),
			'align' => array( 'left', 'center', 'right' ),
			'pos'   => array( 'before', 'after' ),
		);
		foreach ( $choices as $key => $values ) {
			$value = $input['scopes'][ $name ][ $key ] ?? null;
			if ( in_array( $value, $values, true ) ) {
				$out['scopes'][ $name ][ $key ] = $value;
			}
		}
	}
	return $out;
}

function settings() {
	return validate( get_option( 'votetap_settings', array() ) );
}

function button_style( $config, $kind ) {
	$choice = $config['scopes'][ $kind ]['style'];
	return 'inherit' === $choice ? $config['style'] : $choice;
}

function shared_assets() {
	$url = plugin_dir_url( FILE ) . 'assets/';
	wp_enqueue_style( 'votetap-votes', $url . 'votes.css', array(), VERSION );
	wp_enqueue_script( 'votetap-ui', $url . 'ui.js', array(), VERSION, true );
	$strings = require __DIR__ . '/public-strings.php';
	wp_localize_script( 'votetap-ui', 'VoteTapWords', $strings );
}
