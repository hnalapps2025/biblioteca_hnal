<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visor: {{ $libro->title }} | {{ config('app.name') }}</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- PDF.js -->
    <script src="/vendor/pdfjs/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = '/vendor/pdfjs/pdf.worker.min.js';
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        #canvas-container {
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
        }
        /* Marca de agua institucional dinámica sobre el canvas */
        .watermark-overlay {
            position: absolute;
            inset: 0;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            align-items: center;
            opacity: 0.12;
            overflow: hidden;
            user-select: none;
        }
        .watermark-text {
            transform: rotate(-30deg);
            font-size: 1.25rem;
            font-weight: 800;
            color: #000;
            white-space: nowrap;
            letter-spacing: 0.05em;
        }
    </style>
</head>
<body class="h-full flex flex-col text-slate-100 overflow-hidden select-none" id="visor-root">

    <!-- BARRA SUPERIOR DE HERRAMIENTAS DEL VISOR -->
    <header class="bg-slate-900 border-b border-slate-800 px-4 py-2.5 flex items-center justify-between z-30 flex-shrink-0 shadow-md">
        <!-- Volver y Título -->
        <div class="flex items-center space-x-3 truncate max-w-xs sm:max-w-md lg:max-w-xl">
            <a href="{{ route('libros.show', $libro->slug) }}"
                class="p-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition flex items-center text-xs font-semibold">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span class="hidden sm:inline">Volver</span>
            </a>
            <div class="truncate">
                <h1 class="text-xs sm:text-sm font-bold text-white truncate">{{ $libro->title }}</h1>
                <p class="text-[10px] text-slate-400 truncate">Consulta Digital Protegida &bull; {{ $marcaAgua['usuario'] }}</p>
            </div>
        </div>

        <!-- CONTROLES DE PÁGINA Y NAVEGACIÓN -->
        <div class="flex items-center space-x-1 sm:space-x-2">
            <button id="btn-prev" class="p-1.5 sm:p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 disabled:opacity-30 disabled:cursor-not-allowed transition" title="Página anterior">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>

            <div class="flex items-center text-xs font-semibold text-slate-300 px-1 sm:px-2">
                <input id="page-num" type="number" min="1" value="1"
                    class="w-12 bg-slate-950 border border-slate-700 rounded-lg text-center text-xs py-1 text-white focus:outline-none focus:border-blue-500">
                <span class="mx-1 text-slate-500">/</span>
                <span id="page-count" class="text-slate-400">--</span>
            </div>

            <button id="btn-next" class="p-1.5 sm:p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 disabled:opacity-30 disabled:cursor-not-allowed transition" title="Página siguiente">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
        </div>

        <!-- CONTROLES DE ZOOM Y PANTALLA COMPLETA -->
        <div class="flex items-center space-x-1 sm:space-x-2">
            <button id="btn-zoom-out" class="p-1.5 sm:p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 transition" title="Reducir zoom">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                </svg>
            </button>

            <span id="zoom-percent" class="hidden sm:inline-block text-xs font-semibold text-slate-400 w-12 text-center">100%</span>

            <button id="btn-zoom-in" class="p-1.5 sm:p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 transition" title="Aumentar zoom">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
            </button>

            <button id="btn-fit" class="hidden md:inline-flex items-center px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition" title="Ajustar al ancho">
                Ajustar
            </button>

            <button id="btn-fullscreen" class="p-1.5 sm:p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 transition" title="Pantalla completa">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
                </svg>
            </button>

            <!-- Botón descarga rápida según Requisito 5.3 -->
            <a href="{{ route('libros.descargar', $libro->id) }}"
                class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition shadow-sm" title="Descargar copia del documento">
                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Descargar
            </a>
        </div>
    </header>

    <!-- ÁREA DE VISUALIZACIÓN DEL DOCUMENTO -->
    <main class="flex-1 overflow-auto bg-slate-950 p-4 flex justify-center items-start" id="viewport-container">
        <!-- Indicador de Carga -->
        <div id="loader" class="flex flex-col items-center justify-center py-24 space-y-4">
            <div class="w-12 h-12 border-4 border-blue-500/20 border-t-blue-500 rounded-full animate-spin"></div>
            <p class="text-sm font-semibold text-slate-400">Cargando documento protegido...</p>
        </div>

        <!-- Contenedor del Canvas con Marca de Agua -->
        <div id="canvas-container" class="hidden bg-white rounded-lg overflow-hidden relative">
            <canvas id="pdf-render"></canvas>

            <!-- Marca de agua superpuesta -->
            <div class="watermark-overlay" id="watermark-box">
                <div class="watermark-text">{{ $marcaAgua['institucion'] }} &bull; {{ $marcaAgua['correo'] }}</div>
                <div class="watermark-text">{{ $marcaAgua['usuario'] }} &bull; IP: {{ $marcaAgua['ip'] }} &bull; {{ $marcaAgua['fecha'] }}</div>
                <div class="watermark-text">{{ config('app.name') }} &bull; CONSULTA OFICIAL</div>
            </div>
        </div>
    </main>

    <!-- JAVASCRIPT DE RENDERIZADO Y CONTROL DE PDF.JS -->
    <script>
        const url = '{{ $streamUrl }}';
        let pdfDoc = null,
            pageNum = 1,
            pageRendering = false,
            pageNumPending = null,
            scale = 1.25,
            canvas = document.getElementById('pdf-render'),
            ctx = canvas.getContext('2d'),
            container = document.getElementById('canvas-container'),
            loader = document.getElementById('loader'),
            pageNumInput = document.getElementById('page-num'),
            pageCountSpan = document.getElementById('page-count'),
            zoomPercentSpan = document.getElementById('zoom-percent'),
            btnPrev = document.getElementById('btn-prev'),
            btnNext = document.getElementById('btn-next');

        function renderPage(num) {
            pageRendering = true;
            btnPrev.disabled = (num <= 1);
            btnNext.disabled = (pdfDoc && num >= pdfDoc.numPages);

            pdfDoc.getPage(num).then(function(page) {
                let viewport = page.getViewport({ scale: scale });
                canvas.height = viewport.height;
                canvas.width = viewport.width;
                container.style.width = viewport.width + 'px';
                container.style.height = viewport.height + 'px';

                let renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };

                let renderTask = page.render(renderContext);

                renderTask.promise.then(function() {
                    pageRendering = false;
                    loader.classList.add('hidden');
                    container.classList.remove('hidden');

                    if (pageNumPending !== null) {
                        renderPage(pageNumPending);
                        pageNumPending = null;
                    }
                });
            });

            pageNumInput.value = num;
            zoomPercentSpan.textContent = Math.round(scale * 100) + '%';
        }

        function queueRenderPage(num) {
            if (pageRendering) {
                pageNumPending = num;
            } else {
                renderPage(num);
            }
        }

        function onPrevPage() {
            if (pageNum <= 1) return;
            pageNum--;
            queueRenderPage(pageNum);
        }

        function onNextPage() {
            if (pageNum >= pdfDoc.numPages) return;
            pageNum++;
            queueRenderPage(pageNum);
        }

        btnPrev.addEventListener('click', onPrevPage);
        btnNext.addEventListener('click', onNextPage);

        pageNumInput.addEventListener('change', function() {
            let val = parseInt(this.value);
            if (val >= 1 && val <= pdfDoc.numPages) {
                pageNum = val;
                queueRenderPage(pageNum);
            } else {
                this.value = pageNum;
            }
        });

        // Controles de zoom
        document.getElementById('btn-zoom-in').addEventListener('click', function() {
            if (scale >= 3.0) return;
            scale += 0.2;
            queueRenderPage(pageNum);
        });

        document.getElementById('btn-zoom-out').addEventListener('click', function() {
            if (scale <= 0.5) return;
            scale -= 0.2;
            queueRenderPage(pageNum);
        });

        document.getElementById('btn-fit').addEventListener('click', function() {
            let viewportWidth = document.getElementById('viewport-container').clientWidth - 60;
            if (pdfDoc) {
                pdfDoc.getPage(pageNum).then(function(page) {
                    let unscaledViewport = page.getViewport({ scale: 1.0 });
                    scale = viewportWidth / unscaledViewport.width;
                    queueRenderPage(pageNum);
                });
            }
        });

        // Pantalla completa
        document.getElementById('btn-fullscreen').addEventListener('click', function() {
            let elem = document.documentElement;
            if (!document.fullscreenElement) {
                elem.requestFullscreen().catch(err => console.log(err));
            } else {
                document.exitFullscreen();
            }
        });

        // Teclas de navegación
        window.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowRight' || e.key === 'PageDown') {
                onNextPage();
            } else if (e.key === 'ArrowLeft' || e.key === 'PageUp') {
                onPrevPage();
            }
        });

        // Carga inicial del documento
        pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
            pdfDoc = pdfDoc_;
            pageCountSpan.textContent = pdfDoc.numPages;
            pageNumInput.max = pdfDoc.numPages;
            renderPage(pageNum);
        }).catch(function(err) {
            loader.innerHTML = `
                <div class="p-6 bg-red-950/80 border border-red-800 rounded-2xl text-center max-w-md">
                    <svg class="w-12 h-12 text-red-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <h3 class="text-base font-bold text-white mb-1">No se pudo cargar el documento</h3>
                    <p class="text-xs text-red-300">El archivo digital no está disponible temporalmente o la sesión expiró.</p>
                </div>
            `;
        });
    </script>
</body>
</html>
