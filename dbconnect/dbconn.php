<!-- database connection string -->
 <?php
    define("server", "localhost");
    define("username", "root");
    define("server_key", "");
    define("dbname", "wilzie_db");

    //now start the connection to the db
    $connectionstatus = mysqli_connect(server, username, server_key, dbname);

    //test the connection if successful or there's a failure
    if($connectionstatus == true){
        //coennection was sucessful
        echo"<script>";
        echo "alert('succefully connected to pharmacyDB')";
        echo"</script>";
    }

    else{
        //connection issue
        echo"<script>";
        echo"alert('Failed to connect to PharmacyDB, try again!')";
        echo"</script>";
    }




?>