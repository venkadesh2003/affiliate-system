<?php
require_once __DIR__ . "/../db.php";

/**
 * Add a new user with optional parent
 */
function addUser($name, $email, $parent_id = null)
{
    global $conn;

    // Input validation
    if (empty($name) || empty($email)) {
        return ["status" => false, "message" => "Name and Email are required"];
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO users (name, email, parent_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $email, $parent_id);
    
    if ($stmt->execute()) {
        return ["status" => true, "user_id" => $stmt->insert_id];
    } else {
        return ["status" => false, "message" => "User creation failed"];
    }
}

/**
 * Get parent chain up to 5 levels
 */
function getParentChain($user_id)
{
    global $conn;

    $levels = [];
    $current = $user_id;

    for ($i = 1; $i <= 5; $i++) {
        $query = $conn->query("SELECT parent_id FROM users WHERE id = $current");

        if ($query && $row = $query->fetch_assoc()) {
            if ($row['parent_id'] === null) break;

            $levels[$i] = $row['parent_id'];

            $current = $row['parent_id'];
        } else {
            break;
        }
    }

    return $levels;
}
?>
