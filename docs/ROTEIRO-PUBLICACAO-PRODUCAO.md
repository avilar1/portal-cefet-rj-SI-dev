# Roteiro de publicação — produção Oracle (passo a passo)

**Para ler quando:** o e-mail da coordenação **já foi confirmado**, a conta Oracle está **utilizável** (login no console) e o MFA temporário da Fábrica (opção B) está ativo.

**Como usar:** uma **Parte** por vez. Não salte critérios de “feito”. Anote credenciais só no cofre / `contexto/…PREENCHIDO.md` (nunca no Git).

| Documento irmão | Função |
|-----------------|--------|
| [`CREDENCIAIS-INVENTARIO.md`](CREDENCIAIS-INVENTARIO.md) | O que criar e onde registar (C-*) |
| [`DEPLOY.md`](DEPLOY.md) | Arquitetura, PROC-*, domínio futuro, handoff |
| [`BACKUP.md`](BACKUP.md) | Backup e checklist de entrega |

**Premissa:** certo e seguro > rápido > agradável.  
**Coordenação:** depois do signup, só volta a ser crítica na **call de handoff** (e depois para editores / domínio definitivo).

---

## Ponto de partida (já deve estar feito)

Antes da Parte 1, confirme:

- [ ] Conta Oracle com e-mail da coordenação **verificado**
- [ ] Consegue entrar em https://cloud.oracle.com/
- [ ] MFA **seu** (Fábrica) ativo na conta — handoff do MFA na call final
- [ ] Cartão/telefone do signup concluídos (se a Oracle pediu)
- [ ] Inventário local aberto para ir marcando C-OCI como **criado**

Se algo falhar aqui, **não** avance — volte ao cadastro Oracle.

---

## Mapa das partes

| Parte | Nome | Você precisa da coordenação? | Credenciais |
|------:|------|------------------------------|-------------|
| 0 | Fechar C-OCI no inventário | Não (já confirmaram e-mail) | C-OCI |
| 1 | Chave SSH nova | Não | C-SSH (gerar) |
| 2 | Rede + VM Always Free | Não | C-SSH (colar pública) |
| 3 | SSH + Docker + Git na VM | Não | — |
| 4 | Domínio provisório (DNS) | Não | C-DNS |
| 5 | Clonar repo + `.env` + containers | Não | C-ENV |
| 6 | Instalar WordPress + tema + plugins | Não | C-WP-ADMIN |
| 7 | Caddy + HTTPS + URLs | Não | — |
| 8 | Backup de teste + endurecimento mínimo | Não | C-BACKUP |
| 9 | Validação (checklist) | Não | — |
| 10 | Handoff (call com cliente) | **Sim — call** | Todas + MFA deles |

---

## Parte 0 — Registar C-OCI

### O que você faz
1. No inventário preenchido (fora do Git), marque C-OCI: tenancy, região home, e-mail admin, MFA Fábrica até call.
2. Anote a **região** que vai usar para a VM (ex.: `sa-saopaulo-1` ou a free tier disponível na conta).

### Feito quando
- [ ] Login no console OK
- [ ] C-OCI marcado como criado no cofre

### Depois
Comece a **Parte 1**.

---

## Parte 1 — Gerar chave SSH (C-SSH)

Faça **no seu PC** (PowerShell ou WSL), **antes** de criar a VM.

### O que você precisa
- Pasta segura fora do repositório do projeto (ex.: gestor de chaves / pasta pessoal de chaves)

### Passo a passo

**PowerShell (Windows):**

```powershell
ssh-keygen -t ed25519 -f $HOME\.ssh\portal-si-prod -C "portal-si-prod-oracle"
```

- Quando pedir passphrase: use uma **forte** e guarde no cofre (recomendado).
- Ficheiros:
  - Privada: `portal-si-prod` → **nunca** commit, nunca enviar por chat
  - Pública: `portal-si-prod.pub` → vai na Oracle

Ver a pública (para copiar depois):

```powershell
Get-Content $HOME\.ssh\portal-si-prod.pub
```

### Feito quando
- [ ] Par de chaves criado
- [ ] C-SSH no inventário: caminho da privada + nota “passphrase no cofre”
- [ ] Pública pronta para colar na criação da VM

### Depois
**Parte 2** (console Oracle).

---

## Parte 2 — Rede e VM Always Free (PROC-OCI)

### O que você precisa
- Console Oracle aberto
- Conteúdo de `portal-si-prod.pub`

### 2.1 Rede (VCN)

Na maior parte das contas novas a Oracle já cria uma **VCN default**. Se existir, use-a.

