---
name: novo-artigo
description: "Escreve um novo artigo do blog da Dra. Emily Beatriz em config/articles.php, na voz dela, com fontes verificadas e dentro das regras de SEO, Google Ads e ética odontológica. Use quando pedirem um novo artigo, um texto para o blog, um tema da semana para escrever, ou invocarem /novo-artigo. Aceita tema (opcional), pesquisa (busca 3 temas relevantes da semana para escolher) e data de publicação (padrão: hoje)."
argument-hint: "[tema=\"...\"] [pesquisa] [data=AAAA-MM-DD | amanhã | segunda]"
---

# Novo artigo da Dra. Emily Beatriz

Argumentos recebidos: `$ARGUMENTS`

## 1. Ler os parâmetros

| Parâmetro | Como vem | O que fazer |
|---|---|---|
| `tema` | texto livre (`tema="fios de PDO"` ou só o assunto) | Escrever sobre ele. Opcional. |
| `pesquisa` | a palavra `pesquisa` | Pesquisar 3 temas relevantes da semana e deixar a pessoa escolher (seção 3). |
| `data` | `AAAA-MM-DD`, ou "hoje", "amanhã", "segunda"… | Data de `published` e `updated`. Padrão: hoje, no fuso de São Paulo. |

- Sem `tema` e sem `pesquisa`: faça a pesquisa.
- Com `tema` e `pesquisa`: pesquise ângulos e ganchos da semana dentro do tema e ofereça 3.
- Calcule datas relativas com `date` (TZ `America/Sao_Paulo`) e confirme o dia da semana. Não chute.
- O site **não** esconde artigos com data futura: eles aparecem assim que o deploy roda, já com a data marcada. Avise na entrega.

## 2. Antes de escrever

1. Leia o cabeçalho de `config/articles.php`. Ele documenta a estrutura de cada item e é a fonte de verdade.
2. Leia `config/topics.php` e a lista de artigos que já existem (slugs, títulos e datas), para não repetir tema e para escolher os links internos.
3. Leia em `config/procedures.php` a página dos procedimentos que o artigo vai citar. Duração, número de sessões e recuperação no artigo **têm que bater** com a página do procedimento.

## 3. Pesquisa de temas (quando houver `pesquisa`)

1. Busque notícias dos **últimos 7 dias** em português. Rode as buscas em paralelo: harmonização facial, toxina botulínica, preenchimento, bioestimulador, fios, Anvisa e estética, casos virais, famosos, tendências de pele e redes sociais. Confirme a data de cada notícia abrindo a página: muita coisa que aparece como "desta semana" é antiga.
2. Escolha 3 temas que:
   - liguem a um procedimento que a clínica oferece (veja as chaves de `config/procedures.php`);
   - falem com o público: mulheres de 20 a 60 anos em Belo Horizonte;
   - não repitam um artigo existente;
   - rendam um artigo que **leve a leitora a marcar uma avaliação**.
3. Evite: a briga judicial entre CFO e CFM sobre quem pode fazer harmonização (sensível para uma dentista), julgar resultado de colega ou de famoso, e qualquer tema que dependa da palavra "botox".
4. Apresente os 3 com `AskUserQuestion`. Coloque o recomendado primeiro e marque "(Recomendado)". Em cada opção: o gancho, a data da notícia e o ângulo do artigo. Na resposta, liste os links das notícias.

## 4. Apuração e fontes

- Todo artigo tem **de 2 a 3 fontes, nunca mais que 3** (`ArticleTest`). Escolha as que sustentam as afirmações principais, de preferência órgãos oficiais e sociedades.
- Abra cada fonte (WebFetch) e confirme que ela diz exatamente o que o texto vai afirmar. Fonte que não abre, não entra. Para várias fontes, verificar em paralelo com subagentes funciona bem.
- Prefira: Anvisa, CFO, SBD, SBCP, AAD, ASPS, artigos no PubMed/PMC e bulas da FDA (DailyMed). Notícia de jornal serve para o gancho, não para afirmação clínica.
- Número sem estudo original encontrado fica fora (já aconteceu com um "2 em cada 5" de uma reportagem). Se a fonte for patrocinada por fabricante, não precisa citar a empresa no texto.
- Quando a fonte diz menos do que o texto, ajuste o texto à fonte e não o contrário.
- Registre cada fonte como `['publisher' => ..., 'title' => título original, 'url' => ..., 'year' => 'AAAA' ou 's.d.']`.
- **Nenhuma fonte pode ter "botox" no título nem na URL** (`tests/Feature/SearchVisibilityTest.php`). Outros nomes de marca podem aparecer nas fontes.

## 5. Voz e enquadramento

**Quem escreve é a Dra. Emily, em primeira pessoa.** Cirurgiã-dentista que preza pela ciência e pela beleza, que fala com mulheres e passa confiança e autoridade em harmonização facial.

- **Quem lê são as pacientes dela.** Tom acolhedor e confortante (pedido da dona do site em 2026-12-06): antecipe o medo ou a dúvida da leitora e tranquilize ("fique tranquila", "essa parte é comigo", "é normal sentir um friozinho na barriga"), sem prometer resultado.
- Tom de conversa, frases de tamanhos variados, "você" com concordância no feminino quando couber ("cansada", "hidratada").
- **Linguagem simples, nada de cara de artigo científico** (pedido da dona do site em 2026-11-24). Ciência entra leve: "os estudos mostram", "a Anvisa recomenda". Sem nome de revista, universidade, desenho de estudo ("randomizado", "às cegas", "revisão sistemática"), tamanho de amostra ou listas de percentuais. No máximo um número simples por seção, só se ajudar a leitora. Termo técnico só explicado em palavras do dia a dia.
- **Não** abra parágrafo como relatório ("Pesquisadores da Universidade X analisaram 100 vídeos…").
- Autoridade vem do critério dela: "eu indico com critério", "por isso eu planejo cada trajeto", "faço questão de ser honesta nisso".

