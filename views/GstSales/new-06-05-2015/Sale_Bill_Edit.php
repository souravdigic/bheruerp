<style type="text/css">
  br{
    clear: both;
  }
</style>
<script type="text/javascript" src="<?php    echo URL;?>views/Sales/js/entry_edit.js"></script>
<div id="Dashbord_Msg">
  <?php   
    echo '<h3><i class="fa fa-info-circle"></i>Manage  '.one.' </h3>';
  ?>
</div>
<?php    $Error = Session::get('Error'); if(!empty($Error)){ echo '<div class="Error" style="display:block;">';echo $Error;echo '</div>';unset($_SESSION['Error']);} ?>
<?php    $Success = Session::get('Success'); if(!empty($Success)) { echo '<div class="Success" style="display:block;">'; echo $Success; unset($_SESSION['Success']); echo '</div>'; } ?>
<div id="data_Insert">
  <div id="links_tabs">
    <a href="<?php    echo URL;?>Sales"><i class="fa fa-align-justify"></i>Invoice Bill Details</a>
    <a href="<?php    echo URL;?>Sales/Sale_Bill"><i class="fa fa-plus"></i>Invoice Bill Add</a>
    <a class="prese"><i class="fa fa-wrench"></i>Sales Bill Edit</a>
  </div>
  <?php   
    
    if(Session::get('Email') == 'admin@bheru.in'){
      ?>
        <div id="data_div">

  <div id="data_border" style="width:50%;float:left;border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
    <br/>
      <label for="Name_Mobile">Company Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile">
    <div class="ui-widget" id="data_display">
    </div>
    <br/><br/>
  </div>
  
  <div id="data_border" style="margin-left:2%;width:40%;float:left;border-top: 1px solid #CDCDCD;padding:1.5%;border-bottom: 1px solid #CDCDCD;">
    <form action="#" method="POST">
      <label for="Qt_Number" style="width:100px;margin-right:2%;">Qt Number <font color="red">*</font> </label><input type="text" id="Qt_Number" name="Qt_Number" style="width:100px;margin-right:2%;"> <input type="submit" style="width:80px;color:#fff;" class="btn btn-blue btn-block">
    </form>
  </div>
  <br/>
  <?php   foreach ($this->Invoice_Select['customer_details_data'] as $customer_details_data_values) {?>
  <form action="<?php    echo URL;?>Sales/Invoice_Update" method="POST" enctype="multipart/form-data">
    
    <h3>Customer Details</h3>
    <div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
        
        <div style="float:left;width:50%;">
          <label>Company Name </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name" value="<?php    echo $customer_details_data_values['company_name'];?>"><br/>
          <label>Customer Name <font color="red">*</font> </label><input type="text" name="Customer_Name" id="Customer_Name" placeholder="Customer Name" value="<?php    echo $customer_details_data_values['customer_name'];?>"><br/>
          <label>TIN Number </label><input type="text" name="TIN_Number" id="TIN_Number" placeholder="TIN Number" value="<?php    echo $customer_details_data_values['tin_number'];?>"><br/>
          <label>CST Number </label><input type="text" name="CST_Number" id="CST_Number" placeholder="CST Number" value="<?php    echo $customer_details_data_values['cst_number'];?>"><br/>
          <input type="hidden" style="margin-left:-3px;width:97px;" name="c_d_id" id="c_d_id" value="<?php    echo $customer_details_data_values['c_d_id'];?>"/>
        </div>
        
        <div style="float:left;width:50%;">
        
          <label>Department Name </label><input type="text" name="Department_Name" id="Department_Name" placeholder="Department Name" value="<?php    echo $customer_details_data_values['department_name'];?>"><br/>
          <label>Ref. No. </label><input type="text" name="Ref_No" id="Ref_No" placeholder="Ref. No." value="<?php    echo $customer_details_data_values['company_name'];?>"><br/>
          <label>Address <font color="red">*</font> </label><textarea name="Address" id="Address" placeholder="Address"><?php    echo $customer_details_data_values['ref_no'];?></textarea><br/>
          
        </div>

        <div style="float:left;width:50%;">
          <label>Company Code <font color="red">*</font> </label>
          <input type="text" name="Company_Code" placeholder="Company Code" id="Company_Code" value="<?php    echo $customer_details_data_values['customer_code'];?>"><br/>
          <label>ECC Number </label><input type="text" name="ECC_Number" id="ECC_Number" placeholder="ECC Number" value="<?php    echo $customer_details_data_values['ecc_number'];?>"><br/>
          <label>Area / Location <font color="red">*</font> </label><input type="text" name="Area_Location" id="Area_Location" placeholder="Area / Location" value="<?php    echo $customer_details_data_values['area_location'];?>"><br/>
          
          <label>Country <font color="red">*</font> </label><span id="Country_Span"><select id="Country" name="Country"><?php    echo '<option value="'.$customer_details_data_values['state'].'">'.$this->Invoice_Select['Cuntry_Data'].'</option>';?></select></span><br/>
          <label>State <font color="red">*</font> </label><span id="State_Span"><select id="State" name="State"><?php    echo '<option value="'.$customer_details_data_values['state'].'">'.$customer_details_data_values['state'].'</option>';?></select></span><br/>
          <label>City <font color="red">*</font> </label><span id="City_Span"><select id="City" name="City"><?php    echo '<option value="'.$customer_details_data_values['city'].'">'.$customer_details_data_values['city'].'</option>';?></select></span><br/>
          <label>Bill Date <font color="red">*</font> </label><input type="text" value="<?php   echo date('d-m-Y');?>" style="width:30%;" name="Bill_Date" id="Bill_Date" placeholder="Date.."><br/>
        </div>

        <div style="float:left;width:50%;">
          <label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number" value="<?php    echo $customer_details_data_values['mobile_number'];?>"><br/>
          <label>Landline Number </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number" value="<?php    echo $customer_details_data_values['landline_number'];?>"><br/>
          <label>Pin Code <font color="red">*</font> </label><input type="text" name="Pin_Code" id="Pin_Code" placeholder="Pin Code" value="<?php    echo $customer_details_data_values['pin_code'];?>"><br/>
          <label>Landmark </label><input type="text" name="Landmark" id="Landmark" placeholder="Landmark" value="<?php    echo $customer_details_data_values['landmark'];?>"><br/>
          <label>Fax </label><input type="text" name="Fax" id="Fax" placeholder="Fax" value="<?php    echo $customer_details_data_values['fax'];?>"><br/>
          <label>Email <font color="red">*</font> </label><input type="email" name="Email" id="Email" placeholder="Email" value="<?php    echo $customer_details_data_values['email'];?>"><br/>
          <?php   }?>
          <label>Bill Number <font color="red">*</font> </label>
          <?php   foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $key => $save_invoice_bill_business_terms_value) {
            echo '<input type="number" name="Bill_Number" value="'.$save_invoice_bill_business_terms_value['invoice_number'].'" id="Bill_Number" readonly>';
            echo '<input type="hidden" value="'.$save_invoice_bill_business_terms_value['rand_code'].'" id="rad_code" name="rad_code">';
          }?>
          <br/>
        </div>

    </div>
    <br />
  
    
     

  
    <br style="clear: both;"/>
    <h3>Item Add</h3>
    <div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
      
      <div id="data_save_ajax" style="display:block;">
      <span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
            <span class="main" style="width:240px;float:left;"><b>Item Name</b></span>
            <span class="main" style="width:200px;float:left;"><b>Description</b></span>
            <span class="main" style="width:45px;float:left;"><b>Qty</b></span>
            <span class="main" style="width:80px;float:left;"><b>Unit Price</b></span>
            <span class="main" style="width:40px;float:left;"><b>Dis%</b></span>

            <span class="main" style="width:80px;float:left;"><b>Dis Price%</b></span>
            
            <span class="main" style="width:80px;float:left;"><b>With Dis%</b></span>
            <span class="main" style="width:100px;float:left;"><b>Total Price</b></span>

            <span class="main" style="width:55px;float:left;"><b>Delete</b></span>
      <div id="sub_">
      <?php   
      $count = 1;
      foreach ($this->Invoice_Select['add_items_manage_data'] as $key => $a_i_m_value) {
        
        echo '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'.$a_i_m_value['item_id'].'">';
        echo '<span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;">'.$count++.'</span>';
        echo '<span style="float:left;display:block;width:240px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$a_i_m_value['item_name'].'" id="item_name_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span style="float:left;display:block;width:200px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$a_i_m_value['description'].'" id="description_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span id="qty_input" style="float:left;display:block;width:45px;padding:0px;"><input type="text" style="width:45px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['qty'].'" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'" id="qty_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span id="rate_input" style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['rate'].'" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'" id="rate_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span class="dis_edit" style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['dis'].'" id="dis_edit" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';
        echo '<span style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['dis_price'].'" id="dis_price_edit_'.$a_i_m_value['a_i_m_id'].'" readonly></span>';
        echo '<span style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['with_dis'].'" id="with_dis_edit_'.$a_i_m_value['a_i_m_id'].'" readonly></span>';
        echo '<span style="float:left;display:block;width:100px;padding:0px;" class="total_"><input type="text" style="width:100px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['total'].'" id="total_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span style="float:left;display:block;width:75px;">';
        echo '<a id="Save_Items" alt="Save" style="display:inline-block;" title="Save" rel="'.$a_i_m_value['a_i_m_id'].'---'.$a_i_m_value['item_id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red '.$a_i_m_value['item_id'].'" style="margin-top:0px;margin-bottom:1.5px;">';
        echo '<i class="fa fa-save"></i>';
        echo '</a>';
        echo '<a id="Delete_Item" alt="Delete" title="Delete" rel="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;">';
        echo '<i class="fa fa-trash-o delete"></i>';
        echo '</a>';
        echo '</span>';
        echo '<input type="hidden" value="'.$a_i_m_value['item_id'].'" id="add_item_id">';
        echo '<input type="hidden" value="'.$a_i_m_value['item_name'].'" id="item_name_v_'.$a_i_m_value['item_id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['description'].'" id="description_v_'.$a_i_m_value['item_id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['qty'].'" id="qty_v_'.$a_i_m_value['item_id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['rate'].'" id="rate_v_'.$a_i_m_value['item_id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['total'].'" id="total_v_'.$a_i_m_value['item_id'].'">';
        echo '</div><br/>';
      }?>
      </div>
      <div id="sub"></div>

      </div>
      <br style="clear: both;"/>

      <div class="q_yab">
        
        <span style="float:left;margin-left:10px;"><b>Item Name</b><br/><input type="text" id="part_number" style="width:200px;"></span>
        <span style="float:left;margin-left:10px;"><b>Description</b><br/><textarea id="Description" style="width:200px;"></textarea></span>
        <span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
        <span style="float:left;margin-left:10px;"><b>Unit Price</b><br/><input type="text" id="Unit_Price" style="width:70px;"></span>
        <span style="float:left;margin-left:10px;"><b>Dis%</b><br/><input type="text" id="dis" value="0" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:10px;"><b>Dis Price%</b><br/><input type="text" value="0" id="Dis_Price" readonly style="width:80px;"></span>
        <span style="float:left;margin-left:10px;"><b>With Dis%</b><br/><input type="text" value="0" id="With_Price" readonly style="width:80px;"></span>
        <span style="float:left;margin-left:10px;"><b>Total Price</b><br/><input type="text" value="0" id="Total_Price" readonly style="width:110px;"></span>
        <span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style" id="add">Add</a></span>
      </div>
      <div style="float:left;">
        <font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
      </div>
      <br style="clear: both;"/>
      <input type="text" name="nett_amount" id="nett_amount" readonly style="width:170px;float:right;margin-right:50px;"><label style="float:right;width:100px;">Nett Amount <font color="red">*</font> </label>
       
    </div>

    <br style="clear: both;"/>
    <h3>Business Terms</h3>
    <?php   foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $save_invoice_bill_business_terms_value2) {?>
    <input type="hidden" id="id_" name="id_" value="<?php   echo $save_invoice_bill_business_terms_value2['s_i_b_b_t_id'];?>">
     <div style="float:left;width:50%;">
          <label>VAT <font color="red">*</font> </label><input onkeypress="return isNumberKey(event)" type="text" name="Sales_Tax" id="Sales_Tax" value="<?php    echo $save_invoice_bill_business_terms_value2['sales_tax'];?>" autocomplete="off" required><br/>
          <label>CST <font color="red">*</font> </label><input type="text" name="CST" id="CST" value="<?php    echo $save_invoice_bill_business_terms_value2['cst'];?>"><br/>        
          <label>P&F <font color="red">*</font> </label><input type="text" name="P_and_F" id="P_and_F" value="<?php    echo $save_invoice_bill_business_terms_value2['p_f'];?>"><br/>
          <label>Insurance <font color="red">*</font> </label><input type="text" name="Insurance" id="Insurance" value="<?php    echo $save_invoice_bill_business_terms_value2['insurance'];?>"><br/>
          <?php   
            if(!empty($save_invoice_bill_business_terms_value2['l_r_no_date'])){
              $l_r_no_date = $save_invoice_bill_business_terms_value2['l_r_no_date'];
            }else{
              $l_r_no_date = date('d-m-Y');
            }
          ?>
          <label>L/R No <font color="red">*</font> </label><input type="text" name="L_R_No" id="L_R_No" value="<?php    echo $save_invoice_bill_business_terms_value2['lr_no'];?>" style="width:150px;"><input type="text" style="width:90px;" value="<?php   echo $l_r_no_date;?>" name="L_R_No_Date"><br/>

        
          <label>N.B. <font color="red">*</font> </label><textarea name="N_B" id="N_B" placeholder="Enter some text here" required><?php   echo $save_invoice_bill_business_terms_value2['n_b'];?></textarea><br/>
        </div>
        
        <div style="float:left;width:50%;">
          <label>ED <font color="red">*</font> </label><input type="text" name="ED" id="ED" value="<?php    echo $save_invoice_bill_business_terms_value2['ed'];?>"><br/>
          <label>Freight <font color="red">*</font> </label><input type="text" name="Freight" value="<?php    echo $save_invoice_bill_business_terms_value2['freight'];?>" id="Freight" placeholder="Freight.."><br/>
          <?php   
          
            if(!empty($save_invoice_bill_business_terms_value2['order_no_date'])){
              $order_no_date = $save_invoice_bill_business_terms_value2['order_no_date'];
            }else{
              $order_no_date = date('d-m-Y');
            }
          ?>
          <label>Order No <font color="red">*</font> </label><input type="text" name="Order_No" id="Order_No" value="<?php    echo $save_invoice_bill_business_terms_value2['order_no'];?>" style="width:150px;"><input type="text" style="width:90px;" value="<?php   echo $order_no_date;?>" name="Order_No_Date"><br/>
          
        <?php   }?>
          <label>For <font color="red">*</font> </label>
          <select name="For" required>
          
          <?php   
            foreach ($this->Invoice_Select['Company_Details_Data'] as $value_c_d) {
                foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $save_invoice_bill_business_terms_value4) {
                  if($save_invoice_bill_business_terms_value4['for'] == $value_c_d['c_d_id']){
                    echo '<option value="'.$value_c_d['c_d_id'].'" selected>'.$value_c_d['company_name'].'</option>';
                  }else{
                    echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
                  }
                }
            }
          ?>
          </select><br/>
           <?php   foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $save_invoice_bill_business_terms_value3) {?>
            <label>Despatch to <font color="red">*</font> </label><input type="text" name="despatch_to" id="despatch_to" value="<?php    echo $save_invoice_bill_business_terms_value2['despatch_to'];?>"><br/>
           
            <?php   
            if(!empty($save_invoice_bill_business_terms_value2['delivery_challan_no_date'])){
              $delivery_challan_no_date = $save_invoice_bill_business_terms_value2['delivery_challan_no_date'];
            }else{
              $delivery_challan_no_date = date('d-m-Y');
            }

            ?>
            <label>Delivery Challan No <font color="red">*</font> </label><input type="text" name="Delivery_Challan_No" id="Delivery_Challan_No" value="<?php    echo $save_invoice_bill_business_terms_value2['delivery_challan_no'];?>" style="width:150px;"><input type="text" style="width:90px;" value="<?php    echo $delivery_challan_no_date;?>" name="Delivery_Challan_No_Date"><br/>
          <?php   }?>
 <label>Payment <font color="red">*</font> </label>
           <?php   
            $int = '';
            if($save_invoice_bill_business_terms_value2['payment_type'] == ''){
              ?>
                <?php   $int = '<input type="text" value="'.$save_invoice_bill_business_terms_value2['payment'].'"> <b style="color:red;font-weight:bold;">Old Bill</b>';?> 
              <?php   
            }
              echo $int;
              ?>
              <label></label><select name="payment" id="Payment">
                <option value="" disabled selected>Select</option>
            <?php   
              $val_array = array('credit','cash','cheque');
              foreach ($val_array as $val_array_value) {
                echo $val_array_value;
                if($val_array_value == $save_invoice_bill_business_terms_value2['payment_type']){
                  echo '<option selected value="'.$val_array_value.'">'.$val_array_value.'</option>';
                }else{
                  echo '<option value="'.$val_array_value.'">'.$val_array_value.'</option>';
                }
              }
            ?>
              </select>
              <br/>
              <div id="Payment_Values">
                <?php   
                  if($save_invoice_bill_business_terms_value2['payment_type'] == 'credit'){
                    echo '<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" value="'.$save_invoice_bill_business_terms_value2['credit_date'].'" name="date_credit" id="date_credit" required>';
                    echo '<br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="'.$save_invoice_bill_business_terms_value2['credit_advance_amount'].'" required>';
                  }else if($save_invoice_bill_business_terms_value2['payment_type'] == 'cash'){

                  }else if($save_invoice_bill_business_terms_value2['payment_type'] == 'cheque'){
                                       echo '<label>Cheque Info <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_info'].'" name="cheque_info_credit" id="cheque_info_credit" required>';