Garanta regras de **ingress** (Security List da subnet pública **ou** NSG da instância):

| Porta | Protocolo | Origem sugerida | Motivo |
|------:|-----------|-----------------|--------|
| 22 | TCP | Seu IP (melhor) ou `0.0.0.0/0` só se necessário | SSH |
| 80 | TCP | `0.0.0.0/0` | HTTP / Let’s Encrypt |
| 443 | TCP | `0.0.0.0/0` | HTTPS |

Egress: permitir saída (default costuma bastar).

### 2.2 Criar a instância

1. **Compute → Instances → Create instance**
2. Nome: ex. `portal-si-prod`
3. Imagem: **Ubuntu 22.04** (Minimal ou Canonical)
4. Shape: elegível **Always Free**
   - Preferência comum: Ampere (`VM.Standard.A1.Flex`) com 1 OCPU / 6 GB se a cota free permitir  
   - Alternativa: shape x86 Always Free da região, se Ampere estiver indisponível
5. Rede: subnet **pública**; atribuir **IP público**
6. Chave SSH: colar o conteúdo de `portal-si-prod.pub` (não a privada)
7. Criar e esperar estado **Running**
8. Anotar o **IP público**

> VM **nova**. Não reutilize instância/volumes da homologação.

### Feito quando
- [ ] Instância Running
- [ ] IP público anotado no inventário (metadados)

### Depois
**Parte 3** (primeiro SSH). Se o SSH falhar, não avance para Docker.

---

## Parte 3 — Entrar na VM, atualizar, Docker, Git

### 3.1 Testar SSH

No seu PC:

```powershell
ssh -i $HOME\.ssh\portal-si-prod ubuntu@IP_PUBLICO
```

(Substitua `IP_PUBLICO`. Em algumas imagens o user é `ubuntu`.)

Se pedir confirmação de fingerprint: confira uma vez e aceite.

### 3.2 Atualizar o sistema (na VM)

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y git ca-certificates curl
```

### 3.3 Firewall na VM (iptables — frequente na Oracle)

Muitas imagens Ubuntu na OCI têm **REJECT all** no meio/fim da chain. Os `ACCEPT` de 80/443 **têm de ficar acima** dessa linha.  
Veja o número da linha do REJECT e **insira nessa posição** (empurra o REJECT para baixo):

```bash
sudo iptables -L INPUT -n --line-numbers
# Ex.: se REJECT estiver na linha 5:
sudo iptables -I INPUT 5 -m state --state NEW -p tcp --dport 80 -j ACCEPT
sudo iptables -I INPUT 5 -m state --state NEW -p tcp --dport 443 -j ACCEPT
```

> **Erro comum:** `iptables -I INPUT 6` quando o REJECT já está na 5 → as regras novas ficam **depois** do REJECT e **não valem** (timeout no HTTPS; Caddy falha no Let’s Encrypt).

Durante a instalação do WordPress (antes do Caddy), se for aceder por IP:8080 de fora, abra 8080 **também antes** do REJECT. Depois do HTTPS estável, pode remover 8080.

Persista as regras:

```bash
sudo apt install -y iptables-persistent
sudo netfilter-persistent save
```

**Security List da Oracle** e **iptables** têm de estar os dois corretos.

### 3.4 Instalar Docker Engine + Compose plugin

Siga a documentação oficial Docker para Ubuntu (repositório Docker, não só o pacote antigo `docker.io` se puder evitar). Depois:

```bash
sudo usermod -aG docker ubuntu
```

Saia do SSH e entre de novo para o grupo `docker` valer.

Verificar:

```bash
docker version
docker compose version
git --version
```

### Feito quando
- [ ] SSH com a chave nova OK
- [ ] `docker compose version` responde
- [ ] Git instalado
- [ ] C-SSH marcado como criado / testado

### Depois
**Parte 4** (DNS) — pode ser em paralelo mental, mas o IP já existe. Ou vá à Parte 5 e volte ao DNS antes do HTTPS.

---

## Parte 4 — Domínio provisório (C-DNS)

### O que você faz
1. Crie um hostname num provedor provisório (ex.: [DuckDNS](https://www.duckdns.org/)).
2. Aponte para o **IP público** da VM (registo A / update do DuckDNS).
3. Guarde login/token no cofre (C-DNS).
4. Teste resolução (no PC):

```powershell
nslookup SEU_HOSTNAME.duckdns.org
```

Tem de devolver o IP da VM.

### Feito quando
- [ ] Hostname resolve para o IP certo
- [ ] C-DNS registado no inventário

### Nota
A coordenação **não** precisa desta etapa. Domínio definitivo = depois (`PROC-DOMINIO` no [`DEPLOY.md`](DEPLOY.md)).

### Depois
Se a Parte 3 já estiver feita → **Parte 5**.  
Se ainda não criou a VM → volte à Parte 2/3 e deixe o DNS para quando tiver IP.

---

## Parte 5 — Código + `.env` + containers (PROC-DOCKER / C-ENV)

Na VM, via SSH:

### 5.1 Clonar

```bash
cd ~
git clone URL_DO_REPOSITORIO projeto
cd projeto
```

(`URL_DO_REPOSITORIO` = remote atual da Fábrica; mudar para a org depois não exige reinstalar o site.)

### 5.2 `.env` novo

```bash
cp env.example .env
nano .env
```

Defina senhas **fortes e novas** em:

- `WORDPRESS_DB_PASSWORD`
- `MARIADB_ROOT_PASSWORD`

```bash
chmod 600 .env
```

Guarde as mesmas senhas no cofre (C-ENV).

### 5.3 Subir

```bash
docker compose up -d
docker compose ps
```

Teste no browser (do seu PC): `http://IP_PUBLICO:8080`  
(Security List + iptables com 8080, se ainda estiver nessa fase.)

