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
	'RESOLVE_TOPIC'		=> 'Marquer le sujet comme résolu',
	'UNRESOLVE_TOPIC'	=> 'Marquer le sujet comme non résolu',

	'RESOLVED_TOPIC_MESSAGE'	=> 'Ce sujet a été résolu.',
	'RESOLVED_POST_MESSAGE'		=> '%s a défini ce message comme résolution du sujet.',
] );
