<?php
/**
 * Importação de professores por planilha CSV (RF12 / RN12).
 *
 * Modelo oficial: data/modelo-professores.csv (também em docs/).
 * A coordenação adapta a planilha a esse cabeçalho; o admin importa em Professores → Importar planilha.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Caminho do CSV modelo no tema.
 *
 * @return string
 */
function portal_si_professor_modelo_csv_path() {
	return get_template_directory() . '/data/modelo-professores.csv';
}

/**
 * Cabeçalhos canônicos do modelo (ordem estável).
 *
 * @return string[]
 */
function portal_si_professor_csv_headers() {
	return array(
		'nome',
		'titulacao',
		'regime',
		'curriculo',
		'grupo',
		'email',
		'formacao',
		'areas',
		'linhas_pesquisa',
		'biografia',
		'resumo',
		'foto_arquivo',
		'foto_url',
		'ordem',
		'status',
	);
}

/**
 * Aliases aceitos → chave canônica.
 *
 * Compatível com o layout Profs-v2 da coordenação e com colunas legadas (lattes, etc.).
 *
 * @return array<string, string>
 */
function portal_si_professor_csv_aliases() {
	return array(
		'nome'                      => 'nome',
		'name'                      => 'nome',
		'professor'                 => 'nome',
		'professor_da_coordenacao'  => 'nome',
		'professor_colaboradores'   => 'nome',
		'professores'               => 'nome',
		'titulacao'                => 'titulacao',
		'title'                    => 'titulacao',
		'regime'                   => 'regime',
		'curriculo'                => 'curriculo',
		'curriculo_lattes'         => 'curriculo',
		'lattes'                   => 'curriculo',
		'integra'                  => 'curriculo',
		'grupo'                    => 'grupo',
		'tipo'                     => 'grupo',
		'email'                    => 'email',
		'e_mail'                   => 'email',
		'email_institucional'      => 'email',
		'formacao'                 => 'formacao',
		'formacao_academica'       => 'formacao',
		'areas'                    => 'areas',
		'areas_atuacao'            => 'areas',
		'linhas_pesquisa'          => 'linhas_pesquisa',
		'linhas_de_pesquisa'       => 'linhas_pesquisa',
		'biografia'                => 'biografia',
		'bio'                      => 'biografia',
		'resumo'                   => 'resumo',
		'excerpt'                  => 'resumo',
		'foto_arquivo'             => 'foto_arquivo',
		'arquivo_foto'             => 'foto_arquivo',
		'foto'                     => 'foto_arquivo',
		'imagem'                   => 'foto_arquivo',
		'photo_file'               => 'foto_arquivo',
		'foto_url'                 => 'foto_url',
		'photo'                    => 'foto_url',
		'photo_url'                => 'foto_url',
		'ordem'                    => 'ordem',
		'order'                    => 'ordem',
		'menu_order'               => 'ordem',
		'n'                        => 'ordem',
		'no'                       => 'ordem',
		'status'                   => 'status',
		'estado'                   => 'status',
	);
}

/**
 * Submenu Professores → Importar planilha.
 */
function portal_si_professor_import_menu() {
	add_submenu_page(
		'edit.php?post_type=' . PORTAL_SI_PROFESSOR_POST_TYPE,
		__( 'Importar planilha', 'portal-si-cefet' ),
		__( 'Importar planilha', 'portal-si-cefet' ),
		'edit_posts',
		'portal-si-professor-import',
		'portal_si_professor_render_import_page'
	);
}
add_action( 'admin_menu', 'portal_si_professor_import_menu' );

/**
 * Download do CSV modelo.
 */
function portal_si_professor_handle_modelo_download() {
	if ( ! isset( $_GET['portal_si_professor_download_modelo'] ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'Sem permissão.', 'portal-si-cefet' ) );
	}
	check_admin_referer( 'portal_si_professor_download_modelo' );

	$path = portal_si_professor_modelo_csv_path();
	if ( ! is_readable( $path ) ) {
		wp_die( esc_html__( 'Modelo CSV não encontrado no tema.', 'portal-si-cefet' ) );
	}

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="modelo-professores.csv"' );
	// BOM para Excel abrir UTF-8 corretamente.
	echo "\xEF\xBB\xBF";
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- arquivo CSV binário/texto.
	echo file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	exit;
}
add_action( 'admin_init', 'portal_si_professor_handle_modelo_download' );

/**
 * Processa upload CSV ou ZIP (planilha + pasta fotos/).
 */
