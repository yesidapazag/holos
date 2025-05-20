<?php

use App\Livewire\Administracion\Rol;
use App\Livewire\Administracion\Usuario;
use App\Livewire\Configuracion\Cargo;
use App\Livewire\Configuracion\Departamento;
use App\Livewire\Configuracion\Profesion;
use App\Livewire\Configuracion\Servicio;
use App\Livewire\Inicio;
use App\Livewire\Perfil;
use App\Livewire\Permiso\FormSolicitud;
use App\Livewire\Permiso\MisPermisos;
use App\Livewire\Permiso\Solicitud;
use Illuminate\Support\Facades\Route;
use App\Livewire\Cie10\Cie10;
use App\Livewire\Configuracion\SubServicio;
use App\Livewire\AnexoTelefonico\Anexo;
use App\Livewire\Campana\Campana;
/*------ticket---*/
use App\Livewire\Tickets\Ticket;
use App\Livewire\Tickets\Listar as TicketListar;

/*OTM */
use App\Livewire\Otm\Listado as OtmListado;
use App\Livewire\Otm\FormOtm;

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

Route::get('/', function () {
    return view('welcome');
});
Route::get('/test-db', function () {
    return config('database.connections');
});

/* Route::get('excel', function(){
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="myfile.xlsx"');
    header('Cache-Control: max-age=0');

    $spreadsheet = new Spreadsheet();
    $activeWorksheet = $spreadsheet->getActiveSheet();
    $activeWorksheet->setCellValue('A1', 'Hello World !');

    $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save('php://output');
}); */

Route::get('permiso/solicita', FormSolicitud::class)->name('permiso.solicita');
Route::get('cie10', Cie10::class)->name('cie10');
Route::get('anexo', Anexo::class)->name('anexo');
Route::get('campana', Campana::class)->name('campana');

Route::group(['middleware'=> 'auth'],function() {
    Route::get('perfil', Perfil::class)->name('perfil');

    Route::get('inicio', Inicio::class)->name('inicio');
    
    Route::prefix('rol')->group(function () {
        Route::get('general', App\Livewire\Rol\General::class)->name('rol.general');
        Route::get('administracion', App\Livewire\Rol\Administracion::class)->name('rol.administracion');
        Route::get('variacion-rol', App\Livewire\Rol\VariacionRol::class)->name('rol.variacionrol');

        Route::get('pdf/{idRol}', [App\Http\Controllers\RolController::class, 'pdf'])->name('rol.pdf');
        Route::get('general-xlsx/', [App\Http\Controllers\RolController::class, 'generalXls'])->name('rol.general-xlsx');
        Route::get('general-pdf/', [App\Http\Controllers\RolController::class, 'generalPdf'])->name('rol.general-pdf');
        Route::get('resumen/', [App\Http\Controllers\RolController::class, 'resumenRol'])->name('rol.resumen');
    });
    Route::prefix('configuracion')->group(function () {
        Route::get('departamento', Departamento::class)->name('configuracion.departamento');
        Route::get('servicio', Servicio::class)->name('configuracion.servicio');
        Route::get('profesion', Profesion::class)->name('configuracion.profesion');
        Route::get('cargo', Cargo::class)->name('configuracion.cargo');
        Route::get('subServicio', SubServicio::class)->name('configuracion.sub-servicio');
        Route::get('ups', App\Livewire\Configuracion\Ups::class)->name('configuracion.ups');
        Route::get('servicio', App\Livewire\Configuracion\Servicio::class)->name('configuracion.servicio');
        Route::get('sistema', App\Livewire\Configuracion\Sistema::class)->name('configuracion.sistema');
    });

    Route::prefix('administracion')->group(function () {
        Route::get('usuario', Usuario::class)->name('administracion.usuario');
        Route::get('rol', Rol::class)->name('administracion.rol');
        Route::get('almacen', App\Livewire\Administracion\Almacen::class)->name('administracion.almacen');
    });

    Route::prefix('permiso')->group(function () {
        Route::get('solicitud', Solicitud::class)->name('permiso.solicitud');
        Route::get('mis-permisos', MisPermisos::class)->name('permiso.mis-permisos');
        Route::get('mis-permisos-pdf/', [App\Http\Controllers\PermisoController::class, 'misPermisosPdf'])
            ->name('permiso.mis-permisos-pef');
    });

    Route::prefix('ticket')->group(function () {
        Route::get('ticket', Ticket::class)->name('ticket.ticket');
        Route::get('listar', TicketListar::class)->name('ticket.listar');
    });

    Route::prefix('asistencia')->group(function () {
        Route::get('mis-marcaciones', App\Livewire\Asistencia\MisMarcaciones::class)->name('asistencia.mis-marcaciones');
        Route::get('registros', App\Livewire\Asistencia\Registros::class)->name('asistencia.registros');
        Route::get('buscar-marcaciones', App\Livewire\Asistencia\BuscarMarcaciones::class)
            ->name('asistencia.buscar-marcaciones');
    });

    Route::prefix('empleado')->group(function () {
        Route::get('buscar', [App\Http\Controllers\EmpleadoController::class, 'buscarEmpleado'])->name('empleado.buscar');
        Route::get('search', [App\Http\Controllers\EmpleadoController::class, 'searchEmployee'])->name('empleado.search');
    });

    Route::prefix('producto')->group(function () {
        Route::get('buscar', [App\Http\Controllers\ProductoController::class, 'buscarProducto'])->name('producto.buscar');
        Route::get('search', [App\Http\Controllers\ProductoController::class, 'searchProducto'])->name('producto.search');
    });

    Route::prefix('equipo')->group(function () {
        Route::get('buscar', [App\Http\Controllers\EquipoController::class, 'buscarEquipoServicio'])->name('equipo.buscar');
    });

    Route::prefix('otm-actividad')->group(function () {
        Route::get('actividades', App\Livewire\Actividad\Listado::class)->name('otmactividad.actividades');
        Route::get('otm', OtmListado::class)->name('otmactividad.otm');
        Route::get('otm-pdf/{idOtm}', [App\Http\Controllers\OtmController::class, 'pdf'])->name('otmactividad.otmpdf');
        Route::get('otm-registro/{idOtm?}', App\Livewire\Otm\Registro::class)->name('otmactividad.registro');
    });

    Route::prefix('almacen')->group(function () {
        Route::get('equipo', App\Livewire\Almacen\Equipo::class)->name('almacen.equipo');
        Route::get('productos', App\Livewire\Almacen\Producto::class)->name('almacen.productos');
        Route::get('entradas', App\Livewire\Almacen\Entradas::class)->name('almacen.entradas');
        Route::get('salidas', App\Livewire\Almacen\Salidas::class)->name('almacen.salidas');
        Route::get('conversion', App\Livewire\Almacen\Conversion::class)->name('almacen.conversion');
        Route::get('movimiento/pdf/{idMovimiento}', [App\Http\Controllers\MovimientoController::class, 'pdf'])->name('almacen.movimiento.pdf');
    });
    Route::prefix('reportes')->group(function () {
        Route::get('almacen', App\Livewire\Reportes\Almacen\General::class)->name('reportes.almacen');
    });
    
});