**O artigo existe para a leitora querer marcar uma avaliação.**
- Comece pelo que faz sentido para ela e feche com um convite para a avaliação.
- Nunca escreva um artigo cuja mensagem seja "você não precisa, espere". Já foi recusado assim e reescrito: o artigo dos 20 anos passou de "cedo demais" para "o que faz sentido para você".
- Limites e riscos aparecem como critério dela ("O que eu evito", "Quando eu indico…"), sem assustar.
- Título e slug sem tom negativo ("cedo-demais" afasta).

**Para não soar como IA:**
- Sem travessão (—) no texto.
- Sem fórmulas como "vale ressaltar", "é importante destacar", "Ou seja", "Na prática", "Isso não quer dizer que", nem a construção "Não é X. É Y.".
- Evite tríades em toda frase e títulos de seção com dois-pontos.

**Fatos sobre a prática dela:**
- Não invente episódios ("nesta semana tive essa conversa no consultório" foi pedido para sair).
- Frases genéricas como "ouço muito esta frase" podem ficar, mas liste cada uma na entrega para a Dra. Emily confirmar.
- Nunca dê detalhes de paciente.

**Regras fixas:**
- **"botox" nunca**, em lugar nenhum: gera alerta no Google Ads e bloqueia os anúncios. Use "toxina botulínica".
- Marca comercial pode aparecer no corpo do artigo (Sculptra, Radiesse, Ellansé…), liberado pela dona do site em 2026-12-06. Use junto com o nome do ativo na primeira menção. **Fora do `h1`, do `excerpt` e do slug**: eles aparecem na home e nas páginas de procedimento, que recebem tráfego do Google Ads, e `SearchCoverageTest` barra marca nessas páginas. `title`, `meta_description`, seções, FAQ e takeaways podem ter marca.
- Ética odontológica: sem preço, sem promoção, sem promessa de resultado e sem criticar colegas. Famosos aparecem só como fato noticiado, sem julgar o resultado.
- Não use "a paciente", "as/das/muitas pacientes" nem "juntas", que `SearchCoverageTest` barra.

## 6. Estrutura do item (limites que os testes cobram)

Adicione o artigo **no fim** do array de `config/articles.php`. Em datas iguais, vale a ordem do arquivo.

| Chave | Regra |
|---|---|
| slug | kebab-case, com a palavra-chave e sem tom negativo |
| `title` | **até 62 caracteres** no total (`SearchVisibilityTest`). Use ` \| Dra. Emily Beatriz` no fim quando couber. Se não couber, tire o sufixo em vez de cortar o assunto |
| `h1` | até 110 caracteres, natural e convidativo. Mostre 2 ou 3 opções na entrega, porque título é o que mais recebe pedido de troca |
| `eyebrow` | 1 a 3 palavras |
| `topics` | slugs existentes em `config/topics.php`, o principal primeiro. Tema novo só se outro artigo também entrar nele (todo tema precisa de pelo menos 2) |
| `meta_description` | de 100 a 160 caracteres |
| `excerpt` | 1 ou 2 frases, sem sintaxe de link |
| `published`, `updated` | a data do parâmetro |
| `sections` | de 4 a 6 seções. O corpo precisa ter **pelo menos 2 links internos**: `[texto](procedure:slug)` ou `[texto](article:slug)`, só para slugs que existem (slug errado quebra a página) |
| `takeaways` | de 3 a 4 frases curtas, sem link |
| `faq` | 3 perguntas que a leitora faria, sem link |
| `related` | de 3 a 4 slugs de `config/procedures.php` |
| `sources` | ver seção 4 |
| `image`, `image_alt` | só se a pessoa mandar uma foto. Sem ela, a capa tipográfica entra sozinha. Imagem nova ou copiada: olhe os pixels atrás de "botox" escrito |

Escape aspas simples nas strings PHP. Escrever o item por um script Python que gera o PHP evita erro de aspas.

## 7. Verificar

```bash
php -l config/articles.php
php artisan test --compact
curl -s -o /dev/null -w "%{http_code}\n" http://draemilybeatriz.test/artigos/SLUG
```

- Todos os testes precisam passar. Os de artigo cobrem fontes, links internos, temas, títulos, marcas e "botox".
- Se a data for a mais nova, o artigo aparece em destaque com a etiqueta "Novo" em `/artigos`.

## 8. Entregar

Responda em português, curto:
- o tema e o gancho, com os links das notícias;
- o link local `http://draemilybeatriz.test/artigos/SLUG` e o de produção `https://dra-emily-beatriz.com.br/artigos/SLUG`;
- um resumo das seções, as fontes e 2 ou 3 opções de título;
- **para a Dra. Emily confirmar**: frases sobre a prática dela e afirmações clínicas sem fonte direta;
- o lembrete de que artigo com data futura já aparece no deploy.

Não faça commit sem pedido. Quando pedirem, faça commit direto na `main` e push só se pedirem. Depois do deploy, acrescente a URL à fila de indexação do Search Console, registrada na memória do projeto.
