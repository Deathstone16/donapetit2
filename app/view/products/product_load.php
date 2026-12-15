<?php
$e = static fn($v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$campo = 'mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm';
?>
<section class="mx-auto max-w-xl py-8">
    <h1 class="text-2xl font-bold"><?php echo $item ? 'Editar producto' : 'Cargar producto'; ?></h1>
    <p class="mb-4 text-sm text-slate-600">Elegi un producto del catalogo, la cantidad y el vencimiento.</p>

    <?php if (!$catalogo): ?>
        <p class="rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800">El catalogo esta vacio. Un administrador tiene que cargar productos.</p>
    <?php else: ?>
        <form method="post" action="index.php?controller=Producto&action=<?php echo $item ? 'update' : 'store'; ?>" class="space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <?php if ($item): ?><input type="hidden" name="id" value="<?php echo (int)$item['id_stock']; ?>"><?php endif; ?>

            <label class="block text-sm font-medium">Producto
                <select name="producto" required class="<?php echo $campo; ?>">
                    <option value="">Seleccionar</option>
                    <?php foreach ($catalogo as $p): ?>
                        <option value="<?php echo (int)$p['id_producto']; ?>" <?php echo $item && (int)$item['id_producto'] === $p['id_producto'] ? 'selected' : ''; ?>>
                            <?php echo $e($p['nom_producto'] . ' (' . $p['unidad'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label class="block text-sm font-medium">Cantidad
                <input name="cantidad" type="number" min="1" max="100000" step="1" required value="<?php echo $e($item['cantidad'] ?? ''); ?>" class="<?php echo $campo; ?>">
            </label>
            <label class="block text-sm font-medium">Fecha de vencimiento
                <input name="vencimiento" type="date" min="<?php echo date('Y-m-d'); ?>" required value="<?php echo $e($item['fecha_vencimiento'] ?? ''); ?>" class="<?php echo $campo; ?>">
            </label>
            <label class="block text-sm font-medium">Comentarios (opcional)
                <textarea name="comentarios" maxlength="255" rows="3" class="<?php echo $campo; ?>"><?php echo $e($item['comentarios'] ?? ''); ?></textarea>
            </label>

            <button class="rounded-lg bg-emerald-600 px-4 py-2 font-medium text-white hover:bg-emerald-700">Guardar</button>
            <a href="index.php?controller=Producto&action=index" class="ml-3 text-sm text-slate-600 hover:underline">Cancelar</a>
        </form>
    <?php endif; ?>
</section>