### Feito quando
- [ ] Containers `db` e `wordpress` up/healthy
- [ ] Assistente WordPress abre em `:8080`
- [ ] C-ENV no inventário

### Depois
**Parte 6**.

---

## Parte 6 — WordPress (PROC-WP / C-WP-ADMIN)

### No browser (`http://IP:8080`)

1. Idioma: **Português do Brasil**
2. Título do site: alinhado ao curso / UFCIRJ (combinado com o que já está no tema)
3. Utilizador admin: **login novo** (evite `admin` se puder)
4. Senha forte → cofre (C-WP-ADMIN)
5. E-mail: preferir e-mail da coordenação (recuperação)
6. Concluir instalação

### No wp-admin

1. **Ajustes → Links permanentes →** Nome do post → Guardar  
2. **Ajustes → Geral →** Fuso horário: São Paulo  
3. **Aparência → Temas →** ativar **Portal SI UFCIRJ**  
4. Recarregar o painel (dispara seeds)  
5. **Ajustes → Leitura:** manter “desencorajar motores de busca” **ligado** até o cliente autorizar indexação pública  

### Plugins (na VM, pasta do projeto)

```bash
cd ~/projeto
docker compose --profile wpcli run --rm wpcli wp plugin install \
  wordpress-seo contact-form-7 w3-total-cache wordfence updraftplus \
  --activate
```

Complete assistentes mínimos no wp-admin (Yoast, Wordfence learning mode, etc.) — ver [`PLUGINS-WORDPRESS.txt`](../PLUGINS-WORDPRESS.txt).

### Feito quando
- [ ] Tema ativo; home e menus OK em HTTP
- [ ] Login C-WP-ADMIN OK
- [ ] Plugins listados ativos

### Depois
**Parte 7** (HTTPS). Não declare “site em produção” só com IP:8080.

---

## Parte 7 — Caddy + HTTPS (PROC-HTTPS)

### Pré-requisito
- [ ] Parte 4: DNS provisório → IP da VM

### 7.1 Instalar Caddy (na VM)

```bash
sudo apt install -y debian-keyring debian-archive-keyring apt-transport-https curl
curl -1sLf 'https://dl.cloudsmith.io/public/caddy/stable/gpg.key' | sudo gpg --dearmor -o /usr/share/keyrings/caddy-stable-archive-keyring.gpg
curl -1sLf 'https://dl.cloudsmith.io/public/caddy/stable/debian.deb.txt' | sudo tee /etc/apt/sources.list.d/caddy-stable.list
sudo apt update && sudo apt install caddy
```

### 7.2 Caddyfile

Edite `/etc/caddy/Caddyfile` (substitua pelo hostname real):

```caddyfile
SEU_HOSTNAME.duckdns.org {
    reverse_proxy localhost:8080
}
```

```bash
sudo systemctl reload caddy
sudo systemctl enable caddy
sudo systemctl status caddy
```

### 7.3 URLs no WordPress

```bash
cd ~/projeto

docker compose --profile wpcli run --rm wpcli wp search-replace \
  'http://IP_PUBLICO:8080' 'https://SEU_HOSTNAME.duckdns.org' --all-tables

docker compose --profile wpcli run --rm wpcli wp option update home 'https://SEU_HOSTNAME.duckdns.org'
docker compose --profile wpcli run --rm wpcli wp option update siteurl 'https://SEU_HOSTNAME.duckdns.org'
```

