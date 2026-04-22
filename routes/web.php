<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\ConvocatoriaController;
use App\Http\Controllers\RespuestaController;
use App\Http\Controllers\WhatsAppController;
use App\Http\Controllers\JugadorController;
use App\Http\Controllers\CrudController;
use App\Http\Controllers\DocumentosController;
use App\Http\Controllers\EditarController;
use App\Http\Controllers\EntrenadorController;
use App\Http\Controllers\FamiliarController;
use App\Http\Controllers\HabilidadesController;
use App\Http\Controllers\InsertarController;
use App\Http\Controllers\Jugador1Controller;
use App\Http\Controllers\ListaContactosController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PartidoController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PruebaController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\InscripcionesController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\InscripcionNavidadController;
use App\Http\Controllers\InscripcionSBController;
use App\Http\Controllers\AutorizacionController;


use App\Models\Documento;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', [HomeController::class, 'mantenimiento'])->name('home');

Route::get('/', [HomeController::class, 'index'])->name('inicio');

Route::get('/equipo/{id}', [HomeController::class, 'verEquipo'])->name('equipo.ver');


//Perfil
Route::get('/perfil/{user}', [PerfilController::class, 'index'])->name('perfil');
Route::post('/perfil-update', [PerfilController::class, 'updatePerfil'])->name('perfil.update');


//Registro

Route::get('/registro', [RegistroController::class, 'index'])->name('registro.index');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');


//Login
Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'store'])->name('login.store')->middleware('guest');
Route::post('/login/seleccionar-jugador', [LoginController::class, 'seleccionarJugador'])->name('login.seleccionarJugador');

//Cerrar Sesion
Route::get('/logout', [LoginController::class, 'destroy'])->name('logout');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// Route::get('/crud',[CrudController::class,'store'])->name('crud.store');


//Seleccion de Entrenador o Familiar
Route::view('/selector', 'login.selector')->name('selector');

//Familiar
Route::get('/familiar/{equipo_id}', [FamiliarController::class, 'index'])->name('familiar.index')->middleware('role:familiar','verified');

//Entrenador



//Rutas para el consejos de Angel hacia los entrenadores
Route::get('/entrenador/recomendaciones', [EntrenadorController::class, 'indexRecomendaciones'])
    ->name('entrenador-recomendaciones');


//Acordarme de añadir parametro equipo para limitar la entrada a cada uno del equipo
Route::get('/entrenador/{equipo_id}', [EntrenadorController::class, 'index'])->name('entrenador.index')->middleware('role:entrenador');


//Contactos-info
Route::get('/entrenador/contacto/{id}', [EntrenadorController::class, 'show'])->name('contacto.show')->middleware('role:entrenador');
Route::post('/contacto/{id}', [ListaContactosController::class, 'editarNombre'])->name('contacto.editarNombre')->middleware('role:entrenador');

/*
//Jugador
Route::get('/jugadores', [JugadorController::class, 'index'])->name('jugadores.index');
Route::put('/jugadores/{id}', [JugadorController::class, 'update']);
Route::delete('/jugadores/{id}', [JugadorController::class, 'destroy']);
Route::post('/jugadores', [JugadorController::class, 'store']);


Route::get('/jugadores',[Jugador1Controller::class,'index'])->name('jugadores.jugador');
Route::get('/jugadores/create',[Jugador1Controller::class,'create'])->name('jugadores.create');
*/


//En contacto

// Route::get('/whatsapp', [WhatsAppController::class, 'redirigirContacto'])->name('whatsapp');
Route::get('/contacto', [ContactoController::class, 'show'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'send'])->name('contacto.enviar');

//Politicas
Route::view('/avisolegal', 'politicas.aviso_legal')->name('aviso_legal');
Route::view('/privacidad', 'politicas.privacidad')->name('privacidad');
Route::view('/cookeis', 'politicas.cookeis')->name('cookeis');


//Lista de Contactos
Route::get('/listacontactos', [ListaContactosController::class, 'index'])->name('contactos.index');


//habilidades

