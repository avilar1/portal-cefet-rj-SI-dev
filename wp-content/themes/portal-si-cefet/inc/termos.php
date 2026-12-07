<?php
/**
 * Termos de Uso do portal (RN10 / rodapé legal).
 *
 * @package Portal_SI_CEFET
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PORTAL_SI_TERMOS_SLUG', 'termos-de-uso' );
define( 'PORTAL_SI_TERMOS_SEEDED_OPTION', 'portal_si_termos_seeded_v1' );

/**
 * Conteúdo inicial dos Termos de Uso (linguagem simples).
 *
 * @return string
 */
function portal_si_termos_default_content() {
	ob_start();
	?>
	<h2><?php esc_html_e( 'Sobre estes termos', 'portal-si-cefet' ); ?></h2>
	<p><?php esc_html_e( 'Estes termos descrevem as condições de uso do portal do curso de Bacharelado em Sistemas de Informação da UFCIRJ — Campus Maria da Graça. Ao navegar neste site, você concorda com estas condições.', 'portal-si-cefet' ); ?></p>

	<h2><?php esc_html_e( 'Para que serve este portal', 'portal-si-cefet' ); ?></h2>
	<p><?php esc_html_e( 'O portal publica informações institucionais do curso: grade, corpo docente, documentos, notícias, agenda, Fábrica de Software e canais de contato. O conteúdo tem caráter informativo e pode ser atualizado a qualquer momento pela coordenação.', 'portal-si-cefet' ); ?></p>

	<h2><?php esc_html_e( 'O que você pode fazer', 'portal-si-cefet' ); ?></h2>
	<ul>
		<li><?php esc_html_e( 'Consultar páginas e documentos públicos do curso.', 'portal-si-cefet' ); ?></li>
		<li><?php esc_html_e( 'Usar o formulário de contato para dúvidas, parcerias da Fábrica de Software ou outros assuntos legítimos.', 'portal-si-cefet' ); ?></li>
		<li><?php esc_html_e( 'Compartilhar links públicos do portal, desde que o contexto não distorça o conteúdo.', 'portal-si-cefet' ); ?></li>
	</ul>

	<h2><?php esc_html_e( 'O que não é permitido', 'portal-si-cefet' ); ?></h2>
	<ul>
		<li><?php esc_html_e( 'Usar o formulário ou os canais de contato para spam, ofensas, fraude ou qualquer finalidade ilegal.', 'portal-si-cefet' ); ?></li>
		<li><?php esc_html_e( 'Tentar acessar áreas restritas, interferir no funcionamento do site ou coletar dados de forma automatizada abusiva.', 'portal-si-cefet' ); ?></li>
		<li><?php esc_html_e( 'Apresentar o conteúdo do portal como se fosse de outra instituição ou com sentido diferente do publicado.', 'portal-si-cefet' ); ?></li>
	</ul>

	<h2><?php esc_html_e( 'Conteúdo e responsabilidade', 'portal-si-cefet' ); ?></h2>
	<p><?php esc_html_e( 'Nos esforçamos para manter as informações corretas e atualizadas. Ainda assim, horários, editais, calendários e links externos podem mudar. Em caso de divergência, prevalecem os documentos oficiais da instituição e os canais da coordenação.', 'portal-si-cefet' ); ?></p>
	<p><?php esc_html_e( 'Links para sites de terceiros (SISU, Lattes, Integra, serviços acadêmicos e outros) abrem em ambientes externos, sob as regras daqueles serviços.', 'portal-si-cefet' ); ?></p>

	<h2><?php esc_html_e( 'Propriedade intelectual', 'portal-si-cefet' ); ?></h2>
	<p><?php esc_html_e( 'Textos, marcas, logos e materiais do portal pertencem à UFCIRJ / curso de Sistemas de Informação ou a quem constar na atribuição. Reproduções devem respeitar a legislação aplicável e a finalidade educacional ou informativa.', 'portal-si-cefet' ); ?></p>

	<h2><?php esc_html_e( 'Privacidade e cookies', 'portal-si-cefet' ); ?></h2>
	<p>
		<?php
		echo wp_kses_post(
			sprintf(
				/* translators: %s: link to privacy policy */
				__( 'O tratamento de dados pessoais e o uso de cookies estão descritos na %s.', 'portal-si-cefet' ),
				'<a href="' . esc_url( portal_si_page_url( 'politica-de-privacidade' ) ) . '">' . esc_html__( 'Política de Privacidade', 'portal-si-cefet' ) . '</a>'
			)
		);
		?>
	</p>

	<h2><?php esc_html_e( 'Atualizações destes termos', 'portal-si-cefet' ); ?></h2>
	<p><?php esc_html_e( 'Podemos atualizar estes termos quando o portal ou a legislação exigir. A versão publicada nesta página é a que vale a partir da data de publicação.', 'portal-si-cefet' ); ?></p>

	<h2><?php esc_html_e( 'Contato', 'portal-si-cefet' ); ?></h2>
	<p>
		<?php
		echo wp_kses_post(
			sprintf(
				/* translators: %s: link to contact page */
				__( 'Dúvidas sobre o uso do portal: use a %s ou os canais oficiais da coordenação.', 'portal-si-cefet' ),
				'<a href="' . esc_url( portal_si_page_url( 'contato' ) ) . '">' . esc_html__( 'página de Contato', 'portal-si-cefet' ) . '</a>'
			)
		);
		?>
	</p>
	<?php
	return ob_get_clean();
}

