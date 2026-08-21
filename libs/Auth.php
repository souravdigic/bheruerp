<?php

class Auth
{
	
	public static function HandleLogin() {

		@session_start();
		//session_destroy();

		if(!empty($_SESSION['role']) ) {

			# if admin 
			if($_SESSION['role'] == 1) {


			}

			# if teacher 
			if($_SESSION['role'] == 2) {

				if(	one == '' || 
					one == 'Index' ||
					one == 'Items' ||
					one == 'GstPurchase' ||
					one == 'Customer_Add' ||
					one == 'Quotation_Entry' || 
					one == 'Quotation_Print' || one == 'Add_Brands' || one == 'Supplier_Add' || one == 'Send_Enquiry' || one == 'Catlogs' || one == 'Country_State_City' || one == 'Sales' || one == 'GstSales' || one == 'Purchase' || one == 'Customer_Feedback' || one == 'Leads'
				    || one == 'Performa_invoice_Entry' || one=='Dc' || one=='PO' || 1)
                      
				 {

				}
				else {

					header('location:'.URL.'Permissions/Denied');
				}
				
			}
if($_SESSION['role'] == 3) {

				if(one == '' || one == 'Index' || two == 'Items' || one == 'AcPer' || two == 'Items_Details' || two == 'Get_Item_Info' || 1) {

				}
				else {

					header('location:'.URL.'Permissions/Denied');
				}
			}

		}
		else if(isset($_GET['Session'])) { 

			# for download pdf #

		}else {

			session_destroy();
			header('location:'.URL.'Login');
			exit;
		}





	}


	
}