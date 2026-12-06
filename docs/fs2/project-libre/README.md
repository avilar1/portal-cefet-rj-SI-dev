# Project Libre — Portal SI CEFET/RJ (FS II)

Arquivo pronto para a apresentação de engenharia de projeto.

## Abrir no Project Libre

Isto é **Project Libre**, não Microsoft Project. Na interface PT-BR a coluna é **Completo por cento** (não “% Complete”). O XML só carrega estrutura; o Libre **quase sempre zera** o progresso no import — use o fluxo abaixo.

1. Instale o [Project Libre](https://www.projectlibre.com/) (se ainda não tiver).
2. **Arquivo → Abrir** → `cronograma-portal-si-fs2.xml` (EAP, FS, recursos, datas, custos).
3. Preencha **Completo por cento** uma vez — ver [`progresso-completo-por-cento.md`](progresso-completo-por-cento.md) (100 / 70 / 25).
4. **Arquivo → Salvar como** → `cronograma-portal-si-fs2.pod`.
5. Na apresentação, abra o **`.pod`**.

## O que o arquivo contém (boas práticas)

| Elemento | Conteúdo |
| --- | --- |
| **EAP / WBS** | Projeto → sprints → atividades |
| **Rede FS** | Predecessoras reais; mesmo recurso em série (nivelado) |
| **Paralelismo** | Só entre pessoas diferentes |
| **Caminho crítico** | Pausa → prep VM → publish → teste/credenciais → M2 |
| **SNET pontual** | Pausa 05/11, prep 19/11, M2 04/12, M3 ≥07/12 (decisões de calendário) |
| **Baseline 0** | Plano original (go-live **15/11**) |
| **Contingência** | Filas pós-M2 por pessoa (residual / insumo externo) |
| **Recursos** | Yago (Gerente), Mauro, Caleb, Nicolas, Equipe |
| **Status / %** | **26/11/2026** — prep ~70%; S0–S4 concluídas |
| **Custos** | Charter (~R$ 80 mil) + indiretos: PCs R$ 2.400, energia R$ 720, internet R$ 480 |

## Datas vigentes (após adiamento de 1 semana)

- **M2 go-live Oracle + credenciais:** 04/12/2026  
- **M3 entrega acadêmica:** 08/12/2026 (07/12 é domingo; calendário útil)  
- **Prep VM:** 19–26/11 (~70% em 26/11)  
- **Publish / teste / credenciais:** 27/11–03/12  

O gerador aborta se detectar a mesma pessoa em duas tarefas 100% sobrepostas.

## Custos no Project Libre

1. Abra o XML e insira as colunas **Custo**, **Custo real**, **Trabalho**.
2. Em **Recursos**, confira a **Taxa padrão** (R$/h do Charter).
3. Pacote de custos: hospedagem R$ 800 + contingência R$ 10.434 (Charter) + **computadores** R$ 2.400 + **energia** R$ 720 + **internet** R$ 480.
4. Charter sozinho ≈ **R$ 79.994**; com indiretos o total no Libre é maior. Desembolso acadêmico real = **R$ 0**.

## Regenerar o XML

Se alterar datas no script:

```bash
node generate-mspdi.mjs
```

O hub web (`cronograma-gantt.html`) continua sendo a visão pública; este XML é o pacote de apresentação no Project Libre.
