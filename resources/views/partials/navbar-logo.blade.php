<div class="flex items-center gap-3">
    {{-- Logo SENA imagen --}}
    <img src="{{ asset('images/sena-logo-transparente.png') }}" alt="SENA" class="h-10 w-auto object-contain" style="mix-blend-mode:multiply">

    {{-- Divisor --}}
    <div class="w-px h-10 bg-gray-300"></div>

    {{-- Logo APE --}}
    <div class="flex flex-col leading-tight">
        <div class="flex items-center gap-1.5 mb-0.5">
            <svg width="34" height="16" viewBox="0 0 36 18" xmlns="http://www.w3.org/2000/svg">
                <circle cx="8"  cy="5" r="3.5" fill="#f5a623"/>
                <circle cx="18" cy="5" r="3.5" fill="#2563eb"/>
                <circle cx="28" cy="5" r="3.5" fill="#dc2626"/>
                <path d="M2 17 Q8 11 14 17"  stroke="#f5a623" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                <path d="M12 17 Q18 11 24 17" stroke="#2563eb" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                <path d="M22 17 Q28 11 34 17" stroke="#dc2626" stroke-width="2.5" fill="none" stroke-linecap="round"/>
            </svg>
            <span style="font-size:1rem;font-weight:900;line-height:1">
                <span style="color:#f5a623">a</span><span style="color:#2563eb">p</span><span style="color:#dc2626">e</span>
            </span>
        </div>
        <span style="font-size:.58rem;color:#4b6cb7;font-weight:600;line-height:1.3">
            Agencia Publica de Empleo<br>Regional Cauca
        </span>
    </div>
</div>
