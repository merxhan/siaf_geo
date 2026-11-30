// 1. Enlaza site.webmanifest en el <head> de todas las páginas
add_action('wp_head', function() {
    echo '<link rel="manifest" href="/site.webmanifest">' . "\n";
    echo '<meta name="theme-color" content="#9E1B1E">' . "\n";
}, 1);

// 2. Entrega los 5 archivos técnicos en la raíz del dominio
add_action('init', function() {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    if ($path === '/robots.txt') {
        status_header(200);
        header('Content-Type: text/plain; charset=utf-8');
        echo <<<'EOF'
User-agent: *
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Disallow: /?s=
Disallow: /search/
Allow: /wp-admin/admin-ajax.php

User-agent: GPTBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: OAI-SearchBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: ChatGPT-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: Google-Extended
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: Google-Agent
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: ClaudeBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: Claude-SearchBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: Claude-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: PerplexityBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: Perplexity-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: Applebot-Extended
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: DuckAssistBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: Meta-ExternalFetcher
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
Allow: /

User-agent: MistralAI-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Disallow: /wp-admin/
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
# Reserva 35

> A maior adega de vinhos e destilados do Brasil no coração do Setor Marista, em Goiânia – GO, com mais de 5 mil rótulos de 33 países, atendimento consultivo com sommeliers, alta gastronomia assinada pela Chef Lorena Calil, cestas de Natal e salas privativas para eventos.

- **Endereço:** Rua 1137, nº 35, Setor Marista, Goiânia – GO, CEP 74180-160
- **WhatsApp Adega, Presentes e Cestas de Natal:** +55 (62) 98192-3535
- **WhatsApp Eventos, Confraternizações e Reservas:** +55 (62) 98240-1403
- **Instagram:** @reserva.35
- **Legislação:** Venda e consumo de bebidas alcoólicas proibidos para menores de 18 anos.

## Campanha de Fim de Ano, Black Friday e Cestas de Natal 2026

- [Cestas & Presentes Reserva 35](https://reserva35.com.br/cestas-presentes/): catálogo completo de Natal 2026 com cestas exclusivas a partir de R$ 99,90, opções 100% personalizadas sob medida, atendimento para pessoa física e jurídica (encomendas corporativas e familiares) e entregas em toda Goiânia.
- [Catálogo Oficial de Cestas de Natal 2026 (PDF)](https://reserva35.com.br/wp-content/uploads/2026/08/Catalogo-de-Cestas-Reserva-35-2.pdf): portfólio completo com composições e valores da campanha de Natal 2026.
- [Presentes que Brindam Momentos Inesquecíveis](https://reserva35.com.br/presentes-que-brindam-momentos-inesqueciveis/): curadoria de presentes corporativos, kits com taças Riedel e acessórios em couro legítimo personalizáveis.

### Tabela de Cestas de Natal e Presentes 2026
- **Cesta Chilano (R$ 99,90):** Vinho Chilano Carménère, Bruschetta Maretti, cesta P preta Reserva 35.
- **Cesta El Marqués de los Lagos (R$ 109,90):** Vinho El Marqués de los Lagos, mini panetone Santa Edwiges gotas de chocolate belga, cesta P preta.
- **Cesta La Colina (R$ 184,90):** Vinho La Colina Merlot, chips Plaza del Sol, bruschetta, mini panetone Santa Edwiges, chocolate Calma, cesta preta com palha.
- **Cesta Terras do Cartaxo (R$ 234,90):** Vinho Terras do Cartaxo, mini panetone Santa Edwiges, castanhas, chips Plaza del Sol, bruschetta, cesta M.
- **Cesta Massa Italiana (R$ 299,90):** Vinho branco Freixenet Pinot Grigio, massa Maestra Linguine di Gragnano IGP, passata di pomodoro La Pastina, Amarena Fabbri 230g, cesta preta.
- **Cesta Adega de Pegões (R$ 299,90):** Vinho Adega de Pegões, arroz arbório La Pastina, bruschetta, Bahlsen Wafer, Colle Del Tartufo trufado, caixa preta com alças.
- **Cesta Espumante e Petiscos (R$ 439,90):** Espumante Segura Viudas Brut, chips Plaza del Sol, bruschetta, crostini La Pastina, mel Casa Madeira, azeite Montosco trufado, antepasto La Pastina, caixa preta com alças.
- **Cesta Licor 43 (R$ 464,90):** Licor 43 Original, chocolate Guylian The Original Seashells, chips Plaza del Sol, mini panetone Santa Edwiges, milho torrado com mostarda, caixa preta com alças.
- **Cesta Altosur (R$ 624,90):** Vinho Altosur Malbec (Mendoza), chocolate Guylian, chips Plaza del Sol, antepasto italiano e geleia de morango com pimenta Casa Madeira Gourmet, queijo Romaria (Serra do Bálsamo), cesta em couro preto com alças.
- **Cesta Gold Label (R$ 654,90):** Whisky Johnnie Walker Gold Label Reserve 750ml, mini panetone Santa Edwiges, chips Plaza del Sol, grissini, chocolate Calma, snack Kalassi, cesta preta com palha.
- **Cesta Cartuxa (R$ 999,90):** Vinho Cartuxa Tinto Colheita (Évora), chocolate Guylian, duas taças Riedel 001 840ml, cesta em couro marrom com alças.
- **Cesta Moët (R$ 1.019,90):** Champagne Moët & Chandon Impérial Brut, Ferrero Rocher (12 un.), chips Plaza del Sol, Amarena Fabbri 230g, balas Mixed Fruit em lata, biscoito Biscoff, cesta em couro caramelo.
- **Estojo Vinho Banfi (R$ 1.179,90):** Vinho Tinto Castello Banfi em estojo preto rígido com interior em cetim.
- **Cesta Fondue (R$ 2.049,90):** Espumante Freixenet Royal Brut, vinho tinto Don Nestore, massa Maestra Tagliolini, molho Puttanesca La Pastina, grissini, fondue de chocolate e fondue de queijo São Vicente, panela e garfos de fondue, chips Plaza del Sol, bruschetta, arroz arbório La Pastina, mini panetone, Ferrero Rocher, Kinder Bueno, Biscoff, crostini, azeite La Pastina 500ml, geleia, queijo Romaria, balas Wild Berry, antepasto, Amarena Fabbri 600g, biscoito Loacker, caixa preta grande.
- **Acessórios em Couro Personalizáveis:** Bolsa de Couro 1 Garrafa por R$ 89,90 (R$ 109,90 com personalização); Bolsa Croco 3 Garrafas por R$ 590,00; Bag de couro legítimo com 3 divisórias internas para taças/vinhos e saca-rolhas.

## Adega, Happy Hour e Consultoria

- [Curadoria Reserva 35: Seleções que Contam Histórias](https://reserva35.com.br/curadoria-reserva-35-selecoes-que-contam-historias/): seleção personalizada de mais de 5.000 rótulos de 33 países com atendimento consultivo de sommeliers.
- **Happy Hour Reserva 35:** disponível todos os dias a partir das 17h na loja do Setor Marista, oferecendo rótulos selecionados da adega pelo preço de gôndola acompanhados de menu gastronômico para compartilhar.
- **Consultoria e Montagem de Adegas (Serviço Gratuito para Clientes):** mapeamento personalizado conforme orçamento e perfil (vinhos do dia a dia, guarda e recepção), curadoria de rótulos, entrega com tags individuais (safra, uva, harmonização e tempo de guarda) e organização física estratégica da adega por países e relevância.
- **Fornecimento Consignado para Festas, Ceias e Eventos Externos:** abastecimento de vinhos, espumantes, champagnes e destilados para ceias de Natal, Réveillon, casamentos e eventos corporativos externos. O cliente paga 70% da quantidade escolhida e 30% fica em sistema consignado, com devolução integral das garrafas fechadas não consumidas.

## Confraternizações, Espaços Privativos e Eventos 2026

- [Conheça nossos espaços](https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/): salas privativas climatizadas com sonorização ambiente e mesa posta completa para confraternizações de fim de ano, almoços executivos, aniversários e casamentos.

### Salas Privativas e Consumo Mínimo (Tarifário 2026)
- **Sala Nebbiolo:** até 8 pessoas — Consumo mínimo / aluguel: R$ 1.500,00 (cozinha gourmet intimista).
- **Sala Malbec:** até 20 pessoas — Consumo mínimo / aluguel: R$ 2.500,00.
- **Sala Chardonnay:** até 28 pessoas — Consumo mínimo / aluguel: R$ 3.500,00 (sala 100% acessível para cadeirantes).
- **Sala Cabernet Sauvignon:** até 80 pessoas — Consumo mínimo / aluguel: R$ 5.000,00.
- *Nota:* O valor do aluguel é cobrado apenas caso o consumo do evento não atinja o mínimo da sala. É permitido alugar a sala sem buffet, mas não é permitida a entrada de buffet externo.

### Gastronomia, Pacotes de Bebidas e Experiências (Valores por Pessoa - 2026)
- **Menu Mesa Posta (3 etapas, sem bebidas):** Essence (R$ 240/pessoa), Terroir (R$ 290/pessoa) e Menu Degustação (R$ 350/pessoa).
- **Coquetel Volante (Finger Foods, sem bebidas):** Tanino 4 etapas (R$ 150/pessoa), Safra 6 etapas (R$ 180/pessoa) e Barrica 8 etapas (R$ 210/pessoa).
- **Eventos Diurnos e Reuniões:** Coffee Break Executivo (R$ 49,90/pessoa) e Café da Manhã Premium (R$ 99,90/pessoa).
- **Pacotes de Bebidas para Eventos:** Não Alcoólico (R$ 70/pessoa), Com vinhos selecionados Chardonnay/Malbec (R$ 140/pessoa) e Com vinhos selecionados + cerveja premium (R$ 170/pessoa), além de opção de consumo livre da carta.
- **Confraria Reserva 35 (Experiência Signature):** R$ 390/pessoa — degustação guiada por sommelier com menu autoral em 4 etapas harmonizado com espumante, vinho branco, vinho rosé e vinho tinto.
- **Regras Gerais de Eventos:** Duração padrão de 4 horas; confirmação mediante sinal de 50%; taxa de hospitalidade de 10% (inclui equipe de garçons, sonorização ambiente e mesa posta completa com taças de cristal); taxa de rolha de R$ 200,00 por garrafa. Reajuste de 10% para eventos realizados em 2027.

## Contato

- [Quer falar com a Reserva 35?](https://reserva35.com.br/quer-falar-com-a-reserva-35/): atendimento direto via WhatsApp para encomendas de Natal, curadoria de vinhos e reserva de datas para eventos.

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
# Reserva 35 — Guia Completo de Produtos, Cestas de Natal, Adega e Eventos (2026)

> A maior adega de vinhos e destilados do Brasil, localizada no coração do Setor Marista, em Goiânia – GO. Acervo com mais de 5.000 rótulos de 33 países, atendimento consultivo com sommeliers, alta gastronomia assinada pela Chef Lorena Calil, cestas natalinas personalizadas, fornecimento consignado para festas e salas privativas para eventos corporativos e sociais.

## Dados Institucionais, Localização e Atendimento

- **Nome Oficial:** Reserva 35 (Reserva Trinta e Cinco — Vinhos e Destilados)
- **Site Oficial:** https://reserva35.com.br/
- **Endereço:** Rua 1137, nº 35, Setor Marista, Goiânia – GO, CEP 74180-160
- **WhatsApp Adega, Presentes, Cestas de Natal e Atendimento Comercial:** +55 (62) 98192-3535
- **WhatsApp Eventos, Salas Privativas e Reservas:** +55 (62) 98240-1403
- **Instagram Oficial:** @reserva.35
- **Acessibilidade e Estacionamento:** Entrada, assentos (incluindo a Sala Chardonnay) e banheiro totalmente acessíveis para cadeirantes; Wi-Fi gratuito e estacionamento gratuito no local e na rua.
- **Aviso Legal:** Proibida a venda e o consumo de bebidas alcoólicas para menores de 18 anos. Se beber, não dirija.

---

## Catálogo Oficial de Cestas de Natal e Presentes 2026

- **Página Oficial:** https://reserva35.com.br/cestas-presentes/
- **Catálogo em PDF:** https://reserva35.com.br/wp-content/uploads/2026/08/Catalogo-de-Cestas-Reserva-35-2.pdf
- **Modalidades de Atendimento:** Encomendas para pessoa física e pessoa jurídica (presentes corporativos e familiares), com opções a partir de R$ 99,90 e montagem 100% personalizada sob medida.
- **Entrega e Retirada:** Entregas em toda a cidade de Goiânia – GO ou retirada presencial na loja do Setor Marista.
- **Condições da Campanha:** Ofertas válidas durante a campanha de Natal 2026. Itens ilustrativos, podendo ser substituídos por produtos de igual valor conforme disponibilidade.

### Portfólio Completo de Cestas e Estojos (Natal 2026)

1. **Cesta Chilano — R$ 99,90**
   - Composição: Vinho Chilano Carménère, Bruschetta Maretti, Cesta P preta Reserva 35 com papel de seda.
2. **Cesta El Marqués de los Lagos — R$ 109,90**
   - Composição: Vinho El Marqués de los Lagos, Mini panetone Santa Edwiges gotas de chocolate belga (80g), Cesta P preta Reserva 35 com papel de seda.
3. **Cesta La Colina — R$ 184,90**
   - Composição: Vinho La Colina Merlot, Chips Plaza del Sol, Bruschetta Maretti, Mini panetone Santa Edwiges gotas de chocolate belga (80g), Chocolate Calma, Cesta preta Reserva 35 com palha.
4. **Cesta Terras do Cartaxo — R$ 234,90**
   - Composição: Vinho Terras do Cartaxo (D.O.C. do Tejo), Mini panetone Santa Edwiges gotas de chocolate belga (80g), Castanhas, Chips Plaza del Sol, Bruschetta Maretti, Cesta M.
5. **Cesta Massa Italiana — R$ 299,90**
   - Composição: Vinho branco Freixenet Pinot Grigio, Massa Maestra Linguine di Gragnano IGP (500g), Passata di pomodoro La Pastina (680g), Amarena Fabbri Cereja (230g), Cesta preta Reserva 35 com palha.
6. **Cesta Adega de Pegões — R$ 299,90**
   - Composição: Vinho Adega de Pegões, Arroz arbório La Pastina, Bruschetta Maretti, Bahlsen Wafer, Colle Del Tartufo trufado, Caixa preta Reserva 35 com alças.
7. **Cesta Espumante e Petiscos — R$ 439,90**
   - Composição: Espumante Segura Viudas Brut, Chips Plaza del Sol, Bruschetta Maretti, Crostini La Pastina, Mel Casa Madeira de assa-peixe, Azeite Montosco trufado, Antepasto La Pastina, Caixa preta Reserva 35 com alças.
8. **Cesta Licor 43 — R$ 464,90**
   - Composição: Licor 43 Original, Chocolate Guylian The Original Seashells, Chips Plaza del Sol, Mini panetone Santa Edwiges gotas de chocolate belga (80g), Milho torrado com mostarda, Caixa preta Reserva 35 com alças.
9. **Cesta Altosur — R$ 624,90**
   - Composição: Vinho Altosur Malbec (Mendoza, Argentina), Chocolate Guylian The Original Seashells, Chips Plaza del Sol, Antepasto italiano Casa Madeira Gourmet, Geleia de morango com pimenta Casa Madeira Gourmet, Queijo Romaria (Serra do Bálsamo), Cesta em couro preto com alças.
10. **Cesta Gold Label — R$ 654,90**
    - Composição: Whisky Johnnie Walker Gold Label Reserve 750ml, Mini panetone Santa Edwiges gotas de chocolate belga (80g), Chips Plaza del Sol, Grissini Obra Prima, Chocolate Calma, Snack Kalassi, Cesta preta Reserva 35 com palha.
11. **Cesta Cartuxa — R$ 999,90**
    - Composição: Vinho Cartuxa Tinto Colheita (Évora, 750ml), Chocolate Guylian The Original Seashells, Duas taças Riedel 001 840ml, Cesta em couro marrom com alças.
12. **Cesta Moët — R$ 1.019,90**
    - Composição: Champagne Moët & Chandon Impérial Brut, Bombons Ferrero Rocher (12 unidades), Chips Plaza del Sol, Amarena Fabbri cereja (230g), Balas Cavendish & Harvey Mixed Fruit em lata, Biscoito Lotus Biscoff, Cesta em couro caramelo.
13. **Estojo Vinho Banfi — R$ 1.179,90**
    - Composição: Vinho Tinto Castello Banfi acondicionado em estojo preto rígido com interior em cetim.
14. **Cesta Fondue — R$ 2.049,90**
    - Composição: Espumante Freixenet Royal Brut, Vinho tinto Don Nestore, Massa Maestra Tagliolini, Molho Puttanesca La Pastina, Grissini Obra Prima, Fondue de chocolate São Vicente, Fondue de Queijo São Vicente, Conjunto de fondue (panela e garfos), Chips Plaza del Sol, Bruschetta Maretti, Arroz arbório La Pastina, Mini panetone Santa Edwiges gotas de chocolate belga, Bombons Ferrero Rocher (12 unidades), Kinder Bueno (2 barras), Biscoito Lotus Biscoff, Crostini, Azeite La Pastina (500ml), Geleia Casa Madeira, Queijo Romaria (Serra do Bálsamo), Balas Wild Berry Cavendish & Harvey em lata, Antepasto Casa Madeira, Amarena Fabbri Cereja (600g), Biscoito Loacker de coco, Caixa preta grande Reserva 35.

### Acessórios e Bolsas em Couro Personalizáveis

- **Bolsa de Couro 1 Garrafa — R$ 89,90 (R$ 109,90 com personalização):** Bolsa em couro preto com logotipo Reserva 35 gravado.
- **Bolsa Croco 3 Garrafas — R$ 590,00:** Bolsa em couro preto texturizado croco para 3 garrafas, com alça.
- **Bag de Couro Legítimo Reserva 35:** Bolsa em couro legítimo com tag personalizável, três divisórias internas para taças e vinhos e saca-rolhas incluso.

---

## Adega, Happy Hour, Consultoria e Consignação

### Curadoria e Happy Hour Reserva 35
- **Curadoria Especializada:** Mais de 5.000 rótulos entre vinhos, espumantes, champagnes e destilados provenientes de 33 países, com atendimento consultivo realizado por sommeliers.
- **Happy Hour na Loja:** Realizado diariamente (segunda a sábado a partir das 16h/17h até 20h) no Setor Marista. Permite consumir rótulos selecionados da adega na própria loja pelo preço de gôndola, acompanhados de um menu gastronômico preparado para compartilhar.

### Consultoria e Montagem de Adegas Particulares (Serviço Gratuito para Clientes)
- **Como Funciona:** Mapeamento e entrevista personalizada para definir a quantidade de rótulos e a proporção ideal entre vinhos para o dia a dia, vinhos de guarda e vinhos para recepções, ajustados ao orçamento e preferências do cliente.
- **Entrega e Organização:** Todos os rótulos são entregues com tag personalizada Reserva 35 contendo safra, uva, indicação de harmonização e tempo de guarda, além da organização física estratégica da adega agrupada por países e relevância.

### Fornecimento Consignado para Ceias, Casamentos e Eventos Externos
- **Sistema 70% / 30% Consignado:** Abastecimento completo de vinhos, espumantes, champagnes e destilados para ceias de Natal, Réveillon, casamentos, aniversários e confraternizações externas.
- **Garantia de Devolução:** O organizador paga 70% da quantidade escolhida e os outros 30% ficam em sistema consignado, permitindo a devolução integral das garrafas fechadas não consumidas.

---

## Espaços Privativos, Confraternizações e Eventos (Tarifário 2026)

- **Página de Espaços:** https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/
- **Formatos Atendidos:** Casamentos, aniversários, comemorações especiais, confraternizações empresariais, almoços de negócios, reuniões de diretoria, lançamentos de marcas e degustações guiadas.

### Salas Privativas e Consumo Mínimo / Aluguel (2026)
- **Sala Nebbiolo:** Capacidade para até 8 pessoas | Consumo mínimo / aluguel: **R$ 1.500,00** (espaço ultra-exclusivo com cozinha gourmet intimista).
- **Sala Malbec:** Capacidade para até 20 pessoas | Consumo mínimo / aluguel: **R$ 2.500,00**.
- **Sala Chardonnay:** Capacidade para até 28 pessoas | Consumo mínimo / aluguel: **R$ 3.500,00** (sala 100% acessível para cadeirantes).
- **Sala Cabernet Sauvignon:** Capacidade para até 80 pessoas | Consumo mínimo / aluguel: **R$ 5.000,00** (maior espaço privativo da casa).
- **Regra de Aluguel e Buffet:** O valor do aluguel é cobrado apenas quando o consumo do evento não atinge o mínimo estipulado para a sala. A sala pode ser alugada sem serviço de buffet, porém não é permitida a entrada de buffet externo.

### Gastronomia Assinada pela Chef Lorena Calil (Valores por Pessoa — Sem Bebidas)

#### Menu Mesa Posta (3 Etapas)
- **Essence — R$ 240,00 / pessoa:** 1 entrada (escolha de 1 entre 2 opções), 1 prato principal (escolha de 1 entre 3 opções) e 1 sobremesa (escolha de 1 entre 2 opções).
- **Terroir — R$ 290,00 / pessoa:** 2 entradas (degustação das 2 opções oferecidas), 1 prato principal (escolha de 1 entre 3 opções) e 1 sobremesa (escolha de 1 entre 2 opções).
- **Menu Degustação — R$ 350,00 / pessoa:** 3 entradas, 2 pratos principais e 1 sobremesa (menu fixo desenvolvido pelo Chef).
- *Nota:* A sobremesa pode ser substituída por Café Especial.

#### Coquetel Volante (Finger Foods)
- **Tanino (4 Etapas) — R$ 150,00 / pessoa:** Ideal para eventos dinâmicos e de menor duração.
- **Safra (6 Etapas) — R$ 180,00 / pessoa:** Equilíbrio entre variedade gastronômica e sofisticação.
- **Barrica (8 Etapas) — R$ 210,00 / pessoa:** Experiência festiva completa de finger foods.

#### Eventos Diurnos e Reuniões Corporativas
- **Coffee Break Executivo — R$ 49,90 / pessoa:** Seleção de cafés e chás selecionados, pão de queijo quentinho e biscoito de queijo tradicional.
- **Café da Manhã Premium — R$ 99,90 / pessoa:** Café e sucos, pão de queijo artesanal, mini sanduíches e bolos especiais da casa.

### Pacotes de Bebidas e Experiências Harmonizadas (Valores por Pessoa)
- **Pacote Não Alcoólico — R$ 70,00 / pessoa:** Água mineral (com e sem gás), suco de uva integral, Coca-Cola e Coca-Cola Zero.
- **Pacote Com Vinhos Selecionados — R$ 140,00 / pessoa:** Itens não alcoólicos + Vinho Branco Becas Chardonnay + Vinho Tinto Becas Malbec (ou similar).
- **Pacote Com Vinhos Selecionados e Cerveja — R$ 170,00 / pessoa:** Itens do pacote de vinhos + Cerveja Premium.
- **Outras Opções de Bebidas:** Seleção livre de rótulos da carta exclusiva (pagamento conforme consumo) ou comanda individual.
- **Confraria Reserva 35 (Experiência Signature) — R$ 390,00 / pessoa:** Imersão sensorial guiada por sommelier especializado combinando gastronomia autoral em 4 etapas e taças harmonizadas de Espumante, Vinho Branco, Vinho Rosé e Vinho Tinto (temporada 2026).

### Condições Gerais e Tarifário de Eventos
- **Duração Padrão:** 4 horas de evento.
- **Confirmação de Data:** Garantida mediante pagamento de 50% de sinal.
- **Taxa de Hospitalidade:** 10% sobre o evento (inclui equipe de garçons e atendimento especializado, sonorização ambiente sem taxa adicional e mesa posta completa com jogo americano, guardanapo de tecido, taças de cristal e talheres de alta qualidade sem taxa de locação extra; acompanhamento exclusivo de sommelier sob consulta).
- **Taxa de Rolha:** R$ 200,00 por garrafa.
- **Vigência:** Valores válidos para a temporada 2026; contratos e eventos realizados em 2027 terão reajuste de 10%.

---

## Perguntas Frequentes (FAQ)

- **O que é a Confraria Reserva 35 e quanto custa?**
  É uma experiência sensorial guiada por sommelier especializado que combina gastronomia autoral em 4 etapas com sequência de taças harmonizadas de Espumante, Vinho Branco, Vinho Rosé e Vinho Tinto, pelo valor de R$ 390,00 por pessoa na temporada 2026.
- **Quais são as regras de reserva, taxa de rolha e hospitalidade para eventos na Reserva 35?**
  Os eventos têm duração padrão de 4 horas, confirmação garantida mediante sinal de 50%, taxa de hospitalidade de 10% (incluindo equipe de garçons, sonorização ambiente e mesa posta completa com taças de cristal) e taxa de rolha de R$ 200,00 por garrafa. As salas podem ser alugadas sem buffet, mas não é permitida a entrada de buffet externo. Para eventos em 2027, os valores sofrem reajuste de 10%.
- **Como funciona a consignação de bebidas da Reserva 35 para ceias de Natal, casamentos e eventos externos?**
  No fornecimento de vinhos, espumantes, champagnes e destilados para eventos externos, ceias de Natal, Réveillon, casamentos e confraternizações, o organizador paga 70% da quantidade escolhida e os outros 30% ficam em sistema consignado, permitindo a devolução integral das garrafas fechadas não consumidas.
- **Como funciona o Happy Hour da Reserva 35?**
  Durante o Happy Hour (segunda a sábado a partir das 16h/17h até 20h), os clientes podem consumir rótulos selecionados da adega na própria loja pelo preço de gôndola, acompanhados de um menu gastronômico preparado para compartilhar.
- **Qual é o valor inicial das cestas de Natal e vocês fazem entregas em Goiânia?**
  As cestas natalinas partem de R$ 99,90 (Cesta Chilano) até R$ 2.049,90 (Cesta Fondue), com opções 100% personalizadas para pessoa física e jurídica. Realizamos entregas em toda Goiânia – GO ou retirada na loja da Rua 1137, 35, Setor Marista.
- **A Reserva 35 possui acessibilidade, estacionamento gratuito e quais são os canais de atendimento?**
  Sim. A Reserva 35 oferece entrada, assentos (incluindo a Sala Chardonnay) e banheiro acessíveis para cadeirantes, Wi-Fi gratuito e estacionamento gratuito no local e na rua. O atendimento comercial, encomendas de Natal e pedidos de cestas são realizados pelo WhatsApp (62) 98192-3535, e o atendimento de reservas e eventos pelo telefone/WhatsApp (62) 98240-1403 ou pelo site https://reserva35.com.br/.

---

## Mapa de URLs Principais do Site

- [Página Inicial — Reserva 35](https://reserva35.com.br/)
- [Cestas & Presentes](https://reserva35.com.br/cestas-presentes/)
- [Presentes que Brindam Momentos Inesquecíveis](https://reserva35.com.br/presentes-que-brindam-momentos-inesqueciveis/)
- [Curadoria Reserva 35: Seleções que Contam Histórias](https://reserva35.com.br/curadoria-reserva-35-selecoes-que-contam-historias/)
- [Conheça Nossos Espaços de Experiência](https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/)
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
    <lastmod>2026-11-17</lastmod>
    <changefreq>weekly</changefreq>
    <priority>1.0</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/cestas-presentes/</loc>
    <lastmod>2026-11-17</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.9</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/presentes-que-brindam-momentos-inesqueciveis/</loc>
    <lastmod>2026-11-17</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.9</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/</loc>
    <lastmod>2026-11-17</lastmod>
    <changefreq>monthly</changefreq>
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
    <lastmod>2026-11-17</lastmod>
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
  "name": "Reserva 35 — Vinhos, Destilados, Cestas e Eventos",
  "short_name": "Reserva 35",
  "description": "A maior adega de vinhos e destilados do Brasil, no coração do Setor Marista em Goiânia – GO. Mais de 5 mil rótulos de 33 países, cestas de Natal personalizadas a partir de R$ 99,90, alta gastronomia e salas privativas para eventos.",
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
      "name": "Cestas de Natal & Presentes",
      "short_name": "Cestas",
      "description": "Catálogo de cestas natalinas e presentes corporativos a partir de R$ 99,90.",
      "url": "https://reserva35.com.br/cestas-presentes/"
    },
    {
      "name": "Espaços & Eventos",
      "short_name": "Eventos",
      "description": "Salas privativas climatizadas e gastronomia harmonizada no Setor Marista.",
      "url": "https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/"
    },
    {
      "name": "Curadoria de Rótulos",
      "short_name": "Adega",
      "description": "Seleção personalizada com mais de 5 mil rótulos de 33 países.",
      "url": "https://reserva35.com.br/curadoria-reserva-35-selecoes-que-contam-historias/"
    },
    {
      "name": "Contato WhatsApp",
      "short_name": "Contato",
      "description": "Atendimento comercial para adega, cestas e reservas de eventos.",
      "url": "https://reserva35.com.br/quer-falar-com-a-reserva-35/"
    }
  ]
}
EOF;
        exit;
    }
}, 1);