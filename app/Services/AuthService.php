<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Repositories\Interfaces\AuthRepositoryInterface;

class AuthService {

    protected $repo;

    public function __construct(AuthRepositoryInterface $repo) {
        $this->repo = $repo;
    }

    public function register(array $data) {

        DB::beginTransaction();

        try {
            $user = $this->repo->createUser([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $user->assignRole('user');

            DB::commit();

            return $user;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function login(array $data) {

        if (!Auth::attempt($data)) {
            throw new \Exception("Invalid credentials");
        }

        $user = Auth::user();

        return $user->createToken('auth_token')->plainTextToken;
    }
}