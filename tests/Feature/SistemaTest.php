<?php

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Reparacion;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

beforeEach(fn () => $this->seed());

function conSesion()
{
    return test()->withSession(['sessionnombre' => 'Alexis', 'sessionid' => 1]);
}

function datosVenta(array $productos): array
{
    return ['cliente_id' => 1, 'empleado_id' => 1, 'descripcion' => 'Prueba', 'productos' => $productos];
}

// Todas las rutas del sistema menos las del login
function rutasProtegidas(string $soloCon = ''): array
{
    $publicas = ['login', 'valida', 'cerrarsession', 'recuperar', 'restaurar', 'nueva_password', 'guardar_password'];

    return collect(Route::getRoutes())
        ->filter(fn ($r) => str_starts_with($r->getActionName(), 'App\\') && ! in_array($r->getName(), $publicas))
        ->filter(fn ($r) => str_contains($r->getActionName(), $soloCon))
        ->map(fn ($r) => [$r->methods()[0], str_replace('{id}', '1', $r->uri())])
        ->values()->all();
}

test('sin sesión todas las rutas mandan al login', function () {
    $rutas = rutasProtegidas();
    expect(count($rutas))->toBeGreaterThan(50);

    foreach ($rutas as [$metodo, $url]) {
        $this->call($metodo, $url)->assertRedirect(route('login'));
    }
    expect(Venta::count())->toBe(100)->and(Usuario::count())->toBe(100);
});

test('un usuario eliminado ya no puede seguir usando su sesión', function () {
    $usuario = Usuario::where('rol', 'vendedor')->first();
    $usuario->delete();
    $this->withSession(['sessionnombre' => 'X', 'sessionid' => $usuario->id])->get('/clientes')->assertRedirect(route('login'));
});

test('las pantallas cargan con sesión', function (string $url) {
    conSesion()->get($url)->assertOk();
})->with([
    '/principal', '/usuarios', '/alta_usuario', '/usuario_detalle/1', '/editar_usuario/1', '/pdf_usuarios', '/usuarios_export',
    '/clientes', '/clientes/alta_cliente', '/clientes/detalle_cliente/1', '/clientes/modificar_cliente/1', '/clientes/pdf_clientes', '/clientes/clientes_export',
    '/empleados', '/empleados/alta_empleado', '/empleados/detalle_empleado/1', '/empleados/editar_empleado/1', '/empleados/empleados_pdf', '/empleados/empleados_export',
    '/productos', '/productos/alta_producto', '/productos/producto_detalles/1', '/productos/producto_editar/1', '/productos/productos_pdf', '/productos/productos_export',
    '/ventas', '/ventas/alta_venta', '/ventas/detalle_venta/1', '/ventas/modificar_venta/1', '/ventas/ventas_pdf', '/ventas/ventas_export',
    '/categorias', '/categorias/alta_categoria', '/categorias/editar_categoria/1',
    '/reparaciones', '/reparaciones/alta_reparacion', '/reparaciones/detalle_reparacion/1', '/reparaciones/editar_reparacion/1', '/reparaciones/reparaciones_pdf', '/reparaciones/reparaciones_export',
]);

test('un id que no existe da 404', function (string $url) {
    conSesion()->get($url)->assertNotFound();
})->with(['/usuario_detalle/9999', '/clientes/detalle_cliente/9999', '/empleados/detalle_empleado/9999', '/productos/producto_detalles/9999', '/ventas/detalle_venta/9999']);

test('no se muestran contraseñas', function (string $url) {
    conSesion()->get($url)->assertDontSee('$2y$', false);
})->with(['/usuarios', '/usuario_detalle/1']);

test('entra con la contraseña correcta y no con otra', function () {
    $this->post('/valida', ['email' => 'maria.lopez@example.com', 'password' => 'mala'])->assertRedirect(route('login'));
    $this->post('/valida', ['email' => 'maria.lopez@example.com', 'password' => '12345'])
        ->assertRedirect(route('principal'))->assertSessionHas('sessionnombre', 'María López');
});

