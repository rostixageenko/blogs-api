<?php

header(header: 'Access-Control-Allow-Origin: *');
header(header: 'Access-Control-Allow-Headers: *, Authorization');
header(header: 'Access-Control-Allow-Methods: *');
header(header: 'Access-Control-Allow-Credentials: true');
header(header: 'Content-type: json/application');

require 'connect.php';
require 'functions.php';

$method = $_SERVER['REQUEST_METHOD'];


$q = $_GET['q'];
$params = explode('/', $q);
$data = 0;
$type = $params[0];
$id = (isset($params[1])) ? $params[1] : null;

switch ($method) {
    case 'GET':
        if ($type === 'posts') {
            $user_id = $_GET['user_id'] ?? null;

            if (isset($id)) {
                getPost($connection, $id );
            } else {
                getPosts($connection, $user_id);
            }
        }
        break;


    case 'POST':
        if ($type === 'posts') {
            addPost($connection, $_POST);
        }
        break;

    case 'PATCH':
        if ($type === 'posts') {
            if (isset($id)) {
                $data = file_get_contents('php://input');
                $data = json_decode($data, true);
                updatePost($connection, $id, $data);
            }
        }
        break;

    case 'DELETE':
        if ($type === 'posts') {
            if (isset($id)) {
                deletePost($connection, $id);
            }
        }
        break;
}
