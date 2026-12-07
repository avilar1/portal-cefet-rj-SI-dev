<?php
/**
 * Funções do tema Portal SI UFCIRJ.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PORTAL_SI_CEFET_VERSION', '0.9.6' );

require_once get_template_directory() . '/inc/brand.php';
require_once get_template_directory() . '/inc/seed-ia.php';
require_once get_template_directory() . '/inc/seed-editorial.php';
require_once get_template_directory() . '/inc/comments-policy.php';
require_once get_template_directory() . '/inc/evento.php';
require_once get_template_directory() . '/inc/noticia.php';
require_once get_template_directory() . '/inc/galeria.php';
require_once get_template_directory() . '/inc/institucional.php';
require_once get_template_directory() . '/inc/sobre.php';
require_once get_template_directory() . '/inc/calendario-admin.php';
require_once get_template_directory() . '/inc/calendario.php';
require_once get_template_directory() . '/inc/ingresso.php';
require_once get_template_directory() . '/inc/grade-curricular.php';
require_once get_template_directory() . '/inc/disciplina.php';
require_once get_template_directory() . '/inc/fluxo.php';
require_once get_template_directory() . '/inc/vida-estudantil.php';
require_once get_template_directory() . '/inc/documentos.php';
require_once get_template_directory() . '/inc/documentos-admin.php';
require_once get_template_directory() . '/inc/infraestrutura.php';
require_once get_template_directory() . '/inc/professor.php';
require_once get_template_directory() . '/inc/professor-import.php';
require_once get_template_directory() . '/inc/projeto.php';
require_once get_template_directory() . '/inc/iniciacao.php';
require_once get_template_directory() . '/inc/pesquisa-hub.php';
require_once get_template_directory() . '/inc/tcc.php';
require_once get_template_directory() . '/inc/fabrica-software.php';
require_once get_template_directory() . '/inc/fabrica-projeto.php';
require_once get_template_directory() . '/inc/fabrica-admin.php';
require_once get_template_directory() . '/inc/contato.php';
require_once get_template_directory() . '/inc/contato-admin.php';
require_once get_template_directory() . '/inc/coming-soon.php';
require_once get_template_directory() . '/inc/lgpd.php';
require_once get_template_directory() . '/inc/termos.php';
require_once get_template_directory() . '/inc/breadcrumbs.php';
require_once get_template_directory() . '/inc/search.php';
require_once get_template_directory() . '/inc/home.php';
require_once get_template_directory() . '/inc/nav.php';
require_once get_template_directory() . '/inc/fonts.php';
require_once get_template_directory() . '/inc/design-system.php';
require_once get_template_directory() . '/inc/ds-components.php';
require_once get_template_directory() . '/inc/a11y.php';
require_once get_template_directory() . '/inc/duvidas.php';

/**
 * Suporte a recursos usados nas próximas etapas (título, thumbnails, HTML5).
 */
function portal_si_cefet_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_post_type_support( 'page', 'excerpt' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu principal', 'portal-si-cefet' ),
			'footer'  => __( 'Menu rodapé', 'portal-si-cefet' ),
		)
	);
}
add_action( 'after_setup_theme', 'portal_si_cefet_setup' );

/**
 * Classe no body para estilos da home.
 *
 * @param string[] $classes Classes do body.
 * @return string[]
 */
