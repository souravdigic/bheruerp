<?php

class Catlogs extends Controller {

	function __construct() {

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}

	function index() {

		$this->view->render('catlogs/index');
	}
	function Catlogs_Data(){
		$this->model->Catlogs_Data();
	}
	function Catlogs_Add(){
		$this->view->render('catlogs/Catlogs_Add');	
	}

	function Catlog_Send_To_Customer(){
		$this->view->render('catlogs/catlog_send_to_customer');
	}

	function Catlog_Send_To_Supplier(){
		$this->view->render('catlogs/catlog_send_to_supplier');
	}

	function Search_Catlog_File_(){
		$value = $_GET['term'];
		$this->model->Search_Catlog_File_($value);
	}

	function Catlogs_File_Data_Insert(){
		$data_ = array();
		$valus = explode('---', $_GET['data']);
		$data_['id'] = $valus[0];
		$data_['file_name'] = $valus[1];
		$data_['rand_code'] = $valus[2];
		$this->model->Catlogs_File_Data_Insert($data_);
	}

	function Catlogs_File_Data_delete()
	{
		$id=$_GET['data'];
		$this->model->Catlogs_File_Data_delete($id);
	}

	function Catlogs_Save(){
		$data = array();
		$data['Company_Name'] = $_POST['Company_Name'];
		$data['Customer_Name'] = $_POST['Customer_Name'];
		$data['Area_Location'] = $_POST['Area_Location'];
		$data['Department_Name'] = $_POST['Department_Name'];
		$data['Address'] = $_POST['Address'];
		$data['c_d_id'] = $_POST['c_d_id'];
		$data['Mobile_Number'] = $_POST['Mobile_Number'];
		$data['Email'] = $_POST['Email'];
		$data['Email_Subject_Text'] = $_POST['Email_Subject_Text'];
		$data['Quotation_Start_Text'] = $_POST['Quotation_Start_Text'];
		$data['rad_code'] = $_POST['rad_code'];
		$this->model->Catlogs_Save($data);
	}

	function Upload_Files(){
		$output_dir = $_SERVER['DOCUMENT_ROOT']."/Admin/uploads/";
 
		if(isset($_FILES["myfile"]))
		{
		    $ret = array();
		 
		    $error =$_FILES["myfile"]["error"];
		   {
		 
		        if(!is_array($_FILES["myfile"]['name'])) //single file
		        {
		            $RandomNum   = time();
		 
		            $ImageName      = str_replace(' ','-',strtolower($_FILES['myfile']['name']));
		            $ImageType      = $_FILES['myfile']['type']; //"image/png", image/jpeg etc.
		 
		            $ImageExt = substr($ImageName, strrpos($ImageName, '.'));
		            $ImageExt       = str_replace('.','',$ImageExt);
		            $ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
		            $NewImageName = $ImageName.'.'.$ImageExt;
		 			
		 			$data = array();
	 				$data['File_Name'] = $ImageName.'.'.$ImageExt;
	 				/*Images Data Insert*/
	 				$this->model->Files_Data_Insert($data);
	                /*Images Data Insert End*/
	                
	                move_uploaded_file($_FILES["myfile"]["tmp_name"],$output_dir. $NewImageName);
	                //echo "<br> Error: ".$_FILES["myfile"]["error"];
	 				$ret[$data['File_Name']]= $output_dir.$NewImageName;
		        }
		        else
		        {
		            $fileCount = count($_FILES["myfile"]['name']);
		            for($i=0; $i < $fileCount; $i++)
		            {
		                $RandomNum   = time();
		 
		                $ImageName      = str_replace(' ','-',strtolower($_FILES['myfile']['name'][$i]));
		                $ImageType      = $_FILES['myfile']['type'][$i]; //"image/png", image/jpeg etc.
		 
		                $ImageExt = substr($ImageName, strrpos($ImageName, '.'));
		                $ImageExt       = str_replace('.','',$ImageExt);
		                $ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
		                $NewImageName = $ImageName.'.'.$ImageExt;
		 				$data = array();
						$data['File_Name'] = $ImageName.'.'.$ImageExt;
		 				/*Images Data Insert*/
		 				$this->model->Files_Data_Insert($data);
		                /*Images Data Insert End*/

		                $ret[$NewImageName]= $output_dir.$NewImageName;
		                move_uploaded_file($_FILES["myfile"]["tmp_name"][$i],$output_dir.$NewImageName);
		            }
		        }
		    }
		    echo json_encode($ret);
		 
		}
	}

// /END //		
}