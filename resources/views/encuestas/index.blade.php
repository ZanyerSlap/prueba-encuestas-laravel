<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reseñas registradas · Encuestas de Satisfacción</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">

    <!-- Barra de navegación superior -->
    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/85 backdrop-blur">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('encuestas.create') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-white shadow-sm shadow-blue-600/30">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/>
                    </svg>
                </span>
                <div class="leading-tight">
                    <p class="text-sm font-bold tracking-tight text-slate-900">Satisfacción</p>
                    <p class="text-[11px] font-medium text-slate-500">Encuestas de servicio</p>
                </div>
            </a>

            <nav class="flex items-center gap-1.5 sm:gap-2">
                <a href="{{ route('encuestas.create') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span class="hidden sm:inline">Registrar opinión</span>
                    <span class="sm:hidden">Registrar</span>
                </a>
                <a href="{{ route('encuestas.index') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.008v.008H3.75V6.75zm0 5.25h.008v.008H3.75V12zm0 5.25h.008v.008H3.75v-.008z"/>
                    </svg>
                    <span class="hidden sm:inline">Ver reseñas</span>
                    <span class="sm:hidden">Reseñas</span>
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-10">
        @php
            $total = $encuestas->count();
            $promedio = $total > 0 ? round($encuestas->avg('calificacion'), 1) : 0;
        @endphp

        <!-- Encabezado + resumen -->
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                    Reseñas de satisfacción
                </h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    Opiniones registradas por los clientes, ordenadas de la más reciente a la más antigua.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Total</p>
                    <p class="text-lg font-extrabold text-slate-900">{{ $total }}</p>
                </div>
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Promedio</p>
                    <p class="flex items-center gap-1 text-lg font-extrabold text-amber-500">
                        {{ $promedio }} <span class="text-sm">★</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Listado de reseñas -->
        @forelse ($encuestas as $encuesta)
            @php
                // Obtener iniciales del nombre para el avatar
                $partes = preg_split('/\s+/u', trim((string) $encuesta->nombre)) ?: [];
                $iniciales = strtoupper(
                    mb_substr($partes[0] ?? '', 0, 1) .
                    (isset($partes[1]) ? mb_substr($partes[1], 0, 1) : '')
                );
            @endphp

            <article class="mb-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:shadow-md sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                    <!-- Avatar + datos del cliente -->
                    <div class="flex min-w-0 flex-1 items-start gap-3.5">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-extrabold text-blue-700">
                            {{ $iniciales ?: '?' }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 class="break-words [overflow-wrap: anywhere] text-base font-bold leading-snug text-slate-900">
                                {{ $encuesta->nombre }}
                            </h2>
                            <p class="mt-0.5 break-words [overflow-wrap: anywhere] text-sm leading-snug text-slate-500">
                                {{ $encuesta->correo }}
                            </p>
                        </div>
                    </div>

                    <!-- Fecha de registro -->
                    <div class="flex shrink-0 items-center gap-1.5 text-xs font-medium text-slate-400">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $encuesta->created_at->format('d/m/Y · H:i') }}
                    </div>
                </div>

                <!-- Estrellas y calificación numérica -->
                <div class="mt-4 flex items-center gap-2">
                    <div class="flex items-center text-xl leading-none tracking-tight">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $encuesta->calificacion ? 'text-amber-400' : 'text-slate-200' }}">★</span>
                        @endfor
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-bold text-slate-700">
                        {{ $encuesta->calificacion }} / 5
                    </span>
                </div>

                <!-- Comentarios -->
                @if ($encuesta->comentarios)
                    <div class="mt-3.5 whitespace-pre-line break-words [overflow-wrap: anywhere] rounded-xl bg-slate-50 px-4 py-3 text-sm leading-relaxed text-slate-700 ring-1 ring-inset ring-slate-100">
                        {{ $encuesta->comentarios }}
                    </div>
                @else
                    <p class="mt-3 text-xs italic text-slate-400">Sin comentarios adicionales.</p>
                @endif
            </article>
        @empty
            <!-- Estado vacío -->
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>
                    </svg>
                </div>
                <h2 class="mt-4 text-lg font-bold text-slate-800">Aún no hay reseñas</h2>
                <p class="mx-auto mt-1.5 max-w-sm text-sm text-slate-500">
                    Cuando un cliente registre su opinión, aparecerá aquí automáticamente.
                </p>
                <a href="{{ route('encuestas.create') }}"
                   class="mt-5 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Registrar la primera opinión
                </a>
            </div>
        @endforelse
    </main>
</body>
</html>