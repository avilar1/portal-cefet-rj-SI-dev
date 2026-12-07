# Pendências da coordenação / professores — Portal do curso (SI)

**Status:** parcial — materiais de 06/12/2026 aplicados no portal  
**Enviado pela Fábrica de Software** — registro interno da equipe  
**Data de referência:** 06/12/2026  

O portal (funcionalidades) está pronto para publicação. Parte do conteúdo oficial já entrou com os pacotes da coordenação; o que falta está marcado abaixo.  
**Responsável pelo retorno:** coordenação do curso e professores indicados.  
**Equipe Fábrica:** recebe os materiais e aplica no WordPress / publicação.

---

## Como responder

Preferência: um único e-mail/resposta com os anexos e confirmações, ou pasta compartilhada com os arquivos nomeados conforme a lista.  
Marque cada item como **enviado**, **parcial** ou **ainda não temos**.

---

## 1. Acesso ao painel (obrigatório para go-live)

| # | O que precisamos | Formato | Status |
|---|------------------|--------|--------|
| 1.1 | Nomes e **e-mails** de **pelo menos 2 professores** que serão editores do portal | Lista (nome + e-mail institucional) | **Recebido (parcial):** Diego Cardoso Borda Castro e Eduardo Augusto Ferreira da Silva como editores; e-mails de login no padrão `@cefet-rj.br` (confirmar/ajustar se necessário) |
| 1.2 | Confirmar se a coordenação também quer usuário de editor/admin | Sim/não + e-mail | Ainda não |
| 1.3 | Preferência de login: e-mail institucional como usuário | Confirmar | Ainda não |

*A Fábrica cria as contas na publicação e envia as credenciais + guias de edição.*

---

## 2. Identidade institucional — CEFET → UFCIRJ (bloqueante para textos/logos)

| # | O que precisamos | Formato |
|---|------------------|---------|
| 2.1 | **Nome oficial** do curso/instituição a exibir no portal | **Recebido:** UFCIRJ (Universidade Federal de Ciência e Inovação do Rio de Janeiro); curso permanece Sistemas de Informação |
| 2.2 | **Sigla** e como citar (ex.: UFCIRJ, Universidade…) | **Recebido:** preferir UFCIRJ; UFCI permitido quando conveniente no chrome curto |
| 2.3 | **Logo** oficial (PNG/SVG, fundo transparente se houver) e versão para fundo escuro, se existir | **Recebido:** logo do **curso** (BSI) + marca-mãe **UFCIRJ** (PNGs oficiais DPROV / Manual v1.0) no tema 0.9.1 |
| 2.4 | **Brasão / marca** complementar, se houver | Campus MG disponível nos assets (`ufcirj-campus-mg*.png`); uso opcional |
| 2.5 | Domínio de **e-mail** e telefones oficiais novos (coordenação, vice, curso) | **Fora de escopo nesta leva** — manter padrão já usado (`@cefet-rj.br`) |
| 2.6 | URL oficial da página legada / institucional a apontar (se mudar) | Link |
| 2.7 | Textos que **não** podem mais citar CEFET/RJ (ou o que permanece transitório) | Orientação por escrito |

*Sem 2.1–2.3 não dá para fechar a troca de marca de forma segura.*

---

## 3. Contato e coordenação (RF02 / RF27 / RF29)

| # | O que precisamos | Formato | Status |
|---|------------------|--------|--------|
| 3.1 | Coordenador(a): nome, cargo, telefone, e-mail | Texto | Cristiano Fuschilo / `coord.si@cefet-rj.br` no portal (confirmar se permanece) |
| 3.2 | Vice-coordenação: nome, cargo, telefone, e-mail | Texto | **Editável** em Páginas → Contato (ver [`edicao-contato.md`](edicao-contato.md)) — preencher quando houver |
| 3.3 | Horário de atendimento e local/endereço a publicar | Texto | Confirmar / corrigir no wp-admin |
| 3.4 | Confirmar ou corrigir dados atuais (se ainda CEFET enquanto a transição não fecha) | “ok” ou correção | Ainda não |

---

## 4. Grade curricular e ementas (RF03 / RF26)

