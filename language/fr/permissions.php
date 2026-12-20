<?php

/**
 * @package Resolved Topics
 * @copyright (c) 2026 Daniel James
 * @license https://opensource.org/license/gpl-2-0
 */

if ( ! defined( 'IN_PHPBB' ) ) {

	exit;

}

if ( empty( $lang ) || ! is_array( $lang ) ) {

	$lang = [];

}

$lang = array_merge( $lang, [
	'ACL_F_RESOLVE_OWN_TOPICS'	=> 'Peut résoudre ses propres sujets',
	'ACL_M_RESOLVE_ALL_TOPICS'	=> 'Peut résoudre n’importe quel sujet',
] );
