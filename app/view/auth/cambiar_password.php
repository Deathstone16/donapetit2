<?php
declare(strict_types=1);

/**
 * @var array{ok:bool,texto:string}|null $mensaje
 */
$mensaje = $mensaje ?? null;
$campos = ['actual' => 'Contrasena actual', 'nueva' => 'Contrasena nueva', 'repetida' => 'Repetir contrasena nueva'];
?>

<section class="flex min-h-[70vh] w-full flex-col items-center justify-center py-10">
    <div class="w-full max-w-sm rounded-3xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-900/5">
        <h1 class="text-center text-2xl font-semibold text-slate-900">Cambiar contrasena</h1>

        <?php if ($mensaje): ?>
            <p class="mt-6 rounded-xl px-4 py-3 text-sm <?php echo $mensaje['ok'] ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'; ?>">
                <?php echo htmlspecialchars($mensaje['texto'], ENT_QUOTES, 'UTF-8'); ?>
            </p>
        <?php endif; ?>

        <form method="post" action="index.php?controller=Cuenta&action=guardarPassword" class="mt-6 space-y-4">
            <?php foreach ($campos as $nombre => $etiqueta): ?>
                <div>
                    <label for="<?php echo $nombre; ?>" class="text-sm font-medium text-slate-700"><?php echo $etiqueta; ?></label>
                    <input id="<?php echo $nombre; ?>" name="<?php echo $nombre; ?>" type="password" required
                        <?php echo $nombre === 'actual' ? 'autocomplete="current-password"' : 'autocomplete="new-password" minlength="8"'; ?>
                        class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500" />
                </div>
            <?php endforeach; ?>

            <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-500/30 transition hover:bg-indigo-700">
                Guardar
            </button>
        </form>
    </div>
</section>
