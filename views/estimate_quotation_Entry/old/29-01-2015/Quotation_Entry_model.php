<?php   

class Quotation_Entry_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}
	
	public function company_details(){
		return $this->db->select('SELECT c_d_id,company_name FROM company_details');
	}
public function Quotation_Follow_Up($id){
		$qt_data = $this->db->select('SELECT * FROM quotation_save WHERE q_s_id = '.$id.'');
		if(count($qt_data) == 0){
			Session::set('Error','Quotation Could Not Find..');
			header('Location:'.URL.'Quotation_Entry');
			exit();
		}else{
			if($qt_data[0]['follow_up'] == ''){
				$postData_ = array(
					'follow_up'=>'done'
				);
				$this->db->update('quotation_save', $postData_, "`q_s_id` = '{$id}' ");
				
			}elseif($qt_data[0]['follow_up'] == 'done'){
				$postData_ = array(
					'follow_up'=>'no'
				);
				$this->db->update('quotation_save', $postData_, "`q_s_id` = '{$id}' ");
				
			}else{
				$postData_ = array(
					'follow_up'=>'done'
				);
				$this->db->update('quotation_save', $postData_, "`q_s_id` = '{$id}' ");
			} 

			$this->q_d_a_s();
			Session::set('Success','Quotation Successfully Followed Up..');
			header('Location:'.URL.'Quotation_Entry');
			exit();
		}
	}
function Quotation_Details_Get(){

			$Query = "SELECT * FROM quotation_save ORDER BY q_s_id DESC";
		

		$sth = $this->db->prepare($Query);
		$sth->execute();


		
		//$data = $sth->fetchAll();

		$RowCount = $sth->RowCount();
		
		$GET_Page_Num = $_GET['page'];

		$PerPage = 15;//Pagination_Count_Students_List
		
		$LastPage = ceil($RowCount/$PerPage);
		
		if($GET_Page_Num >= $LastPage) $Page = $LastPage;

		else $Page = $GET_Page_Num;
		

		$Limit = ' LIMIT ' .($Page - 1) * $PerPage .',' .$PerPage;

		
		$sth = $this->db->prepare($Query.$Limit);

		$sth->execute();
		
		$data = $sth->fetchAll();

		
		$json = '[';
		$first = true;

		foreach ($data as $key => $value) {
		$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if($value['follow_up'] == ''){
				$follow_up = '0';
			}else{
				$follow_up = $value['follow_up'];
			}
			if (!$first) { $json .=  ','; } else { $first = false; }
                       if(!empty($company_name[0]['company_name'])){
						$com_ = $company_name[0]['company_name'];
					}else{
						$com_ = 'N/A';
					}
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$com_.'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"lastpage":"'.$LastPage.'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"follow_up":"'.$follow_up.'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
		}
			$json .= ']';
		
		echo $json;
	}
	public function add_items_data_save($data){
		$count_val = $this->db->select('SELECT * FROM add_items_manage WHERE item_id = "'.$data['item_id'].'" AND rad_code = "'.$data['rad_code'].'" ');
		
		if(count($count_val) == 0){
			$this->db->insert('add_items_manage',array(
					'item_id'		=>$data['item_id'],
					'item_name'		=>$data['item_name'],
					'qty'			=>$data['qty'],
					'rate'			=>$data['rate'],
					'description'	=>$data['description'],
					'del_period'	=>$data['del_period'],
					'total'			=>$data['total'],
					'rad_code'		=>$data['rad_code'],
					'dis'			=>$data['dis'],
					'with_dis'		=>$data['With_Dis'],
					'dis_price'		=>$data['Dis_Price']
				));
		}else{

			$postData = array(
					'item_id'		=>$data['item_id'],
					'item_name'	=>$data['item_name'],
					'qty'			=>$data['qty'],
					'rate'			=>$data['rate'],
					'description'	=>$data['description'],
					'del_period'	=>$data['del_period'],
					'total'		=>$data['total'],
					'rad_code'		=>$data['rad_code']
			);	
			$this->db->update('add_items_manage', $postData, "`a_i_m_id` = '{$count_val[0]['a_i_m_id']}' ");
			
		}

	}

	function Qt_No_Details_Get_($data){
		$qt_data = $this->db->select('SELECT * FROM `quotation_save` WHERE quotation_number = '.$data['qt_no'].' ');		
			
				$json = '[';
				$first = true;
				foreach ($qt_data as $key => $value) {
					$company_name = $this->company_name_get($value['c_d_id']);
					$_for_get = $this->_for_get($value['for']);
					if(!empty($company_name[0]['company_name'])){
						$com_ = $company_name[0]['company_name'];
					}else{
						$com_ = 'N/A';
					}
					$date_time_ = $value['date_time_'];
					$date_time_ = explode('_', $date_time_);
					if (!$first) { $json .=  ','; } else { $first = false; }
					$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
					$json .= '"company_name":"'.$com_.'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"for_":"'.$_for_get.'", ';
					$json .= '"Code":"'.$value['rad_code'].'", ';
					$json .= '"Email_Status":"'.$value['email_status'].'", ';
					$json .= '"made_it":"'.$value['made_it'].'", ';
					$json .= '"print_root":"'.$value['print_root'].'", ';
					$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
					
				}

				$json .= ']';
				echo $json;
	}
function clean($string) {
		$string = str_replace('/', ' bar ', $string); // Replaces all spaces with hyphens.
		$string = str_replace('#', 'yash', $string); // Replaces all spaces with hyphens.
		$string_val = preg_replace('/[^A-Za-z0-9\-]/', ' ', $string); // Removes special chars.
		$string_val_y = str_replace('yash', '#', $string_val); // Replaces all spaces with hyphens.
		$string_val_ = str_replace(' bar ', '/', $string_val_y); // Replaces all spaces with hyphens.
		return trim($string_val_);
	}
