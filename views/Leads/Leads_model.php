<?php  

class Leads_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	
	public function Leads_Details_Get_(){
		$data_sup = $this->db->select('SELECT ld.*,cd.company_name,cd.mobile_number FROM leads as ld LEFT JOIN customer_details as cd on ld.c_d_id = cd.c_d_id');
			
		$json = '[';
		$first = true;

		foreach ($data_sup as $key => $value) {

			if (!$first) { $json .=  ','; } else { $first = false; }
			$date_and_time = explode('_', $value['date_and_time']);
			$json .= '{
				"l_id":"'.$value['l_id'].'" ,
				"c_d_id":"'.$value['c_d_id'].'" , 
				"company_name":"'.$value['CompanyName'].'",
				"ContactPerson":"'.$value['ContactPerson'].'",
				"LeadSource":"'.$value['LeadSoruce'].'",
				"PhoneNumber":"'.$value['PhoneNumber'].'",
				"Email":"'.$value['Email'].'",
				"City":"'.$value['City'].'",
				"date_":"'.$date_and_time[0].'",
				"qtSetOrNot":"'.$value['qtSetOrNot'].'",
				"time_":"'.$date_and_time[1].'"
			}';
		}

		$json .= ']';
		echo $json;
	}

	public function LeadsDetails($id){
		return $this->db->select('SELECT l_id as l_id,c_d_id as c_d_id,CompanyName as CompanyName,Email as Email,City as City,State as State,PhoneNumber as PhoneNumber,ContactPerson as ContactPerson,LeadDate as LeadDate,LeadAssignedTo as LeadAssignedTo,LeadCategory as LeadCategory,LeadStage as LeadStage,LeadSoruce as LeadSoruce,CustomerBudget as CustomerBudget,NextActionToBeTaken as NextActionToBeTaken,PriorityOfAction as PriorityOfAction,LeadSubject as LeadSubject,LeadDetails as LeadDetails,ApprovalStatus as ApprovalStatus,LeadStatus as LeadStatus,Remarks as Remarks,LeadEntryDate as LeadEntryDate,date_ as date_,date_and_time as date_and_time,qtSetOrNot as qtSetOrNot FROM leads WHERE l_id = '.$id.'');	
	}

	public function LeadsViews($id){
		$data_sup = $this->db->select('SELECT ld.*,cd.company_name,cd.mobile_number,cd.pin_code,cd.email,cd.city,cd.state,cd.country,cd.mobile_number FROM leads as ld LEFT JOIN customer_details as cd on ld.c_d_id = cd.c_d_id where ld.l_id = '.$id.' ');
		ob_end_clean();
		include("./MPDF54/mpdf.php");
		require './config.php';
		ini_set('memory_limit','1280M');
		$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		$mpdf->debug = true;
		
		$stylesheet = '<style type="text/css">
			h3{font-family:arial;}
			h4{text-align:left;font-family:arial;padding-left:0.2em;padding-right:0.2em;color:#fff;background-color:#F38C3A;}
			#mainDiv{font:12px tahoma;line-height:22px;width:100%;}
			#subLeft{width:50%;float:left;}
			#subRight{width:50%;float:left;}
			#leftSpan{font-weight:bold;width:40%;float:left;}
			#leftSpanD{font-weight:normal;width:60%;float:left;}
			#rightSpan{font-weight:bold;width:40%;float:left;}
			#rightSpanD{font-weight:normal;width:60%;float:left;}
			</style>';
		$mpdf->WriteHTML($stylesheet,0);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		
	
		$html = '<h3>Leads - '.$data_sup[0]['CompanyName'].' - '.$data_sup[0]['date_'].' - '.$data_sup[0]['LeadSoruce'].'</h3>';
		
		$html .= '<h4>Customer Details</h4>';
		$html .= '<div id="mainDiv">';

		$html .= '<div id="subLeft">';
		$html .= '<div><div id="leftSpan">Company Name </div><div id="leftSpanD">'.$data_sup[0]['CompanyName'].'</div></div>';
		$html .= '<div><div id="leftSpan">Contact Person </div><div id="leftSpanD">'.$data_sup[0]['ContactPerson'].'</div></div>';
		$html .= '<div><div id="leftSpan">Email ID </div><div id="leftSpanD">'.$data_sup[0]['Email'].'</div></div>';
		$html .= '</div>'; 

		$html .= '<div id="subRight">';
		
		$html .= '<div><div id="rightSpan">Mobile </div><div id="fightSpanD">'.$data_sup[0]['PhoneNumber'].'</div></div>';
		$html .= '<div><div id="rightSpan">City </div><div id="fightSpanD">'.$data_sup[0]['City'].'</div></div>';
		$html .= '<div><div id="rightSpan">State </div><div id="fightSpanD">'.$data_sup[0]['State'].'</div></div>';

		$html .= '</div>';

		$html .= '</div>'; 


		$html .= '<h4>Lead Details</h4>';
		$html .= '<div id="mainDiv">';

		$html .= '<div id="subLeft">';
		
		$html .= '<div><div id="leftSpan">Lead Date </div><div id="leftSpanD">'.$data_sup[0]['LeadDate'].'</div></div>';
		
		
		$html .= '</div>'; 

		$html .= '<div id="subRight">';
		
		$html .= '<div><div id="rightSpan">Lead Source </div><div id="fightSpanD">'.$data_sup[0]['LeadSoruce'].'</div></div>';
		$html .= '<div><div id="rightSpan">Lead Entry Time </div><div id="fightSpanD">'.str_replace('_', ' ', $data_sup[0]['date_and_time']).'</div></div>';

		$html .= '</div>';

		$html .= '</div>'; 
/*
		$html .= '<div id="mainDiv">';
		$html .= '<div style="width:100%;">';
		$html .= '<div><div id="leftSpan">Lead Details </div><div id="leftSpanD">'.$data_sup[0]['LeadDetails'].'</div></div>';
		$html .= '</div>';
		$html .= '</div>';*/

		$html .= '<div id="mainDiv">';
		$html .= '<div style="width:100%;">';
		$html .= '<div><div id="leftSpan">Remarks </div><div id="leftSpanD">'.$data_sup[0]['Remarks'].'</div></div>';
		$html .= '</div>';
		$html .= '</div>';

		$html .= '<h4>Lead Followup & Update Details</h4>';
		$mpdf->WriteHTML($html);
		$mpdf->Output();
	}

	public function Insert_Leads($data){
		
		$o_t_d = date("Y-m-d_g:i:s A");
		$date_ = date("Y-m-d");
		
		$this->db->insert('leads',array(
			'qtSetOrNot'=>$data['QtSentOrNot'],
			'CompanyName'=>$data['CompanyName'],
			'Email'=>$data['Email'],
			'City'=>$data['City'],
			'State'=>$data['State'],
			'PhoneNumber'=>$data['PhoneNumber'],
			'ContactPerson'=>$data['Contact_person'],
			'LeadDate'=>$data['Date'],
			'LeadAssignedTo'=>$data['Lead_assigned'],
			'LeadCategory'=>$data['Lead_category'],
			'LeadStage'=>$data['Lead_stage'],
			'LeadSoruce'=>$data['Lead_source'],
			'CustomerBudget'=>$data['Customer_budget'],
			'NextActionToBeTaken'=>$data['Action'],
			'PriorityOfAction'=>$data['Prioriry_action'],
			'LeadSubject'=>$data['Lead_subject'],
			'LeadDetails'=>$data['Lead_details'],
			'ApprovalStatus'=>$data['Approval_status'],
			'LeadStatus'=>$data['Lead_status'],
			'Remarks'=>$data['Remarks'],
			'LeadEntryDate'=>$date_,
			'date_'=>$date_,
			'date_and_time'=>$o_t_d,
		));

		Session::set('Success','Lead Successfully Added..');
		header('Location:'.URL.'Leads');
		exit();
		
	}

	public function Update_Company($data)
	{
		if(!empty($_FILES["Logo"]['name']))
		{
			$output_dir 	= $_SERVER['DOCUMENT_ROOT']."/Admin/public/images/";
			$ImageName      = str_replace(' ','-',strtolower($_FILES['Logo']['name']));
			$ImageType      = $_FILES['Logo']['type']; //"image/png", image/jpeg etc.
		 	
            $ImageExt 		= substr($ImageName, strrpos($ImageName, '.'));
            $ImageExt       = str_replace('.','',$ImageExt);
            $ImageName      = preg_replace("/\.[^.\s]{3,4}$/", "", $ImageName);
            $NewImageName   = $ImageName.'.'.$ImageExt;
			move_uploaded_file($_FILES["Logo"]["tmp_name"],$output_dir. $NewImageName);
			
			$postData = array(
				'company_name'		=>	$data['Company_Name'],
				'tin_number'		=>	$data['TIN_Number'],
				'cst_number'		=>	$data['CST_Number'],
				'email'				=>	$data['Email'],
				'state'				=>	$data['State'],
				'address'			=>	$data['Address1'],
				'address2'			=>	$data['Address2'],
				'mobile_number'		=>	$data['Mobile_Number'],
				'landline_number'	=>	$data['Landline_Number'],
				'country'			=>	$data['Country'],
				'city'				=>	$data['City'],
				'logo'				=>	$NewImageName,
				'web_site'			=> 	$data['Web_Site']
			);
		}else{
			$postData = array(
				'company_name'		=>	$data['Company_Name'],
				'tin_number'		=>	$data['TIN_Number'],
				'cst_number'		=>	$data['CST_Number'],
				'email'				=>	$data['Email'],
				'state'				=>	$data['State'],
				'address'			=>	$data['Address1'],
				'address2'			=>	$data['Address2'],
				'mobile_number'		=>	$data['Mobile_Number'],
				'landline_number'	=>	$data['Landline_Number'],
				'country'			=>	$data['Country'],
				'city'				=>	$data['City'],
				'web_site'			=> 	$data['Web_Site']
			);
		}
		

		$this->db->update('company_details', $postData, "`c_d_id` = '{$data['id']}' ");
		
		Session::set('Success','Company Successfully Edit..');
		header('Location:'.URL.'Company');
		exit();
	}
// /END //
}