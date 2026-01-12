<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../helpers/Response.php';

class AuthController {

    public function register() {
        $input = json_decode(file_get_contents("php://input"), true);

        if (
            empty($input['name']) ||
            empty($input['email']) ||
            empty($input['password'])
        ) {
            Response::json(["error" => "All fields required"], 400);
        }

        $user = new User();

        // Hash password
        $input['password'] = password_hash($input['password'], PASSWORD_DEFAULT);

        $user->create($input);

        Response::json(["message" => "User registered successfully"], 201);
    }


    public function login() {
        $input = json_decode(file_get_contents("php://input"), true);

        if (empty($input['email']) || empty($input['password'])) {
            Response::json(["error" => "Email and password required"], 400);
        }

        $user = new User();
        $data = $user->findByEmail($input['email']);

        if (!$data || !password_verify($input['password'], $data['password'])) {
            Response::json(["error" => "Invalid credentials"], 401);
        }

        $token = Auth::generateToken($data['id']);

        Response::json([
            "token" => $token,
            "user" => [
                "id" => $data['id'],
                "name" => $data['name'],
                "email" => $data['email']
            ]
        ]);
    }

}
