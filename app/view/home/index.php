<?php
$user = htmlspecialchars($userName ?? 'Usuario', ENT_QUOTES, 'UTF-8');
$tarjetas = [
    'donante' => [
        ['Cargar producto', 'Publica lo que tenes para donar, con cantidad y vencimiento.', 'Producto&action=create'],
        ['Mis productos', 'Consulta, edita o elimina lo que cargaste.', 'Producto&action=index'],
        ['Mapa', 'Guarda tu ubicacion para que te encuentren.', 'Map&action=index'],
    ],
    'receptor' => [
        ['Mapa', 'Negocios cercanos con productos disponibles.', 'Map&action=index'],
        ['Notificaciones', 'Avisos de nuevas donaciones y tu radio de interes.', 'Notificacion&action=index'],
    ],
    'admin' => [
        ['Panel', 'Resumen de los productos publicados.', 'Admin&action=principal'],
        ['Catalogo', 'Productos que pueden elegir los donantes.', 'Producto&action=catalogo'],
        ['Radio de avisos', 'Distancia general para las notificaciones.', 'Admin&action=notificationSettings'],
    ],
][$_SESSION['user']['rol'] ?? ''] ?? [];
?>
<section class="py-10 text-center">
    <h1 class="text-3xl font-extrabold text-slate-900">Bienvenido <span class="italic"><?php echo $user; ?></span></h1>
    <p class="mt-3 text-slate-600">Menos desperdicio de alimentos: supermercados y comedores conectados.</p>
</section>
<section class="mx-auto grid max-w-4xl gap-6 py-4 md:grid-cols-3">
    <?php foreach ($tarjetas as [$titulo, $texto, $ruta]): ?>
        <a href="index.php?controller=<?php echo $ruta; ?>" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm hover:border-emerald-400">
            <h2 class="text-lg font-semibold text-slate-900"><?php echo $titulo; ?></h2>
            <p class="mt-2 text-sm text-slate-600"><?php echo $texto; ?></p>
        </a>
    <?php endforeach; ?>
</section>
