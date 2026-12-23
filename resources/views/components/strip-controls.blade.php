@props([
    'for',
    'label',
])

{{--
    Setas que avançam uma faixa de cards (.strip). Recebem em "for" o id da
    faixa e somem quando todos os cards já cabem na tela.
--}}
<div data-strip-controls="{{ $for }}" role="group" aria-label="{{ $label }}" {{ $attributes->class('flex gap-2') }}>
    @foreach (['-1' => ['Anterior', 'M15 5l-7 7 7 7'], '1' => ['Próximo', 'M9 5l7 7-7 7']] as $direction => [$name, $path])
        <button type="button" data-direction="{{ $direction }}" aria-label="{{ $name }}"
                class="grid place-items-center size-12 rounded-full border border-current/30 hover:border-current transition-[border-color,opacity] cursor-pointer disabled:opacity-30 disabled:cursor-default">
            <svg class="size-5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"/></svg>
        </button>
    @endforeach
</div>

@once
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-strip-controls]').forEach(function (controls) {
                var strip = document.getElementById(controls.dataset.stripControls);
                var buttons = controls.querySelectorAll('button');

                function update() {
                    var end = strip.scrollWidth - strip.clientWidth;
                    controls.style.visibility = end > 4 ? '' : 'hidden';
                    buttons[0].disabled = strip.scrollLeft < 4;
                    buttons[1].disabled = strip.scrollLeft > end - 4;
                }

                buttons.forEach(function (button) {
                    button.addEventListener('click', function () {
                        var card = strip.firstElementChild.getBoundingClientRect().width + parseFloat(getComputedStyle(strip).columnGap);
                        var step = Math.max(1, Math.floor(strip.clientWidth / card)) * card;
                        var calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
                        strip.scrollBy({ left: step * button.dataset.direction, behavior: calm ? 'auto' : 'smooth' });
                    });
                });
                strip.addEventListener('scroll', update, { passive: true });
                window.addEventListener('resize', update);
                update();
            });
        });
    </script>
@endonce
