@php
    $navBase = $navBase ?? '';
    $navLinks = [
        'Resultados' => $navBase.'#antes-depois',
        'Nossa história' => $navBase.'#sobre',
        'Procedimentos' => $navBase.'#procedimentos',
        'Dúvidas' => $navBase.'#faq',
        'Artigos' => route('articles.index'),
        'Contato' => $navBase.'#contato',
    ];
@endphp

{{-- ======================================================
     NAV
====================================================== --}}
<nav class="fixed top-0 inset-x-0 z-50 bg-linen/90 backdrop-blur-md border-b rule">
    <div class="max-w-7xl mx-auto px-5 lg:px-8 h-18 flex items-center justify-between gap-3 lg:gap-8">

        {{-- Logo --}}
        <a href="{{ $navBase ?: '/' }}" class="flex items-center gap-3 shrink-0" aria-label="Dra. Emily Beatriz, página inicial">
            <x-monogram class="h-9 w-auto" />
            <span class="font-display text-lg text-ink leading-none hidden sm:inline">Dra. Emily Beatriz</span>
        </a>

        {{-- Desktop Nav Links --}}
        <div class="hidden lg:flex items-center gap-5 xl:gap-8 text-[0.95rem] whitespace-nowrap">
            @foreach ($navLinks as $navLabel => $navUrl)
                <a href="{{ $navUrl }}" class="text-ink-soft hover:text-clay transition-colors duration-200">{{ $navLabel }}</a>
            @endforeach
        </div>

        {{-- WhatsApp CTA --}}
        <a href="{{ $waNav }}"
           target="_blank" rel="noopener noreferrer"
           class="btn !py-2.5 !px-4 !text-sm shrink-0 ml-auto lg:ml-0">
            <x-whatsapp-icon class="w-4 h-4" />
            <span class="hidden sm:inline">Agendar consulta</span>
            <span class="sm:hidden">WhatsApp</span>
        </a>

        {{-- Menu do celular --}}
        <div id="menu-celular" class="lg:hidden">
            <button type="button" aria-label="Menu" aria-expanded="false" aria-controls="menu-celular-links"
                    class="group grid place-items-center size-11 -mr-2 rounded-full cursor-pointer text-ink">
                <svg class="size-6" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true">
                    <path class="group-aria-expanded:hidden" d="M4 8.5h16M4 15.5h16"/>
                    <path class="hidden group-aria-expanded:block" d="M6 6l12 12M18 6L6 18"/>
                </svg>
            </button>
            <div id="menu-celular-links" hidden class="absolute inset-x-0 top-full bg-linen border-b rule px-5 pt-2 pb-6 max-h-[calc(100dvh-4.5rem)] overflow-y-auto">
                @foreach ($navLinks as $navLabel => $navUrl)
                    <a href="{{ $navUrl }}" class="block py-4 border-b rule last:border-b-0 font-display text-2xl text-ink">{{ $navLabel }}</a>
                @endforeach
            </div>
        </div>
    </div>
</nav>

<script>
    (function () {
        var menu = document.getElementById('menu-celular');
        var button = menu.querySelector('button');
        var links = document.getElementById('menu-celular-links');

        function toggle(open) {
            links.hidden = !open;
            button.setAttribute('aria-expanded', open);
        }

        button.addEventListener('click', function () { toggle(links.hidden); });
        links.addEventListener('click', function (event) {
            if (event.target.closest('a')) { toggle(false); }
        });
        document.addEventListener('click', function (event) {
            if (!menu.contains(event.target)) { toggle(false); }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !links.hidden) {
                toggle(false);
                button.focus();
            }
        });
    })();
</script>
