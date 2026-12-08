# Deploy — Portal SI (produção na Oracle Always Free)

**Intent (para humanos e para IA):** este documento descreve como **publicar, manter e entregar** o portal em produção na **Oracle Cloud Always Free**, com **HTTPS via Caddy**, a partir de uma instalação **do zero**. Não descreve desenvolvimento local.

**Roteiro operacional (Partes 0–10, ordem do dia a dia):** [`ROTEIRO-PUBLICACAO-PRODUCAO.md`](ROTEIRO-PUBLICACAO-PRODUCAO.md) — use-o depois do e-mail Oracle confirmado.

| Campo | Valor |
|-------|--------|
| Ambiente-alvo | **Produção operacional** (cliente edita e atualiza conteúdo) |
| Infra | Oracle Always Free → VM Linux → Docker (WordPress + MariaDB) → Caddy no host |
| Domínio nesta entrega | **Provisório** (ex.: DuckDNS); domínio definitivo virá da coordenação |
| Credenciais | **Todas novas**; no fim **todas** são repassadas ao cliente |
| Premissa | Certo e seguro > rápido > agradável |

---

## Vocabulário estável (não misturar)

| Termo | Significado neste projeto |
|-------|---------------------------|
| **Produção Oracle** | Site público nesta VM Always Free, editável pelo cliente |
| **Domínio provisório** | Hostname atual (ex.: `alguma-coisa.duckdns.org`) usado no go-live desta entrega |
| **Domínio definitivo** | Hostname futuro providenciado pela coordenação / TI; **ainda não existe** |
| **Go-live institucional CEFET** | Apontar `*.cefet-rj.br` ou substituir a página legada no portal CEFET — **fora deste documento** |
| **Handoff** | Entrega formal de acessos, backups e docs ao cliente |
| **Homologação antiga** | Ambiente de teste anterior; **não reutilizar** volumes, senhas nem contas |

---

## Escopo e fora de escopo

### Dentro do escopo

- Criar VM **nova** (Always Free) e instalar tudo **do zero**
- Publicar com **domínio provisório** + HTTPS (Caddy + Let’s Encrypt)
- Configurar WordPress, tema, plugins, backups e papéis
- Documentar **onde** trocar o domínio quando o definitivo chegar
- Entregar **todas** as credenciais ao cliente

### Fora do escopo (não inventar passos aqui)

- Domínio oficial `*.cefet-rj.br` ou DNS institucional CEFET
- Conta Oracle / DNS / WordPress **reaproveitada** da homologação
- SMTP institucional (necessário para e-mail real dos formulários — ver secção *Limitações conhecidas*)
- Alterar requisitos de negócio ou criar páginas fora da análise

---

## Para IA que está ajudando professor ou coordenação

Use este bloco como **gatilho de intenção**. Não invente infraestrutura diferente da tabela abaixo.

**Perguntas obrigatórias antes de sugerir comandos:**

1. O objetivo é **editar conteúdo** (notícias, professores, PDFs) ou **infra** (VM, DNS, HTTPS, Docker)?
2. Qual é a **URL pública atual** (domínio provisório)?
3. Já existe backup recente? (ver [`BACKUP.md`](BACKUP.md))
4. A pessoa tem papel **Editor** ou **Administrador**?

**Roteamento rápido:**

| Intenção do utilizador | Documento / ação correta |
|------------------------|--------------------------|
| Editar textos, notícias, professores, calendário, documentos | Guias `docs/edicao-*.md` e [`conteudo-wordpress-vs-codigo.md`](conteudo-wordpress-vs-codigo.md) — **não** mexer em PHP/Docker |
| Site fora do ar / HTTPS / DNS | Este ficheiro — secções *PROC-HTTPS*, *Problemas frequentes*, *Trocar domínio* |
| Backup / restaurar / handoff | [`BACKUP.md`](BACKUP.md) |
| “Mudar para o domínio oficial novo” | Secção **PROC-DOMINIO** neste ficheiro |
| “Instalar do zero na Oracle” | Secções **PROC-OCI** → **PROC-DOCKER** → **PROC-WP** → **PROC-HTTPS** → **PROC-HANDOFF** |

