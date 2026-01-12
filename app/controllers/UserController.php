<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../core/Auth.php';

class UserController {

    public function index() {
        $user = new User();
        $users = $user->all();

        Response::json($users);
    }

    public function profile() {
        $userId = Auth::user();
        $user = new User();
        $profile = $user->findById($userId);

        Response::json($profile);
    }

    public function show() {
        $userId = $_GET['id'] ?? null;
        if (!$userId) {
            Response::json(['error' => 'User ID is required'], 400);
            return;
        }

        $user = new User();
        $userData = $user->findById($userId);

        if (!$userData) {
            Response::json(['error' => 'User not found'], 404);
            return;
        }

        Response::json($userData);
    }

    public function update() {
        $userId = Auth::user();
        $data = json_decode(file_get_contents('php://input'), true);

        if (!$data) {
            Response::json(['error' => 'Invalid input'], 400);
            return;
        }

        $user = new User();
        $existingUser = $user->findById($userId);

        if (!$existingUser) {
            Response::json(['error' => 'User not found'], 404);
            return;
        }

        $result = $user->update($userId, $data);

        if ($result) {
            Response::json(['message' => 'Profile updated successfully']);
        } else {
            Response::json(['error' => 'Failed to update profile'], 500);
        }
    }

    public function delete() {
        $userId = Auth::user();

        $user = new User();
        $existingUser = $user->findById($userId);
        if (!$existingUser) {
            Response::json(['error' => 'User not found'], 404);
            return;
        }
        $result = $user->delete($userId);

        if ($result) {
            Response::json(['message' => 'Profile deleted successfully']);
        } else {
            Response::json(['error' => 'Failed to delete profile'], 500);
        }
    }
}