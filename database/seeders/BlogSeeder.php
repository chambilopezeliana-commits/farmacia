<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $posts = [
            [
                'title' => 'Cómo protegemos los datos de tu farmacia',
                'slug' => 'como-protegemos-los-datos-de-tu-farmacia',
                'excerpt' => 'En Farmacia Vital nos tomamos la seguridad en serio. Conoce nuestra ingeniería alineada a OWASP, control de acceso por roles y respaldos automáticos.',
                'body' => "La información de tu farmacia (facturas, inventario, cuentas por cobrar) es uno de los activos más valiosos de tu negocio. Por eso, cada componente de Farmacia Vital se construye pensando en protegerla.\n\n## Cifrado en reposo y en tránsito\n\nTodas las comunicaciones entre tu dispositivo y nuestros servidores viajan cifradas. En la nube, tus datos se almacenan cifrados, por lo que incluso el acceso físico a los servidores no expone tu información.\n\n## Control de acceso por roles\n\nCada miembro de tu equipo accede solo a lo que necesita: el cajero maneja tu punto de venta, el administrador gestiona inventario y reportes, y las decisiones sensibles quedan protegidas.\n\n## Respaldos automáticos\n\nTu información se respalda de forma continua y en múltiples ubicaciones. Si algo sale mal, puedes restablecer todo sin perder ningún registro.\n\n## Auditoría de movimientos\n\nRegistramos cada entrada y salida de inventario, factura y cambio de datos. Sabrás exactamente quién hizo qué y cuándo.",
                'image_url' => 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&w=1200&q=75',
                'author' => 'Equipo Farmacia Vital',
                'category' => 'Seguridad',
                'read_minutes' => 6,
            ],
            [
                'title' => 'Top 10 software para farmacias en 2026: comparativa honesta',
                'slug' => 'top-10-software-para-farmacias-2026',
                'excerpt' => 'Facturación con impuestos, inventario por lotes, integración WhatsApp y nube: comparamos las principales opciones para que elijas con información clara.',
                'body' => "Elegir el software correcto para tu farmacia puede ahorrarte horas cada semana y miles de bolivianos al año. Aquí comparamos lo esencial que debes evaluar.\n\n## Lo que toda farmacia necesita\n\nFacturación rápida con código de barras, control de inventario por lotes, alertas de vencimiento y stock bajo, gestión de proveedores y reportes de ganancia diaria.\n\n1. **Facturación** rápida con código de barras.\n2. **Inventario** por lotes con trazabilidad (FEFO).\n3. **Alertas** de vencimiento y stock bajo.\n4. **Reportes** de ganancia diaria.\n\n## Facturación y cumplimiento fiscal\n\nEl software debe generar facturas listas para tus obligaciones fiscales sin pasos extra. La automatización de impuestos evita errores costosos al facturar.\n\n## Inventario por lotes (FEFO)\n\nVender primero lo que vence primero evita pérdidas por caducidad. Busca herramientas con trazabilidad por lote y alertas automáticas.\n\n## Nube, WhatsApp y soporte\n\nAcumula clientes que quieren su factura por WhatsApp, accesos desde el móvil y un soporte que responde cuando lo necesitas: esos son los diferenciadores reales.",
                'image_url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=75',
                'author' => 'Equipo Farmacia Vital',
                'category' => 'Comparativas',
                'read_minutes' => 8,
            ],
            [
                'title' => 'Errores de facturación que le cuestan dinero a tu farmacia',
                'slug' => 'errores-de-facturacion-que-cuestan-dinero',
                'excerpt' => 'Muchas farmacias siguen facturando con tarifas incorrectas y dejando pasar descuentos. Conoce los errores más comunes y cómo evitarlos.',
                'body' => "La facturación es el corazón de la farmacia: por ella entra y sale dinero. Repasamos los errores que más cuestan y cómo el software elimina cada uno.\n\n## Tarifas y descuentos mal aplicados\n\nLlevar los precios actualizados en papel o en hojas de cálculo es una receta para el error. Un sistema centralizado aplica la tarifa correcta y los descuentos vigentes a cada SKU.\n\n## Impuestos calculados a mano\n\nCalcular impuestos manualmente abre la puerta a errores en cada factura. La automatización garantiza la tasa correcta en cada línea de venta.\n\n## Fiado sin control\n\nLas ventas a crédito sin seguimiento generan deudas que nunca se cobran. Un libro de cuentas por cobrar te muestra al instante quién debe y cuánto.\n\n## Stock que no coincide\n\nCuando el mostrador y la bodega no cuadran, pierdes ventas y credibilidad. La sincronización en tiempo real de inventario evita el desajuste.",
                'image_url' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1200&q=75',
                'author' => 'Equipo Farmacia Vital',
                'category' => 'Consejos',
                'read_minutes' => 5,
            ],
        ];

        foreach ($posts as $index => $post) {
            BlogPost::updateOrCreate(
                ['slug' => $post['slug']],
                [
                    ...$post,
                    'published' => true,
                    'published_at' => now()->subDays($index * 14 + 3)->setTime(9, 0),
                ]
            );
        }
    }
}
