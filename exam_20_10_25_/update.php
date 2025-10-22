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

    $nm=""; $age=""; $add=""; $gen_id=""; $phn=""; $des=""; $up_id="";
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
        if($_POST["update_id"]!=""){
           $up_id=$_POST["update_id"];
        }

        $data="update patient_entry set name='$nm', age='$age', address='$add', gender_id='$gen_id',
                phone='$phn', description='$des' where id=$up_id";
        if($conn->query($data)==1){
            echo"Data Update Successfully.";
        }else{
            echo"Error."."</br>".$conn->error;
        }
    }
?>