test('bloquea el login después de 5 intentos fallidos', function () {
    foreach (range(1, 5) as $i) {
        $this->post('/valida', ['email' => 'maria.lopez@example.com', 'password' => 'mala']);
    }
    $this->post('/valida', ['email' => 'maria.lopez@example.com', 'password' => '12345'])->assertRedirect(route('login'));
});

test('los formularios vacíos no se guardan', function (string $url) {
    conSesion()->post($url, [])->assertSessionHasErrors();
})->with(['/guardar_usuario', '/clientes/guardar_cliente', '/empleados/guardar_empleado', '/productos/guardar_producto', '/ventas/guardar_venta', '/categorias/guardar_categoria', '/reparaciones/guardar_reparacion']);

test('no se repite el correo pero sí se puede editar el propio usuario', function () {
    $datos = ['nombre' => 'Otra', 'usuario' => 'otra', 'email' => 'maria.lopez@example.com', 'password' => 'secreta123', 'rol' => 'vendedor'];
    conSesion()->post('/guardar_usuario', $datos)->assertSessionHasErrors('email');

    $maria = Usuario::where('email', 'maria.lopez@example.com')->first();
    conSesion()->put('/usuario_editado', ['id' => $maria->id, 'nombre' => 'María L.', 'usuario' => 'mlopez', 'email' => $maria->email, 'rol' => 'administrador'])
        ->assertSessionHasNoErrors();
    expect($maria->fresh()->nombre)->toBe('María L.');
});

test('una venta guarda sus productos y descuenta existencias', function () {
    Producto::find(1)->update(['cantidad' => 5, 'precio' => 100]);
    Producto::find(2)->update(['cantidad' => 5, 'precio' => 50.50]);

    conSesion()->post('/ventas/guardar_venta', datosVenta([
        ['producto_id' => 1, 'cantidad' => 2], ['producto_id' => 2, 'cantidad' => 1],
    ]))->assertSessionHasNoErrors();

    $venta = Venta::latest('id')->first();
    expect($venta->folio)->toBe('V-0101')
        ->and($venta->total())->toEqual(250.50)
        ->and(Producto::find(1)->cantidad)->toEqual(3);

    // Si después cambia el precio, la venta conserva el suyo al editarla
    Producto::find(1)->update(['precio' => 999]);
    conSesion()->put('/ventas/venta_modificada', ['id' => $venta->id] + datosVenta([['producto_id' => 1, 'cantidad' => 4]]))
        ->assertSessionHasNoErrors();
    expect($venta->fresh()->total())->toEqual(400)
        ->and(Producto::find(1)->cantidad)->toEqual(1)
        ->and(Producto::find(2)->cantidad)->toEqual(5);

    // Al eliminar la venta se regresan las existencias
    conSesion()->delete("/ventas/venta_eliminada/{$venta->id}");
    expect(Producto::find(1)->cantidad)->toEqual(5);
});

test('no se vende más de lo que hay ni se guarda la venta a medias', function () {
    Producto::find(1)->update(['cantidad' => 5]);
    Producto::find(2)->update(['cantidad' => 1]);

    conSesion()->post('/ventas/guardar_venta', datosVenta([
        ['producto_id' => 1, 'cantidad' => 1], ['producto_id' => 2, 'cantidad' => 2],
    ]))->assertSessionHasErrors('productos');

    expect(Venta::count())->toBe(100)->and(Producto::find(1)->cantidad)->toEqual(5);
});

test('no se borra un cliente con ventas', function () {
    $id = Venta::first()->cliente_id;
    conSesion()->delete("/clientes/eliminar_cliente/$id")->assertRedirect(route('clientes'))->assertSessionHas('error');
    expect(Cliente::find($id))->not->toBeNull();
});

