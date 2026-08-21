<?php

class Quotation_Print_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}




	function get_user_rights($emp_id)
	{
		$rights=$this->db->select('SELECT  * FROM user_rights WHERE module_id="9"  AND  emp_id='.$emp_id.'');

		if(count($rights)>0)
		{

return $rights[0];
		}
		else
		{
			return 0;
		}
		
	}


	public function add_items_data_savex($data){

		$item_name=str_replace('​ ','',$data['item_name']);

		$qty=$data['qty'];
		$rate=$data['rate'];
		$description=$data['description'];
		$del_period=$data['del_period'];
		$total=$data['total'];
		$rad_code=$data['rad_code'];
		$dis=$data['dis'];
		$With_Dis=$data['With_Dis'];
		$Dis_Price=$data['Dis_Price'];
		
		$rad_code=$data['rad_code'];
		$sql = "INSERT into `add_items_manage`(`item_name`,`qty`,`rate`,`description`,`del_period`,`total`,`rad_code`,`dis`,`With_Dis`,`Dis_Price`) VALUES('$item_name','$qty','$rate','$description','$del_period','$total','$rad_code','$dis','$With_Dis','$Dis_Price')";
		
		/*$keys = array_keys($data);
		
		$values = array_values($data);
		
		$abc = '';
		
		$def = '';
		
		foreach($keys as $k)
		{
			
			$abc .= '`'.$k.'`,';
			
			
		}
		
		$abc = chop($abc,",");
		
        foreach($values as $k)
		{
			
			$def .= "'".$k."',";
			
			
		}
		
		$def = chop($def,",");
		
		$sql = "INSERT into `add_items_manage`(".$abc.")VALUES(".$def.")";*/
		
	   
		echo $sql;exit;
		$this->db->query($sql);
		$this->db->query("update add_items_manage set item_name=replace(item_name,'?','')");
	
		
		
	}

	
	public function Quotation_Print($id){
		$qt_data = $this->db->select('SELECT * FROM quotation_save WHERE q_s_id = :Q_S_Id',array(':Q_S_Id'=>$id));		
		$customer_details = $this->db->select('SELECT * FROM customer_details WHERE c_d_id = "'.$qt_data[0]['c_d_id'].'"');		
		$add_items_manage = $this->db->select('SELECT * FROM add_items_manage WHERE rad_code = "'.$qt_data[0]['rad_code'].'"');
		$company_details = $this->db->select('SELECT * FROM company_details');		
		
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
			font-size:20px;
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
			border:2px solid #18778b;
			
			height:15%;
		}
		#bottom_div_sty_1 #left_div_sty{
			width:59%;
			float:left;
			height:15%;
			
			border-right:2px solid #18778b;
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
		</style>';
		//$stylesheet = file_get_contents(URL.'public/css/styles.css');
		$mpdf->WriteHTML($stylesheet,1);
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->defaultfooterfontsize=12;
		
		//$mpdf->setFooter('All Rights Reserved by Pavus Pixel');
		$mpdf->list_indent_first_level = 0;  // 1 or 0 - whether to indent the first level of a list
		
		$html = '<div id="top_div">';
		foreach ($company_details as $c_d_value) {
			$html .= '<div id="h_t">'.$c_d_value['company_name'].'</div><div class="sub_text">'.$c_d_value['address'].'</div>';
			$html .= '<div id="d_sub_text">Email : '.$c_d_value['email'].' <b style="color:red;">|</b> Ph : '.$c_d_value['landline_number'].' <b style="color:red;">|</b> '.$c_d_value['mobile_number'].'</div>';
			$html .= '<div id="title_d">Quotation</div>';
		}

		$html .= '<div id="bottom_div_sty_1">';
		foreach ($customer_details as $c_d_value) {
			$html .= '<div id="left_div_sty">';
			$html .= '<div id="clint_dai" style="background-color:#C5E4EB;border-right:2px solid #18778b;border-bottom:2px solid #18778b;font-size:24px;text-align:center;width:13.9%;padding:11.5% 3% 11.5% 3%;">To</div>';
			$html .= '<div id="clint_dai" style="width:73.60%;height:7%;border-bottom:2px solid #18778b;padding:6.5% 3% 7% 3%;text-align:left;font-size:18px;">'.$c_d_value['customer_name'].', '.$c_d_value['area_location'].', '.$c_d_value['city'].', '.$c_d_value['state'].'.</div>';
			$html .= '<div id="clint_dai" style="text-align:center;font-size:18px;background-color:#C5E4EB;border-right:2px solid #18778b;width:18%;padding:1% 0.95% 1% 0.95%;">Kind Attn</div>';
			$html .= '<div id="clint_dai" style="width:75%;padding:1% 1% 1% 1%;text-align:center;font-size:18px;">'.$c_d_value['customer_name'].'</div>';
			$html .= '</div>';

			$html .= '<div id="right_div_sty">';
			$html .= '<div style="background-color:#C5E4EB;border-right:2px solid #18778b;float:left;border-bottom:2px solid #18778b;font-size:16px;text-align:center;width:30%;padding:1% 3% 2.3% 3%;">Ref. No.</div><div style="padding:1.6% 3% 2.3% 3%;text-align:left;border-bottom:2px solid #18778b;width:57.2%;float:left;">'.$c_d_value['ref_no'].'</div>';
			$html .= '<div style="background-color:#C5E4EB;border-right:2px solid #18778b;float:left;border-bottom:2px solid #18778b;font-size:16px;text-align:center;width:30%;padding:1% 3% 2.3% 3%;">Date </div><div style="padding:1.6% 3% 2.3% 3%;text-align:left;border-bottom:2px solid #18778b;width:57.2%;float:left;">'.$qt_data[0]['quotation_date'].'</div>';
			$html .= '<div style="background-color:#C5E4EB;border-right:2px solid #18778b;float:left;border-bottom:2px solid #18778b;font-size:16px;text-align:center;width:30%;padding:1% 3% 2.3% 3%;">ECC No</div><div style="padding:1.6% 3% 2.3% 3%;text-align:left;border-bottom:2px solid #18778b;width:57.2%;float:left;">'.$c_d_value['ecc_number'].'</div>';
			$html .= '<div style="background-color:#C5E4EB;border-right:2px solid #18778b;float:left;border-bottom:2px solid #18778b;font-size:16px;text-align:center;width:30%;padding:1% 3% 2.3% 3%;">CST No</div><div style="padding:1.6% 3% 2.3% 3%;text-align:left;border-bottom:2px solid #18778b;width:57.2%;float:left;">'.$c_d_value['cst_number'].'</div>';
			$html .= '<div style="background-color:#C5E4EB;border-right:2px solid #18778b;float:left;border-bottom:0px solid #18778b;font-size:16px;text-align:center;width:30%;padding:1% 3% 3% 3%;">TIN No</div><div style="padding:1.6% 3% 2.3% 3%;text-align:left;border-bottom:0px solid #18778b;width:57.2%;float:left;">'.$c_d_value['tin_number'].'</div>';
			$html .= '</div>';
		}
		$html .= '</div>';
		$html .= '<div style="width:100%;">'.$qt_data[0]['quotation_start_text'].'</div>';
		$html .= '<div id="part_top">';
		$html .= '<div style="font-size:14px;width:4%;text-align:center;padding:1.3% 1% 1.3% 1%;background-color:#C5E4EB;border-right:2px solid #18778b;border-top:2px solid #18778b;border-left:2px solid #18778b;border-bottom:2px solid #18778b;">S.No.</div>';
		$html .= '<div style="font-size:14px;width:29%;text-align:center;padding:1.3% 1% 1.3% 1%;background-color:#C5E4EB;border-right:2px solid #18778b;border-top:2px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">Item Name</div>';
		$html .= '<div style="font-size:14px;width:22%;text-align:center;padding:1.3% 1% 1.3% 1%;background-color:#C5E4EB;border-right:2px solid #18778b;border-top:2px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">Part Number</div>';
		$html .= '<div style="font-size:14px;width:4%;text-align:center;padding:1.3% 1% 1.3% 1%;background-color:#C5E4EB;border-right:2px solid #18778b;border-top:2px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">Qty</div>';
		$html .= '<div style="font-size:14px;width:10%;text-align:center;padding:0%;background-color:#C5E4EB;border-right:2px solid #18778b;border-top:2px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">Unit Price<br/>( Rs)</div>';
		$html .= '<div style="font-size:14px;width:10.7%;text-align:center;padding:0%;background-color:#C5E4EB;border-right:2px solid #18778b;border-top:2px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">Total Price<br/>( Rs)</div>';
		$html .= '<div style="font-size:14px;width:10%;text-align:center;padding:0%;background-color:#C5E4EB;border-right:2px solid #18778b;border-top:2px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">Del.Period<br/>(Days)</div>';
		$html .= '</div>';
		$count = 1;
		$sum = 0;
		foreach ($add_items_manage as $key => $I_value) {
			//$html .= $I_value['rad_code'].'<br/>';
			
			$html .= '<div style="float:left;font-size:14px;width:4%;text-align:left;padding:1.3% 1% 1.3% 1%;border-right:2px solid #18778b;border-top:0px solid #18778b;border-left:2px solid #18778b;border-bottom:2px solid #18778b;">'.$count++.'</div>';
			$html .= '<div style="float:left;font-size:14px;width:31%;text-align:left;height:3.75%;border-right:2px solid #18778b;border-top:0px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">'.$I_value['item_name'].'</div>';
			$html .= '<div style="float:left;font-size:14px;width:24%;text-align:left;height:3.75%;border-right:2px solid #18778b;border-top:0px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">'.$I_value['description'].'</div>';
			$html .= '<div style="float:left;font-size:14px;width:4%;text-align:left;padding:1.3% 1% 1.3% 1%;border-right:2px solid #18778b;border-top:0px solid #18778b;border-left:0px solid #18778b;text-align:center;border-bottom:2px solid #18778b;">'.$I_value['qty'].'</div>';
			$html .= '<div style="float:left;font-size:14px;width:8%;text-align:right;padding:1.3% 1% 1.3% 1%;border-right:2px solid #18778b;border-top:0px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">'.number_format($I_value['rate'],2).'</div>';
			$html .= '<div style="float:left;font-size:14px;width:8.7%;text-align:right;padding:1.3% 1% 1.3% 1%;border-right:2px solid #18778b;border-top:0px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">'.number_format($I_value['total'],2).'</div>';
			$html .= '<div style="float:left;font-size:14px;width:8%;text-align:center;padding:1.3% 1% 1.3% 1%;border-right:2px solid #18778b;border-top:0px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">'.$I_value['del_period'].'</div>';
			
			$sum += $I_value['total'];			
		}
		$html .= '<div style="width:100%;">';
		$html .= '<div style="width:72.6%;float:left;">&nbsp;</div>';
		$html .= '<div style="width:5%;float:left;text-align:center;padding:0.5% 0.4% 0.5% 0.3%;">Total</div>';
		$html .= '<div style="width:10%;float:left;text-align:right;font-weight:bold;padding:0.5% 0.4% 0.5% 0.3%;border-right:2px solid #18778b;border-top:0px solid #18778b;border-left:2px solid #18778b;border-bottom:2px solid #18778b;">'.number_format($sum,2).'</div>';
		$html .= '</div><br/>';

		$html .= '<div id="note">';
		$html .= '<div id="t_note" style="width:10%;font-size:18px;width:8%;text-align:center;padding:1% 1% 1% 1%;border-right:2px solid #18778b;border-top:2px solid #18778b;background-color:#C5E4EB;border-left:2px solid #18778b;border-bottom:2px solid #18778b;">Note :</div>';
		$html .= '<div id="t_data" style="width:87%;color:red;font-size:18px;text-align:center;padding:1% 1% 1% 1%;border-right:2px solid #18778b;border-top:2px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">'.$qt_data[0]['note_1'].'</div>';
		$html .= '</div><br/>';
		$html .= '<div id="note">';
		$html .= '<div id="t_note" style="width:10%;font-size:18px;width:8%;text-align:center;padding:1.3% 1% 1.3% 1%;border-right:2px solid #18778b;border-top:2px solid #18778b;background-color:#C5E4EB;border-left:2px solid #18778b;border-bottom:2px solid #18778b;">Note :</div>';
		$html .= '<div id="t_data" style="width:89%;height:4.45%;color:#000;font-size:16px;text-align:center;padding:0%;border-right:2px solid #18778b;border-top:2px solid #18778b;border-left:0px solid #18778b;border-bottom:2px solid #18778b;">'.$qt_data[0]['note_2'].'</div>';
		$html .= '</div><br/>';
		
		$html .= '<div id="Business_Terms" style="height:20%;">';
		$html .= '<h4>Business Terms</h4>';
		$html .= '<div id="left_div_">';
		$html .= '<div style="width:40%;float:left;">Discount </div>';
		$html .= '<div style="width:8%;float:left;">:</div>';
		$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['discount'].'</div>';
		
		$html .= '<div style="width:40%;float:left;">P&F </div>';
		$html .= '<div style="width:8%;float:left;">:</div>';
		$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['p_f'].'</div>';
		
		$html .= '<div style="width:40%;float:left;">Excise Duty </div>';
		$html .= '<div style="width:8%;float:left;">:</div>';
		$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['excise_duty'].'</div>';
		
		$html .= '<div style="width:40%;float:left;">CESS </div>';
		$html .= '<div style="width:8%;float:left;">:</div>';
		$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['cess'].'</div>';
		
		$html .= '<div style="width:40%;float:left;">Sales Tax </div>';
		$html .= '<div style="width:8%;float:left;">:</div>';
		$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['sales_tax'].'</div>';
		
		$html .= '<div style="width:40%;float:left;">Payment </div>';
		$html .= '<div style="width:8%;float:left;">:</div>';
		$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['payment'].'</div>';
		
		$html .= '<div style="width:40%;float:left;">Freight </div>';
		$html .= '<div style="width:8%;float:left;">:</div>';
		$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['freight'].'</div>';
		
		$html .= '<div style="width:40%;float:left;">Dely Period </div>';
		$html .= '<div style="width:8%;float:left;">:</div>';
		$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['dely_period'].'</div>';
		
		$html .= '<div style="width:40%;float:left;">Validity </div>';
		$html .= '<div style="width:8%;float:left;">:</div>';
		$html .= '<div style="width:50%;float:left;">'.$qt_data[0]['validity'].'</div>';
		
		$html .= '</div>';
		$html .= '<div id="right_div_">';
		$html .= '<div style="text-align:right;margin-top:30%;">'.$qt_data[0]['for'].'</div>';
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

	public function item_delete_($data){
		$sth = $this->db->prepare("DELETE FROM add_items_manage WHERE item_id = :Item_Id AND rad_code = :Rad_Code ");
		$sth->execute(array(':Item_Id' => $data['item_id'],':Rad_Code'=>$data['rad_code']));
	}

	public function Get_Customer($value){
		$data_ = array();
		$data = $this->db->select('SELECT * FROM customer_details WHERE customer_name LIKE "%'.$value.'%" OR mobile_number LIKE "%'.$value.'%" ');
		foreach ($data as $key => $row) {
			 $data_[] = array(
	                    'label' => $row['customer_name'],
	                    'value' => $row['customer_name'],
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
						'country'=>$row['country'],
						'city'=>$row['city']
	                    );
		}

		echo json_encode($data_);
	}

	public function Get_Items($value){
		$data_ = array();
		$data = $this->db->select('SELECT * FROM items WHERE item_name LIKE "%'.$value.'%"');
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
		return $data;
	}
// /END //
}