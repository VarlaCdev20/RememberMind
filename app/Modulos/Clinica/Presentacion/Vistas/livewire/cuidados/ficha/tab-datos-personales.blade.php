{{-- Datos personales: proyeccion de relaciones persistidas, nunca datos demostrativos. --}}
@php
    $ultimaValoracionPersonal = $adultoMayor->valoracionesFuncionales->sortByDesc('fecha_hora')->first();
    $ultimoControlPersonal = $adultoMayor->signosVitales->sortByDesc('fecha_hora')->first();
    $contactosPersonal = $familiaresActivos->values();
    $documentosIdentidad = $adultoMayor->numero_documento ?: null;
    $ingresoPersonal = $admisionInicial?->fecha_hora_admision ?? $adultoMayor->fecha_ingreso ?? null;
@endphp
<section class="space-y-4" aria-labelledby="ficha-datos-personales">
    <h2 id="ficha-datos-personales" class="sr-only">Datos personales del residente</h2>
    <div class="rm-ficha-reference-grid">
        <article class="rm-ficha-reference-card">
            <h3>Identificación</h3>
            <dl class="rm-ficha-reference-dl">
                <div><dt>Nombres</dt><dd>{{ $adultoMayor->nombres ?: 'No registrado' }}</dd></div>
                <div><dt>Apellidos</dt><dd>{{ trim($adultoMayor->apellido_paterno.' '.$adultoMayor->apellido_materno) ?: 'No registrado' }}</dd></div>
                <div><dt>Documento</dt><dd>{{ $documentosIdentidad ?: 'No registrado' }}</dd></div>
                <div><dt>Fecha de nacimiento</dt><dd>{{ $adultoMayor->fecha_nac ? \Carbon\Carbon::parse($adultoMayor->fecha_nac)->format('d/m/Y') : 'No registrada' }}</dd></div>
                <div><dt>Edad</dt><dd>{{ $adultoMayor->edad_texto ?: 'No registrada' }}</dd></div>
                <div><dt>Sexo</dt><dd>{{ $adultoMayor->sexo ?: 'No registrado' }}</dd></div>
                <div><dt>Estado civil</dt><dd>{{ $adultoMayor->estado_civil ?: 'No registrado' }}</dd></div>
                <div><dt>Grupo sanguíneo</dt><dd>{{ $grupoSanguineo ?: 'No registrado' }}</dd></div>
            </dl>
        </article>
        <article class="rm-ficha-reference-card">
            <h3>Ingreso y estancia</h3>
            <dl class="rm-ficha-reference-dl">
                <div><dt>Fecha de ingreso</dt><dd>{{ $ingresoPersonal ? \Carbon\Carbon::parse($ingresoPersonal)->format('d/m/Y') : 'No registrada' }}</dd></div>
                <div><dt>Habitación</dt><dd>{{ $adultoMayor->habitacion_texto ?: 'Sin asignación' }}</dd></div>
                <div><dt>Cama</dt><dd>{{ $adultoMayor->cama_texto ?: 'Sin asignación' }}</dd></div>
                <div><dt>Estado de estancia</dt><dd>{{ $adultoMayor->estado ?: 'No registrado' }}</dd></div>
                <div><dt>Nivel de cuidado</dt><dd>{{ $asignacionJornadaActiva?->nivel_supervision ?: 'No registrado' }}</dd></div>
                <div><dt>Último pase de turno</dt><dd>{{ $ultimoPaseTurno?->fecha_hora?->format('d/m/Y H:i') ?: 'No registrado' }}</dd></div>
            </dl>
        </article>
        <article class="rm-ficha-reference-card">
            <h3>Datos clínicos</h3>
            <dl class="rm-ficha-reference-dl">
                <div><dt>Alergias activas</dt><dd>{{ $alergiasTexto }}</dd></div>
                <div><dt>Diagnósticos activos</dt><dd>{{ $diagnosticosActivos->isNotEmpty() ? $diagnosticosActivos->join(' · ') : 'No registrados' }}</dd></div>
                <div><dt>Antecedentes</dt><dd>{{ $antecedentesRelevantes->isNotEmpty() ? $antecedentesRelevantes->take(3)->join(' · ') : 'No registrados' }}</dd></div>
                <div><dt>Dispositivos</dt><dd>{{ $adultoMayor->dispositivosActivos()->exists() ? $adultoMayor->dispositivosActivos()->count().' dispositivo(s) activo(s)' : 'No registrados' }}</dd></div>
                <div><dt>Última valoración funcional</dt><dd>{{ $ultimaValoracionPersonal?->fecha_hora?->format('d/m/Y') ?: 'No registrada' }}</dd></div>
            </dl>
        </article>
        <article class="rm-ficha-reference-card">
            <h3>Valoraciones y registros</h3>
            <dl class="rm-ficha-reference-dl">
                <div><dt>Valoración funcional</dt><dd>{{ $ultimaValoracionPersonal?->nivel_dependencia ?: 'No registrada' }}</dd></div>
                <div><dt>Fecha de valoración</dt><dd>{{ $ultimaValoracionPersonal?->fecha_hora?->format('d/m/Y') ?: 'No registrada' }}</dd></div>
                <div><dt>Último control de signos</dt><dd>{{ $ultimoControlPersonal?->fecha_hora?->format('d/m/Y H:i') ?: 'No registrado' }}</dd></div>
                <div><dt>Controles cognitivos visibles</dt><dd>{{ $adultoMayor->controlesCognitivos->count() }}</dd></div>
                <div><dt>Valoraciones de dolor visibles</dt><dd>{{ $adultoMayor->valoracionesDolor->count() }}</dd></div>
            </dl>
            <p class="rm-ficha-reference-muted mt-3 text-xs">Los recuentos se limitan a los registros cargados para esta ficha. No representan necesariamente todo el historial.</p>
        </article>
        <article class="rm-ficha-reference-card">
            <h3>Últimas medidas</h3>
            <dl class="rm-ficha-reference-dl">
                <div><dt>Presión arterial</dt><dd>{{ $ultimoControlPersonal?->presion_arterial ? $ultimoControlPersonal->presion_arterial.' mmHg' : 'No registrada' }}</dd></div>
                <div><dt>Frecuencia cardíaca</dt><dd>{{ $ultimoControlPersonal?->frecuencia_cardiaca !== null ? $ultimoControlPersonal->frecuencia_cardiaca.' lpm' : 'No registrada' }}</dd></div>
                <div><dt>Saturación</dt><dd>{{ $ultimoControlPersonal?->saturacion !== null ? $ultimoControlPersonal->saturacion.' %' : 'No registrada' }}</dd></div>
                <div><dt>Temperatura</dt><dd>{{ $ultimoControlPersonal?->temperatura !== null ? $ultimoControlPersonal->temperatura.' °C' : 'No registrada' }}</dd></div>
                <div><dt>Glucemia</dt><dd>{{ $ultimoControlPersonal?->glucosa !== null ? $ultimoControlPersonal->glucosa.' mg/dL' : 'No registrada' }}</dd></div>
            </dl>
        </article>
        <article class="rm-ficha-reference-card">
            <h3>Familia y cobertura</h3>
            <dl class="rm-ficha-reference-dl">
                <div><dt>Contacto de emergencia</dt><dd>{{ $contactoEmergencia?->nombre_completo ?: 'No registrado' }}</dd></div>
                <div><dt>Parentesco</dt><dd>{{ $contactoEmergencia?->pivot?->parentesco ?: 'No registrado' }}</dd></div>
                <div><dt>Teléfono</dt><dd>{{ $contactoEmergencia?->celular ?: ($contactoEmergencia?->telefono ?: 'No registrado') }}</dd></div>
                <div><dt>Otros contactos activos</dt><dd>{{ max(0, $contactosPersonal->count() - ($contactoEmergencia ? 1 : 0)) }}</dd></div>
                <div><dt>Seguro</dt><dd>{{ $seguroActivo?->entidad ?: 'No registrado' }}</dd></div>
            </dl>
        </article>
    </div>
    <div class="rm-ficha-reference-card">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h3 class="!mb-0">Documentos del expediente</h3>
            <button type="button" wire:click="cambiarTab('documentos')" class="text-sm font-semibold text-[var(--rm-action-primary-ink)] underline underline-offset-4">Ver documentos</button>
        </div>
        <p class="rm-ficha-reference-muted mt-3 text-sm">Los documentos se consultan en su pestaña correspondiente y conservan sus permisos de descarga.</p>
    </div>
</section>
