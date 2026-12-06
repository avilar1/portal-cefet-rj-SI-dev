/**
 * Gera MSPDI para Project Libre — Portal SI CEFET/RJ (FS II).
 *
 * Inclui: EAP, FS, nivelamento, baseline, caminho crítico, % concluído
 * e custos realísticos (Charter / Business Case Parte II):
 *   Gerente R$130/h (140 h) · Devs R$100/h (420 h) · TI R$110/h (16 h)
 *   Coordenação R$100/h (48+16+4 h) · Hospedagem R$800 · Contingência 15% R$10.434
 *   Total implantação ≈ R$ 79.994
 *
 * Uso: node generate-mspdi.mjs
 */
import fs from "node:fs";
import path from "node:path";
import { fileURLToPath } from "node:url";

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const OUT = path.join(__dirname, "cronograma-portal-si-fs2.xml");
const STATUS = "2026-11-26";
const STATUS_DATE = `${STATUS}T17:00:00`;
const PROJECT_START = "2026-08-25";

/** Recursos de trabalho — tarifas realísticas (Charter §2.1) */
const RESOURCES = [
	{ id: 1, name: "Yago (Gerente)", initials: "YA", rate: 130, budgetHours: 140 },
	{ id: 2, name: "Mauro", initials: "MA", rate: 100, budgetPool: "dev" },
	{ id: 3, name: "Caleb", initials: "CA", rate: 100, budgetPool: "dev" },
	{ id: 4, name: "Nicolas", initials: "NI", rate: 100, budgetPool: "dev" },
	{ id: 5, name: "Equipe", initials: "EQ", rate: 100, budgetPool: "dev" },
	{ id: 6, name: "Coordenação", initials: "CO", rate: 100 },
	{ id: 7, name: "TI Infra", initials: "TI", rate: 110 }
];
const DEV_BUDGET_HOURS = 420; /* 3 desenvolvedores — Charter */

/**
 * Folhas: duration = dias úteis; owner = recurso principal; extras = [{id, hours}]
 * fixedCost = custo fixo (R$); costOnly = tarefa só de custo (sem esforço de calendário)
 */
