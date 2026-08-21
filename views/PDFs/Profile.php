<?php  
include("../../MPDF54/mpdf.php");
require '../../config.php';
ini_set('memory_limit','1280M');
$id = $_GET['id'];
$Session = $_GET['Session'];
$mpdf=new mPDF('c','A4','','' , 5 , 5 , 10 , 10 , 0 , 5);

$stylesheet = file_get_contents(URL.'public/css/styles.css');

$mpdf->WriteHTML($stylesheet,1);

$mpdf->SetDisplayMode('fullpage');
$mpdf->defaultfooterfontsize=12;
//$mpdf->setFooter('{DATE j-m-Y}|{PAGENO}| © All Rights Reserved by I MARK Software Solutions');
$mpdf->setHTMLFooter('<hr></hr>
<table width="100%" style="vertical-align: bottom; font-family: serif; font-size: 11pt; color: #000000; font-weight: bold;"><tr>
<td width="23%"><span style="font-weight: bold;"></span></td>
<td width="43%" align="center" style="font-weight: bold;">© All Rights Reserved by I MARK Software Solutions</td>
<td width="23%" style="text-align: right; "></td></tr></table>');
$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
$mpdf->WriteHTML(file_get_contents(URL.'Admissions/Profile_PDF/'.$id.'?Session='.$Session));
$mpdf->Output();
?>