Route::get('/habilidades/{equipo}', [HabilidadesController::class, 'index'])->name('habilidades')->middleware('role:entrenador');
Route::post('actualizarjugador/{id}', [HabilidadesController::class, 'actualizar'])->name('actualizar-jugador')->middleware('role:entrenador');


Route::get('/editarjugador/{id}', [EditarController::class, 'index'])->name('editar-jugador')->middleware('role:entrenador');


//Foro
Route::get('/foro/{equipo}', [PostController::class, 'index'])->name('lista-post')->middleware('auth');

Route::get('/postear', [PostController::class, 'postear'])->name('postear')->middleware('auth');

Route::post('/guardar-post', [PostController::class, 'guardar'])->name('guardar-post')->middleware('auth');

Route::get('/datospost/{id}', [PostController::class, 'datos'])->name('datos-post')->middleware('auth');


Route::post('/enviarRespuestas', [PostController::class, 'enviarRespuestas'])->name('enviar_respuestas');



//Convocatoria

Route::get('/vista/{equipo}', [PlayerController::class, 'mostrarVista'])->name('mostrar-vista')->middleware('role:entrenador');
Route::post('/guardar-convocatoria', [PlayerController::class, 'guardarConvocatoria'])->name('guardar-convocatoria')->middleware('role:entrenador');


//Asistencia

Route::get('/asistencia/{equipo}/{mes}', [AsistenciaController::class, 'index'])->name('asistencia')->middleware('role:entrenador');
Route::post('/asistencia/{id}', [AsistenciaController::class, 'guardar'])->name('actualizar-asistencia')->middleware('role:entrenador');
Route::post('/asistencia/actualizar-todas', [AsistenciaController::class, 'actualizarTodas'])
    ->name('actualizar-todas-asistencias');



//Partidos
Route::get('/detalles-partido/{id}', [PartidoController::class, 'index'])->name('detalles-partido')->middleware('auth');

Route::get('/lista-partidos/{equipo}', [PartidoController::class, 'listar'])->name('lista-partidos')->middleware('auth');


//Listado de Archivos
Route::get('/documentos/{id}', [DocumentosController::class, 'index'])->name('documentos')->middleware('auth');

Route::get('/insertar_documento', [DocumentosController::class, 'documentos'])->name('insertar_documento.index')->middleware('auth');
Route::post('/insertardocumento', [DocumentosController::class, 'insertar2'])->name('insertar.documento')->middleware('auth');

Route::get('/eliminar-documento/{id}', [DocumentosController::class, 'eliminarArchivo2'])
    ->name('eliminar.documento')->middleware('auth');



//Crud de Archivos
Route::get('/crud', [CrudController::class, 'index'])->name('crud')->middleware('role:entrenador');
Route::get('/crud-propio/{creador}', [CrudController::class, 'propio'])->name('crud-propio')->middleware('auth');

//Insertar Archivos
Route::get('/insertar', [InsertarController::class, 'index'])->name('insertar.index')->middleware('auth');

Route::post('/insertarsubir', [InsertarController::class, 'insertar'])->name('insertar.subir')
    ->middleware('auth');

Route::get('/eliminar-archivo/{id}', [InsertarController::class, 'eliminarArchivo'])
    ->name('eliminar.archivo')->middleware('auth');


// Peticion de ropa

Route::get('/jugadors/validar', [JugadorController::class, 'validarNSerie'])->name('jugadors.validar');
Route::post('/jugadors/validar', [JugadorController::class, 'procesarNSerie'])->name('jugadors.procesar');
Route::get('/jugadors/create/{user}', [JugadorController::class, 'create'])->name('jugadors.create');
Route::post('/jugadors/store', [JugadorController::class, 'store'])->name('jugadors.store');

Route::post('/enviar-nserie', [JugadorController::class, 'enviar'])->name('enviar.nserie');



Route::get('/seleccionar/inscripciones', [InscripcionesController::class, 'validarNSerie'])->name('jugadors.validar.ins');
Route::post('/inscripcion/index', [InscripcionesController::class, 'procesarNSerie'])->name('jugadors.procesar.ins');
Route::get('/inscripcion', [InscripcionesController::class, 'create'])
    ->name('jugadors.create.ins');
Route::post('/jugadors/store/ins', [InscripcionesController::class, 'store'])->name('jugadors.store.ins');

