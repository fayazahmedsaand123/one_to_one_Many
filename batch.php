<?php

    include("database.php");
    $object = new databaseMit();
    $object -> myConnection();

    if(isset($_GET['update'])) {
        $batchid = $_GET['batchid'];
        $batchname = $_GET['batchname'];
        $batchshift = $_GET['batchshift'];

       $result =  $object -> myUpdateBatch($batchid,$batchname,$batchshift);
        //    echo "<center><h1><b>Updated Successfully</b></h1></center>";
        if ($result) {
            echo "<center><h1><b>Update Successfully</b></h1></center>";
        } else {
            echo "<center><h1><b>Update Failed</b></h1></center>";
        }
    }

    else if(isset($_GET['delete'])) {
        $batchid = $_GET['batchid'];

        echo "<center><h1><b>BatchID: ".$batchid;

    /*    $object -> myDeleteBatch($batchid);
            echo "<center><h1><b>Deleted Successfully</b></h1></center>"; */
    }

    else if(isset($_GET['add'])) {
        $programid = $_GET['programid'];
        $batchname = $_GET['batchname'];
        $batchshift = $_GET['batchshift'];

    /*    echo "<br>ProgramID: ".$programid;
        echo "<br>BatchName: ".$batchname;
        echo "<br>batchShift: ".$batchshift;  */

        $object -> myAddBatch($programid,$batchname,$batchshift);
        //    echo "<center><h1><b>Added Successfully"; 
    }

    else if(isset($_GET['load'])) {
        $result = $object -> myInstitute();
      //  $rows = $result -> num_rows;
        echo "<center>";
        echo "<h1>Institute</h1>";
        echo "Select Institute <select id='instituteselect'>";
        echo "<option>Select Institute</option>";
        echo "</center>";
        $rows = $result -> num_rows;
        if($rows > 0) {

            while($row = $result -> fetch_assoc()) {
                echo "<option value='".$row['instituteid']."'>".$row['institutename']."</option>";
            }
            echo "</select>";
        }
    }

    else if(isset($_GET['instituteid'])) {
        $instituteid = $_GET['instituteid'];

        $result = $object -> myProgram($instituteid);

        echo "<center>";
        echo "<h1>Program</h1>";
        echo "Select Program <select id='programselect' name='programname'>";
        echo "<option>Select Program</option>";
        $rows = $result -> num_rows;
        if($rows > 0) {
            while($row = $result -> fetch_assoc()) {
                echo "<option value='".$row['programid']."'>".$row['programname']."</option>";
            }
            echo "</select>";
        }
    }

    else if(isset($_GET['programid'])) {
        $programid = $_GET['programid'];

        $result = $object -> myBatch($programid);

        echo "<center>";
        echo "<h1>Batch</h1>";
        echo "</center>";

        $rows = $result -> num_rows;
        if($rows > 0) {
            echo "<center>";
            echo "<table border='1'>";
          //  echo "<th>Instituteid</th>";
            echo "<th>Batchid</th>";
            echo "<th>Batchname</th>";
            echo "<th>Batchshift</th>";
            echo "<th>Update</th>";
            echo "<th>Delete</th>";

        //    $rows = $result -> num_rows;
         //   if($rows > 0) {

            $instituteid = 1;
                while($row = $result -> fetch_assoc()) {
                  //  echo "<tr><td><input type='text' name='instituteid' id='instituteid$instituteid' value='".$row['instituteid']."'></td>";
                    echo "<tr><td><input type='text' name='batchid' id='batchid$instituteid' value='".$row['batchid']."'></td>";
                    echo "<td><input type='text' name='batchname' id='batchname$instituteid' value='".$row['batchname']."'></td>";
                    echo "<td><input type='text' name='batchshift' id='batchshift$instituteid' value='".$row['batchshift']."'></td>";

                    echo "<td><button fas='$instituteid' id='updatebtn' value='update'>Update</button></td>";
                    echo "<td><button fas='$instituteid' id='deletebtn' value='delete'>Delete</button></td>";
                    echo "</tr>";

                    $instituteid++;
                }
        }
        echo "</table>";

        echo "<center>";
        echo "<h1>Add Data</h1>";
        echo "<label>Enter Batch Name</label>";
        echo "<input type='text' name='batchname' id='batchname' placeholder='Enter Batch Name'>";
        echo "<br><br>";
        echo "<label>Enter Batch Shift</label>";
        echo "<input type='text' name='batchshift' id='batchshift' placeholder='Enter Batch Script'>";
        echo "<br><br>";
        echo "<button id='addbtn' value='add'>Add</button>";  

    }

    $object -> closeConnection();


?>