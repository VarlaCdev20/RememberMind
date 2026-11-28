{{-- CABECERA CLÍNICA CONFORME A LA REFERENCIA VISUAL OFICIAL --}}
<div class="space-y-4">
    @if($consultaEnfermeria)
        <p role="status" class="rounded-xl border border-[var(--rm-border)] bg-[var(--rm-surface-soft)] px-4 py-3 text-sm font-semibold text-[var(--rm-text-primary)]">
            Consulta fuera de turno · Solo lectura. El registro clínico está deshabilitado.
        </p>
    @endif

    {{-- B. ENCABEZADO PRINCIPAL Y C. ACCIONES SUPERIORES DERECHA --}}
    <x-ui.page-header
        title="Ficha médica del residente"
        subtitle="Una visión completa para un cuidado más humano"
        :overline="(Auth::user()?->hasRole('MEDICO GENERAL/GERIATRA') || Auth::user()?->can('valoracion_medica.ver')) ? 'Área médica y clínica' : 'Enfermería y cuidados'"
        icon="ph-identification-card">
            @can('consultarResultados', [\App\Models\EvaluacionExperta::class, $adultoMayor])
                <a href="{{ route(auth()->user()->hasRole('ENFERMEROS') && !auth()->user()->hasAnyRole(['MEDICO GENERAL/GERIATRA', 'SUPERADMINISTRADOR']) ? 'admin.enfermeria.pacientes.resultados-experto' : 'admin.medico.residente.resultados-experto', ['residente' => $adultoMayor->cod_residente]) }}" class="rm-btn rm-btn-secondary min-h-11 whitespace-normal"><i class="ph ph-brain" aria-hidden="true"></i> Resultados cognitivos</a>
            @endcan
            {{-- Botón Imprimir --}}
            <x-ui.action-button variant="secondary" size="sm" icono="ph-printer" onclick="window.print()">
                Imprimir
            </x-ui.action-button>

            {{-- Botón Exportar (Modal en página conforme al Design System) --}}
            <x-ui.action-button variant="secondary" size="sm" icono="ph-download-simple" @click="modalExportar = true" class="cursor-pointer">
                Exportar
            </x-ui.action-button>

            {{-- Botón ícono de más opciones [...] --}}
            <div class="relative" x-data="{ openMas: false }" @click.outside="openMas = false">
                <x-ui.action-button variant="icon" size="sm" @click="openMas = !openMas" title="Más opciones" aria-label="Más opciones">
                    <i class="ph-bold ph-dots-three text-lg text-[var(--rm-text-muted)]"></i>
                </x-ui.action-button>

                <div x-show="openMas"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                     x-cloak
                     class="absolute right-0 mt-1.5 w-56 rounded-xl border border-[var(--rm-border)] bg-[var(--rm-surface)] p-1.5 shadow-xl z-50 text-xs">
                    @if(!$consultaEnfermeria)
<button type="button"
                            @click="openMas = false; drawerExpediente = true"
                            class="w-full flex items-center gap-2 px-2.5 py-2 rounded-lg text-left text-[var(--rm-text-primary)] hover:bg-[var(--rm-surface-soft)] font-medium transition cursor-pointer">
                        <i class="ph-bold ph-identification-card rm-clinical-menu-icon text-sm"></i>
                        <span>Expediente Integral</span>
                    </button>
@endif
                    <button type="button"
                            @click="openMas = false; drawerFamilia = true"
                            class="w-full flex items-center gap-2 px-2.5 py-2 rounded-lg text-left text-[var(--rm-text-primary)] hover:bg-[var(--rm-surface-soft)] font-medium transition cursor-pointer">
                        <i class="ph-bold ph-users-three rm-clinical-menu-icon text-sm"></i>
                        <span>Red de apoyo familiar</span>
                    </button>
                    <button type="button"
                            @click="openMas = false; activeTab = 'documentos'; $wire.cambiarTab('documentos')"
                            class="w-full flex items-center gap-2 px-2.5 py-2 rounded-lg text-left text-[var(--rm-text-primary)] hover:bg-[var(--rm-surface-soft)] font-medium transition cursor-pointer">
                        <i class="ph-bold ph-folder-open rm-clinical-menu-icon text-sm"></i>
                        <span>Gestión documental</span>
                    </button>
                    <button type="button"
                            @click="openMas = false; modalExportar = true"
                            class="w-full flex items-center gap-2 px-2.5 py-2 rounded-lg text-left text-[var(--rm-text-primary)] hover:bg-[var(--rm-surface-soft)] font-medium transition cursor-pointer">
                        <i class="ph-bold ph-file-pdf rm-clinical-menu-icon text-sm"></i>
                        <span>Informes clínicos PDF</span>
                    </button>
                </div>
            </div>

            {{-- Botón principal: [ + REGISTRAR ] (Abre Modal de Registro de Enfermería) --}}
            @if(!$consultaEnfermeria)
