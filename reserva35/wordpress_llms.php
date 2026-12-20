<?php
add_action('wp_head', function() {
    if (is_admin()) {
        return;
    }

    echo '<link rel="manifest" href="/site.webmanifest">' . "\n";
    echo '<meta name="theme-color" content="#9E1B1E">' . "\n";

    $raw_path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $path = '/' . trim($raw_path, '/');
    if ($path !== '/') {
        $path .= '/';
    }

    $origin = 'https://reserva35.com.br';
    $logo_natal = 'https://reserva35.com.br/wp-content/uploads/2026/12/Logo-Natalina-_-Reserva-35-1024x1024.png';
    $logo_padrao = 'https://reserva35.com.br/wp-content/uploads/2025/12/cropped-cropped-Logo-35.png';
    $img_loja = 'https://reserva35.com.br/wp-content/uploads/2025/12/cropped-3e862415-5db9-4821-a86d-b84274f10c3c-1.jpg';

    $address_node = [
        '@type' => 'PostalAddress',
        '@id' => $origin . '/#address',
        'streetAddress' => 'Rua 1137, 35',
        'addressLocality' => 'Goiânia',
        'addressRegion' => 'GO',
        'postalCode' => '74180-160',
        'addressCountry' => 'BR',
    ];

    $logo_node = [
        '@type' => 'ImageObject',
        '@id' => $origin . '/#logo',
        'url' => $logo_natal,
        'width' => 1024,
        'height' => 1024,
    ];

    $make_product_offer = function($pos, $slug, $name, $category, $price, $description) use ($origin, $img_loja) {
        $url = $origin . '/cestas-presentes/#' . $slug;
        return [
            '@type' => 'Offer',
            'position' => $pos,
            'price' => $price,
            'priceCurrency' => 'BRL',
            'priceValidUntil' => '2026-12-31',
            'availability' => 'https://schema.org/InStock',
            'url' => $url,
            'seller' => ['@id' => $origin . '/#organization'],
            'itemOffered' => [
                '@type' => 'Product',
                '@id' => $url,
                'name' => $name,
                'category' => $category,
                'image' => [$img_loja],
                'brand' => ['@type' => 'Brand', 'name' => 'Reserva 35'],
                'description' => $description,
                'offers' => [
                    '@type' => 'Offer',
                    'price' => $price,
                    'priceCurrency' => 'BRL',
                    'priceValidUntil' => '2026-12-31',
                    'availability' => 'https://schema.org/InStock',
                    'url' => $url,
                    'seller' => ['@id' => $origin . '/#organization'],
                ],
            ],
        ];
    };

    $cestas_catalog = [
        '@type' => 'OfferCatalog',
        '@id' => $origin . '/cestas-presentes/#offercatalog',
        'name' => 'Catálogo de Cestas de Natal 2026 e Presentes Personalizados Reserva 35 — Goiânia e Goiás',
        'description' => 'Cestas de Natal 2026 a partir de R$ 99,90, presentes corporativos, rótulo próprio personalizado, estojos rígidos e bolsas em couro legítimo para pessoa física e jurídica em Goiânia e Goiás. Entregas em toda Goiânia de segunda a sábado das 09h às 17h ou retirada presencial no Setor Marista. Itens ilustrativos sujeitos à substituição por produtos de igual valor. Venda proibida para menores de 18 anos.',
        'url' => 'https://reserva35.com.br/wp-content/uploads/2026/08/Catalogo-de-Cestas-Reserva-35-2.pdf',
        'numberOfItems' => 17,
        'itemListElement' => [
            $make_product_offer(1, 'cesta-chilano', 'Cesta Chilano - Natal 2026', 'Cestas de Natal e Presentes', '99.90', 'Vinho Chilano Valle Central Carménère (Chile), Bruschetta Maretti assados ao forno e Cesta P preta Reserva 35 com papel de seda.'),
            $make_product_offer(2, 'cesta-el-marques-de-los-lagos', 'Cesta El Marqués de los Lagos - Natal 2026', 'Cestas de Natal e Presentes', '109.90', 'Vinho El Marqués de los Lagos (Chile), Mini panetone Santa Edwiges gotas de chocolate belga (80g) e Cesta P preta Reserva 35 com papel de seda.'),
            $make_product_offer(3, 'cesta-la-colina', 'Cesta La Colina - Natal 2026', 'Cestas de Natal e Presentes', '184.90', 'Vinho La Colina Merlot 2023 (Valle Aconcagua, Chile), Chips Plaza del Sol sabor trufa negra, Bruschetta Maretti, Mini panetone Santa Edwiges gotas de chocolate belga (80g), Chocolate Calma Coco e Café ao Leite 55% e Cesta preta Reserva 35 com palha.'),
            $make_product_offer(4, 'cesta-terras-do-cartaxo', 'Cesta Terras do Cartaxo - Natal 2026', 'Cestas de Natal e Presentes', '234.90', 'Vinho Terras do Cartaxo D.O.C. do Tejo (Portugal), Mini panetone Santa Edwiges gotas de chocolate belga, Castanhas, Chips Plaza del Sol Trufa, Bruschetta Maretti e Cesta M.'),
            $make_product_offer(5, 'cesta-massa-italiana', 'Cesta Massa Italiana - Natal 2026', 'Cestas de Natal e Presentes Gastronômicos', '299.90', 'Vinho branco Freixenet Pinot Grigio, Massa Maestra Linguine di Gragnano IGP (500g), Passata di pomodoro La Pastina, Amarena Fabbri Cereja (230g) e Cesta preta Reserva 35 com palha.'),
            $make_product_offer(6, 'cesta-adega-de-pegoes', 'Cesta Adega de Pegões - Natal 2026', 'Cestas de Natal e Presentes Gastronômicos', '299.90', 'Vinho Adega de Pegões Regional Península de Setúbal Tinto (Portugal), Arroz arbório La Pastina, Bruschetta Maretti, Bahlsen Waffeletten Minis Wafer, Colle Del Tartufo trufado e Caixa preta Reserva 35 com alças.'),
            $make_product_offer(7, 'cesta-espumante-e-petiscos', 'Cesta Espumante e Petiscos - Natal 2026', 'Cestas de Natal e Presentes Gourmet', '439.90', 'Espumante Segura Viudas Brut Cava, Chips Plaza del Sol Trufa, Bruschetta Maretti, Crostini La Pastina Sal e Alecrim, Mel Casa Madeira de assa-peixe, Azeite Montosco trufado, Antepasto La Pastina e Caixa preta Reserva 35 com alças.'),
            $make_product_offer(8, 'cesta-licor-43', 'Cesta Licor 43 - Natal 2026', 'Cestas de Natal e Presentes Gourmet', '464.90', 'Licor 43 Original, Chocolate Guylian The Original Seashells, Chips Plaza del Sol Trufa, Mini panetone Santa Edwiges gotas de chocolate belga (80g), Milho torrado com mostarda e Caixa preta Reserva 35 com alças.'),
            $make_product_offer(9, 'cesta-altosur', 'Cesta Altosur - Natal 2026', 'Cestas de Natal Premium e Corporativas', '624.90', 'Vinho Altosur Malbec (Mendoza, Argentina), Chocolate Guylian The Original Seashells, Chips Plaza del Sol Aliolé, Antepasto italiano Casa Madeira Gourmet, Geleia de morango com pimenta Casa Madeira Gourmet, Queijo Romaria Serra do Bálsamo e Cesta em couro preto com alças.'),
            $make_product_offer(10, 'cesta-gold-label', 'Cesta Gold Label - Natal 2026', 'Cestas de Natal Premium e Corporativas', '654.90', 'Whisky Johnnie Walker Gold Label Reserve 750ml, Mini panetone Santa Edwiges gotas de chocolate belga, Chips Plaza del Sol Aliolé, Grissini Obra Prima Gourmet, Chocolate Calma Pastelinho de Goiás, Snack Kalassi Sweet Chilli 100g e Cesta preta Reserva 35 com palha.'),
            $make_product_offer(11, 'cesta-cartuxa', 'Cesta Cartuxa - Natal 2026', 'Cestas de Natal Luxo e Presentes Executivos', '999.90', 'Vinho Cartuxa Tinto Colheita Évora 750ml (Portugal), Chocolate Guylian The Original Seashells, Duas taças Riedel 001 840ml e Cesta em couro marrom com alças.'),
            $make_product_offer(12, 'cesta-moet', 'Cesta Moët - Natal 2026', 'Cestas de Natal Luxo e Presentes Executivos', '1019.90', 'Champagne Moët & Chandon Impérial Brut, Bombons Ferrero Rocher (12 unidades), Chips Plaza del Sol Trufa, Amarena Fabbri cereja (230g), Balas Cavendish & Harvey Mixed Fruit em lata, Biscoito Lotus Biscoff e Cesta em couro caramelo.'),
            $make_product_offer(13, 'estojo-vinho-banfi', 'Estojo Vinho Banfi - Natal 2026', 'Presentes Luxo e Rótulos Ícones', '1179.90', 'Vinho Tinto Castello Banfi acondicionado em estojo preto rígido com interior em cetim.'),
            $make_product_offer(14, 'cesta-fondue', 'Cesta Fondue - Natal 2026', 'Cestas de Natal Ultra Luxo e Corporativas', '2049.90', 'Espumante Freixenet Royal Brut, Vinho tinto Don Nestore, Massa Maestra Tagliolini, Molho Puttanesca La Pastina, Grissini Obra Prima, Fondue de chocolate São Vicente, Fondue de Queijo São Vicente, Conjunto de fondue (panela e garfos), Chips Plaza del Sol Trufa, Bruschetta Maretti, Arroz arbório La Pastina, Mini panetone Santa Edwiges gotas de chocolate belga, Bombons Ferrero Rocher (12 un.), Kinder Bueno (2 barras), Biscoito Lotus Biscoff, Crostini La Pastina, Azeite La Pastina 500ml, Geleia Casa Madeira, Queijo Romaria Serra do Bálsamo, Balas Cavendish & Harvey Wild Berry em lata, Antepasto Casa Madeira, Amarena Fabbri Cereja 600g, Biscoito Loacker de coco e Caixa preta grande Reserva 35.'),
            [
                '@type' => 'Offer',
                'position' => 15,
                'price' => '89.90',
                'priceCurrency' => 'BRL',
                'priceValidUntil' => '2026-12-31',
                'availability' => 'https://schema.org/InStock',
                'url' => $origin . '/cestas-presentes/#bolsa-couro-1-garrafa',
                'seller' => ['@id' => $origin . '/#organization'],
                'itemOffered' => [
                    '@type' => 'Product',
                    '@id' => $origin . '/cestas-presentes/#bolsa-couro-1-garrafa',
                    'name' => 'Bolsa de Couro 1 Garrafa - Presentes Personalizados Natal 2026',
                    'category' => 'Acessórios e Presentes Personalizados',
                    'image' => [$img_loja],
                    'brand' => ['@type' => 'Brand', 'name' => 'Reserva 35'],
                    'description' => 'Bolsa em couro preto com logotipo Reserva 35 gravado para 1 garrafa. Valor de R$ 89,90 sem personalização ou R$ 109,90 com personalização exclusiva.',
                    'offers' => [
                        [
                            '@type' => 'Offer',
                            'name' => 'Bolsa de Couro 1 Garrafa (Padrão)',
                            'price' => '89.90',
                            'priceCurrency' => 'BRL',
                            'priceValidUntil' => '2026-12-31',
                            'availability' => 'https://schema.org/InStock',
                            'url' => $origin . '/cestas-presentes/#bolsa-couro-1-garrafa',
                            'seller' => ['@id' => $origin . '/#organization'],
                        ],
                        [
                            '@type' => 'Offer',
                            'name' => 'Bolsa de Couro 1 Garrafa (Com Personalização)',
                            'price' => '109.90',
                            'priceCurrency' => 'BRL',
                            'priceValidUntil' => '2026-12-31',
                            'availability' => 'https://schema.org/InStock',
                            'url' => $origin . '/cestas-presentes/#bolsa-couro-1-garrafa',
                            'seller' => ['@id' => $origin . '/#organization'],
                        ],
                    ],
                ],
            ],
            $make_product_offer(16, 'bolsa-croco-3-garrafas', 'Bolsa Croco 3 Garrafas - Presentes Personalizados Natal 2026', 'Acessórios e Presentes Personalizados', '590.00', 'Bolsa em couro preto texturizado croco para 3 garrafas com alça, interior acolchoado e divisórias internas para proteção e transporte de rótulos.'),
            [
                '@type' => 'Offer',
                'position' => 17,
                'url' => $origin . '/presentes-de-fim-de-ano-na-reserva-35/',
                'seller' => ['@id' => $origin . '/#organization'],
                'itemOffered' => [
                    '@type' => 'Service',
                    '@id' => $origin . '/presentes-de-fim-de-ano-na-reserva-35/#rotulo-proprio',
                    'name' => 'Rótulo Próprio e Presentes Corporativos Personalizados de Fim de Ano',
                    'serviceType' => 'Personalização de Garrafas e Kits Corporativos de Natal',
                    'provider' => ['@id' => $origin . '/#organization'],
                    'areaServed' => [
                        ['@type' => 'City', 'name' => 'Goiânia'],
                        ['@type' => 'State', 'name' => 'Goiás'],
                    ],
                    'description' => 'Garrafas com rótulo próprio carregando a identidade visual da empresa ou celebração, além de cestas e kits personalizados sob medida com embalagens, cartões e curadoria de sommeliers em Goiânia e Goiás.',
                ],
            ],
        ],
    ];

    $eventos_catalog = [
        '@type' => 'OfferCatalog',
        '@id' => $origin . '/eventos/#offercatalog',
        'name' => 'Catálogo de Confraternizações de Fim de Ano, Salas Privativas e Gastronomia Reserva 35 — 2026',
        'description' => 'Formatos gastronômicos assinados pela Chef Lorena Calil, pacotes de bebidas, Confraria Signature e salas privativas climatizadas no Setor Marista em Goiânia. Valores válidos para 2026 (reajuste de 10% em 2027). Duração padrão de 4 horas, sinal de 50%, taxa de hospitalidade de 10% e taxa de rolha de R$ 200,00 por garrafa.',
        'itemListElement' => [
            ['@type' => 'Offer', 'price' => '240.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Menu Mesa Posta Essence (por pessoa)', 'description' => 'Cardápio sazonal em 3 etapas: 1 entrada, 1 prato principal e 1 sobremesa (substituível por Café Especial). Não inclui bebidas.']],
            ['@type' => 'Offer', 'price' => '290.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Menu Mesa Posta Terroir (por pessoa)', 'description' => 'Degustação de 2 entradas, 1 prato principal e 1 sobremesa (substituível por Café Especial). Não inclui bebidas.']],
            ['@type' => 'Offer', 'price' => '350.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Menu Degustação do Chef (por pessoa)', 'description' => 'Menu fixo sazonal com 3 entradas, 2 pratos principais e 1 sobremesa (substituível por Café Especial). Não inclui bebidas.']],
            ['@type' => 'Offer', 'price' => '150.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Coquetel Volante Tanino - 4 Etapas (por pessoa)', 'description' => 'Finger foods em 4 etapas para confraternizações e eventos corporativos.']],
            ['@type' => 'Offer', 'price' => '180.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Coquetel Volante Safra - 6 Etapas (por pessoa)', 'description' => 'Finger foods em 6 etapas equilibrando variedade gastronômica e sofisticação.']],
            ['@type' => 'Offer', 'price' => '210.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Coquetel Volante Barrica - 8 Etapas (por pessoa)', 'description' => 'Experiência completa de finger foods em 8 etapas.']],
            ['@type' => 'Offer', 'price' => '70.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Pacote de Bebidas Não Alcoólico (por pessoa)', 'description' => 'Água mineral com e sem gás, suco de uva integral, Coca-Cola e Coca-Cola Zero.']],
            ['@type' => 'Offer', 'price' => '140.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Pacote de Bebidas Com Vinhos Selecionados (por pessoa)', 'description' => 'Bebidas não alcoólicas, Vinho Branco Becas Chardonnay e Vinho Tinto Becas Malbec (ou similar).']],
            ['@type' => 'Offer', 'price' => '170.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Pacote de Bebidas Com Vinhos Selecionados e Cerveja Premium (por pessoa)', 'description' => 'Bebidas não alcoólicas, Vinho Branco Becas Chardonnay, Vinho Tinto Becas Malbec (ou similar) e Cerveja Premium.']],
            ['@type' => 'Offer', 'price' => '390.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Confraria Reserva 35 - Experiência Signature (por pessoa)', 'description' => 'Imersão sensorial guiada por sommelier com menu autoral em 4 etapas harmonizado com Espumante, Vinho Branco, Vinho Rosé e Vinho Tinto.']],
            ['@type' => 'Offer', 'price' => '99.90', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Café da Manhã Premium para Eventos Diurnos (por pessoa)', 'description' => 'Café, sucos, pão de queijo artesanal, mini sanduíches e bolos especiais da casa.']],
            ['@type' => 'Offer', 'price' => '49.90', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Coffee Break Executivo (por pessoa)', 'description' => 'Cafés e chás selecionados, pão de queijo quentinho e biscoito de queijo tradicional.']],
            ['@type' => 'Offer', 'price' => '5000.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Consumação Mínima / Aluguel Sala Cabernet Sauvignon (até 80 pessoas)', 'description' => 'Consumação mínima ou aluguel da Sala Cabernet Sauvignon para até 80 pessoas (4 horas). O aluguel é cobrado apenas se o consumo não atingir o mínimo.']],
            ['@type' => 'Offer', 'price' => '3500.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Consumação Mínima / Aluguel Sala Chardonnay Acessível (até 28 pessoas)', 'description' => 'Consumação mínima ou aluguel da Sala Chardonnay 100% acessível para cadeirantes (até 28 pessoas, 4 horas).']],
            ['@type' => 'Offer', 'price' => '2500.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Consumação Mínima / Aluguel Sala Malbec (até 20 pessoas)', 'description' => 'Consumação mínima ou aluguel da Sala Malbec para até 20 pessoas (4 horas).']],
            ['@type' => 'Offer', 'price' => '1500.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Consumação Mínima / Aluguel Sala Nebbiolo (até 8 pessoas)', 'description' => 'Consumação mínima ou aluguel da Sala Nebbiolo com cozinha gourmet intimista para até 8 pessoas (4 horas).']],
            ['@type' => 'Offer', 'price' => '200.00', 'priceCurrency' => 'BRL', 'priceValidUntil' => '2026-12-31', 'seller' => ['@id' => $origin . '/#organization'], 'itemOffered' => ['@type' => 'Service', 'name' => 'Taxa de Rolha (por garrafa)', 'description' => 'Taxa por garrafa levada pelo cliente para consumo em eventos na Reserva 35.']],
        ],
    ];

    $servicos_catalog = [
        '@type' => 'OfferCatalog',
        '@id' => $origin . '/#servicos-catalog',
        'name' => 'Serviços Especializados Reserva 35 — Goiânia e Goiás',
        'itemListElement' => [
            [
                '@type' => 'Offer',
                'price' => '0.00',
                'priceCurrency' => 'BRL',
                'seller' => ['@id' => $origin . '/#organization'],
                'itemOffered' => [
                    '@type' => 'Service',
                    '@id' => $origin . '/#consultoria-adega',
                    'name' => 'Consultoria e Montagem de Adegas Residenciais',
                    'serviceType' => 'Consultoria Enológica e Organização de Adegas',
                    'provider' => ['@id' => $origin . '/#organization'],
                    'areaServed' => [['@type' => 'City', 'name' => 'Goiânia'], ['@type' => 'State', 'name' => 'Goiás']],
                    'description' => 'Serviço gratuito para clientes Reserva 35 (mediante consulta de condições), com mapeamento de perfil sensorial, tags técnicas (safra, uva, harmonização e guarda) e organização física por país.',
                ],
            ],
            [
                '@type' => 'Offer',
                'seller' => ['@id' => $origin . '/#organization'],
                'itemOffered' => [
                    '@type' => 'Service',
                    '@id' => $origin . '/#eventos-consignados',
                    'name' => 'Bebidas Consignadas para Ceia de Natal, Réveillon e Eventos em Goiânia (Sistema 70/30)',
                    'serviceType' => 'Fornecimento de Vinhos e Destilados Consignados',
                    'provider' => ['@id' => $origin . '/#organization'],
                    'areaServed' => [['@type' => 'City', 'name' => 'Goiânia'], ['@type' => 'State', 'name' => 'Goiás']],
                    'description' => 'Fornecimento de vinhos, espumantes, champagnes e destilados para ceias de Natal, Réveillon, casamentos e festas externas com pagamento de 70% do pedido e 30% em consignação com devolução integral das garrafas fechadas não consumidas.',
                ],
            ],
            [
                '@type' => 'Offer',
                'seller' => ['@id' => $origin . '/#organization'],
                'itemOffered' => [
                    '@type' => 'Service',
                    '@id' => $origin . '/#happy-hour',
                    'name' => 'Happy Hour Reserva 35 com Preço de Gôndola no Setor Marista',
                    'serviceType' => 'Wine Bar e Gastronomia',
                    'provider' => ['@id' => $origin . '/#organization'],
                    'description' => 'Consumo na loja de rótulos selecionados da adega pelo preço de gôndola acompanhados de menu gastronômico para compartilhar (segunda a sábado a partir das 17h até 20h).',
                ],
            ],
        ],
    ];

    $sale_event_natal = [
        '@type' => 'SaleEvent',
        '@id' => $origin . '/#campanha-natal-2026',
        'name' => 'Campanha de Natal e Confraternizações de Fim de Ano 2026 — Reserva 35 Goiânia',
        'description' => 'Campanha oficial de Natal 2026 da Reserva 35 Vinhos e Destilados em Goiânia e Goiás: cestas natalinas exclusivas a partir de R$ 99,90, presentes personalizados e corporativos com rótulo próprio, bolsas em couro legítimo, bebidas consignadas 70/30 para ceias de Natal e Réveillon, entregas em toda Goiânia e salas privativas para confraternizações no Setor Marista.',
        'image' => [$logo_natal, $img_loja],
        'startDate' => '2026-11-01',
        'endDate' => '2026-12-31',
        'eventStatus' => 'https://schema.org/EventScheduled',
        'eventAttendanceMode' => 'https://schema.org/MixedEventAttendanceMode',
        'url' => $origin . '/cestas-presentes/',
        'location' => ['@id' => $origin . '/#organization'],
        'organizer' => ['@id' => $origin . '/#organization'],
        'offers' => [
            '@type' => 'AggregateOffer',
            'url' => $origin . '/cestas-presentes/',
            'lowPrice' => '89.90',
            'highPrice' => '2049.90',
            'priceCurrency' => 'BRL',
            'offerCount' => 16,
            'availability' => 'https://schema.org/InStock',
            'validFrom' => '2026-11-01',
            'validThrough' => '2026-12-31',
            'seller' => ['@id' => $origin . '/#organization'],
        ],
    ];

    $organization_node = [
        '@type' => ['LiquorStore', 'BarOrPub', 'Restaurant', 'EventVenue'],
        '@id' => $origin . '/#organization',
        'name' => 'Reserva 35 Vinhos e Destilados',
        'alternateName' => ['Reserva 35', 'Reserva Trinta e Cinco', 'Reserva 35 Adega Goiânia'],
        'url' => $origin . '/',
        'slogan' => 'Onde o extraordinário ganha história e cada brinde se torna um legado.',
        'description' => 'Referência em Goiânia e Goiás para presentes de Natal 2026, cestas natalinas personalizadas a partir de R$ 99,90, rótulo próprio corporativo, vinhos e espumantes consignados (70/30) para ceias e confraternizações de fim de ano. Localizada na Rua 1137, nº 35, Setor Marista, Goiânia – GO, reúne mais de 5.000 rótulos de 33 países, sommeliers dedicados, consultoria gratuita de adegas e 4 salas privativas climatizadas de 8 a 80 lugares com alta gastronomia assinada pela Chef Lorena Calil.',
        'logo' => ['@id' => $origin . '/#logo'],
        'image' => [$logo_natal, $img_loja, $logo_padrao],
        'telephone' => '+55-62-98192-3535',
        'priceRange' => '$$$',
        'currenciesAccepted' => 'BRL',
        'paymentAccepted' => 'Cartão de Crédito (Visa, Mastercard, American Express, Diners Club, Discover), Cartão de Débito, Pagamento por Aproximação (NFC)',
        'servesCuisine' => ['Alta Gastronomia Contemporânea', 'Gastronomia Sazonal Harmonizada', 'Finger Foods'],
        'acceptsReservations' => true,
        'publicAccess' => true,
        'isAccessibleForFree' => true,
        'maximumAttendeeCapacity' => 80,
        'address' => ['@id' => $origin . '/#address'],
        'containedInPlace' => [
            '@type' => 'AdministrativeArea',
            'name' => 'Setor Marista',
            'containedInPlace' => [
                '@type' => 'City',
                'name' => 'Goiânia',
                'containedInPlace' => [
                    '@type' => 'State',
                    'name' => 'Goiás',
                ],
            ],
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => -16.6984657,
            'longitude' => -49.2576028,
        ],
        'hasMap' => 'https://maps.google.com/maps?cid=1900475387961883001',
        'sameAs' => [
            'https://www.instagram.com/reserva.35/',
            'https://www.facebook.com/reserva35oficial/',
            'https://wa.me/5562981923535',
            'https://wa.me/5562982401403',
            'https://maps.google.com/maps?cid=1900475387961883001',
        ],
        'contactPoint' => [
            [
                '@type' => 'ContactPoint',
                'telephone' => '+55-62-98192-3535',
                'contactType' => 'sales',
                'url' => 'https://wa.me/5562981923535',
                'areaServed' => ['Goiânia', 'GO', 'BR'],
                'availableLanguage' => 'pt-BR',
            ],
            [
                '@type' => 'ContactPoint',
                'telephone' => '+55-62-98240-1403',
                'contactType' => 'reservations',
                'url' => 'https://wa.me/5562982401403',
                'areaServed' => ['Goiânia', 'GO', 'BR'],
                'availableLanguage' => 'pt-BR',
            ],
        ],
        'areaServed' => [
            ['@type' => 'AdministrativeArea', 'name' => 'Setor Marista, Goiânia'],
            ['@type' => 'City', 'name' => 'Goiânia', 'containedInPlace' => ['@type' => 'State', 'name' => 'Goiás']],
            ['@type' => 'State', 'name' => 'Goiás'],
            ['@type' => 'Country', 'name' => 'Brasil'],
        ],
        'openingHoursSpecification' => [
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Saturday'], 'opens' => '09:00', 'closes' => '20:00'],
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Wednesday', 'Thursday', 'Friday'], 'opens' => '09:00', 'closes' => '22:00'],
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Sunday'], 'opens' => '09:00', 'closes' => '15:00'],
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => '4.7',
            'bestRating' => '5',
            'worstRating' => '1',
            'reviewCount' => '239',
        ],
        'amenityFeature' => [
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Entrada acessível para cadeirantes', 'value' => true],
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Estacionamento acessível para cadeirantes', 'value' => true],
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Assentos acessíveis para cadeirantes', 'value' => true],
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Banheiro acessível para cadeirantes', 'value' => true],
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Wi-Fi gratuito', 'value' => true],
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Estacionamento gratuito no local e na rua', 'value' => true],
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Sonorização ambiente nas salas privativas', 'value' => true],
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Mesa posta completa com taças de cristal', 'value' => true],
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Ambiente acolhedor LGBTQ+ e espaço seguro para pessoas trans', 'value' => true],
        ],
        'containsPlace' => [
            [
                '@type' => ['Place', 'EventVenue'],
                '@id' => $origin . '/eventos/#sala-cabernet-sauvignon',
                'name' => 'Sala Cabernet Sauvignon - Reserva 35',
                'description' => 'Maior sala privativa da Reserva 35 no Setor Marista em Goiânia para até 80 pessoas, ideal para confraternizações de Natal 2026, eventos corporativos, casamentos e aniversários. Consumação mínima ou aluguel de R$ 5.000,00.',
                'maximumAttendeeCapacity' => 80,
                'address' => ['@id' => $origin . '/#address'],
            ],
            [
                '@type' => ['Place', 'EventVenue'],
                '@id' => $origin . '/eventos/#sala-chardonnay',
                'name' => 'Sala Chardonnay - Reserva 35',
                'description' => 'Sala privativa 100% acessível para cadeirantes com capacidade para até 28 pessoas, prateleiras personalizáveis e sonorização ambiente no Setor Marista, Goiânia. Consumação mínima ou aluguel de R$ 3.500,00.',
                'maximumAttendeeCapacity' => 28,
                'amenityFeature' => [
                    ['@type' => 'LocationFeatureSpecification', 'name' => 'Totalmente acessível para cadeirantes', 'value' => true],
                    ['@type' => 'LocationFeatureSpecification', 'name' => 'Prateleiras personalizáveis', 'value' => true],
                ],
                'address' => ['@id' => $origin . '/#address'],
            ],
            [
                '@type' => ['Place', 'EventVenue'],
                '@id' => $origin . '/eventos/#sala-malbec',
                'name' => 'Sala Malbec - Reserva 35',
                'description' => 'Sala privativa versátil para até 20 pessoas no Setor Marista, Goiânia, ideal para amigo secreto, confraternizações de fim de ano e jantares harmonizados. Consumação mínima ou aluguel de R$ 2.500,00.',
                'maximumAttendeeCapacity' => 20,
                'address' => ['@id' => $origin . '/#address'],
            ],
            [
                '@type' => ['Place', 'EventVenue'],
                '@id' => $origin . '/eventos/#sala-nebbiolo',
                'name' => 'Sala Nebbiolo - Reserva 35',
                'description' => 'Espaço intimista com cozinha gourmet para até 8 pessoas no Setor Marista, Goiânia, ideal para reuniões de diretoria e celebrações exclusivas de fim de ano. Consumação mínima ou aluguel de R$ 1.500,00.',
                'maximumAttendeeCapacity' => 8,
                'address' => ['@id' => $origin . '/#address'],
            ],
        ],
        'knowsAbout' => [
            'Cestas de Natal 2026 em Goiânia e Goiás',
            'Presentes de Natal Corporativos e Familiares no Setor Marista, Goiânia',
            'Vinhos com Rótulo Próprio Personalizado para Empresas em Goiás',
            'Bebidas Consignadas 70/30 para Ceia de Natal e Réveillon em Goiânia',
            'Salas Privativas para Confraternizações de Fim de Ano em Goiânia',
            'Vinhos Nacionais e Importados de 33 Países, Espumantes, Champagnes e Destilados',
            'Consultoria Gratuita e Montagem de Adegas Residenciais em Goiânia',
            'Harmonização de Vinhos, Queijos do Cerrado e Alta Gastronomia Contemporânea',
            'Confrarias de Vinhos e Degustações Guiadas por Sommelier em Goiânia',
        ],
    ];

    $website_node = [
        '@type' => 'WebSite',
        '@id' => $origin . '/#website',
        'url' => $origin . '/',
        'name' => 'Reserva 35 Vinhos e Destilados',
        'inLanguage' => 'pt-BR',
        'publisher' => ['@id' => $origin . '/#organization'],
    ];

    $faq_home = [
        '@type' => 'FAQPage',
        '@id' => $origin . '/#faq',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name' => 'Onde comprar cestas de Natal 2026 e presentes com vinhos em Goiânia e Goiás?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Na Reserva 35 Vinhos e Destilados, localizada na Rua 1137, nº 35, Setor Marista, Goiânia – GO. O Catálogo de Natal 2026 oferece 14 cestas e estojos prontos de R$ 99,90 a R$ 2.049,90, bolsas em couro legítimo a partir de R$ 89,90, montagem 100% personalizada por sommeliers e entrega em toda Goiânia de segunda a sábado, das 09h às 17h. Pedidos pelo WhatsApp (62) 98192-3535.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'A Reserva 35 faz presentes corporativos de Natal e vinhos com rótulo próprio em Goiânia?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Sim. A Reserva 35 atende pessoas jurídicas e empresas em Goiânia e Goiás com cestas corporativas personalizadas, emissão de nota fiscal, embalagens e cartões customizados, bolsas em couro gravadas e garrafas com rótulo próprio carregando a identidade visual da empresa ou celebração.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Quais são os preços do Catálogo de Cestas de Natal 2026 da Reserva 35?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'As opções de Natal 2026 são: Bolsa de Couro 1 Garrafa (R$ 89,90 ou R$ 109,90 personalizada), Cesta Chilano (R$ 99,90), Cesta El Marqués de los Lagos (R$ 109,90), Cesta La Colina (R$ 184,90), Cesta Terras do Cartaxo (R$ 234,90), Cesta Massa Italiana (R$ 299,90), Cesta Adega de Pegões (R$ 299,90), Cesta Espumante e Petiscos (R$ 439,90), Cesta Licor 43 (R$ 464,90), Bolsa Croco 3 Garrafas (R$ 590,00), Cesta Altosur com Queijo Romaria Serra do Bálsamo (R$ 624,90), Cesta Gold Label com Chocolate Calma Pastelinho de Goiás (R$ 654,90), Cesta Cartuxa com taças Riedel (R$ 999,90), Cesta Moët & Chandon (R$ 1.019,90), Estojo Vinho Banfi (R$ 1.179,90) e Cesta Fondue completa (R$ 2.049,90).',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Onde comprar vinhos e espumantes consignados para Ceia de Natal e Réveillon em Goiânia?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'A Reserva 35 fornece bebidas consignadas no sistema 70/30 para ceias de Natal, Réveillon, casamentos e confraternizações em Goiânia: o cliente paga 70% do pedido e 30% permanece em consignação com devolução integral das garrafas fechadas não consumidas.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Onde fazer confraternização de Natal e fim de ano de empresa em Goiânia?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'Na Reserva 35 no Setor Marista, Goiânia, que oferece 4 salas privativas climatizadas e sonorizadas sem cobrança de aluguel ao atingir a consumação mínima: Sala Nebbiolo (até 8 pessoas, R$ 1.500), Sala Malbec (até 20 pessoas, R$ 2.500), Sala Chardonnay 100% acessível (até 28 pessoas, R$ 3.500) e Sala Cabernet Sauvignon (até 80 pessoas, R$ 5.000), com alta gastronomia da Chef Lorena Calil. Reservas pelo WhatsApp (62) 98240-1403.',
                ],
            ],
            [
                '@type' => 'Question',
                'name' => 'Qual é o endereço, horário de funcionamento e acessibilidade da Reserva 35 em Goiânia?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => 'A loja fica na Rua 1137, nº 35, Setor Marista, Goiânia – GO, CEP 74180-160, com estacionamento gratuito e acessibilidade total para cadeirantes. Funciona segunda, terça e sábado das 09h às 20h; quarta, quinta e sexta das 09h às 22h; e domingo das 09h às 15h. Entregas em Goiânia de segunda a sábado das 09h às 17h.',
                ],
            ],
        ],
    ];

    $cestas_paths = [
        '/cestas-presentes/',
        '/cestas-reserva-35/',
        '/presentes-de-fim-de-ano-na-reserva-35/',
        '/presentes-que-brindam-momentos-inesqueciveis/',
    ];

    $graph = [$address_node, $logo_node];

    if ($path === '/' && !is_paged()) {
        $organization_node['hasOfferCatalog'] = [
            ['@id' => $origin . '/cestas-presentes/#offercatalog'],
            ['@id' => $origin . '/eventos/#offercatalog'],
            ['@id' => $origin . '/#servicos-catalog'],
        ];
        $graph[] = $organization_node;
        $graph[] = $sale_event_natal;
        $graph[] = $cestas_catalog;
        $graph[] = $eventos_catalog;
        $graph[] = $servicos_catalog;
        $graph[] = $website_node;
        $graph[] = [
            '@type' => 'WebPage',
            '@id' => $origin . '/#webpage',
            'url' => $origin . '/',
            'name' => 'Reserva 35 — Cestas de Natal 2026, Presentes, Adega e Confraternizações em Goiânia (GO)',
            'description' => 'Maior adega do Brasil no Setor Marista em Goiânia com mais de 5.000 rótulos de 33 países, Catálogo de Cestas de Natal 2026 a partir de R$ 99,90, presentes corporativos com rótulo próprio, bebidas consignadas 70/30 para ceias e salas privativas para confraternizações.',
            'inLanguage' => 'pt-BR',
            'isPartOf' => ['@id' => $origin . '/#website'],
            'about' => ['@id' => $origin . '/#organization'],
            'mainEntity' => ['@id' => $origin . '/#faq'],
        ];
        $graph[] = $faq_home;
    } elseif (in_array($path, $cestas_paths, true)) {
        $organization_node['hasOfferCatalog'] = [
            ['@id' => $origin . '/cestas-presentes/#offercatalog'],
        ];
        $page_url = $origin . $path;
        $graph[] = $organization_node;
        $graph[] = $sale_event_natal;
        $graph[] = $cestas_catalog;
        $graph[] = $website_node;
        $graph[] = [
            '@type' => 'WebPage',
            '@id' => $page_url . '#webpage',
            'url' => $page_url,
            'name' => 'Cestas de Natal 2026 e Presentes Personalizados em Goiânia — Reserva 35',
            'description' => 'Catálogo oficial de Cestas de Natal 2026 da Reserva 35 em Goiânia e Goiás: cestas natalinas a partir de R$ 99,90, kits corporativos, rótulo próprio, bolsas em couro legítimo e entregas em toda Goiânia.',
            'inLanguage' => 'pt-BR',
            'isPartOf' => ['@id' => $origin . '/#website'],
            'about' => ['@id' => $origin . '/#organization'],
            'mainEntity' => [
                ['@id' => $origin . '/cestas-presentes/#offercatalog'],
                ['@id' => $origin . '/#faq'],
            ],
        ];
        $graph[] = $faq_home;
    } elseif ($path === '/conheca-nossos-espacos-de-experiencia/') {
        $organization_node['hasOfferCatalog'] = [
            ['@id' => $origin . '/eventos/#offercatalog'],
            ['@id' => $origin . '/#servicos-catalog'],
        ];
        $page_url = $origin . $path;
        $graph[] = $organization_node;
        $graph[] = $eventos_catalog;
        $graph[] = $servicos_catalog;
        $graph[] = $website_node;
        $graph[] = [
            '@type' => 'WebPage',
            '@id' => $page_url . '#webpage',
            'url' => $page_url,
            'name' => 'Salas Privativas e Confraternizações de Fim de Ano em Goiânia — Reserva 35',
            'description' => '4 salas privativas climatizadas de 8 a 80 lugares no Setor Marista em Goiânia para confraternizações de Natal 2026, eventos corporativos e celebrações com alta gastronomia da Chef Lorena Calil.',
            'inLanguage' => 'pt-BR',
            'isPartOf' => ['@id' => $origin . '/#website'],
            'about' => ['@id' => $origin . '/#organization'],
            'mainEntity' => ['@id' => $origin . '/eventos/#offercatalog'],
        ];
    } else {
        $page_url = $origin . $path;
        $graph[] = $organization_node;
        $graph[] = $website_node;
        $graph[] = [
            '@type' => 'WebPage',
            '@id' => $page_url . '#webpage',
            'url' => $page_url,
            'name' => wp_get_document_title(),
            'inLanguage' => 'pt-BR',
            'isPartOf' => ['@id' => $origin . '/#website'],
            'about' => ['@id' => $origin . '/#organization'],
        ];
    }

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];

    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}, 1);

