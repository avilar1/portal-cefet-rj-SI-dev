# Edição do Corpo Docente

Guia para **coordenação e editores** — como cadastrar e manter os perfis dos professores no portal (RF08) e importar planilha + fotos (RF12).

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
| **Currículo (Lattes ou Integra)** | Caixa «Perfil do professor» | Recomendado | Link no card e no perfil (rótulo adapta-se à URL) |
| **Regime** | Caixa «Perfil do professor» | Não | Perfil (ex.: Integral DE, substituto) |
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

## Pacote planilha + fotos (recomendado)

Para a coordenação / professores enviarem **tudo junto**:

### Pacote pronto para enviar

Pasta versionada: [`docs/pacote-corpo-docente/`](pacote-corpo-docente/)

- `professores.csv` — dados atuais (bios, currículos, etc.)
- `fotos/` — fotos já obtidas do Integra (quem não tem fica sem arquivo)
- `LEIA-ME.md` — instruções curtas

No wp-admin: **Professores → Importar planilha → Baixar pacote atual (CSV + fotos)** gera o mesmo tipo de ZIP a partir do que está no site.

### Fluxo

1. Fábrica envia o pacote (pasta ou ZIP) à coordenação.
2. Eles editam o CSV, colocam/trocam arquivos em `fotos/` com o nome igual à coluna `foto_arquivo`.
3. Devolvem o **ZIP** (CSV + pasta `fotos/`).
4. Editor importa em **Professores → Importar planilha**.

Sem `foto_arquivo` = avatar com **iniciais** no site.

### Colunas do CSV

**Principais:** `nome` (obrigatório), `titulacao`, `regime`, `curriculo` (URL Lattes **ou** Integra), `grupo` (`coordenacao` / `colaborador`).

**Opcionais:** `email`, `formacao`, `areas`, `linhas_pesquisa`, `biografia`, `resumo`, `foto_arquivo`, `foto_url`, `ordem`, `status` (`publish` ou `draft`).

- `foto_arquivo`: nome do ficheiro dentro de `fotos/` (ex.: `cristiano-fuschilo.jpg`).
- `foto_url`: URL pública alternativa (opcional; preferir arquivo no pacote).
- Aliases de cabeçalho: «Professor da Coordenação», `lattes`, `foto`, etc.
- Vários itens na mesma célula: separe com `|` (pipe).
- Excel no Brasil: pode salvar com **ponto e vírgula**; o importador aceita `,` ou `;`.
- Mesmo **e-mail** ou mesmo **nome** → atualiza o cadastro existente.

### Regenerar o pacote a partir do WordPress

```bash
docker compose --profile wpcli run --rm wpcli \
  wp eval-file wp-content/themes/portal-si-cefet/bin/export-pacote-corpo-docente.php
```

Depois copie `wp-content/themes/portal-si-cefet/data/pacote-corpo-docente/` para `docs/pacote-corpo-docente/` se for versionar.

---

## Página Corpo Docente

Em **Páginas → Corpo Docente** pode editar:

- **Resumo** — parágrafo introdutório abaixo do título
- **Conteúdo** — texto extra opcional (blocos Gutenberg)

A grade de professores é montada automaticamente a partir dos registos publicados.

---

*Alinhado ao tema `portal-si-cefet` (modelo Profs-v2 / RF12 — planilha + fotos).*
