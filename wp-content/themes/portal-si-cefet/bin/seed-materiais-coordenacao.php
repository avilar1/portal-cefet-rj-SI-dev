<?php
/**
 * One-shot: importa materiais da coordenação (professores, documentos, calendário, transição, notícia, editores).
 *
 * Uso (na raiz do projeto):
 *   docker compose --profile wpcli run --rm -v "${PWD}/contexto/seed-materiais-2027.1:/materiais:ro" wpcli \
 *     wp eval-file wp-content/themes/portal-si-cefet/bin/seed-materiais-coordenacao.php
 *
 * @package portal-si-cefet
 */

if ( ! defined( 'ABSPATH' ) ) {
	fwrite( STDERR, "Execute via WP-CLI (wp eval-file).\n" );
	exit( 1 );
}

$materiais = getenv( 'PORTAL_SI_MATERIAIS_DIR' ) ?: '/materiais';
$log       = static function ( $msg ) {
	WP_CLI::log( $msg );
};

/**
 * Importa ficheiro para a Media Library (ou reutiliza por título).
 *
 * @param string $path  Caminho absoluto.
 * @param string $title Título do attachment.
 * @return int Attachment ID.
 */
$import_file = static function ( $path, $title ) use ( $log ) {
	if ( ! is_readable( $path ) ) {
		WP_CLI::warning( "Ficheiro em falta: {$path}" );
		return 0;
	}

	$existing = get_posts(
		array(
			'post_type'      => 'attachment',
			'title'          => $title,
			'posts_per_page' => 1,
			'post_status'    => 'inherit',
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $existing[0] ) ) {
		$log( "Mídia já existe: {$title} (#{$existing[0]})" );
		return (int) $existing[0];
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$filename = basename( $path );
	$tmp      = wp_tempnam( $filename );
	if ( ! $tmp || ! copy( $path, $tmp ) ) {
		WP_CLI::warning( "Não foi possível copiar {$path}" );
		return 0;
	}

	$file_array = array(
		'name'     => $filename,
		'tmp_name' => $tmp,
	);

	$id = media_handle_sideload( $file_array, 0, $title );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		WP_CLI::warning( $id->get_error_message() );
		return 0;
	}

	wp_update_post(
		array(
			'ID'         => $id,
			'post_title' => $title,
		)
	);

	$log( "Mídia importada: {$title} (#{$id})" );
	return (int) $id;
};

$log( '=== Seed materiais coordenação ===' );
$log( 'Pasta: ' . $materiais );

// --- Professores ---
$csv = trailingslashit( get_template_directory() ) . 'data/modelo-professores.csv';
if ( is_readable( $csv ) && function_exists( 'portal_si_professor_import_csv_file' ) ) {
	$report = portal_si_professor_import_csv_file( $csv );
	$log( 'Professores: ' . ( isset( $report['message'] ) ? $report['message'] : wp_json_encode( $report ) ) );
	if ( ! empty( $report['errors'] ) ) {
		foreach ( $report['errors'] as $err ) {
			WP_CLI::warning( $err );
		}
	}
} else {
	WP_CLI::warning( 'Import de professores indisponível.' );
}

// --- Anexos ---
$att_ppc      = $import_file( trailingslashit( $materiais ) . 'ppc-si-2025-2026.pdf', 'PPC SI 2025-2026' );
$att_trans    = $import_file( trailingslashit( $materiais ) . 'plano-transicao-curricular-ppc-2025.pdf', 'Plano de transição curricular — PPC 2025' );
$att_horario  = $import_file( trailingslashit( $materiais ) . 'bsi-horario-2027-1.pdf', 'Horário de aulas BSI 2027.1' );
$att_cal      = $import_file( trailingslashit( $materiais ) . 'calendario-graduacao.pdf', 'Calendário de graduação' );
$att_acolh    = $import_file( trailingslashit( $materiais ) . 'acolhimento-2027-1.pptx', 'Acolhimento 2027.1' );

// --- Documentos institucionais ---
$doc_page_id = function_exists( 'portal_si_get_page_id_by_slug' )
	? portal_si_get_page_id_by_slug( defined( 'PORTAL_SI_DOCUMENTOS_SLUG' ) ? PORTAL_SI_DOCUMENTOS_SLUG : 'documentos-institucionais' )
	: 0;

if ( ! $doc_page_id ) {
	$p = get_page_by_path( 'documentos-institucionais' );
	$doc_page_id = $p ? (int) $p->ID : 0;
}

