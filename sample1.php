<?php
    session_start();
?>
<?php
    $user=$_SESSION["user"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dropdown Example</title>
</head>
<body>
<form method="POST" action="sub.php">

<input type="text" name="username" value="<?php echo $user;?>">

<input type="time" id="current-time" name="time" class="time-picker">

<input type="date" id="current-date" name="tdate" class="time-picker">

<select name="status" id="status" required> 
<option disabled selected hidden>select the status</option>
<option value="active">active</option>
<option value="break">break</option>
<option value="logout">logout</option>
</select><br>
    
<input type="submit" value="submit" name="submit">
</form>   

<table class="table table-striped border rounded">
            <tr class="bg-warning">
            <th scope="col">id</th>
                <th scope="col">userName</th>
                <th scope="col">status</th>
                <th scope="col">Date</th>
                <th scope="col">time</th>
                <th scope="col">time1</th>
                <th scope="col">Total</th>
    </tr>
<?php
                include "connect.php";
                $i=1;
                $res=mysqli_query($db,"SELECT * FROM ttime");
                while($row = mysqli_fetch_array($res)){?>

<tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $row['username'];?></td>
                <td><?php echo $row['status'];?></td>
                <td><?php echo $row['tdate'];?></td>
                <td><?php echo $row['time'];?></td>
                <td><?php echo $row['time1'];?></td>
                <td><?php echo $row['total'];?></td>  
                <td><button type="button" class="btn btn-danger mt-1" style="font-size:13px"
                 onclick="location.href='delete.php?id=<?php echo $row['id'];?>'">Delete</button></td>
                


               
</tr>

            <?php 
                }
            ?> 
</table>

        <script src="scripts.js"></script>
        <script>
  // JavaScript to set the inputs to the current date and time
  document.addEventListener('DOMContentLoaded', function() {
    const now = new Date();
    const today = now.toISOString().substring(0, 10);
    const time = now.toTimeString().substring(0, 5);

    document.getElementById('current-date').value = today;
    document.getElementById('current-time').value = time;
  });
</script>

          
        <script>setTimeout(function(){location.reload();},60000);</script>
</body>
</html>