| # | O que precisamos | Formato | Status |
|---|------------------|--------|--------|
| 4.1 | Grade oficial por período (disciplinas, códigos, cargas horárias) | PDF, planilha ou link oficial | **Recebido:** PPC 2025-2026 (PDF); grade no tema já alinhada ao PPC |
| 4.2 | Ementas (completas ou as que devem ir ao ar nesta entrega) | PDF/DOCX/planilha | No PPC; validar se falta algo pontual |
| 4.3 | Fluxo / pré-requisitos oficiais (se diferente do que já está no portal) | PDF ou planilha | **Recebido:** plano de transição curricular (PDF) ligado na Grade |
| 4.4 | Validação: “pode publicar” ou lista de correções | E-mail de aceite | Ainda não |

---

## 5. Corpo docente (RF08 / RF12)

**Modelo oficial (padrão da coordenação / Profs-v2):** [`modelo-professores.csv`](modelo-professores.csv)  
Colunas principais: `nome*`, `titulacao`, `regime`, `curriculo` (Lattes **ou** Integra), `grupo`.  
No wp-admin: **Professores → Importar planilha → Baixar modelo**.

| # | O que precisamos | Formato | Status |
|---|------------------|--------|--------|
| 5.1 | Completar/corrigir o CSV modelo (linhas reais no lugar dos exemplos) | Mesmo CSV | **Recebido:** 16 docentes (12 coordenação + 4 colaboradores) importados |
| 5.2 | Por professor: nome, e-mail, titulação, formação, áreas, linhas, biografia, resumo, currículo, URL da foto, ordem, status | Colunas do modelo | **Parcial:** pacote pronto em [`pacote-corpo-docente/`](pacote-corpo-docente/) (CSV + fotos). Coordenação corrige e devolve ZIP; import em Professores → Importar planilha. E-mails ainda faltam (exceto coordenador). Sem foto → iniciais |
| 5.3 | Indicar quem deve sair do ar ou ficar em rascunho | `status=draft` ou aviso por e-mail | Ainda não |

**Avisos de qualidade (não bloqueantes):** Neemias com titulação `Espec.` na planilha (vs «Mestre» no horário); Vladimir/Neemias com URL genérica CNPq — trocar por Lattes/Integra estáveis quando possível.

---

## 6. Repositório de TCCs (RF25)

| # | O que precisamos | Formato |
|---|------------------|---------|
| 6.1 | Lista real de TCCs autorizados a publicar | Planilha |
| 6.2 | Por item: título, autor(es), ano, orientador, PDF ou link | Planilha + arquivos/links |
| 6.3 | Regras: o que pode / não pode ir a público (LGPD, embargo) | Texto curto |

*Hoje há estrutura/busca; exemplos devem ser trocados pela lista oficial.*

---

## 7. Documentos e calendário (RF06 / RF20)

| # | O que precisamos | Formato | Status |
|---|------------------|--------|--------|
| 7.1 | PDFs/normativos/memorandos do curso a publicar | Arquivos + título + data | **Recebido:** PPC, plano de transição, horário 2027.1 |
| 7.2 | Calendário acadêmico vigente (PDF e/ou datas principais) | PDF / lista de datas | **Recebido:** PDF de graduação anexado; resumo de datas no portal ainda o de 2026 — validar se o PDF traz ano novo |
| 7.3 | Eventos da coordenação a destacar na agenda (se houver) | Título, data, local, texto | **Recebido (parcial):** notícia **Acolhimento 2027.1** publicada com PPTX |

---

## 8. Pesquisa, extensão e Fábrica (opcional nesta entrega, mas útil)

| # | O que precisamos | Formato |
|---|------------------|---------|
| 8.1 | Lista de projetos de pesquisa/extensão oficiais a destacar | Planilha ou texto |
| 8.2 | Convênios/parcerias reais (se houver lista autorizada) | Lista |
| 8.3 | Destino do canal de parceiros | **Recebido:** `Cocsi@cefet-rj.br` (RF16 fechado no portal) |

---

## Texto pronto para enviar (copiar/colar)

> Prezada coordenação / professores,  
>  
> Segue a lista do que ainda precisamos de vocês para fechar o conteúdo oficial do portal do curso e a publicação. A parte de sistema já está com a Fábrica de Software; as pendências abaixo ficam registradas como responsabilidade da coordenação/professores.  
>  
> Pedimos retorno, mesmo que parcial, marcando cada item como enviado / parcial / ainda não temos.  
> Em especial: (1) confirmação dos e-mails de login dos editores Diego e Eduardo; (2) e-mails/fotos/bios dos demais docentes; (3) vice-coordenação no Contato; (4) lista de TCCs; (5) aceite da grade/PPC.  
>  
> Documento completo: `docs/pendencias-coordenacao-professores.md` no repositório do projeto.  
>  
> Atenciosamente,  
> Fábrica de Software
