# Edição do Corpo Docente

Guia para **coordenação e editores** — como cadastrar e manter os perfis dos professores no portal (RF08) e importar planilha (RF12).

---

## Onde editar

No wp-admin: **Professores** (menu lateral, ícone de pessoas).

Cada professor é um registo independente — pode **adicionar**, **editar**, **reordenar** ou **remover** a qualquer momento, sem alterar código.

A listagem pública fica em: `/corpo-docente/` (dentro do hub Institucional).

---

## Campos por professor

| Campo | Onde no wp-admin | Obrigatório | Aparece no site |
|-------|------------------|-------------|-----------------|
| **Nome** | Título do registo | Sim | Listagem e perfil |
| **Foto** | Imagem destacada (caixa à direita) | Recomendado | Listagem e perfil; sem foto, mostra iniciais |
| **E-mail institucional** | Caixa «Perfil do professor» | Não | Link `mailto:` no perfil |
| **Currículo Lattes** | Caixa «Perfil do professor» | Recomendado | Link no card e no perfil |
| **Formação acadêmica** | Caixa «Perfil do professor» | Não | Só no perfil, se preenchido |
| **Biografia** | Caixa «Perfil do professor» | Não | Só no perfil, se preenchido |
| **Linhas de pesquisa** | Caixa «Perfil do professor» | Não | Tags no perfil; na listagem, a primeira linha pode aparecer como resumo |
| **Resumo** | Campo *Resumo* (excerpt) | Não | Texto curto no card da listagem |

**Regra:** campos vazios **não** aparecem no site — não é preciso preencher tudo de uma vez.

---

## Ordem na listagem

Use o campo **Ordem** (caixa *Atributos da página* ao editar o professor). Números menores aparecem primeiro. Professores com a mesma ordem são ordenados por nome.

---

## Publicar ou rascunho

Só professores com estado **Publicado** aparecem em `/corpo-docente/`. Use **Rascunho** enquanto o perfil ainda não estiver pronto.

---

## Importação em lote (RF12)

Modelo oficial da equipe (a coordenação adapta a este formato):

- No repositório: [`docs/modelo-professores.csv`](modelo-professores.csv)
- No wp-admin: **Professores → Importar planilha → Baixar modelo-professores.csv**

### Colunas do CSV

`nome` (obrigatório), `email`, `titulacao`, `formacao`, `areas`, `linhas_pesquisa`, `biografia`, `resumo`, `lattes`, `foto_url`, `ordem`, `status` (`publish` ou `draft`).

- Vários itens na mesma célula: separe com `|` (pipe).
- Excel no Brasil: pode salvar com **ponto e vírgula**; o importador aceita `,` ou `;`.
- Prefira **CSV UTF-8**.
- Mesmo **e-mail** ou mesmo **nome** → atualiza o cadastro existente.
- `foto_url`: URL pública da imagem (o WordPress baixa e define como imagem destacada). Sem URL, o site usa iniciais.

### Fluxo sugerido

1. Equipe envia/mantém o modelo com linhas iniciais (inferidas / exemplo).
2. Coordenação corrige, completa Lattes/fotos e devolve o CSV.
3. Editor importa em **Professores → Importar planilha**.

---

## Página Corpo Docente

Em **Páginas → Corpo Docente** pode editar:

- **Resumo** — parágrafo introdutório abaixo do título
- **Conteúdo** — texto extra opcional (blocos Gutenberg)

A grade de professores é montada automaticamente a partir dos registos publicados.

---

*Alinhado ao tema `portal-si-cefet` 0.8.6+.*
