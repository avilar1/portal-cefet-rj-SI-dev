<?php
/**
 * Anexa JPGs já baixados em bin/tmp-fotos/ como imagem destacada.
 *
 * docker compose --profile wpcli run --rm wpcli \
 *   wp eval-file wp-content/themes/portal-si-cefet/bin/attach-professores-fotos-locais.php
 */

if ( ! defined( 'ABSPATH' ) || ! class_exists( 'WP_CLI' ) ) {
	exit( 1 );
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

$dir = trailingslashit( get_template_directory() ) . 'bin/tmp-fotos';
$map = array(
	'Carlos Eduardo Pantoja'     => '4343654212657424.jpg',
	'Cintia Machado de Oliveira' => '2849860142281126.jpg',
	'Cristiano Fuschilo'         => '1214558945534442.jpg',
	'Musbah Koleilat Camara'     => '1742501163247357.jpg',
	'Sildenir Alves Ribeiro'     => '1300978002176747.jpg',
);

foreach ( $map as $nome => $file ) {
	$path = trailingslashit( $dir ) . $file;
	if ( ! is_readable( $path ) || filesize( $path ) < 800 ) {
		WP_CLI::warning( "Arquivo inválido: {$file}" );
		continue;
	}
	$post_id = portal_si_professor_find_existing( '', $nome );
	if ( ! $post_id ) {
		WP_CLI::warning( "Professor não encontrado: {$nome}" );
		continue;
	}

	$tmp = wp_tempnam( $file );
	copy( $path, $tmp ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_copy
	$named = $tmp . '.jpg';
	rename( $tmp, $named ); // phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename

	$att_id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $named,
		),
		$post_id,
		'Foto — ' . $nome
	);
	if ( is_wp_error( $att_id ) ) {
		WP_CLI::warning( "{$nome}: " . $att_id->get_error_message() );
		continue;
	}
	set_post_thumbnail( $post_id, (int) $att_id );
	update_post_meta( (int) $att_id, '_portal_si_source', 'integra-lattesFoto' );
	WP_CLI::log( "OK {$nome} → att #{$att_id}" );
}

WP_CLI::success( 'Anexos locais concluídos.' );