const RAW = [
	{
		id: "proj", name: "Portal SI CEFET/RJ — FS II", summary: true,
		notes: "Status 26/11/2026. Custos = valores realísticos do Charter/BC II (~R$ 80 mil implantação). Desembolso real acadêmico = R$ 0. M2 04/12; M3 07/12 (útil 08/12)."
	},

	{ id: "sum-s0", name: "S0 — Fundação (tarefas)", summary: true, notes: "Charter, Gantt e revisão. Marco M1." },
	{ id: "s0-charter", name: "Tarefa: redigir Project Charter HTML", duration: 3, deps: [], owner: 1, progress: 100, baseline_start: "2026-08-25", baseline_end: "2026-08-28" },
	{ id: "s0-gantt", name: "Tarefa: Gantt interativo + backlog", duration: 2, deps: ["s0-charter"], owner: 1, progress: 100, baseline_start: "2026-08-27", baseline_end: "2026-08-29" },
	{ id: "s0-review", name: "Tarefa: revisão equipe (4 pessoas)", duration: 1, deps: ["s0-gantt"], owner: 5, progress: 100, baseline_start: "2026-08-30", baseline_end: "2026-09-02" },
	{ id: "m1-charter", name: "Marco M1 — entrega Charter ao professor", duration: 0, deps: ["s0-review"], owner: 1, progress: 100, milestone: true, snet: "2026-09-03", extras: [{ id: 6, hours: 8 }], baseline_start: "2026-09-03", baseline_end: "2026-09-03", notes: "Aceite acadêmico da fundação. Coordenação: validação (8 h)." },

	{ id: "sum-s1", name: "S1 — Institucional (tarefas)", summary: true },
	{ id: "s1-rf07", name: "Tarefa: RF07 Vida estudantil", duration: 3, deps: ["m1-charter"], owner: 2, progress: 100, baseline_start: "2026-09-04", baseline_end: "2026-09-15" },
	{ id: "s1-rf03-done", name: "Tarefa: RF03 Grade — estrutura/PPC no painel", duration: 4, deps: ["s1-rf07"], owner: 2, progress: 100, notes: "Entregue. Validação/ementas na contingência.", baseline_start: "2026-09-04", baseline_end: "2026-09-18" },
	{ id: "s1-rf26", name: "Tarefa: RF26 Fluxo de disciplinas", duration: 3, deps: ["s1-rf03-done"], owner: 2, progress: 100, baseline_start: "2026-09-08", baseline_end: "2026-09-18" },
	{ id: "s1-rf21", name: "Tarefa: RF21 Galeria multimídia", duration: 3, deps: ["m1-charter"], owner: 4, progress: 100, baseline_start: "2026-09-10", baseline_end: "2026-09-18" },
	{ id: "s1-content-done", name: "Tarefa: coleta inicial grade/docentes", duration: 8, deps: ["m1-charter"], owner: 1, progress: 100, extras: [{ id: 6, hours: 20 }], baseline_start: "2026-09-04", baseline_end: "2026-09-18", notes: "Lote inicial entregue. Coordenação: apoio à validação de conteúdo (20 h)." },

	{ id: "sum-s2", name: "S2 — P&E e Docentes (tarefas)", summary: true },
	{ id: "s2-rf09", name: "Tarefa: RF09 Projetos pesquisa", duration: 3, deps: ["s1-rf26", "s1-content-done"], owner: 3, progress: 100, baseline_start: "2026-09-19", baseline_end: "2026-10-03" },
	{ id: "s2-rf10", name: "Tarefa: RF10 Iniciação científica", duration: 2, deps: ["s2-rf09"], owner: 3, progress: 100, baseline_start: "2026-09-19", baseline_end: "2026-10-03" },
	{ id: "s2-rf11-done", name: "Tarefa: RF11 Hub P&E — listagens", duration: 4, deps: ["s2-rf10"], owner: 3, progress: 100, notes: "Listagens ok. Convênios na contingência.", baseline_start: "2026-09-19", baseline_end: "2026-10-03" },
	{ id: "s2-pop-done", name: "Tarefa: população docente — lote inicial", duration: 3, deps: ["s2-rf11-done"], owner: 3, progress: 100, baseline_start: "2026-09-22", baseline_end: "2026-10-03" },

	{ id: "sum-s3", name: "S3 — Fábrica e Serviços (tarefas)", summary: true },
	{ id: "s3-rf25-done", name: "Tarefa: RF25 Repositório TCC — busca/página/PDF", duration: 8, deps: ["s2-pop-done"], owner: 4, progress: 100, notes: "Funcionalidade ok. Lista real na contingência.", baseline_start: "2026-10-04", baseline_end: "2026-10-18" },

	{ id: "sum-s4", name: "S4 — Transversal (tarefas)", summary: true },
	{ id: "s4-rf28-done", name: "Tarefa: RF28 Ouvidoria — formulário base", duration: 4, deps: ["s3-rf25-done"], owner: 4, progress: 100, baseline_start: "2026-10-19", baseline_end: "2026-11-02" },
	{ id: "s4-rf30-done", name: "Tarefa: RF30–32 Admin, perfis e menus", duration: 6, deps: ["s3-rf25-done"], owner: 1, progress: 100, baseline_start: "2026-10-19", baseline_end: "2026-11-02" },
	{ id: "s4-rf33-done", name: "Tarefa: RF33 Busca global — indexação", duration: 5, deps: ["s3-rf25-done"], owner: 2, progress: 100, baseline_start: "2026-10-19", baseline_end: "2026-11-02" },
	{ id: "s4-rf34-done", name: "Tarefa: RF34 Sitemap / SEO — base", duration: 3, deps: ["s4-rf33-done"], owner: 2, progress: 100, baseline_start: "2026-10-22", baseline_end: "2026-11-02" },
	{ id: "s4-rnf-done", name: "Tarefa: RNF A11y, LGPD, performance — checklist", duration: 5, deps: ["s3-rf25-done"], owner: 5, progress: 100, baseline_start: "2026-10-19", baseline_end: "2026-11-02" },
	{ id: "s4-pop-done", name: "Tarefa: população dados — segundo lote", duration: 4, deps: ["s4-rnf-done"], owner: 5, progress: 100, baseline_start: "2026-10-19", baseline_end: "2026-11-02" },

	{ id: "sum-s5", name: "S5 — Go-live Oracle (tarefas + caminho crítico)", summary: true, critical: true, notes: "CP do aceite operacional M2. Baseline go-live 15/11; vigente 04/12." },
	{ id: "buf-gap-nov", name: "Tarefa: pausa técnica — demandas externas", duration: 9, deps: ["s4-rf34-done", "s4-rf30-done", "s4-rf28-done", "s4-pop-done"], owner: 1, progress: 100, snet: "2026-11-05", notes: "Janela real 05–17/11. Explica variação vs. baseline." },
	{ id: "s5-prep", name: "Tarefa: preparar VM Oracle (padrão homologação)", duration: 6, deps: ["buf-gap-nov"], owner: 1, progress: 70, critical: true, snet: "2026-11-19", notes: "ANDAMENTO em 26/11 (~70%). Até onde o projeto chegou no caminho crítico.", baseline_start: "2026-11-03", baseline_end: "2026-11-05" },
	{ id: "s5-deploy", name: "Tarefa: publicar na Oracle Always Free", duration: 3, deps: ["s5-prep"], owner: 1, progress: 0, critical: true, baseline_start: "2026-11-03", baseline_end: "2026-11-08" },
	{ id: "s5-test", name: "Tarefa: teste do portal publicado", duration: 2, deps: ["s5-deploy"], owner: 2, progress: 0, critical: true, notes: "Mauro; Equipe na apresentação.", baseline_start: "2026-11-03", baseline_end: "2026-11-10" },
	{ id: "s5-cred", name: "Tarefa: credenciais + treinamento/handover professores", duration: 2, deps: ["s5-deploy"], owner: 1, progress: 0, critical: true, extras: [{ id: 6, hours: 16 }], notes: "Inclui 16 h de treinamento/handover (Charter).", baseline_start: "2026-11-12", baseline_end: "2026-11-14" },
	{ id: "m2-product", name: "Marco M2 — go-live Oracle + credenciais", duration: 0, deps: ["s5-cred", "s5-test"], owner: 1, progress: 0, milestone: true, critical: true, snet: "2026-12-04", extras: [{ id: 6, hours: 16 }], notes: "Aceite operacional. Coordenação: validação/governança restante + divulgação (16 h).", baseline_start: "2026-11-15", baseline_end: "2026-11-15" },

	{ id: "sum-s6", name: "S6 — Entrega acadêmica (tarefas)", summary: true },
	{ id: "s6-doc", name: "Tarefa: documentar DEPLOY e BACKUP desta publicação", duration: 2, deps: ["s5-cred"], owner: 1, progress: 0, notes: "Após credenciais.", baseline_start: "2026-11-16", baseline_end: "2026-11-25" },
	{ id: "s6-pres", name: "Tarefa: apresentação da disciplina (Libre + demo)", duration: 6, deps: ["s5-prep"], owner: 5, progress: 25, snet: "2026-11-26", notes: "Em andamento (26/11). Equipe ≠ Yago no deploy.", baseline_start: "2026-11-23", baseline_end: "2026-11-29" },
	{ id: "m3-academic", name: "Marco M3 — entrega acadêmica", duration: 0, deps: ["s6-pres", "m2-product", "s6-doc"], owner: 1, progress: 0, milestone: true, snet: "2026-12-07", extras: [{ id: 6, hours: 8 }], notes: "Alvo 07/12 (domingo) → útil 08/12. Coordenação: aceite (8 h).", baseline_start: "2026-11-30", baseline_end: "2026-11-30" },

	{ id: "sum-buf", name: "Contingência — residual pós-go-live (tarefas)", summary: true, notes: "Filas por responsável. Não bloqueiam M2. Insumo externo." },
	{ id: "s1-rf03-pause", name: "Tarefa paralisada: RF03 validação coordenação / ementas", duration: 2, deps: ["m2-product", "s5-test"], owner: 2, progress: 0, notes: "Aguarda coordenação." },
	{ id: "s3-rf23-pause", name: "Tarefa paralisada: RF23 Serviços acadêmicos", duration: 2, deps: ["s1-rf03-pause"], owner: 2, progress: 0, baseline_start: "2026-10-04", baseline_end: "2026-10-18" },
	{ id: "s3-rf24-pause", name: "Tarefa paralisada: RF24 Ferramentas digitais", duration: 2, deps: ["s3-rf23-pause"], owner: 2, progress: 0, baseline_start: "2026-10-04", baseline_end: "2026-10-18" },
	{ id: "s4-rf33-pause", name: "Tarefa paralisada: RF33 cobertura residual da busca", duration: 2, deps: ["s3-rf24-pause"], owner: 2, progress: 0 },
	{ id: "s4-rf34-pause", name: "Tarefa paralisada: RF34 SEO / sitemap residual", duration: 2, deps: ["s4-rf33-pause"], owner: 2, progress: 0 },
	{ id: "s2-rf11-pause", name: "Tarefa paralisada: RF11 convênios reais", duration: 2, deps: ["m2-product"], owner: 3, progress: 0 },
	{ id: "s2-rf12-pause", name: "Tarefa paralisada: RF12 import planilha docentes", duration: 3, deps: ["s2-rf11-pause"], owner: 3, progress: 0, baseline_start: "2026-09-19", baseline_end: "2026-10-03" },
	{ id: "s2-pop-pause", name: "Tarefa paralisada: população docente restante", duration: 3, deps: ["s2-rf12-pause"], owner: 3, progress: 0 },
	{ id: "s3-rf25-pause", name: "Tarefa paralisada: RF25 lista real de TCCs", duration: 2, deps: ["m2-product"], owner: 4, progress: 0 },
	{ id: "s3-rf15-pause", name: "Tarefa paralisada: RF15 Showcase excelência", duration: 2, deps: ["s3-rf25-pause"], owner: 4, progress: 0, baseline_start: "2026-10-04", baseline_end: "2026-10-18" },
	{ id: "s3-rf16-pause", name: "Tarefa paralisada: RF16 Formulário parceiros", duration: 2, deps: ["s3-rf15-pause"], owner: 4, progress: 0, baseline_start: "2026-10-04", baseline_end: "2026-10-18" },
	{ id: "s4-rf28-pause", name: "Tarefa paralisada: RF28 prazo/integração ouvidoria", duration: 2, deps: ["s3-rf16-pause"], owner: 4, progress: 0 },
	{ id: "s1-content-pause", name: "Tarefa paralisada: coleta complementar (dado externo)", duration: 2, deps: ["m2-product", "s6-doc"], owner: 1, progress: 0 },
	{ id: "s4-rf30-pause", name: "Tarefa paralisada: RF30–32 ajuste fino operação", duration: 2, deps: ["s1-content-pause"], owner: 1, progress: 0 },
	{ id: "s1-ti-pause", name: "Tarefa paralisada: TI CEFET — primeiro contato", duration: 2, deps: ["s4-rf30-pause"], owner: 1, progress: 0, extras: [{ id: 7, hours: 6 }], notes: "Fora do CP. TI Infra: 6 h.", baseline_start: "2026-09-04", baseline_end: "2026-09-18" },
	{ id: "s4-ti-pause", name: "Tarefa paralisada: servidor institucional CEFET", duration: 3, deps: ["s1-ti-pause"], owner: 1, progress: 0, extras: [{ id: 7, hours: 10 }], notes: "TI Infra: 10 h (total TI 16 h no Charter).", baseline_start: "2026-10-19", baseline_end: "2026-11-02" },
	{ id: "s4-rnf-pause", name: "Tarefa paralisada: RNF Lighthouse / polimento", duration: 2, deps: ["m2-product", "s6-pres"], owner: 5, progress: 0 },
	{ id: "s4-pop-pause", name: "Tarefa paralisada: população dados — pico restante", duration: 3, deps: ["s4-rnf-pause"], owner: 5, progress: 0 },
	{ id: "buf-dec", name: "Tarefa: reserva — ajuste pós-feedback e domínio", duration: 5, deps: ["m3-academic", "s4-ti-pause"], owner: 1, progress: 0, baseline_start: "2026-12-01", baseline_end: "2026-12-31" },

	/* Custos fixos — Charter + indiretos de posto de trabalho (coluna Custo) */
	{
		id: "sum-cost", name: "Custos realísticos — Charter / BC II + indiretos", summary: true,
		notes: "Charter ≈ R$ 79.994 (mão de obra + hospedagem + contingência 15%). Indiretos (PC, energia, internet) somam à visão completa de custo do projeto. Desembolso acadêmico real = R$ 0."
	},
	{
		id: "cost-host", name: "Custo fixo: hospedagem comercial na implantação",
		duration: 0, deps: ["m2-product"], owner: null, progress: 0, milestone: true, costOnly: true,
		fixedCost: 800,
		notes: "Charter: 4 meses × R$ 200. No acadêmico: Oracle Always Free / institucional (desembolso R$ 0)."
	},
	{
		id: "cost-contingency", name: "Custo fixo: contingência 15% (mercado)",
		duration: 0, deps: ["cost-host"], owner: null, progress: 0, milestone: true, costOnly: true,
		fixedCost: 10434,
		notes: "Charter: 15% sobre subtotal realístico de implantação. Reserva de risco de custo."
	},
	{
		id: "cost-computers", name: "Custo fixo: computadores (4 postos — uso no período)",
		duration: 0, deps: ["m1-charter"], owner: null, progress: 100, milestone: true, costOnly: true,
		fixedCost: 2400,
		notes: "Indireto além do Charter: 4 notebooks × R$ 150/mês × 4 meses (aluguel/amortização de mercado no período FS II). Já ‘consumido’ (progresso 100%)."
	},
	{
		id: "cost-energy", name: "Custo fixo: energia elétrica (postos de trabalho)",
		duration: 0, deps: ["m1-charter"], owner: null, progress: 70, milestone: true, costOnly: true,
		fixedCost: 720,
		notes: "Indireto: ~R$ 180/mês × 4 meses (energia dos postos). Progresso 70% alinhado ao andamento geral em 26/11."
	},
	{
		id: "cost-internet", name: "Custo fixo: internet / conectividade",
		duration: 0, deps: ["m1-charter"], owner: null, progress: 70, milestone: true, costOnly: true,
		fixedCost: 480,
		notes: "Indireto: R$ 120/mês × 4 meses (link para desenvolvimento, deploy e reuniões). Progresso 70%."
	}
];

