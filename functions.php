 <?php
    function getPosts($connection, $user_id)
    {
        $posts = mysqli_query($connection, "SELECT * FROM `posts` where `user_id` = '$user_id'");

        $postsList = [];

        while ($post = mysqli_fetch_assoc($posts)) {
            $postsList[] = $post;
        }

        echo json_encode($postsList);
    }

    function getPost($connection, $id)
    {
        $post = mysqli_query($connection, "SELECT * FROM `posts` WHERE id='$id'");

        if (mysqli_num_rows($post) === 0) {
            http_response_code(404);
            $res = [
                "status" => false,
                "message" => "Post not found"
            ];
            echo json_encode($res);
        } else {
            $post = mysqli_fetch_assoc($post);
            echo json_encode($post);
        }
    }

    function addPost($connection, $data)
    {
        $title = (isset($data['title'])) ? $data['title'] : null;
        $body = (isset($data['body'])) ? $data['body'] : null;
        $user_id = (isset($data['user_id'])) ? $data['user_id'] : null;


        // die(gettype($body));
        if (empty($title) || empty($body)|| empty($user_id)) {
            http_response_code(400);

            $message = "Field ";
            if (empty($title)) {
                $message .= "'title' ";
            }
            if (empty($body)) {
                $message .= "'body' ";
            }

            if (empty($user_id)) {
                $message .= "'user_id' ";
            }
            $message .= "is required";

            $res = [
                "status" => false,
                "error" => $message
            ];
        } else {
            if (mysqli_query($connection, "INSERT INTO `posts` (`title`, `body` , `user_id`) VALUES ('$title', '$body','$user_id')")) {
                http_response_code(201);
                $res = [
                    "status" => true,
                    "post_id" => mysqli_insert_id($connection)
                ];
            } else {
                http_response_code(500);
                $res = [
                    "status" => false,
                    "message" => "Insert failed"
                ];
            }
        }
        echo json_encode($res);
    }

    function updatePost($connection, $id, $data)
    {
        $title = $data['title'];
        $body = $data['body'];
        $user_id=$data['user_id'];

        if (mysqli_query($connection, "UPDATE `posts` SET `title` = '$title', `body` = '$body' WHERE `posts`.`id`='$id' and `posts`.`user_id` = '$user_id'")) {
            http_response_code(200);
            $res = [
                "status" => true,
                "message" => "Post with id = $id is updated"
            ];
        } else {
            http_response_code(500);
            $res = [
                "status" => false,
                "message" => "Update failed"
            ];
        }

        echo json_encode($res);
    }

    function deletePost($connection, $id)
    {
        if (mysqli_query($connection, "DELETE FROM posts WHERE `posts`.`id` = $id") && mysqli_affected_rows($connection)) {
            http_response_code(200);
            $res = [
                "status" => true,
                "message" => "Post with id = $id is deleted"
            ];
        } else {
            http_response_code(500);
            $res = [
                "status" => false,
                "message" => "Delete failed"
            ];
        }
        echo json_encode($res);
    }