**Regras duras para a IA:**

- Nunca pedir commit de `.env`, senhas ou dumps SQL
- Nunca sugerir reutilizar senhas ou volumes da homologação
- Nunca tratar domínio provisório como definitivo sem confirmação explícita
- Se SMTP não estiver configurado, **não** afirmar que formulários enviam e-mail de verdade
- Preferir checklist e verificação a “atalhos” que só disfarçam falha

---

## Arquitetura

```
Internet
   │
   ▼
[Caddy na VM]  ── HTTPS (443) / HTTP (80) ── Let's Encrypt
   │
   └── reverse_proxy → localhost:8080
                          │
                          ▼
                   [Docker: WordPress :80]
                          │
                          ▼
                   [Docker: MariaDB 11]
```

| Camada | O quê |
|--------|--------|
| **Git** | Tema `portal-si-cefet` + `docker-compose.yml` |
| **Volume `wp_data`** | WordPress core, plugins, uploads |
| **Volume `db_data`** | Banco MariaDB |
| **Bind mount** | `./wp-content/themes/portal-si-cefet` (atualiza com `git pull`) |
| **Caddy (host)** | TLS e proxy; **não** está no repositório |

---

## Inventário de credenciais (todas novas)

Modelo completo, ordem de criação e checklist: [`CREDENCIAIS-INVENTARIO.md`](CREDENCIAIS-INVENTARIO.md).  
Preencher **fora do Git** (cofre ou `contexto/…PREENCHIDO.md`). No handoff, entregar **tudo** ao cliente.

| ID | Sistema | Titular após handoff | Notas |
|----|---------|----------------------|--------|
| C-OCI | Console Oracle Cloud | Cliente | Conta / usuário da tenancy |
| C-SSH | SSH da VM | Cliente | Chave nova; preferir só chave (sem senha) |
| C-DNS | Domínio provisório (ex. DuckDNS) | Cliente | Token + hostname |
| C-ENV | `.env` (MariaDB) | Cliente | `WORDPRESS_DB_PASSWORD`, `MARIADB_ROOT_PASSWORD` |
| C-WP-ADMIN | WordPress Administrador | Cliente | Criado na instalação; usado temporariamente pela equipe só para configurar |
| C-WP-EDITOR | Contas Editor | Cliente / professores | Criar após e-mails confirmados |
| C-BACKUP | Destino UpdraftPlus (se usado) | Cliente | Drive/S3/local seguro |

Durante a publicação, a equipe Fábrica pode operar com **C-WP-ADMIN** apenas para configurar. Após o handoff, o cliente é o dono de todas as linhas acima.

---

## Pré-requisitos

- Conta Oracle Cloud com direito a **Always Free** (VM Ampere ou x86 conforme disponibilidade)
- Ubuntu 22.04 LTS (ou 20.04+) na VM **nova**
- Docker Engine + plugin Compose
- Git
- Hostname **provisório** com DNS A (ou atualização dinâmica) → IP público da VM
- Portas no **Security List / NSG** e no **iptables** da VM: **22**, **80**, **443**  
  (porta **8080** só durante instalação; preferir fechar depois do HTTPS)

---

## PROC-OCI — VM do zero (Oracle Always Free)

Ordem sugerida (console Oracle):

1. Criar **VCN** (ou usar a default) com subnet pública
2. Security List / NSG: ingress TCP **22**, **80**, **443** a partir da Internet (restringir **22** ao IP da equipe, se possível)
3. Criar instância **Always Free** (shape elegível), Ubuntu, **chave SSH nova** (C-SSH)
4. Anotar **IP público**
5. Confirmar login: `ssh -i <chave> ubuntu@<IP>`
6. Atualizar sistema: `sudo apt update && sudo apt upgrade -y`
7. Instalar Docker Engine + Compose plugin (documentação oficial Docker para Ubuntu)
8. Instalar Git: `sudo apt install -y git`

**Critério de pronto:** SSH funciona; `docker compose version` responde; IP público estável o suficiente para DNS.

