<?php
// php script to send the data to the db
if (isset($_POST['order'])) {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $persons = $_POST['persons'];
    $dating = $_POST['dating'];

    //check if any of the fields are empty
    if ($name == '' || $phone == '' || $email == '' || $persons == '' || $dating == '') {
        echo "<script>
        alert('Please fill in all fields');
        window.history.back();
        </script>";
        exit();
    } 
    else {
        //locate connection string to establish db connection
        require('../dbconnect/dbconn.php');

        $query = "INSERT INTO reservations(`name`, `phone`, `email`, `persons`, `reservation_date`) 
                  VALUES ('$name', '$phone', '$email', '$persons', '$dating')";

        //executing query to insert data into db
        $result = mysqli_query($connectionstatus, $query);

        //check whether data was inserted successfully or not
        if ($result == 1) {
            echo "<script>
            alert('Reservation successful');
             window.location.href = '../index.php';
            </script>";
        } else {
            echo "<script>
            alert('Failed to make reservation');
            window.reload();
            </script>";
        }
    }

}
?>