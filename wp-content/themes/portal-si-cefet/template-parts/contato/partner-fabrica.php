<?php
/**
 * Parcerias Fábrica — âncora #parceria-fabrica (RF16).
 *
 * @package Portal_SI_CEFET
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$block = portal_si_contato_fabrica_block();
if ( empty( $block['title'] ) ) {
	return;
}

$anchor = ! empty( $block['anchor'] ) ? sanitize_title( (string) $block['anchor'] ) : 'parceria-fabrica';
$slug   = ! empty( $block['fabrica_slug'] ) ? (string) $block['fabrica_slug'] : 'fabrica-de-software';
$fabrica_url = portal_si_page_url( $slug );

$email = function_exists( 'portal_si_fabrica_partner_email' ) ? portal_si_fabrica_partner_email() : '';
$form_url = function_exists( 'portal_si_fabrica_partner_contact_url' )
	? portal_si_fabrica_partner_contact_url()
	: ( portal_si_page_url( PORTAL_SI_CONTATO_SLUG ) . '?assunto=parceria#formulario-contato' );
?>
<section class="portal-contato-fabrica" id="<?php echo esc_attr( $anchor ); ?>" aria-labelledby="portal-contato-fabrica-title">
	<div class="portal-contato-fabrica__inner">
		<h2 id="portal-contato-fabrica-title" class="portal-contato-fabrica__title"><?php echo esc_html( (string) $block['title'] ); ?></h2>
		<?php if ( ! empty( $block['text'] ) ) : ?>
			<p class="portal-contato-fabrica__text"><?php echo esc_html( (string) $block['text'] ); ?></p>
		<?php endif; ?>
		<div class="portal-contato-fabrica__actions">
			<?php if ( $form_url ) : ?>
				<a class="portal-btn portal-btn--primary" href="<?php echo esc_url( $form_url ); ?>">
					<?php esc_html_e( 'Solicitar parceria', 'portal-si-cefet' ); ?>
				</a>
			<?php endif; ?>
			<?php if ( $fabrica_url ) : ?>
				<a class="portal-btn portal-btn--secondary" href="<?php echo esc_url( $fabrica_url ); ?>">
					<?php esc_html_e( 'Sobre a Fábrica de Software', 'portal-si-cefet' ); ?>
				</a>
			<?php endif; ?>
			<?php if ( $email && is_email( $email ) ) : ?>
				<a class="portal-btn portal-btn--secondary" href="<?php echo esc_url( 'mailto:' . $email ); ?>">
					<?php esc_html_e( 'E-mail para parcerias', 'portal-si-cefet' ); ?>
				</a>
			<?php endif; ?>
		</div>
		<div class="portal-contato-fabrica__note">
			<p>
				<?php
				echo wp_kses_post(
					sprintf(
						/* translators: 1: link to form, 2: email */
						__( 'Canal de parceiros (RF16): use o %1$s com o assunto «Parceria — Fábrica de Software» (mensagens vão para %2$s) ou o e-mail direto.', 'portal-si-cefet' ),
						'<a href="' . esc_url( $form_url ) . '">' . esc_html__( 'formulário', 'portal-si-cefet' ) . '</a>',
						$email && is_email( $email ) ? '<strong>' . esc_html( $email ) . '</strong>' : esc_html__( 'a coordenação', 'portal-si-cefet' )
					)
				);
				?>
			</p>
		</div>
	</div>
</section>
