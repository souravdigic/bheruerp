<?php  
include("../../MPDF54/mpdf.php");
require '../../config.php';
ini_set('memory_limit','1280M');
$id = $_GET['id'];
$Session = $_GET['Session'];
$mpdf=new mPDF('c','A4-L','','' , 10 , 10 , 10 , 10 , 0 , 5);

//$stylesheet = file_get_contents(URL.'public/css/styles.css');

$mpdf->WriteHTML($stylesheet,1);

$mpdf->SetDisplayMode('fullpage');
$mpdf->defaultfooterfontsize=12;
//$mpdf->setFooter('{DATE j-m-Y}|{PAGENO}| © All Rights Reserved by I MARK Software Solutions');
$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
$mpdf->WriteHTML(file_get_contents(URL.'Admissions/Time-Table-PDF/?Campus='.$_GET['Campus'].'&Class='.$_GET['Class'].'&Section='.$_GET['Section'].'&Session='.$Session));
$mpdf->Output();
?>
