<section class="mx-auto my-10 w-full max-w-sm rounded-3xl border border-slate-200 bg-white p-8 shadow-xl">
    <h1 class="text-center text-2xl font-semibold text-slate-900">Recuperar cuenta</h1>
    <p class="mt-2 text-center text-sm text-slate-500">Ingresa tu email y te enviamos un codigo.</p>
    <form method="post" action="index.php?controller=Auth&action=enviarCodigo" class="mt-6 space-y-4">
        <label class="block text-sm font-medium text-slate-700">Email
            <input name="email" type="email" required class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-900 focus:border-emerald-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
        </label>
        <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Enviar codigo</button>
    </form>
    <p class="mt-4 text-center text-sm"><a class="text-emerald-600" href="index.php?controller=Auth&action=login">Volver</a></p>
</section>
