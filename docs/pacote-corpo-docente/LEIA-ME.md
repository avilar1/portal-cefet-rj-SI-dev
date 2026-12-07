# Pacote Corpo Docente — o que enviar de volta

Este pacote já vem com os **dados e fotos atuais** do portal. A ideia é a coordenação / professores **corrigirem e devolverem tudo junto**, sem precisar entrar no wp-admin.

## Conteúdo

| Item | Função |
|------|--------|
| `professores.csv` | Planilha com um professor por linha |
| `fotos/` | Arquivos de foto (JPG/PNG) |
| `LEIA-ME.md` | Estas instruções |

## Como atualizar

1. Abra `professores.csv` no Excel ou LibreOffice.
2. Corrija o que precisar (e-mail, biografia, regime, etc.).
3. Para **trocar ou incluir foto**:
   - Coloque o arquivo em `fotos/` (ex.: `maria-silva.jpg`);
   - Na coluna `foto_arquivo`, use **exatamente** o nome do arquivo.
4. Quem **não tiver foto**: deixe `foto_arquivo` vazio — no site aparecem as **iniciais**.
5. Salve o CSV em **UTF-8** (ou CSV com separador do Excel BR).
6. Compacte a pasta inteira em **ZIP** e envie para a Fábrica / editor do portal.

## No portal (editor)

**Professores → Importar planilha** → enviar o ZIP.  
O sistema atualiza cadastros pelo **mesmo nome** ou **mesmo e-mail**.

## Colunas principais

- `nome` (obrigatório)
- `titulacao`, `regime`, `curriculo` (URL Lattes ou Integra), `grupo` (`coordenacao` / `colaborador`)
- `email`, `formacao`, `biografia`, `resumo`
- `foto_arquivo` — nome do ficheiro dentro de `fotos/`
- `foto_url` — só se a foto estiver numa URL pública (opcional; preferir `foto_arquivo`)
- `ordem`, `status` (`publish` ou `draft`)