echo '<br/><label>Amount <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_amount'].'" name="cheque_amount" id="cheque_amount" onkeypress="return isNumberKey(event)" required>';
                  }
                ?>
              </div> 
              <?php   
         
           ?>
        </div><br style="clear: both;"/>

        <label></label><input type="submit" value="Update Bill" style="width:15%;" id="Save_Sale_Bill" class="btn btn-blue btn-block">
    </div>
    </form>

  </div>
      <?php   
    }else{
    if($this->Invoice_Select['save_invoice_bill_business_terms_data'][0]['on_or_off'] == 'off'){
      echo '<div id="data_div"><h2 style="color:red;">Ask For Permission To Edit This..</h2></div>';
    }else{
      ?>


  <div id="data_div">

  <div id="data_border" style="width:50%;float:left;border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
    <br/>
      <label for="Name_Mobile">Company Name <font color="red">*</font> </label><input type="text" id="Name_Mobile" name="Name_Mobile">
    <div class="ui-widget" id="data_display">
    </div>
    <br/><br/>
  </div>
  
  <div id="data_border" style="margin-left:2%;width:40%;float:left;border-top: 1px solid #CDCDCD;padding:1.5%;border-bottom: 1px solid #CDCDCD;">
    <form action="#" method="POST">
      <label for="Qt_Number" style="width:100px;margin-right:2%;">Qt Number <font color="red">*</font> </label><input type="text" id="Qt_Number" name="Qt_Number" style="width:100px;margin-right:2%;"> <input type="submit" style="width:80px;color:#fff;" class="btn btn-blue btn-block">
    </form>
  </div>
  <br/>
  <?php   foreach ($this->Invoice_Select['customer_details_data'] as $customer_details_data_values) {?>
  <form action="<?php    echo URL;?>Sales/Invoice_Update" method="POST" enctype="multipart/form-data">
    
    <h3>Customer Details</h3>
    <div id="data_border" style="border: 0px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
        
        <div style="float:left;width:50%;">
          <label>Company Name </label><input type="text" name="Company_Name" id="Company_Name" placeholder="Company Name" value="<?php    echo $customer_details_data_values['company_name'];?>"><br/>
          <label>Customer Name <font color="red">*</font> </label><input type="text" name="Customer_Name" id="Customer_Name" placeholder="Customer Name" value="<?php    echo $customer_details_data_values['customer_name'];?>"><br/>
          <label>TIN Number </label><input type="text" name="TIN_Number" id="TIN_Number" placeholder="TIN Number" value="<?php    echo $customer_details_data_values['tin_number'];?>"><br/>
          <label>CST Number </label><input type="text" name="CST_Number" id="CST_Number" placeholder="CST Number" value="<?php    echo $customer_details_data_values['cst_number'];?>"><br/>
          <input type="hidden" style="margin-left:-3px;width:97px;" name="c_d_id" id="c_d_id" value="<?php    echo $customer_details_data_values['c_d_id'];?>"/>
        </div>
        
        <div style="float:left;width:50%;">
        
          <label>Department Name </label><input type="text" name="Department_Name" id="Department_Name" placeholder="Department Name" value="<?php    echo $customer_details_data_values['department_name'];?>"><br/>
          <label>Ref. No. </label><input type="text" name="Ref_No" id="Ref_No" placeholder="Ref. No." value="<?php    echo $customer_details_data_values['company_name'];?>"><br/>
          <label>Address <font color="red">*</font> </label><textarea name="Address" id="Address" placeholder="Address"><?php    echo $customer_details_data_values['ref_no'];?></textarea><br/>
          
        </div>

        <div style="float:left;width:50%;">
          <label>Company Code <font color="red">*</font> </label>
          <input type="text" name="Company_Code" placeholder="Company Code" id="Company_Code" value="<?php    echo $customer_details_data_values['customer_code'];?>"><br/>
          <label>ECC Number </label><input type="text" name="ECC_Number" id="ECC_Number" placeholder="ECC Number" value="<?php    echo $customer_details_data_values['ecc_number'];?>"><br/>
          <label>Area / Location <font color="red">*</font> </label><input type="text" name="Area_Location" id="Area_Location" placeholder="Area / Location" value="<?php    echo $customer_details_data_values['area_location'];?>"><br/>
          
          <label>Country <font color="red">*</font> </label><span id="Country_Span"><select id="Country" name="Country"><?php    echo '<option value="'.$customer_details_data_values['state'].'">'.$this->Invoice_Select['Cuntry_Data'].'</option>';?></select></span><br/>
          <label>State <font color="red">*</font> </label><span id="State_Span"><select id="State" name="State"><?php    echo '<option value="'.$customer_details_data_values['state'].'">'.$customer_details_data_values['state'].'</option>';?></select></span><br/>
          <label>City <font color="red">*</font> </label><span id="City_Span"><select id="City" name="City"><?php    echo '<option value="'.$customer_details_data_values['city'].'">'.$customer_details_data_values['city'].'</option>';?></select></span><br/>
          <label>Bill Date <font color="red">*</font> </label><input type="text" value="<?php   echo date('d-m-Y');?>" style="width:30%;" name="Bill_Date" id="Bill_Date" placeholder="Date.."><br/>
        </div>

        <div style="float:left;width:50%;">
          <label>Mobile Number <font color="red">*</font> </label><input type="text" name="Mobile_Number" id="Mobile_Number" placeholder="Mobile Number" value="<?php    echo $customer_details_data_values['mobile_number'];?>"><br/>
          <label>Landline Number </label><input type="text" name="Landline_Number" id="Landline_Number" placeholder="Landline Number" value="<?php    echo $customer_details_data_values['landline_number'];?>"><br/>
          <label>Pin Code <font color="red">*</font> </label><input type="text" name="Pin_Code" id="Pin_Code" placeholder="Pin Code" value="<?php    echo $customer_details_data_values['pin_code'];?>"><br/>
          <label>Landmark </label><input type="text" name="Landmark" id="Landmark" placeholder="Landmark" value="<?php    echo $customer_details_data_values['landmark'];?>"><br/>
          <label>Fax </label><input type="text" name="Fax" id="Fax" placeholder="Fax" value="<?php    echo $customer_details_data_values['fax'];?>"><br/>
          <label>Email <font color="red">*</font> </label><input type="email" name="Email" id="Email" placeholder="Email" value="<?php    echo $customer_details_data_values['email'];?>"><br/>
          <?php   }?>
          <label>Bill Number <font color="red">*</font> </label>
          <?php   foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $key => $save_invoice_bill_business_terms_value) {
            echo '<input type="number" name="Bill_Number" value="'.$save_invoice_bill_business_terms_value['invoice_number'].'" id="Bill_Number" readonly>';
            echo '<input type="hidden" value="'.$save_invoice_bill_business_terms_value['rand_code'].'" id="rad_code" name="rad_code">';
          }?>
          <br/>
        </div>

    </div>
    <br />
  
    
     

  
    <br style="clear: both;"/>
    <h3>Item Add</h3>
    <div id="data_border" style="border: 0px solid #CDCDCD;padding:0;">
      
      <div id="data_save_ajax" style="display:block;">
      <span class="main" style="margin-left:7px;width:40px;border:1px solid #eee;float:left;"><b>S.No.</b></span>
            <span class="main" style="width:240px;float:left;"><b>Item Name</b></span>
            <span class="main" style="width:200px;float:left;"><b>Description</b></span>
            <span class="main" style="width:45px;float:left;"><b>Qty</b></span>
            <span class="main" style="width:80px;float:left;"><b>Unit Price</b></span>
            <span class="main" style="width:40px;float:left;"><b>Dis%</b></span>

            <span class="main" style="width:80px;float:left;"><b>Dis Price%</b></span>
            
            <span class="main" style="width:80px;float:left;"><b>With Dis%</b></span>
            <span class="main" style="width:100px;float:left;"><b>Total Price</b></span>

            <span class="main" style="width:55px;float:left;"><b>Delete</b></span>
      <div id="sub_">
      <?php   
      $count = 1;
      foreach ($this->Invoice_Select['add_items_manage_data'] as $key => $a_i_m_value) {
        
        echo '<div class="data_align_span" style="width:100%;display:inline-block;" id="data_align_span_'.$a_i_m_value['item_id'].'">';
        echo '<span style="float:left;display:block;width:30px;border-left:1px solid #eee;margin-left:7px;">'.$count++.'</span>';
        echo '<span style="float:left;display:block;width:240px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$a_i_m_value['item_name'].'" id="item_name_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span style="float:left;display:block;width:200px;padding:0px;"><input type="text" style="margin-top:5px;margin-bottom:6px;padding:3px;width:290px;float:left;" value="'.$a_i_m_value['description'].'" id="description_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span id="qty_input" style="float:left;display:block;width:45px;padding:0px;"><input type="text" style="width:45px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['qty'].'" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'" id="qty_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span id="rate_input" style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['rate'].'" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'" id="rate_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span class="dis_edit" style="float:left;display:block;width:40px;padding:0px;"><input type="text" style="width:40px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['dis'].'" id="dis_edit" class="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['a_i_m_id'].'"></span>';
        echo '<span style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['dis_price'].'" id="dis_price_edit_'.$a_i_m_value['a_i_m_id'].'" readonly></span>';
        echo '<span style="float:left;display:block;width:80px;padding:0px;"><input type="text" style="width:80px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['with_dis'].'" id="with_dis_edit_'.$a_i_m_value['a_i_m_id'].'" readonly></span>';
        echo '<span style="float:left;display:block;width:100px;padding:0px;" class="total_"><input type="text" style="width:100px;margin-top:5px;margin-bottom:6px;padding:3px;float:left;" value="'.$a_i_m_value['total'].'" id="total_'.$a_i_m_value['item_id'].'"></span>';
        echo '<span style="float:left;display:block;width:75px;">';
        echo '<a id="Save_Items" alt="Save" style="display:inline-block;" title="Save" rel="'.$a_i_m_value['a_i_m_id'].'---'.$a_i_m_value['item_id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red '.$a_i_m_value['item_id'].'" style="margin-top:0px;margin-bottom:1.5px;">';
        echo '<i class="fa fa-save"></i>';
        echo '</a>';
        echo '<a id="Delete_Item" alt="Delete" title="Delete" rel="'.$a_i_m_value['item_id'].'---'.$a_i_m_value['rad_code'].'" class="btn btn-red" style="margin-top:0px;margin-bottom:1.5px;">';
        echo '<i class="fa fa-trash-o delete"></i>';
        echo '</a>';
        echo '</span>';
        echo '<input type="hidden" value="'.$a_i_m_value['item_id'].'" id="add_item_id">';
        echo '<input type="hidden" value="'.$a_i_m_value['item_name'].'" id="item_name_v_'.$a_i_m_value['item_id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['description'].'" id="description_v_'.$a_i_m_value['item_id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['qty'].'" id="qty_v_'.$a_i_m_value['item_id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['rate'].'" id="rate_v_'.$a_i_m_value['item_id'].'">';
        echo '<input type="hidden" value="'.$a_i_m_value['total'].'" id="total_v_'.$a_i_m_value['item_id'].'">';
        echo '</div><br/>';
      }?>
      </div>
      <div id="sub"></div>

      </div>
      <br style="clear: both;"/>

      <div class="q_yab">
        
        <span style="float:left;margin-left:10px;"><b>Item Name</b><br/><input type="text" id="part_number" style="width:200px;"></span>
        <span style="float:left;margin-left:10px;"><b>Description</b><br/><textarea id="Description" style="width:200px;"></textarea></span>
        <span style="float:left;margin-left:10px;"><b>Qty</b><br/><input type="text" id="Qty" style="width:50px;"></span>
        <span style="float:left;margin-left:10px;"><b>Unit Price</b><br/><input type="text" id="Unit_Price" style="width:70px;"></span>
        <span style="float:left;margin-left:10px;"><b>Dis%</b><br/><input type="text" id="dis" value="0" placeholder="%" style="width:40px;"></span>
        <span style="float:left;margin-left:10px;"><b>Dis Price%</b><br/><input type="text" value="0" id="Dis_Price" readonly style="width:80px;"></span>
        <span style="float:left;margin-left:10px;"><b>With Dis%</b><br/><input type="text" value="0" id="With_Price" readonly style="width:80px;"></span>
        <span style="float:left;margin-left:10px;"><b>Total Price</b><br/><input type="text" value="0" id="Total_Price" readonly style="width:110px;"></span>
        <span style="float:left;margin-left:10px;"><a class="btn btn-blue add_style" id="add">Add</a></span>
      </div>
      <div style="float:left;">
        <font color="red"><b>Note : You Can Put [%$*-+/'\",.:;!@#^&()-=_] This Special Characters Only</b></font>
      </div>
      <br style="clear: both;"/>
      <input type="text" name="nett_amount" id="nett_amount" readonly style="width:170px;float:right;margin-right:50px;"><label style="float:right;width:100px;">Nett Amount <font color="red">*</font> </label>
       
    </div>

    <br style="clear: both;"/>
    <h3>Business Terms</h3>
    <?php   foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $save_invoice_bill_business_terms_value2) {?>
    <input type="hidden" id="id_" name="id_" value="<?php   echo $save_invoice_bill_business_terms_value2['s_i_b_b_t_id'];?>">
    <div id="data_border" style="border-top: 1px solid #CDCDCD;padding:0.1%;border-bottom: 1px solid #CDCDCD;">
      <br/>
        <div style="float:left;width:50%;">
          <label>VAT <font color="red">*</font> </label><input onkeypress="return isNumberKey(event)" type="text" name="Sales_Tax" id="Sales_Tax" value="<?php    echo $save_invoice_bill_business_terms_value2['sales_tax'];?>" autocomplete="off" required><br/>
          <label>CST <font color="red">*</font> </label><input type="text" name="CST" id="CST" value="<?php    echo $save_invoice_bill_business_terms_value2['cst'];?>"><br/>        
          <label>P&F <font color="red">*</font> </label><input type="text" name="P_and_F" id="P_and_F" value="<?php    echo $save_invoice_bill_business_terms_value2['p_f'];?>"><br/>
          <label>Insurance <font color="red">*</font> </label><input type="text" name="Insurance" id="Insurance" value="0" value="<?php    echo $save_invoice_bill_business_terms_value2['insurance'];?>"><br/>
          <?php   
            if(!empty($save_invoice_bill_business_terms_value2['l_r_no_date'])){
              $l_r_no_date = $save_invoice_bill_business_terms_value2['l_r_no_date'];
            }else{
              $l_r_no_date = date('d-m-Y');
            }
          ?>
          <label>L/R No <font color="red">*</font> </label><input type="text" name="L_R_No" id="L_R_No" value="<?php    echo $save_invoice_bill_business_terms_value2['lr_no'];?>" style="width:150px;"><input type="text" style="width:90px;" value="<?php   echo $l_r_no_date;?>" name="L_R_No_Date"><br/>
        
          <label>N.B. <font color="red">*</font> </label><textarea name="N_B" id="N_B" placeholder="Enter some text here" required><?php   echo $save_invoice_bill_business_terms_value2['n_b'];?></textarea><br/>
        </div>
        
        <div style="float:left;width:50%;">
          <label>ED <font color="red">*</font> </label><input type="text" name="ED" id="ED" value="<?php    echo $save_invoice_bill_business_terms_value2['ed'];?>"><br/>
          <label>Freight <font color="red">*</font> </label><input type="text" name="Freight" value="<?php    echo $save_invoice_bill_business_terms_value2['freight'];?>" id="Freight" placeholder="Freight.."><br/>
          <?php   
          
            if(!empty($save_invoice_bill_business_terms_value2['order_no_date'])){
              $order_no_date = $save_invoice_bill_business_terms_value2['order_no_date'];
            }else{
              $order_no_date = date('d-m-Y');
            }
          ?>
          <label>Order No <font color="red">*</font> </label><input type="text" name="Order_No" id="Order_No" value="<?php    echo $save_invoice_bill_business_terms_value2['order_no'];?>" style="width:150px;"><input type="text" style="width:90px;" value="<?php   echo $order_no_date;?>" name="Order_No_Date"><br/>
          
        <?php   }?>
          <label>For <font color="red">*</font> </label>
          <select name="For" required>
          
          <?php   
            foreach ($this->Invoice_Select['Company_Details_Data'] as $value_c_d) {
                foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $save_invoice_bill_business_terms_value4) {
                  if($save_invoice_bill_business_terms_value4['for'] == $value_c_d['c_d_id']){
                    echo '<option value="'.$value_c_d['c_d_id'].'" selected>'.$value_c_d['company_name'].'</option>';
                  }else{
                    echo '<option value="'.$value_c_d['c_d_id'].'">'.$value_c_d['company_name'].'</option>';
                  }
                }
            }
          ?>
          </select><br/>
           <?php   foreach ($this->Invoice_Select['save_invoice_bill_business_terms_data'] as $save_invoice_bill_business_terms_value3) {?>
            <label>Despatch to <font color="red">*</font> </label><input type="text" name="despatch_to" id="despatch_to" value="<?php    echo $save_invoice_bill_business_terms_value2['despatch_to'];?>"><br/>
            
            <?php   
            if(!empty($save_invoice_bill_business_terms_value2['delivery_challan_no_date'])){
              $delivery_challan_no_date = $save_invoice_bill_business_terms_value2['delivery_challan_no_date'];
            }else{
              $delivery_challan_no_date = date('d-m-Y');
            }

            ?>
            <label>Delivery Challan No <font color="red">*</font> </label><input type="text" name="Delivery_Challan_No" id="Delivery_Challan_No" value="<?php    echo $save_invoice_bill_business_terms_value2['delivery_challan_no'];?>" style="width:150px;"><input type="text" style="width:90px;" value="<?php    echo $delivery_challan_no_date;?>" name="Delivery_Challan_No_Date"><br/>
          <?php   }?>
 <label>Payment <font color="red">*</font> </label>
           <?php   
            $int = '';
            if($save_invoice_bill_business_terms_value2['payment_type'] == ''){
              ?>
                <?php   $int = '<input type="text" value="'.$save_invoice_bill_business_terms_value2['payment'].'"> <b style="color:red;font-weight:bold;">Old Bill</b>';?> 
              <?php   
            }
              echo $int;
              ?>
              <label></label><select name="payment" id="Payment">
                <option value="" disabled selected>Select</option>
            <?php   
              $val_array = array('credit','cash','cheque');
              foreach ($val_array as $val_array_value) {
                echo $val_array_value;
                if($val_array_value == $save_invoice_bill_business_terms_value2['payment_type']){
                  echo '<option selected value="'.$val_array_value.'">'.$val_array_value.'</option>';
                }else{
                  echo '<option value="'.$val_array_value.'">'.$val_array_value.'</option>';
                }
              }
            ?>
              </select>
              <br/>
              <div id="Payment_Values">
                <?php   
                  if($save_invoice_bill_business_terms_value2['payment_type'] == 'credit'){
                    echo '<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" value="'.$save_invoice_bill_business_terms_value2['credit_date'].'" name="date_credit" id="date_credit" required>';
                    echo '<br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="'.$save_invoice_bill_business_terms_value2['credit_advance_amount'].'" required>';
                  }else if($save_invoice_bill_business_terms_value2['payment_type'] == 'cash'){

                  }else if($save_invoice_bill_business_terms_value2['payment_type'] == 'cheque'){
                    echo '<label>Cheque Info <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_info'].'" name="cheque_info_credit" id="cheque_info_credit" required>';
                    echo '<br/><label>Amount <font color="red">*</font> </label><input type="text" value="'.$save_invoice_bill_business_terms_value2['cheque_amount'].'" name="cheque_amount" id="cheque_amount" onkeypress="return isNumberKey(event)" required>';
                  }
                ?>
              </div> 
              <?php   
            
           ?>
        </div><br style="clear: both;"/>

        <label></label><input type="submit" value="Update Bill" style="width:15%;" id="Save_Sale_Bill" class="btn btn-blue btn-block"><br/><br/><br/>
    </div>
    </form>

  </div>
  <?php   
    }

    }
  ?>
