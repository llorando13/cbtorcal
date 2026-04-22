<!-- Users List Table -->
<div class="w-100 h-px-100">
    <!-- resources/views/livewire/usuarios/usuarios-index.blade.php -->

    <!-- Modal de confirmación de eliminación de usuario -->
    @if($confirmingUserDeletion)
      <div class="modal-dialog modal-dialog-centered w-px-500">
        <div class="modal-content bg-white shadow-lg">
          <div class="modal-header">
            <h5 class="modal-title m-2">Confirmar Eliminación</h5>
          </div>
          <div class="modal-body">
            <p class="m-2">¿Estás seguro de que deseas eliminar este usuario?</p>
          </div>
          <div class="modal-footer">
            <button wire:click="deleteUser" class="btn btn-primary me-3">Eliminar</button>
            <button wire:click="$set('confirmingUserDeletion', false)" class="btn btn-secondary">Cancelar</button>
          </div>
        </div>
      </div>
    @endif
    <div>

      <h1 class="ms-3 h-px-10">Lista de Usuarios</h1>

        @if (session()->has('message'))
          <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        @if(session('status'))
          <div class="alert alert-danger">
            {{ session('status') }}
          </div>
        @endif




        <div class="card-datatable table-responsive">
          <div class="mb-3 d-flex justify-content-between m-2">
            <div class="w-75 w-sm-100">
              <input type="search" wire:model.live="search" class="form-control ml-3" id="search" placeholder="Ingrese el nombre del usuario">

            </div>
            <div class="h-25 w-25 d-flex justify-content-md-end justify-content-center">
              <button type="button" class="btn btn-dark me-3 float-md-end" data-bs-toggle="modal" data-bs-target="#exampleModal">
                <span class="d-none d-md-inline">Nuevo</span>
              </button>
            </div>
          </div>

          <table class="table">
            <thead>
            <tr>
              <th class="center">Nombre</th>
              <th class="center">Email</th>
              <th class="center">Estado</th>
              <th class="center">Acciones</th>
            </tr>



          </thead>
          <tbody>
          @foreach($paginator as $p)
            <tr>
              <td>{{ $p->name . ' ' . $p->apellidos}}</td>
              <td>{{ $p->email }}</td>
              <td>{{ $p->estado }}</td>
              <td class="text-center w-1 with-space-nowrap align-bottom">
                <button class="btn btn-secondary" wire:click="editarUsuario({{ $p->id }})" data-bs-toggle="modal" data-bs-target="#editModal">
                    <span class="d-none d-md-inline">Editar</span>
                </button>

                <button wire:click="confirmUserDeletion({{ $p->id }})"  class="btn btn-primary">
                    <span class="d-none d-md-inline w-px-100">Eliminar</span>
                </button>
              </td>
            </tr>
          @endforeach

          </tbody>
        </table>
          <ul class="pagination justify-content-between m-4">
            @if ($paginator->onFirstPage())
              <li class="page-item disabled"><span class="page-link">Anterior</span></li>
            @else
              <li class="page-item"><a class="page-link" wire:click="previousPage" href="#">Anterior</a></li>
            @endif

            @foreach ($paginator->links() as $key => $link)
              @if ($paginator->currentPage() == $key)
                <li class="page-item active"><span class="page-link">{{ $key }}</span></li>
              @else
                <li class="page-item"><a class="page-link" wire:click="gotoPage({{ $key }})" href="#">{{ $key }}</a></li>
              @endif
            @endforeach

            @if ($paginator->hasMorePages())
              <li class="page-item"><a class="page-link" wire:click="nextPage" href="#">Siguiente</a></li>
            @else
              <li class="page-item disabled"><span class="page-link">Siguiente</span></li>
            @endif
          </ul>
        </div>
      </div>







        <!-- Modal de Creacion -->
        <div class="modal fade z-500" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" wire:ignore.self>
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Crear Usuarios</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">

                <!--Formulario de crear usuarios -->
                <form wire:submit.prevent="crearUsuario" id="formCrearUsuario">

                  <!--Nombre-->
                  <label class="form-label" for="nombre">Nombre</label>
                  <input type="text" wire:model="name" placeholder="José Manuel" class="form-control">
                  <div>@error('name') <span class="text-danger">*{{ $message }}</span> @enderror</div>

                  <!--Email-->
                  <label class="form-label" for="email">Email</label>
                  <input type="email" wire:model="email" placeholder="joseperez@gmail.com" class="form-control">
                  <div>@error('email') <span class="text-danger">*{{ $message }}</span> @enderror</div>

                  <!--Contraseña-->
                  <label class="form-label" for="password">Contraseña</label>
                  <input type="password" wire:model="password" placeholder="******" class="form-control">
                  <div>@error('password') <span class="text-danger">*{{ $message }}</span> @enderror</div>

                  <!--Teléfono-->
                  <label class="form-label" for="telefono">Teléfono</label>
                  <input type="tel" wire:model="telefono" placeholder="+1 256 564 345" class="form-control">
                  <div>@error('telefono') <span class="text-danger">*{{ $message }}</span> @enderror</div>


                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Crear Usuario</button>
                  </div>

                </form>


              </div>
            </div>
          </div>
        </div>





        <!-- Modal de Edicion -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true" wire:ignore.self>
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" wire:click="limpiarDatos"></button>
              </div>
              <div class="modal-body">




              </div>
            </div>
          </div>
        </div>





    </div>


