<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use App\Traits\ApiResponse;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller {

    use ApiResponse;

    protected $service;

    public function __construct(AuthService $service) {
        $this->service = $service;
    }

    public function register(RegisterRequest $request) {

        try {
            $user = $this->service->register($request->validated());

            return $this->success($user, 'User Registered', 201);

        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 500);
        }
    }

    public function login(LoginRequest $request) {

        try {
            $token = $this->service->login($request->validated());

            return $this->success(['token' => $token], 'Login Successful');

        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 401);
        }
    }
}
