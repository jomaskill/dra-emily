{{-- ======================================================
     NATAL E ANO NOVO
     Cartão de fim de ano da Dra. Emily. O período fica em config/clinic.php,
     chave "christmas"; quem inclui este arquivo decide se ele está no ar.
====================================================== --}}
<section id="natal" aria-labelledby="natal-titulo" class="bg-linen px-3 lg:px-6 pt-3 lg:pt-6 scroll-mt-18">
    <div class="relative overflow-hidden rounded-[1.75rem] lg:rounded-[2.5rem] bg-pine text-linen">
        <div class="max-w-7xl mx-auto px-5 lg:px-8 pt-16 pb-10 lg:py-16 grid grid-cols-1 lg:grid-cols-[1.25fr_1fr] gap-10 lg:gap-16 items-center">
            <div>
                <h2 id="natal-titulo" class="font-display text-[clamp(3rem,6.6vw,6rem)] leading-[1.02]">
                    Feliz <em class="text-ochre">Natal</em><br>e Ano Novo
                </h2>
                <p class="mt-8 text-lg leading-relaxed text-linen/85 max-w-[42ch]">
                    Que neste Natal e em todo o ano novo você se olhe com o mesmo carinho com que cuida de todo mundo. Obrigada por me confiar o seu rosto e a sua história. Em 2027, quero continuar cuidando de você.
                </p>
                <p class="mt-6 font-display italic text-2xl">Dra. Emily Beatriz</p>
                <a href="{{ \App\Support\WhatsApp::url('Olá, Dra. Emily! Vi a mensagem de fim de ano no site e quero agendar uma avaliação para começar 2027 me cuidando.') }}"
                   target="_blank" rel="noopener noreferrer" class="btn btn-light mt-10">
                    <x-whatsapp-icon />
                    Começar 2027 me cuidando
                </a>
            </div>
            <x-christmas.tree class="w-full max-w-[19rem] lg:max-w-[26rem] h-auto mx-auto" />
        </div>
    </div>
</section>
