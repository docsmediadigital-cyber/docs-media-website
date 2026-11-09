<?php
/**
 * Homepage section: Contracting expertise.
 *
 * @package Sagefield
 */

get_template_part(
	'template-parts/sections/expertise',
	null,
	array_merge( (array) ( $args ?? array() ), array( 'key' => 'contracting', 'page' => 'contracting-services', 'art' => 'patio', 'reverse' => true, 'sand' => true ) )
);
