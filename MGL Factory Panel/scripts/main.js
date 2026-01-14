// Function to fetch oils data using AJAX and update the table
function fetchOilsData() {


    $.ajax({
        url: 'server/data_loader.php',
        type: 'GET',
        data: {
            fetchOilRequest: true
        },
        dataType: 'json',
        success: function (response) {
            // Clear the existing table rows
            $('#customerTable tbody').empty();
            // Populate the table with oils data
            if (response.length > 0) {
                var rows = '';
                $.each(response, function (index, oil) {
                    rows += '<tr>';
                    rows += '<td scope="row">';
                    rows += '<div class="form-check">';
                    rows += '<input class="form-check-input" type="checkbox" name="chk_child" value="option1">';
                    rows += '</div>';
                    rows += '</td>';
                    rows += '<td class="oil_id">' + oil.id + '</td>';
                    rows += '<td class="oil_name">' + oil.name + '</td>';
                    rows += '<td>';
                    rows += '<div class="d-flex gap-2">';

                    rows += '<div class="remove">';
                    rows += '<button class="btn btn-sm btn-danger remove-item-btn"  data-bs-toggle="modal" data-bs-target="#deleteRecordModal" data-oil-id="' + oil.id + '">Remove</button>';
                    rows += '</div>';
                    rows += '</div>';
                    rows += '</td>';
                    rows += '</tr>';
                });
                $('#customerTable tbody').html(rows);
                // Initialize List.js again with updated data and pagination
                var options = {
                    valueNames: ['oil_id', 'oil_name'],
                    page: 5, // Set the number of rows per page
                    pagination: true // Enable pagination
                };
                var userList = new List('customerList', options);
                // Custom pagination controls

            } else {
                // Show no result found message
                $('.noresult').show();
            }
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}
// Function to fetch oils data using AJAX and update the table
function fetchPartiesData() {


    $.ajax({
        url: 'server/data_loader.php',
        type: 'GET',
        data: {
            fetchPartyRequest: true
        },
        dataType: 'json',
        success: function (response) {
            // Clear the existing table rows
            $('#partyTable tbody').empty();
            // Populate the table with oils data
            if (response.length > 0) {

                var rows = '';
                $.each(response, function (index, party) {

                    rows += '<tr>';
                    rows += '<td scope="row">';
                    rows += '<div class="form-check">';
                    rows += '<input class="form-check-input" type="checkbox" name="chk_child" value="option1">';
                    rows += '</div>';
                    rows += '</td>';
                    rows += '<td class="party_id">' + party.id + '</td>';
                    rows += '<td class="party_name">' + party.name + '</td>';
                    rows += '<td class="party_phone">' + party.phone + '</td>';
                    rows += '<td class="party_address">' + party.address + '</td>';
                    rows += '<td class="party_payment">' + party.payment_method + '</td>';
                    rows += '<td>';
                    rows += '<div class="d-flex gap-2">';

                    rows += '<div class="remove">';
                    rows += '<button class="btn btn-sm btn-danger remove-party-btn"  data-bs-toggle="modal" data-bs-target="#deleteRecordModal" data-party-id="' + party.id + '">Remove</button>';
                    rows += '</div>';
                    rows += '</div>';
                    rows += '</td>';
                    rows += '</tr>';
                });

                $('#partyTable tbody').html(rows);
                // Initialize List.js again with updated data and pagination
                var options = {
                    valueNames: ['party_id', 'party_name', 'party_phone', 'party_address', 'party_payment'],
                    page: 5, // Set the number of rows per page
                    pagination: true // Enable pagination
                };
                var userList = new List('partyList', options);

            } else {
                // Show no result found message
                $('.noresult').show();
            }
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}
// Function to fetch oils data using AJAX and update the table
function fetchManagersData() {

    $.ajax({
        url: 'server/data_loader.php',
        type: 'GET',
        data: {
            fetchManagerRequest: true
        },
        dataType: 'json',
        success: function (response) {
            // Clear the existing table rows
            $('#managerTable tbody').empty();
            // Populate the table with oils data
            if (response.length > 0) {

                var rows = '';
                $.each(response, function (index, manager) {

                    rows += '<tr>';
                    rows += '<td scope="row">';
                    rows += '<div class="form-check">';
                    rows += '<input class="form-check-input" type="checkbox" name="chk_child" value="option1">';
                    rows += '</div>';
                    rows += '</td>';
                    rows += '<td class="manager_id">' + manager.id + '</td>';
                    rows += '<td class="manager_fullname">' + manager.fullname + '</td>';
                    rows += '<td class="manager_username">' + manager.username + '</td>';
                    rows += '<td class="manager_type">' + manager.user_type + '</td>';
                    rows += '<td>';
                    rows += '<div class="d-flex gap-2">';
                    rows += '<div class="edit">';
                    rows += '<button class="btn btn-sm btn-success show-password-btn" data-bs-toggle="modal" data-bs-target="#showPassword" data-show-password="' + manager.password + '">Show Password</button>';
                    rows += '</div>';
                    rows += '<div class="remove">';
                    rows += '<button class="btn btn-sm btn-danger remove-manager-btn"  data-bs-toggle="modal" data-bs-target="#deleteRecordModal" data-manager-id="' + manager.id + '">Remove</button>';
                    rows += '</div>';
                    rows += '</div>';
                    rows += '</td>';
                    rows += '</tr>';
                });

                $('#managerTable tbody').html(rows);
                // Initialize List.js again with updated data and pagination
                var options = {
                    valueNames: ['manager_id', 'manager_fullname', 'manager_username', 'manager_type'],
                    page: 5, // Set the number of rows per page
                    pagination: true // Enable pagination
                };
                var userList = new List('managerList', options);

            } else {
                // Show no result found message
                $('.noresult').show();
            }
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}

function fetchDriversData() {

    $.ajax({
        url: 'server/data_loader.php',
        type: 'GET',
        data: {
            fetchDriverRequest: true
        },
        dataType: 'json',
        success: function (response) {
            // Clear the existing table rows
            $('#driverTable tbody').empty();
            // Populate the table with drivers data
            if (response.length > 0) {

                var rows = '';
                $.each(response, function (index, driver) {

                    rows += '<tr>';
                    rows += '<td scope="row">';
                    rows += '<div class="form-check">';
                    rows += '<input class="form-check-input" type="checkbox" name="chk_child" value="option1">';
                    rows += '</div>';
                    rows += '</td>';
                    rows += '<td class="driver_id">' + driver.id + '</td>';
                    rows += '<td class="driver_name">' + driver.name + '</td>';
                    rows += '<td class="driver_phone">' + driver.phone + '</td>';
                    rows += '<td class="vehicle_number">' + driver.vehicle_number + '</td>';
                    rows += '<td class="driver_details">' + driver.details + '</td>';
                    rows += '<td>';
                    rows += '<div class="d-flex gap-2">';
                    rows += '<div class="remove">';
                    rows += '<button class="btn btn-sm btn-danger remove-driver-btn"  data-bs-toggle="modal" data-bs-target="#deleteRecordModal" data-driver-id="' + driver.id + '">Remove</button>';
                    rows += '</div>';
                    rows += '</div>';
                    rows += '</td>';
                    rows += '</tr>';
                });

                $('#driverTable tbody').html(rows);
                // Initialize List.js again with updated data and pagination
                var options = {
                    valueNames: ['driver_id', 'driver_name', 'driver_phone', 'vehicle_number','driver_details'],
                    page: 5, // Set the number of rows per page
                    pagination: true // Enable pagination
                };
                var userList = new List('driverList', options);

            } else {
                // Show no result found message
                $('.noresult').show();
            }
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}

function fetchOrdersData() {

    $.ajax({
        url: 'server/data_loader.php',
        type: 'GET',
        data: {
            fetchOrderRequest: true
        },
        dataType: 'json',
        success: function (response) {
            // Clear the existing table rows
            $('#orderTable tbody').empty();
            // Populate the table with oils data
            if (response.length > 0) {

                var rows = '';
                $.each(response, function (index, order) {
                    var badge_color;
                    if (order.order_status == 'new') {
                        badge_color = 'bg-info';
                    } else if (order.order_status == 'dispatched') {
                        badge_color = 'bg-warning';
                    } else if (order.order_status == 'delivered') {
                        badge_color = 'bg-success';
                    } else if (order.order_status == 'rejected' || order.order_status == 'returns' || order.order_status == 'cancelled') {
                        badge_color = 'bg-danger';
                    } else {
                        badge_color = 'bg-info';
                    }

                    rows += '<tr>';
                    rows += '<td scope="row">';
                    rows += '<div class="form-check">';
                    rows += '<input class="form-check-input" type="checkbox" name="chk_child" value="option1">';
                    rows += '</div>';
                    rows += '</td>';
                    rows += '<td>';
                    rows += '<div class="d-flex gap-2">';
                    rows += '<div class="edit">';
                    rows += '<button class="btn btn-sm btn-success update-status-btn" data-bs-toggle="modal" data-bs-target="#showPassword" data-order-id="' + order.order_id + '"><span class="mdi mdi-update"></span></button>';
                    rows += '</div>';
                    rows += '<div class="remove">';
                    rows += '<button class="btn btn-sm btn-danger remove-order-btn"  data-bs-toggle="modal" data-bs-target="#deleteRecordModal" data-order-id="' + order.order_id + '"><span class="mdi mdi-cart-remove"></span></button>';
                    rows += '</div>';
                    rows += '</div>';
                    rows += '</td>';
                    rows += '<td class="order_id">' + order.order_id + '</td>';
                    rows += '<td class="order_status"><span class="badge ' + badge_color + ' text-uppercase">' + order.order_status + '</span></td>';
                    rows += '<td class="order_size">' + order.order_size + '</td>';
                    rows += '<td class="order_quality">' + order.order_quality + '</td>';
                    rows += '<td class="order_cost">' + order.order_cost + '</td>';
                    rows += '<td class="order_quantity">' + order.order_quantity + '</td>';
                    rows += '<td class="order_order_date">' + order.order_order_date + '</td>';
                    rows += '<td class="order_delivery_date">' + order.order_delivery_date + '</td>';
                    rows += '<td class="oil_name">' + order.oil_name + '</td>';
                    rows += '<td class="party_name">' + order.party_name + '</td>';
                    rows += '<td class="manager_name">' + order.manager_name + '</td>';
                    rows += '<td class="driver_name">' + order.driver_name + '</td>';
                    rows += '<td class="added_by_name">' + order.added_by_name + '</td>';

                    rows += '</tr>';
                });

                $('#orderTable tbody').html(rows);
                // Initialize List.js again with updated data and pagination
                var options = {
                    valueNames: [
                        'order_id',
                        'order_status',
                        'order_size',
                        'order_quality',
                        'order_cost',
                        'order_quantity',
                        'order_order_date',
                        'order_delivery_date',
                        'oil_name',
                        'party_name',
                        'manager_name',
                        'driver_name',
                        'added_by_name'
                    ],
                    page: 5, // Set the number of rows per page
                    pagination: true // Enable pagination
                };
                var orderList = new List('orderList', options);

            } else {
                // Show no result found message
                $('.noresult').show();
            }
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}

function fetchMOrdersData(manager_id) {

    $.ajax({
        url: 'server/data_loader.php',
        type: 'GET',
        data: {
            fetchOrderRequest: true
        },
        dataType: 'json',
        success: function (response) {
            // Clear the existing table rows
            $('#orderTable tbody').empty();
            // Populate the table with oils data
            if (response.length > 0) {

                var rows = '';
                $.each(response, function (index, order) {
                    var badge_color;
                    if (order.order_status == 'new') {
                        badge_color = 'bg-info';
                    } else if (order.order_status == 'dispatched') {
                        badge_color = 'bg-warning';
                    } else if (order.order_status == 'delivered') {
                        badge_color = 'bg-success';
                    } else if (order.order_status == 'rejected' || order.order_status == 'returns' || order.order_status == 'cancelled') {
                        badge_color = 'bg-danger';
                    } else {
                        badge_color = 'bg-info';
                    }
                    if (manager_id == order.order_manager_id) {


                        rows += '<tr>';
                        rows += '<td scope="row">';
                        rows += '<div class="form-check">';
                        rows += '<input class="form-check-input" type="checkbox" name="chk_child" value="option1">';
                        rows += '</div>';
                        rows += '</td>';
                        rows += '<td>';
                        rows += '<div class="d-flex gap-2">';
                        rows += '<div class="edit">';
                        rows += '<button class="btn btn-sm btn-success update-status-btn" data-bs-toggle="modal" data-bs-target="#showPassword" data-order-id="' + order.order_id + '"> <span class="mdi mdi-update"></span></button>';
                        rows += '</div>';
                        rows += '<div class="remove">';
                        rows += '<button class="btn btn-sm btn-info assign-driver-btn"  data-bs-toggle="modal" data-bs-target="#assignDriver" data-order-id="' + order.order_id + '"><span class="mdi mdi-account-arrow-right-outline"></span></button>';
                        rows += '</div>';
                        rows += '</div>';
                        rows += '</td>';
                        rows += '<td class="order_id">' + order.order_id + '</td>';
                        rows += '<td class="order_status"><span class="badge ' + badge_color + ' text-uppercase">' + order.order_status + '</span></td>';
                        rows += '<td class="order_size">' + order.order_size + '</td>';
                        rows += '<td class="order_quality">' + order.order_quality + '</td>';
                        rows += '<td class="order_quantity">' + order.order_quantity + '</td>';
                        rows += '<td class="order_order_date">' + order.order_order_date + '</td>';
                        rows += '<td class="order_dispatch_time">' + order.order_dispatch_time + '</td>';
                        rows += '<td class="order_delivery_date">' + order.order_delivery_date + '</td>';
                        rows += '<td class="oil_name">' + order.oil_name + '</td>';
                        rows += '<td class="party_name">' + order.party_name + '</td>';
                        rows += '<td class="party_address">' + order.party_address + '</td>';
                        rows += '<td class="manager_name">' + order.manager_name + '</td>';
                        rows += '<td class="driver_name">' + order.driver_name + '</td>';
                        rows += '<td class="added_by_name">' + order.added_by_name + '</td>';

                        rows += '</tr>';
                    }
                });

                $('#orderTable tbody').html(rows);
                // Initialize List.js again with updated data and pagination
                var options = {
                    valueNames: [
                        'order_id',
                        'order_status',
                        'order_size',
                        'order_quality',
                        'order_cost',
                        'order_quantity',
                        'order_order_date',
                        'order_dispatch_time',
                        'order_delivery_date',
                        'oil_name',
                        'party_name',
                        'party_address',
                        'manager_name',
                        'driver_name',
                        'added_by_name'
                    ],
                    page: 5, // Set the number of rows per page
                    pagination: true // Enable pagination
                };
                var orderList = new List('orderList', options);

            } else {
                // Show no result found message
                $('.noresult').show();
            }
        },
        error: function () {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}

// Function to fetch oil names using Ajax
function fetchOilNames() {
    $.ajax({
        url: 'server/data_loader.php', // Update the URL with your server endpoint
        type: 'GET',
        data: {
            fetchOilNamesRequest: true
        }, // Send any required data
        dataType: 'json',
        success: function (response) {
            // Clear existing options
            $('#oil-name').empty();

            // Populate the select input options with oil names
            if (response.length > 0) {
                $.each(response, function (index, oil) {
                    $('#oil-name').append($('<option>', {
                        value: oil.id,
                        text: oil.name
                    }));
                });
            } else {
                // If no oil names fetched, display a default message
                $('#oil-name').append($('<option>', {
                    text: 'No oil names found'
                }));
            }
        },
        error: function () {
            // Display an error message if Ajax request fails
            $('#oil-name').empty().append($('<option>', {
                text: 'Error loading oil names'
            }));
        }
    });
}

function fetchPartyNames() {
    $.ajax({
        url: 'server/data_loader.php', // Update the URL with your server endpoint
        type: 'GET',
        data: {
            fetchPartyNamesRequest: true
        }, // Send any required data
        dataType: 'json',
        success: function (response) {
            // Clear existing options
            $('#party-name').empty();

            // Populate the select input options with party names
            if (response.length > 0) {
                $.each(response, function (index, party) {
                    $('#party-name').append($('<option>', {
                        value: party.id,
                        text: party.name
                    }));
                });
            } else {
                // If no party names fetched, display a default message
                $('#party-name').append($('<option>', {
                    text: 'No party names found'
                }));
            }
        },
        error: function () {
            // Display an error message if Ajax request fails
            $('#party-name').empty().append($('<option>', {
                text: 'Error loading party names'
            }));
        }
    });
}

function fetchManagerNames() {
    $.ajax({
        url: 'server/data_loader.php', // Update the URL with your server endpoint
        type: 'GET',
        data: {
            fetchManagerNamesRequest: true
        }, // Send any required data
        dataType: 'json',
        success: function (response) {
            // Clear existing options
            $('#manager-name').empty();

            // Populate the select input options with manager names
            if (response.length > 0) {
                $.each(response, function (index, manager) {
                    if(manager.user_type=='manager'){
                        $('#manager-name').append($('<option>', {
                            value: manager.id,
                            text: manager.fullname
                        }));

                    }
                    
                });
            } else {
                // If no manager names fetched, display a default message
                $('#manager-name').append($('<option>', {
                    text: 'No manager names found'
                }));
            }
        },
        error: function () {
            // Display an error message if Ajax request fails
            $('#manager-name').empty().append($('<option>', {
                text: 'Error loading manager names'
            }));
        }
    });
}

function fetchDriverNames() {

    $.ajax({
        url: 'server/data_loader.php', // Update the URL with your server endpoint
        type: 'GET',
        data: {
            fetchDriverNamesRequest: true
        }, // Send any required data
        dataType: 'json',
        success: function (response) {
            
            // Clear existing options
            $('#driver-name').empty();

            // Populate the select input options with manager names
            if (response.length > 0) {
                $.each(response, function (index, driver) {
                    $('#driver-name').append($('<option>', {
                        value: driver.id,
                        text: driver.name + " | "+ driver.vehicle_number
                    }));
                    
                });
            } else {
                // If no manager names fetched, display a default message
                $('#driver-name').append($('<option>', {
                    text: 'No driver names found'
                }));
            }
        },
        error: function () {
            // Display an error message if Ajax request fails
            $('#driver-name').empty().append($('<option>', {
                text: 'Error loading driver names'
            }));
        }
    });
}

function countManagers() {

    $.ajax({
        url: 'server/data_loader.php', // Update the URL with your server endpoint
        type: 'GET',
        data: {
            fetchManagerNamesRequest: true
        }, // Send any required data
        dataType: 'json',
        success: function (response) {
            if (response.length > 0) {
                $('.manager-counter').text(response.length);
            } else {
                $('.manager-counter').text('0');
            }
        },
        error: function () {
            $('.manager-counter').text('Error');
        }
    });
}

function countParties() {
    $.ajax({
        url: 'server/data_loader.php', // Update the URL with your server endpoint
        type: 'GET',
        data: {
            fetchPartyNamesRequest: true
        }, // Send any required data
        dataType: 'json',
        success: function (response) {
            if (response.length > 0) {
                $('.party-counter').text(response.length);
            } else {
                $('.party-counter').text('0');
            }
        },
        error: function () {
            $('.party-counter').text('Error');
        }
    });
}

function countDrivers() {

    $.ajax({
        url: 'server/data_loader.php', // Update the URL with your server endpoint
        type: 'GET',
        data: {
            fetchDriverNamesRequest: true
        }, // Send any required data
        dataType: 'json',
        success: function (response) {
            if (response.length > 0) {
                $('.driver-counter').text(response.length);
            } else {
                $('.driver-counter').text('0');
            }
        },
        error: function () {
            $('.driver-counter').text('Error');
        }
    });
}

function countAdminOrders(addedBy) {

    $.ajax({
        url: 'server/data_loader.php', // Update the URL with your server endpoint
        type: 'GET',
        data: {
            fetchAdminOrderCountRequest: true,
            addedBy:addedBy
        }, // Send any required data
        dataType: 'json',
        success: function (response) {
            var total_revenue=0;
            if (response.length > 0) {
                $('.order-counter').text(response.length);
                
                $.each(response, function (index, order) {
                    total_revenue+=parseFloat(order.cost);  
                });
                $('.revenue-counter').text(total_revenue);
            } else {
                $('.revenue-counter').text(total_revenue);
            }
        },
        error: function () {
            $('.order-counter').text('Error');
            $('.revenue-counter').text('Error');
        }
    });
}
function countManagerOrders(managerId) {

    $.ajax({
        url: 'server/data_loader.php', // Update the URL with your server endpoint
        type: 'GET',
        data: {
            fetchManagerOrderCountRequest: true,
            managerId:managerId
        }, // Send any required data
        dataType: 'json',
        success: function (response) {
            if (response.length > 0) {
                $('.manager-order-counter').text(response.length);
            } else {
                $('.manager-order-counter').text('0');
            }
        },
        error: function () {
            $('.manager-order-counter').text('Error');
        }
    });
}


// Function to delete oil record using AJAX
function deleteOilRecord(oilId) {
    $.ajax({
        url: 'server/data_handler.php',
        type: 'POST',
        data: {
            delete_oil_id: oilId,
            deleteOilRequest: true
        },
        success: function (response) {
            // Refresh the table after successful delete

            fetchOilsData();
            console.error(response);
            $('#deleteRecordModal').modal('hide');
            if (response == "success") {

                Swal.fire({
                    icon: 'success',
                    title: 'Successful',
                    text: 'Oil brand name successfully deleted!',
                });
            } else {
                console.error(response);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Oil brand name failed to delete!',
                });
            }
        },
        error: function () {
            $('#deleteRecordModal').modal('hide');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}

function deletePartyRecord(partyId) {
    $.ajax({
        url: 'server/data_handler.php',
        type: 'POST',
        data: {
            delete_party_id: partyId,
            deletePartyRequest: true
        },
        success: function (response) {
            // Refresh the table after successful delete

            fetchPartiesData();
            console.error(response);
            $('#deleteRecordModal').modal('hide');
            if (response == "success") {

                Swal.fire({
                    icon: 'success',
                    title: 'Successful',
                    text: 'Party successfully deleted!',
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Party failed to delete!',
                });
            }
        },
        error: function () {
            $('#deleteRecordModal').modal('hide');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}

function deleteManagerRecord(managerId) {
    $.ajax({
        url: 'server/data_handler.php',
        type: 'POST',
        data: {
            delete_manager_id: managerId,
            deleteManagerRequest: true
        },
        success: function (response) {
            // Refresh the table after successful delete

            fetchManagersData();
            console.error(response);
            $('#deleteRecordModal').modal('hide');
            if (response == "success") {

                Swal.fire({
                    icon: 'success',
                    title: 'Successful',
                    text: 'Manager successfully deleted!',
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Manager failed to delete!',
                });
            }
        },
        error: function () {
            $('#deleteRecordModal').modal('hide');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}

function deleteDriverRecord(driverId) {
    $.ajax({
        url: 'server/data_handler.php',
        type: 'POST',
        data: {
            driverId: driverId,
            deleteDriverRequest: true
        },
        success: function (response) {
            // Refresh the table after successful delete

            fetchDriversData();
            console.error(response);
            $('#deleteRecordModal').modal('hide');
            if (response == "success") {

                Swal.fire({
                    icon: 'success',
                    title: 'Successful',
                    text: 'Driver successfully deleted!',
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Driver failed to delete!',
                });
            }
        },
        error: function () {
            $('#deleteRecordModal').modal('hide');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}
function deleteOrderRecord(orderId) {
    $.ajax({
        url: 'server/data_handler.php',
        type: 'POST',
        data: {
            delete_order_id: orderId,
            deleteOrderRequest: true
        },
        success: function (response) {
            // Refresh the table after successful delete

            fetchOrdersData();
            console.error(response);
            $('#deleteRecordModal').modal('hide');
            if (response == "success") {

                Swal.fire({
                    icon: 'success',
                    title: 'Successful',
                    text: 'Order successfully deleted!',
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Order failed to delete!',
                });
            }
        },
        error: function () {
            $('#deleteRecordModal').modal('hide');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}


function UpdateOrderStatus(orderId, newStatus,dispatchTime) {
    $.ajax({
        url: 'server/data_handler.php',
        type: 'POST',
        data: {
            orderId: orderId,
            newStatus: newStatus,
            dispatchTime: dispatchTime,
            UpdateOrderStatusRequest: true
        },
        success: function (response) {
            // Refresh the table after successful delete

            fetchMOrdersData(manager_id);
            console.error(response);
            $('#deleteRecordModal').modal('hide');
            if (response == "success") {

                Swal.fire({
                    icon: 'success',
                    title: 'Successful',
                    text: 'Order status successfully updated!',
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Order status failed to update!',
                });
            }
        },
        error: function () {
            $('#deleteRecordModal').modal('hide');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}

function orderReport(startDate, endDate,manager_id) {
    $.ajax({
        url: 'server/data_handler.php',
        type: 'GET',
        data: {
            startDate: startDate,
            endDate: endDate,
            OrderReportRequest: true
        },
        success: function (response) {
            // Clear the existing table rows
            $('#orderTable tbody').empty();
            // Populate the table with oils data
            if (response.length > 0) {

                var rows = '';
                $.each(response, function (index, order) {
                    var badge_color;
                    if (order.order_status == 'new') {
                        badge_color = 'bg-info';
                    } else if (order.order_status == 'dispatched') {
                        badge_color = 'bg-warning';
                    } else if (order.order_status == 'delivered') {
                        badge_color = 'bg-success';
                    } else if (order.order_status == 'rejected' || order.order_status == 'returns' || order.order_status == 'cancelled') {
                        badge_color = 'bg-danger';
                    } else {
                        badge_color = 'bg-info';
                    }
                    if (manager_id == order.order_manager_id) {


                        rows += '<tr>';
                        rows += '<td class="order_id">' + order.order_id + '</td>';
                        rows += '<td class="order_status"><span class="badge ' + badge_color + ' text-uppercase">' + order.order_status + '</span></td>';
                        rows += '<td class="order_size">' + order.order_size + '</td>';
                        rows += '<td class="order_quality">' + order.order_quality + '</td>';
                        rows += '<td class="order_quantity">' + order.order_quantity + '</td>';
                        rows += '<td class="order_order_date">' + order.order_order_date + '</td>';
                        rows += '<td class="order_dispatch_time">' + order.order_dispatch_time + '</td>';
                        rows += '<td class="order_delivery_date">' + order.order_delivery_date + '</td>';
                        rows += '<td class="oil_name">' + order.oil_name + '</td>';
                        rows += '<td class="party_name">' + order.party_name + '</td>';
                        rows += '<td class="party_address">' + order.party_address + '</td>';
                        rows += '<td class="manager_name">' + order.manager_name + '</td>';
                        rows += '<td class="driver_name">' + order.driver_name + '</td>';
                        rows += '<td class="added_by_name">' + order.added_by_name + '</td>';

                        rows += '</tr>';
                    }
                });

                $('#reportTable tbody').html(rows);
          

            } else {
                // Show no result found message
                $('.noresult').show();
            }
        },
        error: function () {
            $('#assignDriver').modal('hide');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}

function assignDriver(orderId, driverId) {
    $.ajax({
        url: 'server/data_handler.php',
        type: 'POST',
        data: {
            orderId: orderId,
            driverId: driverId,
            AssignDriverRequest: true
        },
        success: function (response) {
            // Refresh the table after successful delete

            fetchMOrdersData(manager_id);
            console.error(response);
            $('#assignDriver').modal('hide');
            if (response == "success") {

                Swal.fire({
                    icon: 'success',
                    title: 'Successful',
                    text: 'Driver successfully assigned!',
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Driver failed to assigned!',
                });
            }
        },
        error: function () {
            $('#assignDriver').modal('hide');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred. Please try again later.',
            });
        }
    });
}

$(document).ready(function () {




    // 

    // 


    $("#login-btn").click(function (e) {
        var username = $("#username").val();
        var password = $("#password").val();

        e.preventDefault();
        // Make the AJAX request to the PHP backend
        $.ajax({
            type: "POST",
            url: "server/data_handler.php",
            data: {
                loginRequest: true,
                username: username,
                password: password
            },
            success: function (response) {
                console.debug(response);
                if (response === "success") {
                    // Redirect to the Dashboard page
                    window.location.href = "dashboard.php";
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Invalid username or password.',
                    });
                }

            },
            error: function (xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again later.',
                });
            }
        });
    });


    $("#insert-oil").click(function (e) {


        var oilName = $("#oil-name").val();

        if (oilName != '') {

            e.preventDefault(); // Prevent form submission

            // Make the AJAX request to insert data into the database
            $.ajax({
                type: "POST",
                url: "server/data_handler.php",
                data: {
                    insertOilRequest: true,
                    oilName: oilName
                },
                success: function (response) {

                    if (response == "success") {
                        console.debug(response);

                        Swal.fire({
                            icon: 'success',
                            title: 'Successful',
                            text: 'Oil brand name successfully inserted!',
                        });
                    } else {
                        console.error(response);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Oil brand name failed to insert. May be duplication occurred !',
                        });
                    }
                    $("#oil-name").val('');
                    $('#showModal').modal('hide');
                    fetchOilsData();
                },
                error: function (xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred. Please try again later.',
                    });

                }
            });
        }
    });

    $("#insert-party").click(function (e) {


        var partyName = $("#party-name").val();
        var partyPhone = $("#party-phone").val();
        var partyAddress = $("#party-address").val();
        var partyPayment = $("#party-payment").val();



        if (partyName != '' && partyPhone != '' && partyAddress != '' && partyPayment != '') {

            e.preventDefault(); // Prevent form submission


            // Make the AJAX request to insert data into the database
            $.ajax({
                type: "POST",
                url: "server/data_handler.php",
                data: {
                    insertPartyRequest: true,
                    partyName: partyName,
                    partyPhone: partyPhone,
                    partyAddress: partyAddress,
                    partyPayment: partyPayment,
                },
                success: function (response) {
                    console.debug(response);

                    if (response == "success") {

                        Swal.fire({
                            icon: 'success',
                            title: 'Successful',
                            text: 'Party details successfully inserted!',
                        });
                    } else {
                        console.error(response);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Party details failed to insert. May be duplication occurred !',
                        });
                    }
                    $("#party-name").val('');
                    $("#party-address").val('');
                    $("#party-phone").val('');
                    $('#showModal').modal('hide');
                    fetchPartiesData();
                },
                error: function (xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred. Please try again later.',
                    });

                }
            });
        }
    });

    $("#insert-manager").click(function (e) {


        var managerFullname = $("#manager-fullname").val();
        var managerUsername = $("#manager-username").val();
        var managerPassword = $("#manager-password").val();
        var managerKYC = $("#manager-kyc").val();
        var managerType = $("#manager-type").val();



        if (managerFullname != '' && managerUsername != '' && managerPassword != '' && managerType != '' && managerKYC != '') {

            e.preventDefault(); // Prevent form submission


            // Make the AJAX request to insert data into the database
            $.ajax({
                type: "POST",
                url: "server/data_handler.php",
                data: {
                    insertManagerRequest: true,
                    managerFullname: managerFullname,
                    managerUsername: managerUsername,
                    managerPassword: managerPassword,
                    managerKYC: managerKYC,
                    managerType: managerType,
                },
                success: function (response) {
                    console.debug(response);

                    if (response == "success") {

                        Swal.fire({
                            icon: 'success',
                            title: 'Successful',
                            text: 'Manager details successfully inserted!',
                        });
                    } else {
                        console.error(response);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Manager details failed to insert. May be duplication occurred !',
                        });
                    }
                    $("#manager-fullname").val('');
                    $("#manager-username").val('');
                    $("#manager-password").val('');
                    $("#manager-kyc").val('');
                    $('#showModal').modal('hide');
                    fetchManagersData();
                },
                error: function (xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred. Please try again later.',
                    });

                }
            });
        }
    });

    $("#insert-driver").click(function (e) {


        var driverName = $("#driver-name").val();
        var driverPhone = $("#driver-phone").val();
        var vehicleNumber = $("#vehicle-number").val();
        var driverDetails = $("#driver-details").val();



        if (driverName != '' && driverPhone != '' && vehicleNumber != '') {

            e.preventDefault(); // Prevent form submission


            // Make the AJAX request to insert data into the database
            $.ajax({
                type: "POST",
                url: "server/data_handler.php",
                data: {
                    insertDriverRequest: true,
                    driverName: driverName,
                    driverPhone: driverPhone,
                    vehicleNumber: vehicleNumber,
                    driverDetails: driverDetails,
                },
                success: function (response) {
                    console.debug(response);

                    if (response == "success") {

                        Swal.fire({
                            icon: 'success',
                            title: 'Successful',
                            text: 'Driver details successfully inserted!',
                        });
                    } else {
                        console.error(response);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Driver details failed to insert!',
                        });
                    }
                    $("#driver-name").val('');
                    $("#driver-phone").val('');
                    $("#vehicle-number").val('');
                    $("#driver-details").val('');
                    $('#showModal').modal('hide');
                    fetchDriversData();
                },
                error: function (xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred. Please try again later.',
                    });

                }
            });
        }
    });


    $("#insert-order").click(function (e) {


        var orderSize = $("#order-size").val();
        var orderQuality = $("#order-quality").val();
        var orderCost = $("#order-cost").val();
        var orderQuantity = $("#order-quantity").val();
        var orderDate = $("#order-date").val();
        var orderDeliveryDate = $("#order-delivery-date").val();
        var oilId = $("#oil-name").val();
        var partyId = $("#party-name").val();
        var managerId = $("#manager-name").val();
        var addedBy = $("#added-by").val();;

        console.debug(orderDate);


        if (orderSize != '' &&
            orderQuality != '' &&
            orderCost != '' &&
            orderQuantity != '' &&
            orderDate != '' &&
            orderDeliveryDate != '' &&
            oilId != '' &&
            partyId != '' &&
            managerId != '' &&
            addedBy != ''
        ) {

            e.preventDefault(); // Prevent form submission

            // Make the AJAX request to insert data into the database
            $.ajax({
                type: "POST",
                url: "server/data_handler.php",
                data: {
                    insertOrderRequest: true,
                    orderSize: orderSize,
                    orderQuality: orderQuality,
                    orderCost: orderCost,
                    orderQuantity: orderQuantity,
                    orderDate: orderDate,
                    orderDeliveryDate: orderDeliveryDate,
                    oilId: oilId,
                    partyId: partyId,
                    managerId: managerId,
                    addedBy: addedBy
                },
                success: function (response) {

                    if (response == "success") {
                        console.debug(response);

                        Swal.fire({
                            icon: 'success',
                            title: 'Successful',
                            text: 'Order successfully added!',
                        });
                    } else {
                        console.error(response);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Order failed to insert!',
                        });
                    }
                    $('#showModal').modal('hide');
                    fetchOrdersData();
                },
                error: function (xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred. Please try again later.',
                    });

                }
            });
        }
    });

    $("#new-password-btn").click(function (e) {

        var userId = $("#user-id").val();
        var newPassword = $("#new-password").val();

        if (userId != '' && newPassword != '') {

            e.preventDefault(); // Prevent form submission

            // Make the AJAX request to insert data into the database
            $.ajax({
                type: "POST",
                url: "server/data_handler.php",
                data: {
                    updatePasswordRequest: true,
                    userId: userId,
                    newPassword: newPassword
                },
                success: function (response) {

                    if (response == "success") {
                        console.debug(response);

                        Swal.fire({
                            icon: 'success',
                            title: 'Successful',
                            text: 'New Password successfully updated!',
                        });
                    } else {
                        console.error(response);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'New password failed to update!',
                        });
                    }
                    $("#new-password").val('');
                    $('#showModal').modal('hide');
                },
                error: function (xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred. Please try again later.',
                    });

                }
            });
        }
    });
    // Handle search input
    // $('.search').on('keyup', function () {
    //     var searchString = $(this).val();
    //     userList.search(searchString);
    // });

    $(document).on('click', '.show-password-btn', function () {
        var showPassword = $(this).data('show-password');
        $('#manager-show-password').val(showPassword);
    });

    $(document).on('click', '.remove-item-btn', function () {
        var oilId = $(this).data('oil-id');
        // Handle delete confirmation button click
        $('#delete-record').on('click', function () {

            console.error(oilId);
            deleteOilRecord(oilId); // Call the function to delete the oil record
        });

    });



    $(document).on('click', '.remove-party-btn', function () {
        var partyId = $(this).data('party-id');
        // Handle delete confirmation button click
        $('#delete-party').on('click', function () {

            deletePartyRecord(partyId); // Call the function to delete the oil record
        });

    });

    $(document).on('click', '.remove-manager-btn', function () {
        var managerId = $(this).data('manager-id');
        // Handle delete confirmation button click
        $('#delete-manager').on('click', function () {

            deleteManagerRecord(managerId); // Call the function to delete the oil record
        });

    });

    $(document).on('click', '.remove-driver-btn', function () {
        var driverId = $(this).data('driver-id');
        // Handle delete confirmation button click
        $('#delete-driver').on('click', function () {

            deleteDriverRecord(driverId); // Call the function to delete the oil record
        });

    });

    $(document).on('click', '.remove-order-btn', function () {
        var orderId = $(this).data('order-id');
        // Handle delete confirmation button click
        $('#delete-order').on('click', function () {

            deleteOrderRecord(orderId); // Call the function to delete the oil record
        });

    });

    $(document).on('click', '.update-status-btn', function () {
        var orderId = $(this).data('order-id');
        $('#update-status').on('click', function () {
            var newStatus = $('#new-status').val();
            var dispatchTime = $('#dispatch-time').val();

            UpdateOrderStatus(orderId, newStatus,dispatchTime); // Call the function to delete the oil record
        });

    });

    $(document).on('click', '.assign-driver-btn', function () {
        var orderId = $(this).data('order-id');
        $('#assign-driver').on('click', function () {
            var driverId = $('#driver-name').val();

            assignDriver(orderId, driverId); // Call the function to delete the oil record
        });

    });

    $("#delete-multiple-btn").click(function () {
        var checkedRows = $('#customerTable tbody input[type="checkbox"]:checked');


        // Check if any checkboxes are checked
        if (checkedRows.length > 0) {
            // Create an array to store the IDs of selected oils
            var selectedOilIds = [];

            // Loop through the checked checkboxes and extract the oil IDs
            checkedRows.each(function () {
                var oilId = $(this).closest('tr').find('.oil_id').text();

                selectedOilIds.push(oilId);
            });

            // Call the delete function for each selected oil ID
            selectedOilIds.forEach(function (oilId) {
                deleteOilRecord(oilId);
            });
        } else {
            // If no checkboxes are checked, show a message
            Swal.fire({
                icon: 'warning',
                title: 'No Rows Selected',
                text: 'Please select at least one row to delete.',
            });
        }

    });

    $("#delete-multiple-party-btn").click(function () {
        var checkedRows = $('#partyTable tbody input[type="checkbox"]:checked');


        // Check if any checkboxes are checked
        if (checkedRows.length > 0) {
            // Create an array to store the IDs of selected oils
            var selectedPartyIds = [];

            // Loop through the checked checkboxes and extract the oil IDs
            checkedRows.each(function () {
                var partyId = $(this).closest('tr').find('.party_id').text();

                selectedPartyIds.push(partyId);
            });

            // Call the delete function for each selected oil ID
            selectedPartyIds.forEach(function (partyId) {
                deletePartyRecord(partyId);
            });
        } else {
            // If no checkboxes are checked, show a message
            Swal.fire({
                icon: 'warning',
                title: 'No Rows Selected',
                text: 'Please select at least one row to delete.',
            });
        }

    });

    $("#delete-multiple-manager-btn").click(function () {
        var checkedRows = $('#managerTable tbody input[type="checkbox"]:checked');


        // Check if any checkboxes are checked
        if (checkedRows.length > 0) {

            var selectedManagerIds = [];

            checkedRows.each(function () {
                var managerId = $(this).closest('tr').find('.manager_id').text();

                selectedManagerIds.push(managerId);
            });


            selectedManagerIds.forEach(function (managerId) {
                deleteManagerRecord(managerId);
            });
        } else {
            // If no checkboxes are checked, show a message
            Swal.fire({
                icon: 'warning',
                title: 'No Rows Selected',
                text: 'Please select at least one row to delete.',
            });
        }

    });

    $("#delete-multiple-driver-btn").click(function () {
        var checkedRows = $('#driverTable tbody input[type="checkbox"]:checked');


        // Check if any checkboxes are checked
        if (checkedRows.length > 0) {

            var selectedDriverIds = [];

            checkedRows.each(function () {
                var driverId = $(this).closest('tr').find('.driver_id').text();

                selectedDriverIds.push(driverId);
            });


            selectedDriverIds.forEach(function (driverId) {
                deleteDriverRecord(driverId);
            });
        } else {
            // If no checkboxes are checked, show a message
            Swal.fire({
                icon: 'warning',
                title: 'No Rows Selected',
                text: 'Please select at least one row to delete.',
            });
        }

    });

    $("#delete-multiple-order-btn").click(function () {
        var checkedRows = $('#orderTable tbody input[type="checkbox"]:checked');


        // Check if any checkboxes are checked
        if (checkedRows.length > 0) {

            var selectedOrderIds = [];

            checkedRows.each(function () {
                var orderId = $(this).closest('tr').find('.order_id').text();

                selectedOrderIds.push(orderId);
            });


            selectedOrderIds.forEach(function (orderId) {
                deleteOrderRecord(orderId);
            });
        } else {
            // If no checkboxes are checked, show a message
            Swal.fire({
                icon: 'warning',
                title: 'No Rows Selected',
                text: 'Please select at least one row to delete.',
            });
        }

    });

    $(document).on('click', '.show-report-btn', function () {
        var manager_id = $(this).data('manager-id');
        $('#print-order-report').on('click', function () {
            
            var startDate = $('#start-date').val();
            var endDate = $('#end-date').val();

  
            setTimeout(function() {
                $('#report-header').hide();
                orderReport(startDate,endDate,manager_id);
                window.print();
                // Hide the table again after printing
                
            }, 1000);
            setTimeout(function() {
                $('#report-header').show();
                
            }, 1000);
            

            //assignDriver(orderId, driverId); // Call the function to delete the oil record
        });

    });

});