test('pedir recuperación no cambia la contraseña y el enlace sirve una sola vez', function () {
    $email = 'juan.perez@example.com';
    $clave = fn () => Usuario::where('email', $email)->value('password');

    $this->post('/restaurar', ['email' => $email])->assertRedirect(route('login'));
    expect(Hash::check('12345', $clave()))->toBeTrue()
        ->and(DB::table('password_reset_tokens')->where('email', $email)->exists())->toBeTrue();

    // El enlace del correo usa APP_URL aunque la petición venga con otro dominio
    config(['app.url' => 'http://sipro.test']);
    $this->post('http://otro.test/restaurar', ['email' => $email]);
    $correo = Mail::mailer()->getSymfonyTransport()->messages()->last()->getOriginalMessage()->getHtmlBody();
    expect($correo)->toContain('http://sipro.test/nueva_password/')->not->toContain('otro.test');

    $token = Str::random(64);
    DB::table('password_reset_tokens')->where('email', $email)->update(['token' => hash('sha256', $token)]);
    $this->get("/nueva_password/$token?email=$email")->assertOk();
    $datos = ['email' => $email, 'password' => 'nuevaclave1', 'password_confirmation' => 'nuevaclave1'];

    $this->post('/guardar_password', $datos + ['token' => 'falso'])->assertRedirect(route('recuperar'));
    expect(Hash::check('12345', $clave()))->toBeTrue();

    $this->post('/guardar_password', $datos + ['token' => $token])->assertRedirect(route('login'));
    expect(Hash::check('nuevaclave1', $clave()))->toBeTrue();
    $this->post('/guardar_password', $datos + ['token' => $token])->assertRedirect(route('recuperar'));
});

test('un vendedor no puede entrar a usuarios ni borrarlos', function () {
    $vendedor = Usuario::where('rol', 'vendedor')->first();
    $sesion = ['sessionnombre' => $vendedor->nombre, 'sessionid' => $vendedor->id];

    $rutas = rutasProtegidas('UsuariosController');
    expect(count($rutas))->toBe(9);
    foreach ($rutas as [$metodo, $url]) {
        $this->withSession($sesion)->call($metodo, $url, ['id' => $vendedor->id, 'rol' => 'administrador'])->assertRedirect(route('principal'));
    }
    $this->withSession($sesion)->get('/principal')->assertDontSee(route('usuarios'));

    expect(Usuario::find(1))->not->toBeNull()->and($vendedor->fresh()->rol)->toBe('vendedor');
});

test('el administrador no puede quitarse su propio rol', function () {
    $admin = Usuario::find(1);
    conSesion()->put('/usuario_editado', ['id' => 1, 'nombre' => 'Alexis', 'usuario' => $admin->usuario, 'email' => $admin->email, 'rol' => 'vendedor']);
    expect($admin->fresh()->rol)->toBe('administrador');
});

test('no se borra una categoría con productos', function () {
    conSesion()->delete('/categorias/eliminar_categoria/1')->assertSessionHas('error');
    expect(Categoria::find(1))->not->toBeNull();
});

test('se registra una reparación y se cambia su estado', function () {
    $datos = ['cliente_id' => 1, 'empleado_id' => 1, 'equipo' => 'Laptop', 'falla' => 'No enciende', 'estado' => 'Recibido', 'costo' => 300];
    conSesion()->post('/reparaciones/guardar_reparacion', $datos)->assertSessionHasNoErrors();

    $reparacion = Reparacion::latest('id')->first();
    expect($reparacion->folio)->toBe('R-0041');

    conSesion()->put('/reparaciones/reparacion_editada', ['id' => $reparacion->id, 'estado' => 'Entregado'] + $datos)->assertSessionHasNoErrors();
    expect($reparacion->fresh()->estado)->toBe('Entregado');

    conSesion()->post('/reparaciones/guardar_reparacion', ['estado' => 'Inventado'] + $datos)->assertSessionHasErrors('estado');
});

test('un enlace de recuperación vencido no sirve', function () {
    $email = 'juan.perez@example.com';
    DB::table('password_reset_tokens')->insert(['email' => $email, 'token' => hash('sha256', 'abc'), 'created_at' => now()->subMinutes(61)]);
    $this->post('/guardar_password', ['token' => 'abc', 'email' => $email, 'password' => 'nuevaclave1', 'password_confirmation' => 'nuevaclave1'])
        ->assertRedirect(route('recuperar'));
    expect(Hash::check('12345', Usuario::where('email', $email)->value('password')))->toBeTrue();
});

