<?php
include "db.php";
 header("Content-type:text/csv");
 header("Content-disposition:attachment;filename=course.csv");
 $output=fopen("php://output","w");
 fputcsv($output,array("id","coursename","description","image","duration"));
 $result=$conn->query("Select * from courses1");
 while($row=$result->fetch_assoc()){
    fputcsv($output,$row);
 }
?>