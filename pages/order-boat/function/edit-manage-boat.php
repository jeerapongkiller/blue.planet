<?php
include_once('../../../config/env.php');
include_once('../../../controllers/Order.php');

$manageObj = new Order();

if (isset($_POST['action']) && $_POST['action'] == "edit" && (!empty($_POST['edit_bo_id']))) {
    $response = true;
    $bo_mange_id = !empty($_POST['bo_mange_id']) ? $_POST['bo_mange_id'] : 0;
    $brfore_manage_id = !empty($_POST['brfore_manage_id']) ? $_POST['brfore_manage_id'] : 0;
    $booking_id = !empty($_POST['edit_bo_id']) ? $_POST['edit_bo_id'] : 0;
    $edit_manage = !empty($_POST['edit_manage']) ? $_POST['edit_manage'] : 0;

    if ($bo_mange_id == 0 && $brfore_manage_id == 0 && $booking_id > 0 && $edit_manage > 0) {
        $response = $manageObj->insert_booking_manage_boat(0, $booking_id, $edit_manage);
    } elseif ($bo_mange_id > 0 && $brfore_manage_id > 0 && $booking_id > 0 && $edit_manage > 0) {
        // Move to another boat: re-create the row so it is listed on top of the target boat
        $response = $manageObj->move_booking_manage_boat((int) $bo_mange_id, (int) $booking_id, (int) $edit_manage);
    } elseif ($bo_mange_id > 0 && $brfore_manage_id > 0 && $booking_id > 0 && $edit_manage == 0) {
        $response = $manageObj->delete_booking_manage_boat($bo_mange_id, 0, $brfore_manage_id);
    }

    echo $response;
} else {
    echo $response = FALSE;
}