if ( $doc_page_id && defined( 'PORTAL_SI_DOCUMENTOS_UPLOADS_META' ) ) {
	$uploads = get_post_meta( $doc_page_id, PORTAL_SI_DOCUMENTOS_UPLOADS_META, true );
	if ( ! is_array( $uploads ) ) {
		$uploads = array();
	}

	$by_title = array();
	foreach ( $uploads as $i => $row ) {
		if ( ! empty( $row['title'] ) ) {
			$by_title[ (string) $row['title'] ] = $i;
		}
	}

	$docs = array(
		array(
			'title'         => 'Projeto Pedagógico do Curso (PPC) 2025-2026',
			'kind'          => 'normativo',
			'section'       => 'curso',
			'date'          => '2025-11-01',
			'description'   => 'PPC do Bacharelado em Sistemas de Informação — campus Maria da Graça.',
			'attachment_id' => $att_ppc,
		),
		array(
			'title'         => 'Plano de transição curricular — PPC 2025',
			'kind'          => 'normativo',
			'section'       => 'curso',
			'date'          => '2025-02-24',
			'description'   => 'Regras de equivalência e transição para estudantes da grade anterior.',
			'attachment_id' => $att_trans,
		),
		array(
			'title'         => 'Horário de aulas — 2027.1',
			'kind'          => 'atualizacao',
			'section'       => 'curso',
			'date'          => '2026-12-06',
			'description'   => 'Quadro de horários do Bacharelado em Sistemas de Informação (2027.1).',
			'attachment_id' => $att_horario,
		),
	);

	foreach ( $docs as $doc ) {
		if ( empty( $doc['attachment_id'] ) ) {
			continue;
		}
		$row = array(
			'title'         => $doc['title'],
			'kind'          => $doc['kind'],
			'section'       => $doc['section'],
			'date'          => $doc['date'],
			'description'   => $doc['description'],
			'attachment_id' => (int) $doc['attachment_id'],
			'external_url'  => '',
		);
		if ( isset( $by_title[ $doc['title'] ] ) ) {
			$uploads[ $by_title[ $doc['title'] ] ] = $row;
		} else {
			$uploads[] = $row;
		}
	}

	update_post_meta( $doc_page_id, PORTAL_SI_DOCUMENTOS_UPLOADS_META, array_values( $uploads ) );
	$log( "Documentos atualizados na página #{$doc_page_id}" );
} else {
	WP_CLI::warning( 'Página Documentos Institucionais não encontrada.' );
}

// --- Grade / transição ---
$grade_id = function_exists( 'portal_si_get_page_id_by_slug' )
	? (int) portal_si_get_page_id_by_slug( defined( 'PORTAL_SI_GRADE_SLUG' ) ? PORTAL_SI_GRADE_SLUG : 'grade-curricular' )
	: 0;
if ( $grade_id && $att_trans && defined( 'PORTAL_SI_GRADE_TRANSICAO_DOC_META' ) ) {
	update_post_meta(
		$grade_id,
		PORTAL_SI_GRADE_TRANSICAO_TEXT_META,
		'Estudantes da grade anterior: consultem o plano de transição curricular (equivalências e procedimentos).'
	);
	update_post_meta( $grade_id, PORTAL_SI_GRADE_TRANSICAO_DOC_META, $att_trans );
	delete_post_meta( $grade_id, PORTAL_SI_GRADE_TRANSICAO_URL_META );
	$log( "Transição ligada na Grade Curricular (#{$grade_id})" );
} else {
	WP_CLI::warning( 'Grade/transição não atualizada (página ou constante ausente).' );
}

// --- Calendário ---
$cal_id = function_exists( 'portal_si_get_page_id_by_slug' )
	? (int) portal_si_get_page_id_by_slug( defined( 'PORTAL_SI_CALENDARIO_SLUG' ) ? PORTAL_SI_CALENDARIO_SLUG : 'calendario-academico' )
	: 0;
if ( $cal_id && function_exists( 'portal_si_calendario_defaults' ) ) {
	$data = portal_si_calendario_defaults();
	if ( ! is_array( $data ) ) {
		$data = array();
	}
	$data['pdf_filename']   = 'calendario-graduacao.pdf';
	$data['pdf_label']      = 'Calendário de graduação (PDF oficial)';
	$data['source_updated'] = '2026-12-06';
	$data['last_updated']   = '2026-12-06';
	if ( $att_cal ) {
		$data['pdf_attachment_id'] = $att_cal;
	}
	$cal_meta = defined( 'PORTAL_SI_CALENDARIO_META_KEY' ) ? PORTAL_SI_CALENDARIO_META_KEY : '_portal_si_calendario_data';
	update_post_meta( $cal_id, $cal_meta, $data );
	$excerpt = isset( $data['intro'] ) ? (string) $data['intro'] : '';
	if ( $excerpt ) {
		wp_update_post(
			array(
				'ID'           => $cal_id,
				'post_excerpt' => $excerpt,
			)
		);
	}
	$log( "Calendário acadêmico atualizado (#{$cal_id})" );
} else {
	WP_CLI::warning( 'Calendário não atualizado.' );
}

