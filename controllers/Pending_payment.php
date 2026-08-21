
<?php

class Pending_payment extends Controller {

	function __construct()
	{

		parent::__construct();

		Session::init();
		Auth::HandleLogin();
	}
function Payment_Pending_Month_Wise_Reports(){
		$this->view->company_details = $this->model->company_details();
		$this->view->render('Pending_payment/Payment_Pending_Month_Wise_Reports');	
	}

	function payment_pending_data_display_total_month_repo(){
		$data = array();
		//$data['Select_Month'] = $_GET['Select_Month'];
		$data['Tax_Type'] = $_GET['tax_type'];
		$data['For_'] = $_GET['For_'];
		$data['C_ID'] 	= $_GET['C_ID'];
		//$data['Select_Year'] = $_GET['Select_Year'];
		$data['SubVal']=$_GET['subval'];

			if(isset($_GET['from'] ) && isset($_GET['to']))
		{
       $data['from'] = $_GET['from'];
		$data['to'] = $_GET['to'];
		}
		else
		{
			
		$data['from'] = '';
		$data['to'] = '';
		}
		$this->model->payment_pending_data_display_total_month_repo($data);
	}

	}