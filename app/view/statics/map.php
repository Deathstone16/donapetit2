<?php
$mapDataJson = htmlspecialchars((string)json_encode($mapConfig, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
?>
<section class="mx-auto flex w-full max-w-5xl flex-col gap-6 py-8" id="donapp-map" data-map-config="<?php echo $mapDataJson; ?>">
    <header>
        <h1 class="text-3xl font-semibold text-slate-900">Mapa de donantes</h1>
        <p class="mt-2 text-sm text-slate-500">Negocios con productos disponibles cerca tuyo. Ajusta el radio de busqueda.</p>
    </header>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl lg:col-span-2">
            <div id="map" class="relative z-0 h-96 w-full rounded-2xl bg-slate-100"></div>
            <form method="post" action="index.php?controller=Map&action=guardarUbicacion" id="form-ubicacion" class="mt-4">
                <input type="hidden" name="latitud">
                <input type="hidden" name="longitud">
                <button type="button" id="usar-ubicacion" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Usar mi ubicacion actual</button>
                <p id="estado-ubicacion" class="mt-2 text-sm text-slate-500">
                    <?php echo $mapConfig['tieneUbicacion'] ? 'El mapa muestra tu ubicacion guardada.' : 'Todavia no guardaste tu ubicacion: sin ella no se calculan distancias.'; ?>
                </p>
            </form>
        </div>

        <aside class="flex flex-col gap-4">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl">
                <label for="radius" class="text-lg font-semibold">Radio: <span id="radius-value"></span></label>
                <input type="range" id="radius" class="mt-3 w-full accent-emerald-500">
            </div>
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xl">
                <h2 class="text-lg font-semibold">Negocios</h2>
                <ul class="mt-4 space-y-3" id="business-list"></ul>
            </div>
        </aside>
    </div>
</section>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>#map * { transition: none }</style>
<script defer src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script defer src="/donapetit2/public/assets/js/map_explorer.js"></script>
