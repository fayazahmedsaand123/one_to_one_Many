    <?php

        include("database.php");
        $object = new databaseMit();
        $object -> myConnection();

        if(isset($_GET['update'])) {
            $instituteid = $_GET['instituteid'];
            $institutename = $_GET['institutename'];
            $institutedscript = $_GET['institutedscript'];

            $result = $object -> myUpdateInstitute($instituteid,$institutename,$institutedscript);
            //    echo "<center><h1><b>Update Successfully</b></h1></center>";
                if ($result) {
                    echo "<center><h1><b>Update Successfully</b></h1></center>";
               } else {
                    echo "<center><h1><b>Update Failed</b></h1></center>";
            }
        }

        else if(isset($_GET['delete'])) {
            $instituteid = $_GET['instituteid'];

            echo "<center><h1><b>InstituteID: ".$instituteid;

        /*    $result = $object -> myDeleteInstitute($instituteid);

            if($result) {
                echo "<center><h1><b>Deleted Successfully</b></h1></center>";
            }
            else {
                echo "<center><h1><b>Deleted Fail</b></h1></center>";
            }  */
        }

        else if(isset($_GET['add'])) {
            $institutename = $_GET['institutename'];
            $institutedscript = $_GET['institutedscript'];

        /*    echo "<br>Institute Name: ".$institutename;
            echo "<br>Institute Script: ".$institutedscript;  */

            $object -> myAddInstiute($institutename,$institutedscript);
                echo "<center><h1><b>Added Successfully</b></h1></center>"; 
        }

        else if(isset($_GET['load'])) {
            $result = $object -> myInstitute();
            $rows = $result -> num_rows;

            echo "<center>";
            echo "<h1>INSTITUTES</h1>";
            echo "</center>";

            $rows = $result -> num_rows;
            if($rows > 0) {
                echo "<center>";
                echo "<table border='1'>";
                echo "<th>Instituteid</th>";
                echo "<th>Institutename</th>";
                echo "<th>Institutedscript</th>";
                echo "<th>Update</th>";
                echo "<th>Delete</th>";

                $institute = 1;
                    while($row = $result -> fetch_assoc()) {
                        echo "<tr><td><input type='text' name='instituteid' id='instituteid$institute' value='".$row['instituteid']."'></td>";
                        echo "<td><input type='text' name='institutename' id='institutename$institute' value='".$row['institutename']."'></td>";
                        echo "<td><input type='text' name='institutedscript' id='institutedscript$institute' value='".$row['institutedscript']."'></td>";

                        echo "<td><button fas='$institute' id='updatebtn' value='update'>Update</button></td>";
                        echo "<td><button fas='$institute' id='deletebtn' value='delete'>Delete</button></td></tr>";
                            
                        $institute++;
                    }
                    echo "</table>";
            }

            echo "<center>";
            echo "<h1>Add Data</h1>";
            echo "<label>Enter Institute Name</label>";
            echo "<input type='text' name='institutename' id='institutename' placeholder='Enter Institute Name'>";
            echo "<br><br>";
            echo "<label>Enter Institute Script</label>";
            echo "<input type='text' name='institutedscript' id='institutedscript' placeholder='Enter Institute Script'>";
            echo "<br><br>";
            echo "<button id='addbtn' value='add'>Add</button>";
                
        }

        $object -> closeConnection();


    ?>