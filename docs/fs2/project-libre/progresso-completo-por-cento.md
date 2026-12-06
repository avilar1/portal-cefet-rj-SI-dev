# Completo por cento — no Project Libre (não no Microsoft Project)

No Libre a coluna se chama **Completo por cento** (em PT-BR).  
O XML MSPDI ainda usa a tag inglesa `PercentComplete` por baixo — é o formato de troca —, mas o **importador do Libre costuma zerar esse campo** ao abrir XML. Não é bug do nosso roteiro: é limitação conhecida do Libre.

## Fluxo que funciona na apresentação

1. **Arquivo → Abrir** → `cronograma-portal-si-fs2.xml`  
   (traz EAP, FS, recursos, datas, custos, baseline).
2. Preencher **Completo por cento** uma vez (tabela abaixo).  
   Atalho: selecione várias tarefas feitas → digite `100` → Enter.
3. **Arquivo → Salvar como** → `cronograma-portal-si-fs2.pod`  
4. Na apresentação, abra o **`.pod`**, não o XML de novo.

## Valores (status 26/11/2026)

| Completo por cento | O quê |
| ---: | --- |
| **100** | Todas as folhas de **S0–S4** + **pausa técnica** + Marco **M1** + custo fixo **computadores** |
| **70** | **preparar VM Oracle** + custos **energia** e **internet** |
| **25** | **apresentação da disciplina (Libre + demo)** |
| **0** | Publicar / teste / credenciais / M2 / M3 / doc DEPLOY / contingência / reserva |

Resumos (S0, S1…) o Libre calcula sozinho a partir das folhas.