public function Get_Item_Info($value){
		$email_data_ = $this->db->select('SELECT DISTINCT (item_name),description,rate FROM add_items_manage WHERE item_name LIKE "%'.$value.'%" LIMIT 0,10');
	
		$json = '[';
		$first = true;
		foreach ($email_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"value":"'.$this->clean($value['item_name']).'",';
			$json .= '"label":"'.$this->clean($value['item_name']).' ('.$this->clean($value['description']).')",';
			$json .= '"item_name":"'.$this->clean($value['item_name']).'",';
			$json .= '"description":"'.$this->clean($value['description']).'",';
			$json .= '"price_":"'.$value['rate'].'"}';
			
		}

		$json .= ']';
		echo $json;
	}
	public function Quotation_Save($data){

		$o_t_d = date("Y-m-d_g:i:s A");
		$date_ = date("Y-m-d");
		if(Session::get('Email') == 'admin@bheru.in'){
                        $Email = 'enquiry@deltongroup.in';
			$Em_Login = 'enquiry@deltongroup.in';
			$Em_Pass = 'Mansi1hydraulics';
		}else{
                        $Email = Session::get('Email');
			$Em_Login = Session::get('Em_Login');
			$Em_Pass = Session::get('Em_Pass');
		}
		$data_em = $this->db->select('SELECT * FROM employee_add WHERE send_email_ = :Email', array(':Email'=>$Email));
		$add_email = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rand_Code', array(':Rand_Code'=>$data['rad_code']));
		if(count($add_email) == 0){
			$add_email_val = '';
		}else{
			$add_email_val = 'Yes';
		}
		$catalog_files = $this->db->select('SELECT * FROM catalog_files WHERE quotation_id = :Quotation_Id', array(':Quotation_Id'=>$data['rad_code']));
		if(count($catalog_files) == 0){
			$catalog_files_val = '';
		}else{
			$catalog_files_val = 'Yes';
		}
		$max_val = $this->Quotation_Max_Valus()+1;
		$q_s_d = $this->db->insert('quotation_save',array(
		'rad_code'=>$data['rad_code'],
		'c_d_id'=>$data['c_d_id'],
		'mr_ms'=>$data['Mr_Ms'],
		'person_name'=>$data['Person_Name'],
		'quotation_date'=>$data['Quotation_Date'],
		'quotation_number'=>$max_val,
		'quotation_start_text'=>$data['Quotation_Start_Text'],
		'email_subject_text'=>$data['Email_Subject_Text'],
		'sms_text'=>$data['SMS_Text'],
		'discount'=>$data['Discount'],
		'p_f'=>$data['P_F'],
		'excise_duty'=>$data['Excise_Duty'],
		'cess'=>$data['CESS'],
		'payment'=>$data['Payment'],
		'sales_tax'=>$data['Sales_Tax'],
		'freight'=>$data['Freight'],
		'validity'=>$data['Validity'],
		'cst'=>$data['Cst'],
		'mepz_zone'=>$data['Mepz_Zone'],
		'green_card'=>$data['Green_Card'],
		'sez_zone'=>$data['Sez_Zone'],
		'note_1'=>$data['Note_1'],
		'dely_period'=>$data['Dely_Period'],
		'for'=>$data['For'],
		'note_2'=>$data['Note_2'],
		'made_it'=>Session::get('Email'),
		'made_it_user'=>$Em_Login,
		'made_it_pass'=>$Em_Pass,
		'date_time_'=>$o_t_d,
		'date_'=>$date_,
		'email_status'=>'Pending',
		'sms_status'=>'Pending',
		'print_root'=>'Print',
		'add_email_check'=>$add_email_val,
		'catalog_files_check'=>$catalog_files_val,
		'em_first_name'=>$data_em[0]['first_name'],
		'em_last_name'=>$data_em[0]['last_name'],
		'em_land_line'=>$data_em[0]['land_line'],
		'em_signature'=>$data_em[0]['signature'],
		'price_type'=>$data['Price_Type']
		));
		$q_f_c_id = $this->db->lastInsertId();
		$this->db->insert('quotation_for_customer',array(
		'quotation_id'=>$q_f_c_id,
		'c_d_id'=>$data['c_d_id'],
		'company_name'=>$data['Company_Name'],
		'customer_name'=>$data['Customer_Name'],
		'tin_number'=>$data['TIN_Number'],
		'cst_number'=>$data['CST_Number'],
		'company_code'=>$data['Company_Code'],
		'ecc_number'=>$data['ECC_Number'],
		'area_location'=>$data['Area_Location'],
		'country'=>$data['Country'],
		'state'=>$data['State'],
		'city'=>$data['City'],
		'department_name'=>$data['Department_Name'],
		'ref_no'=>$data['Ref_No'],
		'address'=>$data['Address'],
		'mobile_number'=>$data['Mobile_Number'],
		'landline_number'=>$data['Landline_Number'],
		'pin_code'=>$data['Pin_Code'],
		'landmark'=>$data['Landmark'],
		'fax'=>$data['Fax'],
		'email'=>$data['Email'],
		'quotation_number'=>$max_val,
		'quotation_date'=>$data['Quotation_Date']
		));

		$this->q_d_a_s();
                Session::set('Success','Quotation Successfully Saved..');
		header('Location:'.URL.'Quotation_Entry');
		exit();
		
	}
	public function items_select_and_inserts($select_id,$insert_id){
		$items_data_ = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = '.$select_id.'');		
		foreach ($items_data_ as $value) {
			$this->db->insert('add_items_manage',array(
					'item_id'		=>$value['item_id'],
					'item_name'		=>$value['item_name'],
					'qty'			=>$value['qty'],
					'rate'			=>$value['rate'],
					'description'	=>$value['description'],
					'del_period'	=>$value['del_period'],
					'total'			=>$value['total'],
					'rad_code'		=>$insert_id,
					'dis'			=>$value['dis'],
					'with_dis'		=>$value['with_dis'],
					'dis_price'		=>$value['dis_price']
				));
		}
	}

	public function Add_Quotation_To_Customer_($data){
		//QT_No
		//echo $data['QT_No'];
		$qt_data = $this->db->select('SELECT * FROM quotation_save WHERE quotation_number = '.$data['QT_No'].'');
		if(count($qt_data) == 0){
			Session::set('Error','Quotation Number Not Match..?');
			header('Location:'.URL.'Quotation_Entry');
			exit();
		}else{
			$this->items_select_and_inserts($qt_data[0]['rad_code'],$data['rad_code']);
			$o_t_d = date("Y-m-d_g:i:s A");
			$Email = Session::get('Email');
			$date_ = date("Y-m-d");
			if(Session::get('Email') == 'admin@bheru.in'){
				$Em_Pass = 'N/A';
			}else{
				$Em_Pass = Session::get('Em_Pass');
			}
			$max_val = $this->Quotation_Max_Valus()+1;
			$q_s_d = $this->db->insert('quotation_save',array(
			'rad_code'=>$data['rad_code'],
			'c_d_id'=>$data['c_d_id'],
			'mr_ms'=>$data['Mr_Ms'],
			'person_name'=>$data['Person_Name'],
			'quotation_date'=>$data['Quotation_Date'],
			'quotation_number'=>$max_val,
			'quotation_start_text'=>$data['Quotation_Start_Text'],
			'email_subject_text'=>$data['Email_Subject_Text'],
			'sms_text'=>$data['SMS_Text'],
			'discount'=>$data['Discount'],
			'p_f'=>$data['P_F'],
			'excise_duty'=>$data['Excise_Duty'],
			'cess'=>$data['CESS'],
			'payment'=>$data['Payment'],
			'sales_tax'=>$data['Sales_Tax'],
			'freight'=>$data['Freight'],
			'validity'=>$data['Validity'],
			'cst'=>$data['Cst'],
			'mepz_zone'=>$data['Mepz_Zone'],
			'green_card'=>$data['Green_Card'],
			'sez_zone'=>$data['Sez_Zone'],
			'note_1'=>$data['Note_1'],
			'dely_period'=>$data['Dely_Period'],
			'for'=>$data['For'],
			'note_2'=>$data['Note_2'],
			'made_it'=>$qt_data[0]['made_it'],
			'made_it_user'=>$qt_data[0]['made_it_user'],
			'made_it_pass'=>$qt_data[0]['made_it_pass'],
			'date_time_'=>$o_t_d,
			'date_'=>$date_,
			'email_status'=>'Pending',
			'sms_status'=>'Pending',
			'print_root'=>$qt_data[0]['print_root'],
			'em_first_name'=>$qt_data[0]['em_first_name'],
			'em_last_name'=>$qt_data[0]['em_last_name'],
			'em_land_line'=>$qt_data[0]['em_land_line'],
			'em_signature'=>$qt_data[0]['em_signature']
			));
			$q_f_c_id = $this->db->lastInsertId();
			$this->db->insert('quotation_for_customer',array(
			'quotation_id'=>$q_f_c_id,
			'c_d_id'=>$data['c_d_id'],
			'company_name'=>$data['Company_Name'],
			'customer_name'=>$data['Customer_Name'],
			'tin_number'=>$data['TIN_Number'],
			'cst_number'=>$data['CST_Number'],
			'company_code'=>$data['Company_Code'],
			'ecc_number'=>$data['ECC_Number'],
			'area_location'=>$data['Area_Location'],
			'country'=>$data['Country'],
			'state'=>$data['State'],
			'city'=>$data['City'],
			'department_name'=>$data['Department_Name'],
			'ref_no'=>$data['Ref_No'],
			'address'=>$data['Address'],
			'mobile_number'=>$data['Mobile_Number'],
			'landline_number'=>$data['Landline_Number'],
			'pin_code'=>$data['Pin_Code'],
			'landmark'=>$data['Landmark'],
			'fax'=>$data['Fax'],
			'email'=>$data['Email'],
			'quotation_number'=>$max_val,
			'quotation_date'=>$data['Quotation_Date']
			));

			$this->q_d_a_s();

			Session::set('Success','Quotation Successfully Saved..');
			header('Location:'.URL.'Quotation_Entry');
			exit();
		}
	}

	public function Quotation_Update($data){
		$item_data = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = :Rad_Code', array(':Rad_Code'=>$data['rad_code']));
		$add_email = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rand_Code', array(':Rand_Code'=>$data['rad_code']));
		if(count($add_email) == 0){
			$add_email_val = '';
		}else{
			$add_email_val = 'Yes';
		}
		$catalog_files = $this->db->select('SELECT * FROM catalog_files WHERE quotation_id = :Quotation_Id', array(':Quotation_Id'=>$data['rad_code']));
		if(count($catalog_files) == 0){
			$catalog_files_val = '';
		}else{
			$catalog_files_val = 'Yes';
		}
		//echo count($item_data);
		$sum = 0;
		foreach ($item_data as $value) {
			$cou = 1;
			if($value['dis'] == '0'){
				$all = $cou++;
				$sum += $all;
			}
		}
		
		if(count($item_data) == $sum){
			$print_root = 'Print';
		}else{
			$print_root = 'Edit';
		}
		$postData = array(
					'rad_code'=>$data['rad_code'],
					'mr_ms'=>$data['Mr_Ms'],
					'person_name'=>$data['Person_Name'],
					'quotation_date'=>$data['Quotation_Date'],
					'quotation_number'=>$data['Quotation_Number'],
					'quotation_start_text'=>$data['Quotation_Start_Text'],
					'email_subject_text'=>$data['Email_Subject_Text'],
					'sms_text'=>$data['SMS_Text'],
					'discount'=>$data['Discount'],
					'p_f'=>$data['P_F'],
					'excise_duty'=>$data['Excise_Duty'],
					'cess'=>$data['CESS'],
					'payment'=>$data['Payment'],
					'sales_tax'=>$data['Sales_Tax'],
					'freight'=>$data['Freight'],
					'validity'=>$data['Validity'],
					'cst'=>$data['Cst'],
					'mepz_zone'=>$data['Mepz_Zone'],
					'green_card'=>$data['Green_Card'],
					'sez_zone'=>$data['Sez_Zone'],
					'note_1'=>$data['Note_1'],
					'dely_period'=>$data['Dely_Period'],
					'for'=>$data['For'],
					'note_2'=>$data['Note_2'],
					'email_status'=> 'Pending',
					'print_root'=>$print_root,
					'add_email_check'=>$add_email_val,
					'catalog_files_check'=>$catalog_files_val,
					'price_type'=>$data['Price_Type']
			);	
			$this->db->update('quotation_save', $postData, "`rad_code` = '{$data['rad_code']}' ");
			
			//$data['q_id']
			$postData_ = array(
				'quotation_number'=>$data['Quotation_Number'],
				'quotation_date'=>$data['Quotation_Date']
				);
			$this->db->update('quotation_for_customer', $postData_, "`quotation_id` = '{$data['q_id']}' ");
			
			$this->q_d_a_s();

			Session::set('Success','Quotation Successfully Updated..');
			header('Location:'.URL.'Quotation_Entry');
			exit();
	}

	public function q_d_a_s(){
		$json = '[';
		$first = true;
		$quotation_save = $this->db->select('SELECT * FROM quotation_save ORDER BY q_s_id DESC');
		foreach ($quotation_save as $key => $value) {
			$company_name = $this->company_name_get($value['c_d_id']);
			$_for_get = $this->_for_get($value['for']);
			$date_time_ = $value['date_time_'];
			$date_time_ = explode('_', $date_time_);
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
			$json .= '"company_name":"'.$company_name[0]['company_name'].'", ';
			$json .= '"date_":"'.$date_time_[0].'", ';
			$json .= '"time_":"'.$date_time_[1].'", ';
			$json .= '"for_":"'.$_for_get.'", ';
			$json .= '"Code":"'.$value['rad_code'].'", ';
			$json .= '"Email_Status":"'.$value['email_status'].'", ';
			$json .= '"made_it":"'.$value['made_it'].'", ';
			$json .= '"print_root":"'.$value['print_root'].'", ';
			$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
			
		}

		$json .= ']';
		echo $json;

		$content = $json;
		$fp = fopen($_SERVER['DOCUMENT_ROOT']."/Admin/json/save_quotation_data.json","wb");
		fwrite($fp,$content);
		fclose($fp);
	}
	public function _for_get($id){
		$data = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$id.' ');
		return $data[0]['company_name']; 
	}
	public function Attachments_Files_Data_Insert($data){
		$this->db->insert('catalog_files',array(
			'files_name'	=> $data['File_Name'],
			'quotation_id'	=> $data['Quotation_Id']
		));
	}

	public function add_emails_database($data){
		if($data['count_'] == 1){
			$this->db->insert('add_email',array(
				'emails'	=> $data['add_emails_'],
				'rand_code'	=> $data['rand_code']
			));
		}else{
			$add_emails_ = explode('____', $data['add_emails_']);
			foreach ($add_emails_ as $value) {
				$this->db->insert('add_email',array(
					'emails'	=> $value,
					'rand_code'	=> $data['rand_code']
				));
			}
		}
		$email_data_ = $this->db->select('SELECT DISTINCT emails FROM add_email');
	
		$json = '[';
		$first = true;
		foreach ($email_data_ as $value) {
			
			
			if (!$first) { $json .=  ','; } else { $first = false; }
			$json .= '{"value":"'.$value['emails'].'",';
			$json .= '"label":"'.$value['emails'].'"}';
			
		}

		$json .= ']';
		echo $json;

		$content = $json;
		$fp = fopen($_SERVER['DOCUMENT_ROOT']."/Admin/json/email_coki_data.json","wb");
		fwrite($fp,$content);
		fclose($fp);
	}

	public function company_name_get($id){
		
		$qt_data = $this->db->select('SELECT company_name FROM customer_details WHERE c_d_id = :Q_S_Id',array(':Q_S_Id'=>$id));
		
		return $qt_data;
	}
