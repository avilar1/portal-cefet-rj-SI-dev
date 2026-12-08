# Inventário de credenciais — produção Oracle

**Intent (humano e IA):** ordem e modelo para **criar e registrar** todos os logins **novos** da publicação.  
Este ficheiro no Git é só o **modelo**. A cópia **preenchida com senhas** **não** entra no repositório.

| Campo | Valor |
|-------|--------|
| Ambiente | Produção Oracle Always Free (instalação do zero) |
| Titular final | Cliente (coordenação / org) — handoff completo |
| Uso pela Fábrica | Temporário, só para configurar; depois repassa tudo |
| Premissa | Certo e seguro > rápido > agradável |

**Relacionado:** roteiro Parte a Parte em [`ROTEIRO-PUBLICACAO-PRODUCAO.md`](ROTEIRO-PUBLICACAO-PRODUCAO.md) · procedimentos em [`DEPLOY.md`](DEPLOY.md) · backup/handoff em [`BACKUP.md`](BACKUP.md).

> Valores reais de produção (URL, IP, logins, senhas, chaves) ficam **só no cofre** / `contexto/` — **nunca** neste repositório.

---

## Regras duras

1. **Todas as credenciais são novas** — não reutilizar homologação, senhas de aula nem contas pessoais antigas.
2. **Nunca** commitar senhas, tokens, chaves privadas ou `.env` real.
3. Cópia preenchida: guardar em **cofre** (Bitwarden, 1Password, gestor institucional) **e/ou** em `contexto/credenciais-producao-PREENCHIDO.md` (pasta já no `.gitignore`).
4. No handoff, o cliente recebe **todas** as linhas abaixo — não fica “conta da Fábrica” em paralelo.
5. Preferir **frase-senha longa** ou gerador; anotar **onde** está guardada, não espalhar em chat/e-mail sem canal acordado.

### Gatilho para IA

Se o utilizador pedir “criar senha”, “preencher inventário” ou “quais logins falta”:

- Oriente pela **ordem** da secção seguinte.
- Peça confirmação do que **já existe** (IDs com status).
- **Não** grave segredos em ficheiros versionados nem sugira `git add` de `.env` / cópia preenchida.
- Editores (C-WP-EDITOR) só depois dos e-mails confirmados pela coordenação.

---

## Ordem obrigatória (não pular)

| Passo | ID | Criar agora? | Depende de | Critério de “feito” |
|------:|----|--------------|------------|---------------------|
| 1 | **C-OCI** | Sim | — | Login no console Oracle; tenancy Always Free utilizável |
| 2 | **C-SSH** | Sim | C-OCI (VM) | Par de chaves novo; login `ssh` na VM **nova** |
| 3 | **C-DNS** | Sim | IP público da VM (pode ser logo após criar a VM) | Hostname provisório resolve para o IP |
| 4 | **C-ENV** | Sim | Repo clonado na VM | `.env` com senhas fortes; `chmod 600`; containers sobem |
| 5 | **C-WP-ADMIN** | Sim | WordPress instalável | Admin criado no assistente; login wp-admin OK |
| 6 | **C-BACKUP** | Sim (ou logo após plugins) | UpdraftPlus / destino | Destino definido + 1 backup de teste |
| 7 | **C-WP-EDITOR** | Depois | E-mails da coordenação | Contas Editor criadas e testadas |

Não avançar para Docker/WordPress sem **C-OCI** + **C-SSH** estáveis.  
Não avançar para HTTPS sem **C-DNS** apontando para o IP certo.

---

## Modelo para preencher (cópia local / cofre)

Copiar o bloco abaixo para `contexto/credenciais-producao-PREENCHIDO.md` ou para o cofre.  
No Git, deixe os campos de segredo **vazios**.

### Metadados da entrega

| Campo | Valor (preencher localmente) |
|-------|------------------------------|
| Data de criação | |
| Responsável Fábrica (setup) | |
| Destinatário handoff (cliente) | |
| URL pública provisória | `https://` |
| IP público da VM | |
| Notas (SMTP, limitações) | |

---

### C-OCI — Console Oracle Cloud

| Campo | Valor |
|-------|--------|
| Status | [ ] pendente · [ ] criado · [ ] entregue ao cliente |
| Cloud Account / tenancy | |
| Região home | |
| Utilizador console (e-mail/login) | |
| MFA ativado? | [ ] sim · [ ] não |
| Onde está a senha | (só referência ao cofre — não colar aqui no Git) |
| Observação | Conta **nova** ou utilizador **novo** na tenancy; não misturar com homologação antiga |

**Feito quando:** consegue abrir Compute e criar instância Always Free.

---

### C-SSH — Acesso à VM

