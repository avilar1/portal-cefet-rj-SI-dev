<?php
/**
 * Baixa fotos públicas via proxy Integra (lattesFoto) e define imagem destacada.
 *
 * Quem não tem foto válida no Integra permanece com o avatar de iniciais do tema.
 *
 * docker compose --profile wpcli run --rm wpcli \
 *   wp eval-file wp-content/themes/portal-si-cefet/bin/import-professores-fotos-integra.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

if ( ! class_exists( 'WP_CLI' ) ) {
	fwrite( STDERR, "WP-CLI only.\n" );
	exit( 1 );
}

/** Aceita JPEG pequeno do Integra; 0 bytes / placeholder textual ainda são rejeitados. */
const PORTAL_SI_INTEGRA_FOTO_MIN_BYTES = 800;

/**
 * Nome CSV/WP → slug + numeroIdentificador Integra (evita rate-limit na API de pessoa).
 *
 * @return array<string, array{slug:string,id:?string}>
 */
function portal_si_integra_professor_map() {
	return array(
		'Carlos Eduardo Pantoja'            => array( 'slug' => 'carlos-eduardo-pantoja', 'id' => '4343654212657424' ),
		'Cintia Machado de Oliveira'        => array( 'slug' => 'cintia-machado-de-oliveira', 'id' => '2849860142281126' ),
		'Cristiano Fuschilo'                => array( 'slug' => 'cristiano-fuschilo', 'id' => '1214558945534442' ),
		'Diego Cardoso Borda Castro'        => array( 'slug' => 'diego-cardoso-borda-castro', 'id' => '4265406048207303' ),
		'Eduardo Augusto Ferreira da Silva' => array( 'slug' => 'eduardo-augusto-ferreira-da-silva', 'id' => '5558811568074634' ),
		'Gilberto Gil Fidelis Gomes Passos' => array( 'slug' => 'gilberto-gil-fidelis-gomes-passos', 'id' => '6595505865792633' ),
		'Musbah Koleilat Camara'            => array( 'slug' => 'musbah-koleilat-camara', 'id' => '1742501163247357' ),
		'Pedro Henrique da Costa Braga'     => array( 'slug' => 'pedro-henrique-da-costa-braga', 'id' => '5376668416544829' ),
		'Ronilson Rodrigues Pinho'          => array( 'slug' => 'ronilson-rodrigues-pinho', 'id' => '0379515788463314' ),
		'Sildenir Alves Ribeiro'            => array( 'slug' => 'sildenir-alves-ribeiro', 'id' => '1300978002176747' ),
		'Vladimir Marques Erthal'           => array( 'slug' => 'vladimir-marques-erthal', 'id' => '3094115435803185' ),
		'Neemias Cruz da Silva'             => array( 'slug' => 'neemias-cruz-da-silva', 'id' => null ),
		'Leandro Marques Samyn'             => array( 'slug' => 'leandro-marques-samyn', 'id' => '5461350522716722' ),
		'Lesliê Vieira Mulico'              => array( 'slug' => 'leslie-vieira-mulico', 'id' => '2046325486549734' ),
		'Mariana da Silva Lima'             => array( 'slug' => 'mariana-da-silva-lima', 'id' => '4393722110335883' ),
		'Patrícia Haryella Amantino Manso'  => array( 'slug' => 'patricia-haryella-amantino-manso', 'id' => '3265563827635092' ),
	);
}

/**
 * @param string $slug Slug Integra.
 * @return array{id?:string,nome?:string}|WP_Error
 */
function portal_si_integra_fetch_pessoa( $slug ) {
	$url  = 'https://integra.cefet-rj.br/api/portfolio/pessoa/s/' . rawurlencode( $slug );
	$resp = wp_remote_get(
		$url,
		array(
			'timeout' => 30,
			'headers' => array(
				'User-Agent' => 'PortalSI-CEFET/1.0',
				'Accept'     => 'application/json',
			),
		)
	);
	if ( is_wp_error( $resp ) ) {
		return $resp;
	}
	$code = (int) wp_remote_retrieve_response_code( $resp );
	$body = (string) wp_remote_retrieve_body( $resp );
	if ( 200 !== $code || '' === $body ) {
		return new WP_Error( 'integra_pessoa', "HTTP {$code} ao buscar {$slug}" );
	}
	$data = json_decode( $body, true );
	if ( ! is_array( $data ) || empty( $data['numeroIdentificador'] ) ) {
		return new WP_Error( 'integra_pessoa', "Resposta inválida para {$slug}" );
	}
	$nid = (string) $data['numeroIdentificador'];
	if ( '-1' === $nid || '' === $nid ) {
		return new WP_Error( 'integra_pessoa', "Sem numeroIdentificador para {$slug}" );
	}
	$nome = '';
	if ( ! empty( $data['dadosGerais']['nomeCompleto'] ) ) {
		$nome = (string) $data['dadosGerais']['nomeCompleto'];
	}
	return array(
		'id'   => $nid,
		'nome' => $nome,
	);
}

/**
 * Baixa JPEG do proxy Integra.
 *
 * @param string $numero_id Lattes/Integra id.
 * @param string $slug      Slug (Referer).
 * @return array{path:string,bytes:int}|WP_Error
 */
