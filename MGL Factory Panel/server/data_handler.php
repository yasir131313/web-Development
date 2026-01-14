<?php

include_once 'database.php';




// Handle the AJAX login request
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if(isset($_POST['loginRequest'])){
        $username = $_POST["username"];
        $password = $_POST["password"];
        $conditions = array('username' => $username,'password'=>$password);
        $result = $db->read('users',$conditions);
        if ($result) {
            if (!empty($result)) {
                session_start();
        
                // Store the user ID in the session.
                $_SESSION['user_id'] = $result[0]['id'];
                $_SESSION['username'] = $result[0]['username'];
                $_SESSION['user_type'] = $result[0]['user_type'];
                $_SESSION['user_name'] = $result[0]['fullname'];
                $_SESSION['user_kyc'] = $result[0]['kyc'];
        
                echo "success";
            } else {
                echo "error";
            }
        } else {
            echo "failed";
        }

    }

    if(isset($_POST['insertOilRequest'])){
    
        $oilName = $_POST["oilName"];
        // Create data example:
        $data = ['name' => $oilName];
        $result = $db->create('oils', $data);
        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }

    }

    if(isset($_POST['insertPartyRequest'])){
    
        $partyName = $_POST["partyName"];
        $partyPhone = $_POST["partyPhone"];
        $partyAddress = $_POST["partyAddress"];
        $partyPayment = $_POST["partyPayment"];
        // Create data example:
        $data = ['name' => $partyName,'phone' => $partyPhone,'address' => $partyAddress,'payment_method' => $partyPayment];
        $result = $db->create('party', $data);
        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }

    }

    if(isset($_POST['insertManagerRequest'])){
    
        $managerFullname = $_POST["managerFullname"];
        $managerUsername = $_POST["managerUsername"];
        $managerPassword = $_POST["managerPassword"];
        $managerKYC = $_POST["managerKYC"];
        $managerType = $_POST["managerType"];
        // Create data example:
        $data = ['fullname' => $managerFullname,'username' => $managerUsername,'password' => $managerPassword,'kyc' => $managerKYC,'user_type' => $managerType];
        $result = $db->create('users', $data);
        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }

    }

    if(isset($_POST['insertDriverRequest'])){
    
        $driverName = $_POST["driverName"];
        $driverPhone = $_POST["driverPhone"];
        $vehicleNumber = $_POST["vehicleNumber"];
        $driverDetails = $_POST["driverDetails"];
        // Create data example:
        $data = ['name' => $driverName,'phone' => $driverPhone,'vehicle_number' => $vehicleNumber,'details' => $driverDetails];
        $result = $db->create('drivers', $data);
        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }

    }

    if(isset($_POST['insertOrderRequest'])){
    
        $orderSize = $_POST["orderSize"];
        $orderQuality = $_POST["orderQuality"];
        $orderCost = $_POST["orderCost"];
        $orderQuantity = $_POST["orderQuantity"];
        $orderDate = $_POST["orderDate"];
        $orderDeliveryDate = $_POST["orderDeliveryDate"];
        $oilId = $_POST["oilId"];
        $partyId = $_POST["partyId"];
        $managerId = $_POST["managerId"];
        $addedBy = $_POST["addedBy"];
        // Create data example:
        $data = [
            'size' => $orderSize,
            'quality' => $orderQuality,
            'cost' => $orderCost,
            'quantity' => $orderQuantity,
            'order_date' => $orderDate,
            'delivery_date' => $orderDeliveryDate,
            'oil_id' => $oilId,
            'party_id' => $partyId,
            'manager_id' => $managerId,
            'added_by' => $addedBy,
        ];
        $result = $db->create('orders', $data);
        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }

    }

  

    if (isset($_POST["deleteOilRequest"])) {
        $deleteOilId = $_POST["delete_oil_id"];
    
        // Perform the delete operation
        $conditions = array('id' => $deleteOilId);
        $result=$db->delete('oils', $conditions);

        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }
    }

    if (isset($_POST["deletePartyRequest"])) {
        $deletePartyId = $_POST["delete_party_id"];
    
        // Perform the delete operation
        $conditions = array('id' => $deletePartyId);
        $result=$db->delete('party', $conditions);

        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }
    }

    if (isset($_POST["deleteManagerRequest"])) {
        $deleteManagerId = $_POST["delete_manager_id"];
    
        // Perform the delete operation
        $conditions = array('id' => $deleteManagerId);
        $result=$db->delete('users', $conditions);

        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }
    }

    if (isset($_POST["deleteDriverRequest"])) {
        $driverId = $_POST["driverId"];
    
        // Perform the delete operation
        $conditions = array('id' => $driverId);
        $result=$db->delete('drivers', $conditions);

        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }
    }

    if (isset($_POST["deleteOrderRequest"])) {
        $deleteOrderId = $_POST["delete_order_id"];
    
        // Perform the delete operation
        $conditions = array('id' => $deleteOrderId);
        $result=$db->delete('orders', $conditions);

        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }
    }

    if (isset($_POST["updatePasswordRequest"])) {
        $userId = $_POST["userId"];
        $newPassword = $_POST["newPassword"];
    
        // Perform the delete operation
        $conditions = array('id' => $userId);
        $data = [
            'password' => $newPassword
        ];
        $result=$db->update('users',$data, $conditions);

        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }
    }

    if (isset($_POST["UpdateOrderStatusRequest"])) {
        
        $orderId = $_POST["orderId"];
        $newStatus = $_POST["newStatus"];
        $dispatchTime = $_POST["dispatchTime"];
        // Perform the delete operation
        $conditions = array('id' => $orderId);
        $data = [
            'status' => $newStatus,
            'dispatch_time' => $dispatchTime,

        ];
        $result=$db->update('orders',$data, $conditions);

        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }
    }

    if (isset($_POST["AssignDriverRequest"])) {
        
        $orderId = $_POST["orderId"];
        $driverId = $_POST["driverId"];
        // Perform the delete operation
        $conditions = array('id' => $orderId);
        $data = [
            'driver_id' => $driverId
        ];
        $result=$db->update('orders',$data, $conditions);

        if ($result) {
            echo "success";
        }
        else{
            echo "error";
        }
    }
    
}
?>