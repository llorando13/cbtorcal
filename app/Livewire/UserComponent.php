<?php

namespace App\Livewire;


use Livewire\WithPagination;
use App\Models\Ciudad;
use App\Models\Equipo;
use App\Models\Provincia;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use Spatie\Permission\Models\Role;




class UserComponent extends Component
{

  use WithPagination;

  public $users,$user,$name,$email,$password,$telefono,$rol,$equipo,$selectedRol,$roles,$search,$roles2,$equipos;

  public function rules()
  {
    return [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        'telefono' => ['required', 'string', 'min:9'],
        'password' => ['required', 'min:8'],
        'rol' => ['required'],
        'equipo' => ['required'],
        'selectedRol' => ['required']
    ];
  }

  public function crearUsuario()
  {


    $this->validate();


    $equipoSeleccionado = Equipo::where('id',$this->equipo)->first();


    $usuario = new User();
    $usuario->name = $this->name;
    $usuario->email = $this->email;
    $usuario->password = bcrypt($this->password);
    $usuario->rol = $this->rol;
    $usuario->telefono = $this->telefono;
    $usuario->equipo_id = $this->equipo;
    $usuario->equipo = $equipoSeleccionado->categoria;




      $role = Role::where('name', $this->selectedRol)->first();
      $usuario->assignRole($role);

      $usuario->save();
      $this->reset();

      session()->flash('message', 'Usuario creado correctamente.');
    }



  public function editarUsuario($userId)
  {


    $this->user = User::find($userId);
    $this->name = $this->user->name;
    $this->email = $this->user->email;
    $this->telefono = $this->user->telefono;
    $this->selectedRol = $this->user->roles->first()->name ?? null;
    $this->rol = $this->user->rol;
    $this->equipo = $this->user->equipo_id;

  }

  public function actualizarUsuario()
  {
    $this->validate([
        'name' => ['required', 'string', 'max:255'],
        'telefono' => ['required', 'string', 'min:9'],
        'email' => ['required', 'string', 'email', 'max:255'],
        'rol' => ['required'],
        'equipo' => ['required'],
        'selectedRol' => ['required']
    ]);
    $equipoSeleccionado = Equipo::where('id',$this->equipo)->first();


    $this->user->name = $this->name;
    $this->user->email = $this->email;
    $this->user->password = bcrypt($this->password);
    $this->user->rol = $this->rol;
    $this->user->telefono = $this->telefono;
    $this->user->equipo_id = $this->equipo;
    $this->user->equipo = $equipoSeleccionado->categoria;


    if ($this->selectedRol) {
      $role = Role::where('name', $this->selectedRol)->first();
      $this->user->syncRoles([$role->id]);
    } else {
      $this->user->syncRoles([]);
    }

    $this->user->save();


    $this->reset();

    session()->flash('message', 'Usuario actualizado correctamente.');
  }

public function limpiarDatos()
{
  $this->reset();
}


  public $confirmingUserDeletion = false;
  public $userIdToDelete;

  public function confirmUserDeletion($userId)
  {
    $this->userIdToDelete = $userId;
    $this->confirmingUserDeletion = true;
  }

  public function deleteUser()
  {

    try {
      $user = User::find($this->userIdToDelete);

      if ($user) {
        $user->delete();
      }

      $this->confirmingUserDeletion = false;

      $this->users = User::all();
    }catch (\Illuminate\Database\QueryException $ex) {
      $errorCode = $ex->errorInfo[1];
      if ($errorCode == 1451) {
        $this->confirmingUserDeletion = false;
        session()->flash('status', 'No se puede eliminar este usuario porque está asociado a partes de trabajo');

      } else {
        session()->flash('status', 'Ocurrió un error al intentar eliminar el parte de trabajo');
      }
    }

  }

  public function render()
  {
    $this->roles = Role::all();

    $this->equipos = Equipo::all();

    $query = User::query();
    if ($this->search) {
      $query->where('name', 'like', '%' . $this->search . '%')
        ->orWhere('email', 'like', '%' . $this->search . '%');
    }

    $paginator = $query->paginate(8);

    return view('livewire.user-component', compact('paginator'));
  }


  public function updatingSearch(){
    $this->resetPage();
  }



}