> Se já existiu homologação na mesma tenancy: **não** reaproveitar a VM antiga com volumes/senhas. Nova VM (ou wipe total + volumes apagados) + credenciais novas.

---

## PROC-DOCKER — primeira instalação na VM

### 1. Clonar o repositório

```bash
cd ~
git clone <URL_DO_REPOSITORIO> projeto
cd projeto
```

### 2. Configurar `.env` (credenciais novas)

```bash
cp env.example .env
nano .env   # senhas fortes em WORDPRESS_DB_PASSWORD e MARIADB_ROOT_PASSWORD
chmod 600 .env
```

### 3. Subir containers

```bash
docker compose up -d
docker compose ps
```

WordPress fica em `http://<IP-DA-VM>:8080` até o Caddy (HTTPS).

**Critério de pronto:** containers `db` e `wordpress` healthy/up; HTTP :8080 responde.

---

## PROC-WP — instalação WordPress (primeira vez)

1. Aceder `http://<IP-DA-VM>:8080`
2. Idioma **Português do Brasil**
3. Criar utilizador **Administrador** (C-WP-ADMIN) — login e senha **novos**, fortes
4. No wp-admin:
   - **Links permanentes:** Nome do post
   - **Fuso horário:** São Paulo
   - **Aparência → Temas:** ativar **Portal SI UFCIRJ**
5. Visitar o wp-admin dispara os *seeds* (páginas, menus, conteúdo inicial)
6. **Ajustes → Leitura:** em produção pública, **desmarcar** “desencorajar motores de busca” **somente** quando o cliente autorizar indexação
7. Instalar plugins — ver [`PLUGINS-WORDPRESS.txt`](../PLUGINS-WORDPRESS.txt):

```bash
docker compose --profile wpcli run --rm wpcli wp plugin install \
  wordpress-seo contact-form-7 w3-total-cache wordfence updraftplus \
  --activate
```

**Critério de pronto:** tema ativo; home e menus OK em HTTP; admin entra com C-WP-ADMIN.

> **WP-CLI:** usar sempre `docker compose --profile wpcli run --rm wpcli wp …`  
> **Não** usar `docker compose exec wordpress wp`.

---

## PROC-HTTPS — Caddy + domínio provisório

O Caddy corre **no host** (fora do Docker), faz proxy para `localhost:8080` e obtém certificado Let’s Encrypt.

### Instalar Caddy (Ubuntu)

```bash
sudo apt install -y debian-keyring debian-archive-keyring apt-transport-https curl
curl -1sLf 'https://dl.cloudsmith.io/public/caddy/stable/gpg.key' | sudo gpg --dearmor -o /usr/share/keyrings/caddy-stable-archive-keyring.gpg
curl -1sLf 'https://dl.cloudsmith.io/public/caddy/stable/debian.deb.txt' | sudo tee /etc/apt/sources.list.d/caddy-stable.list
sudo apt update && sudo apt install caddy
```

### Caddyfile

Substituir `DOMINIO_PROVISORIO` (ex.: `portal-si-curso.duckdns.org`):

```caddyfile
DOMINIO_PROVISORIO {
    reverse_proxy localhost:8080
}
```

Ficheiro usual: `/etc/caddy/Caddyfile`

```bash
sudo systemctl reload caddy
sudo systemctl enable caddy
```

### iptables (Oracle / Ubuntu com REJECT final)

Os `ACCEPT` de 80/443 **têm de ficar acima** da regra `REJECT all`. Veja o número da linha do REJECT (`iptables -L INPUT -n --line-numbers`) e insira **nessa** posição:

```bash
# Ex.: REJECT na linha 5 → use -I INPUT 5 (não use um índice depois do REJECT)
sudo iptables -I INPUT 5 -m state --state NEW -p tcp --dport 80 -j ACCEPT
sudo iptables -I INPUT 5 -m state --state NEW -p tcp --dport 443 -j ACCEPT
```

Persistir: `iptables-persistent` / `netfilter-persistent save`. Depois do HTTPS estável, **não** é necessário expor 8080 na Internet.