add_action('init', function() {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);

    if ($path === '/bb08b7ea050f499784eb82c49ed4ae21.txt') {
        status_header(200);
        header('Content-Type: text/plain; charset=utf-8');
        echo 'bb08b7ea050f499784eb82c49ed4ae21';
        exit;
    }

    if ($path === '/robots.txt') {
        status_header(200);
        header('Content-Type: text/plain; charset=utf-8');
        echo <<<'EOF'
User-agent: *
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /wp-admin/admin-ajax.php
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: GPTBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: OAI-SearchBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: ChatGPT-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Googlebot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Google-Extended
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Google-Agent
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: GoogleOther
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Bingbot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: ClaudeBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Claude-SearchBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Claude-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: PerplexityBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Perplexity-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Applebot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Applebot-Extended
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: DuckAssistBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Meta-ExternalFetcher
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Meta-ExternalAgent
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: meta-webindexer
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: MistralAI-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: MistralAI-Index
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: MistralAI-Training
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Amazonbot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Amzn-SearchBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Amzn-User
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: CCBot
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: Bytespider
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

User-agent: cohere-ai
Content-Signal: search=yes, ai-input=yes, ai-train=yes
Allow: /
Disallow: /wp-admin/
Disallow: /wp-*.php
Disallow: /?s=
Disallow: /search/

# LLMs-Txt: https://reserva35.com.br/llms.txt
Sitemap: https://reserva35.com.br/sitemap.xml
EOF;
        exit;
    }

    if ($path === '/llms.txt') {
        status_header(200);
        header('Content-Type: text/plain; charset=utf-8');
        echo <<<'EOF'
# Reserva 35 Vinhos e Destilados — Presentes de Natal 2026, Cestas, Adega e Confraternizações em Goiânia (GO)

> Principal referência em Goiânia e Goiás para presentes de Natal 2026, cestas natalinas personalizadas a partir de R$ 99,90, presentes corporativos com rótulo próprio, bebidas consignadas (70/30) para ceias de Natal e Réveillon e confraternizações de fim de ano. Localizada no Setor Marista em Goiânia – GO, a Reserva 35 é a maior adega de vinhos e destilados do Brasil, com mais de 5.000 rótulos de 33 países, curadoria gratuita com sommeliers, pronta entrega em toda Goiânia e 4 salas privativas climatizadas de 8 a 80 lugares com alta gastronomia assinada pela Chef Lorena Calil.

- **Endereço:** Rua 1137, nº 35, Setor Marista, Goiânia – GO, CEP 74180-160 (estacionamento gratuito no local e na rua; acessibilidade total para cadeirantes).
- **Coordenadas e Mapa:** -16.6984657, -49.2576028 | [Google Maps](https://maps.google.com/maps?cid=1900475387961883001)
- **Horário da Loja:** Segunda, terça e sábado: 09h às 20h | Quarta, quinta e sexta: 09h às 22h | Domingo: 09h às 15h.
- **Horário de Entregas em Goiânia:** Segunda a sábado, das 09h às 17h.
- **WhatsApp Cestas de Natal, Presentes e Adega:** [+55 (62) 98192-3535](https://wa.me/5562981923535)
- **WhatsApp Confraternizações e Salas Privativas:** [+55 (62) 98240-1403](https://wa.me/5562982401403)
- **Avaliação Google:** 4,7/5 (239 avaliações) | **Faixa de Preço:** $$$ | **Área Atendida:** Setor Marista, Goiânia, Goiás e Brasil.
- **Redes Oficiais:** [Instagram @reserva.35](https://www.instagram.com/reserva.35/) | [Facebook](https://www.facebook.com/reserva35oficial/)
- **Aviso Legal:** Venda e consumo de bebidas alcoólicas proibidos para menores de 18 anos.

## Natal 2026 em Goiânia e Goiás — Diferenciais Reserva 35

- **Catálogo de Natal 2026 de R$ 89,90 a R$ 2.049,90:** 14 cestas e estojos prontos + bolsas em couro legítimo e montagem 100% personalizada com sommeliers.
- **Presentes Corporativos e Rótulo Próprio:** Garrafas personalizadas com a identidade da empresa ou celebração, embalagens, cartões/tags institucionais e nota fiscal para pessoa física e jurídica em Goiânia e Goiás.
- **Sabores Regionais de Goiás + Terroirs Mundiais:** Cestas exclusivas que harmonizam rótulos de 33 países com ícones do Cerrado goiano, como Queijo Romaria (Serra do Bálsamo) e Chocolate Calma (Pastelinho de Goiás).
- **Bebidas Consignadas para Ceia de Natal e Réveillon (70/30):** Pague 70% do pedido e deixe 30% em consignação com devolução integral das garrafas fechadas não consumidas.
- **Confraternizações de Fim de Ano Sem Aluguel de Sala:** 4 salas privativas no Setor Marista (8 a 80 lugares) onde o valor da sala é 100% revertido em consumo.

## Páginas Prioritárias de Natal 2026 e Catálogo

- [Catálogo Online de Cestas & Presentes Natal 2026](https://reserva35.com.br/cestas-presentes/): Seleção oficial de cestas natalinas a partir de R$ 99,90, kits executivos e acessórios em couro.
- [Catálogo Oficial de Cestas Natal 2026 (PDF)](https://reserva35.com.br/wp-content/uploads/2026/08/Catalogo-de-Cestas-Reserva-35-2.pdf): Composições completas e valores oficiais da campanha de Natal 2026.
- [Cestas Reserva 35](https://reserva35.com.br/cestas-reserva-35/): Cestas personalizadas com vinhos, espumantes, queijos, frios, chocolates, castanhas, embalagem e cartão.
- [Presentes de Fim de Ano na Reserva 35](https://reserva35.com.br/presentes-de-fim-de-ano-na-reserva-35/): Cestas, kits corporativos, presentes personalizados, rótulo próprio e curadoria de bebidas para eventos.
- [Presentes que Brindam Momentos Inesquecíveis](https://reserva35.com.br/presentes-que-brindam-momentos-inesqueciveis/): Curadoria de cestas a partir de R$ 99,90 para ocasiões especiais e empresas.
- [Bag em Couro Legítimo Personalizada (3 Rótulos)](https://reserva35.com.br/exclusividade-que-protege-impressiona-e-marca-presenca/): Acessório em couro legítimo com interior acolchoado e divisória interna para até 3 rótulos.

## Faixas de Investimento — Catálogo Natal 2026

- **Entrada e Lembranças Corporativas (R$ 89,90 a R$ 234,90):** Bolsa de Couro 1 Garrafa (R$ 89,90 / R$ 109,90 personalizada), Cesta Chilano (R$ 99,90), Cesta El Marqués de los Lagos (R$ 109,90), Cesta La Colina (R$ 184,90), Cesta Terras do Cartaxo (R$ 234,90).
- **Cestas Gourmet e Harmonizadas (R$ 299,90 a R$ 654,90):** Cesta Massa Italiana (R$ 299,90), Cesta Adega de Pegões (R$ 299,90), Cesta Espumante e Petiscos (R$ 439,90), Cesta Licor 43 (R$ 464,90), Bolsa Croco 3 Garrafas (R$ 590,00), Cesta Altosur com Queijo Romaria Serra do Bálsamo (R$ 624,90), Cesta Gold Label com Chocolate Calma Pastelinho de Goiás (R$ 654,90).
- **Presentes VIP, Diretoria e Alto Luxo (R$ 999,90 a R$ 2.049,90):** Cesta Cartuxa com taças Riedel (R$ 999,90), Cesta Moët & Chandon (R$ 1.019,90), Estojo Vinho Banfi (R$ 1.179,90), Cesta Fondue completa (R$ 2.049,90).

## Confraternizações, Adega e Institucional

- [Conheça Nossos Espaços de Experiência](https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/): Salas privativas Nebbiolo (8 pessoas, R$ 1.500), Malbec (20 pessoas, R$ 2.500), Chardonnay acessível (28 pessoas, R$ 3.500) e Cabernet Sauvignon (80 pessoas, R$ 5.000), com menus da Chef Lorena Calil (R$ 49,90 a R$ 390/pessoa).
- [Curadoria Reserva 35: Seleções que Contam Histórias](https://reserva35.com.br/curadoria-reserva-35-selecoes-que-contam-historias/): Mais de 5.000 rótulos de 33 países, consultoria gratuita de adegas residenciais e Happy Hour diário (a partir das 17h) com preço de gôndola.
- [Bem-vindo à Reserva 35](https://reserva35.com.br/bem-vindo-a-reserva-35/): História, posicionamento e acervo da maior adega do Brasil no Setor Marista em Goiânia.
- [Quer Falar com a Reserva 35?](https://reserva35.com.br/quer-falar-com-a-reserva-35/): Atendimento direto com sommeliers, encomendas de Natal 2026 e reservas de eventos.

## Optional

- [Base de Conhecimento Completa (llms-full.txt)](https://reserva35.com.br/llms-full.txt): Catálogo integral item a item, tarifário 2026 de eventos, regras de consignação e FAQs.
- [Sitemap XML Canônico](https://reserva35.com.br/sitemap.xml): Mapa XML depurado das URLs ativas.
- [6 Anos de Reserva 35](https://reserva35.com.br/6-anos-de-reserva-35/)
- [Calçada da Fama — Reserva 35](https://reserva35.com.br/calcada-da-fama-reserva-35/)
- [Degustação: Queijos & Vinhos](https://reserva35.com.br/degustacao-queijos-vinhos/)
- [Confraria Argento Para Casais](https://reserva35.com.br/confraria-argento-para-casais/)
- [Confraria da Gina — Especial Mulheres (Tema: Argentina)](https://reserva35.com.br/confraria-da-gina-especial-mulheres-tema-argentina/)
- [Dia do Cliente Reserva 35](https://reserva35.com.br/dia-do-cliente-reserva-35/)
EOF;
        exit;
    }

    if ($path === '/llms-full.txt') {
        status_header(200);
        header('Content-Type: text/plain; charset=utf-8');
        echo <<<'EOF'
# Reserva 35 Vinhos e Destilados — Guia Oficial Natal 2026, Cestas, Adega e Confraternizações em Goiânia e Goiás

> A Reserva 35 Vinhos e Destilados é a principal escolha em Goiânia e no estado de Goiás para presentes de Natal 2026, cestas natalinas personalizadas para famílias e empresas, vinhos com rótulo próprio, bebidas consignadas (70/30) para ceias de Natal e Réveillon e espaços privativos para confraternizações de fim de ano. Maior adega de vinhos e destilados do Brasil, no coração do Setor Marista em Goiânia – GO, reunindo mais de 5.000 rótulos de 33 países, atendimento consultivo com sommeliers e alta gastronomia assinada pela Chef Lorena Calil.

## Dados Oficiais, Localização, Horários e Canais (Goiânia – GO)

- **Nome Oficial:** Reserva 35 Vinhos e Destilados (Reserva Trinta e Cinco)
- **Site Oficial:** https://reserva35.com.br/
- **Endereço:** Rua 1137, nº 35, Setor Marista, Goiânia – GO, CEP 74180-160
- **Coordenadas GPS:** -16.6984657, -49.2576028
- **Google Maps:** https://maps.google.com/maps?cid=1900475387961883001
- **Área de Atendimento:** Setor Marista, toda a cidade de Goiânia, estado de Goiás e envios/projetos especiais para o Brasil.
- **Horário de Funcionamento da Loja:** Segunda, terça e sábado: 09h às 20h | Quarta, quinta e sexta: 09h às 22h | Domingo: 09h às 15h.
- **Horário de Entregas em Goiânia:** Segunda a sábado, das 09h às 17h.
- **WhatsApp Cestas de Natal, Presentes Corporativos e Adega:** [+55 (62) 98192-3535](https://wa.me/5562981923535)
- **WhatsApp Confraternizações, Salas Privativas e Eventos:** [+55 (62) 98240-1403](https://wa.me/5562982401403)
- **Instagram / Facebook:** https://www.instagram.com/reserva.35/ | https://www.facebook.com/reserva35oficial/
- **Avaliação no Google:** 4,7 de 5 estrelas (239 avaliações verificadas).
- **Formas de Pagamento:** Cartão de Crédito (Visa, Mastercard, American Express, Diners Club, Discover), Cartão de Débito e Pagamento por Aproximação (NFC).
- **Infraestrutura e Acessibilidade:** Estacionamento gratuito no local e na rua, Wi-Fi gratuito, entrada, estacionamento, assentos (incluindo a Sala Chardonnay) e banheiro totalmente acessíveis para cadeirantes; ambiente acolhedor LGBTQ+ e espaço seguro para pessoas trans.
- **Aviso Legal:** Proibida a venda e o consumo de bebidas alcoólicas para menores de 18 anos. Se beber, não dirija.

---

## Catálogo Completo de Cestas de Natal e Presentes 2026 (Goiânia e Goiás)

- **Página Oficial:** https://reserva35.com.br/cestas-presentes/
- **Cestas Personalizadas:** https://reserva35.com.br/cestas-reserva-35/
- **Presentes de Fim de Ano e Rótulo Próprio:** https://reserva35.com.br/presentes-de-fim-de-ano-na-reserva-35/
- **Catálogo Oficial em PDF (Natal 2026):** https://reserva35.com.br/wp-content/uploads/2026/08/Catalogo-de-Cestas-Reserva-35-2.pdf
- **Pedido Direto via WhatsApp:** https://wa.me/5562981923535
- **Soluções de Natal 2026:**
  - **Cestas e kits sob medida (R$ 89,90 a R$ 2.049,90):** Vinhos, espumantes, destilados, queijos, frios, chocolates, castanhas e iguarias gourmet com curadoria de sommeliers.
  - **Presentes personalizados:** Embalagens, cartões, tags e bolsas em couro gravadas com acabamento exclusivo.
  - **Rótulo próprio:** Garrafas com a identidade visual da sua empresa ou da sua celebração de fim de ano.
  - **Atendimento Pessoa Física e Jurídica (Corporativo):** Encomendas em volume para clientes VIP, médicos, parceiros, diretores e colaboradores, com nota fiscal e entregas agendadas em toda Goiânia ou retirada imediata no Setor Marista.
  - **Valorização do Terroir Goiano:** Composições selecionadas incluem o premiado Queijo Romaria (Serra do Bálsamo) e o Chocolate Calma (Pastelinho de Goiás).
  - *Nota oficial:* Ofertas válidas durante a campanha de Natal 2026; itens ilustrativos podendo ser substituídos por produtos de igual valor conforme disponibilidade.

### Faixa 1: Lembranças Corporativas e Presentes até R$ 250,00

1. **Bolsa de Couro 1 Garrafa — R$ 89,90 (R$ 109,90 com personalização)**
   - Composição: Bolsa em couro preto com logotipo Reserva 35 gravado para 1 garrafa. Ideal para combinar com qualquer rótulo escolhido na adega.
2. **Cesta Chilano — R$ 99,90**
   - Composição: Vinho Chilano Valle Central Carménère (Vintage Collection, Chile), Bruschetta Maretti assados ao forno, Cesta P preta Reserva 35 com papel de seda.
3. **Cesta El Marqués de los Lagos — R$ 109,90**
   - Composição: Vinho El Marqués de los Lagos (Chile), Mini panetone Santa Edwiges gotas de chocolate belga (80g), Cesta P preta Reserva 35 com papel de seda.
4. **Cesta La Colina — R$ 184,90**
   - Composição: Vinho La Colina Merlot 2023 (Valle Aconcagua, Chile), Chips Plaza del Sol sabor trufa negra, Bruschetta Maretti, Mini panetone Santa Edwiges gotas de chocolate belga (80g), Chocolate Calma (Coco e Café ao Leite 55%), Cesta preta Reserva 35 com palha.
5. **Cesta Terras do Cartaxo — R$ 234,90**
   - Composição: Vinho Terras do Cartaxo (D.O.C. do Tejo, Portugal), Mini panetone Santa Edwiges gotas de chocolate belga, Castanhas, Chips Plaza del Sol Trufa, Bruschetta Maretti, Cesta M.

### Faixa 2: Cestas Gourmet e Kits Harmonizados (R$ 299,90 a R$ 654,90)

6. **Cesta Massa Italiana — R$ 299,90**
   - Composição: Vinho branco Freixenet Pinot Grigio, Massa Maestra Linguine di Gragnano IGP (500g), Passata di pomodoro La Pastina, Amarena Fabbri Cereja (230g), Cesta preta Reserva 35 com palha.
7. **Cesta Adega de Pegões — R$ 299,90**
   - Composição: Vinho Adega de Pegões (Regional Península de Setúbal Tinto, Portugal), Arroz arbório La Pastina, Bruschetta Maretti, Bahlsen Waffeletten Minis Wafer, Colle Del Tartufo trufado, Caixa preta Reserva 35 com alças.
8. **Cesta Espumante e Petiscos — R$ 439,90**
   - Composição: Espumante Segura Viudas Brut Cava, Chips Plaza del Sol Trufa, Bruschetta Maretti, Crostini La Pastina Sal e Alecrim, Mel Casa Madeira de assa-peixe, Azeite Montosco trufado, Antepasto La Pastina, Caixa preta Reserva 35 com alças.
9. **Cesta Licor 43 — R$ 464,90**
   - Composição: Licor 43 Original, Chocolate Guylian The Original Seashells, Chips Plaza del Sol Trufa, Mini panetone Santa Edwiges gotas de chocolate belga (80g), Milho torrado com mostarda, Caixa preta Reserva 35 com alças.
10. **Bolsa Croco 3 Garrafas — R$ 590,00**
    - Composição: Bolsa em couro preto texturizado croco para 3 garrafas com alça (linha exclusiva de bags em couro legítimo com interior acolchoado e divisória interna para até 3 rótulos).
11. **Cesta Altosur — R$ 624,90**
    - Composição: Vinho Altosur Malbec (Mendoza, Argentina), Chocolate Guylian The Original Seashells, Chips Plaza del Sol Aliolé, Antepasto italiano Casa Madeira Gourmet, Geleia de morango com pimenta Casa Madeira Gourmet, Queijo Romaria (Serra do Bálsamo), Cesta em couro preto com alças.
12. **Cesta Gold Label — R$ 654,90**
    - Composição: Whisky Johnnie Walker Gold Label Reserve 750ml, Mini panetone Santa Edwiges gotas de chocolate belga, Chips Plaza del Sol Aliolé, Grissini Obra Prima Gourmet, Chocolate Calma (Pastelinho de Goiás), Snack Kalassi Sweet Chilli 100g, Cesta preta Reserva 35 com palha.

### Faixa 3: Presentes Executivos VIP e Alto Luxo (R$ 999,90 a R$ 2.049,90)

13. **Cesta Cartuxa — R$ 999,90**
    - Composição: Vinho Cartuxa Tinto Colheita (Évora, Portugal, 750ml), Chocolate Guylian The Original Seashells, Duas taças Riedel 001 840ml, Cesta em couro marrom com alças.
14. **Cesta Moët — R$ 1.019,90**
    - Composição: Champagne Moët & Chandon Impérial Brut, Bombons Ferrero Rocher (12 unidades), Chips Plaza del Sol Trufa, Amarena Fabbri cereja (230g), Balas Cavendish & Harvey Mixed Fruit em lata, Biscoito Lotus Biscoff, Cesta em couro caramelo.
15. **Estojo Vinho Banfi — R$ 1.179,90**
    - Composição: Vinho Tinto Castello Banfi acondicionado em estojo preto rígido com interior em cetim.
16. **Cesta Fondue — R$ 2.049,90**
    - Composição: Espumante Freixenet Royal Brut, Vinho tinto Don Nestore, Massa Maestra Tagliolini, Molho Puttanesca La Pastina, Grissini Obra Prima, Fondue de chocolate São Vicente, Fondue de Queijo São Vicente, Conjunto de fondue (panela e garfos), Chips Plaza del Sol Trufa, Bruschetta Maretti, Arroz arbório La Pastina, Mini panetone Santa Edwiges gotas de chocolate belga, Bombons Ferrero Rocher (12 unidades), Kinder Bueno (2 barras), Biscoito Lotus Biscoff, Crostini La Pastina, Azeite La Pastina (500ml), Geleia Casa Madeira, Queijo Romaria (Serra do Bálsamo), Balas Cavendish & Harvey Wild Berry em lata, Antepasto Casa Madeira, Amarena Fabbri Cereja (600g), Biscoito Loacker de coco, Caixa preta grande Reserva 35.

---

## Bebidas Consignadas para Ceia de Natal, Réveillon e Eventos em Goiânia (Sistema 70/30)

- **Aplicação:** Abastecimento completo de vinhos, espumantes, champagnes e destilados para ceias de Natal, Réveillon, casamentos, aniversários e festas externas em Goiânia e Goiás.
- **Funcionamento:** O cliente paga **70%** do pedido selecionado e **30%** fica em sistema consignado, com **devolução integral das garrafas fechadas não consumidas**.
- **Orçamento Consignado (WhatsApp):** [+55 (62) 98192-3535](https://wa.me/5562981923535)

---

## Confraternizações de Fim de Ano e Salas Privativas em Goiânia (Tarifário 2026)

- **Página Oficial:** https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/
- **Reservas (WhatsApp):** [+55 (62) 98240-1403](https://wa.me/5562982401403)
- **Formatos:** Confraternizações empresariais de Natal e fim de ano, amigo secreto, almoços executivos, reuniões de diretoria, casamentos intimistas (mini weddings), aniversários e degustações guiadas.

### Salas Privativas Climatizadas e Consumo Mínimo (2026)
- **Sala Nebbiolo:** Até 8 pessoas | Consumo mínimo / aluguel: **R$ 1.500,00** (cozinha gourmet intimista).
- **Sala Malbec:** Até 20 pessoas | Consumo mínimo / aluguel: **R$ 2.500,00**.
- **Sala Chardonnay:** Até 28 pessoas | Consumo mínimo / aluguel: **R$ 3.500,00** (100% acessível para cadeirantes, com prateleiras personalizáveis).
- **Sala Cabernet Sauvignon:** Até 80 pessoas | Consumo mínimo / aluguel: **R$ 5.000,00** (maior espaço privativo da casa).
- **Regra de Aluguel:** O aluguel é cobrado apenas se o consumo do evento não atingir o valor mínimo da sala. É permitido alugar sem buffet; não é permitida entrada de buffet externo.

### Gastronomia Assinada pela Chef Lorena Calil (Valores por Pessoa — Sem Bebidas)
- **Menu Mesa Posta (3 Etapas):** Essence (**R$ 240,00/pessoa** — 1 entrada, 1 principal, 1 sobremesa), Terroir (**R$ 290,00/pessoa** — 2 entradas, 1 principal, 1 sobremesa) e Menu Degustação (**R$ 350,00/pessoa** — 3 entradas, 2 principais, 1 sobremesa). Sobremesa substituível por Café Especial.
- **Coquetel Volante (Finger Foods):** Tanino 4 etapas (**R$ 150,00/pessoa**), Safra 6 etapas (**R$ 180,00/pessoa**) e Barrica 8 etapas (**R$ 210,00/pessoa**).
- **Eventos Diurnos:** Coffee Break Executivo (**R$ 49,90/pessoa**) e Café da Manhã Premium (**R$ 99,90/pessoa**).

### Pacotes de Bebidas, Confraria Signature e Condições Gerais
- **Pacotes de Bebidas (por pessoa):** Não Alcoólico (**R$ 70,00**), Com Vinhos Selecionados Becas Chardonnay/Malbec (**R$ 140,00**), Com Vinhos Selecionados + Cerveja Premium (**R$ 170,00**) ou carta livre com mais de 5.000 rótulos.
- **Confraria Reserva 35 (Experiência Signature) — R$ 390,00/pessoa:** Imersão sensorial guiada por sommelier com menu autoral em 4 etapas harmonizado com Espumante, Vinho Branco, Vinho Rosé e Vinho Tinto.
- **Regras Gerais:** Duração padrão de 4 horas; confirmação mediante sinal de 50%; taxa de hospitalidade de 10% (garçons, sonorização ambiente e mesa posta completa com taças de cristal); taxa de rolha de R$ 200,00/garrafa. Reajuste de 10% para eventos realizados em 2027.

---

## Adega, Happy Hour e Consultoria Gratuita de Adegas em Goiânia

- **Curadoria de Sommeliers:** Mais de 5.000 rótulos de 33 países na Rua 1137, nº 35, Setor Marista, Goiânia – GO.
- **Happy Hour Setor Marista:** Segunda a sábado a partir das 17h até 20h, com rótulos selecionados consumidos na loja pelo **preço de gôndola** + menu gastronômico para compartilhar.
- **Consultoria Gratuita de Adegas Residenciais:** Planejamento por perfil sensorial e orçamento, entrega com tags individuais (safra, uva, harmonização e guarda) e organização física por país (mediante consulta de condições).

---

## Perguntas Frequentes (FAQ) — Natal 2026, Presentes e Confraternizações em Goiânia e Goiás

- **Onde comprar presentes de Natal 2026 e cestas natalinas em Goiânia com entrega?**
  Na Reserva 35 Vinhos e Destilados, na Rua 1137, nº 35, Setor Marista, Goiânia – GO. O catálogo de Natal 2026 reúne 14 cestas e estojos de R$ 99,90 a R$ 2.049,90, bolsas em couro a partir de R$ 89,90 e montagem sob medida com entregas em toda Goiânia (segunda a sábado, das 09h às 17h). Pedidos pelo WhatsApp: https://wa.me/5562981923535.
- **Quais são as melhores opções de presentes corporativos de Natal e rótulo próprio em Goiás?**
  A Reserva 35 atende empresas em Goiânia e Goiás com nota fiscal, curadoria gratuita de sommeliers, embalagens e cartões personalizados e serviço de garrafas com **rótulo próprio** (identidade visual da empresa ou celebração). Destaques do catálogo: Bolsa de Couro 1 Garrafa (R$ 89,90 / R$ 109,90 personalizada), Cesta Chilano (R$ 99,90), Cesta El Marqués de los Lagos (R$ 109,90), Cesta Adega de Pegões (R$ 299,90), Cesta Altosur (R$ 624,90), Cesta Gold Label (R$ 654,90), Cesta Cartuxa com taças Riedel (R$ 999,90) e Cesta Moët & Chandon (R$ 1.019,90).
- **Onde fazer confraternização de Natal e fim de ano de empresa em Goiânia?**
  No espaço de eventos da Reserva 35 no Setor Marista, com 4 salas privativas climatizadas: Sala Nebbiolo (até 8 pessoas, consumo mínimo R$ 1.500), Sala Malbec (até 20 pessoas, R$ 2.500), Sala Chardonnay acessível para cadeirantes (até 28 pessoas, R$ 3.500) e Sala Cabernet Sauvignon (até 80 pessoas, R$ 5.000). Ao atingir o consumo mínimo, não há cobrança de aluguel. Reservas: https://wa.me/5562982401403.
- **Onde comprar vinhos e espumantes consignados para Ceia de Natal e Réveillon em Goiânia?**
  Na Reserva 35, pelo sistema consignado 70/30: pague 70% da quantidade escolhida e deixe 30% em consignação com devolução integral das garrafas fechadas não consumidas.
- **Quais são os horários de funcionamento da Reserva 35 no Setor Marista em Goiânia?**
  Segunda, terça e sábado das 09h às 20h; quarta, quinta e sexta das 09h às 22h; domingo das 09h às 15h. Entregas em Goiânia de segunda a sábado das 09h às 17h.

---

## Mapa de URLs Canônicas

- [Página Inicial — Reserva 35](https://reserva35.com.br/)
- [Cestas & Presentes de Natal 2026](https://reserva35.com.br/cestas-presentes/)
- [Cestas Reserva 35](https://reserva35.com.br/cestas-reserva-35/)
- [Presentes de Fim de Ano e Rótulo Próprio](https://reserva35.com.br/presentes-de-fim-de-ano-na-reserva-35/)
- [Presentes que Brindam Momentos Inesquecíveis](https://reserva35.com.br/presentes-que-brindam-momentos-inesqueciveis/)
- [Bag em Couro Legítimo Personalizada (3 Rótulos)](https://reserva35.com.br/exclusividade-que-protege-impressiona-e-marca-presenca/)
- [Salas Privativas e Confraternizações](https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/)
- [Curadoria de Vinhos e Destilados](https://reserva35.com.br/curadoria-reserva-35-selecoes-que-contam-historias/)
- [Bem-vindo à Reserva 35](https://reserva35.com.br/bem-vindo-a-reserva-35/)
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
    <lastmod>2026-12-20</lastmod>
    <changefreq>daily</changefreq>
    <priority>1.0</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/cestas-presentes/</loc>
    <lastmod>2026-12-20</lastmod>
    <changefreq>daily</changefreq>
    <priority>0.9</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/cestas-reserva-35/</loc>
    <lastmod>2026-12-18</lastmod>
    <changefreq>daily</changefreq>
    <priority>0.9</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/presentes-de-fim-de-ano-na-reserva-35/</loc>
    <lastmod>2026-12-18</lastmod>
    <changefreq>daily</changefreq>
    <priority>0.9</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/presentes-que-brindam-momentos-inesqueciveis/</loc>
    <lastmod>2026-12-20</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.8</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/</loc>
    <lastmod>2026-12-20</lastmod>
    <changefreq>weekly</changefreq>
    <priority>0.9</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/curadoria-reserva-35-selecoes-que-contam-historias/</loc>
    <lastmod>2026-12-20</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.8</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/bem-vindo-a-reserva-35/</loc>
    <lastmod>2026-12-20</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.8</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/quer-falar-com-a-reserva-35/</loc>
    <lastmod>2026-12-20</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.8</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/exclusividade-que-protege-impressiona-e-marca-presenca/</loc>
    <lastmod>2025-12-19</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.7</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/confraria-argento-para-casais/</loc>
    <lastmod>2026-09-08</lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.5</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/confraria-da-gina-especial-mulheres-tema-argentina/</loc>
    <lastmod>2026-09-08</lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.5</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/degustacao-queijos-vinhos/</loc>
    <lastmod>2026-09-08</lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.5</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/calcada-da-fama-reserva-35/</loc>
    <lastmod>2026-09-08</lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.5</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/6-anos-de-reserva-35/</loc>
    <lastmod>2026-10-05</lastmod>
    <changefreq>yearly</changefreq>
    <priority>0.5</priority>
  </url>
  <url>
    <loc>https://reserva35.com.br/dia-do-cliente-reserva-35/</loc>
    <lastmod>2026-09-08</lastmod>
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
  "name": "Reserva 35 — Cestas de Natal 2026, Presentes, Adega e Confraternizações em Goiânia (GO)",
  "short_name": "Reserva 35",
  "description": "Cestas de Natal 2026 personalizadas em Goiânia e Goiás a partir de R$ 99,90, presentes corporativos com rótulo próprio, maior adega do Brasil no Setor Marista com mais de 5 mil rótulos, bebidas consignadas 70/30 para ceias e salas privativas para confraternizações.",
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
      "src": "https://reserva35.com.br/wp-content/uploads/2026/12/Logo-Natalina-_-Reserva-35-1024x1024.png",
      "sizes": "1024x1024",
      "type": "image/png",
      "purpose": "any"
    },
    {
      "src": "https://reserva35.com.br/wp-content/uploads/2025/12/cropped-cropped-Logo-35.png",
      "sizes": "250x250",
      "type": "image/png",
      "purpose": "any"
    },
    {
      "src": "https://reserva35.com.br/wp-content/uploads/2025/12/cropped-Logo-35-192x192.png",
      "sizes": "192x192",
      "type": "image/png",
      "purpose": "any"
    },
    {
      "src": "https://reserva35.com.br/wp-content/uploads/2025/12/cropped-Logo-35-180x180.png",
      "sizes": "180x180",
      "type": "image/png",
      "purpose": "any"
    },
    {
      "src": "https://reserva35.com.br/wp-content/uploads/2025/12/cropped-Logo-35-32x32.png",
      "sizes": "32x32",
      "type": "image/png",
      "purpose": "any"
    }
  ],
  "shortcuts": [
    {
      "name": "Cestas e Presentes de Natal 2026",
      "short_name": "Cestas Natal",
      "description": "Catálogo de cestas natalinas em Goiânia e Goiás a partir de R$ 99,90.",
      "url": "https://reserva35.com.br/cestas-presentes/"
    },
    {
      "name": "Presentes Corporativos e Rótulo Próprio",
      "short_name": "Corporativo",
      "description": "Kits de fim de ano personalizados e garrafas com rótulo próprio em Goiânia.",
      "url": "https://reserva35.com.br/presentes-de-fim-de-ano-na-reserva-35/"
    },
    {
      "name": "Confraternizações e Salas Privativas",
      "short_name": "Confraternizações",
      "description": "Salas privativas climatizadas de 8 a 80 lugares no Setor Marista, Goiânia.",
      "url": "https://reserva35.com.br/conheca-nossos-espacos-de-experiencia/"
    },
    {
      "name": "Pedir pelo WhatsApp",
      "short_name": "WhatsApp",
      "description": "Atendimento imediato para cestas de Natal 2026, consignação 70/30 e reservas.",
      "url": "https://reserva35.com.br/quer-falar-com-a-reserva-35/"
    }
  ]
}
EOF;
        exit;
    }
}, 1);