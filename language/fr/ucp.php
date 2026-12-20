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
	'UCP_RESOLVED_TOPICS_LABEL'			=> 'Sujets résolus',
	'UCP_RESOLVED_TOPICS_SEARCH_LINK'	=> 'Rechercher les sujets résolus',
] );
