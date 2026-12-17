<?php
declare(strict_types=1);

/**
 * @var string|null $action
 * @var string|null $loginUrl
 */
$action = $action ?? '#';
$loginUrl = $loginUrl ?? '#';
?>

<section class="flex min-h-[70vh] w-full flex-col items-center justify-center py-12">
    <div class="w-full max-w-xl rounded-3xl border border-slate-200 bg-white p-10 shadow-xl shadow-slate-900/5">
        <div class="flex flex-col items-center text-center">
            <div class="mb-6 h-16 w-16 rounded-2xl bg-emerald-100">
                <span class="sr-only">Logo DonAppetit</span>
                <img src="/donapetit2/public/assets/img/logo-don.png" alt="Logo DonAppetit" class="h-full w-full object-contain" />
            </div>
            <h1 class="text-2xl font-semibold text-slate-900">DonAppetit</h1>
            <p class="mt-1 text-sm text-slate-500">Crear nueva cuenta</p>
        </div>


        <form method="post" action="<?php echo htmlspecialchars($action, ENT_QUOTES, 'UTF-8'); ?>" class="mt-8 space-y-5">
            <!-- Ubicacion del navegador (si la persona la permite) -->
            <input type="hidden" name="latitud" id="latitud">
            <input type="hidden" name="longitud" id="longitud">

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="text-sm font-medium text-slate-700" for="username">Nombre de usuario</label>
                    <input id="username" name="username" type="text" required
                        class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                </div>
                <div class="sm:col-span-2">
                    <label class="text-sm font-medium text-slate-700" for="email">Email</label>
                    <input id="email" name="email" type="email" required autocomplete="email"
                        class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                </div>
                <div class="sm:col-span-2">
                    <label class="text-sm font-medium text-slate-700" for="password">Contrasena</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" minlength="8" title="Una mayuscula y un punto, guion o guion bajo"
                        class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                </div>
            </div>

            <div class="border-t border-slate-200 pt-5">
                <h2 class="text-sm font-semibold text-slate-700">Direccion fisica</h2>
                <div class="mt-4 grid gap-5 sm:grid-cols-2">
                    <?php foreach (['calle' => ['Calle', 50, true, 'sm:col-span-2'], 'numero' => ['Numero', 6, true, ''], 'piso' => ['Piso (opcional)', 10, false, ''], 'departamento' => ['Departamento (opcional)', 10, false, ''], 'entre_calles' => ['Entre calles', 100, true, '']] as $nombre => [$etiqueta, $largo, $obligatorio, $ancho]): ?>
                        <div class="<?php echo $ancho; ?>">
                            <label class="text-sm font-medium text-slate-700" for="<?php echo $nombre; ?>"><?php echo $etiqueta; ?></label>
                            <input id="<?php echo $nombre; ?>" name="<?php echo $nombre; ?>" type="text" maxlength="<?php echo $largo; ?>" <?php echo $obligatorio ? 'required' : ''; ?>
                                class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                    <?php endforeach; ?>
                    <div class="sm:col-span-2">
                        <label class="text-sm font-medium text-slate-700" for="ciudad">Ciudad</label>
                        <input id="ciudad" name="ciudad" type="text" required
                            class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-700" for="provincia">Provincia</label>
                        <input id="provincia" name="provincia" type="text" required
                            class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                    </div>
                    <div>
                        <label class="text-sm font-medium text-slate-700" for="codigo_postal">Codigo postal</label>
                        <input id="codigo_postal" name="codigo_postal" type="text" required
                            class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                    </div>
                </div>
            </div>

            <fieldset class="space-y-3">
                <legend class="text-sm font-semibold text-slate-700">Rol en la plataforma</legend>
                <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    <input type="radio" name="rol" value="donante" required class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" />
                    Donante
                </label>
                <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    <input type="radio" name="rol" value="receptor" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500" />
                    Receptor
                </label>
            </fieldset>

            <?php
            $grupos = [
                'contacto' => ['telefono' => ['Telefono', 50]],
                'donante' => ['nom_comercial' => ['Nombre comercial', 255], 'CUIT' => ['CUIT', 20]],
                'receptor' => [
                    'nom_institucion' => ['Nombre de la institucion', 255],
                    'num_renacom' => ['Numero de RENACOM', 50],
                    'responsable' => ['Responsable', 50],
                ],
            ];
            ?>
            <?php foreach ($grupos as $grupo => $campos): ?>
                <fieldset class="space-y-4" data-grupo="<?php echo $grupo; ?>">
                    <?php foreach ($campos as $nombre => [$etiqueta, $largo]): ?>
                        <div>
                            <label class="text-sm font-medium text-slate-700" for="<?php echo $nombre; ?>"><?php echo $etiqueta; ?></label>
                            <input id="<?php echo $nombre; ?>" name="<?php echo $nombre; ?>" type="text" maxlength="<?php echo $largo; ?>" required
                                class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                        </div>
                    <?php endforeach; ?>
                </fieldset>
            <?php endforeach; ?>

            <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-md shadow-indigo-500/30 transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400">
                Registrarse
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Ya tienes cuenta?
            <a href="<?php echo htmlspecialchars($loginUrl, ENT_QUOTES, 'UTF-8'); ?>" class="font-semibold text-emerald-600 hover:text-emerald-700">
                Inicia sesion
            </a>
        </p>
    </div>
</section>

<script>
// Muestra solo los campos del rol elegido; los ocultos no se envian ni se exigen.
function mostrarCamposDelRol() {
    var elegido = document.querySelector('input[name="rol"]:checked');
    ['donante', 'receptor'].forEach(function (rol) {
        var grupo = document.querySelector('[data-grupo="' + rol + '"]');
        var activo = !!elegido && elegido.value === rol;
        grupo.hidden = !activo;
        grupo.disabled = !activo;
    });
}
document.querySelectorAll('input[name="rol"]').forEach(function (radio) {
    radio.addEventListener('change', mostrarCamposDelRol);
});
mostrarCamposDelRol();

if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(function (pos) {
        document.getElementById('latitud').value = pos.coords.latitude;
        document.getElementById('longitud').value = pos.coords.longitude;
    }, function (err) {
        console.warn('No se pudo obtener la ubicacion:', err.message);
    });
}
</script>
