<?php

    include("database.php");
    $object = new databaseMit();
    $object -> myConnection();

    if(isset($_GET['update'])) {
        $partid = $_GET['partid'];
        $partname = $_GET['partname'];
        $partyear = $_GET['partyear'];
        $partscript = $_GET['partscript'];

    /*    echo "<br>Part ID: ".$partid;
        echo "<br>Part Name: ".$partname;
        echo "<br>Part Year: ".$partyear;
        echo "<br>Part Script: ".$partscript;  */

        $object -> myUpdatePart($partid,$partname,$partyear,$partscript);
        //    echo "<center><h1><b>Updated Successfully</b></h1></center>";

       /* if ($result) {
            echo "<center><h1><b>Updated Successfully</b></h1></center>";
        }
        else {
            echo "<center><h1><b>Updated Fail</b></h1></center>";
        }  */
    }

    else if(isset($_GET['delete'])) {
        $partid = $_GET['partid'];

    //    $object -> myDeletePart($partid);
    }

    else if(isset($_GET['add'])) {
        $batchid = $_GET['batchid'];
        $partname = $_GET['partname'];
        $partyear = $_GET['partyear'];
        $partscript = $_GET['partscript'];

    /*    echo "<br>Batch ID: " . $batchid;
        echo "<br>Part Name: " . $partname;
        echo "<br>Part Year: " . $partyear;
        echo "<br>Part Script: " . $partscript;  */

        $object ->  myAddPart($batchid,$partname,$partyear,$partscript); 
    }

    else if(isset($_GET['load'])) {
        $result = $object -> myInstitute();
        echo "<center>";
        echo "<h1>Instiute</h1>";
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
        echo "Select Program <select id='programselect'>";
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
        echo "Select Batch <select id='batchselect'>";
        echo "<option>Select Batch</option>";
        $rows = $result -> num_rows;
        if($rows > 0) {
            while($row = $result -> fetch_assoc()) {
                echo "<option value='".$row['batchid']."'>".$row['batchname']."</option>";
            }
            echo "</select>";
        }
    }

    else if(isset($_GET['batchid'])) {
        $batchid = $_GET['batchid'];

        $result = $object -> myPart($batchid);

        echo "<center>";
        echo "<h1>Part</h1>";
        echo "</center>";

        $rows = $result -> num_rows;
        if($rows > 0) {
            echo "<center>";
            echo "<table border='1'>";
            echo "<tr><th>PartID</th>";
            echo "<th>PartName</th>";
            echo "<th>PartYear</th>";
            echo "<th>PartScript</th>";
            echo "<th>Update</th>";
            echo "<th>Delete</th></tr>";

            $FFF = 1;
            while($row = $result -> fetch_assoc()) {
                echo "<tr><td><input type='text' id='partid$FFF' name='partid' value='".$row['partid']."'></td>";
                echo "<td><input type='text' id='partname$FFF' name='partname' value='".$row['partname']."'></td>";
                echo "<td><input type='text' id='partyear$FFF' name='partyear' value='".$row['partyear']."'></td>";
                echo "<td><input type='text' id='partscript$FFF' name-'partscript' value='".$row['partscript']."'></td>";

                echo "<td><button fas='$FFF' id='updatebtn' value='update'>Update</button></td>";
                echo "<td><button fas='$FFF' id='deletebtn' value='delete'>Delete</button></td>";
                echo "</tr>";
            
                
                $FFF++;
            }  
        }
        echo "</table>"; 

        echo "<center>";
        echo "<h1>Add Data</h1>";
        echo "<label>Enter Part Name:</label>";
        echo "<input type='text' id='partname' name='partname' placeholder='Enter Part Name'>";
        echo "<br><br>";
        echo "<label>Enter Part Year:<label>";
        echo "<input type='text' id='partyear' name='partyear' placeholder='Enter Part Year'>";
        echo "<br><br>";
        echo "<label>Enter Part Script:</label>";
        echo "<input type='text' id='partscript' name='partscript' placeholder='Enter Part Script' style='width: 15%;'>";
        echo "<br><br>";
        echo "<button id='addbtn' value='add'>Add</button>";

    }

    $object -> closeConnection();

?>