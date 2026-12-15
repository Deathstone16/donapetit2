<?php
$e = static fn($v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<section class="mx-auto max-w-2xl py-8">
    <h1 class="text-2xl font-bold">Notificaciones</h1>

    <form method="post" action="index.php?controller=Notificacion&action=guardarRadio" class="my-4 flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-white p-4">
        <label class="text-sm font-medium">Avisarme de donaciones a menos de (km)
            <input name="radio" type="number" min="0.5" max="100" step="0.5" required value="<?php echo $e($radio); ?>" class="mt-1 block w-32 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </label>
        <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white">Guardar</button>
    </form>

    <?php if (!$lista): ?>
        <p class="text-sm text-slate-600">Todavia no tenes avisos.</p>
    <?php endif; ?>
    <ul class="space-y-3">
        <?php foreach ($lista as $aviso): ?>
            <li class="rounded-xl border p-4 <?php echo $aviso['leida'] ? 'border-slate-200 bg-white' : 'border-emerald-300 bg-emerald-50'; ?>">
                <p class="text-sm"><?php echo $e($aviso['mensaje']); ?></p>
                <p class="mt-1 text-xs text-slate-500">
                    <?php echo $e(date('d/m/Y H:i', strtotime($aviso['create_at']))); ?> ·
                    <a class="text-emerald-700 underline" href="index.php?controller=Map&action=negocio&id=<?php echo (int)$aviso['id_donante']; ?>">Ver productos</a>
                </p>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
