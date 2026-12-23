<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar opinión · Encuestas de Satisfacción</title>

    <!-- Tailwind CSS vía CDN: no requiere compilación ni Node -->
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
        .modal-enter { animation: modalIn .22s ease-out; }
        @keyframes modalIn {
            from { opacity: 0; transform: scale(.96) translateY(8px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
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
                   class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span class="hidden sm:inline">Registrar opinión</span>
                    <span class="sm:hidden">Registrar</span>
                </a>
                <a href="{{ route('encuestas.index') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.008v.008H3.75V6.75zm0 5.25h.008v.008H3.75V12zm0 5.25h.008v.008H3.75v-.008z"/>
                    </svg>
                    <span class="hidden sm:inline">Ver reseñas</span>
                    <span class="sm:hidden">Reseñas</span>
                </a>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-2xl px-4 py-8 sm:px-6 sm:py-12">
        <!-- Encabezado de la página -->
        <div class="mb-8 text-center sm:text-left">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">
                Cuéntanos tu experiencia
            </h1>
            <p class="mt-2 text-sm text-slate-600 sm:text-base">
                Tu opinión nos ayuda a mejorar el servicio. Los campos marcados con <span class="font-semibold text-red-500">*</span> son obligatorios.
            </p>
        </div>

        <!-- Tarjeta del formulario -->
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/60 sm:p-8">
            <form method="POST" action="{{ route('encuestas.store') }}" id="formEncuesta" novalidate class="space-y-6">
                @csrf

                <!-- Nombre -->
                <div>
                    <label for="nombre" class="mb-1.5 block text-sm font-semibold text-slate-800">
                        Nombre completo <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                        </span>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}"
                               maxlength="255" placeholder="Ej. María González" autocomplete="name"
                               class="w-full rounded-xl border bg-white py-2.5 pl-11 pr-4 text-sm text-slate-900 placeholder-slate-400 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10
                                      {{ $errors->has('nombre') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/10' : 'border-slate-300' }}">
                    </div>
                    @error('nombre')
                        <p class="mt-1.5 flex items-start gap-1.5 text-sm font-medium text-red-600">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                    <p id="error-nombre" class="mt-1.5 hidden items-start gap-1.5 text-sm font-medium text-red-600">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                        </svg>
                        <span></span>
                    </p>
                </div>

                <!-- Correo -->
                <div>
                    <label for="correo" class="mb-1.5 block text-sm font-semibold text-slate-800">
                        Correo electrónico <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                        </span>
                        <input type="email" id="correo" name="correo" value="{{ old('correo') }}"
                               maxlength="255" placeholder="ejemplo@correo.com" autocomplete="email"
                               class="w-full rounded-xl border bg-white py-2.5 pl-11 pr-4 text-sm text-slate-900 placeholder-slate-400 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10
                                      {{ $errors->has('correo') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/10' : 'border-slate-300' }}">
                    </div>
                    @error('correo')
                        <p class="mt-1.5 flex items-start gap-1.5 text-sm font-medium text-red-600">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                    <p id="error-correo" class="mt-1.5 hidden items-start gap-1.5 text-sm font-medium text-red-600">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                        </svg>
                        <span></span>
                    </p>
                </div>

                <!-- Calificación con estrellas -->
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-slate-800">
                        Calificación <span class="text-red-500">*</span>
                    </label>

                    <!-- Input oculto que guarda el valor numérico (1-5), por defecto 5 -->
                    <input type="hidden" name="calificacion" id="calificacion" value="{{ old('calificacion', 5) }}">

                    <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-1.5" id="stars" role="radiogroup" aria-label="Calificación de 1 a 5 estrellas">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button"
                                            class="star group rounded-lg p-1 text-3xl leading-none transition-transform duration-150 hover:scale-110 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500
                                                   {{ $i <= (int) old('calificacion', 5) ? 'active text-amber-400' : 'text-slate-300' }}"
                                            data-value="{{ $i }}"
                                            aria-label="{{ $i }} {{ $i === 1 ? 'estrella' : 'estrellas' }}"
                                            aria-pressed="{{ $i <= (int) old('calificacion', 5) ? 'true' : 'false' }}">
                                        ★
                                    </button>
                                @endfor
                            </div>

                            <span id="ratingLabel" class="rounded-full bg-amber-50 px-3 py-1 text-sm font-bold text-amber-700 ring-1 ring-inset ring-amber-200">
                                {{ (int) old('calificacion', 5) }} / 5 estrellas
                            </span>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Haz clic en las estrellas para calificar el servicio.</p>
                    </div>

                    @error('calificacion')
                        <p class="mt-1.5 flex items-start gap-1.5 text-sm font-medium text-red-600">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                    <p id="error-calificacion" class="mt-1.5 hidden items-start gap-1.5 text-sm font-medium text-red-600">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                        </svg>
                        <span></span>
                    </p>
                </div>

                <!-- Comentarios -->
                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="comentarios" class="block text-sm font-semibold text-slate-800">
                            Comentarios <span class="font-normal text-slate-400">(opcional)</span>
                        </label>
                        <span id="contadorComentarios" class="text-xs font-medium text-slate-400">0 / 500</span>
                    </div>
                    <textarea id="comentarios" name="comentarios" rows="4" maxlength="500"
                              placeholder="Cuéntanos qué te pareció el servicio, qué podemos mejorar..."
                              class="w-full resize-y rounded-xl border bg-white px-4 py-3 text-sm text-slate-900 placeholder-slate-400 shadow-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10
                                     {{ $errors->has('comentarios') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/10' : 'border-slate-300' }}">{{ old('comentarios') }}</textarea>
                    @error('comentarios')
                        <p class="mt-1.5 flex items-start gap-1.5 text-sm font-medium text-red-600">
                            <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                    <p id="error-comentarios" class="mt-1.5 hidden items-start gap-1.5 text-sm font-medium text-red-600">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                        </svg>
                        <span></span>
                    </p>
                </div>

                <!-- Botón enviar -->
                <div class="pt-1">
                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/25 transition hover:bg-blue-700 focus:outline-none focus-visible:ring-4 focus-visible:ring-blue-500/30 active:scale-[.99]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                        </svg>
                        Enviar opinión
                    </button>
                </div>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-slate-400">
            Los datos se validan tanto en el navegador como en el servidor para garantizar su integridad.
        </p>
    </main>

    <!-- Modal de confirmación (backend: session('registrado')) -->
    <div id="modalConfirmacion"
         role="dialog" aria-modal="true" aria-labelledby="modalTitle"
         class="fixed inset-0 z-50 {{ session('registrado') ? 'flex' : 'hidden' }} items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
        <div class="modal-enter w-full max-w-md rounded-2xl border border-slate-200 bg-white p-7 text-center shadow-2xl">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                </svg>
            </div>
            <h2 id="modalTitle" class="mt-4 text-xl font-extrabold text-slate-900">¡Opinión registrada!</h2>
            <p class="mt-2 text-sm text-slate-600">
                Tu reseña se guardó correctamente. Gracias por ayudarnos a mejorar el servicio.
            </p>
            <div class="mt-6 flex flex-col gap-2.5 sm:flex-row">
                <a href="{{ route('encuestas.create') }}"
                   class="inline-flex flex-1 items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-blue-700">
                    Registrar otra
                </a>
                <a href="{{ route('encuestas.index') }}"
                   class="inline-flex flex-1 items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Ver listado
                </a>
            </div>
        </div>
    </div>

    <!-- Modal de errores de validación frontend (reemplaza alert del navegador) -->
    <div id="modalValidacion"
         role="alertdialog" aria-modal="true" aria-labelledby="modalValidacionTitle"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm">
        <div class="modal-enter w-full max-w-md rounded-2xl border border-slate-200 bg-white p-7 text-center shadow-2xl">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-red-600">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                </svg>
            </div>
            <h2 id="modalValidacionTitle" class="mt-4 text-xl font-extrabold text-slate-900">
                Revisa los datos ingresados
            </h2>
            <p id="modalValidacionMensaje" class="mt-2 text-sm text-slate-600">
                Hay campos que necesitan tu atención antes de enviar:
            </p>
            <ul id="modalValidacionLista" class="mt-4 space-y-1.5 rounded-xl bg-red-50 p-3 text-left text-sm font-medium text-red-700 ring-1 ring-inset ring-red-100"></ul>
            <button type="button" id="btnCerrarValidacion"
                    class="mt-6 inline-flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-slate-800">
                Entendido
            </button>
        </div>
    </div>

    <script>
        // 1. Selector de estrellas
        const stars = document.querySelectorAll('.star');
        const inputCalificacion = document.getElementById('calificacion');
        const ratingLabel = document.getElementById('ratingLabel');

        function pintarEstrellas(valor) {
            stars.forEach(s => {
                const v = parseInt(s.dataset.value, 10);
                const activa = v <= valor;
                s.classList.toggle('text-amber-400', activa);
                s.classList.toggle('text-slate-300', !activa);
                s.classList.toggle('active', activa);
                s.setAttribute('aria-pressed', activa ? 'true' : 'false');
            });
            inputCalificacion.value = valor;
            ratingLabel.textContent = `${valor} / 5 estrellas`;
        }

        stars.forEach(star => {
            star.addEventListener('click', () => {
                pintarEstrellas(parseInt(star.dataset.value, 10));
            });
        });

        // 2. Contador de caracteres de comentarios
        const comentarios = document.getElementById('comentarios');
        const contador = document.getElementById('contadorComentarios');
        function actualizarContador() {
            contador.textContent = `${comentarios.value.length} / 500`;
            contador.classList.toggle('text-red-500', comentarios.value.length >= 500);
        }
        comentarios.addEventListener('input', actualizarContador);
        actualizarContador();

        // 3. Manejo de errores frontend personalizados (sin alert)
        const modalValidacion = document.getElementById('modalValidacion');
        const modalValidacionLista = document.getElementById('modalValidacionLista');
        const btnCerrarValidacion = document.getElementById('btnCerrarValidacion');

        function mostrarErrorCampo(idError, mensaje) {
            const p = document.getElementById(idError);
            if (!p) return;
            const span = p.querySelector('span');
            if (span) span.textContent = mensaje;
            p.classList.remove('hidden');
            p.classList.add('flex');
        }

        function limpiarErrorCampo(idError, inputEl) {
            const p = document.getElementById(idError);
            if (p) {
                p.classList.add('hidden');
                p.classList.remove('flex');
            }
            if (inputEl) {
                inputEl.classList.remove('border-red-400', 'focus:border-red-500', 'focus:ring-red-500/10');
                inputEl.classList.add('border-slate-300');
            }
        }

        function marcarErrorInput(inputEl) {
            if (!inputEl) return;
            inputEl.classList.remove('border-slate-300');
            inputEl.classList.add('border-red-400', 'focus:border-red-500', 'focus:ring-red-500/10');
        }

        function abrirModalValidacion(errores) {
            modalValidacionLista.innerHTML = '';
            errores.forEach(err => {
                const li = document.createElement('li');
                li.textContent = `• ${err}`;
                modalValidacionLista.appendChild(li);
            });
            modalValidacion.classList.remove('hidden');
            modalValidacion.classList.add('flex');
        }

        function cerrarModalValidacion() {
            modalValidacion.classList.add('hidden');
            modalValidacion.classList.remove('flex');
        }

        btnCerrarValidacion.addEventListener('click', cerrarModalValidacion);
        modalValidacion.addEventListener('click', (e) => {
            if (e.target === modalValidacion) cerrarModalValidacion();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modalValidacion.classList.contains('hidden')) {
                cerrarModalValidacion();
            }
        });

        // Limpiar errores al escribir/cambiar
        const inputNombre = document.getElementById('nombre');
        const inputCorreo = document.getElementById('correo');
        inputNombre.addEventListener('input', () => limpiarErrorCampo('error-nombre', inputNombre));
        inputCorreo.addEventListener('input', () => limpiarErrorCampo('error-correo', inputCorreo));
        comentarios.addEventListener('input', () => limpiarErrorCampo('error-comentarios', comentarios));
        stars.forEach(s => s.addEventListener('click', () => limpiarErrorCampo('error-calificacion', null)));

        // 4. Validación al enviar
        const form = document.getElementById('formEncuesta');
        form.addEventListener('submit', function (e) {
            const nombre = inputNombre.value.trim();
            const correo = inputCorreo.value.trim();
            const cal = parseInt(inputCalificacion.value, 10);
            const comentarioVal = comentarios.value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            const errores = [];

            // Limpiar errores previos
            limpiarErrorCampo('error-nombre', inputNombre);
            limpiarErrorCampo('error-correo', inputCorreo);
            limpiarErrorCampo('error-calificacion', null);
            limpiarErrorCampo('error-comentarios', comentarios);

            if (!nombre) {
                errores.push('El nombre es obligatorio.');
                mostrarErrorCampo('error-nombre', 'El nombre es obligatorio.');
                marcarErrorInput(inputNombre);
            } else if (nombre.length > 255) {
                errores.push('El nombre no puede superar los 255 caracteres.');
                mostrarErrorCampo('error-nombre', 'El nombre no puede superar los 255 caracteres.');
                marcarErrorInput(inputNombre);
            }

            if (!correo) {
                errores.push('El correo electrónico es obligatorio.');
                mostrarErrorCampo('error-correo', 'El correo electrónico es obligatorio.');
                marcarErrorInput(inputCorreo);
            } else if (!emailRegex.test(correo) || correo.length > 255) {
                errores.push('Ingresa un correo electrónico válido (máximo 255 caracteres).');
                mostrarErrorCampo('error-correo', 'Ingresa un correo electrónico válido (máximo 255 caracteres).');
                marcarErrorInput(inputCorreo);
            }

            if (isNaN(cal) || cal < 1 || cal > 5) {
                errores.push('La calificación debe ser entre 1 y 5 estrellas.');
                mostrarErrorCampo('error-calificacion', 'La calificación debe ser entre 1 y 5 estrellas.');
            }

            if (comentarioVal.length > 500) {
                errores.push('Los comentarios no pueden superar los 500 caracteres.');
                mostrarErrorCampo('error-comentarios', 'Los comentarios no pueden superar los 500 caracteres.');
                marcarErrorInput(comentarios);
            }

            if (errores.length > 0) {
                e.preventDefault();
                abrirModalValidacion(errores);
                if (!nombre || nombre.length > 255) inputNombre.focus();
                else if (!correo || !emailRegex.test(correo)) inputCorreo.focus();
                return;
            }
        });

        // 5. Modal de confirmación (backend session('registrado'))
        const modalConfirmacion = document.getElementById('modalConfirmacion');
        function cerrarModalConfirmacion() {
            modalConfirmacion.classList.add('hidden');
            modalConfirmacion.classList.remove('flex');
        }
        if (modalConfirmacion && !modalConfirmacion.classList.contains('hidden')) {
            modalConfirmacion.addEventListener('click', (e) => {
                if (e.target === modalConfirmacion) cerrarModalConfirmacion();
            });
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalConfirmacion && !modalConfirmacion.classList.contains('hidden')) {
                cerrarModalConfirmacion();
            }
        });
    </script>
</body>
</html>