</div>

<SCRIPT language=Javascript>
       <!--
       function isNumberKey(evt)
       {
          var charCode = (evt.which) ? evt.which : evt.keyCode;
          if (charCode != 46 && charCode > 31 
            && (charCode < 48 || charCode > 57))
             return false;

          return true;
       }
 $(function(){
        $(document).on('change','#Payment',function(){
          var Payment_Cat = $(this).val();
          if(Payment_Cat == 'credit'){
            $('#Payment_Values').html('<label>Credit Date <font color="red">*</font> </label><input type="text" style="width:100px;" name="date_credit" id="date_credit" required><br/><label>Advance <font color="red">*</font> </label><input type="text" name="Credit_Advance_Amount" id="Credit_Advance_Amount" onkeypress="return isNumberKey(event)" value="0" required>');
            $( "#date_credit" ).datepicker({ dateFormat: 'yy-mm-dd'}).datepicker("setDate", new Date());

          }else if(Payment_Cat == 'cash'){
            $('#Payment_Values').html('');
          }else if(Payment_Cat == 'cheque'){
                    $('#Payment_Values').html('<label>Cheque Info <font color="red">*</font> </label><input type="text" name="cheque_info_credit" id="cheque_info_credit" required><br/><label>Amount <font color="red">*</font> </label><input type="text" name="cheque_amount" id="cheque_amount" required onkeypress="return isNumberKey(event)">');
          }
        });
        $(document).on('click','#Save_Sale_Bill',function(){
          //alert();
          var Payment_Cat = $('#Payment').val();
          
          if(Payment_Cat == '' || Payment_Cat == null){
            alert('Should Select Payment...');
            return false;
          }
        });
       });
       //-->
    </SCRIPT>