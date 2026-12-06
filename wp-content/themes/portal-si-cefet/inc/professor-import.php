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
		'email',
		'titulacao',
		'formacao',
		'areas',
		'linhas_pesquisa',
		'biografia',
		'resumo',
		'lattes',
		'foto_url',
		'ordem',
		'status',
	);
}

/**
 * Aliases aceitos → chave canônica.
 *
 * @return array<string, string>
 */
function portal_si_professor_csv_aliases() {
	return array(
		'nome'             => 'nome',
		'name'             => 'nome',
		'professor'        => 'nome',
		'email'            => 'email',
		'e-mail'           => 'email',
		'email_institucional' => 'email',
		'titulacao'        => 'titulacao',
		'titulação'        => 'titulacao',
		'title'            => 'titulacao',
		'formacao'         => 'formacao',
		'formação'         => 'formacao',
		'formacao_academica' => 'formacao',
		'areas'            => 'areas',
		'áreas'            => 'areas',
		'areas_atuacao'    => 'areas',
		'áreas_de_atuação' => 'areas',
		'linhas_pesquisa'  => 'linhas_pesquisa',
		'linhas_de_pesquisa' => 'linhas_pesquisa',
		'biografia'        => 'biografia',
		'bio'              => 'biografia',
		'resumo'           => 'resumo',
		'excerpt'          => 'resumo',
		'lattes'           => 'lattes',
		'curriculo_lattes' => 'lattes',
		'currículo_lattes' => 'lattes',
		'foto_url'         => 'foto_url',
		'foto'             => 'foto_url',
		'photo'            => 'foto_url',
		'photo_url'        => 'foto_url',
		'ordem'            => 'ordem',
		'order'            => 'ordem',
		'menu_order'       => 'ordem',
		'status'           => 'status',
		'estado'           => 'status',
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
 * Processa upload e importa.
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
				'message' => __( 'Selecione um arquivo CSV.', 'portal-si-cefet' ),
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
	if ( 'csv' !== $ext ) {
		set_transient(
			portal_si_professor_import_notice_key(),
			array(
				'type'    => 'error',
				'message' => __( 'Use um arquivo .csv (exporte a planilha como CSV UTF-8).', 'portal-si-cefet' ),
			),
			60
		);
		return;
	}

	$report = portal_si_professor_import_csv_file( $tmp );
	set_transient( portal_si_professor_import_notice_key(), $report, 120 );
}
add_action( 'admin_init', 'portal_si_professor_handle_import_upload' );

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
 * Importa um arquivo CSV.
 *
 * @param string $path Caminho temporário.
 * @return array{type:string,message:string,created?:int,updated?:int,skipped?:int,errors?:string[]}
 */
function portal_si_professor_import_csv_file( $path ) {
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

		$email     = sanitize_email( $row['email'] );
		$formation = portal_si_professor_build_formation( $row['titulacao'], $row['formacao'] );
		$lines     = portal_si_professor_merge_research_lines( $row['areas'], $row['linhas_pesquisa'] );
		$bio       = sanitize_textarea_field( $row['biografia'] );
		$resumo    = sanitize_text_field( $row['resumo'] );
		if ( '' === $resumo && '' !== trim( $row['titulacao'] ) ) {
			$resumo = sanitize_text_field( $row['titulacao'] );
		}
		$lattes = esc_url_raw( $row['lattes'] );
		$ordem  = absint( $row['ordem'] );
		$status = strtolower( sanitize_key( $row['status'] ) );
		if ( ! in_array( $status, array( 'publish', 'draft', 'pending' ), true ) ) {
			$status = 'draft';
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
		update_post_meta( $post_id, PORTAL_SI_PROFESSOR_LATTES_META, $lattes );
		update_post_meta( $post_id, PORTAL_SI_PROFESSOR_FORMATION_META, sanitize_textarea_field( $formation ) );
		update_post_meta( $post_id, PORTAL_SI_PROFESSOR_BIO_META, $bio );
		update_post_meta( $post_id, PORTAL_SI_PROFESSOR_LINES_META, sanitize_textarea_field( $lines ) );

		if ( '' !== trim( $row['foto_url'] ) ) {
			$photo = portal_si_professor_sideload_photo( $post_id, $row['foto_url'] );
			if ( is_wp_error( $photo ) ) {
				$errors[] = sprintf(
					/* translators: 1: row, 2: name, 3: error */
					__( 'Linha %1$d (%2$s): foto — %3$s', 'portal-si-cefet' ),
					$row_num,
					$nome,
					$photo->get_error_message()
				);
			}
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
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Importar professores (planilha)', 'portal-si-cefet' ); ?></h1>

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
			<h2 style="margin-top:0;"><?php esc_html_e( '1. Baixe o modelo', 'portal-si-cefet' ); ?></h2>
			<p>
				<?php esc_html_e( 'Use este CSV como padrão. A coordenação preenche ou corrige as linhas e devolve o arquivo. Células com vários itens: separe com | (pipe).', 'portal-si-cefet' ); ?>
			</p>
			<p>
				<a class="button button-secondary" href="<?php echo esc_url( $download_url ); ?>">
					<?php esc_html_e( 'Baixar modelo-professores.csv', 'portal-si-cefet' ); ?>
				</a>
			</p>
			<p class="description">
				<?php esc_html_e( 'Colunas: nome*, email, titulacao, formacao, areas, linhas_pesquisa, biografia, resumo, lattes, foto_url, ordem, status (publish|draft).', 'portal-si-cefet' ); ?>
			</p>
		</div>

		<div class="card" style="max-width:52rem;padding:1rem 1.25rem;margin:1rem 0;">
			<h2 style="margin-top:0;"><?php esc_html_e( '2. Envie o CSV preenchido', 'portal-si-cefet' ); ?></h2>
			<p>
				<?php esc_html_e( 'Mesmo e-mail ou mesmo nome atualiza o cadastro existente. Aceita vírgula ou ponto-e-vírgula (Excel BR).', 'portal-si-cefet' ); ?>
			</p>
			<form method="post" enctype="multipart/form-data">
				<?php wp_nonce_field( 'portal_si_professor_import' ); ?>
				<p>
					<label for="portal_si_professor_csv" class="screen-reader-text"><?php esc_html_e( 'Arquivo CSV', 'portal-si-cefet' ); ?></label>
					<input type="file" id="portal_si_professor_csv" name="portal_si_professor_csv" accept=".csv,text/csv" required />
				</p>
				<?php submit_button( __( 'Importar', 'portal-si-cefet' ), 'primary', 'portal_si_professor_import_submit' ); ?>
			</form>
		</div>
	</div>
	<?php
}
