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
    $sql="select * from patient_entry where id=$id";
    $update=$conn->query($sql);
    $data=$update->fetch_assoc();
?>

<!DOCTYPE html>
    <head></head>
    <body>
        <form action="update.php" method="post">
            <input type="hidden" name="update_id" value="<?php echo $data['id']; ?>"></br>
            <label>Name:</label>
                <input type="text" name="name" value=""></br>
            <label>Age:</label>
                <input type="number" name="age" value=""></br>
            <label>Address:</label>
                <input type="text" name="address" value=""></br>

            <label>Gender:</label>
                <?php 
                    $data="select id,name from gender";
                    $gen_data=$conn->query($data);

                    while($row=$gen_data->fetch_assoc()){
                ?>
                <input type="radio" name="gender_id" value="<?php echo $row['id']; ?>">
                    <label><?php echo $row['name']; ?></label>
                <?php } ?></br>
            
            <label>Phone:</label>
                <input type="number" name="phone" value=""></br>
            <label>Description:</label>
                <input type="text" name="description" value=""></br></br>
            <input type="submit">
        </form>
    </body>
</html>