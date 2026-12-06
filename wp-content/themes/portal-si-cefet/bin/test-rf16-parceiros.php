<?php
/**
 * Asserções PHP do RF16 — canal de parceiros.
 *
 * docker compose exec -T wordpress php wp-content/themes/portal-si-cefet/bin/test-rf16-parceiros.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	require_once dirname( __DIR__, 4 ) . '/wp-load.php';
}

$fail = 0;
$pass = 0;

/**
 * @param bool   $cond  Condição.
 * @param string $label Rótulo.
 */
function portal_si_rf16_ok( $cond, $label ) {
	global $fail, $pass;
	if ( $cond ) {
		++$pass;
		echo "PASS  $label\n";
	} else {
		++$fail;
		echo "FAIL  $label\n";
	}
}

if ( ! function_exists( 'portal_si_contato_form_recipient' ) ) {
	fwrite( STDERR, "FAIL  tema/funções RF16 não carregados (tema ativo?)\n" );
	exit( 1 );
}

$partner  = portal_si_fabrica_partner_email();
$parceria = portal_si_contato_form_recipient( 'parceria' );
$duvida   = portal_si_contato_form_recipient( 'duvida' );
$cta      = portal_si_fabrica_partner_contact_url();
$subjects = portal_si_contato_form_subjects();

echo "partner_email=$partner\n";
echo "recipient_parceria=$parceria\n";
echo "recipient_duvida=$duvida\n";
echo "cta_url=$cta\n\n";

portal_si_rf16_ok( is_email( $partner ), 'e-mail de parceria válido' );
portal_si_rf16_ok( false !== stripos( $partner, 'cocsi@cefet-rj.br' ), 'e-mail de parceria é Cocsi@cefet-rj.br' );
portal_si_rf16_ok( false !== stripos( $parceria, 'cocsi@cefet-rj.br' ), 'assunto parceria → Cocsi' );
portal_si_rf16_ok( is_email( $duvida ), 'assunto dúvida → e-mail válido' );
portal_si_rf16_ok(
	0 !== strcasecmp( (string) $duvida, (string) $parceria ),
	'assunto dúvida não usa o mesmo destino que parceria'
);
portal_si_rf16_ok( false !== strpos( $cta, 'assunto=parceria' ), 'CTA contém assunto=parceria' );
portal_si_rf16_ok( false !== strpos( $cta, 'formulario-contato' ), 'CTA aponta #formulario-contato' );
portal_si_rf16_ok( isset( $subjects['parceria'] ), 'assunto parceria registrado' );

echo "\nResultado PHP: $pass pass, $fail fail\n";
exit( $fail > 0 ? 1 : 0 );