// --- Notícia Acolhimento ---
$cat_id = 0;
if ( function_exists( 'portal_si_editorial_ensure_category' ) ) {
	$cat_id = portal_si_editorial_ensure_category( 'Institucional', 'institucional' );
}
if ( ! $cat_id ) {
	$t = get_term_by( 'slug', 'institucional', 'category' );
	$cat_id = ( $t && ! is_wp_error( $t ) ) ? (int) $t->term_id : (int) get_option( 'default_category' );
}

$news_slug = 'acolhimento-2027-1';
$existing_news = get_posts(
	array(
		'name'           => $news_slug,
		'post_type'      => 'post',
		'post_status'    => 'any',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	)
);

$acolh_url = $att_acolh ? wp_get_attachment_url( $att_acolh ) : '';
$body      = "<!-- wp:paragraph -->\n<p>A coordenação do Bacharelado em Sistemas de Informação divulga o material de <strong>Acolhimento 2027.1</strong> para a comunidade acadêmica.</p>\n<!-- /wp:paragraph -->\n\n";
if ( $acolh_url ) {
	$body .= "<!-- wp:paragraph -->\n<p><a href=\"" . esc_url( $acolh_url ) . "\">Baixar a apresentação de Acolhimento 2027.1 (PowerPoint)</a></p>\n<!-- /wp:paragraph -->\n\n";
}
$body .= "<!-- wp:paragraph -->\n<p>Em caso de dúvidas, entre em contato com a coordenação do curso.</p>\n<!-- /wp:paragraph -->";

$news_arr = array(
	'post_title'    => 'Acolhimento 2027.1',
	'post_name'     => $news_slug,
	'post_status'   => 'publish',
	'post_type'     => 'post',
	'post_content'  => $body,
	'post_excerpt'  => 'Material de boas-vindas e orientação para o período 2027.1.',
	'post_category' => array( $cat_id ),
);

if ( ! empty( $existing_news[0] ) ) {
	$news_arr['ID'] = (int) $existing_news[0];
	$news_id        = wp_update_post( $news_arr, true );
	$log( 'Notícia Acolhimento atualizada #' . ( is_wp_error( $news_id ) ? 'erro' : $news_id ) );
} else {
	$news_id = wp_insert_post( $news_arr, true );
	$log( 'Notícia Acolhimento criada #' . ( is_wp_error( $news_id ) ? 'erro' : $news_id ) );
}

if ( ! is_wp_error( $news_id ) && $att_acolh ) {
	update_post_meta( (int) $news_id, '_portal_si_acolhimento_attachment', $att_acolh );
}

// --- Editores Diego e Eduardo ---
$editors = array(
	array(
		'login' => 'diego.castro',
		'email' => 'diego.castro@cefet-rj.br',
		'name'  => 'Diego Cardoso Borda Castro',
	),
	array(
		'login' => 'eduardo.ferreira',
		'email' => 'eduardo.ferreira@cefet-rj.br',
		'name'  => 'Eduardo Augusto Ferreira da Silva',
	),
);

foreach ( $editors as $ed ) {
	$user = get_user_by( 'login', $ed['login'] );
	if ( ! $user ) {
		$user = get_user_by( 'email', $ed['email'] );
	}
	if ( $user ) {
		$user->set_role( 'editor' );
		wp_update_user(
			array(
				'ID'           => $user->ID,
				'display_name' => $ed['name'],
				'first_name'   => explode( ' ', $ed['name'] )[0],
			)
		);
		$log( "Editor já existia / atualizado: {$ed['login']} (#{$user->ID})" );
		continue;
	}

	$password = wp_generate_password( 16, true, true );
	$user_id  = wp_create_user( $ed['login'], $password, $ed['email'] );
	if ( is_wp_error( $user_id ) ) {
		WP_CLI::warning( $user_id->get_error_message() );
		continue;
	}
	$user = new WP_User( $user_id );
	$user->set_role( 'editor' );
	wp_update_user(
		array(
			'ID'           => $user_id,
			'display_name' => $ed['name'],
			'nickname'     => $ed['name'],
		)
	);
	$log( "Editor criado: {$ed['login']} / {$ed['email']} (senha temporária gerada — redefinir no painel)" );
	WP_CLI::log( "  senha temporária {$ed['login']}: {$password}" );
}

update_option( 'portal_si_materiais_coordenacao_seeded_v1', gmdate( 'c' ) );
$log( '=== Concluído ===' );
