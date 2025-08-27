<?php

    include("database.php");
    $object = new databaseMit();
    $object -> myConnection();

    if(isset($_GET['update'])) {
        $programid = $_GET['programid'];
        $programname = $_GET['programname'];
        $programdscript = $_GET['programdscript'];

        $result = $object -> myUpdateProgram($programid,$programname,$programdscript);
         //   echo "<center><h1><b>Update Successfully</b></h1></center>";
            if ($result) {
                echo "<center><h1><b>Update Successfully</b></h1></center>";
            } else {
                echo "<center><h1><b>Update Failed</b></h1></center>";
         }
    }

    else if(isset($_GET['delete'])) {
        $programid = $_GET['programid'];

        echo "ProgramID: ".$programid;

    //    $object -> myDeleteInstitute($instituteid);
            
    }

    else if(isset($_GET['add'])) {
        $instituteid = $_GET['instituteid'];
        $programname = $_GET['programname'];
        $programdscript = $_GET['programdscript'];

    /*    echo "<br>InstituteID: ".$instituteid;
        echo "<br>ProgramName: ".$programname;
        echo "<br>ProgramidScript: ".$programdscript;  */

        $object -> myAddProgram($instituteid,$programname,$programdscript);
        //   echo "<center><h1><b>Added Successfully</b></h1></center>"; 
    }

    else if(isset($_GET['load'])) {
        $result = $object -> myInstitute();
        $rows = $result -> num_rows;
        echo "<center>";
        echo "<h1>Institute</h1>";
        echo "<b>Select Institute</b> <select id='instituteselect'>";
        echo "<option>Select Institute</option>";
        echo "</center>";
        $rows = $result -> num_rows;
        if($result -> num_rows > 0) {

            while($row = $result -> fetch_assoc()) {
                echo "<option value='".$row['instituteid']."'>".$row['institutename']."</option>";
            }
        }
        echo "</select>";
    }

    else if(isset($_GET['instituteid'])) {
        $instituteid = $_GET['instituteid'];

        $result = $object -> myProgram($instituteid);

        echo "<center>";
        echo "<h1>Program</h1>";
        echo "</center>";

        $rows = $result -> num_rows;
        if($rows > 0) {
            echo "<center>";
            echo "<table border='1'>";
          //  echo "<th>Instituteid</th>";
            echo "<th>Programid</th>";
            echo "<th>Programname</th>";
            echo "<th>Programdscript</th>";
            echo "<th>Update</th>";
            echo "<th>Delete</th>";

            $FFF = 1;
                while($row = $result -> fetch_assoc()) {
                //    echo "<tr><td><input type='text' name='instituteid' id='instituteid$instituteid' value='".$row['instituteid']."'></td>";
                    echo "<tr>";
                    echo "<td><input type='text' name='programid' id='programid$FFF' value='".$row['programid']."'></td>";
                    echo "<td><input type='text' name='programname' id='programname$FFF' value='".$row['programname']."'></td>";
                    echo "<td><input type='text' name='programdscript' id='programdscript$FFF' value='".$row['programdscript']."'></td>";
                    
                    echo "<td><button fas='$FFF' id='updatebtn' value='update'>Update</button></td>";
                    echo "<td><button fas='$FFF' id='deletebtn' value='delete'>Delete</button></td>";
                    echo "</tr>";

                    $FFF++;
                }
            }
            echo "</table>";
        

        echo "<center>";
        echo "<h1>Add Data</h1>";
        echo "<label>Enter Program Name</label>";
        echo "<input type='text' name='programname' id='programname' placeholder='Enter Program Name'>";
        echo "<br><br>";
        echo "<label>Enter Programid Script</label>";
        echo "<input type='text' name='programdscript' id='programdscript' placeholder='Enter Program Script'>";
        echo "<br><br>";
        echo "<button id='addbtn' value='add'>Add</button>";  
    }

    $object -> closeConnection();


?>