<?php
/**
 * Homepage section: Landscaping expertise.
 *
 * @package Sagefield
 */

get_template_part(
	'template-parts/sections/expertise',
	null,
	array_merge( (array) ( $args ?? array() ), array( 'key' => 'landscaping', 'page' => 'landscaping-services', 'art' => 'garden', 'reverse' => false, 'sand' => false ) )
);