<x-ui.action-button variant="primary" size="sm" icono="ph-plus-circle" @click="modalSelectorAtencion = true" class="cursor-pointer">
                Registrar atención
            </x-ui.action-button>
@endif
    </x-ui.page-header>

    {{-- 2. CARD SUPERIOR DEL RESIDENTE (FRANJA CLÍNICA ÚNICA CON DOS DIVISIONES SUAVES) --}}
    <div class="rm-clinical-resident-context">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-center">

            {{-- LADO IZQUIERDO (Datos Biométricos y de Ubicación) --}}
            <div class="lg:col-span-7 flex items-start gap-4 min-w-0">
                {{-- Foto / Avatar --}}
                @if($adultoMayor->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($adultoMayor->foto))
                    <img src="{{ asset('storage/' . $adultoMayor->foto) }}"
                         alt="{{ $adultoMayor->nombres }}"
                         class="h-16 w-16 sm:h-[72px] sm:w-[72px] rounded-2xl object-cover border-2 border-[var(--rm-border)] shadow-sm shrink-0">
                @else
                    <div class="flex h-16 w-16 sm:h-[72px] sm:w-[72px] items-center justify-center rounded-2xl bg-[var(--rm-action-primary-soft)] text-[var(--rm-action-primary)] border-2 border-[var(--rm-border)] font-bold text-xl shadow-sm shrink-0">
                        {{ strtoupper(substr($adultoMayor->nombres, 0, 1) . substr($adultoMayor->ap_paterno, 0, 1)) }}
                    </div>
                @endif

                <div class="min-w-0 space-y-1">
                    {{-- Nombre Completo --}}
                    <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-[var(--rm-text-primary)] truncate">
                        {{ $adultoMayor->nombre_completo }}
                    </h2>

                    {{-- Edad, Fecha de Nacimiento, Código AM, Habitación, Cama --}}
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-[var(--rm-text-body)]">
                        <span><strong>{{ $adultoMayor->edad_texto }}</strong> ({{ $adultoMayor->fecha_nac ? \Carbon\Carbon::parse($adultoMayor->fecha_nac)->format('d/m/Y') : 'Sin fecha nac.' }})</span>
                <span class="text-[var(--rm-border)]">|</span>
                <span>Ingreso: <strong class="text-[var(--rm-text-primary)]">{{ $adultoMayor->fecha_ingreso ? \Carbon\Carbon::parse($adultoMayor->fecha_ingreso)->format('d/m/Y') : ($adultoMayor->admisiones?->first()?->fecha_hora_admision?->format('d/m/Y') ?: ($adultoMayor->fecha_ing?->format('d/m/Y') ?: 'N/D')) }}</strong></span>
                        <span class="text-[var(--rm-border)]">•</span>
                        <span>Código de residente: <strong class="text-[var(--rm-text-primary)]">{{ $adultoMayor->cod_residente }}</strong></span>
                        <span class="text-[var(--rm-border)]">•</span>
                        <span>Habitación: <strong class="text-[var(--rm-text-primary)]">{{ $adultoMayor->habitacion_texto }}</strong></span>
                        <span class="text-[var(--rm-border)]">•</span>
                        <span>Cama: <strong class="text-[var(--rm-text-primary)]">{{ $adultoMayor->cama_texto }}</strong></span>
                    </div>

                    {{-- Badges o chips debajo del nombre --}}
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        {{-- Badge Estado / Vigilancia --}}
                        <span class="inline-flex items-center gap-1 rounded-lg bg-[var(--rm-surface-soft)] px-2.5 py-0.5 text-xs font-bold text-[var(--rm-text-primary)] border border-[var(--rm-border)]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[var(--rm-action-primary)]"></span>
                            <span>{{ $ultimoPaseTurno?->estado_general ?: 'Estado clínico no registrado' }}</span>
                        </span>

                        {{-- Nivel de cuidado --}}
                        <span class="inline-flex items-center gap-1 rounded-lg bg-[var(--rm-surface-soft)] px-2.5 py-0.5 text-xs font-semibold text-[var(--rm-text-primary)] border border-[var(--rm-border)]">
                            <i class="ph-bold ph-shield-check text-[var(--rm-info-strong)]"></i>
                            <span>Nivel de cuidado: {{ $asignacionJornadaActiva?->nivel_supervision ?: 'No registrado' }}</span>
                        </span>

                        {{-- Contador de alertas activas --}}
                        @php $totalAlertasAct = $adultoMayor->alertas->whereIn('estado', ['ABIERTA', 'EN_ATENCION'])->count(); @endphp
                        @if($totalAlertasAct > 0)
                            <span class="inline-flex items-center gap-1 rounded-lg bg-[var(--rm-danger-soft)] dark:bg-[var(--rm-danger-soft)] px-2.5 py-0.5 text-xs font-bold text-[var(--rm-danger-strong)] dark:text-[var(--rm-danger-strong)] border border-[var(--rm-danger-strong)] dark:border-[var(--rm-danger-strong)]">
                                <i class="ph-bold ph-warning"></i>
                                <span>{{ $totalAlertasAct }} alertas activas</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-lg bg-[var(--rm-success-soft)] dark:bg-[var(--rm-success-soft)] px-2.5 py-0.5 text-xs font-bold text-[var(--rm-success-strong)] dark:text-[var(--rm-success-strong)] border border-[var(--rm-success-strong)] dark:border-[var(--rm-success-strong)]">
                                <i class="ph-bold ph-check-circle"></i>
                                <span>0 alertas activas</span>
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- LADO DERECHO DEL MISMO BLOQUE (Cuatro Mini Bloques de Información) --}}
            <div class="lg:col-span-5 lg:border-l lg:border-[var(--rm-border)] lg:pl-5">
                <div class="rm-resident-clinical-facts">
                    {{-- Mini bloque 1: Alergias --}}
                    <div class="rm-resident-clinical-fact">
                        <span class="text-[10px] font-bold text-[var(--rm-text-muted)] uppercase tracking-wider block">Alergias</span>
                        <span class="mt-0.5 block truncate text-xs font-bold {{ $alergiasConocidas->isNotEmpty() ? 'text-[var(--rm-danger-strong)]' : 'text-[var(--rm-text-body)]' }}" title="{{ $alergiasTexto }}">
                            {{ $alergiasTexto }}
                        </span>
                    </div>

                    {{-- Mini bloque 2: Grupo sanguíneo --}}
                    <div class="rm-resident-clinical-fact">
                        <span class="text-[10px] font-bold text-[var(--rm-text-muted)] uppercase tracking-wider block">Grupo sanguíneo</span>
                        <span class="text-xs font-bold text-[var(--rm-text-primary)] mt-0.5 block">
                            {{ $grupoSanguineo ?: 'No registrado' }}
                        </span>
                    </div>

                    {{-- Mini bloque 3: Seguro de salud --}}
                    <div class="rm-resident-clinical-fact">
                        <span class="text-[10px] font-bold text-[var(--rm-text-muted)] uppercase tracking-wider block">Seguro de salud</span>
                        <span class="text-xs font-bold text-[var(--rm-text-primary)] mt-0.5 truncate block" title="{{ $seguroActivo?->entidad ?: 'No registrado' }}">
                            {{ $seguroActivo?->entidad ?: 'No registrado' }}
                        </span>
                    </div>

                    {{-- Mini bloque 4: Contacto de emergencia --}}
                    <div class="rm-resident-clinical-fact">
                        <span class="text-[10px] font-bold text-[var(--rm-text-muted)] uppercase tracking-wider block">Contacto de emergencia</span>
                        <span class="text-xs font-bold text-[var(--rm-text-primary)] mt-0.5 truncate block" title="{{ $contactoEmergencia?->nombre_completo ?: 'Sin contacto designado' }}">
                            {{ $contactoEmergencia?->nombre_completo ?: 'Sin contacto designado' }}
                            @if($contactoEmergencia?->celular || $contactoEmergencia?->telefono)
                                ({{ $contactoEmergencia->celular ?: $contactoEmergencia->telefono }})
                            @endif
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- 3. BARRA DE TABS PRINCIPAL (UNA SOLA FILA, RESALTADO CLARO CON LÍNEA AZUL) --}}
    <div class="rm-clinical-tabs flex items-center gap-1.5 border-b border-[var(--rm-border)] pb-1 text-xs">
        {{-- 1. Resumen clínico --}}
        <button type="button"
                @click="activeTab = 'resumen'; $wire.cambiarTab('resumen')"
                :class="activeTab === 'resumen' ? 'border-b-2 border-[var(--rm-action-primary)] text-[var(--rm-action-primary)] font-bold bg-[var(--rm-surface)] shadow-xs' : 'text-[var(--rm-text-body)] hover:text-[var(--rm-text-primary)] font-medium hover:bg-[var(--rm-surface)]/50'"
                :aria-current="activeTab === 'resumen' ? 'page' : null"
                class="flex items-center gap-1.5 rounded-t-xl px-4 py-2.5 transition whitespace-nowrap shrink-0">
            <i class="ph-bold ph-clipboard-text text-sm"></i>
            <span>Resumen</span>
        </button>

        {{-- 2. Evolución --}}
        <button type="button"
                @click="activeTab = 'seguimiento'; $wire.cambiarTab('seguimiento'); window.dispatchEvent(new CustomEvent('render-graficos-seguimiento'));"
                :class="activeTab === 'seguimiento' ? 'border-b-2 border-[var(--rm-action-primary)] text-[var(--rm-action-primary)] font-bold bg-[var(--rm-surface)] shadow-xs' : 'text-[var(--rm-text-body)] hover:text-[var(--rm-text-primary)] font-medium hover:bg-[var(--rm-surface)]/50'"
                :aria-current="activeTab === 'seguimiento' ? 'page' : null"
                class="flex items-center gap-1.5 rounded-t-xl px-4 py-2.5 transition whitespace-nowrap shrink-0">
            <i class="ph-bold ph-chart-line-up text-sm"></i>
            <span>Evolución clínica</span>
            <span class="hidden">Seguimiento</span>
        </button>

        {{-- Datos personales: ficha institucional basada en registros reales. --}}
        <button type="button"
                @click="activeTab = 'datos'; $wire.cambiarTab('datos')"
                :class="activeTab === 'datos' ? 'border-b-2 border-[var(--rm-action-primary)] text-[var(--rm-action-primary)] font-bold bg-[var(--rm-surface)]' : 'text-[var(--rm-text-body)] hover:text-[var(--rm-text-primary)]'"
                :aria-current="activeTab === 'datos' ? 'page' : null"
                class="flex items-center gap-1.5 rounded-t-xl px-4 py-2.5 transition whitespace-nowrap shrink-0">
            <i class="ph-bold ph-user-circle text-sm"></i>
            <span>Datos personales</span>
        </button>

        {{-- 3. Signos vitales --}}
        <button type="button"
                @click="activeTab = 'signos'; $wire.cambiarTab('signos'); window.dispatchEvent(new CustomEvent('render-graficos-signos'));"
                :class="activeTab === 'signos' ? 'border-b-2 border-[var(--rm-action-primary)] text-[var(--rm-action-primary)] font-bold bg-[var(--rm-surface)] shadow-xs' : 'text-[var(--rm-text-body)] hover:text-[var(--rm-text-primary)] font-medium hover:bg-[var(--rm-surface)]/50'"
                :aria-current="activeTab === 'signos' ? 'page' : null"
                class="flex items-center gap-1.5 rounded-t-xl px-4 py-2.5 transition whitespace-nowrap shrink-0">
            <i class="ph-bold ph-heartbeat text-sm"></i>
            <span>Signos vitales</span>
        </button>

        {{-- 4. Medicación --}}
        <button type="button"
                @click="activeTab = 'medicacion'; $wire.cambiarTab('medicacion')"
                :class="activeTab === 'medicacion' ? 'border-b-2 border-[var(--rm-action-primary)] text-[var(--rm-action-primary)] font-bold bg-[var(--rm-surface)] shadow-xs' : 'text-[var(--rm-text-body)] hover:text-[var(--rm-text-primary)] font-medium hover:bg-[var(--rm-surface)]/50'"
                :aria-current="activeTab === 'medicacion' ? 'page' : null"
                class="flex items-center gap-1.5 rounded-t-xl px-4 py-2.5 transition whitespace-nowrap shrink-0">
            <i class="ph-bold ph-pill text-sm"></i>
            <span>Medicación</span>
            <span class="hidden">Medicación</span>
        </button>

        {{-- 5. Cuidados --}}
        <button type="button"
                @click="activeTab = 'cuidados'; $wire.cambiarTab('cuidados')"
                :class="(activeTab === 'cuidados' || activeTab === 'cuidado') ? 'border-b-2 border-[var(--rm-action-primary)] text-[var(--rm-action-primary)] font-bold bg-[var(--rm-surface)] shadow-xs' : 'text-[var(--rm-text-body)] hover:text-[var(--rm-text-primary)] font-medium hover:bg-[var(--rm-surface)]/50'"
                :aria-current="(activeTab === 'cuidados' || activeTab === 'cuidado') ? 'page' : null"
                class="flex items-center gap-1.5 rounded-t-xl px-4 py-2.5 transition whitespace-nowrap shrink-0">
            <i class="ph-bold ph-hand-heart text-sm"></i>
            <span>Cuidados</span>
        </button>

        {{-- 6. Eventos clínicos --}}
        <button type="button"
                @click="activeTab = 'eventos'; $wire.cambiarTab('eventos'); window.dispatchEvent(new CustomEvent('render-graficos-eventos'));"
                :class="(activeTab === 'eventos' || activeTab === 'alertas') ? 'border-b-2 border-[var(--rm-action-primary)] text-[var(--rm-action-primary)] font-bold bg-[var(--rm-surface)] shadow-xs' : 'text-[var(--rm-text-body)] hover:text-[var(--rm-text-primary)] font-medium hover:bg-[var(--rm-surface)]/50'"
                :aria-current="(activeTab === 'eventos' || activeTab === 'alertas') ? 'page' : null"
                class="flex items-center gap-1.5 rounded-t-xl px-4 py-2.5 transition whitespace-nowrap shrink-0 cursor-pointer">
            <i class="ph-bold ph-shield-warning text-sm"></i>
            <span>Eventos</span>
            <span class="sr-only">Alertas</span>
        </button>

        {{-- 7. Resultados y estudios (reemplaza Valoración integral) --}}
        <button type="button"
                @click="activeTab = 'estudios'; $wire.cambiarTab('estudios'); window.dispatchEvent(new CustomEvent('render-graficos-estudios'));"
                :class="(activeTab === 'estudios' || activeTab === 'historial' || activeTab === 'resultados') ? 'border-b-2 border-[var(--rm-action-primary)] text-[var(--rm-action-primary)] font-bold bg-[var(--rm-surface)] shadow-xs' : 'text-[var(--rm-text-body)] hover:text-[var(--rm-text-primary)] font-medium hover:bg-[var(--rm-surface)]/50'"
                :aria-current="(activeTab === 'estudios' || activeTab === 'historial' || activeTab === 'resultados') ? 'page' : null"
                class="flex items-center gap-1.5 rounded-t-xl px-4 py-2.5 transition whitespace-nowrap shrink-0 cursor-pointer">
            <i class="ph-bold ph-flask text-sm"></i>
            <span>Resultados y estudios</span>
            <span class="sr-only">Historial 360°</span>
        </button>

        {{-- 8. Documentos --}}
        <button type="button"
                @click="activeTab = 'documentos'; $wire.cambiarTab('documentos')"
                :class="activeTab === 'documentos' ? 'border-b-2 border-[var(--rm-action-primary)] text-[var(--rm-action-primary)] font-bold bg-[var(--rm-surface)] shadow-xs' : 'text-[var(--rm-text-body)] hover:text-[var(--rm-text-primary)] font-medium hover:bg-[var(--rm-surface)]/50'"
                :aria-current="activeTab === 'documentos' ? 'page' : null"
                class="flex items-center gap-1.5 rounded-t-xl px-4 py-2.5 transition whitespace-nowrap shrink-0 cursor-pointer">
            <i class="ph-bold ph-folder text-sm"></i>
            <span>Documentos</span>
        </button>
        {{-- Notas de evolucion: solo registros persistidos. --}}
        <button type="button"
                @click="activeTab = 'notas'; $wire.cambiarTab('notas')"
                :class="activeTab === 'notas' ? 'border-b-2 border-[var(--rm-action-primary)] text-[var(--rm-action-primary)] font-bold bg-[var(--rm-surface)]' : 'text-[var(--rm-text-body)] hover:text-[var(--rm-text-primary)]'"
                :aria-current="activeTab === 'notas' ? 'page' : null"
                class="flex items-center gap-1.5 rounded-t-xl px-4 py-2.5 transition whitespace-nowrap shrink-0">
            <i class="ph-bold ph-note-pencil text-sm"></i>
            <span>Notas</span>
        </button>
    </div>

</div>
