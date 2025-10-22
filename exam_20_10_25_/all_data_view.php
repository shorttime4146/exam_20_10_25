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

    $data="select * from patient_entry";
    $view=$conn->query($data);
?>

<table border="1">
    <thead>
        <tr align="center">
            <td width="50px">Id</td>
            <td width="250px">Name</td>
            <td width="50px">Age</td>
            <td width="300px">Address</td>
            <td width="50px">Gender Id</td>
            <td width="50px">Phone</td>            
            <td width="300px">Description</td>
            <td width="200px" colspan="2">Action</td>
        </tr>
    </thead>
    <tbody>
        <?php 
            while($row=$view->fetch_assoc()){
        ?>
        <tr>
            <td width="50px"><?php echo $row['id'] ?></td>
            <td width="250px"><?php echo $row['name'] ?></td>
            <td width="50px"><?php echo $row['age'] ?></td>
            <td width="300px"><?php echo $row['address'] ?></td>
            <td width="50px"><?php echo $row['gender_id'] ?></td>
            <td width="50px"><?php echo $row['phone'] ?></td>            
            <td width="300px"><?php echo $row['description'] ?></td>
            <td width="100px">                
                <a href="update_form.php?id=<?php echo $row['id']; ?>">Update</a>
            </td>
            <td width="100px">                
                <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>