# Pendências da coordenação / professores — Portal do curso (SI)

**Status:** aguardando retorno da coordenação e professores  
**Enviado pela Fábrica de Software** — registro interno da equipe  
**Data de referência:** 06/12/2026  

O portal (funcionalidades) está pronto para publicação. O que falta para o conteúdo oficial e o aceite operacional depende dos itens abaixo.  
**Responsável pelo retorno:** coordenação do curso e professores indicados.  
**Equipe Fábrica:** recebe os materiais e aplica no WordPress / publicação.

---

## Como responder

Preferência: um único e-mail/resposta com os anexos e confirmações, ou pasta compartilhada com os arquivos nomeados conforme a lista.  
Marque cada item como **enviado**, **parcial** ou **ainda não temos**.

---

## 1. Acesso ao painel (obrigatório para go-live)

| # | O que precisamos | Formato |
|---|------------------|---------|
| 1.1 | Nomes e **e-mails** de **pelo menos 2 professores** que serão editores do portal | Lista (nome + e-mail institucional) |
| 1.2 | Confirmar se a coordenação também quer usuário de editor/admin | Sim/não + e-mail |
| 1.3 | Preferência de login: e-mail institucional como usuário | Confirmar |

*A Fábrica cria as contas na publicação e envia as credenciais + guias de edição.*

---

## 2. Identidade institucional — CEFET → UFCIRJ (bloqueante para textos/logos)

| # | O que precisamos | Formato |
|---|------------------|---------|
| 2.1 | **Nome oficial** do curso/instituição a exibir no portal | **Recebido:** UFCIRJ (Universidade Federal de Ciência e Inovação do Rio de Janeiro); curso permanece Sistemas de Informação |
| 2.2 | **Sigla** e como citar (ex.: UFCIRJ, Universidade…) | **Recebido:** preferir UFCIRJ; UFCI permitido quando conveniente no chrome curto |
| 2.3 | **Logo** oficial (PNG/SVG, fundo transparente se houver) e versão para fundo escuro, se existir | **Recebido:** logo do **curso** (BSI) + marca-mãe **UFCIRJ** (PNGs oficiais DPROV / Manual v1.0) no tema 0.9.1 |
| 2.4 | **Brasão / marca** complementar, se houver | Campus MG disponível nos assets (`ufcirj-campus-mg*.png`); uso opcional |
| 2.5 | Domínio de **e-mail** e telefones oficiais novos (coordenação, vice, curso) | Lista |
| 2.6 | URL oficial da página legada / institucional a apontar (se mudar) | Link |
| 2.7 | Textos que **não** podem mais citar CEFET/RJ (ou o que permanece transitório) | Orientação por escrito |

*Sem 2.1–2.3 não dá para fechar a troca de marca de forma segura.*

---

## 3. Contato e coordenação (RF02 / RF27 / RF29)

| # | O que precisamos | Formato |
|---|------------------|---------|
| 3.1 | Coordenador(a): nome, cargo, telefone, e-mail | Texto |
| 3.2 | Vice-coordenação: nome, cargo, telefone, e-mail | Texto |
| 3.3 | Horário de atendimento e local/endereço a publicar | Texto |
| 3.4 | Confirmar ou corrigir dados atuais (se ainda CEFET enquanto a transição não fecha) | “ok” ou correção |

---

## 4. Grade curricular e ementas (RF03 / RF26)

| # | O que precisamos | Formato |
|---|------------------|---------|
| 4.1 | Grade oficial por período (disciplinas, códigos, cargas horárias) | PDF, planilha ou link oficial |
| 4.2 | Ementas (completas ou as que devem ir ao ar nesta entrega) | PDF/DOCX/planilha |
| 4.3 | Fluxo / pré-requisitos oficiais (se diferente do que já está no portal) | PDF ou planilha |
| 4.4 | Validação: “pode publicar” ou lista de correções | E-mail de aceite |

*A estrutura no site já existe; falta conteúdo e validação oficial.*

---

## 5. Corpo docente (RF08 / RF12)

**Modelo oficial da Fábrica (usar este):** [`modelo-professores.csv`](modelo-professores.csv)  
No wp-admin: **Professores → Importar planilha → Baixar modelo**.

| # | O que precisamos | Formato |
|---|------------------|---------|
| 5.1 | Completar/corrigir o CSV modelo (linhas reais no lugar dos exemplos) | Mesmo CSV |
| 5.2 | Por professor: nome, e-mail, titulação, formação, áreas, linhas, biografia, resumo, Lattes, URL da foto, ordem, status | Colunas do modelo |
| 5.3 | Indicar quem deve sair do ar ou ficar em rascunho | `status=draft` ou aviso por e-mail |

Vários itens na mesma célula: separe com `|`. Não inventem outro layout de colunas — adaptem-se a este.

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

| # | O que precisamos | Formato |
|---|------------------|---------|
| 7.1 | PDFs/normativos/memorandos do curso a publicar | Arquivos + título + data |
| 7.2 | Calendário acadêmico vigente (PDF e/ou datas principais) | PDF / lista de datas |
| 7.3 | Eventos da coordenação a destacar na agenda (se houver) | Título, data, local, texto |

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
> Em especial: (1) e-mails dos editores; (2) nome oficial + logo UFCIRJ; (3) confirmação de contato da coordenação; (4) grade/ementas; (5) lista de docentes; (6) lista de TCCs.  
>  
> Documento completo: `docs/pendencias-coordenacao-professores.md` no repositório do projeto.  
>  
> Atenciosamente,  
> Equipe Fábrica de Software

---

## Controle interno (Fábrica)

| Bloco | Bloqueia publicação? | Bloqueia troca CEFET→UFCIRJ? |
|-------|----------------------|-----------------------------|
| 1. Acessos | Sim (credenciais) | Não |
| 2. Marca UFCIRJ | Não impede URL no ar com texto provisório | **Sim** |
| 3. Contato | Recomendado | Parcial (e-mails/nome) |
| 4–6. Grade / docentes / TCC | Não (pode ir com lote parcial) | Não |
| 7–8. Docs / P&E | Não | Não |