### 7.4 Fechar 8080 na Internet (recomendado)

Remova a regra de ingress 8080 na Security List / iptables quando HTTPS estiver estável. O Caddy escuta 80/443 no host e faz proxy para localhost:8080.

### Feito quando
- [ ] `https://SEU_HOSTNAME…` abre **sem** aviso de certificado
- [ ] wp-admin pela URL HTTPS
- [ ] Sem links óbvios para `IP:8080` na home

### Depois
**Parte 8**.

---

## Parte 8 — Backup de teste (C-BACKUP) + mínimo de produção

### Backup
1. Siga [`BACKUP.md`](BACKUP.md) §1 (SQL + uploads) **ou** UpdraftPlus “backup agora” + descarregar.
2. Guarde uma cópia **fora** da VM.
3. Marque C-BACKUP no inventário.

### Endurecimento mínimo
- [ ] Wordfence: e-mail de alertas = e-mail da coordenação (ou o que combinarem)
- [ ] Confirmar `.env` com `chmod 600`
- [ ] SSH só por chave; anotar se ainda há login por senha (preferir desativar)
- [ ] Indexação: só desmarcar “desencorajar” com autorização explícita do cliente

### Limitações a aceitar por escrito (não esconder)
- Domínio ainda **provisório**
- Formulários podem **não** enviar e-mail real sem SMTP
- Editores (C-WP-EDITOR) podem ficar para depois

### Feito quando
- [ ] Pelo menos um backup datado recuperável existe fora da VM

### Depois
**Parte 9**.

---

## Parte 9 — Validação (você sozinho)

Marque com honestidade:

- [ ] HTTPS OK (cadeado / sem erro)
- [ ] Home + menu + 1 página institucional
- [ ] wp-admin OK
- [ ] Uma edição de teste (ex.: rascunho de notícia) e publicação
- [ ] Calendário / documentos: upload de PDF de teste (se aplicável)
- [ ] Formulário: se SMTP não existir, **não** marque como “e-mail OK” — só “formulário grava/envia para o plugin”
- [ ] Inventário C-OCI … C-BACKUP preenchido no cofre

Se algo falhar: **pare**, anote o sintoma, consulte “Problemas frequentes” em [`DEPLOY.md`](DEPLOY.md). Não “maquie” com cache ou URL errada.

### Depois
Agende a **Parte 10** com a coordenação.

---

## Parte 10 — Handoff (call com o cliente)

### O que a coordenação precisa na call
- Acesso à **caixa de e-mail** da conta Oracle
- Telemóvel/app autenticador para **MFA novo**
- Cofre / local seguro para guardar senhas

### Roteiro da call (ordem)
1. Entregar URL pública provisória  
2. Oracle: **senha nova** definida por eles → remover MFA da Fábrica → **MFA deles** + códigos de recuperação  
3. Entregar C-SSH (chave / acesso) e C-DNS  
4. Entregar C-ENV + C-WP-ADMIN (ou reset de senha WP na call)  
5. Mostrar guias `docs/edicao-*.md` e [`conteudo-wordpress-vs-codigo.md`](conteudo-wordpress-vs-codigo.md)  
6. Explicar **PROC-DOMINIO** (quando tiverem domínio definitivo)  
7. Explicar limitações (SMTP, provisório, editores)  
8. Checklist [`BACKUP.md`](BACKUP.md) § handoff  

### Feito quando
- [ ] Cliente entra sozinho no console Oracle (MFA deles)
- [ ] Cliente entra no wp-admin
- [ ] Inventário marcado como **entregue** (cofre do cliente — fora do Git)
- [ ] Cliente recebe guias `edicao-*.md` + `DEPLOY.md` / `BACKUP.md`
- [ ] Fábrica sem MFA/senha “oficial” retida como dona

---

## Se travar no meio

| Situação | Ação |
|----------|------|
| Aguardando só a call de handoff | Site pode ficar no ar; não atrase backup |
| DNS não propaga | Não force Caddy/LE; espere resolução correta |
| Sem cota Always Free / shape | Pare e resolva cota/região — não improvisar VM paga sem acordo |
| Dúvida de comando | Volte a esta Parte + [`DEPLOY.md`](DEPLOY.md); não misture com homologação antiga |

### Gatilho para IA / assistente

Ao retomar: diga **qual Parte** está (ex.: “fechei Parte 3, vou à 4”) e o que já está verde no checklist. Não peça à IA para guardar senhas no repositório.

---

*Fábrica de Software — Portal SI / UFCIRJ. Roteiro operacional da publicação; detalhes de arquitetura e domínio futuro em DEPLOY.md.*
