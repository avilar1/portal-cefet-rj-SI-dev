# Roteiro — apresentação (Project Libre + hub web)

**Antes de começar:** no **Project Libre** (não MS Project), abrir o **`.pod`** já com **Completo por cento** preenchido — ver [`progresso-completo-por-cento.md`](progresso-completo-por-cento.md). Se só tiver o XML, abra-o, preencha 100/70/25 uma vez e **Salvar como `.pod`**. Hub `docs/fs2/index.html` numa segunda janela.  
**Duração:** ~12–15 min.

**Mensagem-mestra (guardar para o fechamento):**  
*“Planejamos, registramos desvios e contingências, mantivemos rede, recursos e marcos, e estamos fechando o projeto de forma planejada.”*

**Papéis dos artefatos:**

| Artefato | Papel |
| --- | --- |
| **Project Libre** | Engenharia de projeto (fonte principal da apresentação) |
| **Hub HTML** | Documentação viva + comunicação do time |

Formato de cada bloco: **Mostrar** → **Falar**.

---

## 0. Abertura (~30 s)

| | |
| --- | --- |
| **Mostrar** | Tela do Project Libre (Gantt já aberto) *ou* hub na primeira tela, à escolha. |
| **Falar** | *“Projeto Portal SI CEFET/RJ, Fábrica de Software II. Vamos mostrar a documentação no hub e, em seguida, a engenharia do cronograma no Project Libre.”* |

---

## 1. Hub web — documentação (~2–3 min)

| | |
| --- | --- |
| **Mostrar** | `docs/fs2/index.html`: badges M2 **04/12** e M3 **07/12**; cards Charter / BC / Gantt / Backlog / Project Libre. |
| **Falar** | *“O hub é a documentação viva no Git: Charter, Business Case, Gantt web e backlog. A equipe e o professor abrem no navegador, sem instalar nada. Substitui Word solto por algo versionado e linkável.”* |

| | |
| --- | --- |
| **Mostrar** | `cronograma-gantt.html`: legenda (concluído / crítico / paralisado), callout do adiamento, marcos. |
| **Falar** | *“Aqui a gente acompanha status e marcos no dia a dia: o que está pronto, o caminho do go-live e o que ficou paralisado por falta de insumo. É o painel de comunicação do time.”* |

| | |
| --- | --- |
| **Mostrar** | (Só apontar, sem demorar) backlog na mesma página, se couber. |
| **Falar** | *“No backlog cada RF tem responsável, status e critério de pronto — útil na sprint. Limitação: o Gantt web não faz nivelamento de recurso nem rede FS completa. Isso fica no Project Libre. Os dois não competem: um comunica; o outro planeja.”* |

---

## 2. Demo do produto / portal (~1 min, se pedirem)

| | |
| --- | --- |
| **Mostrar** | Portal: home + 1 página de conteúdo (+ painel, se der). |
| **Falar** | *“A base do produto já está entregue. O que falta depende de dado externo e está na contingência — não bloqueia o M2.”* |

---

## 3. Project Libre — EAP e visão geral (~2 min)

| | |
| --- | --- |
| **Mostrar** | No Libre: expandir a árvore **Portal → S0…S6 → Contingência**. Rolar o Gantt de ago a dez. |
| **Falar** | *“Esta é a EAP: o trabalho decomposto em sprints. S0 a S4 concluídas; S5 em andamento; S6 e contingência à frente. Calendário de trabalho de segunda a sexta.”* |

---

## 4. Rede FS e recursos (~2 min)

| | |
| --- | --- |
| **Mostrar** | Zoom em S1 ou S2: setas FS; nomes **Mauro / Caleb / Nicolas / Yago** ao lado das barras. Em S1, Mauro em cascata; Nicolas em paralelo. |
| **Falar** | *“As setas são Finish-to-Start. A mesma pessoa não aparece em três tarefas no mesmo dia: nivelamos por recurso. Paralelo só entre pessoas diferentes. Isso é plano realista, não lista de datas.”* |

---

## 5. Baseline × desvio (~2 min)

| | |
| --- | --- |
| **Mostrar** | Barras de **baseline** (referência) vs. barras atuais; apontar a **pausa técnica** (05–17/11) e o bloco S5. |
| **Falar** | *“A baseline guarda o plano original, com go-live em 15/11. Depois tivemos pausa técnica por demandas externas e adiamos o go-live em uma semana. O plano vigente coloca o M2 em 04/12. Não escondemos o atraso: registramos e replanejamos.”* |

---

## 6. Caminho crítico e marcos (~2–3 min)

