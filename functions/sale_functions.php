<?php
require_once __DIR__ . "/../db.php";
require_once "user_functions.php";
require_once __DIR__ . "/../config.php";

/**
 * Record a sale for a user
 */
function recordSale($user_id, $amount)
{
    global $conn;

    if ($amount <= 0) {
        return ["status" => false, "message" => "Invalid sale amount"];
    }

    // Insert sale into DB
    $stmt = $conn->prepare("INSERT INTO sales (user_id, amount) VALUES (?, ?)");
    $stmt->bind_param("id", $user_id, $amount);

    if ($stmt->execute()) {
        $sale_id = $stmt->insert_id;

        // After sale, calculate payouts
        calculatePayouts($user_id, $sale_id, $amount);

        return ["status" => true, "sale_id" => $sale_id];
    }

    return ["status" => false, "message" => "Sale record failed"];
}


/**
 * Calculate affiliate payouts and save them into payouts table
 */
function calculatePayouts($user_id, $sale_id, $amount)
{
    global $commission_levels, $conn;

    // Get parent chain up to 5 levels
    $parents = getParentChain($user_id);

    foreach ($parents as $level => $parent_id) {
        if (!$parent_id) continue;

        // Find commission %
        $percentage = $commission_levels[$level];

        // Calculate amount
        $commission_amount = ($amount * $percentage) / 100;

        // Insert payout record
        $stmt = $conn->prepare("
            INSERT INTO payouts (sale_id, receiver_user_id, level, commission_amount)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iiid", $sale_id, $parent_id, $level, $commission_amount);
        $stmt->execute();
    }
}
?>