function portal_si_professor_handle_import_upload() {
	if ( ! isset( $_POST['portal_si_professor_import_submit'] ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'Sem permissão.', 'portal-si-cefet' ) );
	}
	check_admin_referer( 'portal_si_professor_import' );

	if ( empty( $_FILES['portal_si_professor_csv']['tmp_name'] ) ) {
		set_transient(
			portal_si_professor_import_notice_key(),
			array(
				'type'    => 'error',
				'message' => __( 'Selecione um arquivo CSV ou ZIP.', 'portal-si-cefet' ),
			),
			60
		);
		return;
	}

	$file = $_FILES['portal_si_professor_csv']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$name = isset( $file['name'] ) ? (string) $file['name'] : '';
	$tmp  = isset( $file['tmp_name'] ) ? (string) $file['tmp_name'] : '';

	if ( ! is_uploaded_file( $tmp ) ) {
		set_transient(
			portal_si_professor_import_notice_key(),
			array(
				'type'    => 'error',
				'message' => __( 'Falha no upload.', 'portal-si-cefet' ),
			),
			60
		);
		return;
	}

	$ext = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
	if ( 'zip' === $ext ) {
		$report = portal_si_professor_import_zip_file( $tmp );
	} elseif ( 'csv' === $ext ) {
		$report = portal_si_professor_import_csv_file( $tmp );
	} else {
		$report = array(
			'type'    => 'error',
			'message' => __( 'Use .csv ou .zip (CSV + pasta fotos/).', 'portal-si-cefet' ),
		);
	}

	set_transient( portal_si_professor_import_notice_key(), $report, 120 );
}
add_action( 'admin_init', 'portal_si_professor_handle_import_upload' );

/**
 * Download ZIP do pacote atual (CSV + fotos dos professores publicados).
 */
function portal_si_professor_handle_pacote_download() {
	if ( ! isset( $_GET['portal_si_professor_download_pacote'] ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'Sem permissão.', 'portal-si-cefet' ) );
	}
	check_admin_referer( 'portal_si_professor_download_pacote' );

	if ( ! class_exists( 'ZipArchive' ) ) {
		wp_die( esc_html__( 'ZIP indisponível neste servidor (extensão ZipArchive).', 'portal-si-cefet' ) );
	}

	$built = portal_si_professor_build_pacote_zip();
	if ( is_wp_error( $built ) ) {
		wp_die( esc_html( $built->get_error_message() ) );
	}

	nocache_headers();
	header( 'Content-Type: application/zip' );
	header( 'Content-Disposition: attachment; filename="pacote-corpo-docente.zip"' );
	header( 'Content-Length: ' . (string) filesize( $built ) );
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	readfile( $built ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile
	// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
	unlink( $built );
	exit;
}
add_action( 'admin_init', 'portal_si_professor_handle_pacote_download' );

/**
 * @return string
 */
function portal_si_professor_import_notice_key() {
	return 'portal_si_professor_import_' . get_current_user_id();
}

/**
 * Detecta delimitador (, ou ;).
 *
 * @param string $header_line Primeira linha.
 * @return string
 */
function portal_si_professor_detect_delimiter( $header_line ) {
	$commas     = substr_count( $header_line, ',' );
	$semicolons = substr_count( $header_line, ';' );
	return $semicolons > $commas ? ';' : ',';
}

/**
 * Normaliza chave de cabeçalho.
 *
 * @param string $raw Cabeçalho bruto.
 * @return string
 */
function portal_si_professor_normalize_header( $raw ) {
	$raw = trim( (string) $raw );
	$raw = preg_replace( '/^\xEF\xBB\xBF/', '', $raw );
	$raw = remove_accents( $raw );
	$raw = strtolower( $raw );
	$raw = preg_replace( '/\s+/', '_', $raw );
	$raw = preg_replace( '/[^a-z0-9_]/', '', $raw );
	return (string) $raw;
}

/**
 * Converte células com | em texto multilinha.
 *
 * @param string $value Valor da célula.
 * @return string
 */
function portal_si_professor_cell_to_multiline( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	$parts = array_map( 'trim', explode( '|', $value ) );
	$parts = array_filter( $parts, static function ( $p ) {
		return '' !== $p;
	} );
	return implode( "\n", $parts );
}

/**
 * Junta áreas + linhas de pesquisa.
 *
 * @param string $areas Áreas.
 * @param string $lines Linhas.
 * @return string
 */
function portal_si_professor_merge_research_lines( $areas, $lines ) {
	$a = portal_si_professor_cell_to_multiline( $areas );
	$b = portal_si_professor_cell_to_multiline( $lines );
	if ( $a && $b ) {
		return $a . "\n" . $b;
	}
	return $a ? $a : $b;
}

/**
 * Monta formação a partir de titulação + formação.
 *
 * @param string $titulacao Titulação.
 * @param string $formacao  Formação.
 * @return string
 */
function portal_si_professor_build_formation( $titulacao, $formacao ) {
	$titulacao = trim( (string) $titulacao );
	$formacao  = portal_si_professor_cell_to_multiline( $formacao );
	if ( $titulacao && $formacao ) {
		return $titulacao . "\n" . $formacao;
	}
	if ( $titulacao ) {
		return $titulacao;
	}
	return $formacao;
}

