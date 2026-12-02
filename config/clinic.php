<?php

return [

    'whatsapp' => env('CLINIC_WHATSAPP', '5531988480396'),

    'cro' => env('CLINIC_CRO', 'MG-069427'),

    'instagram' => env('CLINIC_INSTAGRAM', 'draemily.beatriz'),

    'city' => env('CLINIC_CITY', 'Belo Horizonte'),

    'state' => env('CLINIC_STATE', 'MG'),

    'address_street' => env('CLINIC_ADDRESS_STREET', 'R. Conselheiro Galvão, 64'),

    'address_neighborhood' => env('CLINIC_ADDRESS_NEIGHBORHOOD', 'Santa Rosa'),

    'address_zip' => env('CLINIC_ADDRESS_ZIP', '31255-750'),

    // Bairros atendidos. Fonte única: alimenta o areaServed do schema e o texto
    // visível no rodapé, para que a marcação não afirme nada que a página não diga.
    'areas_served' => ['Santa Rosa', 'Pampulha', 'Venda Nova', 'Caiçara'],

    'latitude' => env('CLINIC_LATITUDE', '-19.8611003'),

    'longitude' => env('CLINIC_LONGITUDE', '-43.9496221'),

    'domain' => env('CLINIC_DOMAIN', 'dra-emily-beatriz.com.br'),

    // Data da última revisão do conteúdo da home. Usada como <lastmod> no
    // sitemap. Atualize ao alterar textos da página inicial.
    'content_updated' => env('CLINIC_CONTENT_UPDATED', '2026-11-02'),

    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION', ''),

    'google_business_url' => env('GOOGLE_BUSINESS_URL', 'https://maps.app.goo.gl/q4FE8CcJ1L3J9Bc77'),

    'ga4_id' => env('GOOGLE_ANALYTICS_ID', 'G-FHD94M3R1T'),

    // Segunda propriedade GA4, configurada pelo mesmo gtag.js. Deixe vazio
    // quando decidir qual das duas propriedades manter.
    'ga4_secondary_id' => env('GOOGLE_ANALYTICS_SECONDARY_ID', 'G-DL0MBWHMSM'),

    'gtm_id' => env('GOOGLE_TAG_MANAGER_ID', 'GTM-W8RW6RXD'),

    // Anos de experiência. Usado no selo da home e no texto da seção "Quem é a
    // Dra. Emily", para que os dois não divirjam.
    'years_experience' => env('CLINIC_YEARS_EXPERIENCE', 5),

    // Aviso exibido nas páginas de procedimento e na home. Conteúdo de saúde
    // precisa deixar claro que o resultado varia e que a avaliação é individual.
    // Pop-up de campanha exibido na home na primeira visita. Some sozinho
    // depois de 'ends' (fuso de São Paulo). Para uma nova campanha, troque a
    // arte em public/promo/, a chave 'key' (que faz o pop-up voltar a aparecer
    // para quem já fechou) e a data. Deixe 'ends' vazio para desligar.
    'promo' => [
        'key' => 'hipro-2026-12-15',
        'ends' => env('CLINIC_PROMO_ENDS', '2026-12-15'),
        'image' => 'promo/hipro-15-12.jpg',
        'width' => 1280,
        'height' => 1600,
        'alt' => 'HIPRO, ultrassom microfocado para flacidez facial, só em 15/12. Full face por R$ 1.245 e área isolada por R$ 899. Fale com a Dra. Emily pelo WhatsApp (31) 98848-0396. Indicação após avaliação.',
        'whatsapp_message' => 'Olá! Vi no site a condição do HIPRO para 15/12 e quero saber mais.',
    ],

    'medical_disclaimer' => 'As informações desta página são de caráter informativo e não substituem uma consulta. Os resultados variam de acordo com as características de cada paciente, e todo tratamento é definido em avaliação individual com a Dra. Emily Beatriz.',

];
