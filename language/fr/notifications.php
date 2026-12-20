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
	'RESOLVED_TOPIC_NOTIFICATION_RESOLVED_TITLE'		=> '<strong>%s</strong> a marqué votre message comme résolution.',
	'RESOLVED_TOPIC_NOTIFICATION_RESOLVED_REASON'		=> 'Quelqu’un a marqué votre message comme résolution d’un sujet',

	// UCP
	'RESOLVED_TOPIC_NOTIFICATION_RESOLVED_SAMPLE'		=> 'Quelqu’un marque votre message comme résolution d’un sujet',
] );