test('la recuperación acepta máximo 5 solicitudes por minuto', function () {
    foreach (range(1, 5) as $i) {
        $this->post('/restaurar', ['email' => 'juan.perez@example.com'])->assertRedirect(route('login'));
    }
    $this->post('/restaurar', ['email' => 'juan.perez@example.com'])->assertRedirect(route('recuperar'));
});

test('un texto que empieza con = no rompe los reportes de Excel', function () {
    Cliente::query()->update(['nombre' => '=SUM(', 'telefono' => '=(']);
    DB::table('empleados')->update(['nombre' => '=SUM(']);
    Producto::query()->update(['producto' => '=SUM(', 'serie' => '=(']);
    Reparacion::query()->update(['falla' => '=SUM(', 'equipo' => '=(']);
    Usuario::query()->update(['nombre' => '=SUM(']);

    foreach (['/clientes/clientes_export', '/empleados/empleados_export', '/productos/productos_export', '/ventas/ventas_export', '/reparaciones/reparaciones_export', '/usuarios_export'] as $url) {
        conSesion()->get($url)->assertOk();
    }
});

test('los folios no se repiten aunque se borre la última venta', function () {
    Producto::find(1)->update(['cantidad' => 10]);
    $datos = datosVenta([['producto_id' => 1, 'cantidad' => 1]]);
    conSesion()->post('/ventas/guardar_venta', $datos);
    $venta = Venta::latest('id')->first();
    expect($venta->folio)->toBe('V-0101');
    conSesion()->delete("/ventas/venta_eliminada/{$venta->id}");
    conSesion()->post('/ventas/guardar_venta', $datos);
    expect(Venta::latest('id')->first()->folio)->toBe('V-0102');
});

test('datos con forma rara se rechazan sin error 500', function () {
    foreach (['abc', ['k' => ['producto_id' => 1, 'cantidad' => 0]], [['producto_id' => [1], 'cantidad' => 1]]] as $productos) {
        conSesion()->from('/ventas/alta_venta')->followingRedirects()
            ->post('/ventas/guardar_venta', ['cliente_id' => 1, 'empleado_id' => 1, 'productos' => $productos])->assertOk();
    }
    expect(Venta::count())->toBe(100);
});

test('editar un producto no pisa las existencias que cambiaron', function () {
    $p = Producto::find(1);
    $p->update(['cantidad' => 3]);
    $datos = ['id' => 1, 'categoria_id' => $p->categoria_id, 'producto' => 'Nuevo', 'serie' => 'S', 'caracteristicas' => 'C', 'cantidad' => 5, 'precio' => 10];

    conSesion()->put('/productos/producto_editado', $datos + ['cantidad_anterior' => 5])->assertSessionHas('error');
    expect($p->fresh()->cantidad)->toEqual(3);
    conSesion()->put('/productos/producto_editado', $datos + ['cantidad_anterior' => 3])->assertSessionHas('exito');
    expect($p->fresh()->cantidad)->toEqual(5);
});

test('si al modificar no alcanza un producto, la venta queda como estaba', function () {
    $venta = Venta::with('detalles')->first();
    $antes = [$venta->total(), $venta->detalles->count(), Producto::sum('cantidad')];

    conSesion()->put('/ventas/venta_modificada', ['id' => $venta->id] + datosVenta([['producto_id' => 1, 'cantidad' => 99999]]))
        ->assertSessionHasErrors('productos');

    $venta = Venta::with('detalles')->find($venta->id);
    expect([$venta->total(), $venta->detalles->count(), Producto::sum('cantidad')])->toEqual($antes);
});

test('un id con forma rara se rechaza sin error 500', function (string $url) {
    conSesion()->put($url, ['id' => [1]])->assertSessionHasErrors('id');
})->with(['/usuario_editado', '/clientes/cliente_modificado', '/empleados/empleado_editado', '/productos/producto_editado', '/ventas/venta_modificada', '/categorias/categoria_editada', '/reparaciones/reparacion_editada']);

test('al modificar una venta se muestran las existencias que puede usar', function () {
    $detalle = Venta::first()->detalles->first();
    $detalle->producto->update(['cantidad' => 0]);
    conSesion()->get('/ventas/modificar_venta/'.$detalle->venta_id)->assertSee('hay '.$detalle->cantidad);
});