/* ——— calendário / passagem à frente ——— */

function parseYmd(s) {
	const [y, m, d] = s.split("-").map(Number);
	return new Date(y, m - 1, d);
}

function ymd(d) {
	return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, "0")}-${String(d.getDate()).padStart(2, "0")}`;
}

function isWorkday(d) {
	const dow = d.getDay();
	return dow !== 0 && dow !== 6;
}

function nextWorkdayOnOrAfter(d) {
	const x = new Date(d);
	while (!isWorkday(x)) x.setDate(x.getDate() + 1);
	return x;
}

function nextWorkdayAfter(d) {
	const x = new Date(d);
	x.setDate(x.getDate() + 1);
	return nextWorkdayOnOrAfter(x);
}

function finishFrom(start, duration) {
	if (duration <= 0) return new Date(start);
	const x = new Date(start);
	let left = duration - 1;
	while (left > 0) {
		x.setDate(x.getDate() + 1);
		if (isWorkday(x)) left -= 1;
	}
	return x;
}

function workingDaysBetween(a, b) {
	const start = parseYmd(a);
	const end = parseYmd(b);
	let n = 0;
	const cur = new Date(start);
	while (cur <= end) {
		if (isWorkday(cur)) n += 1;
		cur.setDate(cur.getDate() + 1);
	}
	return Math.max(1, n);
}

function fmt(d, endOfDay) {
	return `${ymd(d)}T${endOfDay ? "17:00:00" : "08:00:00"}`;
}

function esc(s) {
	return String(s || "")
		.replace(/&/g, "&amp;")
		.replace(/</g, "&lt;")
		.replace(/>/g, "&gt;")
		.replace(/"/g, "&quot;");
}

function ptHours(h) {
	const x = Math.round(h * 100) / 100;
	const whole = Math.floor(x);
	const minutes = Math.round((x - whole) * 60);
	return `PT${whole}H${minutes}M0S`;
}

function schedule(raw) {
	const byId = Object.fromEntries(raw.map((t) => [t.id, { ...t }]));
	const leaves = raw.filter((t) => !t.summary);

	for (const t of leaves) {
		let start;
		if (t.costOnly) {
			/* ancora no fim do predecessor ou no status */
			if (t.deps && t.deps.length) {
				let maxFinish = null;
				for (const depId of t.deps) {
					const dep = byId[depId];
					if (!dep || !dep._finish) throw new Error(`Dep não agendada: ${t.id} ← ${depId}`);
					if (!maxFinish || dep._finish > maxFinish) maxFinish = dep._finish;
				}
				start = nextWorkdayAfter(maxFinish);
			} else {
				start = nextWorkdayOnOrAfter(parseYmd(STATUS));
			}
			t._start = start;
			t._finish = start;
			t._constraint = 0;
			byId[t.id] = t;
			continue;
		}

		if (!t.deps || t.deps.length === 0) {
			start = nextWorkdayOnOrAfter(parseYmd(PROJECT_START));
		} else {
			let maxFinish = null;
			for (const depId of t.deps) {
				const dep = byId[depId];
				if (!dep || !dep._finish) throw new Error(`Dep não agendada: ${t.id} ← ${depId}`);
				if (!maxFinish || dep._finish > maxFinish) maxFinish = dep._finish;
			}
			start = nextWorkdayAfter(maxFinish);
		}
		if (t.snet) {
			const snet = nextWorkdayOnOrAfter(parseYmd(t.snet));
			if (snet > start) start = snet;
		}
		t._start = start;
		t._finish = finishFrom(start, t.duration || 0);
		t._constraint = t.snet ? 4 : 0;
		byId[t.id] = t;
	}

	for (let i = 0; i < raw.length; i++) {
		const t = raw[i];
		if (!t.summary) continue;
		let list;
		if (t.id === "proj") {
			list = leaves.map((l) => byId[l.id]);
		} else {
			list = [];
			for (let j = i + 1; j < raw.length; j++) {
				if (raw[j].summary) break;
				list.push(byId[raw[j].id]);
			}
		}
		if (!list.length) continue;
		t._start = new Date(Math.min(...list.map((k) => k._start.getTime())));
		t._finish = new Date(Math.max(...list.map((k) => k._finish.getTime())));
		const workLeaves = list.filter((k) => !k.costOnly && !k.milestone);
		t.progress = workLeaves.length
			? Math.round(workLeaves.reduce((s, k) => s + (k.progress || 0), 0) / workLeaves.length)
			: 0;
		byId[t.id] = t;
	}

	return raw.map((t) => byId[t.id]);
}

function assertNoResourceOverlap(tasks) {
	const byRes = {};
	for (const t of tasks) {
		if (t.summary || t.owner == null || t.milestone || t.costOnly) continue;
		(byRes[t.owner] ||= []).push(t);
	}
	const problems = [];
	for (const [rid, list] of Object.entries(byRes)) {
		list.sort((a, b) => a._start - b._start || a._finish - b._finish);
		for (let i = 1; i < list.length; i++) {
			const prev = list[i - 1];
			const cur = list[i];
			if (cur._start <= prev._finish) {
				problems.push(`${RESOURCES.find((r) => r.id === Number(rid)).name}: "${prev.name}" ∩ "${cur.name}"`);
			}
		}
	}
	if (problems.length) {
		console.error("Sobreposição de recurso:\n- " + problems.join("\n- "));
		process.exit(1);
	}
}

/**
 * Custos + trabalho compatível com Project Libre.
 * Uma assignment por tarefa: Work = horas Charter, Units = Work/(duração×8).
 * Assim Work = Duration×Units e o Libre não zera Completo por cento.
 * Extras (Coordenação/TI) → FixedCost (sem 2ª assignment, que quebraria a equação).
 */
function allocateCosts(tasks) {
	const resById = Object.fromEntries(RESOURCES.map((r) => [r.id, r]));
	const leaves = tasks.filter((t) => !t.summary && !t.costOnly && t.owner != null && !t.milestone);

	for (const t of leaves) {
		t._calHours = Math.max(t.duration || 0, 1) * 8;
		t._weight = Math.max(t.duration || 0, 1);
	}

	const byOwner = {};
	for (const t of leaves) (byOwner[t.owner] ||= []).push(t);

	const yago = byOwner[1] || [];
	const yagoW = yago.reduce((s, t) => s + t._weight, 0) || 1;
	for (const t of yago) t._ownerHours = (140 * t._weight) / yagoW;

	const devTasks = [2, 3, 4, 5].flatMap((id) => byOwner[id] || []);
	const devW = devTasks.reduce((s, t) => s + t._weight, 0) || 1;
	for (const t of devTasks) t._ownerHours = (DEV_BUDGET_HOURS * t._weight) / devW;

	for (const t of tasks) {
		if (t.summary) continue;
		t._assignments = [];
		t._laborCost = 0;
		t._fixedCost = t.fixedCost || 0;

		if (t.owner != null && !t.costOnly && !t.milestone) {
			const rate = resById[t.owner].rate;
			const hours = t._ownerHours || 0;
			const units = t._calHours > 0 ? hours / t._calHours : 1;
			if (hours > 0) {
				t._assignments.push({ resourceId: t.owner, hours, rate, units });
				t._laborCost += hours * rate;
			}
		}
		for (const ex of t.extras || []) {
			const rate = resById[ex.id].rate;
			t._fixedCost += ex.hours * rate;
			t.notes = [
				t.notes || "",
				`Extra ${resById[ex.id].name}: ${ex.hours} h (custo fixo Charter).`,
			].filter(Boolean).join(" ");
		}
		t._totalCost = t._laborCost + t._fixedCost;
		const pct = (t.progress || 0) / 100;
		t._actualCost = t._totalCost * pct;
	}

	for (let i = 0; i < tasks.length; i++) {
		const t = tasks[i];
		if (!t.summary) continue;
		const kids = [];
		if (t.id === "proj") {
			for (const k of tasks) if (!k.summary) kids.push(k);
		} else {
			for (let j = i + 1; j < tasks.length; j++) {
				if (tasks[j].summary) break;
				kids.push(tasks[j]);
			}
		}
		t._totalCost = kids.reduce((s, k) => s + (k._totalCost || 0), 0);
		t._actualCost = kids.reduce((s, k) => s + (k._actualCost || 0), 0);
		t._laborCost = kids.reduce((s, k) => s + (k._laborCost || 0), 0);
		t._fixedCost = kids.reduce((s, k) => s + (k._fixedCost || 0), 0);
		t._assignments = [];
	}
}

function buildOutline(tasks) {
	const numbers = [];
	let major = 0;
	let minor = 0;
	for (const t of tasks) {
		if (t.id === "proj") {
			numbers.push("0");
			continue;
		}
		if (t.summary) {
			major += 1;
			minor = 0;
			numbers.push(String(major));
		} else {
			minor += 1;
			numbers.push(`${major}.${minor}`);
		}
	}
	return numbers;
}

function durationPt(start, finish, milestone) {
	if (milestone) return "PT0H0M0S";
	const days = workingDaysBetween(ymd(start), ymd(finish));
	return `PT${Math.max(days, 1) * 8}H0M0S`;
}

function buildXml(tasks) {
	const idMap = {};
	tasks.forEach((t, i) => { idMap[t.id] = i + 1; });
	const outlines = buildOutline(tasks);
	const projectFinish = tasks.find((t) => t.id === "proj")._finish;
	const proj = tasks.find((t) => t.id === "proj");

	const taskXml = tasks.map((t, i) => {
		const uid = i + 1;
		const outlineLevel = t.id === "proj" ? 0 : (t.summary ? 1 : 2);
		const start = fmt(t._start, false);
		const finish = fmt(t._finish, true);
		const isMilestone = !!t.milestone || !!t.costOnly;
		const pct = Math.max(0, Math.min(100, t.progress || 0));
		const priority = t.critical ? 900 : (t.milestone ? 800 : 500);
		const isLeaf = !t.summary;
		const workH = (t._assignments || []).reduce((s, a) => s + a.hours, 0);
		const actualWorkH = workH * (pct / 100);
		const remainWorkH = workH * (1 - pct / 100);
		const durHours = isMilestone ? 0 : Math.max(workingDaysBetween(ymd(t._start), ymd(t._finish)), 1) * 8;
		const actualDurH = durHours * (pct / 100);
		const remainDurH = durHours * (1 - pct / 100);
		const cost = Math.round((t._totalCost || 0) * 100) / 100;
		const actualCost = Math.round((t._actualCost || 0) * 100) / 100;
		const fixed = Math.round((t._fixedCost || 0) * 100) / 100;

		const deps = (t.deps || []).map((depId) => `
        <PredecessorLink>
          <PredecessorUID>${idMap[depId]}</PredecessorUID>
          <Type>1</Type>
          <CrossProject>0</CrossProject>
          <LinkLag>0</LinkLag>
          <LagFormat>7</LagFormat>
        </PredecessorLink>`).join("");

		let baseline = "";
		if (t.baseline_start && t.baseline_end) {
			const bs = parseYmd(t.baseline_start);
			const bf = parseYmd(t.baseline_end);
			baseline = `
        <Baseline>
          <Number>0</Number>
          <Start>${fmt(bs, false)}</Start>
          <Finish>${fmt(bf, true)}</Finish>
          <Duration>${durationPt(bs, bf, false)}</Duration>
          <DurationFormat>7</DurationFormat>
        </Baseline>`;
		}

		/*
		 * Ordem EXATA do XSD MSPDI (xs:sequence). Fora de ordem o JAXB do Libre
		 * descarta PercentComplete/Actual* — por isso a coluna vinha zerada.
		 */
		const stopResume = pct > 0 && pct < 100
			? `
        <Stop>${STATUS_DATE}</Stop>
        <Resume>${STATUS_DATE}</Resume>`
			: "";
		const actualStart = pct > 0 ? `<ActualStart>${start}</ActualStart>` : "";
		const actualFinish = pct >= 100 ? `<ActualFinish>${finish}</ActualFinish>` : "";
		const actualDur = pct > 0
			? `<ActualDuration>${ptHours(actualDurH)}</ActualDuration>`
			: `<ActualDuration>PT0H0M0S</ActualDuration>`;
		const actualWork = `<ActualWork>${ptHours(actualWorkH)}</ActualWork>`;
		const remainDur = `<RemainingDuration>${ptHours(remainDurH)}</RemainingDuration>`;
		const remainWork = `<RemainingWork>${ptHours(remainWorkH)}</RemainingWork>`;
		const constraintDate = t.snet
			? `<ConstraintDate>${fmt(nextWorkdayOnOrAfter(parseYmd(t.snet)), false)}</ConstraintDate>`
			: "";

		return `
      <Task>
        <UID>${uid}</UID>
        <ID>${uid}</ID>
        <Name>${esc(t.name)}</Name>
        <Type>1</Type>
        <IsNull>0</IsNull>
        <CreateDate>${fmt(parseYmd(PROJECT_START), false)}</CreateDate>
        <WBS>${outlines[i]}</WBS>
        <OutlineNumber>${outlines[i]}</OutlineNumber>
        <OutlineLevel>${outlineLevel}</OutlineLevel>
        <Priority>${priority}</Priority>
        <Start>${start}</Start>
        <Finish>${finish}</Finish>
        <Duration>${durationPt(t._start, t._finish, isMilestone)}</Duration>
        <DurationFormat>7</DurationFormat>
        <Work>${ptHours(workH)}</Work>${stopResume}
        <Estimated>0</Estimated>
        <Milestone>${isMilestone ? 1 : 0}</Milestone>
        <Summary>${t.summary ? 1 : 0}</Summary>
        <Critical>${t.critical ? 1 : 0}</Critical>
        <ExternalTask>0</ExternalTask>
        <EarlyStart>${start}</EarlyStart>
        <EarlyFinish>${finish}</EarlyFinish>
        <LateStart>${start}</LateStart>
        <LateFinish>${finish}</LateFinish>
        <FixedCost>${fixed}</FixedCost>
        <FixedCostAccrual>3</FixedCostAccrual>
        <PercentComplete>${pct}</PercentComplete>
        <PercentWorkComplete>${pct}</PercentWorkComplete>
        <Cost>${cost}</Cost>
        <OvertimeCost>0</OvertimeCost>
        <OvertimeWork>PT0H0M0S</OvertimeWork>
        ${actualStart}
        ${actualFinish}
        ${actualDur}
        <ActualCost>${actualCost}</ActualCost>
        ${actualWork}
        <RegularWork>${ptHours(workH)}</RegularWork>
        ${remainDur}
        <RemainingCost>${Math.round((cost - actualCost) * 100) / 100}</RemainingCost>
        ${remainWork}
        <ConstraintType>${t._constraint || 0}</ConstraintType>
        <CalendarUID>-1</CalendarUID>
        ${constraintDate}
        <Notes>${esc(t.notes || "")}</Notes>
        <Rollup>${t.summary ? 1 : 0}</Rollup>
        <PhysicalPercentComplete>${pct}</PhysicalPercentComplete>
        <EarnedValueMethod>0</EarnedValueMethod>${isLeaf ? deps : ""}${baseline}
      </Task>`;
	}).join("");

	const resourceXml = RESOURCES.map((r) => `
      <Resource>
        <UID>${r.id}</UID>
        <ID>${r.id}</ID>
        <Name>${esc(r.name)}</Name>
        <Type>1</Type>
        <IsNull>0</IsNull>
        <Initials>${esc(r.initials)}</Initials>
        <MaxUnits>1.00</MaxUnits>
        <PeakUnits>1.00</PeakUnits>
        <CanLevel>1</CanLevel>
        <AccrueAt>3</AccrueAt>
        <StandardRate>${r.rate}</StandardRate>
        <StandardRateFormat>2</StandardRateFormat>
        <OvertimeRate>0</OvertimeRate>
        <OvertimeRateFormat>2</OvertimeRateFormat>
        <CostPerUse>0</CostPerUse>
        <CalendarUID>1</CalendarUID>
        <Notes>${esc(`Tarifa realística Charter: R$ ${r.rate}/h`)}</Notes>
      </Resource>`).join("");

	let assignUid = 1;
	const assignmentXml = tasks.filter((t) => !t.summary && (t._assignments || []).length).flatMap((t) => {
		const pct = t.progress || 0;
		const start = fmt(t._start, false);
		const finish = fmt(t._finish, true);
		return t._assignments.map((a) => {
			const cost = Math.round(a.hours * a.rate * 100) / 100;
			const actual = Math.round(cost * (pct / 100) * 100) / 100;
			const units = Math.round((a.units != null ? a.units : 1) * 10000) / 10000;
			const remain = Math.round((cost - actual) * 100) / 100;
			/* Ordem XSD Assignment: PercentWorkComplete → Actual* → Cost → Finish → Remaining → Start → Units → Work */
			const xml = `
      <Assignment>
        <UID>${assignUid}</UID>
        <TaskUID>${idMap[t.id]}</TaskUID>
        <ResourceUID>${a.resourceId}</ResourceUID>
        <PercentWorkComplete>${pct}</PercentWorkComplete>
        <ActualCost>${actual}</ActualCost>
        ${pct >= 100 ? `<ActualFinish>${finish}</ActualFinish>` : ""}
        ${pct > 0 ? `<ActualStart>${start}</ActualStart>` : ""}
        <ActualWork>${ptHours(a.hours * (pct / 100))}</ActualWork>
        <Cost>${cost}</Cost>
        <Finish>${finish}</Finish>
        <RemainingCost>${remain}</RemainingCost>
        <RemainingWork>${ptHours(a.hours * (1 - pct / 100))}</RemainingWork>
        <Start>${start}</Start>
        <Units>${units}</Units>
        <Work>${ptHours(a.hours)}</Work>
      </Assignment>`;
			assignUid += 1;
			return xml;
		});
	}).join("");

	return `<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Project xmlns="http://schemas.microsoft.com/project">
  <SaveVersion>14</SaveVersion>
  <Name>Portal SI CEFET/RJ — FS II</Name>
  <Title>Portal SI CEFET/RJ — Cronograma FS II</Title>
  <Subject>Engenharia de projeto — EAP, FS, custos realísticos, baseline, caminho crítico</Subject>
  <Author>Yago de Avila Vial</Author>
  <Manager>Yago de Avila Vial</Manager>
  <Company>CEFET/RJ — Fábrica de Software II</Company>
  <Comments>Custos: (1) Charter/BC II ≈ R$79.994 (mão de obra + hospedagem R$800 + contingência 15%); (2) indiretos de posto: PCs R$2.400 + energia R$720 + internet R$480. Desembolso acadêmico real R$0. Status ${STATUS}. Planejado R$ ${Math.round(proj._totalCost)}; realizado (pelo %) R$ ${Math.round(proj._actualCost)}.</Comments>
  <CreationDate>${fmt(parseYmd(PROJECT_START), false)}</CreationDate>
  <LastSaved>${STATUS_DATE}</LastSaved>
  <ScheduleFromStart>1</ScheduleFromStart>
  <StartDate>${fmt(parseYmd(PROJECT_START), false)}</StartDate>
  <FinishDate>${fmt(projectFinish, true)}</FinishDate>
  <CalendarUID>1</CalendarUID>
  <DefaultStartTime>08:00:00</DefaultStartTime>
  <DefaultFinishTime>17:00:00</DefaultFinishTime>
  <MinutesPerDay>480</MinutesPerDay>
  <MinutesPerWeek>2400</MinutesPerWeek>
  <DaysPerMonth>20</DaysPerMonth>
  <DurationFormat>7</DurationFormat>
  <WorkFormat>2</WorkFormat>
  <CurrencyDigits>2</CurrencyDigits>
  <CurrencySymbol>R$</CurrencySymbol>
  <CurrencyCode>BRL</CurrencyCode>
  <CurrencySymbolPosition>0</CurrencySymbolPosition>
  <HonorConstraints>1</HonorConstraints>
  <NewTasksEstimated>0</NewTasksEstimated>
  <WeekStartDay>1</WeekStartDay>
  <CurrentDate>${STATUS_DATE}</CurrentDate>
  <StatusDate>${STATUS_DATE}</StatusDate>
  <Calendars>
    <Calendar>
      <UID>1</UID>
      <Name>Standard</Name>
      <IsBaseCalendar>1</IsBaseCalendar>
      <BaseCalendarUID>-1</BaseCalendarUID>
      <WeekDays>
        <WeekDay><DayType>1</DayType><DayWorking>0</DayWorking></WeekDay>
        <WeekDay><DayType>2</DayType><DayWorking>1</DayWorking><WorkingTimes><WorkingTime><FromTime>08:00:00</FromTime><ToTime>12:00:00</ToTime></WorkingTime><WorkingTime><FromTime>13:00:00</FromTime><ToTime>17:00:00</ToTime></WorkingTime></WorkingTimes></WeekDay>
        <WeekDay><DayType>3</DayType><DayWorking>1</DayWorking><WorkingTimes><WorkingTime><FromTime>08:00:00</FromTime><ToTime>12:00:00</ToTime></WorkingTime><WorkingTime><FromTime>13:00:00</FromTime><ToTime>17:00:00</ToTime></WorkingTime></WorkingTimes></WeekDay>
        <WeekDay><DayType>4</DayType><DayWorking>1</DayWorking><WorkingTimes><WorkingTime><FromTime>08:00:00</FromTime><ToTime>12:00:00</ToTime></WorkingTime><WorkingTime><FromTime>13:00:00</FromTime><ToTime>17:00:00</ToTime></WorkingTime></WorkingTimes></WeekDay>
        <WeekDay><DayType>5</DayType><DayWorking>1</DayWorking><WorkingTimes><WorkingTime><FromTime>08:00:00</FromTime><ToTime>12:00:00</ToTime></WorkingTime><WorkingTime><FromTime>13:00:00</FromTime><ToTime>17:00:00</ToTime></WorkingTime></WorkingTimes></WeekDay>
        <WeekDay><DayType>6</DayType><DayWorking>1</DayWorking><WorkingTimes><WorkingTime><FromTime>08:00:00</FromTime><ToTime>12:00:00</ToTime></WorkingTime><WorkingTime><FromTime>13:00:00</FromTime><ToTime>17:00:00</ToTime></WorkingTime></WorkingTimes></WeekDay>
        <WeekDay><DayType>7</DayType><DayWorking>0</DayWorking></WeekDay>
      </WeekDays>
    </Calendar>
  </Calendars>
  <Tasks>${taskXml}
  </Tasks>
  <Resources>${resourceXml}
  </Resources>
  <Assignments>${assignmentXml}
  </Assignments>
</Project>
`;
}

const scheduled = schedule(RAW);
assertNoResourceOverlap(scheduled);
allocateCosts(scheduled);

const proj = scheduled.find((t) => t.id === "proj");
const m2 = scheduled.find((t) => t.id === "m2-product");
const m3 = scheduled.find((t) => t.id === "m3-academic");
const prep = scheduled.find((t) => t.id === "s5-prep");

console.log("M2:", ymd(m2._start), "| M3:", ymd(m3._start), "| prep:", ymd(prep._start), "→", ymd(prep._finish), `(${prep.progress}%)`);
console.log(`Custo total R$ ${proj._totalCost.toFixed(2)} | Realizado (pelo %) R$ ${proj._actualCost.toFixed(2)}`);
console.log(`  Mão de obra R$ ${proj._laborCost.toFixed(2)} | Fixos R$ ${proj._fixedCost.toFixed(2)}`);

const xml = buildXml(scheduled);
fs.writeFileSync(OUT, xml, "utf8");
console.log(`OK → ${OUT}`);
