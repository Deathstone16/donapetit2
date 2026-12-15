<section class="mx-auto max-w-xl py-8">
    <h1 class="text-2xl font-bold">Radio de notificaciones</h1>
    <p class="text-sm text-slate-600">Se usa para los receptores que no eligieron un radio propio.</p>
    <form method="post" action="index.php?controller=Admin&action=guardarRadio" class="mt-4 flex items-end gap-3 rounded-xl border border-slate-200 bg-white p-5">
        <label class="text-sm font-medium">Radio en km
            <input name="radio" type="number" min="0.5" max="100" step="0.5" required value="<?php echo htmlspecialchars((string)$radio, ENT_QUOTES, 'UTF-8'); ?>" class="mt-1 block w-32 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </label>
        <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white">Guardar</button>
    </form>
</section>
