<?php  
include("../../MPDF54/mpdf.php");
require '../../config.php';
ini_set('memory_limit','1280M');
$id = $_GET['id'];
$Session = $_GET['Session'];
$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
$stylesheet = file_get_contents(URL.'public/css/styles.css');
$mpdf->WriteHTML($stylesheet,1);
$mpdf->SetDisplayMode('fullpage');
$mpdf->defaultfooterfontsize=12;
//$mpdf->setFooter('{DATE j-m-Y}|{PAGENO}| © All Rights Reserved by I MARK Software Solutions');
$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
if(isset($_GET['em'])){
	$mpdf->WriteHTML(file_get_contents(URL.'Attendance/em_Attendance_Reports_PDF/?data_value='.$_GET['em'].'&Session='.$Session));
}else if(isset($_GET['em_values'])){
	$mpdf->WriteHTML(file_get_contents(URL.'Attendance/em_one_by_one_Attendance_Reports_PDF/?data_value='.$_GET['em_values'].'&Session='.$Session));	
}else{
	$data_value = explode('---', $_GET['data_value']);
	if(count($data_value) == 4){
		$mpdf->WriteHTML(file_get_contents(URL.'Attendance/Attendance_Reports_PDF/?data_value='.$_GET['data_value'].'&Session='.$Session));
	}elseif(count($data_value) == 5){
		$mpdf->WriteHTML(file_get_contents(URL.'Attendance/Attendance_Reports_Student_PDF/?data_value='.$_GET['data_value'].'&Session='.$Session));
	}
}
$mpdf->Output();

?>
