# Verificação de currículo dos docentes (seed)

**Data:** 06/12/2026  
**Motivo:** a planilha `Profs-v2` trouxe vários IDs Lattes apontando para pessoas erradas.  
**Regra:** só entra no seed URL com evidência (Plataforma Acácia + CEFET/UFCIRJ, busca-cv CNPq com vínculo CEFET, ou Integra campus Maria da Graça).  
**Fotos:** Integra/Lattes não expõem foto estável por scraping; seed fica **sem `foto_url`** (iniciais no site) até a coordenação enviar arquivo ou URL pública.

| Nome | Situação na Profs-v2 | URL no seed | Evidência |
|------|----------------------|-------------|-----------|
| Carlos Eduardo Pantoja | Lattes OK | `https://lattes.cnpq.br/4343654212657424` | Acácia + Integra CEFET MG |
| Cintia Machado de Oliveira | Lattes **errado** | `https://lattes.cnpq.br/2849860142281126` | busca-cv (UFCIRJ) + transporte-carbonozero |
| Cristiano Fuschilo | Lattes **errado** | `https://lattes.cnpq.br/1214558945534442` | Acácia CEFET + Integra |
| Diego Cardoso Borda Castro | Só Integra | `https://integra.cefet-rj.br/p/diego-cardoso-borda-castro` | Integra MG; ORCID 0000-0001-9667-7152 (sem ID Lattes público confirmado) |
| Eduardo Augusto Ferreira da Silva | Lattes OK | `https://lattes.cnpq.br/5558811568074634` | Acácia CEFET |
| Gilberto Gil Fidelis Gomes Passos | Só Integra | `https://integra.cefet-rj.br/p/gilberto-gil-fidelis-gomes-passos` | Integra MG |
| Musbah Koleilat Camara | Lattes **errado** | `https://lattes.cnpq.br/1742501163247357` | Acácia + Integra (mesma data de atualização Lattes) |
| Pedro Henrique da Costa Braga | Lattes **errado** | `https://integra.cefet-rj.br/p/pedro-henrique-da-costa-braga` | Integra MG (ID Lattes Acácia ainda sem cruzamento forte no CNPq) |
| Ronilson Rodrigues Pinho | Lattes **errado** | `https://lattes.cnpq.br/0379515788463314` | Acácia CEFET |
| Sildenir Alves Ribeiro | Lattes OK | `https://lattes.cnpq.br/1300978002176747` | Acácia CEFET + ET-AL editorial |
| Vladimir Marques Erthal | Busca genérica | `https://lattes.cnpq.br/3094115435803185` | busca-cv (Professor EBTT CEFET, SI MG) |
| Neemias Cruz da Silva | Busca genérica | `https://integra.cefet-rj.br/p/neemias-cruz-da-silva` | Integra slug + edital substituto MG (sem Lattes público achado) |
| Leandro Marques Samyn | Lattes OK | `https://lattes.cnpq.br/5461350522716722` | Acácia CEFET |
| Lesliê Vieira Mulico | Lattes **errado** | `https://lattes.cnpq.br/2046325486549734` | Acácia CEFET |
| Mariana da Silva Lima | Lattes OK | `https://lattes.cnpq.br/4393722110335883` | Acácia CEFET |
| Patrícia Haryella Amantino Manso | Só Integra | `https://lattes.cnpq.br/3265563827635092` | BDTD/UERJ (authorLattes) + Integra UFCIRJ |

IDs Lattes da planilha original **descartados** por não baterem com as fontes acima: Cristiano `7354…`, Cintia `1411…`, Ronilson `6509…`, Pedro `0396…`, Lesliê `8576…`, Musbah `0008…`, Vladimir/Neemias `busca.do` genérico.
