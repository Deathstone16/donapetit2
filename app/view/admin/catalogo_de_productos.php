<?php
$e = static fn($v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$campo = 'mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm';
?>
<section class="py-8">
    <h1 class="text-2xl font-bold">Catalogo de productos</h1>
    <p class="mb-4 text-sm text-slate-600">Los donantes eligen de esta lista.</p>

    <form method="post" action="index.php?controller=Producto&action=guardarCatalogo" class="mb-6 grid gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:grid-cols-4 sm:items-end">
        <input type="hidden" name="id" value="<?php echo (int)($editar['id_producto'] ?? 0); ?>">
        <label class="text-sm font-medium">Nombre
            <input name="nombre" maxlength="80" required value="<?php echo $e($editar['nom_producto'] ?? ''); ?>" class="<?php echo $campo; ?>">
        </label>
        <label class="text-sm font-medium">Categoria
            <select name="categoria" required class="<?php echo $campo; ?>">
                <option value="">Seleccionar</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo ($editar['categoria_id'] ?? null) === $c['id'] ? 'selected' : ''; ?>><?php echo $e($c['nombre']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label class="text-sm font-medium">Unidad
            <select name="unidad" required class="<?php echo $campo; ?>">
                <option value="">Seleccionar</option>
                <?php foreach ($unidades as $u): ?>
                    <option value="<?php echo $e($u['abreviatura']); ?>" <?php echo ($editar['unidad'] ?? '') === $u['abreviatura'] ? 'selected' : ''; ?>><?php echo $e($u['nombre_unidad']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700"><?php echo $editar ? 'Guardar cambios' : 'Agregar'; ?></button>
    </form>

    <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                <tr><th class="px-4 py-3">Nombre</th><th class="px-4 py-3">Categoria</th><th class="px-4 py-3">Unidad</th><th class="px-4 py-3 text-right">Acciones</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php foreach ($productos as $p): ?>
                    <tr>
                        <td class="px-4 py-3"><?php echo $e($p['nom_producto']); ?></td>
                        <td class="px-4 py-3"><?php echo $e($p['categoria']); ?></td>
                        <td class="px-4 py-3"><?php echo $e($p['unidad']); ?></td>
                        <td class="px-4 py-3 text-right">
                            <a class="mr-3 text-amber-600 hover:underline" href="index.php?controller=Producto&action=catalogo&id=<?php echo (int)$p['id_producto']; ?>">Editar</a>
                            <form class="inline" method="post" action="index.php?controller=Producto&action=eliminarCatalogo" onsubmit="return confirm('Eliminar del catalogo?')">
                                <input type="hidden" name="id" value="<?php echo (int)$p['id_producto']; ?>">
                                <button class="text-red-600 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
