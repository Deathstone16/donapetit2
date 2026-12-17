<section class="mx-auto my-10 w-full max-w-sm rounded-3xl border border-slate-200 bg-white p-8 shadow-xl">
    <h1 class="text-center text-2xl font-semibold text-slate-900">Nueva contrasena</h1>
    <form method="post" action="index.php?controller=Auth&action=guardarNueva" class="mt-6 space-y-4">
        <label class="block text-sm font-medium text-slate-700">Codigo recibido
            <input name="codigo" inputmode="numeric" maxlength="6" required class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </label>
        <label class="block text-sm font-medium text-slate-700">Contrasena nueva
            <input name="password" type="password" minlength="8" autocomplete="new-password" required class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </label>
        <p class="text-xs text-slate-500">8 caracteres o mas, una mayuscula y un punto, guion o guion bajo.</p>
        <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Guardar</button>
    </form>
</section>