public function qt_Details_Get_($data){
		if(!empty($data['it_des'])){
			
		$email_data_ = $this->db->select('SELECT item_name,description,rate,rad_code FROM add_items_manage WHERE item_name LIKE "%'.$data['it_des'].'%" OR description LIKE "%'.$data['it_des'].'%" GROUP BY rad_code');
		if(!empty($data['for'])){
			$for_ = '`for` = '.$data['for'].' AND ';
		}else{
			$for_ ='';
		}
         if(!empty($data['com'])){
			$com_ = '`c_d_id` = '.$data['com'].' AND ';
		}else{
			$com_ ='';
		}

			if(!empty($for_) && !empty($com_)){
				$query = $com_.$for_;
			}else if(!empty($for_) && empty($com_)){
				$query = $for_;
			}else if(empty($for_) && !empty($com_)){
				$query = '`c_d_id` = '.$data['com'].' ';
			}

			$json = '[';
			$first = true;
			foreach ($email_data_ as $value) {
				$qt_data = $this->db->select('SELECT * FROM `quotation_save` WHERE '.$query.' `rad_code` = '.$value['rad_code'].' ');		
				foreach ($qt_data as $key => $value) {
					$company_name = $this->company_name_get($value['c_d_id']);
					$_for_get = $this->_for_get($value['for']);
if(!empty($company_name[0]['company_name'])){
						$com_ = $company_name[0]['company_name'];
					}else{
						$com_ = 'N/A';
					}
					$date_time_ = $value['date_time_'];
					$date_time_ = explode('_', $date_time_);
					if (!$first) { $json .=  ','; } else { $first = false; }
					$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
					$json .= '"company_name":"'.$com_.'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"for_":"'.$_for_get.'", ';
					$json .= '"Code":"'.$value['rad_code'].'", ';
					$json .= '"Email_Status":"'.$value['email_status'].'", ';
					$json .= '"made_it":"'.$value['made_it'].'", ';
					$json .= '"print_root":"'.$value['print_root'].'", ';
					$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
				}
			}
			$json .= ']';
			echo $json;

		}else{
			if(!empty($data['for'])){
				$for_ = '`for` = '.$data['for'].'';
			}else{
				$for_ ='';
			}
if(!empty($data['com'])){
				$com_ = '`c_d_id` = '.$data['com'].' AND ';
			}else{
				$com_ ='';
			}

			if(!empty($for_) && !empty($com_)){
				$query = $com_.$for_;
			}else if(!empty($for_) && empty($com_)){
				$query = $for_;
			}else if(empty($for_) && !empty($com_)){
				$query = '`c_d_id` = '.$data['com'].' ';
			}

			$qt_data = $this->db->select('SELECT * FROM `quotation_save` WHERE '.$query.' ');		
			
				$json = '[';
				$first = true;
				foreach ($qt_data as $key => $value) {
					$company_name = $this->company_name_get($value['c_d_id']);
					$_for_get = $this->_for_get($value['for']);
if(!empty($company_name[0]['company_name'])){
						$com_ = $company_name[0]['company_name'];
					}else{
						$com_ = 'N/A';
					}
					$date_time_ = $value['date_time_'];
					$date_time_ = explode('_', $date_time_);
					if (!$first) { $json .=  ','; } else { $first = false; }
					$json .= '{"q_s_id":"'.$value['q_s_id'].'",';
					$json .= '"company_name":"'.$com_.'", ';
					$json .= '"date_":"'.$date_time_[0].'", ';
					$json .= '"time_":"'.$date_time_[1].'", ';
					$json .= '"for_":"'.$_for_get.'", ';
					$json .= '"Code":"'.$value['rad_code'].'", ';
					$json .= '"Email_Status":"'.$value['email_status'].'", ';
					$json .= '"made_it":"'.$value['made_it'].'", ';
					$json .= '"print_root":"'.$value['print_root'].'", ';
					$json .= '"quotation_number":"'.$value['quotation_number'].'"}';
					
				}

				$json .= ']';
				echo $json;
		}
	}

	public function pdf_check(){
		require('./fpdf/fpdf.php');
		$pdf = new FPDF();
		$pdf->AddPage();
		$pdf->SetFont('Arial','B',16);
		$pdf->Cell(40,10,'Hello World!');
		$pdf->Output();
	}

	public function Quotation_Print($id){
		$qt_data = $this->db->select('SELECT * FROM quotation_save WHERE q_s_id = :Q_S_Id',array(':Q_S_Id'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM quotation_for_customer WHERE quotation_id = "'.$id.'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$qt_data[0]['rad_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$qt_data[0]['for'].' ');
		
		include("./MPDF54/mpdf.php");
		require './config.php';
		ini_set('memory_limit','1280M');
		$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		$mpdf->debug = true;
		$stylesheet = '<style type="text/css">
		#top_div{
			width:100%;
		}
		#top_div #h_t{
			width:100%;
			text-align:center;
			font-size:30px;
			font-family:Garamond;
			font-weight:narmal;
			color:#18778b;
			
		}
		.sub_text{
			text-align:center;
			font-size:16px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:0px;
			margin-top:0%;
			color:#3B3B3C;
		}
		#d_sub_text{
			width:100%;
			font-size:17px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:40px;
			text-align:center;
			color:#3B3B3C;
		}
		#title_d{
			margin-top:2%;
			width:100%;
			font-size:26px;
			font-family:Garamond;
			font-weight:narmal;
			text-align:right;
		}
		#bottom_div_sty_1{
			width:100%;
			border:0px solid #A84812;
			
			height:15%;
		}
		#bottom_div_sty_1 #left_div_sty{
			width:59%;
			float:left;
			height:15%;
			border-right:0px solid #18778b;
		}
		#bottom_div_sty_1 #left_div_sty div{
			float:left;
			width:50%;
			
		}
		#bottom_div_sty_1 #right_div_sty{
			float:left;
			width:40.7%;
			height:15%;
		}
		#part_top,#note,#Business_Terms{
			width:100%;
			display:inlnie-block;
		}
		#part_top div{
			width:13%;
			float:left;
		}
		#note div,#Business_Terms #left_div_,#Business_Terms #right_div_{

			width:50%;
			float:left;
		}
		#Business_Terms{
			line-height:25px;
		}
		table{
			border-spacing:0px;
			border:0px solid #A84812;
		}
		td{
			border:1px solid #A84812;
			padding:3px;
		}
		
		</style>';
		//$stylesheet = file_get_contents(URL.'public/css/styles.css');
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		//$mpdf->setFooter('All Rights Reserved by Pavus Pixel');
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		
			$html = '<div id="top_div">';
		
			$html .= '<table style="border-spacing:0px;border:0px solid #A84812;">';
			$html .= '<tr>';
			$html .= '<td rowspan="3" style=""><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="200px"></td>';
			$html .= '<td>'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td> WebSite : '.$company_details[0]['web_site'].' | Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td><table style="border:0px; font-size:18px;" align="center"><tr style="border:0px;"><td style="border:0px;"><img src="'.DC.'/public/images/phone_icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['landline_number'].'</td><td style="border:0px;"><b style="color:red;">|</b></td><td style="border:0px;"><img src="'.DC.'/public/images/mobile_print_Icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['mobile_number'].'</td></tr></table> <div id="d_sub_text"></div></td>';
			$html .= '</tr>';
			$html .= '</table>';
			$html .= '<table border="0" width="100%"><tr><td>TIN No.</td><td>'.$company_details[0]['tin_number'].'</td><td>CST No.</td><td>'.$company_details[0]['cst_number'].'</td></tr></table>';			
			
			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;text-align:left;font-size:16px;margin-bottom:0px;width:100%;">Authorised Distributors For :</td>';					
			$html .= '</tr>';
			$html .= '</table>';
			
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px;"><tr style="border:0px;"><td style="border:0px;width:33%;" align="center"><img src="'.DC.'/public/images/dancha_logo.jpg" style="width:200px;"></td></tr></table>'; 
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			if(!empty($customer_details[0]['department_name'])){
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';
				$html .= '<td style="border:0px;font-size:16px;margin-bottom:10px;width:40%;">Department Name : <strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['department_name'].'</strong></td>';
				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:10px;width:30%;">Quotation No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['quotation_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}else{
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';

				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:0px;width:100%;">Quotation No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['quotation_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}			

		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($customer_details as $c_d_value) {
			
			$html .= '<tr>';
			$html .= '<td style="width:12%;background-color:#F38C3A;color:#fff;font-size:18px;">Kind Attn</td>';
			$html .= '<td style="width:47%;background-color:#F38C3A;color:#fff;font-size:18px;">'.$qt_data[0]['mr_ms'].' '.$c_d_value['customer_name'].' ('.$c_d_value['mobile_number'].')</td>';
			$html .= '<td style="width:13%;border-top:1px solid #A84812;background-color:#F38C3A;color:#fff;">Ref. No</td>';
			$html .= '<td>'.$c_d_value['ref_no'].'</td>';
			$html .= '</tr>';
			if($c_d_value['pin_code'] == ''){
				$pin_code = '';
			}else{
				$pin_code = ' - '.$c_d_value['pin_code'];
			}
			if($c_d_value['address'] == ''){
				$address = '';
			}else{
				$address = $c_d_value['address'];
			}
			$html .= '<tr>';
			$html .= '<td rowspan="4" style="width:12%;background-color:#F38C3A;border-top:1px solid #A84812;color:#fff;font-size:23px;text-align:center;">To</td>';
			$html .= '<td rowspan="4" style="width:47%;font-size:18px;"><h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'.</td>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">Date</td>';
			$html .= '<td>'.$qt_data[0]['quotation_date'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';			
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">ECC No</td>';
			$html .= '<td>'.$c_d_value['ecc_number'].'</td>';
			$html .= '</tr>';
			
			$html .= '<tr>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">CST No</td>';
			$html .= '<td>'.$c_d_value['cst_number'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td  style="width:13%;background-color:#F38C3A;color:#fff;">TIN No</td>';
			$html .= '<td>'.$c_d_value['tin_number'].'</td>';
			$html .= '</tr>';
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '<div style="width:100%;">'.$qt_data[0]['quotation_start_text'].'</div>';
		$price_type = '';
		$sym = '';
		if($qt_data[0]['price_type'] == ''){
			$price_type = 'INR';
		}else{
			$price_type = $qt_data[0]['price_type'];
		}

		if($price_type == 'INR'){
			$sym = 'Rs. ';
		}else{
			$sym = '$';
		}
		$html .= '<table>';

		$html .= '<tr>';	
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$price_type.')</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$price_type.')</td>';
		$sum_dis = 0;
		foreach ($add_items_manage as $I_Value_C) {
				$sum_dis += $I_Value_C['dis'];
		}


		if($sum_dis == 0){

		}else{
			$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
			$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
			$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">% Price('.$price_type.')</td>';
		
		}
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Del Period</td>';
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$with_dis = 0;
		$dis_price = 0;
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['rate'],2).'</td>';
			$html .= '<td style="font-size:14px;width:10.7%;text-align:right;">'.$sym.number_format($I_value['total'],2).'</td>';

			if($sum_dis == 0){
				
			}else{
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.$I_value['dis'].' %</td>';			
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['with_dis'],2).'/-</td>';
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['dis_price'],2).'/-</td>';			
				$with_dis += $I_value['with_dis'];
				$dis_price += $I_value['dis_price'];
			}

			$html .= '<td style="font-size:14px;width:10%;text-align:center;">'.$I_value['del_period'].'</td>';
			$html .= '</tr>';	
			$sum += $I_value['total'];			
		}
			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			if($sum_dis == 0){
				$html .= '<td style="border-left:0px;padding:5px;text-align:center;font-weight:bold;">Total </td>';
				$html .= '<td style="text-align:right;padding:5px;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
				$html .= '<td></td>';
			}else{
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">Total</td>';
				$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
				$html .= '<td style="padding:5px;font-weight:bold;">'.$sym.number_format($dis_price,2).'/-</td>';
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">'.$sym.number_format($with_dis,2).'/-</td>';
				$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-left:0px;"></td>';
			}
			
			$html .= '</tr>';	


		$html .= '</table>';

		
		$html .= '<br/>';

		$html .= '<table width="100%">';
		$html .= '<tr>';
		$html .= '<td style="width:10%;background-color:#F38C3A;color:#fff;font-size:18px;">Note : </td>';
		$html .= '<td style="width:90%;font-size:18px;">'.$qt_data[0]['note_1'].'</td>';
		$html .= '</tr>';
		$html .= '</table>';
		
		$html .= '<div id="Business_Terms" style="height:20%;">';
		$html .= '<h4>Business Terms</h4>';
		$html .= '<div id="left_div_">';
		if($qt_data[0]['discount'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Discount </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['discount'].'</div>';
		}
		if($qt_data[0]['p_f'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">P&F </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['p_f'].'</div>';
		}

		if($qt_data[0]['excise_duty'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Excise Duty </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['excise_duty'].'</div>';
		}

		if($qt_data[0]['cess'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">CESS </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cess'].'</div>';
		}

		if($qt_data[0]['sales_tax'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Sales Tax </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sales_tax'].'</div>';
		}

		if($qt_data[0]['payment'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Payment </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['payment'].'</div>';
		}

		if($qt_data[0]['freight'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Freight </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['freight'].'</div>';
		}

		if($qt_data[0]['validity'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Validity </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['validity'].'</div>';
		}

		if($qt_data[0]['cst'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">CST </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cst'].'</div>';
		}

		if($qt_data[0]['mepz_zone'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">MEPZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['mepz_zone'].'</div>';
		}

		if($qt_data[0]['green_card'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Green Card </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['green_card'].'</div>';
		}

		if($qt_data[0]['sez_zone'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">SEZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sez_zone'].'</div>';
		}

		$html .= '</div>';
		$html .= '<div id="right_div_">';
		$html .= '<div style="text-align:right;margin-top:30%;">For '.$company_details[0]['company_name'].'</div>';
		$html .= '<div style="text-align:right;margin-top:0%;"> '.$company_details[0]['landline_number'].' </div>';
		$html .= '</div>';
		$html .= '</div>';

		$mpdf->WriteHTML($html);
		$mpdf->Output();

	}

	public function Quotation_Edit_Print($id){
		$qt_data = $this->db->select('SELECT * FROM quotation_save WHERE q_s_id = :Q_S_Id',array(':Q_S_Id'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM quotation_for_customer WHERE quotation_id = "'.$id.'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$qt_data[0]['rad_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$qt_data[0]['for'].' ');
		
		include("./MPDF54/mpdf.php");
		require './config.php';
		ini_set('memory_limit','1280M');
		$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		$mpdf->debug = true;
		$stylesheet = '<style type="text/css">
		#top_div{
			width:100%;
		}
		#top_div #h_t{
			width:100%;
			text-align:center;
			font-size:30px;
			font-family:Garamond;
			font-weight:narmal;
			color:#18778b;
			
		}
		.sub_text{
			text-align:center;
			font-size:16px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:0px;
			margin-top:0%;
			color:#3B3B3C;
		}
		#d_sub_text{
			width:100%;
			font-size:17px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:40px;
			text-align:center;
			color:#3B3B3C;
		}
		#title_d{
			margin-top:2%;
			width:100%;
			font-size:26px;
			font-family:Garamond;
			font-weight:narmal;
			text-align:right;
		}
		#bottom_div_sty_1{
			width:100%;
			border:0px solid #A84812;
			
			height:15%;
		}
		#bottom_div_sty_1 #left_div_sty{
			width:59%;
			float:left;
			height:15%;
			
			border-right:0px solid #18778b;
		}
		#bottom_div_sty_1 #left_div_sty div{
			float:left;
			width:50%;
			
		}
		#bottom_div_sty_1 #right_div_sty{
			float:left;
			width:40.7%;
			height:15%;
		}
		#part_top,#note,#Business_Terms{
			width:100%;
			display:inlnie-block;
		}
		#part_top div{
			width:13%;
			float:left;
		}
		#note div,#Business_Terms #left_div_,#Business_Terms #right_div_{

			width:50%;
			float:left;
		}
		#Business_Terms{
			line-height:25px;
		}
		table{
			border-spacing:0px;
			border:0px solid #A84812;
		}
		td{
			border:1px solid #A84812;
			padding:3px;
		}
		
		</style>';
		//$stylesheet = file_get_contents(URL.'public/css/styles.css');
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		//$mpdf->setFooter('All Rights Reserved by Pavus Pixel');
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		
		$html = '<div id="top_div">';
		
			$html .= '<table style="border-spacing:0px;border:0px solid #A84812;">';
			$html .= '<tr>';
			$html .= '<td rowspan="3" style=""><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="200px"></td>';
			$html .= '<td>'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td> WebSite : '.$company_details[0]['web_site'].' | Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td><table style="border:0px; font-size:18px;" align="center"><tr style="border:0px;"><td style="border:0px;"><img src="'.DC.'/public/images/phone_icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['landline_number'].'</td><td style="border:0px;"><b style="color:red;">|</b></td><td style="border:0px;"><img src="'.DC.'/public/images/mobile_print_Icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['mobile_number'].'</td></tr></table> <div id="d_sub_text"></div></td>';
			$html .= '</tr>';
			$html .= '</table>';
			$html .= '<table border="0" width="100%"><tr><td>TIN No.</td><td>'.$company_details[0]['tin_number'].'</td><td>CST No.</td><td>'.$company_details[0]['cst_number'].'</td></tr></table>';			
			
			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;text-align:left;font-size:16px;margin-bottom:0px;width:100%;">Authorised Distributors For :</td>';					
			$html .= '</tr>';
			$html .= '</table>';
			
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px;"><tr style="border:0px;"><td style="border:0px;width:33%;" align="center"><img src="'.DC.'/public/images/dancha_logo.jpg" style="width:200px;"></td></tr></table>'; 
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			if(!empty($customer_details[0]['department_name'])){
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';
				$html .= '<td style="border:0px;font-size:16px;margin-bottom:10px;width:40%;">Department Name : <strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['department_name'].'</strong></td>';
				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:10px;width:30%;">Quotation No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['quotation_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}else{
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';

				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:0px;width:100%;">Quotation No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['quotation_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}	

		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($customer_details as $c_d_value) {
			
			$html .= '<tr>';
			$html .= '<td style="width:12%;background-color:#F38C3A;color:#fff;font-size:18px;">Kind Attn</td>';
			$html .= '<td style="width:47%;background-color:#F38C3A;color:#fff;font-size:18px;">'.$qt_data[0]['mr_ms'].' '.$c_d_value['customer_name'].' ('.$c_d_value['mobile_number'].')</td>';
			$html .= '<td style="width:13%;border-top:1px solid #A84812;background-color:#F38C3A;color:#fff;">Ref. No</td>';
			$html .= '<td>'.$c_d_value['ref_no'].'</td>';
			$html .= '</tr>';
			if($c_d_value['pin_code'] == ''){
				$pin_code = '';
			}else{
				$pin_code = ' - '.$c_d_value['pin_code'];
			}
			if($c_d_value['address'] == ''){
				$address = '';
			}else{
				$address = $c_d_value['address'];
			}
			$html .= '<tr>';
			$html .= '<td rowspan="4" style="width:12%;background-color:#F38C3A;border-top:1px solid #A84812;color:#fff;font-size:23px;text-align:center;">To</td>';
			$html .= '<td rowspan="4" style="width:47%;font-size:18px;"><h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'.</td>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">Date</td>';
			$html .= '<td>'.$qt_data[0]['quotation_date'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';			
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">ECC No</td>';
			$html .= '<td>'.$c_d_value['ecc_number'].'</td>';
			$html .= '</tr>';
			
			$html .= '<tr>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">CST No</td>';
			$html .= '<td>'.$c_d_value['cst_number'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td  style="width:13%;background-color:#F38C3A;color:#fff;">TIN No</td>';
			$html .= '<td>'.$c_d_value['tin_number'].'</td>';
			$html .= '</tr>';
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '<div style="width:100%;">'.$qt_data[0]['quotation_start_text'].'</div>';
		
		$html .= '<table>';
$price_type = '';
		$sym = '';
		if($qt_data[0]['price_type'] == ''){
			$price_type = 'INR';
		}else{
			$price_type = $qt_data[0]['price_type'];
		}

		if($price_type == 'INR'){
			$sym = 'Rs. ';
		}else{
			$sym = '$';
		}
		$html .= '<tr>';	
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$price_type.')</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$price_type.')</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">% Price('.$price_type.')</td>';
		
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Del Period</td>';
		$html .= '</tr>';

		$sum_dis = 0;
		foreach ($add_items_manage as $I_Value_C) {
				$sum_dis += $I_Value_C['dis'];
		}

		$count = 1;
		$sum = 0;
		$with_dis = 0;
		$dis_price = 0;
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['rate'],2).'</td>';
			$html .= '<td style="font-size:14px;width:10.7%;text-align:right;">'.$sym.number_format($I_value['total'],2).'</td>';

			if($sum_dis == 0){
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">0</td>';			
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">0</td>';
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">0</td>';			
				
			}else{
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.$I_value['dis'].'%</td>';			
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['with_dis'],2).'/-</td>';
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['dis_price'],2).'/-</td>';			
				
				$with_dis += $I_value['with_dis'];
				$dis_price += $I_value['dis_price'];
			}

			$html .= '<td style="font-size:14px;width:10%;text-align:center;">'.$I_value['del_period'].'</td>';
			$html .= '</tr>';	
			$sum += $I_value['total'];			
		}
			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			
			$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">Total</td>';
			$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
			$html .= '<td style="padding:5px;font-weight:bold;">'.$sym.number_format($dis_price,2).'/-</td>';
			$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">'.$sym.number_format($with_dis,2).'/-</td>';
			$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td style="border-left:0px;"></td>';
		
			
			$html .= '</tr>';	


		$html .= '</table>';

		
		$html .= '<br/>';

		$html .= '<table width="100%">';
		$html .= '<tr>';
		$html .= '<td style="width:10%;background-color:#F38C3A;color:#fff;font-size:18px;">Note : </td>';
		$html .= '<td style="width:90%;font-size:18px;">'.$qt_data[0]['note_1'].'</td>';
		$html .= '</tr>';
		$html .= '</table>';
		
		$html .= '<div id="Business_Terms" style="height:20%;">';
		$html .= '<h4>Business Terms</h4>';
		$html .= '<div id="left_div_">';
		if($qt_data[0]['discount'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Discount </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['discount'].'</div>';
		}

		if($qt_data[0]['p_f'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">P&F </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['p_f'].'</div>';
		}


		if($qt_data[0]['excise_duty'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Excise Duty </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['excise_duty'].'</div>';
		}

		if($qt_data[0]['cess'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">CESS </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cess'].'</div>';
		}

		if($qt_data[0]['sales_tax'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">Sales Tax </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sales_tax'].'</div>';
		}

		if($qt_data[0]['payment'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">Payment </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['payment'].'</div>';
		}

		if($qt_data[0]['freight'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">Freight </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['freight'].'</div>';
		}

		if($qt_data[0]['validity'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">Validity </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['validity'].'</div>';
		}

		if($qt_data[0]['cst'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">CST </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cst'].'</div>';
		}

		if($qt_data[0]['mepz_zone'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">MEPZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['mepz_zone'].'</div>';
		}

		if($qt_data[0]['green_card'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">Green Card </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['green_card'].'</div>';
		}

		if($qt_data[0]['sez_zone'] == '0'){
						
		}else{
			$html .= '<div style="width:40%;float:left;">SEZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sez_zone'].'</div>';
		}


		$html .= '</div>';
		$html .= '<div id="right_div_">';
		$html .= '<div style="text-align:right;margin-top:30%;">For '.$company_details[0]['company_name'].'</div>';
		$html .= '<div style="text-align:right;margin-top:0%;">'.$company_details[0]['landline_number'].'</div>';
		$html .= '</div>';
		$html .= '</div>';

		$mpdf->WriteHTML($html);
		$mpdf->Output();

	}



	public function Quotation_Details(){
		$ac_type = Session::get('ac_type');
		if($ac_type == 'Admin'){
			$where = '';
		}else{
			$Email = Session::get('Email');
			$where = 'WHERE made_it = "'.$Email.'"';
		}
		return $this->db->select('SELECT * FROM quotation_save '.$where);		
	}

	public function Quotation_Max_Valus(){
		$dat = $this->db->select('SELECT MAX(quotation_number) AS MAX_VALUE FROM quotation_save');
		return $dat[0]['MAX_VALUE'];
	}

	public function item_delete_($data){
		$sth = $this->db->prepare("DELETE FROM add_items_manage WHERE item_id = :Item_Id AND rad_code = :Rad_Code ");
		$sth->execute(array(':Item_Id' => $data['item_id'],':Rad_Code'=>$data['rad_code']));
	}

	public function delete_catalog_file_($id){
		$sth = $this->db->prepare("DELETE FROM catalog_files WHERE c_f_id = :C_F_Id");
		$sth->execute(array(':C_F_Id' => $id));
	}

	public function delete_emails_($id){
		$sth = $this->db->prepare("DELETE FROM add_email WHERE a_e_id = :A_E_Id");
		$sth->execute(array(':A_E_Id' => $id));
	}

	public function Quotation_Delete($id){
		$data = explode('---', $id);
		$quotation_save = $this->db->prepare("DELETE FROM quotation_save WHERE q_s_id = :Q_S_Id");
		$quotation_save->execute(array(':Q_S_Id'=>$data[1]));

		$quotation_for_customer = $this->db->prepare("DELETE FROM quotation_for_customer WHERE quotation_id = :Quotation_Id");
		$quotation_for_customer->execute(array(':Quotation_Id'=>$data[1]));

		$add_items_manage = $this->db->prepare("DELETE FROM add_items_manage WHERE rad_code = :Rad_Code");
		$add_items_manage->execute(array(':Rad_Code'=>$data[0]));
	
		$this->q_d_a_s();

		Session::set('Success','Quotation Successfully Deleted..');
		header('Location:'.URL.'Quotation_Entry');
		exit();
	}

	public function Get_Customer($value){
		$data_ = array();
		$data = $this->db->select('SELECT * FROM customer_details WHERE company_name LIKE "%'.$value.'%" OR mobile_number LIKE "%'.$value.'%" LIMIT 10');
		foreach ($data as $key => $row) {
			 $data_[] = array(
	                    'label' => $row['company_name'].' - ('.$row['area_location'].')',
	                    'value' => $row['company_name'],
	                    'c_d_id' =>$row['c_d_id'],
	                    'customer_name'=>$row['customer_name'],
	                    'company_name'=>$row['company_name'],
	                    'department_name'=>$row['department_name'],
						'tin_number'=>$row['tin_number'],
						'cst_number'=>$row['cst_number'],
						'ref_no'=>$row['ref_no'],
						'area_location'=>$row['area_location'],
						'fax'=>$row['fax'],
						'email'=>$row['email'],
						'state'=>$row['state'],
						'address'=>$row['address'],
						'customer_code'=>$row['customer_code'],
						'ecc_number'=>$row['ecc_number'],
						'mobile_number'=>$row['mobile_number'],
						'landline_number'=>$row['landline_number'],
						'country'=>$this->cuntry_get($row['country']),
						'city'=>$row['city'],
						'pin_code'=>$row['pin_code']
	                    );
		}

		echo json_encode($data_);
	}

       public function cuntry_get($id){
		$data = $this->db->select('SELECT * FROM country WHERE country_id = '.$id.' ');
		return $data[0]['country_name'];
	}
	public function Get_Items($value){
		$data_ = array();
		$data = $this->db->select('SELECT * FROM items WHERE item_name LIKE "%'.$value.'%" LIMIT 10');
		foreach ($data as $key => $row) {
			 $data_[] = 
			 array(
	               'label' => $row['item_name'],
	               'value' => $row['item_name'],
	               'i_id' =>$row['i_id'],
	               'item_name'=>$row['item_name'],
					'item_price'=>$row['item_price'],
					'item_description'=>$row['item_description']
	        );
		}

		echo json_encode($data_);
	}

	public function Quotation_Data_Display($id){
		$data = array();
		$qt_data = $this->db->select('SELECT * FROM quotation_save WHERE q_s_id = :Q_S_Id',array(':Q_S_Id'=>$id));
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$qt_data[0]['rad_code'].'"');				
		$data['qt_data'] = $qt_data;
		$data['add_items_manage'] = $add_items_manage;
		
		$catalog_files = $this->db->select('SELECT * FROM catalog_files WHERE quotation_id = "'.$qt_data[0]['rad_code'].'"');
		$add_email = $this->db->select('SELECT * FROM add_email WHERE rand_code = "'.$qt_data[0]['rad_code'].'"');
		if(count($catalog_files) == 0){
			$data['catalog_files'] = 0;
		}else{
			$data['catalog_files'] = $catalog_files;
		}

		if(count($add_email) == 0){
			$data['add_email'] = 0;
		}else{
			$data['add_email'] = $add_email;
		}
		$data['company_details'] = $this->company_details();
		return $data;
	}

	public function Quotation_Sent_Email_And_Sms($id){
			$qt_data = $this->db->select('SELECT * FROM quotation_save WHERE q_s_id = :Q_S_Id',array(':Q_S_Id'=>$id));
			if($qt_data[0]['print_root'] == 'Print'){
				$pdf_ = $this->Quotation_Email_With_Out_Dis($id);
			}else{
				$pdf_ = $this->Quotation_Email_With_Dis($id);
			}

			require './libs/PHPMailerAutoload.php';
			require './libs/class.smtp.php';
			require './libs/class.phpmailer.php';

			$qt_data_ = $this->db->select('SELECT * FROM quotation_for_customer WHERE quotation_id = :Quotation_Id',array(':Quotation_Id'=>$id));
			
			foreach ($qt_data_ as $key => $value) {
					
				$mail = new PHPMailer(); // create a new object
				$mail->IsSMTP(); // enable SMTP
				//$mail->SMTPDebug = 1; // debugging: 1 = errors and messages, 2 = messages only
				$mail->SMTPAuth = true; // authentication enabled
				$mail->SMTPSecure = 'ssl'; // secure transfer enabled REQUIRED for GMail
				$mail->Host = "smtp.mail.yahoo.com";
				$mail->Port = 465; // or 587
				$mail->IsHTML(true);
				$mail->Username = $qt_data[0]['made_it_user'];
				$mail->Password = $qt_data[0]['made_it_pass'];
				$mail->SetFrom($qt_data[0]['made_it_user']);
				$mail->FromName = $qt_data[0]['em_first_name'].' Delton Pneumatics';
				
				$mail->WordWrap = 50;
				$mail->IsHTML(true);
				
					$msg = '<html>
							<head></head>
							<body>
							<div>
								<h3><font color="#228D00">'.$qt_data[0]['mr_ms'].' '.$qt_data[0]['person_name'].'</font>,</h3>
								'.$qt_data[0]['quotation_start_text'].'	
							</div>
							<div>
								<h3>Thanks & Regards,</h3>
								<div style="color:#8D8686;">
									<h4><font color="#BE0000">'.$qt_data[0]['em_signature'].'</font> | <font color="#f5821f">Delton</font> <font color="#555555">Pneumatics</font></h4>
									<div id="adders_text_">
										Old #42, New # 85, Armenian Street,<br/>
										(Opp Syndicate Bank) Parrys , Chennai-600001.<br/>
										Tel : '.$qt_data[0]['em_land_line'].'
									</div>
								</div>
									<div>Web Site :- <a href="http://www.deltongroup.in/">www.deltongroup.in</a></div>
									<div>Email id :- '.$qt_data[0]['made_it_user'].' / enquiry@deltongroup.in</div>
							</div>
							</body>
							</html>';			

				$mail->Subject  = $qt_data[0]['email_subject_text'];
				$mail->Body     = $msg;
				$address 		= $value['email'];
				
				
				if($qt_data[0]['add_email_check'] == ''){
					$mail->AddAddress($address);
                                        $mail->AddAddress($qt_data[0]['made_it_user']);
				}else{
					$mail->AddAddress($address);
                                        $mail->AddAddress($qt_data[0]['made_it_user']);
					$rand_code = $this->db->select('SELECT * FROM add_email WHERE rand_code = :Rad_Code',array(':Rad_Code'=>$qt_data[0]['rad_code']));
					foreach ($rand_code as $values) {
						$mail->AddAddress($values['emails']);	
					}
				}
				$mail->AddCC('sales@deltongroup.in', 'Pramod');

				$invoice = 'Q'.$value['quotation_number'].' DELTON PNEUMATICS '.$value['quotation_date'].'.pdf'; 
				$mail->AddStringAttachment($pdf_, $invoice, 'base64', 'application/pdf');


				if($qt_data[0]['catalog_files_check'] == ''){
					
				}else{
					$quotation_id = $this->db->select('SELECT * FROM catalog_files WHERE quotation_id = :Rad_Code',array(':Rad_Code'=>$qt_data[0]['rad_code']));
					foreach ($quotation_id as $value_a) {
						$mail->AddAttachment($_SERVER['DOCUMENT_ROOT'].'/Admin/uploads/'.$value_a['quotation_id'].'_'.$value_a['files_name']);	
					}
				}

				 if(!$mail->Send())
				    {
				    echo "Mailer Error: " . $mail->ErrorInfo;
				    $postData_ = array(
						'email_status'=>'Error'
					);
				    }
				    else
				    {
				    //echo "Message has been sent";
						$json = '[{';
						$first = true;	
						if (!$first) { $json .=  ','; } else { $first = false; }
						$json .= '"success":"successfully sent.."';
						$json .= '}]';			
						echo $json;
						$postData_ = array(
							'email_status'=>'Success'
						);
				    }

					$this->db->update('quotation_save', $postData_, "`q_s_id` = '{$id}' ");
					$this->q_d_a_s();

					Session::set('Success','Quotation Sent Successfully..');
					header('Location:'.URL.'Quotation_Entry');
					exit();
			}

	}



	public function Quotation_Email_With_Out_Dis($id){
		$qt_data = $this->db->select('SELECT * FROM quotation_save WHERE q_s_id = :Q_S_Id',array(':Q_S_Id'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM quotation_for_customer WHERE quotation_id = "'.$id.'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$qt_data[0]['rad_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$qt_data[0]['for'].' ');
		include("./MPDF54/mpdf.php");
		require './config.php';
		ini_set('memory_limit','1280M');
		$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		$mpdf->debug = true;
		$stylesheet = '<style type="text/css">
		#top_div{
			width:100%;
		}
		#top_div #h_t{
			width:100%;
			text-align:center;
			font-size:30px;
			font-family:Garamond;
			font-weight:narmal;
			color:#18778b;
			
		}
		.sub_text{
			text-align:center;
			font-size:16px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:0px;
			margin-top:0%;
			color:#3B3B3C;
		}
		#d_sub_text{
			width:100%;
			font-size:17px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:40px;
			text-align:center;
			color:#3B3B3C;
		}
		#title_d{
			margin-top:2%;
			width:100%;
			font-size:26px;
			font-family:Garamond;
			font-weight:narmal;
			text-align:right;
		}
		#bottom_div_sty_1{
			width:100%;
			border:0px solid #A84812;
			
			height:15%;
		}
		#bottom_div_sty_1 #left_div_sty{
			width:59%;
			float:left;
			height:15%;
			
			border-right:0px solid #18778b;
		}
		#bottom_div_sty_1 #left_div_sty div{
			float:left;
			width:50%;
			
		}
		#bottom_div_sty_1 #right_div_sty{
			float:left;
			width:40.7%;
			height:15%;
		}
		#part_top,#note,#Business_Terms{
			width:100%;
			display:inlnie-block;
		}
		#part_top div{
			width:13%;
			float:left;
		}
		#note div,#Business_Terms #left_div_,#Business_Terms #right_div_{

			width:50%;
			float:left;
		}
		#Business_Terms{
			line-height:25px;
		}
		table{
			border-spacing:0px;
			border:0px solid #A84812;
		}
		td{
			border:1px solid #A84812;
			padding:3px;
		}
		
		</style>';
		//$stylesheet = file_get_contents(URL.'public/css/styles.css');
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		//$mpdf->setFooter('All Rights Reserved by Pavus Pixel');
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		
		$html = '<div id="top_div">';
			$html .= '<table style="border-spacing:0px;border:0px solid #A84812;">';
			$html .= '<tr>';
			$html .= '<td rowspan="3" style=""><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="200px"></td>';
			$html .= '<td>'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td> WebSite : '.$company_details[0]['web_site'].' | Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td><table style="border:0px; font-size:18px;" align="center"><tr style="border:0px;"><td style="border:0px;"><img src="'.DC.'/public/images/phone_icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['landline_number'].'</td><td style="border:0px;"><b style="color:red;">|</b></td><td style="border:0px;"><img src="'.DC.'/public/images/mobile_print_Icon.png" style="width:25px;"></td><td style="border:0px;">'.$company_details[0]['mobile_number'].'</td></tr></table> <div id="d_sub_text"></div></td>';
			$html .= '</tr>';
			$html .= '</table>';
			$html .= '<table border="0" width="100%"><tr><td>TIN No.</td><td>'.$company_details[0]['tin_number'].'</td><td>CST No.</td><td>'.$company_details[0]['cst_number'].'</td></tr></table>';			
			
			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;text-align:left;font-size:16px;margin-bottom:0px;width:100%;">Authorised Distributors For :</td>';					
			$html .= '</tr>';
			$html .= '</table>';
			
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px;"><tr style="border:0px;"><td style="border:0px;width:33%;" align="center"><img src="'.DC.'/public/images/dancha_logo.jpg" style="width:200px;"></td></tr></table>'; 
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			if(!empty($customer_details[0]['department_name'])){
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';
				$html .= '<td style="border:0px;font-size:16px;margin-bottom:10px;width:40%;">Department Name : <strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['department_name'].'</strong></td>';
				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:10px;width:30%;">Quotation No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['quotation_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}else{
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';

				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:0px;width:100%;">Quotation No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['quotation_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}	
		
		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($customer_details as $c_d_value) {
			
			$html .= '<tr>';
			$html .= '<td style="width:12%;background-color:#F38C3A;color:#fff;font-size:18px;">Kind Attn</td>';
			$html .= '<td style="width:47%;background-color:#F38C3A;color:#fff;font-size:18px;">'.$qt_data[0]['mr_ms'].' '.$c_d_value['customer_name'].' ('.$c_d_value['mobile_number'].')</td>';
			$html .= '<td style="width:13%;border-top:1px solid #A84812;background-color:#F38C3A;color:#fff;">Ref. No</td>';
			$html .= '<td>'.$c_d_value['ref_no'].'</td>';
			$html .= '</tr>';
			if($c_d_value['pin_code'] == ''){
				$pin_code = '';
			}else{
				$pin_code = ' - '.$c_d_value['pin_code'];
			}
			if($c_d_value['address'] == ''){
				$address = '';
			}else{
				$address = $c_d_value['address'];
			}
			$html .= '<tr>';
			$html .= '<td rowspan="4" style="width:12%;background-color:#F38C3A;border-top:1px solid #A84812;color:#fff;font-size:23px;text-align:center;">To</td>';
			$html .= '<td rowspan="4" style="width:47%;font-size:18px;"><h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'.</td>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">Date</td>';
			$html .= '<td>'.$qt_data[0]['quotation_date'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';			
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">ECC No</td>';
			$html .= '<td>'.$c_d_value['ecc_number'].'</td>';
			$html .= '</tr>';
			
			$html .= '<tr>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">CST No</td>';
			$html .= '<td>'.$c_d_value['cst_number'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td  style="width:13%;background-color:#F38C3A;color:#fff;">TIN No</td>';
			$html .= '<td>'.$c_d_value['tin_number'].'</td>';
			$html .= '</tr>';
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '<div style="width:100%;">'.$qt_data[0]['quotation_start_text'].'</div>';
		
		$html .= '<table>';
$price_type = '';
		$sym = '';
		if($qt_data[0]['price_type'] == ''){
			$price_type = 'INR';
		}else{
			$price_type = $qt_data[0]['price_type'];
		}

		if($price_type == 'INR'){
			$sym = 'Rs. ';
		}else{
			$sym = '$';
		}
		$html .= '<tr>';	
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$price_type.')</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$price_type.')</td>';
		$sum_dis = 0;
		foreach ($add_items_manage as $I_Value_C) {
			$sum_dis += $I_Value_C['dis'];
		}

		if($sum_dis == 0){

		}else{
			$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
			$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
			$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">% Price('.$price_type.')</td>';
		
		}
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Del Period</td>';
		$html .= '</tr>';

		$count = 1;
		$sum = 0;
		$with_dis = 0;
		$dis_price = 0;
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['rate'],2).'</td>';
			$html .= '<td style="font-size:14px;width:10.7%;text-align:right;">'.$sym.number_format($I_value['total'],2).'</td>';

			if($sum_dis == 0){
				
			}else{
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$I_value['dis'].' %</td>';			
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['with_dis'],2).'/-</td>';
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['dis_price'],2).'/-</td>';			
				$with_dis += $I_value['with_dis'];
				$dis_price += $I_value['dis_price'];
			}

			$html .= '<td style="font-size:14px;width:10%;text-align:center;">'.$I_value['del_period'].'</td>';
			$html .= '</tr>';	
			$sum += $I_value['total'];			
		}
			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			if($sum_dis == 0){
				$html .= '<td style="border-left:0px;padding:5px;text-align:center;font-weight:bold;">Total </td>';
				$html .= '<td style="text-align:right;padding:5px;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
				$html .= '<td></td>';
			}else{
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">Total</td>';
				$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.$sym.number_format($sum,2).'</td>';
				$html .= '<td style="padding:5px;font-weight:bold;">'.$sym.number_format($dis_price,2).'</td>';
				$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">'.$sym.number_format($with_dis,2).'/-</td>';
				$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;"></td>';
				$html .= '<td style="border-left:0px;"></td>';
			}
			
			$html .= '</tr>';	


		$html .= '</table>';

		
		$html .= '<br/>';

		$html .= '<table width="100%">';
		$html .= '<tr>';
		$html .= '<td style="width:10%;background-color:#F38C3A;color:#fff;font-size:18px;">Note : </td>';
		$html .= '<td style="width:90%;font-size:18px;">'.$qt_data[0]['note_1'].'</td>';
		$html .= '</tr>';
		$html .= '</table>';
		
		$html .= '<div id="Business_Terms" style="height:20%;">';
		$html .= '<h4>Business Terms</h4>';
		$html .= '<div id="left_div_">';
		
		if($qt_data[0]['discount'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Discount </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['discount'].'</div>';
		}

		if($qt_data[0]['p_f'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">P&F </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['p_f'].'</div>';
		}

		if($qt_data[0]['excise_duty'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Excise Duty </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['excise_duty'].'</div>';
		}

		if($qt_data[0]['cess'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">CESS </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cess'].'</div>';
		}

		if($qt_data[0]['sales_tax'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">Sales Tax </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sales_tax'].'</div>';
		}

		if($qt_data[0]['payment'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">Payment </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['payment'].'</div>';
		}

		if($qt_data[0]['freight'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">Freight </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['freight'].'</div>';
		}

		if($qt_data[0]['validity'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">Validity </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['validity'].'</div>';
		}

		if($qt_data[0]['cst'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">CST </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cst'].'</div>';
		}

		if($qt_data[0]['mepz_zone'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">MEPZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['mepz_zone'].'</div>';
		}

		if($qt_data[0]['green_card'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">Green Card </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['green_card'].'</div>';
		}

		if($qt_data[0]['sez_zone'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">SEZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sez_zone'].'</div>';
		}

		$html .= '</div>';
		$html .= '<div id="right_div_">';
		$html .= '<div style="text-align:right;margin-top:30%;">'.$company_details[0]['company_name'].'</div>';
		$html .= '<div style="text-align:right;margin-top:0%;">'.$company_details[0]['landline_number'].'</div>';
		$html .= '</div>';
		$html .= '</div>';
		$mpdf->WriteHTML($html);
		return $mpdf->Output('Delton_Exports_Quotation.pdf','S');
	}

	public function Quotation_Email_With_Dis($id){
		$qt_data = $this->db->select('SELECT * FROM quotation_save WHERE q_s_id = :Q_S_Id',array(':Q_S_Id'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM quotation_for_customer WHERE quotation_id = "'.$id.'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$qt_data[0]['rad_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details WHERE c_d_id = '.$qt_data[0]['for'].' ');

		include("./MPDF54/mpdf.php");
		require './config.php';
		ini_set('memory_limit','1280M');
		$mpdf=new mPDF('c','A4','','' , 10 , 10 , 10 , 10 , 0 , 5);
		$mpdf->debug = true;
		$stylesheet = '<style type="text/css">
		#top_div{
			width:100%;
		}
		#top_div #h_t{
			width:100%;
			text-align:center;
			font-size:30px;
			font-family:Garamond;
			font-weight:narmal;
			color:#18778b;
			
		}
		.sub_text{
			text-align:center;
			font-size:16px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:0px;
			margin-top:0%;
			color:#3B3B3C;
		}
		#d_sub_text{
			width:100%;
			font-size:17px;
			font-family:Garamond;
			font-weight:narmal;
			line-height:40px;
			text-align:center;
			color:#3B3B3C;
		}
		#title_d{
			margin-top:2%;
			width:100%;
			font-size:26px;
			font-family:Garamond;
			font-weight:narmal;
			text-align:right;
		}
		#bottom_div_sty_1{
			width:100%;
			border:0px solid #A84812;
			
			height:15%;
		}
		#bottom_div_sty_1 #left_div_sty{
			width:59%;
			float:left;
			height:15%;
			
			border-right:0px solid #18778b;
		}
		#bottom_div_sty_1 #left_div_sty div{
			float:left;
			width:50%;
			
		}
		#bottom_div_sty_1 #right_div_sty{
			float:left;
			width:40.7%;
			height:15%;
		}
		#part_top,#note,#Business_Terms{
			width:100%;
			display:inlnie-block;
		}
		#part_top div{
			width:13%;
			float:left;
		}
		#note div,#Business_Terms #left_div_,#Business_Terms #right_div_{

			width:50%;
			float:left;
		}
		#Business_Terms{
			line-height:25px;
		}
		table{
			border-spacing:0px;
			border:0px solid #A84812;
		}
		td{
			border:1px solid #A84812;
			padding:3px;
		}
		
		</style>';
		//$stylesheet = file_get_contents(URL.'public/css/styles.css');
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		$mpdf->showImageErrors = true; 
		$mpdf->debug = true;
		//$mpdf->setFooter('All Rights Reserved by Pavus Pixel');
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		
		$html = '<div id="top_div">';
			$html .= '<table style="border-spacing:0px;border:0px solid #A84812;">';
			$html .= '<tr>';
			$html .= '<td rowspan="3" style=""><img src="'.DC.'/public/images/'.$company_details[0]['logo'].'" width="200px"></td>';
			$html .= '<td>'.$company_details[0]['address'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td> WebSite : '.$company_details[0]['web_site'].' | Email : '.$company_details[0]['email'].'</td>';
			$html .= '</tr>';
			$html .= '<tr>';
			$html .= '<td><table style="border:0px; font-size:18px;" align="center"><tr style="border:0px;"><td style="border:0px;"><img src="'.DC.'/public/images/phone_icon.png" style="width:25px;"></td><td style="border:0px;">+(91)-(44)-42602233/65158666</td><td style="border:0px;"><b style="color:red;">|</b></td><td style="border:0px;"><img src="'.DC.'/public/images/mobile_print_Icon.png" style="width:25px;"></td><td style="border:0px;">+(91)-9094544666/9994670047</td></tr></table> <div id="d_sub_text"></div></td>';
			$html .= '</tr>';
			$html .= '</table>';
			$html .= '<table border="0" width="100%"><tr><td>TIN No.</td><td>'.$company_details[0]['tin_number'].'</td><td>CST No.</td><td>'.$company_details[0]['cst_number'].'</td></tr></table>';			
			
			$html .= '<table width="100%" style="border:0px solid #000;">';
			$html .= '<tr>';
			$html .= '<td style="border:0px;text-align:left;font-size:16px;margin-bottom:0px;width:100%;">Authorised Distributors For :</td>';					
			$html .= '</tr>';
			$html .= '</table>';
			
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			$html .= '<table style="width:100%;border-spacing:0px;border:0px;"><tr style="border:0px;"><td style="border:0px;width:33%;" align="center"><img src="'.DC.'/public/images/dancha_logo.jpg" style="width:200px;"></td></tr></table>'; 
			$html .= '<hr style="color:#A84812;margin-bottom:0px;"/>';
			if(!empty($customer_details[0]['department_name'])){
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';
				$html .= '<td style="border:0px;font-size:16px;margin-bottom:10px;width:40%;">Department Name : <strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['department_name'].'</strong></td>';
				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:10px;width:30%;">Quotation No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['quotation_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}else{
				$html .= '<table width="100%" style="border:0px solid #000;">';
				$html .= '<tr>';

				$html .= '<td style="border:0px;text-align:right;font-size:16px;margin-bottom:0px;width:100%;">Quotation No.<strong style="font-size:16px;font-weight:normal;color:red;">'.$customer_details[0]['quotation_number'].'</strong></td>';
				$html .= '</tr>';
				$html .= '</table>';
			}	
		
		$html .= '<table id="bottom_div_sty_1">';
		$html .= '<tbody>';
		foreach ($customer_details as $c_d_value) {
			
			$html .= '<tr>';
			$html .= '<td style="width:12%;background-color:#F38C3A;color:#fff;font-size:18px;">Kind Attn</td>';
			$html .= '<td style="width:47%;background-color:#F38C3A;color:#fff;font-size:18px;">'.$qt_data[0]['mr_ms'].' '.$c_d_value['customer_name'].' ('.$c_d_value['mobile_number'].')</td>';
			$html .= '<td style="width:13%;border-top:1px solid #A84812;background-color:#F38C3A;color:#fff;">Ref. No</td>';
			$html .= '<td>'.$c_d_value['ref_no'].'</td>';
			$html .= '</tr>';
			if($c_d_value['pin_code'] == ''){
				$pin_code = '';
			}else{
				$pin_code = ' - '.$c_d_value['pin_code'];
			}
			if($c_d_value['address'] == ''){
				$address = '';
			}else{
				$address = $c_d_value['address'];
			}
			$html .= '<tr>';
			$html .= '<td rowspan="4" style="width:12%;background-color:#F38C3A;border-top:1px solid #A84812;color:#fff;font-size:23px;text-align:center;">To</td>';
			$html .= '<td rowspan="4" style="width:47%;font-size:18px;"><h3 style="font-size:18px;color:#111;">'.$c_d_value['company_name'].'</h3>'.$address.', '.$c_d_value['city'].$pin_code.', '.$c_d_value['state'].'.</td>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">Date</td>';
			$html .= '<td>'.$qt_data[0]['quotation_date'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';			
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">ECC No</td>';
			$html .= '<td>'.$c_d_value['ecc_number'].'</td>';
			$html .= '</tr>';
			
			$html .= '<tr>';
			$html .= '<td style="width:13%;background-color:#F38C3A;color:#fff;">CST No</td>';
			$html .= '<td>'.$c_d_value['cst_number'].'</td>';
			$html .= '</tr>';

			$html .= '<tr>';
			$html .= '<td  style="width:13%;background-color:#F38C3A;color:#fff;">TIN No</td>';
			$html .= '<td>'.$c_d_value['tin_number'].'</td>';
			$html .= '</tr>';
		}
		$html .= '</tbody>';
		$html .= '</table>';

		$html .= '<div style="width:100%;">'.$qt_data[0]['quotation_start_text'].'</div>';
		
		$html .= '<table>';
$price_type = '';
		$sym = '';
		if($qt_data[0]['price_type'] == ''){
			$price_type = 'INR';
		}else{
			$price_type = $qt_data[0]['price_type'];
		}

		if($price_type == 'INR'){
			$sym = 'Rs. ';
		}else{
			$sym = '$';
		}
		$html .= '<tr>';	
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">S.No.</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:29%;text-align:center;color:#fff;">Item Name</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:22%;text-align:center;color:#fff;">Description</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:4%;text-align:center;color:#fff;">Qty</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Unit Price('.$price_type.')</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10.7%;text-align:center;color:#fff;">Total Price('.$price_type.')</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">%</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">With %</td>';
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">% Price('.$price_type.')</td>';
		
		$html .= '<td style="padding:5px;background-color:#F38C3A;font-size:14px;width:10%;text-align:center;color:#fff;">Del Period</td>';
		$html .= '</tr>';
		$sum_dis = 0;
		foreach ($add_items_manage as $I_Value_C) {
				$sum_dis += $I_Value_C['dis'];
		}
		$count = 1;
		$sum = 0;
		$with_dis = 0;
		$dis_price = 0;
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rad_code'].'<br/>';
			$html .= '<tr>';	
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$count++.'</td>';
			$html .= '<td style="font-size:14px;width:29%;text-align:left;">'.$I_value['item_name'].'</td>';
			$html .= '<td style="font-size:14px;width:22%;text-align:left;">'.$I_value['description'].'</td>';
			$html .= '<td style="font-size:14px;width:4%;text-align:center;">'.$I_value['qty'].'</td>';
			$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['rate'],2).'</td>';
			$html .= '<td style="font-size:14px;width:10.7%;text-align:right;">'.$sym.number_format($I_value['total'],2).'</td>';

			if($sum_dis == 0){
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">0</td>';			
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">0</td>';
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">0</td>';			
				
			}else{
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.$I_value['dis'].'%</td>';			
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['with_dis'],2).'/-</td>';
				$html .= '<td style="font-size:14px;width:10%;text-align:right;">'.$sym.number_format($I_value['dis_price'],2).'/-</td>';			
				
				$with_dis += $I_value['with_dis'];
				$dis_price += $I_value['dis_price'];
			}

			$html .= '<td style="font-size:14px;width:10%;text-align:center;">'.$I_value['del_period'].'</td>';
			$html .= '</tr>';	
			$sum += $I_value['total'];			
		}
			$html .= '<tr>';	
			$html .= '<td style="border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
			$html .= '<td style="border-left:0px;border-right:0px;"></td>';
		
			$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">Total</td>';
			$html .= '<td style="border-left:1px;padding:5px;text-align:center;font-weight:bold;">'.$sym.number_format($sum,2).'/-</td>';
			$html .= '<td style="padding:5px;font-weight:bold;">'.$sym.number_format($dis_price,2).'/-</td>';
			$html .= '<td style="border-left:0px;text-align:right;font-weight:bold;">'.$sym.number_format($with_dis,2).'/-</td>';
			$html .= '<td style="border-left:0px;border-right:0px;text-align:right;font-weight:bold;"></td>';
			$html .= '<td style="border-left:0px;"></td>';
		
			
			$html .= '</tr>';	


		$html .= '</table>';

		
		$html .= '<br/>';

		$html .= '<table width="100%">';
		$html .= '<tr>';
		$html .= '<td style="width:10%;background-color:#F38C3A;color:#fff;font-size:18px;">Note : </td>';
		$html .= '<td style="width:90%;font-size:18px;">'.$qt_data[0]['note_1'].'</td>';
		$html .= '</tr>';
		$html .= '</table>';
		
		$html .= '<div id="Business_Terms" style="height:20%;">';
		$html .= '<h4>Business Terms</h4>';
		$html .= '<div id="left_div_">';
		if($qt_data[0]['discount'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Discount </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['discount'].'</div>';
		}	

		if($qt_data[0]['p_f'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">P&F </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['p_f'].'</div>';
		}

		if($qt_data[0]['excise_duty'] == '0'){

		}else{
			$html .= '<div style="width:40%;float:left;">Excise Duty </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['excise_duty'].'</div>';
		}

		if($qt_data[0]['cess'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">CESS </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cess'].'</div>';
		}

		if($qt_data[0]['sales_tax'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">Sales Tax </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sales_tax'].'</div>';
		}

		if($qt_data[0]['payment'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">Payment </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['payment'].'</div>';
		}

		if($qt_data[0]['freight'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">Freight </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['freight'].'</div>';
		}

		if($qt_data[0]['validity'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">Validity </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['validity'].'</div>';
		}

		
		if($qt_data[0]['cst'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">CST </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cst'].'</div>';
		}

		if($qt_data[0]['mepz_zone'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">MEPZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['mepz_zone'].'</div>';
		}

		if($qt_data[0]['green_card'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">Green Card </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['green_card'].'</div>';
		}

		if($qt_data[0]['sez_zone'] == '0'){
			
		}else{
			$html .= '<div style="width:40%;float:left;">SEZ Zone </div>';
			$html .= '<div style="width:8%;float:left;">:</div>';
			$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sez_zone'].'</div>';
		}

		$html .= '</div>';
		$html .= '<div id="right_div_">';
		$html .= '<div style="text-align:right;margin-top:30%;">'.$company_details[0]['company_name'].'</div>';
		$html .= '<div style="text-align:right;margin-top:0%;">'.$company_details[0]['landline_number'].'</div>';
		$html .= '</div>';
		$html .= '</div>';

		$mpdf->WriteHTML($html);
		return $mpdf->Output('Delton_Exports_Quotation.pdf','S');
	}

	public function Quotation_Start_Text($id){
		$values = array();
		$data = $this->db->select('SELECT * FROM quotation_save WHERE q_s_id = :Q_S_Id', array(':Q_S_Id'=>$id));
		
		$values['quotation_start_text'] = $data[0]['quotation_start_text'];
		$values['email_subject_text'] = $data[0]['email_subject_text'];
		$values['mr_ms'] = $data[0]['mr_ms'];
		$values['made_it'] = $data[0]['made_it'];
		$values['made_it_user'] = $data[0]['made_it_user'];
		$values['made_it_pass'] = $data[0]['made_it_pass'];

		
		$values['rad_code'] = $data[0]['rad_code'];
		return $values;
	}

	public function made_it_details($email){
		return $this->db->select('SELECT * FROM employee_add WHERE email = :Email', array(':Emial'=>$email));
	}

	public function add_items_data_update($data){
		$postData = array(
			    'item_name'=>$data['item_name'],
			    'qty'=>$data['qty'],
			    'rate'=>$data['rate'],
			    'description'=>$data['description'],
			    'del_period'=>$data['del_period'],
			    'total'=>$data['total'],
			    'dis'=>$data['dis'],
			    'dis_price'=>$data['dis_price'],
			    'with_dis'=>$data['with_dis']
			);	
			$this->db->update('add_items_manage', $postData, "`a_i_m_id` = '{$data['Item_Main_Id']}' ");
	}
// /END //
}