| | |
| --- | --- |
| **Mostrar** | Barras **vermelhas** do S5: prep VM → publicar → teste + credenciais → losango **M2**. Depois o **M3**. |
| **Falar** | *“Caminho crítico do go-live: preparar a VM — hoje cerca de 70% —, publicar na Oracle, testar e entregar credenciais. Isso fecha no M2, em 04/12: aceite operacional. O M1 foi o Charter em 03/09. O M3 é o aceite acadêmico, em 07/12 — se aparecer 08/12, é porque 07/12 é domingo no calendário útil. Sucesso operacional é M2; sucesso acadêmico é M3.”* |

---

## 7. Contingência / paralisadas (~1–2 min)

| | |
| --- | --- |
| **Mostrar** | Pacote **Contingência — residual**: escada por pessoa (Mauro, Caleb, Nicolas, Yago, Equipe) depois do M2. |
| **Falar** | *“Isso não é abandonar escopo. São itens que dependem de coordenação, dados oficiais ou TI. Ficam fora do caminho crítico do M2, com fila e responsável se o insumo chegar. O fim do gráfico não redefine o sucesso do projeto: o aceite continua sendo M2 mais M3.”* |

---

## 8. Custos realísticos — Charter / BC II (~2 min)

**Como aparecer a coluna Custo (não vem ligada por padrão):**  
1. Na tabela à esquerda do Gantt, **clique com o botão direito** no cabeçalho de qualquer coluna (ex.: “Nomes dos Recursos”).  
2. Escolha **Inserir coluna** / *Insert Column*.  
3. Selecione **Custo** (e, se quiser, **Custo real**, **Trabalho**).  
4. Opcional: faixa **Recursos** → planilha de recursos → coluna **Taxa padrão** (R$/h).

| | |
| --- | --- |
| **Mostrar** | Folha **Recursos**: Yago R$ 130/h; Mauro/Caleb/Nicolas/Equipe R$ 100/h; TI Infra R$ 110/h; Coordenação R$ 100/h. |
| **Falar** | *“São as tarifas realísticas do Charter — referência de mercado se o mesmo escopo fosse contratado. No projeto acadêmico o desembolso efetivo é R$ 0.”* |

| | |
| --- | --- |
| **Mostrar** | Pacote **Custos realísticos**: (1) itens do Charter — hospedagem R$ 800 + contingência 15% R$ 10.434; mão de obra nas tarefas → subtotal Charter ≈ **R$ 79.994**. (2) indiretos — computadores R$ 2.400, energia R$ 720, internet R$ 480. |
| **Falar** | *“Do Charter: gerente 140 h, desenvolvimento 420 h, TI, coordenação, treino, hospedagem e contingência 15% — cerca de R$ 80 mil de implantação. Além disso, na coluna de custo entram indiretos de posto de trabalho: uso de quatro computadores, energia e internet no período. No acadêmico o desembolso efetivo continua R$ 0; aqui mostramos o custo realístico completo. O custo realizado segue o percentual das tarefas.”* |

| | |
| --- | --- |
| **Mostrar** | Coluna **% concluído** na prep (~70%) e resumo do projeto. |
| **Falar** | *“Além do custo: o percentual mostra até onde o projeto chegou. S0–S4 feitos; no caminho crítico estamos na preparação da VM; publish, teste e M2 ainda à frente.”* |

---

## 9. Fechamento (~30–45 s)

| | |
| --- | --- |
| **Mostrar** | Visão ampla do Gantt (início → M2/M3) *ou* voltar ao hub. |
| **Falar** | *“Próximos passos: concluir a prep, publicar, testar, credenciais, M2 e M3.”* + mensagem-mestra. *“Artefatos: este arquivo no Project Libre e o hub em docs/fs2.”* |

---

## Se perguntarem

| Pergunta | Resposta curta |
| --- | --- |
| Por que dois cronogramas? | Hub comunica e versiona; Libre é a engenharia. Mesmos marcos; rede completa só no Libre. |
| Por que HTML e não Word? | Git, link direto, Gantt/backlog vivos, PDF sob demanda. |
| Por que Oracle? | Padrão da homologação; TI CEFET na contingência, fora do CP do M2. |
| Por que atrasou? | Pausa 05–17/11 + uma semana; baseline mostra 15/11. |
| O hub “é incompleto”? | De propósito: painel do time. O rigor de PM está no Libre. |
| Charter ainda fala 15/11? | Documento do plano original; o replanejamento está no Gantt e no Libre. |
| De onde vêm os custos? | Charter/BC II (mão de obra, hospedagem, contingência) + indiretos (PC, energia, internet). Desembolso acadêmico = R$ 0. |
| Por que ~R$ 80 mil? | Só o bloco Charter ≈ R$ 79.994. Com PC + energia + internet o total do arquivo passa de R$ 80 mil — é a visão completa no Libre. |
| Até onde o projeto foi? | % nas tarefas: S0–S4 100%; prep ~70%; M2/M3 e publish ainda 0%. |
