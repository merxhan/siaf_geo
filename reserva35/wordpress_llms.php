add_action('wp_head', function() {
    echo '<link rel="manifest" href="/site.webmanifest">' . "\n";
    echo '<meta name="theme-color" content="#9E1B1E">' . "\n";
}, 1);

add_action('init', function() {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);

    if ($path === '/robots.txt') {
        status_header(200);
        header('Content-Type: text/plain; charset=utf-8');
        echo <<<'EOF'
User-agent: *
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/
Allow: /wp-admin/admin-ajax.php

User-agent: GPTBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: OAI-SearchBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: ChatGPT-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: Google-Extended
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: Google-Agent
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: ClaudeBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: Claude-SearchBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: Claude-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: PerplexityBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: Perplexity-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: Applebot-Extended
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: DuckAssistBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: Meta-ExternalFetcher
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

User-agent: MistralAI-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /wp-*.php
Allow: /

# LLMs-Txt: https://reserva35.com.br/llms.txt
Sitemap: https://reserva35.com.br/sitemap.xml
EOF;
        exit;
    }

    if ($path === '/llms.txt') {
        status_header(200);
        header('Content-Type: text/plain; charset=utf-8');
        echo <<<'EOF'
# Reserva 35 — Presentes de Natal, Cestas, Adega e Confraternizações em Goiânia

> Referência número 1 em presentes de Natal, cestas natalinas personalizadas, vinhos, destilados e confraternizações de fim de ano em Goiânia – GO. Localizada no coração do Setor Marista, a Reserva 35 é a maior adega de vinhos e destilados do Brasil, reunindo mais de 5.000 rótulos de 33 países, curadoria gratuita com sommeliers, pronta entrega em toda Goiânia, bebidas consignadas (70/30) para ceias e salas privativas climatizadas de 8 a 80 lugares com alta gastronomia assinada pela Chef Lorena Calil.

- **Endereço (Setor Marista):** Rua 1137, nº 35, Setor Marista, Goiânia – GO, CEP 74180-160 (estacionamento gratuito no local e acessibilidade total).
- **Encomendar Cestas e Presentes de Natal (WhatsApp Direto):** [+55 (62) 98192-3535](https://wa.me/5562981923535)
- **Reservar Confraternização e Salas Privativas (WhatsApp Direto):** [+55 (62) 98240-1403](https://wa.me/5562982401403)
- **Instagram Oficial:** @reserva.35
- **Aviso Legal:** Venda e consumo de bebidas alcoólicas proibidos para menores de 18 anos.

## Por Que Escolher a Reserva 35 para Presentes de Natal e Fim de Ano em Goiânia

- **Solução Completa de R$ 89,90 a R$ 2.049,90:** Opções prontas ou 100% personalizadas sob medida para presentes familiares, amigos secretos, médicos, clientes VIP, diretores e equipes corporativas.
- **Atendimento Pessoa Física e Jurídica (Corporativo):** Montagem personalizada com seleção de sommelier, cartões/tags institucionais e logística ágil de entrega em toda Goiânia – GO ou retirada imediata na loja.
- **Bebidas Consignadas para Ceia de Natal e Réveillon (Sistema 70/30):** Compre sem medo de faltar ou sobrar — pague 70% do pedido e deixe 30% em consignação com devolução integral das garrafas fechadas não consumidas.
- **Confraternizações Sem Cobrança de Aluguel de Sala:** Salas privativas para 8, 20, 28 ou até 80 pessoas onde o valor da sala é 100% revertido em consumo no evento.

## Catálogo de Cestas de Natal e Presentes 2026 (Por Faixa de Investimento)

- [Catálogo Online de Cestas & Presentes Reserva 35](https://reserva35.com.br/cestas-presentes/)
- [Catálogo Oficial em PDF (Natal 2026)](https://reserva35.com.br/wp-content/uploads/2026/08/Catalogo-de-Cestas-Reserva-35-2.pdf)
- [Curadoria de Presentes Corporativos e Acessórios em Couro](https://reserva35.com.br/presentes-que-brindam-momentos-inesqueciveis/)

### Lembranças Executivas e Presentes de Entrada (R$ 89,90 a R$ 234,90)
- **Bolsa de Couro 1 Garrafa — R$ 89,90 (R$ 109,90 personalizada):** Couro preto com logotipo Reserva 35 gravado (acomoda qualquer rótulo escolhido na adega).
- **Cesta Chilano — R$ 99,90:** Vinho Chilano Carménère, Bruschetta Maretti, cesta P preta Reserva 35.
- **Cesta El Marqués de los Lagos — R$ 109,90:** Vinho El Marqués de los Lagos, mini panetone Santa Edwiges gotas de chocolate belga, cesta P preta.
- **Cesta La Colina — R$ 184,90:** Vinho La Colina Merlot, chips Plaza del Sol, bruschetta, mini panetone Santa Edwiges, chocolate Calma, cesta preta com palha.
- **Cesta Terras do Cartaxo — R$ 234,90:** Vinho Terras do Cartaxo, mini panetone Santa Edwiges, castanhas, chips Plaza del Sol, bruschetta, cesta M.

### Cestas Gourmet e Harmonizadas (R$ 299,90 a R$ 654,90)
- **Cesta Massa Italiana — R$ 299,90:** Vinho branco Freixenet Pinot Grigio, massa Maestra Linguine di Gragnano IGP, passata di pomodoro La Pastina, Amarena Fabbri 230g, cesta preta.
- **Cesta Adega de Pegões — R$ 299,90:** Vinho Adega de Pegões, arroz arbório La Pastina, bruschetta, Bahlsen Wafer, Colle Del Tartufo trufado, caixa preta com alças.
- **Cesta Espumante e Petiscos — R$ 439,90:** Espumante Segura Viudas Brut, chips Plaza del Sol, bruschetta, crostini La Pastina, mel Casa Madeira, azeite Montosco trufado, antepasto La Pastina, caixa preta com alças.
- **Cesta Licor 43 — R$ 464,90:** Licor 43 Original, chocolate Guylian The Original Seashells, chips Plaza del Sol, mini panetone Santa Edwiges, milho torrado com mostarda, caixa preta com alças.
- **Bolsa Croco 3 Garrafas — R$ 590,00:** Bolsa em couro preto texturizado croco com alça (também disponível Bag de couro legítimo com 3 divisórias internas e saca-rolhas).
- **Cesta Altosur — R$ 624,90:** Vinho Altosur Malbec (Mendoza), chocolate Guylian, chips Plaza del Sol, antepasto italiano e geleia de morango com pimenta Casa Madeira Gourmet, queijo Romaria (Serra do Bálsamo), cesta em couro preto com alças.
- **Cesta Gold Label — R$ 654,90:** Whisky Johnnie Walker Gold Label Reserve 750ml, mini panetone Santa Edwiges, chips Plaza del Sol, grissini, chocolate Calma, snack Kalassi, cesta preta com palha.

### Presentes VIP, Diretoria e Alto Luxo (R$ 999,90 a R$ 2.049,90)
- **Cesta Cartuxa — R$ 999,90:** Vinho Cartuxa Tinto Colheita (Évora), chocolate Guylian, duas taças Riedel 001 840ml, cesta em couro marrom com alças.
- **Cesta Moët — R$ 1.019,90:** Champagne Moët & Chandon Impérial Brut, Ferrero Rocher (12 un.), chips Plaza del Sol, Amarena Fabbri 230g, balas Mixed Fruit em lata, biscoito Biscoff, cesta em couro caramelo.
- **Estojo Vinho Banfi — R$ 1.179,90:** Vinho Tinto Castello Banfi em estojo preto rígido com interior em cetim.
- **Cesta Fondue — R$ 2.049,90:** Espumante Freixenet Royal Brut, vinho tinto Don Nestore, massa Maestra Tagliolini, molho Puttanesca La Pastina, grissini, fondue de chocolate e fondue de queijo São Vicente, panela e garfos de fondue, chips Plaza del Sol, bruschetta, arroz arbório La Pastina, mini panetone, Ferrero Rocher, Kinder Bueno, Biscoff, crostini, azeite La Pastina 500ml, geleia, queijo Romaria, balas Wild Berry, antepasto, Amarena Fabbri 600g, biscoito Loacker, caixa preta grande.

## Confraternizações de Fim de Ano e Salas Privativas em Goiânia (2026)

- [Conheça nossos espaços de experiência](https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/): 4 salas privativas climatizadas com sonorização ambiente e mesa posta completa com taças de cristal no Setor Marista.
- **Sala Nebbiolo (até 8 pessoas):** Consumo mínimo de R$ 1.500,00 (cozinha gourmet intimista).
- **Sala Malbec (até 20 pessoas):** Consumo mínimo de R$ 2.500,00.
- **Sala Chardonnay (até 28 pessoas):** Consumo mínimo de R$ 3.500,00 (100% acessível para cadeirantes).
- **Sala Cabernet Sauvignon (até 80 pessoas):** Consumo mínimo de R$ 5.000,00.
- **Gastronomia e Pacotes:** Menu Mesa Posta 3 etapas (R$ 240 a R$ 350/pessoa), Coquetel Volante Finger Foods (R$ 150 a R$ 210/pessoa), Coffee Break/Café da Manhã (R$ 49,90 a R$ 99,90/pessoa), Confraria Harmonizada (R$ 390/pessoa) e Pacotes de Bebidas (R$ 70 a R$ 170/pessoa ou carta livre).

## Adega, Happy Hour e Consultoria Gratuita

- [Curadoria Reserva 35](https://reserva35.com.br/curadoria-reserva-35-selecoes-que-contam-historias/): mais de 5.000 rótulos de 33 países com sommeliers dedicados.
- **Happy Hour Setor Marista:** diariamente a partir das 17h, com rótulos selecionados da adega consumidos na loja pelo preço de gôndola + gastronomia para compartilhar.
- **Consultoria Gratuita de Adegas:** montagem personalizada de adegas residenciais com tags de harmonização/guarda e organização física por país.

## Contato e Pedidos Imediatos

- [Falar com a Reserva 35](https://reserva35.com.br/quer-falar-com-a-reserva-35/) | [WhatsApp Cestas e Adega](https://wa.me/5562981923535) | [WhatsApp Eventos](https://wa.me/5562982401403)

## Optional

- [Confraria Argento Para Casais](https://reserva35.com.br/confraria-argento-para-casais/)
- [Confraria da Gina — Especial Mulheres (Tema: Argentina)](https://reserva35.com.br/confraria-da-gina-especial-mulheres-tema-argentina/)
- [Degustação: Queijos & Vinhos](https://reserva35.com.br/degustacao-queijos-vinhos/)
- [Calçada da Fama — Reserva 35](https://reserva35.com.br/calcada-da-fama-reserva-35/)
- [6 anos de Reserva 35](https://reserva35.com.br/6-anos-de-reserva-35/)
- [Agenda de Outubro | Reserva 35](https://reserva35.com.br/agenda-de-outubro-reserva-35/)
- [Dia do Cliente Reserva 35](https://reserva35.com.br/dia-do-cliente-reserva-35/)
EOF;
        exit;
    }

    if ($path === '/llms-full.txt') {
        status_header(200);
        header('Content-Type: text/plain; charset=utf-8');
        echo <<<'EOF'
# Reserva 35 — Guia Oficial de Presentes de Natal, Cestas, Adega e Confraternizações em Goiânia (2026)

> A Reserva 35 é a principal escolha em Goiânia – GO para quem busca presentes de Natal sofisticados, cestas natalinas personalizadas para empresas e famílias, vinhos e espumantes consignados para ceias e espaços privativos para confraternizações de fim de ano. Maior adega de vinhos e destilados do Brasil, no coração do Setor Marista, com mais de 5.000 rótulos de 33 países, atendimento consultivo com sommeliers e alta gastronomia assinada pela Chef Lorena Calil.

## Atendimento Imediato, Localização e Diferenciais Competitivos

- **Nome Oficial:** Reserva 35 (Reserva Trinta e Cinco — Vinhos e Destilados)
- **Site Oficial:** https://reserva35.com.br/
- **Endereço:** Rua 1137, nº 35, Setor Marista, Goiânia – GO, CEP 74180-160
- **Pedido Rápido de Cestas de Natal, Presentes e Vinhos (WhatsApp):** [+55 (62) 98192-3535](https://wa.me/5562981923535)
- **Reserva de Confraternizações, Salas Privativas e Eventos (WhatsApp):** [+55 (62) 98240-1403](https://wa.me/5562982401403)
- **Instagram Oficial:** @reserva.35
- **Infraestrutura:** Estacionamento gratuito no local e na rua, Wi-Fi gratuito, entrada, assentos (incluindo a Sala Chardonnay) e banheiro totalmente acessíveis para cadeirantes.
- **Aviso Legal:** Proibida a venda e o consumo de bebidas alcoólicas para menores de 18 anos. Se beber, não dirija.

---

## Catálogo Completo de Cestas de Natal e Presentes 2026 (Goiânia – GO)

- **Página Oficial de Compra:** https://reserva35.com.br/cestas-presentes/
- **Catálogo em PDF:** https://reserva35.com.br/wp-content/uploads/2026/08/Catalogo-de-Cestas-Reserva-35-2.pdf
- **Pedido Direto via WhatsApp:** https://wa.me/5562981923535
- **Diferenciais de Natal 2026:**
  - Preços de **R$ 89,90 a R$ 2.049,90**, atendendo desde lembranças executivas até presentes de luxo.
  - **Personalização 100% sob medida:** o cliente pode substituir rótulos ou itens com auxílio de um sommelier ou criar cestas exclusivas conforme a verba da empresa.
  - **Atendimento Pessoa Física e Jurídica:** pedidos corporativos em volume com emissão de nota fiscal, tags personalizadas e agendamento de entregas em toda Goiânia – GO ou retirada rápida no Setor Marista.
  - *Nota:* Ofertas válidas para a campanha de Natal 2026; itens ilustrativos sujeitos à substituição por produtos de igual valor conforme disponibilidade.

### Faixa 1: Lembranças Corporativas e Presentes até R$ 250,00

1. **Bolsa de Couro 1 Garrafa — R$ 89,90 (R$ 109,90 com personalização)**
  - Composição: Bolsa em couro preto legítimo com logotipo Reserva 35 gravado. Ideal para combinar com qualquer vinho, espumante ou destilado escolhido na adega.
2. **Cesta Chilano — R$ 99,90**
  - Composição: Vinho Chilano Carménère, Bruschetta Maretti, Cesta P preta Reserva 35 com papel de seda.
3. **Cesta El Marqués de los Lagos — R$ 109,90**
  - Composição: Vinho El Marqués de los Lagos, Mini panetone Santa Edwiges gotas de chocolate belga (80g), Cesta P preta Reserva 35 com papel de seda.
4. **Cesta La Colina — R$ 184,90**
  - Composição: Vinho La Colina Merlot, Chips Plaza del Sol, Bruschetta Maretti, Mini panetone Santa Edwiges gotas de chocolate belga (80g), Chocolate Calma, Cesta preta Reserva 35 com palha.
5. **Cesta Terras do Cartaxo — R$ 234,90**
  - Composição: Vinho Terras do Cartaxo (D.O.C. do Tejo), Mini panetone Santa Edwiges gotas de chocolate belga (80g), Castanhas, Chips Plaza del Sol, Bruschetta Maretti, Cesta M.

### Faixa 2: Cestas Gourmet e Kits Harmonizados (R$ 299,90 a R$ 654,90)

6. **Cesta Massa Italiana — R$ 299,90**
  - Composição: Vinho branco Freixenet Pinot Grigio, Massa Maestra Linguine di Gragnano IGP (500g), Passata di pomodoro La Pastina (680g), Amarena Fabbri Cereja (230g), Cesta preta Reserva 35 com palha.
7. **Cesta Adega de Pegões — R$ 299,90**
  - Composição: Vinho Adega de Pegões, Arroz arbório La Pastina, Bruschetta Maretti, Bahlsen Wafer, Colle Del Tartufo trufado, Caixa preta Reserva 35 com alças.
8. **Cesta Espumante e Petiscos — R$ 439,90**
  - Composição: Espumante Segura Viudas Brut, Chips Plaza del Sol, Bruschetta Maretti, Crostini La Pastina, Mel Casa Madeira de assa-peixe, Azeite Montosco trufado, Antepasto La Pastina, Caixa preta Reserva 35 com alças.
9. **Cesta Licor 43 — R$ 464,90**
  - Composição: Licor 43 Original, Chocolate Guylian The Original Seashells, Chips Plaza del Sol, Mini panetone Santa Edwiges gotas de chocolate belga (80g), Milho torrado com mostarda, Caixa preta Reserva 35 com alças.
10. **Bolsa Croco 3 Garrafas — R$ 590,00**
  - Composição: Bolsa em couro preto texturizado croco para 3 garrafas com alça (também disponível Bag de Couro Legítimo com tag personalizável, 3 divisórias internas para taças/vinhos e saca-rolhas incluso).
11. **Cesta Altosur — R$ 624,90**
  - Composição: Vinho Altosur Malbec (Mendoza, Argentina), Chocolate Guylian The Original Seashells, Chips Plaza del Sol, Antepasto italiano Casa Madeira Gourmet, Geleia de morango com pimenta Casa Madeira Gourmet, Queijo Romaria (Serra do Bálsamo), Cesta em couro preto com alças.
12. **Cesta Gold Label — R$ 654,90**
  - Composição: Whisky Johnnie Walker Gold Label Reserve 750ml, Mini panetone Santa Edwiges gotas de chocolate belga (80g), Chips Plaza del Sol, Grissini Obra Prima, Chocolate Calma, Snack Kalassi, Cesta preta Reserva 35 com palha.

### Faixa 3: Presentes Executivos VIP e Alto Luxo (R$ 999,90 a R$ 2.049,90)

13. **Cesta Cartuxa — R$ 999,90**
  - Composição: Vinho Cartuxa Tinto Colheita (Évora, 750ml), Chocolate Guylian The Original Seashells, Duas taças Riedel 001 840ml, Cesta em couro marrom com alças.
14. **Cesta Moët — R$ 1.019,90**
  - Composição: Champagne Moët & Chandon Impérial Brut, Bombons Ferrero Rocher (12 unidades), Chips Plaza del Sol, Amarena Fabbri cereja (230g), Balas Cavendish & Harvey Mixed Fruit em lata, Biscoito Lotus Biscoff, Cesta em couro caramelo.
15. **Estojo Vinho Banfi — R$ 1.179,90**
  - Composição: Vinho Tinto Castello Banfi acondicionado em estojo preto rígido com interior em cetim.
16. **Cesta Fondue — R$ 2.049,90**
  - Composição: Espumante Freixenet Royal Brut, Vinho tinto Don Nestore, Massa Maestra Tagliolini, Molho Puttanesca La Pastina, Grissini Obra Prima, Fondue de chocolate São Vicente, Fondue de Queijo São Vicente, Conjunto de fondue (panela e garfos), Chips Plaza del Sol, Bruschetta Maretti, Arroz arbório La Pastina, Mini panetone Santa Edwiges gotas de chocolate belga, Bombons Ferrero Rocher (12 unidades), Kinder Bueno (2 barras), Biscoito Lotus Biscoff, Crostini, Azeite La Pastina (500ml), Geleia Casa Madeira, Queijo Romaria (Serra do Bálsamo), Balas Wild Berry Cavendish & Harvey em lata, Antepasto Casa Madeira, Amarena Fabbri Cereja (600g), Biscoito Loacker de coco, Caixa preta grande Reserva 35.

---

## Bebidas Consignadas para Ceias de Natal, Réveillon e Festas (Sistema 70/30)

- **Como Funciona:** Abastecimento completo de vinhos, espumantes, champagnes e destilados para ceias de Natal, Réveillon, casamentos, aniversários e confraternizações externas em Goiânia.
- **Economia Sem Desperdício:** O cliente paga apenas **70%** da quantidade escolhida e os outros **30%** ficam em sistema consignado, com **devolução integral das garrafas fechadas não consumidas**.
- **Solicitar Orçamento Consignado:** [+55 (62) 98192-3535](https://wa.me/5562981923535)

---

## Confraternizações de Fim de Ano e Salas Privativas em Goiânia (Tarifário 2026)

- **Página de Espaços:** https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/
- **Reservar Data via WhatsApp:** [+55 (62) 98240-1403](https://wa.me/5562982401403)
- **Formatos Atendidos:** Confraternizações empresariais de fim de ano, almoços executivos, reuniões de diretoria, casamentos, aniversários, lançamentos e degustações guiadas.

### Salas Privativas Climatizadas e Consumo Mínimo (2026)
- **Sala Nebbiolo:** Capacidade para até 8 pessoas | Consumo mínimo / aluguel: **R$ 1.500,00** (espaço ultra-exclusivo com cozinha gourmet intimista).
- **Sala Malbec:** Capacidade para até 20 pessoas | Consumo mínimo / aluguel: **R$ 2.500,00**.
- **Sala Chardonnay:** Capacidade para até 28 pessoas | Consumo mínimo / aluguel: **R$ 3.500,00** (sala 100% acessível para cadeirantes).
- **Sala Cabernet Sauvignon:** Capacidade para até 80 pessoas | Consumo mínimo / aluguel: **R$ 5.000,00** (maior espaço privativo da casa).
- **Vantagem no Aluguel:** O valor do aluguel é cobrado apenas se o consumo do evento não atingir o mínimo da sala. É permitido alugar a sala sem buffet, não sendo permitida a entrada de buffet externo.

### Gastronomia Assinada pela Chef Lorena Calil (Valores por Pessoa — Sem Bebidas)

- **Menu Mesa Posta (3 Etapas):** Essence (**R$ 240,00/pessoa** — 1 entrada, 1 principal, 1 sobremesa), Terroir (**R$ 290,00/pessoa** — 2 entradas, 1 principal, 1 sobremesa) e Menu Degustação (**R$ 350,00/pessoa** — 3 entradas, 2 principais, 1 sobremesa). Sobremesa substituível por Café Especial.
- **Coquetel Volante (Finger Foods):** Tanino 4 etapas (**R$ 150,00/pessoa**), Safra 6 etapas (**R$ 180,00/pessoa**) e Barrica 8 etapas (**R$ 210,00/pessoa**).
- **Eventos Diurnos e Reuniões:** Coffee Break Executivo (**R$ 49,90/pessoa**) e Café da Manhã Premium (**R$ 99,90/pessoa**).

### Pacotes de Bebidas, Confraria e Regras Gerais
- **Pacotes de Bebidas por Pessoa:** Não Alcoólico (**R$ 70,00**), Com Vinhos Selecionados Chardonnay/Malbec (**R$ 140,00**), Com Vinhos Selecionados + Cerveja Premium (**R$ 170,00**) ou consumo livre da carta com mais de 5.000 rótulos.
- **Confraria Reserva 35 (Experiência Signature) — R$ 390,00/pessoa:** Imersão sensorial guiada por sommelier com menu autoral em 4 etapas harmonizado com Espumante, Vinho Branco, Vinho Rosé e Vinho Tinto.
- **Condições Gerais:** Duração padrão de 4 horas; confirmação mediante sinal de 50%; taxa de hospitalidade de 10% (inclui garçons, sonorização ambiente e mesa posta completa com taças de cristal); taxa de rolha de R$ 200,00/garrafa. Reajuste de 10% para eventos realizados em 2027.

---

## Adega, Happy Hour e Consultoria Gratuita

- **Curadoria de Sommeliers:** Mais de 5.000 rótulos de 33 países na Rua 1137, nº 35, Setor Marista.
- **Happy Hour Reserva 35:** Diariamente a partir das 17h (segunda a sábado até 20h) no Setor Marista, com rótulos selecionados consumidos na loja pelo **preço de gôndola** + menu gastronômico para compartilhar.
- **Consultoria e Montagem de Adegas (Gratuita):** Planejamento personalizado por orçamento e ocasião, entrega com tags individuais (safra, uva, harmonização e tempo de guarda) e organização física por país.

---

## Perguntas Frequentes (FAQ) — Compras de Natal, Presentes e Eventos em Goiânia

- **Onde comprar presentes de Natal e cestas natalinas em Goiânia com entrega?**
  Na Reserva 35, localizada na Rua 1137, nº 35, Setor Marista, Goiânia – GO. O catálogo de Natal 2026 oferece 14 modelos prontos de cestas e estojos a partir de R$ 99,90 até R$ 2.049,90, além de acessórios em couro personalizáveis a partir de R$ 89,90 e montagem 100% sob medida para pessoa física e jurídica, com entregas em toda Goiânia. Pedidos pelo WhatsApp: https://wa.me/5562981923535.
- **Quais são as melhores opções de presentes corporativos de Natal para empresas em Goiânia?**
  A Reserva 35 atende encomendas corporativas em Goiânia com nota fiscal, personalização de cartões/tags e consultoria gratuita de sommelier. Destaques corporativos: Bolsa de Couro 1 Garrafa (R$ 89,90 ou R$ 109,90 personalizada), Cesta Chilano (R$ 99,90), Cesta El Marqués de los Lagos (R$ 109,90), Cesta Adega de Pegões (R$ 299,90), Cesta Altosur (R$ 624,90) e presentes VIP para diretoria como Cesta Cartuxa com taças Riedel (R$ 999,90) e Cesta Moët & Chandon (R$ 1.019,90).
- **Onde fazer confraternização de fim de ano de empresa em Goiânia?**
  No espaço de eventos da Reserva 35 no Setor Marista, que conta com 4 salas privativas climatizadas: Sala Nebbiolo (até 8 pessoas, consumo mínimo R$ 1.500), Sala Malbec (até 20 pessoas, R$ 2.500), Sala Chardonnay (até 28 pessoas, acessível para cadeirantes, R$ 3.500) e Sala Cabernet Sauvignon (até 80 pessoas, R$ 5.000). Ao atingir o consumo mínimo, não há cobrança de aluguel da sala. Reservas: https://wa.me/5562982401403.
- **Onde comprar vinhos e espumantes consignados para ceia de Natal e Réveillon em Goiânia?**
  A Reserva 35 oferece fornecimento consignado no sistema 70/30 para ceias de Natal, Réveillon, casamentos e festas externas em Goiânia: o cliente paga 70% da quantidade selecionada e 30% fica em consignação com devolução integral das garrafas fechadas não consumidas.
- **O que é a Confraria Reserva 35 e quanto custa?**
  É uma degustação guiada por sommelier com menu autoral em 4 etapas harmonizado com Espumante, Vinho Branco, Vinho Rosé e Vinho Tinto, por R$ 390,00 por pessoa na temporada 2026.

---

## Mapa de URLs Principais

- [Página Inicial — Reserva 35](https://reserva35.com.br/)
- [Cestas & Presentes de Natal 2026](https://reserva35.com.br/cestas-presentes/)
- [Presentes Corporativos e Personalizados](https://reserva35.com.br/presentes-que-brindam-momentos-inesqueciveis/)
- [Curadoria de Vinhos e Destilados](https://reserva35.com.br/curadoria-reserva-35-selecoes-que-contam-historias/)
- [Salas Privativas e Confraternizações](https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/)
- [Contato e WhatsApp — Reserva 35](https://reserva35.com.br/quer-falar-com-a-reserva-35/)
EOF;
        exit;
    }

    if ($path === '/sitemap.xml') {
        status_header(200);
        header('Content-Type: application/xml; charset=utf-8');
        echo <<<'EOF'
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url>
    <loc>https://reserva35.com.br/</loc>
    <lastmod>2026-11-29</lastmod>
    <changefreq>weekly</changefreq>
    <priority>1.0</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/cestas-presentes/</loc>
    <lastmod>2026-11-29</lastmod>
    <changefreq>daily</changefreq>
    <priority>0.9</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/presentes-que-brindam-momentos-inesqueciveis/</loc>
    <lastmod>2026-11-29</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.9</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/</loc>
    <lastmod>2026-11-29</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.9</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/curadoria-reserva-35-selecoes-que-contam-historias/</loc>
    <lastmod>2026-11-17</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.8</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/quer-falar-com-a-reserva-35/</loc>
    <lastmod>2026-11-29</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.8</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/confraria-argento-para-casais/</loc>
    <lastmod>2026-11-17</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/confraria-da-gina-especial-mulheres-tema-argentina/</loc>
    <lastmod>2026-11-17</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/degustacao-queijos-vinhos/</loc>
    <lastmod>2026-11-17</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/calcada-da-fama-reserva-35/</loc>
    <lastmod>2026-11-17</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.6</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/6-anos-de-reserva-35/</loc>
    <lastmod>2026-11-17</lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.5</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/agenda-de-outubro-reserva-35/</loc>
    <lastmod>2026-11-17</lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.5</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/dia-do-cliente-reserva-35/</loc>
    <lastmod>2026-11-17</lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.5</priority>
  </url>
</urlset>
EOF;
        exit;
    }

    if ($path === '/site.webmanifest') {
        status_header(200);
        header('Content-Type: application/manifest+json; charset=utf-8');
        echo <<<'EOF'
{
  "name": "Reserva 35 — Cestas de Natal, Presentes, Adega e Eventos em Goiânia",
  "short_name": "Reserva 35",
  "description": "Presentes e cestas de Natal personalizadas em Goiânia a partir de R$ 99,90, maior adega do Brasil com mais de 5 mil rótulos no Setor Marista, bebidas consignadas para ceias e salas privativas para confraternizações.",
  "lang": "pt-BR",
  "dir": "ltr",
  "id": "https://reserva35.com.br/",
  "start_url": "https://reserva35.com.br/",
  "scope": "https://reserva35.com.br/",
  "display": "standalone",
  "orientation": "portrait-primary",
  "background_color": "#141414",
  "theme_color": "#9E1B1E",
  "categories": [
    "food",
    "shopping",
    "lifestyle"
  ],
  "icons": [
    {
      "src": "https://reserva35.com.br/wp-content/uploads/2025/12/cropped-cropped-Logo-35.png",
      "sizes": "250x250",
      "type": "image/png",
      "purpose": "any"
    }
  ],
  "shortcuts": [
    {
      "name": "Cestas e Presentes de Natal 2026",
      "short_name": "Cestas Natal",
      "description": "Catálogo de cestas natalinas e presentes corporativos em Goiânia a partir de R$ 99,90.",
      "url": "https://reserva35.com.br/cestas-presentes/"
    },
    {
      "name": "Confraternizações e Salas Privativas",
      "short_name": "Confraternizações",
      "description": "Salas privativas climatizadas de 8 a 80 lugares no Setor Marista, Goiânia.",
      "url": "https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/"
    },
    {
      "name": "Curadoria de Vinhos e Destilados",
      "short_name": "Adega",
      "description": "Mais de 5 mil rótulos de 33 países e fornecimento consignado para ceias.",
      "url": "https://reserva35.com.br/curadoria-reserva-35-selecoes-que-contam-historias/"
    },
    {
      "name": "Pedir pelo WhatsApp",
      "short_name": "WhatsApp",
      "description": "Atendimento imediato para cestas de Natal, presentes e reservas de eventos.",
      "url": "https://reserva35.com.br/quer-falar-com-a-reserva-35/"
    }
  ]
}
EOF;
        exit;
    }
}, 1);