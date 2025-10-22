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

    $nm=""; $age=""; $add=""; $gen_id=""; $phn=""; $des="";
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        if($_POST["name"]!=""){
           $nm=$_POST["name"];
        }
        if($_POST["age"]!=""){
           $age=$_POST["age"];
        }
        if($_POST["address"]!=""){
           $add=$_POST["address"];
        }
        if($_POST["gender_id"]!=""){
           $gen_id=$_POST["gender_id"];
        }
        if($_POST["phone"]!=""){
           $phn=$_POST["phone"];
        }
        if($_POST["description"]!=""){
           $des=$_POST["description"];
        }

        $data="insert into patient_entry(name, age, address, gender_id, phone, description)
                value('$nm', '$age', '$add', '$gen_id', '$phn', '$des')";
        if($conn->query($data)==1){
            echo"Data Insert Successfully.";
        }else{
            echo"Error."."</br>".$conn->error;
        }
    }
?>