/**
 * Verifica se a página já tem o texto padrão do tema.
 *
 * @param WP_Post|null $post Post.
 * @return bool
 */
function portal_si_termos_page_has_theme_content( $post ) {
	if ( ! $post instanceof WP_Post ) {
		return false;
	}

	return false !== strpos( (string) $post->post_content, 'Sobre estes termos' );
}

/**
 * Páginas candidatas (slug canônico ou sufixos -2, -3…).
 *
 * @return int[]
 */
function portal_si_termos_collect_page_ids() {
	$all = get_posts(
		array(
			'post_type'              => 'page',
			'post_status'            => array( 'publish', 'draft', 'private' ),
			'posts_per_page'         => 50,
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'orderby'                => 'ID',
			'order'                  => 'ASC',
		)
	);

	$prefix = PORTAL_SI_TERMOS_SLUG;
	$ids    = array();

	foreach ( $all as $post ) {
		if ( ! $post instanceof WP_Post ) {
			continue;
		}
		if ( $post->post_name === $prefix || 0 === strpos( $post->post_name, $prefix . '-' ) ) {
			$ids[] = (int) $post->ID;
		}
	}

	return $ids;
}

/**
 * Resolve a página publicada de Termos de Uso.
 *
 * @return int|null
 */
function portal_si_termos_resolve_page_id() {
	$page_id = portal_si_get_page_id_by_slug( PORTAL_SI_TERMOS_SLUG );
	if ( $page_id ) {
		return $page_id;
	}

	$candidates = portal_si_termos_collect_page_ids();
	$best_id    = null;
	$best_score = -1;

	foreach ( $candidates as $candidate_id ) {
		$post = get_post( $candidate_id );
		if ( ! $post instanceof WP_Post || 'publish' !== $post->post_status ) {
			continue;
		}

		$score = 0;
		if ( portal_si_termos_page_has_theme_content( $post ) ) {
			$score += 100;
		} elseif ( function_exists( 'portal_si_post_has_meaningful_content' ) && portal_si_post_has_meaningful_content( $post ) ) {
			$score += 10;
		}
		if ( PORTAL_SI_TERMOS_SLUG === $post->post_name ) {
			$score += 50;
		}

		if ( $score > $best_score ) {
			$best_score = $score;
			$best_id    = $candidate_id;
		}
	}

	return $best_id ? $best_id : null;
}

/**
 * Seed e consolidação da página Termos de Uso.
 */
function portal_si_seed_termos_page() {
	if ( get_option( PORTAL_SI_TERMOS_SEEDED_OPTION ) ) {
		return;
	}

	if ( ! function_exists( 'portal_si_ensure_page' ) ) {
		return;
	}

	$page_id = portal_si_termos_resolve_page_id();
	if ( ! $page_id ) {
		$page_id = portal_si_ensure_page(
			__( 'Termos de Uso', 'portal-si-cefet' ),
			PORTAL_SI_TERMOS_SLUG
		);
	}

	if ( ! $page_id ) {
		return;
	}

	$page = get_post( $page_id );
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	if ( PORTAL_SI_TERMOS_SLUG !== $page->post_name ) {
		wp_update_post(
			array(
				'ID'        => $page_id,
				'post_name' => PORTAL_SI_TERMOS_SLUG,
			)
		);
	}

	if ( ! portal_si_termos_page_has_theme_content( $page ) ) {
		wp_update_post(
			array(
				'ID'           => $page_id,
				'post_content' => portal_si_termos_default_content(),
			)
		);
	}

	foreach ( portal_si_termos_collect_page_ids() as $duplicate_id ) {
		if ( (int) $duplicate_id === (int) $page_id ) {
			continue;
		}
		$duplicate = get_post( $duplicate_id );
		if ( ! $duplicate instanceof WP_Post || 'publish' !== $duplicate->post_status ) {
			continue;
		}
		if ( function_exists( 'portal_si_post_has_meaningful_content' ) && ! portal_si_post_has_meaningful_content( $duplicate ) ) {
			wp_trash_post( (int) $duplicate_id );
		}
	}

	update_option( PORTAL_SI_TERMOS_SEEDED_OPTION, 1 );
}
add_action( 'after_setup_theme', 'portal_si_seed_termos_page', 28 );
