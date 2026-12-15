<?php
$e = static fn($v): string => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<section class="mx-auto max-w-3xl py-8">
    <a href="index.php?controller=Map&action=index" class="text-sm text-emerald-700 hover:underline">Volver al mapa</a>
    <h1 class="mt-2 text-2xl font-bold"><?php echo $e($items[0]['nom_comercial']); ?></h1>
    <p class="text-sm text-slate-600">Contacto: <?php echo $e(trim($donante['telefono'] . '  ' . $donante['Email'])); ?></p>
    <table class="mt-4 min-w-full divide-y divide-slate-200 rounded-lg bg-white text-sm shadow-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
            <tr><th class="px-4 py-3">Producto</th><th class="px-4 py-3">Categoria</th><th class="px-4 py-3">Cantidad</th><th class="px-4 py-3">Vence</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-200">
            <?php foreach ($items as $item): ?>
                <tr>
                    <td class="px-4 py-3 font-medium"><?php echo $e($item['nombre']); ?></td>
                    <td class="px-4 py-3"><?php echo $e($item['categoria']); ?></td>
                    <td class="px-4 py-3"><?php echo $e($item['cantidad'] . ' ' . $item['unidad']); ?></td>
                    <td class="px-4 py-3"><?php echo $item['fecha_vencimiento'] ? $e(date('d/m/Y', strtotime($item['fecha_vencimiento']))) : '-'; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
