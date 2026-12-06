# Teste — RF16 Canal de parceiros

**Funcionalidade:** formulário/CTA de parceria → destino `Cocsi@cefet-rj.br`  
**Ambiente:** Docker local `http://localhost:8080`  
**Tema:** `portal-si-cefet` 0.8.7+

---

## Casos

| ID | Caso | Esperado |
|----|------|----------|
| T1 | GET Contato com `?assunto=parceria` | Assunto «Parceria» pré-selecionado; Cocsi visível |
| T2 | GET Fábrica de Software | CTA com `assunto=parceria`; Cocsi no mailto |
| T3 | Destinatário PHP (`parceria`) | `Cocsi@cefet-rj.br` |
| T4 | Destinatário PHP (`duvida`) | Coordenação (`coord.si@…`), ≠ Cocsi |
| T5 | POST formulário parceria + consentimento | Redirect `contato=ok` ou `ok-demo` + `ref=` |

`ok-demo` = formulário aceito, mas `wp_mail` não enviou (SMTP ausente no local). Ainda conta como fluxo OK da aplicação.

---

## Como rodar

```bash
# 1) Asserções PHP (container WordPress)
docker compose exec -T wordpress php wp-content/themes/portal-si-cefet/bin/test-rf16-parceiros.php

# 2) Smoke HTTP + POST
node scripts/test-rf16-parceiros.mjs http://localhost:8080
```

---

## Resultado (06/12/2026)

| Suite | Resultado |
|-------|-----------|
| PHP (`bin/test-rf16-parceiros.php`) | **8 pass / 0 fail** — parceria→Cocsi; dúvida→coord.si; CTA URL correta |
| Node (`scripts/test-rf16-parceiros.mjs`) | **14 pass / 0 fail** — páginas, pré-seleção, POST → `contato=ok-demo&ref=SI-…` |

**Veredito:** RF16 **aprovado** no ambiente local. Para e-mail real na caixa Cocsi, configurar SMTP no go-live (`docs/DEPLOY.md`).
