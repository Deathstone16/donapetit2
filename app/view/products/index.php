<?php
$e = static fn($v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<section class="py-8">
    <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Mis productos</h1>
            <p class="text-sm text-slate-600">Lo que tenes disponible para donar.</p>
        </div>
        <a href="index.php?controller=Producto&action=create" class="rounded-lg bg-emerald-600 px-4 py-2 text-center text-white shadow hover:bg-emerald-700">Cargar producto</a>
    </header>

    <?php if ($sinUbicacion): ?>
        <p class="mb-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Todavia no guardaste tu ubicacion, asi que no apareces en el mapa.
            <a class="font-semibold underline" href="index.php?controller=Map&action=index">Guardarla ahora</a>
        </p>
    <?php endif; ?>

    <?php if (!$items): ?>
        <p class="rounded-lg border border-slate-200 bg-white px-4 py-6 text-sm text-slate-600">No cargaste productos todavia.</p>
    <?php else: ?>
        <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                    <tr><th class="px-4 py-3">Producto</th><th class="px-4 py-3">Categoria</th><th class="px-4 py-3">Cantidad</th><th class="px-4 py-3">Vence</th><th class="px-4 py-3">Descripcion</th><th class="px-4 py-3 text-right">Acciones</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td class="px-4 py-3 font-medium"><?php echo $e($item['nombre']); ?></td>
                            <td class="px-4 py-3"><?php echo $e($item['categoria']); ?></td>
                            <td class="px-4 py-3"><?php echo $e($item['cantidad'] . ' ' . $item['unidad']); ?></td>
                            <td class="px-4 py-3"><?php echo $item['fecha_vencimiento'] ? $e(date('d/m/Y', strtotime($item['fecha_vencimiento']))) : '-'; ?></td>
                            <td class="px-4 py-3"><?php echo $e($item['descripcion']); ?></td>
                            <td class="px-4 py-3 text-right">
                                <a class="mr-3 text-amber-600 hover:underline" href="index.php?controller=Producto&action=edit&id=<?php echo (int)$item['id_stock']; ?>">Editar</a>
                                <form class="inline" method="post" action="index.php?controller=Producto&action=destroy" onsubmit="return confirm('Eliminar producto?')">
                                    <input type="hidden" name="id" value="<?php echo (int)$item['id_stock']; ?>">
                                    <button class="text-red-600 hover:underline">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
