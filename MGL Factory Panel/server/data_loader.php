<?php
include_once 'database.php';

if(isset($_GET['fetchOilRequest'])){
        $oilsData = $db->read('oils');

        // Return the oils data as JSON
        echo json_encode($oilsData);
}

if(isset($_GET['fetchPartyRequest'])){
        $partiesData = $db->read('party');

        // Return the partiesData data as JSON
        echo json_encode($partiesData);
}

if(isset($_GET['fetchManagerRequest'])){
        $usersData = $db->read('users');

        // Return the partiesData data as JSON
        echo json_encode($usersData);
}

if(isset($_GET['fetchDriverRequest'])){
        $driversData = $db->read('drivers');

        // Return the driversData data as JSON
        echo json_encode($driversData);
}

if(isset($_GET['fetchOrderRequest'])){
        $ordersData = $db->orders();

        // Return the partiesData data as JSON
        echo json_encode($ordersData);
}

if(isset($_GET['fetchOilNamesRequest'])){
        $oilsData = $db->read('oils');

        // Return the oils data as JSON
        echo json_encode($oilsData);
}

if(isset($_GET['fetchPartyNamesRequest'])){
        $partiesData = $db->read('party');

        // Return the oils data as JSON
        echo json_encode($partiesData);
}

if(isset($_GET['fetchManagerNamesRequest'])){
        $usersData = $db->read('users');

        // Return the oils data as JSON
        echo json_encode($usersData);
}
if(isset($_GET['fetchDriverNamesRequest'])){
        $driversData = $db->read('drivers');

        // Return the drivers data as JSON
        echo json_encode($driversData);
}

if(isset($_GET['fetchAdminOrderCountRequest'])){
        $addedBy=$_GET['addedBy'];
        $conditions = array('added_by' => $addedBy);
        $ordersData = $db->read('orders',$conditions );

        // Return the drivers data as JSON
        echo json_encode($ordersData);
}

if(isset($_GET['fetchManagerOrderCountRequest'])){
        $managerId=$_GET['managerId'];
        $conditions = array('manager_id' => $managerId);
        $ordersData = $db->read('orders',$conditions );

        // Return the drivers data as JSON
        echo json_encode($ordersData);
}

if(isset($_GET['OrderReportRequest'])){
        $managerId=$_GET['managerId'];
        $conditions = array(
                'manager_id' => $managerId,
                
        );
        $ordersData = $db->read('orders',$conditions );

        // Return the drivers data as JSON
        echo json_encode($ordersData);
}

?>