<?php
/**
 * Identidade visual: marca-mãe UFCIRJ + logo do curso (BSI).
 *
 * Fontes oficiais:
 * - UFCIRJ: Manual da Marca v1.0 + PNGs em cefet-rj.br/index.php/identidade-visual
 * - BSI: Manual de Identidade Visual do curso (proposta-conceito; raster)
 *
 * Co-branding (sem fundir marcas):
 * - Faixa institucional / rodapé escuro: assinatura UFCIRJ (versão branca).
 * - Navegação / rodapé legal / favicon: símbolo BSI.
 * - Hub institucional: assinatura horizontal BSI.
 *
 * Tipografia e cores do portal (gov.br) permanecem; Montserrat da marca UFCIRJ
 * não substitui as fontes do tema — só aparece dentro dos ficheiros da assinatura.
 *
 * @package Portal_SI_CEFET
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Símbolo isolado do curso (cabeçalho, rodapé legal, login). */
define( 'PORTAL_SI_LOGO_FILE', 'assets/images/logo-si.png' );
/** Assinatura horizontal do curso (hub institucional). */
define( 'PORTAL_SI_LOGO_HORIZONTAL_FILE', 'assets/images/logo-si-horizontal.png' );
/** Favicon / ícone compacto do curso. */
define( 'PORTAL_SI_LOGO_ICON_FILE', 'assets/images/logo-si-icon.png' );

/** Marca-mãe UFCIRJ — sigla colorida (fundos claros). */
define( 'PORTAL_SI_UFCIRJ_MARK_FILE', 'assets/images/ufcirj-mark.png' );
/** Marca-mãe UFCIRJ — sigla branca (fundos escuros). */
define( 'PORTAL_SI_UFCIRJ_MARK_ON_DARK_FILE', 'assets/images/ufcirj-mark-on-dark.png' );
/** UFCIRJ + Campus Maria da Graça (fundos claros). */
define( 'PORTAL_SI_UFCIRJ_CAMPUS_MG_FILE', 'assets/images/ufcirj-campus-mg.png' );
/** UFCIRJ + Campus Maria da Graça (fundos escuros). */
define( 'PORTAL_SI_UFCIRJ_CAMPUS_MG_ON_DARK_FILE', 'assets/images/ufcirj-campus-mg-on-dark.png' );

/**
 * Habilita o campo "Logo" do Personalizador.
 */
function portal_si_brand_setup() {
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 512,
			'width'       => 512,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
}
add_action( 'after_setup_theme', 'portal_si_brand_setup' );

/**
 * Dados do logo (personalizado no painel ou ficheiro do tema).
 *
 * @param string $variant mark|horizontal|icon
 * @return array{url: string, width: int, height: int}
 */
function portal_si_logo( $variant = 'mark' ) {
	$variant = sanitize_key( (string) $variant );
	if ( ! in_array( $variant, array( 'mark', 'horizontal', 'icon' ), true ) ) {
		$variant = 'mark';
	}

	$defaults = array(
		'mark'       => array(
			'file'   => PORTAL_SI_LOGO_FILE,
			'width'  => 512,
			'height' => 501,
		),
		'horizontal' => array(
			'file'   => PORTAL_SI_LOGO_HORIZONTAL_FILE,
			'width'  => 1600,
			'height' => 353,
		),
		'icon'       => array(
			'file'   => PORTAL_SI_LOGO_ICON_FILE,
			'width'  => 192,
			'height' => 192,
		),
	);

	$def  = $defaults[ $variant ];
	$logo = array(
		'url'    => get_template_directory_uri() . '/' . $def['file'],
		'width'  => $def['width'],
		'height' => $def['height'],
	);

	// Personalizador só substitui o símbolo isolado (mark).
	if ( 'mark' === $variant ) {
		$custom_id = (int) get_theme_mod( 'custom_logo' );
		if ( $custom_id ) {
			$src = wp_get_attachment_image_src( $custom_id, 'full' );
			if ( $src ) {
				$logo = array(
					'url'    => $src[0],
					'width'  => (int) $src[1] ? (int) $src[1] : $logo['width'],
					'height' => (int) $src[2] ? (int) $src[2] : $logo['height'],
				);
			}
		}
	}

	return apply_filters( 'portal_si_logo', $logo, $variant );
}

