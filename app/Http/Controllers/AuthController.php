<?php

namespace App\Http\Controllers;

use App\Models\Pelicula;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as FacadesPassword;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller{

public function index(Request $request) {
    $titulo = 'Iniciar Sesión';
    //parte que no funcione el de regresar     no deja que se almacene el cache
    return response() //Se inicia la creación de una respuesta de aqui
        ->view("modules.auth.login", compact('titulo'))  //Se indica que la respuesta debe renderizar la vista     
//                        La función compact('titulo') empaca la variable $titulo para que esté disponible dentro de la vista.
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
        ->header('Pragma', 'no-cache')
        ->header('Expires', '0');//Configura, lo que obliga al navegador a considerar la respuesta como inmediatamente caducada.
}

    public function registro(){
        $titulo = 'Registrarse';
        return view("modules.auth.registro", compact('titulo'));
    }

    //expresiones regulares 
    public function registrar(Request $request) {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'unique:users,email',
                'regex:/^[\w\.-]+@[\w\.-]+\.\w{2,}$/', 
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',     
                'regex:/[A-Z]/',      
                'regex:/[0-9]/',      
                'regex:/[@$!%*#?&.]/', 
            ],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'El correo no tiene un formato válido.',
            'email.unique' => 'Ya existe una cuenta con este correo.',
            'email.regex' => 'El correo debe tener el formato correcto (ejem@dominio.com).',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.regex' => 'La contraseña debe incluir al menos una minúscula, una mayúscula, un número y un símbolo (como @$!%*#?&.).',
        ]);

        $item = new User();
        $item->name = $request->name;
        $item->email = $request->email;
        $item->password = Hash::make($request->password);
        $item->save();  //guarda a la base
        
        return redirect()->route('login')->with('success', '¡Registro exitoso! Por favor inicia sesión.'); //redirije en caso de cumplimiento
    }

    public function logear(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        $credenciales = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if (Auth::attempt($credenciales)){
            return redirect()->route('home');
        } else {
            // Verificar si el email existe en la base de datos
            $user = User::where('email', $request->email)->first();
            
            if ($user) {
                // El email existe, pero la contraseña es incorrecta
                return redirect()->route('login')
                    ->withInput($request->only('email'))
                    ->with('error', 'La contraseña es incorrecta.');
            } else {
                // El email no existe en la base de datos
                return redirect()->route('login')
                    ->withInput($request->only('email'))
                    ->with('error', 'No existe una cuenta con este correo electrónico.');
            }
        }
    }

    public function logout() {   // destruye o cerrar sesion
        Session::flush(); // Limpia todos los datos de la sesión
        Auth::logout();   // Cierra la sesión del usuario
        return redirect()->route('login')->with('success', 'Has cerrado sesión correctamente'); // Redirige al login
    }

    public function home() {
        $titulo = 'CineWorld';
        return view('modules.dashboard.home', compact('titulo'));
    }
}