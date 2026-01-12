<?php
class Auth {

    public static function generateToken($userId) {
        return base64_encode($userId . '|' . time());
    }

    public static function user() {

        if (!isset($_SERVER['HTTP_AUTHORIZATION'])) {
            Response::json(["error" => "Unauthorized - no token"], 401);
        }

        $authHeader = $_SERVER['HTTP_AUTHORIZATION'];

        if (!str_starts_with($authHeader, 'Bearer ')) {
            Response::json(["error" => "Invalid token format"], 401);
        }

        $token = str_replace('Bearer ', '', $authHeader);
        $decoded = base64_decode($token);

        if (!$decoded) {
            Response::json(["error" => "Invalid token"], 401);
        }

        [$userId] = explode('|', $decoded);
        return $userId;
    }

    public static function verifyToken($token) {
        $decoded = base64_decode($token);
        [$userId, $timestamp] = explode('|', $decoded);

        // Token valid for 1 hour
        if (time() - $timestamp > 3600) {
            return false;
        }

        return $userId;
    }
}