function portal_si_cefet_body_classes( $classes ) {
	if ( is_front_page() ) {
		$classes[] = 'portal-is-home';
	}
	if ( is_page( 'agenda-e-eventos' ) ) {
		$classes[] = 'portal-is-agenda';
	}
	if ( ( is_home() && ! is_front_page() ) || is_singular( 'post' ) || is_category() || is_tag() || is_author() || is_date() ) {
		$classes[] = 'portal-is-noticias';
	}
	if ( is_page( PORTAL_SI_INSTITUCIONAL_HUB_SLUG ) ) {
		$classes[] = 'portal-is-institucional-hub';
	}
	if ( is_page( PORTAL_SI_SOBRE_SLUG ) ) {
		$classes[] = 'portal-is-sobre';
	}
	if ( is_page( PORTAL_SI_CALENDARIO_SLUG ) ) {
		$classes[] = 'portal-is-calendario';
	}
	if ( is_page( PORTAL_SI_INGRESSO_SLUG ) ) {
		$classes[] = 'portal-is-ingresso';
	}
	if ( is_page( PORTAL_SI_DOCUMENTOS_SLUG ) ) {
		$classes[] = 'portal-is-documentos';
	}
	if ( is_page( PORTAL_SI_INFRAESTRUTURA_SLUG ) ) {
		$classes[] = 'portal-is-infraestrutura';
	}
	if ( is_page( PORTAL_SI_CONTATO_SLUG ) ) {
		$classes[] = 'portal-is-contato';
	}
	return $classes;
}
add_filter( 'body_class', 'portal_si_cefet_body_classes' );

/**
 * Folhas de estilo e scripts do tema.
 */
function portal_si_cefet_scripts() {
	wp_enqueue_style(
		'portal-si-cefet-style',
		get_stylesheet_uri(),
		array( 'portal-si-cefet-font-rawline', 'portal-si-cefet-font-raleway', 'portal-si-ds-tokens' ),
		PORTAL_SI_CEFET_VERSION
	);

	wp_enqueue_style(
		'portal-si-cefet-layout',
		get_template_directory_uri() . '/assets/css/home.css',
		array( 'portal-si-cefet-style', 'portal-si-ds-compat' ),
		PORTAL_SI_CEFET_VERSION
	);

	wp_enqueue_style(
		'portal-si-pages',
		get_template_directory_uri() . '/assets/css/pages.css',
		array( 'portal-si-cefet-layout' ),
		PORTAL_SI_CEFET_VERSION
	);

	wp_enqueue_style(
		'portal-si-noticias',
		get_template_directory_uri() . '/assets/css/noticias.css',
		array( 'portal-si-pages' ),
		PORTAL_SI_CEFET_VERSION
	);

	wp_enqueue_script(
		'portal-si-cefet-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		PORTAL_SI_CEFET_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'portal_si_cefet_scripts' );

/**
 * Migração única: excerpts de páginas que ainda citam CEFET no presente
 * passam a usar o intro_default do tema (UFCIRJ). Deploy Oracle novo não depende
 * disto (excerpt vazio → seed limpo); cobre instâncias já seedadas.
 */
function portal_si_maybe_refresh_ufcirj_excerpts() {
	if ( get_option( 'portal_si_ufcirj_excerpts_v1' ) ) {
		return;
	}

	$map = array(
		'institucional'              => 'portal_si_institucional_config',
		'ingresso'                   => 'portal_si_ingresso_config',
		'infraestrutura'             => 'portal_si_infraestrutura_config',
		'documentos-institucionais'  => 'portal_si_documentos_config',
		'grade-curricular'           => 'portal_si_grade_config',
		'fabrica-de-software'        => 'portal_si_fabrica_config',
	);

	foreach ( $map as $slug => $config_fn ) {
		if ( ! function_exists( $config_fn ) || ! function_exists( 'portal_si_get_page_id_by_slug' ) ) {
			continue;
		}
		$page_id = portal_si_get_page_id_by_slug( $slug );
		if ( ! $page_id ) {
			continue;
		}
		$page = get_post( $page_id );
		if ( ! $page ) {
			continue;
		}
		$excerpt = trim( (string) $page->post_excerpt );
		if ( '' === $excerpt || false === stripos( $excerpt, 'CEFET' ) ) {
			continue;
		}
		$config = call_user_func( $config_fn );
		$intro  = ( is_array( $config ) && isset( $config['intro_default'] ) )
			? (string) $config['intro_default']
			: '';
		if ( '' === $intro || false !== stripos( $intro, 'CEFET' ) ) {
			continue;
		}
		wp_update_post(
			array(
				'ID'           => $page_id,
				'post_excerpt' => $intro,
			)
		);
	}

	update_option( 'portal_si_ufcirj_excerpts_v1', 1 );
}
add_action( 'after_setup_theme', 'portal_si_maybe_refresh_ufcirj_excerpts', 40 );
