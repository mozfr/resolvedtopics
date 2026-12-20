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
	'RESOLVED_TOPICS_API_CONFIRM_RESOLVE'	=> 'Voulez-vous vraiment modifier la résolution du sujet ?',
	'RESOLVED_TOPICS_API_ACTION_SUCCESS'	=> 'La résolution du sujet a été mise à jour avec succès.',
	'RESOLVED_TOPICS_API_ACTION_ERROR'		=> 'Un problème est survenu lors de la mise à jour des données de résolution du sujet.',

	// LOGS
	'RESOLVED_TOPICS_ERROR_CSRF_FAILURE'		=> '<strong>Extension Resolved Topics</strong> :<br />» L’utilisateur a soumis un jeton de formulaire invalide.',
	'RESOLVED_TOPICS_ERROR_INVALID_METHOD'		=> '<strong>Extension Resolved Topics</strong> :<br />» L’utilisateur a accédé à l’API via une méthode invalide.',
	'RESOLVED_TOPICS_ERROR_RESOLVE_FAILURE'		=> '<strong>Extension Resolved Topics</strong> :<br />» La base de données n’a pas pu être mise à jour avec les données de résolution.',
	'RESOLVED_TOPICS_ERROR_FUNC_INVALID_TOPIC'	=> '<strong>Extension Resolved Topics</strong> :<br />» Le sujet est introuvable dans la base de données.',
	'RESOLVED_TOPICS_ERROR_FUNC_NO_PERMISSION'	=> '<strong>Extension Resolved Topics</strong> :<br />» L’utilisateur n’a pas la permission de résoudre un sujet.',
	'RESOLVED_TOPICS_ERROR_FUNC_POST_HIDDEN'	=> '<strong>Extension Resolved Topics</strong> :<br />» Le message n’est pas public et ne peut pas résoudre le sujet.',
	'RESOLVED_TOPICS_ERROR_FUNC_QUERY_FAILED'	=> '<strong>Extension Resolved Topics</strong> :<br />» La requête n’a affecté aucune ligne de la base de données.',
	'RESOLVED_TOPICS_ERROR_FUNC_FIRST_POST'		=> '<strong>Extension Resolved Topics</strong> :<br />» Le premier message ne peut pas être marqué comme résolution du sujet.',
	'RESOLVED_TOPICS_ERROR_TOPIC_RESOLVED'		=> '<strong>Extension Resolved Topics</strong> :<br />» Sujet marqué comme résolu.',
	'RESOLVED_TOPICS_ERROR_TOPIC_UNRESOLVED'	=> '<strong>Extension Resolved Topics</strong> :<br />» Sujet marqué comme non résolu.',
] );
