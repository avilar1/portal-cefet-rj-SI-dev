# Documentação do projeto — Portal SI CEFET/RJ

Pasta **versionada** com a documentação de produto e UX que orienta o desenvolvimento.

A pasta `contexto/` na raiz do repositório permanece no `.gitignore` (materiais locais, pacotes DS, rascunhos). Os artefatos **oficiais para a equipe** ficam aqui em `docs/referencias/`.

## Referências obrigatórias

| Arquivo | Uso |
|---------|-----|
| [Analise_Requisitos_Portal_SI_CefetRJ_revisado.md](referencias/Analise_Requisitos_Portal_SI_CefetRJ_revisado.md) | Regras de negócio (RN), requisitos funcionais (RF), IA (Seção 8), cronograma |
| [heuristicas_governo_eletronico.md](referencias/heuristicas_governo_eletronico.md) | Heurísticas H1–H12 para portais de governo eletrônico |
| [**guia-ux-avaliacao.md**](guia-ux-avaliacao.md) | O que a avaliação do portal mostrou e a ordem de prioridade no tema |

## Fábrica de Software II (gestão do projeto)

| Artefato | Conteúdo |
|----------|----------|
| [**fs2/index.html**](fs2/index.html) | Hub FS II: **Business Case**, Project Charter, Gantt e backlog (HTML; PDF via impressão) |
| [**fs2/business-case.html**](fs2/business-case.html) | Business Case Parte I (modelo institucional CEFET / PDI 2025–2029) |

## Status de implementação

| Documento | Conteúdo |
|-----------|----------|
| [**IMPLEMENTACAO-CHECKLIST.md**](IMPLEMENTACAO-CHECKLIST.md) | **Checklist por RF** — entregue, parcial e evolução |
| [**pendencias-coordenacao-professores.md**](pendencias-coordenacao-professores.md) | **Pendências da coordenação/professores** — lista para envio + troca CEFET→UFCIRJ |

## Operação e continuidade

| Documento | Conteúdo |
|-----------|----------|
| [**DEPLOY.md**](DEPLOY.md) | **Produção Oracle** — VM Always Free do zero, Caddy/HTTPS, domínio provisório → definitivo, handoff (legível por IA) |
| [**ROTEIRO-PUBLICACAO-PRODUCAO.md**](ROTEIRO-PUBLICACAO-PRODUCAO.md) | **Roteiro operacional** — Partes 0–10 (o que fazer, passo a passo, critérios de feito) |
| [**CREDENCIAIS-INVENTARIO.md**](CREDENCIAIS-INVENTARIO.md) | **Logins novos** — ordem C-OCI→…→C-WP-EDITOR; modelo sem senhas (cópia preenchida fora do Git) |
| [**BACKUP.md**](BACKUP.md) | **Backup e restauração** — BD, uploads, frequência em produção, handoff ao cliente |

## Editorial vs código (obrigatório para a equipe)

| Documento | Conteúdo |
|-----------|----------|
| [**conteudo-wordpress-vs-codigo.md**](conteudo-wordpress-vs-codigo.md) | O que se edita no **wp-admin**, o que fica no **tema/`data/`**, e por que alterar PHP não atualiza a página depois do *seed* |
| [**edicao-calendario-academico.md**](edicao-calendario-academico.md) | **Rotina anual** — como atualizar datas e PDF do calendário (sem código) |
| [**edicao-documentos-institucionais.md**](edicao-documentos-institucionais.md) | **Publicações do curso** — normativos, memorandos e PDFs enviados pela coordenação (sem código) |
| [**edicao-contato.md**](edicao-contato.md) | **Contato** — coordenação, mapa, parcerias Fábrica |
| [**edicao-fabrica-de-software.md**](edicao-fabrica-de-software.md) | **Fábrica de Software** — projetos e textos editáveis |
| [**edicao-corpo-docente.md**](edicao-corpo-docente.md) | **Corpo docente** — perfis + importação CSV (RF12) |
| [**modelo-professores.csv**](modelo-professores.csv) | **Planilha modelo** de professores (coordenação adapta a este formato) |
| [**pacote-corpo-docente/**](pacote-corpo-docente/) | **Pacote CSV + fotos** para a coordenação editar e devolver em ZIP |
| [**testes/rf16-parceiros.md**](testes/rf16-parceiros.md) | **Teste RF16** — canal de parceiros (casos + como rodar) |

## Layouts aprovados (prompts de implementação)

| Arquivo | Tela |
|---------|------|
| [layout_homepage_mvp_v2.md](referencias/layout_homepage_mvp_v2.md) | Página inicial (8 zonas) |
| [layout_hub_institucional_mvp.md](referencias/layout_hub_institucional_mvp.md) | Hub `/institucional/` |
| [layout_sobre_o_curso_mvp.md](referencias/layout_sobre_o_curso_mvp.md) | Sobre o Curso — RF02 (`/sobre-o-curso/`) |

Ao alterar requisitos ou layouts, atualize os ficheiros **nesta pasta** e abra pull request para a equipe inteira receber a mesma versão.
