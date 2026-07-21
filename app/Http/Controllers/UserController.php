<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Suport\Facades\DB;

class UserController extends Controller
{
    public function funListar()
    {
        $usuarios = User::all();
        return $usuarios;

    }

    public function funGuardar(Request $request)
    {
        $nombre = $request->input('name');
        $email = $request->input('email');
        $password = $request->input('password');

        $usuario = new User();
        $usuario->name = $nombre;
        $usuario->email = $email;
        $usuario->password = bcrypt($password);
        $usuario->save();

        return ["message" => "Usuario creado correctamente"];
    }

    public function funMostrar($id)
    {
        $usuario = User::findOrFail($id);
        return response()->json($usuario,200);
    }

    public function funModificar(Request $request, $id)
    {
        $nombre = $request->input('name');
        $email = $request->input('email');
        $password = $request->input('password');

        $usuario = User::findOrFail($id);
        $usuario->name = $nombre;
        $usuario->email = $email;
        $usuario->password = bcrypt($password);
        $usuario->update();

        return response()->json(["mensaje" => "Usuario Actualizado"],201);
    }

    public function funEliminar($id)
    {
        $user = User::find($id);
        $user->delete();
        return response()->json(["mensaje" => "Usuario eliminado"], 200);
    }
}