/**
 * Imprime o logo como <img>.
 *
 * @param array $args {
 *     @type string $class   Classes CSS extras.
 *     @type string $alt     Texto alternativo (vazio = decorativo).
 *     @type string $variant mark|horizontal|icon
 * }
 */
function portal_si_the_logo( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'   => '',
			'alt'     => '',
			'variant' => 'mark',
		)
	);
	$logo = portal_si_logo( $args['variant'] );

	printf(
		'<img class="%1$s" src="%2$s" width="%3$d" height="%4$d" alt="%5$s" decoding="async">',
		esc_attr( trim( 'portal-logo ' . $args['class'] ) ),
		esc_url( $logo['url'] ),
		(int) $logo['width'],
		(int) $logo['height'],
		esc_attr( $args['alt'] )
	);
}

/**
 * Ícone da aba: PNG do símbolo enquanto nenhum "Ícone do site" for definido no painel.
 */
function portal_si_brand_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	$logo = portal_si_logo( 'icon' );
	printf(
		'<link rel="icon" type="image/png" href="%s" sizes="192x192">' . "\n",
		esc_url( $logo['url'] )
	);
}
add_action( 'wp_head', 'portal_si_brand_favicon', 5 );
add_action( 'admin_head', 'portal_si_brand_favicon', 5 );
add_action( 'login_head', 'portal_si_brand_favicon', 5 );

/**
 * Tela de login do painel com o logo do curso.
 */
function portal_si_brand_login_logo() {
	$logo = portal_si_logo( 'mark' );
	?>
	<style>
		body.login #login h1 a {
			width: 100%;
			height: 6rem;
			background-image: url("<?php echo esc_url( $logo['url'] ); ?>");
			background-size: contain;
			background-position: center;
			background-repeat: no-repeat;
		}
	</style>
	<?php
}
add_action( 'login_enqueue_scripts', 'portal_si_brand_login_logo' );

add_filter(
	'login_headerurl',
	static function () {
		return home_url( '/' );
	}
);

add_filter(
	'login_headertext',
	static function () {
		return get_bloginfo( 'name' );
	}
);

/**
 * Dados da marca-mãe UFCIRJ (arquivos oficiais DPROV).
 *
 * @param string $variant mark|mark-on-dark|campus-mg|campus-mg-on-dark
 * @return array{url: string, width: int, height: int}
 */
function portal_si_ufcirj_logo( $variant = 'mark-on-dark' ) {
	$variant = sanitize_key( (string) $variant );
	$defaults = array(
		'mark'               => array(
			'file'   => PORTAL_SI_UFCIRJ_MARK_FILE,
			'width'  => 257,
			'height' => 240,
		),
		'mark-on-dark'       => array(
			'file'   => PORTAL_SI_UFCIRJ_MARK_ON_DARK_FILE,
			'width'  => 277,
			'height' => 240,
		),
		'campus-mg'          => array(
			'file'   => PORTAL_SI_UFCIRJ_CAMPUS_MG_FILE,
			'width'  => 520,
			'height' => 156,
		),
		'campus-mg-on-dark'  => array(
			'file'   => PORTAL_SI_UFCIRJ_CAMPUS_MG_ON_DARK_FILE,
			'width'  => 520,
			'height' => 156,
		),
	);
	if ( ! isset( $defaults[ $variant ] ) ) {
		$variant = 'mark-on-dark';
	}
	$def = $defaults[ $variant ];
	$logo = array(
		'url'    => get_template_directory_uri() . '/' . $def['file'],
		'width'  => $def['width'],
		'height' => $def['height'],
	);
	return apply_filters( 'portal_si_ufcirj_logo', $logo, $variant );
}

/**
 * Imprime a marca-mãe UFCIRJ.
 *
 * @param array $args class, alt, variant (mark|mark-on-dark|campus-mg|campus-mg-on-dark).
 */
function portal_si_the_ufcirj_logo( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'class'   => '',
			'alt'     => __( 'UFCIRJ', 'portal-si-cefet' ),
			'variant' => 'mark-on-dark',
		)
	);
	$logo = portal_si_ufcirj_logo( $args['variant'] );

	printf(
		'<img class="%1$s" src="%2$s" width="%3$d" height="%4$d" alt="%5$s" decoding="async">',
		esc_attr( trim( 'portal-ufcirj-logo ' . $args['class'] ) ),
		esc_url( $logo['url'] ),
		(int) $logo['width'],
		(int) $logo['height'],
		esc_attr( $args['alt'] )
	);
}