/**
 * Localiza professor existente por e-mail ou nome.
 *
 * @param string $email E-mail.
 * @param string $nome  Nome.
 * @return int ID ou 0.
 */
function portal_si_professor_find_existing( $email, $nome ) {
	$email = sanitize_email( $email );
	if ( $email ) {
		$q = new WP_Query(
			array(
				'post_type'      => PORTAL_SI_PROFESSOR_POST_TYPE,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => PORTAL_SI_PROFESSOR_EMAIL_META,
				'meta_value'     => $email,
				'no_found_rows'  => true,
			)
		);
		if ( ! empty( $q->posts[0] ) ) {
			return (int) $q->posts[0];
		}
	}

	$nome = trim( $nome );
	if ( '' === $nome ) {
		return 0;
	}

	$all = get_posts(
		array(
			'post_type'      => PORTAL_SI_PROFESSOR_POST_TYPE,
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	foreach ( $all as $id ) {
		if ( 0 === strcasecmp( get_the_title( $id ), $nome ) ) {
			return (int) $id;
		}
	}

	return 0;
}

/**
 * Sideload de foto por URL → featured image.
 *
 * @param int    $post_id Post.
 * @param string $url     URL da imagem.
 * @return true|WP_Error
 */
function portal_si_professor_sideload_photo( $post_id, $url ) {
	$url = esc_url_raw( trim( $url ) );
	if ( ! $url ) {
		return true;
	}
	if ( ! current_user_can( 'upload_files' ) ) {
		return new WP_Error( 'no_upload', __( 'Sem permissão para enviar mídia.', 'portal-si-cefet' ) );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$att_id = media_sideload_image( $url, $post_id, null, 'id' );
	if ( is_wp_error( $att_id ) ) {
		return $att_id;
	}
	set_post_thumbnail( $post_id, (int) $att_id );
	return true;
}

/**
 * Sideload de arquivo local → featured image.
 *
 * @param int    $post_id Post.
 * @param string $path    Caminho absoluto da imagem.
 * @return true|WP_Error
 */
function portal_si_professor_sideload_photo_file( $post_id, $path ) {
	$path = (string) $path;
	if ( ! is_readable( $path ) ) {
		return new WP_Error( 'no_file', __( 'Arquivo de foto não encontrado.', 'portal-si-cefet' ) );
	}
	if ( ! current_user_can( 'upload_files' ) ) {
		return new WP_Error( 'no_upload', __( 'Sem permissão para enviar mídia.', 'portal-si-cefet' ) );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$filename = basename( $path );
	$tmp      = wp_tempnam( $filename );
	if ( ! $tmp || ! copy( $path, $tmp ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_copy
		return new WP_Error( 'copy_fail', __( 'Não foi possível copiar a foto.', 'portal-si-cefet' ) );
	}

	$ext    = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );
	$named  = $tmp . ( $ext ? '.' . $ext : '.jpg' );
	// phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename
	rename( $tmp, $named );

	$att_id = media_handle_sideload(
		array(
			'name'     => $filename,
			'tmp_name' => $named,
		),
		$post_id,
		null
	);
	if ( is_wp_error( $att_id ) ) {
		return $att_id;
	}
	set_post_thumbnail( $post_id, (int) $att_id );
	return true;
}

/**
 * Resolve caminho de foto dentro da pasta do pacote.
 *
 * @param string $photos_dir Pasta de fotos.
 * @param string $filename   Nome do arquivo (ex.: cristiano-fuschilo.jpg).
 * @return string|null
 */
function portal_si_professor_resolve_photo_path( $photos_dir, $filename ) {
	$photos_dir = trailingslashit( (string) $photos_dir );
	$filename   = basename( str_replace( '\\', '/', (string) $filename ) );
	if ( '' === $filename || ! is_dir( $photos_dir ) ) {
		return null;
	}

	$candidates = array(
		$photos_dir . $filename,
		$photos_dir . sanitize_file_name( $filename ),
	);

	foreach ( $candidates as $candidate ) {
		if ( is_readable( $candidate ) ) {
			return $candidate;
		}
	}

	// Busca case-insensitive.
	$lower = strtolower( $filename );
	$files = scandir( $photos_dir );
	if ( ! is_array( $files ) ) {
		return null;
	}
	foreach ( $files as $file ) {
		if ( '.' === $file || '..' === $file ) {
			continue;
		}
		if ( strtolower( $file ) === $lower && is_readable( $photos_dir . $file ) ) {
			return $photos_dir . $file;
		}
	}

	return null;
}

/**
 * Aplica foto a partir de arquivo local e/ou URL.
 *
 * @param int    $post_id       Post.
 * @param string $foto_arquivo  Nome do ficheiro na pasta fotos/.
 * @param string $foto_url      URL pública opcional.
 * @param string $photos_dir    Pasta de fotos do pacote.
 * @return true|WP_Error
 */
function portal_si_professor_apply_photo( $post_id, $foto_arquivo, $foto_url, $photos_dir = '' ) {
	$foto_arquivo = trim( (string) $foto_arquivo );
	$foto_url     = trim( (string) $foto_url );
	$photos_dir   = (string) $photos_dir;

	if ( '' !== $foto_arquivo && '' !== $photos_dir ) {
		$path = portal_si_professor_resolve_photo_path( $photos_dir, $foto_arquivo );
		if ( ! $path ) {
			return new WP_Error(
				'foto_missing',
				sprintf(
					/* translators: %s: filename */
					__( 'Foto «%s» não encontrada na pasta fotos/.', 'portal-si-cefet' ),
					$foto_arquivo
				)
			);
		}
		return portal_si_professor_sideload_photo_file( $post_id, $path );
	}

	if ( '' !== $foto_url && ( 0 === strpos( $foto_url, 'http://' ) || 0 === strpos( $foto_url, 'https://' ) ) ) {
		return portal_si_professor_sideload_photo( $post_id, $foto_url );
	}

	// Coluna foto_url usada como nome de arquivo (sem pasta dedicada).
	if ( '' !== $foto_url && '' !== $photos_dir && false === strpos( $foto_url, '://' ) ) {
		$path = portal_si_professor_resolve_photo_path( $photos_dir, $foto_url );
		if ( $path ) {
			return portal_si_professor_sideload_photo_file( $post_id, $path );
		}
	}

	return true;
}

/**
 * Nome de arquivo sugerido para a foto (slug do nome + extensão).
 *
 * @param string $nome Nome do professor.
 * @param string $ext  Extensão sem ponto.
 * @return string
 */
function portal_si_professor_foto_filename( $nome, $ext = 'jpg' ) {
	$slug = sanitize_title( (string) $nome );
	if ( '' === $slug ) {
		$slug = 'professor';
	}
	$ext = strtolower( preg_replace( '/[^a-z0-9]/', '', (string) $ext ) );
	if ( ! in_array( $ext, array( 'jpg', 'jpeg', 'png', 'webp', 'gif' ), true ) ) {
		$ext = 'jpg';
	}
	return $slug . '.' . $ext;
}

/**
 * Importa ZIP: CSV + pasta fotos/ (ou images ao lado do CSV).
 *
 * @param string $zip_path Caminho do ZIP enviado.
 * @return array{type:string,message:string,created?:int,updated?:int,skipped?:int,errors?:string[]}
 */
function portal_si_professor_import_zip_file( $zip_path ) {
	if ( ! class_exists( 'ZipArchive' ) ) {
		return array(
			'type'    => 'error',
			'message' => __( 'ZIP indisponível neste servidor (extensão ZipArchive).', 'portal-si-cefet' ),
		);
	}

	$dest = trailingslashit( get_temp_dir() ) . 'portal-si-prof-' . wp_generate_password( 8, false, false );
	if ( ! wp_mkdir_p( $dest ) ) {
		return array(
			'type'    => 'error',
			'message' => __( 'Não foi possível extrair o ZIP.', 'portal-si-cefet' ),
		);
	}

	$zip = new ZipArchive();
	if ( true !== $zip->open( $zip_path ) ) {
		return array(
			'type'    => 'error',
			'message' => __( 'ZIP inválido ou corrompido.', 'portal-si-cefet' ),
		);
	}
	$zip->extractTo( $dest );
	$zip->close();

	$csv_path    = portal_si_professor_find_csv_in_dir( $dest );
	$photos_dir  = portal_si_professor_find_photos_dir( $dest, $csv_path ? dirname( $csv_path ) : $dest );

	if ( ! $csv_path ) {
		portal_si_professor_rrmdir( $dest );
		return array(
			'type'    => 'error',
			'message' => __( 'Nenhum CSV encontrado no ZIP. Inclua professores.csv (ou modelo-professores.csv).', 'portal-si-cefet' ),
		);
	}

	$report = portal_si_professor_import_csv_file( $csv_path, $photos_dir ? $photos_dir : '' );
	portal_si_professor_rrmdir( $dest );
	return $report;
}

/**
 * @param string $dir Diretório raiz extraído.
 * @return string|null
 */
function portal_si_professor_find_csv_in_dir( $dir ) {
	$preferred = array( 'professores.csv', 'modelo-professores.csv', 'pacote-corpo-docente.csv' );
	$found     = array();

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS )
	);
	foreach ( $iterator as $file ) {
		if ( ! $file instanceof SplFileInfo || ! $file->isFile() ) {
			continue;
		}
		if ( 'csv' !== strtolower( $file->getExtension() ) ) {
			continue;
		}
		$found[] = $file->getPathname();
	}

	if ( empty( $found ) ) {
		return null;
	}

	foreach ( $preferred as $name ) {
		foreach ( $found as $path ) {
			if ( strtolower( basename( $path ) ) === $name ) {
				return $path;
			}
		}
	}

	return $found[0];
}

/**
 * @param string $root     Raiz do ZIP.
 * @param string $csv_dir  Pasta do CSV.
 * @return string|null
 */
function portal_si_professor_find_photos_dir( $root, $csv_dir ) {
	$candidates = array(
		trailingslashit( $csv_dir ) . 'fotos',
		trailingslashit( $csv_dir ) . 'Fotos',
		trailingslashit( $csv_dir ) . 'photos',
		trailingslashit( $root ) . 'fotos',
		trailingslashit( $root ) . 'Fotos',
		trailingslashit( $root ) . 'photos',
		trailingslashit( $root ) . 'pacote-corpo-docente/fotos',
	);
	foreach ( $candidates as $dir ) {
		if ( is_dir( $dir ) ) {
			return $dir;
		}
	}
	// Imagens soltas ao lado do CSV contam como pasta.
	if ( is_dir( $csv_dir ) ) {
		$imgs = glob( trailingslashit( $csv_dir ) . '*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE );
		if ( ! empty( $imgs ) ) {
			return $csv_dir;
		}
	}
	return null;
}

/**
 * Remove diretório temporário recursivamente.
 *
 * @param string $dir Diretório.
 */
function portal_si_professor_rrmdir( $dir ) {
	$dir = untrailingslashit( (string) $dir );
	if ( '' === $dir || ! is_dir( $dir ) ) {
		return;
	}
	$items = scandir( $dir );
	if ( ! is_array( $items ) ) {
		return;
	}
	foreach ( $items as $item ) {
		if ( '.' === $item || '..' === $item ) {
			continue;
		}
		$path = $dir . DIRECTORY_SEPARATOR . $item;
		if ( is_dir( $path ) ) {
			portal_si_professor_rrmdir( $path );
		} else {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
			unlink( $path );
		}
	}
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
	rmdir( $dir );
}

/**
 * Monta ZIP do pacote atual a partir dos professores publicados.
 *
 * @return string|WP_Error Caminho do ZIP temporário.
 */
function portal_si_professor_build_pacote_zip() {
	if ( ! class_exists( 'ZipArchive' ) ) {
		return new WP_Error( 'no_zip', __( 'ZipArchive indisponível.', 'portal-si-cefet' ) );
	}

	$pack = portal_si_professor_collect_pacote_rows();
	$tmp  = trailingslashit( get_temp_dir() ) . 'pacote-corpo-docente-' . wp_generate_password( 6, false, false ) . '.zip';
	$zip  = new ZipArchive();
	if ( true !== $zip->open( $tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
		return new WP_Error( 'zip_create', __( 'Não foi possível criar o ZIP.', 'portal-si-cefet' ) );
	}

	$csv = portal_si_professor_rows_to_csv_string( $pack['rows'] );
	$zip->addFromString( 'professores.csv', "\xEF\xBB\xBF" . $csv );
	$zip->addFromString(
		'LEIA-ME.txt',
		portal_si_professor_pacote_readme_text()
	);

	foreach ( $pack['files'] as $filename => $abs ) {
		if ( is_readable( $abs ) ) {
			$zip->addFile( $abs, 'fotos/' . $filename );
		}
	}

	$zip->close();
	return $tmp;
}

/**
 * Coleta linhas + arquivos de foto do WP.
 *
 * @return array{rows:array<int,array<string,string>>,files:array<string,string>}
 */
function portal_si_professor_collect_pacote_rows() {
	$query = new WP_Query(
		array(
			'post_type'      => PORTAL_SI_PROFESSOR_POST_TYPE,
			'post_status'    => array( 'publish', 'draft' ),
			'posts_per_page' => 200,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'no_found_rows'  => true,
		)
	);

	$rows  = array();
	$files = array();

	foreach ( $query->posts as $post ) {
		if ( ! $post instanceof WP_Post ) {
			continue;
		}
		$nome = $post->post_title;
		// Ignora cadastros de teste locais.
		if ( preg_match( '/\b(teste|gato|laranja)\b/iu', $nome ) ) {
			continue;
		}
		$thumb_id = (int) get_post_thumbnail_id( $post->ID );
		$foto     = '';
		if ( $thumb_id ) {
			$abs = get_attached_file( $thumb_id );
			$ext = $abs ? strtolower( pathinfo( $abs, PATHINFO_EXTENSION ) ) : 'jpg';
			$foto = portal_si_professor_foto_filename( $nome, $ext ? $ext : 'jpg' );
			if ( $abs && is_readable( $abs ) ) {
				// Evita colisão de nomes.
				if ( isset( $files[ $foto ] ) ) {
					$foto = portal_si_professor_foto_filename( $nome . '-' . $post->ID, $ext ? $ext : 'jpg' );
				}
				$files[ $foto ] = $abs;
			} else {
				$foto = '';
			}
		}

		$grupo = ( (int) $post->menu_order >= 200 ) ? 'colaborador' : 'coordenacao';

		$rows[] = array(
			'nome'            => $nome,
			'titulacao'       => '',
			'regime'          => (string) get_post_meta( $post->ID, PORTAL_SI_PROFESSOR_REGIME_META, true ),
			'curriculo'       => (string) get_post_meta( $post->ID, PORTAL_SI_PROFESSOR_LATTES_META, true ),
			'grupo'           => $grupo,
			'email'           => (string) get_post_meta( $post->ID, PORTAL_SI_PROFESSOR_EMAIL_META, true ),
			'formacao'        => (string) get_post_meta( $post->ID, PORTAL_SI_PROFESSOR_FORMATION_META, true ),
			'areas'           => '',
			'linhas_pesquisa' => (string) get_post_meta( $post->ID, PORTAL_SI_PROFESSOR_LINES_META, true ),
			'biografia'       => (string) get_post_meta( $post->ID, PORTAL_SI_PROFESSOR_BIO_META, true ),
			'resumo'          => (string) $post->post_excerpt,
			'foto_arquivo'    => $foto,
			'foto_url'        => '',
			'ordem'           => (string) (int) $post->menu_order,
			'status'          => $post->post_status,
		);
	}

	return array(
		'rows'  => $rows,
		'files' => $files,
	);
}

/**
 * @param array<int,array<string,string>> $rows Linhas.
 * @return string
 */
function portal_si_professor_rows_to_csv_string( $rows ) {
	$headers = portal_si_professor_csv_headers();
	$fh      = fopen( 'php://temp', 'r+' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
	fputcsv( $fh, $headers );
	foreach ( $rows as $row ) {
		$line = array();
		foreach ( $headers as $key ) {
			$line[] = isset( $row[ $key ] ) ? $row[ $key ] : '';
		}
		fputcsv( $fh, $line );
	}
	rewind( $fh );
	$csv = stream_get_contents( $fh );
	fclose( $fh ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	return is_string( $csv ) ? $csv : '';
}

/**
 * Texto curto do LEIA-ME no ZIP.
 *
 * @return string
 */
function portal_si_professor_pacote_readme_text() {
	return "Pacote Corpo Docente — Portal SI UFCIRJ\r\n"
		. "=====================================\r\n\r\n"
		. "1) Edite professores.csv (Excel: salve de novo como CSV UTF-8).\r\n"
		. "2) Coloque ou troque as fotos na pasta fotos/.\r\n"
		. "3) O nome do arquivo da foto deve bater com a coluna foto_arquivo.\r\n"
		. "4) Envie este ZIP (ou a pasta inteira) de volta para a Fábrica / editor.\r\n"
		. "5) No wp-admin: Professores → Importar planilha → enviar o ZIP.\r\n\r\n"
		. "Sem foto_arquivo (célula vazia) = avatar com iniciais no site.\r\n"
		. "Mesmo nome ou e-mail atualiza o cadastro existente.\r\n";
}

/**
 * Importa um arquivo CSV.
 *
 * @param string $path       Caminho do CSV.
 * @param string $photos_dir Pasta opcional com ficheiros referenciados em foto_arquivo.
 * @return array{type:string,message:string,created?:int,updated?:int,skipped?:int,errors?:string[]}
 */
function portal_si_professor_import_csv_file( $path, $photos_dir = '' ) {
	$handle = fopen( $path, 'rb' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
	if ( ! $handle ) {
		return array(
			'type'    => 'error',
			'message' => __( 'Não foi possível ler o CSV.', 'portal-si-cefet' ),
		);
	}

	$first = fgets( $handle );
	if ( false === $first ) {
		fclose( $handle ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		return array(
			'type'    => 'error',
			'message' => __( 'CSV vazio.', 'portal-si-cefet' ),
		);
	}

	$delimiter = portal_si_professor_detect_delimiter( $first );
	rewind( $handle );

	$header_raw = fgetcsv( $handle, 0, $delimiter );
	if ( ! is_array( $header_raw ) || empty( $header_raw ) ) {
		fclose( $handle ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		return array(
			'type'    => 'error',
			'message' => __( 'Cabeçalho CSV inválido.', 'portal-si-cefet' ),
		);
	}

	$aliases = portal_si_professor_csv_aliases();
	$map     = array();
	foreach ( $header_raw as $i => $col ) {
		$key = portal_si_professor_normalize_header( $col );
		if ( isset( $aliases[ $key ] ) ) {
			$map[ $i ] = $aliases[ $key ];
		}
	}

	if ( ! in_array( 'nome', $map, true ) ) {
		fclose( $handle ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		return array(
			'type'    => 'error',
			'message' => __( 'O CSV precisa da coluna «nome». Baixe o modelo oficial.', 'portal-si-cefet' ),
		);
	}

	$created = 0;
	$updated = 0;
	$skipped = 0;
	$errors  = array();
	$row_num = 1;

	while ( ( $cols = fgetcsv( $handle, 0, $delimiter ) ) !== false ) {
		++$row_num;
		if ( ! is_array( $cols ) || ( 1 === count( $cols ) && '' === trim( (string) $cols[0] ) ) ) {
			continue;
		}

		$row = array_fill_keys( portal_si_professor_csv_headers(), '' );
		foreach ( $map as $i => $field ) {
			if ( isset( $cols[ $i ] ) ) {
				$row[ $field ] = trim( (string) $cols[ $i ] );
			}
		}

		$nome = $row['nome'];
		if ( '' === $nome ) {
			++$skipped;
			continue;
		}

		// Linhas de cabeçalho internas (ex.: planilha Profs-v2 com bloco Colaboradores).
		$nome_norm = portal_si_professor_normalize_header( $nome );
		if ( in_array( $nome_norm, array( 'professor_da_coordenacao', 'professor_colaboradores', 'professores', 'n', 'no', 'titulacao', 'regime', 'curriculo_lattes', 'curriculo' ), true ) ) {
			++$skipped;
			continue;
		}

		$email        = sanitize_email( $row['email'] );
		$formation    = portal_si_professor_build_formation( $row['titulacao'], $row['formacao'] );
		$lines        = portal_si_professor_merge_research_lines( $row['areas'], $row['linhas_pesquisa'] );
		$bio          = sanitize_textarea_field( $row['biografia'] );
		$resumo       = sanitize_text_field( $row['resumo'] );
		$foto_arquivo = isset( $row['foto_arquivo'] ) ? trim( (string) $row['foto_arquivo'] ) : '';
		if ( '' === $resumo && '' !== trim( $row['titulacao'] ) ) {
			$resumo = sanitize_text_field( $row['titulacao'] );
		}
		$curriculo = esc_url_raw( $row['curriculo'] );
		$regime    = sanitize_text_field( $row['regime'] );
		$ordem     = absint( $row['ordem'] );
		if ( ! $ordem && 'colaborador' === sanitize_key( $row['grupo'] ) ) {
			$ordem = 200;
		}
		$status = strtolower( sanitize_key( $row['status'] ) );
		if ( ! in_array( $status, array( 'publish', 'draft', 'pending' ), true ) ) {
			$status = 'publish';
		}

		$existing_id = portal_si_professor_find_existing( $email, $nome );
		$postarr     = array(
			'post_type'    => PORTAL_SI_PROFESSOR_POST_TYPE,
			'post_title'   => sanitize_text_field( $nome ),
			'post_status'  => $status,
			'post_excerpt' => $resumo,
			'menu_order'   => $ordem,
		);

		if ( $existing_id ) {
			$postarr['ID'] = $existing_id;
			$result_id     = wp_update_post( $postarr, true );
			$action        = 'updated';
		} else {
			$result_id = wp_insert_post( $postarr, true );
			$action    = 'created';
		}

		if ( is_wp_error( $result_id ) || ! $result_id ) {
			$errors[] = sprintf(
				/* translators: 1: row number, 2: name, 3: error */
				__( 'Linha %1$d (%2$s): %3$s', 'portal-si-cefet' ),
				$row_num,
				$nome,
				is_wp_error( $result_id ) ? $result_id->get_error_message() : __( 'falha ao salvar', 'portal-si-cefet' )
			);
			continue;
		}

		$post_id = (int) $result_id;
		update_post_meta( $post_id, PORTAL_SI_PROFESSOR_EMAIL_META, $email );
		update_post_meta( $post_id, PORTAL_SI_PROFESSOR_LATTES_META, $curriculo );
		update_post_meta( $post_id, PORTAL_SI_PROFESSOR_REGIME_META, $regime );
		update_post_meta( $post_id, PORTAL_SI_PROFESSOR_FORMATION_META, sanitize_textarea_field( $formation ) );
		update_post_meta( $post_id, PORTAL_SI_PROFESSOR_BIO_META, $bio );
		update_post_meta( $post_id, PORTAL_SI_PROFESSOR_LINES_META, sanitize_textarea_field( $lines ) );

		$photo = portal_si_professor_apply_photo( $post_id, $foto_arquivo, $row['foto_url'], $photos_dir );
		if ( is_wp_error( $photo ) ) {
			$errors[] = sprintf(
				/* translators: 1: row, 2: name, 3: error */
				__( 'Linha %1$d (%2$s): foto — %3$s', 'portal-si-cefet' ),
				$row_num,
				$nome,
				$photo->get_error_message()
			);
		}

		if ( 'created' === $action ) {
			++$created;
		} else {
			++$updated;
		}
	}

	fclose( $handle ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose

	$message = sprintf(
		/* translators: 1: created, 2: updated, 3: skipped */
		__( 'Importação concluída: %1$d criado(s), %2$d atualizado(s), %3$d ignorado(s).', 'portal-si-cefet' ),
		$created,
		$updated,
		$skipped
	);

	return array(
		'type'    => empty( $errors ) ? 'success' : 'warning',
		'message' => $message,
		'created' => $created,
		'updated' => $updated,
		'skipped' => $skipped,
		'errors'  => $errors,
	);
}

/**
 * Tela de importação.
 */
function portal_si_professor_render_import_page() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$notice = get_transient( portal_si_professor_import_notice_key() );
	if ( $notice ) {
		delete_transient( portal_si_professor_import_notice_key() );
	}

	$download_url = wp_nonce_url(
		add_query_arg(
			array(
				'post_type'                           => PORTAL_SI_PROFESSOR_POST_TYPE,
				'page'                                => 'portal-si-professor-import',
				'portal_si_professor_download_modelo' => '1',
			),
			admin_url( 'edit.php' )
		),
		'portal_si_professor_download_modelo'
	);
	$pacote_url   = wp_nonce_url(
		add_query_arg(
			array(
				'post_type'                           => PORTAL_SI_PROFESSOR_POST_TYPE,
				'page'                                => 'portal-si-professor-import',
				'portal_si_professor_download_pacote' => '1',
			),
			admin_url( 'edit.php' )
		),
		'portal_si_professor_download_pacote'
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Importar professores (planilha + fotos)', 'portal-si-cefet' ); ?></h1>

		<?php if ( is_array( $notice ) && ! empty( $notice['message'] ) ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notice['type'] ); ?> is-dismissible">
				<p><?php echo esc_html( $notice['message'] ); ?></p>
				<?php if ( ! empty( $notice['errors'] ) && is_array( $notice['errors'] ) ) : ?>
					<ul>
						<?php foreach ( array_slice( $notice['errors'], 0, 20 ) as $err ) : ?>
							<li><?php echo esc_html( $err ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="card" style="max-width:52rem;padding:1rem 1.25rem;margin:1rem 0;">
			<h2 style="margin-top:0;"><?php esc_html_e( '1. Pacote para a coordenação / professores', 'portal-si-cefet' ); ?></h2>
			<p>
				<?php esc_html_e( 'Baixe o ZIP com professores.csv + pasta fotos/ já preenchidos com o que está no site. Eles corrigem o CSV, trocam fotos na pasta (mesmo nome da coluna foto_arquivo) e devolvem o ZIP.', 'portal-si-cefet' ); ?>
			</p>
			<p>
				<a class="button button-primary" href="<?php echo esc_url( $pacote_url ); ?>">
					<?php esc_html_e( 'Baixar pacote atual (CSV + fotos)', 'portal-si-cefet' ); ?>
				</a>
				<a class="button button-secondary" href="<?php echo esc_url( $download_url ); ?>">
					<?php esc_html_e( 'Só o CSV modelo vazio', 'portal-si-cefet' ); ?>
				</a>
			</p>
			<p class="description">
				<?php esc_html_e( 'Colunas: nome*, titulacao, regime, curriculo, grupo, email, formacao, areas, linhas_pesquisa, biografia, resumo, foto_arquivo (ex.: nome-slug.jpg), foto_url (opcional), ordem, status.', 'portal-si-cefet' ); ?>
			</p>
		</div>

		<div class="card" style="max-width:52rem;padding:1rem 1.25rem;margin:1rem 0;">
			<h2 style="margin-top:0;"><?php esc_html_e( '2. Envie o retorno (ZIP ou CSV)', 'portal-si-cefet' ); ?></h2>
			<p>
				<?php esc_html_e( 'Preferência: um único ZIP com professores.csv e pasta fotos/. Também aceita só CSV (sem fotos novas). Mesmo nome ou e-mail atualiza o cadastro.', 'portal-si-cefet' ); ?>
			</p>
			<form method="post" enctype="multipart/form-data">
				<?php wp_nonce_field( 'portal_si_professor_import' ); ?>
				<p>
					<label for="portal_si_professor_csv" class="screen-reader-text"><?php esc_html_e( 'Arquivo CSV ou ZIP', 'portal-si-cefet' ); ?></label>
					<input type="file" id="portal_si_professor_csv" name="portal_si_professor_csv" accept=".csv,.zip,text/csv,application/zip" required />
				</p>
				<?php submit_button( __( 'Importar', 'portal-si-cefet' ), 'primary', 'portal_si_professor_import_submit' ); ?>
			</form>
		</div>
	</div>
	<?php
}
