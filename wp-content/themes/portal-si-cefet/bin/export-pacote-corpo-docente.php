<?php
/**
 * Exporta docs/pacote-corpo-docente/ (CSV + fotos + LEIA-ME) a partir do WordPress.
 *
 * docker compose --profile wpcli run --rm wpcli \
 *   wp eval-file wp-content/themes/portal-si-cefet/bin/export-pacote-corpo-docente.php
 */

if ( ! defined( 'ABSPATH' ) || ! class_exists( 'WP_CLI' ) ) {
	exit( 1 );
}

// Bind mount do tema: grava em data/pacote-corpo-docente (copiar para docs/ no host se quiser).
$theme_dir = get_template_directory();
$out       = trailingslashit( $theme_dir ) . 'data/pacote-corpo-docente';
$fotos_dir = trailingslashit( $out ) . 'fotos';
if ( ! wp_mkdir_p( $fotos_dir ) ) {
	WP_CLI::error( 'Não foi possível criar ' . $out );
}

$pack = portal_si_professor_collect_pacote_rows();
$csv  = portal_si_professor_rows_to_csv_string( $pack['rows'] );
file_put_contents( trailingslashit( $out ) . 'professores.csv', "\xEF\xBB\xBF" . $csv ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
file_put_contents( trailingslashit( $out ) . 'LEIA-ME.txt', portal_si_professor_pacote_readme_text() ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents

$copied = 0;
foreach ( $pack['files'] as $filename => $abs ) {
	$dest = trailingslashit( $fotos_dir ) . $filename;
	if ( copy( $abs, $dest ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_copy
		++$copied;
	} else {
		WP_CLI::warning( 'Falha ao copiar ' . $filename );
	}
}

$modelo = trailingslashit( $theme_dir ) . 'data/modelo-professores.csv';
file_put_contents( $modelo, "\xEF\xBB\xBF" . $csv ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents

WP_CLI::success(
	sprintf(
		'Pacote em %s — %d professores, %d fotos. (Copie a pasta para docs/pacote-corpo-docente no host.)',
		$out,
		count( $pack['rows'] ),
		$copied
	)
);
