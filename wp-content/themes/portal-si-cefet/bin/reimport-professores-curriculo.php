<?php
/**
 * Reimporta data/modelo-professores.csv (corrige currículos verificados).
 *
 * docker compose --profile wpcli run --rm wpcli \
 *   wp eval-file wp-content/themes/portal-si-cefet/bin/reimport-professores-curriculo.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$csv = trailingslashit( get_template_directory() ) . 'data/modelo-professores.csv';
if ( ! is_readable( $csv ) ) {
	WP_CLI::error( 'CSV não encontrado: ' . $csv );
}

if ( ! function_exists( 'portal_si_professor_import_csv_file' ) ) {
	WP_CLI::error( 'Função de importação indisponível (tema ativo?).' );
}

$report = portal_si_professor_import_csv_file( $csv );
WP_CLI::log( isset( $report['message'] ) ? $report['message'] : wp_json_encode( $report ) );
if ( ! empty( $report['errors'] ) ) {
	foreach ( $report['errors'] as $err ) {
		WP_CLI::warning( $err );
	}
}

// Amostra de verificação.
$sample = array( 'Cristiano Fuschilo', 'Cintia Machado de Oliveira', 'Vladimir Marques Erthal', 'Diego Cardoso Borda Castro' );
foreach ( $sample as $nome ) {
	$id = portal_si_professor_find_existing( '', $nome );
	if ( ! $id ) {
		WP_CLI::warning( "Não encontrado: {$nome}" );
		continue;
	}
	$url = (string) get_post_meta( $id, PORTAL_SI_PROFESSOR_LATTES_META, true );
	$bio = (string) get_post_meta( $id, PORTAL_SI_PROFESSOR_BIO_META, true );
	$bio_len = function_exists( 'mb_strlen' ) ? mb_strlen( $bio ) : strlen( $bio );
	WP_CLI::log( "{$nome} → {$url} | bio={$bio_len} chars" );
}
