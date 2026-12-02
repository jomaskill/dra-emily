{{--
    Pop-up de campanha da home (config/clinic.php, chave "promo").
    Abre uma vez por navegador, na primeira visita, e some sozinho depois da
    data de fim. Fechar pelo X, pela tecla Esc ou clicando fora grava a chave
    da campanha no localStorage. A arte inteira é o link para o WhatsApp.
--}}
@php
    $promo = config('clinic.promo');
    $promoActive = filled($promo['ends'] ?? null)
        && now('America/Sao_Paulo')->startOfDay()->lte(\Illuminate\Support\Carbon::parse($promo['ends'], 'America/Sao_Paulo'));
@endphp

@if ($promoActive)
    <dialog id="promo-popup"
            data-promo-key="{{ $promo['key'] }}"
            aria-label="Condição especial"
            class="m-auto p-0 bg-transparent max-w-[min(92vw,30rem)] w-full max-h-[92dvh] overflow-visible backdrop:bg-ink/70 backdrop:backdrop-blur-[2px]">
        <div class="relative">
            <a href="{{ \App\Support\WhatsApp::url($promo['whatsapp_message']) }}"
               target="_blank" rel="noopener noreferrer"
               class="block rounded-2xl overflow-hidden shadow-2xl"
               data-promo-cta>
                <x-picture :src="$promo['image']"
                           :alt="$promo['alt']"
                           :width="$promo['width']"
                           :height="$promo['height']"
                           sizes="(min-width: 32rem) 480px, 92vw"
                           wrapper-class="block w-full"
                           class="block w-full h-auto max-h-[88dvh] object-contain" />
            </a>
            <form method="dialog">
                <button type="submit"
                        aria-label="Fechar"
                        class="absolute -top-3 -right-3 grid place-items-center size-10 rounded-full bg-linen text-ink shadow-lg hover:bg-sand transition-colors cursor-pointer">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </form>
        </div>
    </dialog>

    <script>
        (function () {
            var dialog = document.getElementById('promo-popup');
            var key = 'promoSeen:' + dialog.dataset.promoKey;

            try {
                if (localStorage.getItem(key)) { return; }
            } catch (e) {}

            function remember() {
                try { localStorage.setItem(key, '1'); } catch (e) {}
            }

            dialog.addEventListener('close', remember);
            dialog.querySelector('[data-promo-cta]').addEventListener('click', remember);
            dialog.addEventListener('click', function (event) {
                if (event.target === dialog) { dialog.close(); }
            });

            function open() {
                if (typeof dialog.showModal === 'function' && !dialog.open) {
                    dialog.showModal();
                }
            }

            {{-- A arte é lazy para não disputar banda com a foto do topo; só
                 depois do load ela é pedida, e o pop-up abre já com a arte pronta. --}}
            window.addEventListener('load', function () {
                setTimeout(function () {
                    var image = dialog.querySelector('img');
                    image.loading = 'eager';
                    image.decode().then(open, open);
                }, 1200);
            });
        })();
    </script>
@endif