Route::post('/enviar-nserie/ins', [InscripcionesController::class, 'enviar'])->name('enviar.nserie.ins');

Route::get('/jugadors/create/ins/nueva', [InscripcionesController::class, 'createNueva'])
    ->name('jugadors.create.ins.nueva');
    
    
    //CAMPUS Navidad
    Route::get('/campus-navidad/inscripcion', [InscripcionNavidadController::class, 'index'])->name('campus-navidad');
    Route::post('/campus-navidad/inscripcion/guardar', [InscripcionNavidadController::class, 'guardar'])->name('inscripcion.navidad');
    
    
    //CAMPUS SB
    Route::get('/campus-semana-blanca/edad', [InscripcionSBController::class, 'seleccionarEdad'])
    ->name('campus-sb-edad');
    Route::get('/campus-semana-blanca/inscripcion', [InscripcionSBController::class, 'index'])
        ->name('campus-semana-blanca');
    
    Route::post('/campus-semana-blanca/inscripcion/guardar', [InscripcionSBController::class, 'guardar'])
        ->name('inscripcion.sb');
    







Route::group(['middleware' => 'admin'], function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin-inicio')->middleware('auth');

    Route::get('/admin_users', [AdminController::class, 'users'])->name('admin-users')->middleware('auth');
    Route::get('/crear_vista', [AdminController::class, 'crearUsuarioIndex'])->name('crearUsuarioIndex')->middleware('auth');
    Route::post('/crear_store', [AdminController::class, 'crearUsuarioStore'])->name('crearUsuarioStore')->middleware('auth');
    Route::get('/editar_vista/{id}', [AdminController::class, 'editarUsuarioIndex'])->name('editarUsuarioIndex')->middleware('auth');
    Route::post('/editar_store', [AdminController::class, 'editarUsuarioStore'])->name('editarUsuarioStore')->middleware('auth');
    Route::get('/eliminar/{id}', [AdminController::class, 'eliminarUsuario'])->name('eliminarUsuario')->middleware('auth');

    Route::get('/admin_jugadores', [AdminController::class, 'jugadores'])->name('admin-jugadores')->middleware('auth');
    Route::get('/crear_jugador', [AdminController::class, 'crearJugadorIndex'])->name('crearJugadorIndex')->middleware('auth');
    Route::post('/guardar_jugador', [AdminController::class, 'crearJugadorStore'])->name('crearJugadorStore')->middleware('auth');
    Route::get('/editar_jugador/{id}', [AdminController::class, 'editarJugadorIndex'])->name('editarJugadorIndex')->middleware('auth');
    Route::post('/actualizar_jugador', [AdminController::class, 'editarJugadorStore'])->name('editarJugadorStore')->middleware('auth');
    Route::get('/eliminar_jugador/{id}', [AdminController::class, 'eliminarJugador'])->name('eliminarJugador')->middleware('auth');
    Route::get('/exportar-inscripciones', [AdminController::class, 'exportarCsv'])->name('exportarCsv')->middleware('auth');
    Route::get('/exportar-jugadores', [AdminController::class, 'exportarJugadoresCsv'])->name('exportarJugadoresCsv')->middleware('auth');
        Route::get('/exportar-pedidos', [AdminController::class, 'exportarPedidos'])->name('exportarPedidos')->middleware('auth');
    
    
    Route::get('/admin/inscripciones', [AdminController::class, 'inscripciones'])->name('admin-inscripciones');





    Route::get('/admin_equipos', [AdminController::class, 'equipos'])->name('admin-equipos')->middleware('auth');
    Route::get('/crear_equipo', [AdminController::class, 'crearEquipoIndex'])->name('crearEquipoIndex')->middleware('auth');
    Route::post('/guardar_equipo', [AdminController::class, 'crearEquipoStore'])->name('crearEquipoStore')->middleware('auth');
    Route::get('/editar_equipo/{id}', [AdminController::class, 'editarEquipoIndex'])->name('editarEquipoIndex')->middleware('auth');
    Route::post('/actualizar_equipo', [AdminController::class, 'editarEquipoStore'])->name('editarEquipoStore')->middleware('auth');
    Route::get('/eliminar_equipo/{id}', [AdminController::class, 'eliminarEquipo'])->name('eliminarEquipo')->middleware('auth');




    Route::get('/admin_horarios_previo', [AdminController::class, 'horarios_pre'])->name('admin-horarios-prev')->middleware('auth');
    Route::post('/admin_horarios', [AdminController::class, 'horarios'])->name('admin-horarios')->middleware('auth');
    Route::get('/crear_horario/{id}', [AdminController::class, 'crearHorarioIndex'])->name('crearHorarioIndex')->middleware('auth');
    Route::post('/guardar_horario/{id}', [AdminController::class, 'crearHorarioStore'])->name('crearHorarioStore')->middleware('auth');
    Route::get('/editar_horario/{id}', [AdminController::class, 'editarHorarioIndex'])->name('editarHorarioIndex')->middleware('auth');
    Route::post('/actualizar_horario', [AdminController::class, 'editarHorarioStore'])->name('editarHorarioStore')->middleware('auth');
    Route::get('/eliminar_horario/{id}', [AdminController::class, 'eliminarHorario'])->name('eliminarHorario')->middleware('auth');


    Route::get('/admin_doc', [AdminController::class, 'documentos'])->name('admin-doc')->middleware('auth');
    Route::get('/crear_doc', [AdminController::class, 'crearDocIndex'])->name('crearDocIndex')->middleware('auth');
    Route::post('/guardar_doc', [AdminController::class, 'crearDocStore'])->name('crearDocStore')->middleware('auth');
    Route::get('/editar_doc/{id}', [AdminController::class, 'editarDocIndex'])->name('editarDocIndex')->middleware('auth');
    Route::post('/actualizar_doc', [AdminController::class, 'editarDocStore'])->name('editarDocStore')->middleware('auth');
    Route::get('/eliminar_doc/{id}', [AdminController::class, 'eliminarDoc'])->name('eliminarDoc')->middleware('auth');


    Route::get('/admin_partidos', [AdminController::class, 'indexPartidos'])->name('admin-partidos')->middleware('auth');
    Route::get('/crear_partidos', [AdminController::class, 'crearPartidoIndex'])->name('crearPartidoIndex')->middleware('auth');
    Route::post('/guardar_partidos', [AdminController::class, 'crearPartidoStore'])->name('crearPartidoStore')->middleware('auth');
    Route::get('/editar_partidos/{id}', [AdminController::class, 'editarPartidoIndex'])->name('editarPartidoIndex')->middleware('auth');
    Route::post('/actualizar_partidos', [AdminController::class, 'editarPartidoStore'])->name('editarPartidoStore')->middleware('auth');
    Route::get('/eliminar_partidos/{id}', [AdminController::class, 'eliminarPartido'])->name('eliminarPartido')->middleware('auth');


    Route::get('/admin_posts', [AdminController::class, 'indexPosts'])->name('admin-posts')->middleware('auth');
    Route::get('/eliminar_posts/{id}', [AdminController::class, 'eliminarPost'])->name('eliminarPost')->middleware('auth');
    
    Route::get('/admin/imgs', [AdminController::class, 'indexImgs'])->name('admin-imgs');
        
    // Ruta para eliminar una imagen (debes crear el método eliminarImg en AdminController)
    Route::get('/admin/imgs/eliminar/{id}', [AdminController::class, 'eliminarImg'])->name('eliminarImg');
    
    // Ruta para la vista de crear una nueva imagen (debes crear este método en AdminController)
    Route::get('/admin/imgs/crear', [AdminController::class, 'crearImgIndex'])->name('crearImgIndex');
    
    // Ruta para guardar la imagen (debes crear el método en AdminController)
    Route::post('/admin/imgs/guardar', [AdminController::class, 'guardarImg'])->name('guardarImg');
    
    Route::patch('/admin/imgs/{id}/update-status', [AdminController::class, 'updateStatus'])->name('updateImgStatus');

    Route::post('/usuario-crear', [AdminController::class, 'userStore'])->name('user.store')->middleware('auth');
    
    
    
    //Mejoras
    
    Route::get('/admin_mejoras', [AdminController::class, 'indexMejoras'])->name('admin-mejoras')->middleware('auth');
    
    Route::get('/admin/control-estados', [AdminController::class, 'estados'])->name('admin-estados');
    Route::get('/admin/angel/entrenamientos', [AdminController::class, 'angelentrenamientos'])->name('admin-entrenamientos');
    Route::get('/admin/angel/competiciones', [AdminController::class, 'angelcompeticiones'])->name('admin-competiciones');
    

    //Consejos Director Deportivo
    Route::get('/admin/consejos', [AdminController::class, 'indexConsejos'])->name('admin-consejos');
    Route::post('/admin/consejos', [AdminController::class, 'storeConsejo'])->name('admin-consejos.store');
    
    //Preinscripciones
    Route::get('/admin_preins', [AdminController::class, 'preinscripciones'])->name('admin-preins')->middleware('auth');
    
    Route::get('orders', [AdminController::class, 'orders'])->name('admin-orders');
    Route::delete('orders/{order}', [AdminController::class, 'deleteOrder'])->name('admin-orders.delete');
    Route::patch('orders/{order}/complete', [AdminController::class, 'markOrderCompleted'])
    ->name('markOrderCompleted');
    
    
    Route::get('products', [AdminController::class, 'products'])->name('admin-products');
    Route::get('products/crear', [AdminController::class, 'crearProducto'])->name('crearProducto');
    Route::post('products/guardar', [AdminController::class, 'guardarProducto'])->name('guardarProducto');
    Route::get('products/editar/{id}', [AdminController::class, 'editarProducto'])->name('editarProducto');
    Route::put('products/actualizar/{id}', [AdminController::class, 'actualizarProducto'])->name('actualizarProducto');
    Route::delete('products/eliminar/{id}', [AdminController::class, 'eliminarProducto'])->name('eliminarProducto');
    
    
    
    //campus-navidad
    Route::get('/admin/pagos-navidad', [AdminController::class, 'pagosNavidad'])->name('admin.pagos.navidad');
    
    Route::patch('/admin/pagos-navidad/{id}', [AdminController::class, 'actualizarPagoNavidad'])->name('admin.pagos.navidad.actualizar');
    
    Route::get('/admin/pagos-navidad/csv', [AdminController::class, 'exportarResumenNavidadCSV'])
    ->name('admin.pagos.navidad.csv');
    
    // Campus Semana Blanca
    Route::get('/admin/inscripciones-sb', [AdminController::class, 'inscripcionesSB'])
        ->name('admin.inscripciones.sb');
    
    Route::patch('/admin/inscripciones-sb/{id}', [AdminController::class, 'actualizarPagoSB'])
        ->name('admin.inscripciones.sb.actualizar');
    
    Route::get('/admin/inscripciones-sb/csv', [AdminController::class, 'exportarResumenPorActividadCSV'])
        ->name('admin.inscripciones.sb.csv');


    //porcentaje de tiros
    Route::get('/admin/tiros-sb', [AdminController::class, 'tirosSB'])
        ->name('admin.tiros.sb');
    
    Route::get('/admin/tiros-sb/{id}', [AdminController::class, 'editarTirosSB'])
        ->name('admin.tiros.sb.edit');
    
    Route::post('/admin/tiros-sb/{id}', [AdminController::class, 'guardarTirosSB'])
        ->name('admin.tiros.sb.update');



});



//Tienda online

Route::get('/tienda', [StoreController::class, 'index'])->name('store.index');
Route::post('/carrito/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/carrito', [CartController::class, 'show'])->name('cart.show');


// Mostrar formulario de datos antes de pagar
Route::get('/checkout', [CartController::class, 'checkoutForm'])->name('checkout.form');

// Enviar datos y redirigir a Stripe
Route::post('/checkout', [CartController::class, 'processCheckout'])->name('checkout.process');

// Página de confirmación de pago
Route::get('/checkout/success', [CartController::class, 'success'])->name('checkout.success');

// Eliminar producto del carrito
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');



//Autorizaciones


Route::post('/autorizacion', [AutorizacionController::class, 'store'])
    ->name('autorizacion.store');





require __DIR__ . '/auth.php';