| Campo | Valor |
|-------|--------|
| Status | [ ] pendente · [ ] criado · [ ] entregue ao cliente |
| Utilizador OS | `ubuntu` (ou o da imagem) |
| IP / hostname SSH | |
| Caminho da chave privada (máquina segura) | |
| Fingerprint da chave pública | |
| Login por senha desativado? | [ ] sim · [ ] ainda não |
| Onde está a chave / passphrase | (cofre) |

**Feito quando:** `ssh -i <chave> ubuntu@<IP>` entra sem usar senha de homologação antiga.

**Geração típica (máquina local da equipe, chave nova):**

```bash
ssh-keygen -t ed25519 -f portal-si-prod -C "portal-si-prod-oracle"
```

Guardar `portal-si-prod` (privada) fora do Git; colar a **pública** na criação da VM na Oracle.

---

### C-DNS — Domínio provisório

| Campo | Valor |
|-------|--------|
| Status | [ ] pendente · [ ] criado · [ ] entregue ao cliente |
| Provedor | DuckDNS / outro: |
| Hostname | |
| Tipo de registo | A → IP da VM |
| Token / login do provedor | (cofre) |
| Domínio definitivo | _ainda não_ — ver PROC-DOMINIO em [`DEPLOY.md`](DEPLOY.md) |

**Feito quando:** o hostname resolve para o IP público atual da VM.

---

### C-ENV — MariaDB / `.env` na VM

| Campo | Valor |
|-------|--------|
| Status | [ ] pendente · [ ] criado · [ ] entregue ao cliente |
| Ficheiro na VM | `~/projeto/.env` |
| `WORDPRESS_DB_PASSWORD` | (cofre) |
| `MARIADB_ROOT_PASSWORD` | (cofre) |
| `chmod 600 .env` | [ ] sim |

**Feito quando:** `docker compose up -d` sobe `db` e `wordpress` sem erro de autenticação.

Modelo versionado sem segredos: [`env.example`](../env.example).

---

### C-WP-ADMIN — WordPress Administrador

| Campo | Valor |
|-------|--------|
| Status | [ ] pendente · [ ] criado · [ ] entregue ao cliente |
| URL wp-admin | `https://<DOMINIO_PROVISORIO>/wp-admin` |
| Utilizador (login) | |
| E-mail da conta | |
| Senha | (cofre) |
| 2FA / Wordfence | [ ] configurado · [ ] pendente |

**Feito quando:** login no wp-admin funciona; tema **Portal SI UFCIRJ** ativo.

A Fábrica pode usar esta conta **só** para configurar. No handoff, a senha (ou reset acordado) fica com o cliente.

---

### C-BACKUP — Destino de backup

| Campo | Valor |
|-------|--------|
| Status | [ ] pendente · [ ] criado · [ ] entregue ao cliente |
| Método | UpdraftPlus / manual VM / ambos |
| Destino | (ex.: pasta na VM, Drive institucional — detalhe no cofre) |
| Frequência | Diário (produção) |
| Último teste de restore? | [ ] não · [ ] sim (data: ) |

**Feito quando:** existe pelo menos um backup datado recuperável + política anotada. Ver [`BACKUP.md`](BACKUP.md).

---

### C-WP-EDITOR — Editores (depois)

Criar **somente** com e-mails confirmados pela coordenação.

| Nome | E-mail | Login WP | Status |
|------|--------|----------|--------|
| | | | [ ] pendente |
| | | | [ ] pendente |

Papel: **Editor** (rotina). Ver [`WORDPRESS-REDAÇÃO-E-PAPÉIS.txt`](../WORDPRESS-REDAÇÃO-E-PAPÉIS.txt) e guias `docs/edicao-*.md`.

---

## Checklist rápido desta fase (antes de PROC-DOCKER completo)

- [ ] C-OCI criado / acessível
- [ ] C-SSH: chave nova + SSH na VM nova OK
- [ ] C-DNS: hostname provisório → IP (pode fechar em paralelo com a VM)
- [ ] Inventário local/cofre atualizado (sem commit de segredos)
- [ ] Decisão registada: remote Git atual vs org CEFET/UFCI **não bloqueia** esta fase (ver conversa de handoff)

**Próximo bloco técnico:** [`DEPLOY.md`](DEPLOY.md) — PROC-OCI (criar VM) com a chave C-SSH, depois PROC-DOCKER.

---

## O que não fazer

| Evitar | Porquê |
|--------|--------|
| Reutilizar VM/volumes/senhas da homologação | Mistura ambiente de teste com produção |
| Mandar senhas no chat do repositório / issue pública | Vazamento |
| Criar admin WordPress “temporário” e esquecer de repassar | Cliente fica sem controlo real |
| Afirmar que formulários enviam e-mail sem SMTP | Limitação conhecida em [`DEPLOY.md`](DEPLOY.md) |

---

*Fábrica de Software — Portal SI / UFCIRJ. Modelo versionado; valores secretos só fora do Git.*
