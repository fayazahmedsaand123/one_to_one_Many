<?php

class databaseMit {
	private $conn;
	
	public function myConnection() {
		$this -> conn = new mysqli("localhost","root","","fastest");
	}
	public function myInstitute() {
		$query = "SELECT * FROM institute";
		
		return $this -> conn -> query($query);
	}
	public function myUpdateInstitute($instituteid,$institutename,$institutedscript) {
		$query = "UPDATE institute SET institutename='$institutename',institutedscript='$institutedscript' WHERE instituteid='$instituteid'";

		return $this -> conn -> query($query);
	 }

	 public function myDeleteInstitute($instituteid) {
		$query = "DELETE FROM institute WHERE instituteid='$instituteid'";

		return $this -> conn -> query($query);
	 }
	 public function myAddInstiute($institutename,$institutedscript) {
		$query = "INSERT INTO institute (institutename,institutedscript) VALUES('$institutename','$institutedscript')";

		return $this -> conn -> query($query);
	 }
	public function myProgram($instituteid) {
		$query = "SELECT * FROM program WHERE instituteid='$instituteid'";
		
		return $this -> conn -> query($query);
	}
	public function myUpdateProgram($programid,$programname,$programdscript) {
		$query = "UPDATE program SET programname='$programname',programdscript='$programdscript' WHERE programid='$programid'";

		return $this -> conn -> query($query);
	}
	public function myDeleteProgram($programid) {
		$query = "DELETE FROM program WHERE programid='$programid'";

		return $this -> conn -> query($query);
	}
	public function myAddProgram($instituteid,$programname,$programdscript) {
		$query = "INSERT INTO program (instituteid,programname,programdscript) VALUES('$instituteid','$programname','$programdscript')";

		return $this -> conn -> query($query);
	}
	public function myBatch($programid) {
		$query = "SELECT * FROM batch WHERE programid='$programid'";
		
		return $this -> conn -> query($query);
	}
	public function myUpdateBatch($batchid,$batchname,$batchshift) {
		$query = "UPDATE batch SET batchname='$batchname',batchshift='$batchshift' WHERE batchid='$batchid'";

		return $this -> conn -> query($query);
	}
	public function myDeleteBatch($batchid) {
		$query = "DELETE FROM batch WHERE batchid='$batchid'";

		return $this -> conn -> query($query);
	}
	public function myAddBatch($programid,$batchname,$batchshift) {
		$query = "INSERT INTO batch(programid,batchname,batchshift) VALUES ('$programid','$batchname','$batchshift')";

		return $this -> conn -> query($query);
	}
	public function myPart($batchid) {
		$query = "SELECT * FROM parts WHERE batchid='$batchid'";

		return $this -> conn -> query($query);
	} 

	public function myUpdatePart($partid,$partname,$partyear,$partscript) {
		$query = "UPDATE parts SET partname='$partname',partyear='$partyear',partscript='$partscript' WHERE partid='$partid'";

		return $this -> conn -> query($query);
	}
	public function myAddPart($batchid,$partname,$partyear,$partscript) {
		$query = "INSERT INTO parts(batchid,partname,partyear,partscript) VALUES ('$batchid','$partname','$partyear','$partscript')";

		return $this -> conn -> query($query);
	}
	public function myDeletePart($partid) {
		$query = "DELETE FROM parts WHERE partid='$partid'";

		return $this -> conn -> query($query);
	}
	public function closeConnection() {

		$this -> conn -> close();
	}
	
}


?>