<?php
include "classes/deadline.php";
include "classes/dates.php";
include "config.php";
//$Yaps->Ulfs=new Ulfs(new db_connection($deadline_db_config));
$Yaps->Deadline=new Deadline($Yaps->db);
$Yaps->addModule('deadline','Deadline dates management', 'Deadline dates visualizer');



function navmap_deadline(){
global $Yaps;
echo "<p>";
echo "<ul>";
echo "<li><a href=".$Yaps->config['site_path']."/deadline>Deadline</a>";
/*
echo "<ul>";
if(@$_REQUEST['release']){
echo "<li><a href=".$Yaps->config['site_path']."/ulfs/release/".$_REQUEST['release']."/packages>Packages</a>";
echo "<ul>";
echo "<li><a href=".$Yaps->config['site_path']."/ulfs/release/".$_REQUEST['release']."/newpackage>Add package</a>";
echo "</ul>";

}
echo "</ul>";
*/
echo "</ul>";
}