function portal_si_integra_download_foto( $numero_id, $slug ) {
	$url  = 'https://integra.cefet-rj.br/api/portfolio/lattesFoto/jpg/' . rawurlencode( $numero_id );
	$resp = wp_remote_get(
		$url,
		array(
			'timeout' => 45,
			'headers' => array(
				'User-Agent' => 'PortalSI-CEFET/1.0',
				'Accept'     => 'image/*,*/*',
				'Referer'    => 'https://integra.cefet-rj.br/p/' . rawurlencode( $slug ),
			),
		)
	);
	if ( is_wp_error( $resp ) ) {
		return $resp;
	}
	$code     = (int) wp_remote_retrieve_response_code( $resp );
	$body     = (string) wp_remote_retrieve_body( $resp );
	$ctype    = strtolower( (string) wp_remote_retrieve_header( $resp, 'content-type' ) );
	$bytes    = strlen( $body );
	$is_image = ( false !== strpos( $ctype, 'image/' ) )
		|| ( $bytes >= 3 && "\xFF\xD8\xFF" === substr( $body, 0, 3 ) )
		|| ( $bytes >= 8 && "\x89PNG\r\n\x1a\n" === substr( $body, 0, 8 ) );

	if ( 200 !== $code || ! $is_image || $bytes < PORTAL_SI_INTEGRA_FOTO_MIN_BYTES ) {
		return new WP_Error(
			'integra_foto',
			sprintf( 'Sem foto útil (HTTP %d, type=%s, %d bytes)', $code, $ctype, $bytes )
		);
	}

	$ext = ( false !== strpos( $ctype, 'png' ) || "\x89PNG" === substr( $body, 0, 4 ) ) ? 'png' : 'jpg';
	$tmp = wp_tempnam( 'integra-foto-' . $numero_id . '.' . $ext );
	if ( ! $tmp ) {
		return new WP_Error( 'integra_foto', 'Falha ao criar arquivo temporário' );
	}
	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	if ( false === file_put_contents( $tmp, $body ) ) {
		return new WP_Error( 'integra_foto', 'Falha ao gravar temporário' );
	}

	// media_handle_sideload espera extensão no nome.
	$named = $tmp . '.' . $ext;
	// phpcs:ignore WordPress.WP.AlternativeFunctions.rename_rename
	if ( ! rename( $tmp, $named ) ) {
		$named = $tmp;
	}

	return array(
		'path'  => $named,
		'bytes' => $bytes,
	);
}

/**
 * @param int    $post_id Post professor.
 * @param string $path    Arquivo local.
 * @param string $title   Título da mídia.
 * @return int|WP_Error Attachment ID.
 */
function portal_si_integra_attach_foto( $post_id, $path, $title ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$file_array = array(
		'name'     => basename( $path ),
		'tmp_name' => $path,
	);

	$att_id = media_handle_sideload( $file_array, $post_id, $title );
	if ( is_wp_error( $att_id ) ) {
		if ( file_exists( $path ) ) {
			// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink
			unlink( $path );
		}
		return $att_id;
	}

	set_post_thumbnail( $post_id, (int) $att_id );
	update_post_meta( (int) $att_id, '_portal_si_source', 'integra-lattesFoto' );
	return (int) $att_id;
}

$map        = portal_si_integra_professor_map();
$only_names = array();
if ( defined( 'WP_CLI' ) && class_exists( 'WP_CLI' ) && method_exists( 'WP_CLI', 'get_runner' ) ) {
	// Uso: wp eval-file ... -- --only=Nome1,Nome2
}
global $argv;
if ( ! empty( $argv ) ) {
	foreach ( $argv as $arg ) {
		if ( 0 === strpos( (string) $arg, '--only=' ) ) {
			$raw = substr( (string) $arg, 7 );
			foreach ( explode( ',', $raw ) as $piece ) {
				$piece = trim( $piece );
				if ( '' !== $piece ) {
					$only_names[] = $piece;
				}
			}
		}
	}
}

$ok   = 0;
$skip = 0;
$fail = 0;

foreach ( $map as $nome => $meta ) {
	if ( $only_names && ! in_array( $nome, $only_names, true ) ) {
		continue;
	}

	$slug    = $meta['slug'];
	$post_id = portal_si_professor_find_existing( '', $nome );
	if ( ! $post_id ) {
		WP_CLI::warning( "Professor não encontrado no WP: {$nome}" );
		++$fail;
		continue;
	}

	// Já tem foto destacada e não pediu --only: não rebaixa.
	if ( ! $only_names && get_post_thumbnail_id( $post_id ) ) {
		WP_CLI::log( "KEEP {$nome}: já tem imagem destacada" );
		++$ok;
		continue;
	}

	$nid = ! empty( $meta['id'] ) ? (string) $meta['id'] : '';
	if ( '' === $nid ) {
		$pessoa = portal_si_integra_fetch_pessoa( $slug );
		if ( is_wp_error( $pessoa ) ) {
			WP_CLI::log( "SKIP {$nome}: {$pessoa->get_error_message()} (iniciais)" );
			++$skip;
			continue;
		}
		$nid = (string) $pessoa['id'];
	}

	$foto = portal_si_integra_download_foto( $nid, $slug );
	if ( is_wp_error( $foto ) ) {
		WP_CLI::log( "SKIP {$nome}: {$foto->get_error_message()} (iniciais)" );
		++$skip;
		continue;
	}

	$att_id = portal_si_integra_attach_foto( $post_id, $foto['path'], 'Foto — ' . $nome );
	if ( is_wp_error( $att_id ) ) {
		WP_CLI::warning( "FAIL {$nome}: {$att_id->get_error_message()}" );
		++$fail;
		continue;
	}

	WP_CLI::log( sprintf( 'OK %s → att #%d (%d bytes)', $nome, $att_id, $foto['bytes'] ) );
	++$ok;
	sleep( 2 );
}

WP_CLI::success( sprintf( 'Fotos Integra: %d com foto, %d sem foto (iniciais), %d falhas.', $ok, $skip, $fail ) );
