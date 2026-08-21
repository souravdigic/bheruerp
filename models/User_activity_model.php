<?php

class User_activity_Model extends Model {

	public function __construct() {

		parent::__construct();
		
		Session::init();
	}

	function Activity_Details()
	{
		$res=$this->db->SELECT("select ua.*,concat(ea.first_name,' ',ea.last_name) as emp_name from user_activity ua left outer join employee_add ea on ea.e_a_id=ua.emp_id");
		if(isset($_GET['search']))
		{
          if($_GET['search']!='')
          {
          	$search=$_GET['search'];
           $res=$this->db->SELECT("select ua.*,concat(ea.first_name,' ',ea.last_name) as emp_name from user_activity ua left outer join employee_add ea on ea.e_a_id=ua.emp_id where ea.first_name like '".$search."%' or ea.last_name like '".$search."%' or ua.emp_id = '".$search."'");
          }
		}
	
	//print_r($res);exit;
			$RowCount = count($res);
		if(!isset($_GET['page']))
		{
           $_GET['page']=1;
		}
		$GET_Page_Num = $_GET['page'];

		$PerPage =15;//Pagination_Count_Students_List
		
		$LastPage = ceil($RowCount/$PerPage);
		
		if($GET_Page_Num >= $LastPage) $Page = $LastPage;

		else $Page = $GET_Page_Num;
		

		$Limit = ' LIMIT ' .($Page - 1) * $PerPage .',' .$PerPage;
		$res=$this->db->SELECT("select ua.*,concat(ea.first_name,' ',ea.last_name) as emp_name from user_activity ua left outer join employee_add ea on ea.e_a_id=ua.emp_id  order by ua.id desc".$Limit);
		if(isset($_GET['search']))
		{
          if($_GET['search']!='')
          {
          	$search=$_GET['search'];
           $res=$this->db->SELECT("select ua.*,concat(ea.first_name,' ',ea.last_name) as emp_name from user_activity ua left outer join employee_add ea on ea.e_a_id=ua.emp_id where ea.first_name like '".$search."%' or ea.last_name like '".$search."%' or ua.emp_id = '".$search."' order by ua.id desc ".$Limit);
           
          }
		}

    $result=array();
		foreach($res as $rs)
		{
			if($rs['emp_id']=='-1')
			{
            $rs['emp_name']='Admin1';
            }
            if($rs['emp_id']=='-2')
			{
            $rs['emp_name']='Admin2';
            }
            if($rs['emp_id']=='-3')
			{
            $rs['emp_name']='Admin3';
            }
            if($rs['emp_id']=='0')
			{
            $rs['emp_name']='Admin';
            }
            $dates=explode(" ",$rs['date_time']);
            $rs['date']=$dates[0];
            $rs['time']=$dates[1];
            
            $rs['lastpage']=$LastPage;
			$result[]=$rs;

		}
		echo json_encode($result);
	}

	}