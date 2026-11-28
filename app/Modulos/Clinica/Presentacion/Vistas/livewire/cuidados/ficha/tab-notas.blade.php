{{-- Notas y pases de turno: exclusivamente datos persistidos, sin narrativas de ejemplo. --}}
@php
    $notasFicha = $adultoMayor->notasClinicas->sortByDesc('fecha_hora');
    $pasesFicha = $adultoMayor->pasesTurno->sortByDesc('fecha_hora');
@endphp
<section class="space-y-4" aria-labelledby="ficha-notas">
    <h2 id="ficha-notas" class="sr-only">Notas y evolución clínica</h2>
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <article class="rm-ficha-reference-card lg:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="!mb-0">Notas clínicas</h3>
                <span class="rm-ficha-reference-muted text-xs">Últimos registros disponibles</span>
            </div>
            @forelse($notasFicha as $nota)
                <div class="rm-ficha-reference-note">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[var(--rm-action-primary-ink)]">{{ $nota->tipo_nota ?: 'Nota clínica' }}</span>
                        <time class="rm-ficha-reference-muted text-xs" datetime="{{ $nota->fecha_hora?->toIso8601String() }}">{{ $nota->fecha_hora?->format('d/m/Y H:i') ?: 'Sin fecha registrada' }}</time>
                    </div>
                    <p class="mt-2 whitespace-pre-line text-sm">{{ $nota->contenido ?: 'Sin contenido registrado' }}</p>
                    <p class="rm-ficha-reference-muted mt-2 text-xs">Referencia: {{ $nota->cod_nota }}</p>
                </div>
            @empty
                <p class="rm-ficha-reference-empty mt-4">No hay notas clínicas registradas para este residente.</p>
            @endforelse
        </article>
        <aside class="space-y-4">
            <article class="rm-ficha-reference-card">
                <h3>Último pase de turno</h3>
                @if($pasesFicha->isNotEmpty())
                    @php($ultimoPaseFicha = $pasesFicha->first())
                    <dl class="rm-ficha-reference-dl">
                        <div><dt>Fecha</dt><dd>{{ $ultimoPaseFicha->fecha_hora?->format('d/m/Y H:i') ?: 'No registrada' }}</dd></div>
                        <div><dt>Estado general</dt><dd>{{ $ultimoPaseFicha->estado_general ?: 'No registrado' }}</dd></div>
                        <div><dt>Resumen</dt><dd>{{ $ultimoPaseFicha->resumen ?: 'No registrado' }}</dd></div>
                    </dl>
                @else
                    <p class="rm-ficha-reference-empty">Sin pases de turno registrados.</p>
                @endif
            </article>
            <article class="rm-ficha-reference-card">
                <h3>Historial de seguimiento</h3>
                <p class="rm-ficha-reference-muted text-sm">Consulta la cronología con filtros de fechas y tipos de evento.</p>
                <button type="button" wire:click="cambiarTab('historial')" class="mt-3 text-sm font-semibold text-[var(--rm-action-primary-ink)] underline underline-offset-4">Ver historial clínico</button>
            </article>
        </aside>
    </div>
</section>
