<?php 
    $server="localhost";
    $user="root";
    $pass="";
    $database="exam_20_10_25";
    $conn=new mysqli($server, $user, $pass, $database);

    if($conn->connect_error){
        die("Database Connection Failed.".$conn->connect_error);
    }else{
        //echo"Database Connection Successful.";
    }

    $id=$_GET['id'];

    $data="delete from patient_entry where id=$id";
        if($conn->query($data)==1){
            echo"Data Delete Successfully.";
        }else{
            echo"Error."."</br>".$conn->error;
        }
?>