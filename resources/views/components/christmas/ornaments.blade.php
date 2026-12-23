{{--
    Enfeites pendurados no topo da foto da home, presos por fios mostarda.
    Decorativos: não recebem clique nem são lidos por leitores de tela.
--}}
<svg viewBox="0 0 220 230" fill="none" aria-hidden="true" focusable="false"
     {{ $attributes->class('pointer-events-none') }}>
    <g class="christmas-sway">
        <path d="M46 0V92" stroke="var(--color-ochre)" stroke-width="1.4"/>
        <path d="M40 92h12v8H40z" fill="var(--color-ochre)"/>
        <circle cx="46" cy="124" r="25" fill="var(--color-clay)"/>
        <path d="M22 118C34 128 58 128 70 118M22.5 131C36 141 56 141 69.5 131" stroke="var(--color-ochre)" stroke-width="1.4"/>
        <path d="M31 113a17 17 0 0 1 9-7" stroke="var(--color-linen)" stroke-opacity=".6" stroke-width="2" stroke-linecap="round"/>
    </g>
    <g class="christmas-sway [animation-delay:-2.2s]">
        <path d="M112 0V98" stroke="var(--color-ochre)" stroke-width="1.4"/>
        <path fill="var(--color-ochre)" transform="translate(0 -52)" d="M112 146C114 172 119 178 145 182C119 186 114 192 112 218C110 192 105 186 79 182C105 178 110 172 112 146Z"/>
    </g>
    <g class="christmas-sway [animation-delay:-3.8s]">
        <path d="M174 0V52" stroke="var(--color-ochre)" stroke-width="1.4"/>
        <path d="M169 52h10v7h-10z" fill="var(--color-ochre)"/>
        <circle cx="174" cy="78" r="19" fill="var(--color-pine)"/>
        <path d="M156 72C164 80 184 80 192 72" stroke="var(--color-ochre)" stroke-width="1.4"/>
        <path d="M163 69a13 13 0 0 1 7-5" stroke="var(--color-linen)" stroke-opacity=".6" stroke-width="2" stroke-linecap="round"/>
    </g>
</svg>
