<x-layouts.marketing>
    <x-slot name="title">Política de privacidad | {{ config('site.brand') }}</x-slot>

    <section class="relative overflow-hidden pt-16">
        <div class="relative mx-auto max-w-3xl px-4 py-16 text-center sm:px-6 lg:px-8">
            <p class="eyebrow justify-center">Política de privacidad</p>
            <h1 class="mt-5 font-display text-[42px] font-bold leading-[1.05] sm:text-[54px]">Tus datos, protegidos por diseño</h1>
            <p class="mx-auto mt-6 max-w-md text-[16px] leading-relaxed text-[#58727d]">Última actualización: agosto de 2026.</p>
        </div>
    </section>

    <section class="mx-auto max-w-3xl px-4 pb-20 sm:px-6 lg:px-8">
        <div class="card-soft prose-site rounded-2xl p-10">
            <h2>1. Información que recopilamos</h2>
            <p>Recopilamos tu nombre, correo electrónico y, cuando eliges compartirlo, tu número de teléfono y los datos de tu farmacia. Esta información nos permite crearte una cuenta y brindarte el servicio.</p>

            <h2>2. Uso de la información</h2>
            <p>Utilizamos tu información para configurar tu cuenta, brindarte soporte, enviarte notificaciones relevantes y, si así lo prefieres, nuestra newsletter con novedades y consejos.</p>

            <h2>3. Respaldo y seguridad</h2>
            <p>Los datos de tu farmacia (inventario, facturas y estados financieros) se almacenan en la nube con cifrado, respaldos automáticos y control de acceso basado en roles. Solo las personas autorizadas dentro de tu equipo acceden a tu cuenta.</p>

            <h2>4. Compartir información</h2>
            <p>No vendemos tu información a terceros. Solo compartimos datos con proveedores de infraestructura (almacenamiento y correo) necesarios para operar el servicio, siempre bajo acuerdos de confidencialidad.</p>

            <h2>5. Tus derechos</h2>
            <p>Puedes solicitar en cualquier momento una copia, rectificación o eliminación de tus datos escribiéndonos a <a href="{{ config('site.contact.email_href') }}" class="font-bold text-[#f2835d]">{{ config('site.contact.email') }}</a>.</p>

            <h2>6. Contacto</h2>
            <p>Si tienes dudas sobre esta política, escríbenos a <a href="{{ config('site.contact.email_href') }}" class="font-bold text-[#f2835d]">{{ config('site.contact.email') }}</a> o llámanos al <a href="{{ config('site.contact.phone_href') }}" class="font-bold text-[#f2835d]">{{ config('site.contact.phone') }}</a>.</p>
        </div>
    </section>
</x-layouts.marketing>