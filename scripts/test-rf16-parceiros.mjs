/**
 * Smoke test RF16 — canal de parceiros (formulário + CTA + destino).
 * Uso: node scripts/test-rf16-parceiros.mjs [baseUrl]
 * Padrão: http://localhost:8080
 */
const base = (process.argv[2] || 'http://localhost:8080').replace(/\/$/, '');

let passed = 0;
let failed = 0;
const failures = [];

function assert(cond, label) {
	if (cond) {
		passed += 1;
		console.log(`PASS  ${label}`);
	} else {
		failed += 1;
		failures.push(label);
		console.log(`FAIL  ${label}`);
	}
}

async function fetchText(path) {
	const res = await fetch(`${base}${path}`, {
		redirect: 'follow',
		headers: { 'User-Agent': 'portal-si-rf16-test/1.0' },
	});
	const text = await res.text();
	return { res, text };
}

function extractNonce(html) {
	const m = html.match(/name="portal_si_contato_nonce"[^>]*value="([^"]+)"/)
		|| html.match(/value="([^"]+)"[^>]*name="portal_si_contato_nonce"/);
	return m ? m[1] : '';
}

async function main() {
	console.log(`RF16 smoke — ${base}\n`);

	const contato = await fetchText('/contato/?assunto=parceria');
	assert(contato.res.ok, 'GET /contato/?assunto=parceria → 200');
	assert(/name="portal_si_contato_form"/.test(contato.text), 'formulário de contato presente');
	assert(
		/value="parceria"[^>]*selected|selected[^>]*value="parceria"/.test(contato.text),
		'assunto «parceria» pré-selecionado'
	);
	assert(/Cocsi@cefet-rj\.br/i.test(contato.text), 'e-mail Cocsi visível na página Contato');
	assert(/Solicitar parceria/i.test(contato.text), 'CTA Solicitar parceria na seção Contato');
	assert(/id="formulario-contato"/.test(contato.text), 'âncora #formulario-contato');

	const fabrica = await fetchText('/fabrica-de-software/');
	assert(fabrica.res.ok, 'GET /fabrica-de-software/ → 200');
	assert(/assunto=parceria/.test(fabrica.text), 'CTA Fábrica aponta ?assunto=parceria');
	assert(/Cocsi@cefet-rj\.br/i.test(fabrica.text), 'e-mail Cocsi na Fábrica');
	assert(/Solicitar parceria/i.test(fabrica.text), 'botão Solicitar parceria na Fábrica');

	const nonce = extractNonce(contato.text);
	assert(Boolean(nonce), 'nonce do formulário obtido');

	if (nonce) {
		const body = new URLSearchParams({
			portal_si_contato_form: '1',
			portal_si_contato_nonce: nonce,
			portal_si_nome: 'Teste Automatizado RF16',
			portal_si_email: 'teste.rf16@example.com',
			portal_si_assunto: 'parceria',
			portal_si_mensagem: 'Mensagem de teste automatizado do canal de parceiros RF16. Organização Exemplo.',
			portal_si_consent: '1',
		});

		const postRes = await fetch(`${base}/contato/`, {
			method: 'POST',
			redirect: 'manual',
			headers: {
				'Content-Type': 'application/x-www-form-urlencoded',
				'User-Agent': 'portal-si-rf16-test/1.0',
			},
			body,
		});

		const loc = postRes.headers.get('location') || '';
		assert(
			[302, 303].includes(postRes.status) || postRes.status === 200,
			`POST formulário responde (status ${postRes.status})`
		);
		assert(
			/contato=(ok|ok-demo)/.test(loc) || /contato=(ok|ok-demo)/.test(await postRes.text().catch(() => '')),
			'POST redireciona/confirma sucesso (ok ou ok-demo)'
		);
		if (loc) {
			assert(/ref=/.test(loc), 'resposta inclui referência (ref=)');
			console.log(`      redirect → ${loc}`);
		}
	}

	console.log(`\nResultado: ${passed} pass, ${failed} fail`);
	if (failures.length) {
		console.log('Falhas:');
		for (const f of failures) console.log(` - ${f}`);
		process.exit(1);
	}
}

main().catch((err) => {
	console.error(err);
	process.exit(1);
});