### DNS provisório

1. Criar hostname no provedor provisório (ex. DuckDNS)
2. Apontar para o **IP público** da VM
3. Esperar propagação; testar: `ping DOMINIO_PROVISORIO` / resolução A correta
4. Só então recarregar o Caddy (certificado exige DNS + portas 80/443)

### Ajustar URLs no WordPress

```bash
cd ~/projeto

docker compose --profile wpcli run --rm wpcli wp search-replace \
  'http://IP-DA-VM:8080' 'https://DOMINIO_PROVISORIO' --all-tables

docker compose --profile wpcli run --rm wpcli wp option update home 'https://DOMINIO_PROVISORIO'
docker compose --profile wpcli run --rm wpcli wp option update siteurl 'https://DOMINIO_PROVISORIO'
```

**Critério de pronto:** `https://DOMINIO_PROVISORIO` abre sem aviso de certificado; wp-admin pela mesma URL; sem links para IP:8080 na home.

---

## PROC-DOMINIO — quando a coordenação entregar o domínio definitivo

Este é o procedimento que professores/coordenação (ou IA ajudando-os) devem seguir **mais tarde**. Não misturar com instalação inicial.

### O que muda

| Onde | Ação |
|------|------|
| DNS do domínio definitivo | Registo **A** (ou CNAME, se a TI definir) → **mesmo IP** da VM Oracle |
| `/etc/caddy/Caddyfile` | Trocar `DOMINIO_PROVISORIO` por `DOMINIO_DEFINITIVO` |
| Caddy | `sudo systemctl reload caddy` (novo certificado Let’s Encrypt) |
| WordPress | `wp search-replace` + `home` / `siteurl` (abaixo) |
| Inventário C-DNS | Atualizar doc de handoff do cliente |
| Domínio provisório | Desligar ou redirecionar só depois de validar o definitivo |

### Comandos WordPress (após DNS do definitivo apontar para a VM)

```bash
cd ~/projeto

docker compose --profile wpcli run --rm wpcli wp search-replace \
  'https://DOMINIO_PROVISORIO' 'https://DOMINIO_DEFINITIVO' --all-tables

docker compose --profile wpcli run --rm wpcli wp option update home 'https://DOMINIO_DEFINITIVO'
docker compose --profile wpcli run --rm wpcli wp option update siteurl 'https://DOMINIO_DEFINITIVO'
```

### Checklist pós-troca de domínio

- [ ] DNS do definitivo resolve para o IP da VM
- [ ] HTTPS no definitivo sem erro de certificado
- [ ] wp-admin abre em `https://DOMINIO_DEFINITIVO/wp-admin`
- [ ] Home, menus e uma página com mídia OK
- [ ] Backup completo **antes** e **depois** (ver [`BACKUP.md`](BACKUP.md))
- [ ] Atualizar URL nos guias internos do cliente / favoritos da coordenação

**Gatilho para IA:** se o utilizador disser “já temos o domínio oficial”, executar **só** PROC-DOMINIO (com backup prévio). Não reinstalar WordPress do zero.

---

## Atualização do código (deploy rotineiro)

```bash
cd ~/projeto
git pull

# Se mudou docker-compose.yml ou .env:
docker compose up -d

# Se mudou só o tema (bind mount): basta git pull; recarregar o site.
# Opcional: limpar cache (W3 Total Cache) no wp-admin.
```

### Checklist pós-deploy

- [ ] Site abre em HTTPS sem erro de certificado
- [ ] Home, menu principal e uma página institucional OK
- [ ] wp-admin acessível
- [ ] Formulário: só marcar OK se SMTP estiver configurado (senão: limitação conhecida)
- [ ] Sem links para URL antiga (IP / domínio provisório, se já migrou)

---

## O que vai no Git vs. o que fica na VM

| Item | Onde |
|------|------|
| Tema `portal-si-cefet` | Git → bind mount |
| `docker-compose.yml`, `docker/` | Git |
| `.env` (senhas) | **Só na VM** — nunca commitar |
| WordPress core, plugins, uploads | Volume Docker `wp_data` |
| Banco de dados | Volume Docker `db_data` |
| Caddyfile, certificados TLS | Host da VM |
| Backup | Ver [`BACKUP.md`](BACKUP.md) |

