<?php
/**
 * Lista professores e se têm imagem destacada.
 *
 * docker compose --profile wpcli run --rm wpcli \
 *   wp eval-file wp-content/themes/portal-si-cefet/bin/list-professores-fotos.php
 */

if ( ! defined( 'ABSPATH' ) || ! class_exists( 'WP_CLI' ) ) {
	exit( 1 );
}

$q = new WP_Query(
	array(
		'post_type'      => PORTAL_SI_PROFESSOR_POST_TYPE,
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	)
);

$with    = 0;
$without = 0;
foreach ( $q->posts as $post ) {
	$thumb = (int) get_post_thumbnail_id( $post->ID );
	if ( $thumb ) {
		$url = wp_get_attachment_image_url( $thumb, 'medium' );
		WP_CLI::log( sprintf( 'FOTO  %s (#%d att #%d)', $post->post_title, $post->ID, $thumb ) );
		++$with;
	} else {
		WP_CLI::log( sprintf( 'INIC  %s (#%d)', $post->post_title, $post->ID ) );
		++$without;
	}
}

WP_CLI::success( sprintf( '%d com foto, %d com iniciais.', $with, $without ) );
