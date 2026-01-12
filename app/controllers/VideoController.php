<?php

require_once __DIR__ . '/../models/Video.php';
require_once __DIR__ . '/../helpers/Response.php';
require_once __DIR__ . '/../core/Auth.php';

class VideoController {

    public function index() {
        $video = new Video();
        $videos = $video->all();

        Response::json($videos);
    }

    public function store() {
        $userId = Auth::user();

        if (!isset($_FILES['video'])) {
            Response::json(["error" => "No video uploaded"], 400);
        }

        if (empty($_POST['title'])) {
            Response::json(["error" => "Title is required"], 400);
        }

        $videoFile = $_FILES['video'];

        // Validate type
        $allowedTypes = ['video/mp4', 'video/webm', 'video/ogg'];
        if (!in_array($videoFile['type'], $allowedTypes)) {
            Response::json(["error" => "Invalid video format"], 400);
        }

        // Create upload directory
        $uploadDir = __DIR__ . '/../../storage/videos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Generate unique filename
        $filename = uniqid() . '_' . basename($videoFile['name']);
        $filePath = $uploadDir . $filename;

        if (!move_uploaded_file($videoFile['tmp_name'], $filePath)) {
            Response::json(["error" => "Upload failed"], 500);
        }

        // Save to DB
        $video = new Video();
        $video->create([
            'user_id' => $userId,
            'title' => $_POST['title'],
            'file_path' => 'storage/videos/' . $filename
        ]);

        Response::json(["message" => "Video uploaded successfully"], 201);
    }

    public function show() {
        if (!isset($_GET['id'])) {
            Response::json(["error" => "Video ID is required"], 400);
        }

        $videoId = $_GET['id'];
        $video = new Video();
        $videoData = $video->find($videoId);

        if (!$videoData) {
            Response::json(["error" => "Video not found"], 404);
        }

        Response::json($videoData);
    }

    public function delete() {
        $userId = Auth::user();
        $videoId = $_GET['id'];

        $video = new Video();
        $videoData = $video->find($videoId);

        if (!$videoData) {
            Response::json(["error" => "Video not found"], 404);
            return;
        }

        if ($videoData['user_id'] != $userId) {
            Response::json(["error" => "Unauthorized"], 403);
            return;
        }

        // Delete the video file
        $filePath = __DIR__ . '/../../' . $videoData['file_path'];

        // Add error handling for file deletion
        if (!file_exists($filePath)) {
            Response::json(["error" => "Video file not found: " . $filePath], 404);
            return;
        }

        if (!unlink($filePath)) {
            Response::json(["error" => "Failed to delete video file"], 500);
            return;
        }

        $result = $video->delete($videoId);

        if (!$result) {
            Response::json(["error" => "Failed to delete video"], 500);
            return;
        }

        Response::json(["message" => "Video deleted successfully"]);
    }

    public function update() {
        $userId = Auth::user();
        $videoId = $_GET['id'];

        $video = new Video();
        $videoData = $video->find($videoId);

        if (!$videoData) {
            Response::json(["error" => "Video not found"], 404);
            return;
        }

        if ($videoData['user_id'] != $userId) {
            Response::json(["error" => "Unauthorized"], 403);
            return;
        }

        $input = json_decode(file_get_contents('php://input'), true);

        if (isset($input['title'])) {
            $videoData['title'] = $input['title'];
        }

        $result = $video->update($videoId, $videoData);

        if (!$result) {
            Response::json(["error" => "Failed to update video"], 500);
            return;
        }
        Response::json(["message" => "Video updated successfully"]);
    }

    public function Views() {
        $userId = Auth::user();
        
        $videoId = $_GET['id'];
        $video = new Video();
        $videoData = $video->find($videoId);

        if (!$videoData) {
            Response::json(["error" => "Video not found"], 404);
            return;
        }

        $result = $video->views($videoId);

        if (!$result) {
            Response::json(["error" => "Failed to show Video views"], 500);
            return;
        }

        Response::json(["message" => $result]);
    }

}