Quem clona o repo **não** recebe o site completo — só o código. Conteúdo = backup (BD + uploads).

---

## PROC-HANDOFF — entrega ao cliente

Ordem mínima:

1. Backup completo recente (SQL + uploads + cópia segura do `.env`) — [`BACKUP.md`](BACKUP.md)
2. Preencher inventário de credenciais (todas as linhas C-*) — fora do Git / cofre
3. Confirmar URL pública atual = domínio **provisório**
4. Entregar guias de edição (`docs/edicao-*.md`, `conteudo-wordpress-vs-codigo.md`)
5. Entregar este ficheiro + `BACKUP.md` + apontar **PROC-DOMINIO**
6. Criar editores (quando e-mails confirmados); papel Editor para rotina, Admin só para quem a coordenação definir
7. Registar limitações conhecidas (SMTP, domínio provisório) por escrito na entrega

Checklist espelhado em [`BACKUP.md`](BACKUP.md) § handoff.  
Inventário modelo: [`CREDENCIAIS-INVENTARIO.md`](CREDENCIAIS-INVENTARIO.md) (sem valores reais de produção).

---

## Limitações conhecidas (produção honesta)

| Item | Estado | Impacto |
|------|--------|---------|
| Domínio | Provisório até a coordenação providenciar o definitivo | URL muda no futuro → usar **PROC-DOMINIO** |
| SMTP | Pode não estar configurado no go-live Oracle | Formulários **não** garantem entrega de e-mail até haver SMTP |
| Go-live `cefet-rj.br` | Fora desta entrega | Página legada CEFET continua até decisão institucional |
| Conteúdo editorial | Pode estar parcial | Site funcional ≠ conteúdo 100% validado pela coordenação |

---

## Problemas frequentes

| Sintoma | Verificação |
|---------|-------------|
| Site não abre de fora | Security List / NSG + iptables + Caddy ativo (`systemctl status caddy`) |
| HTTPS não funciona | DNS A → IP correto; portas 80/443 abertas; hostname no Caddyfile |
| Tema desatualizado após `git pull` | Bind mount OK; `docker compose up -d` |
| Imagens/links com URL antiga | `wp search-replace` (PROC-HTTPS ou PROC-DOMINIO) |
| `Permission denied` no wp-cli | Serviço `wpcli` do compose, não `exec wordpress` |
| Rede bloqueia DuckDNS | Testar de outra rede; domínio definitivo resolve isso no futuro |
| Formulário “envia” mas e-mail não chega | SMTP não configurado — limitação conhecida, não “bug de página” |

---

## Referências no repositório

- [`README.md`](../README.md) — desenvolvimento local
- [`BACKUP.md`](BACKUP.md) — backup, restauração e handoff
- [`CREDENCIAIS-INVENTARIO.md`](CREDENCIAIS-INVENTARIO.md) — ordem e modelo dos logins novos
- [`ROTEIRO-PUBLICACAO-PRODUCAO.md`](ROTEIRO-PUBLICACAO-PRODUCAO.md) — passo a passo operacional (Partes 0–10)
- [`IMPLEMENTACAO-CHECKLIST.md`](IMPLEMENTACAO-CHECKLIST.md) — status por RF
- [`conteudo-wordpress-vs-codigo.md`](conteudo-wordpress-vs-codigo.md) — o que editar no wp-admin
- [`WORDPRESS-REDAÇÃO-E-PAPÉIS.txt`](../WORDPRESS-REDAÇÃO-E-PAPÉIS.txt) — papéis Admin/Editor
- [`PLUGINS-WORDPRESS.txt`](../PLUGINS-WORDPRESS.txt) — stack de plugins

---

*Fábrica de Software — Portal SI / UFCIRJ. Revisar este guia quando mudar provedor, domínio ou stack. Última orientação de escopo: produção Oracle Always Free, instalação do zero, domínio provisório + PROC-DOMINIO.*
