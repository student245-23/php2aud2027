<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;

class UsersController extends Controller
{
    public function index() {
        return view('users.register');
    }

    public function store(RegisterRequest $request) {
        try {
            DB::table("users")->insert([
                "first_name" => $request->input("first_name"),
                "last_name" => $request->input("last_name"),
                "email" => $request->input("email"),
                "password" => Hash::make($request->input("password")),
                "username" => $request->input("username"),
                "role_id" => DB::table('roles')->where('name','user')->get()[0]->id
            ]);


            return redirect()->route("users.login");

        } catch (\Throwable $th) {
            Log::error($th);
            return view("error_page", ["errorCode" => $th->getMessage()]);
        }
    }

    public  function loginForm() {
        return view('users.login');
    }

    public function login(LoginRequest $request)
    {
        $email = $request->input("email");
        $password = Hash::make($request->input("password"));

        $user = DB::table("users")->where("email", $email)
            ->join("roles", "users.role_id", "=", "roles.id")
            ->select("users.*", "roles.name")
            ->first();

        if(!$user || !Hash::check($request->input("password"), $user->password)) {
            return back()->with("error", "Kredencijali nisu ispravni.");
        }

        $user->isAdmin = $user->name == "admin";

        session()->put("user", $user);

        return  redirect()->route("products.index");
    }

    public function logout() {
        session()->forget("user");

        return redirect()->route("users.login");
    }
}
