# Edição — Contato

Guia para coordenação e editores (RF27, RF29).

---

## Página pública

`/contato/` — menu **Contato** no header e rodapé.

---

## Onde editar no wp-admin

**Páginas → Contato** → caixa **«Portal — Contato do curso»**

| Campo | Aparece em |
|-------|------------|
| Resumo da página | Intro abaixo do título |
| Coordenador(a), cargo, telefone, e-mail | Destaque da coordenação + rodapé + **Sobre o Curso** (`#coordenacao`) |
| Vice-coordenação (nome, cargo, telefone, e-mail) | Mesma caixa — **editável a qualquer momento** pela coordenação/editores |
| Horário, local, endereço | Bloco «Atendimento presencial» |

**Vice-coordenação:** quando houver nomeação ou troca, atualize só estes campos no wp-admin — não é preciso pedir alteração de código à Fábrica.

O **mapa** reutiliza o campus Maria da Graça (mesmo de Infraestrutura). Links úteis e ouvidoria estão em `data/contato.php` (deploy técnico).

---

## Dados de referência oficial

Fonte institucional do curso: [Bacharelado em Sistemas de Informação — CEFET/RJ (Maria da Graça)](https://www.cefet-rj.br/index.php/bacharelado-em-sistemas-de-informacao-maria-da-graca)

Valores iniciais no tema (jun/2025):

- Coordenador: **Prof. Cristiano Fuschilo** — **(21) 3297-7905** — `coord.si@cefet-rj.br`
- Vice-coordenação: editável no wp-admin — `vicecoord.si@cefet-rj.br` como padrão
- Endereço: **Rua Miguel Ângelo, 96 — Maria da Graça**

Confirme e-mail institucional com a coordenação (no site CEFET o e-mail aparece protegido; o tema usa `coord.si@cefet-rj.br` como padrão editável).

---

## Parcerias Fábrica (RF16)

Seção **#parceria-fabrica** nesta página — canal de demanda de parceiros externos.

- Botão **Solicitar parceria** (Fábrica ou esta seção) abre o formulário com assunto **«Parceria — Fábrica de Software»** já selecionado (`?assunto=parceria#formulario-contato`).
- Essas mensagens vão para **`Cocsi@cefet-rj.br`** (e-mail editável em **Páginas → Fábrica de Software → E-mail para parcerias**).
- Dúvidas gerais do curso continuam indo para o e-mail da coordenação na caixa Contato.

---

## Rodapé (RF29)

Telefone e e-mail da coordenação aparecem na coluna da marca, abaixo de «Curso de Sistemas de Informação».

---

*Alinhado ao tema `portal-si-cefet` 0.5.3+.*
