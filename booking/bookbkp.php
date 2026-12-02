<?php
include('../config.php');

session_start();
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}

$_g_cmplx_qry="1=1";
if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
    if(!empty($_SESSION['building_id'])){
        $_g_cmplx_qry = "tbl_add_building_info.bldid =".$_SESSION['building_id'];
    }else{
        $_g_cmplx_qry = "tbl_add_building_info.bldid=0";
    }
}

$option="";
       $result_rent = mysql_query("SELECT * FROM tbl_add_rent order by rid ASC",$link);



$userid = $_POST['userid'];
$blockstatus = $_POST['status'];
if($blockstatus=='complex'){
        $sql = mysql_query("SELECT a.*,b.xyear,c.* FROM tbl_add_building_info AS a INNER JOIN tbl_add_year_setup AS b ON a.building_make_year  = b.y_id INNER JOIN tbl_add_owner AS c ON a.ownername  = c.ownid where a.bldid=$userid");

        //$sql = "select * from employee where id=".$userid;
        while($row = mysql_fetch_array($sql)){

        ?>
        <form name="form1" method="post" id="leadformsubmit">
          <div id="errobookingmessage"></div>
          <input type="hidden" name="blockid" value="<?php echo $userid; ?>" id="blockid"/>
          <input type="hidden" name="blockstatus" value="<?php echo $blockstatus; ?>" id="blockstatus"/>
           <input type="hidden" name="txtownerid" value="<?php echo $row["ownid"]; ?>" id="txtownerid"/>

          <div style="border-top-width: 1px;border-top-style: dotted;border-left-width: 1px;border-left-style: dotted;border-bottom-width: 1px;border-bottom-style: dotted;border-right-width: 1px;border-right-style: dotted;">
            <table width="593" class="table table-striped tablcss ">
            
              <tr>
                <td width="152"><b>Select Booking Type : </b></td>
                <td width="141"><select name="txtBType" id="txtBType"  required=required>
                      <option value="">---Booking Type---</option>
                      <?php if($row['building_booking_type']=='sale'){ ?>
                              <option value="sale">For Sale</option>
                      <?php }elseif($row['building_booking_type']=='rent'){ ?>
                              <option value="rent">For Rent</option>
                      <?php }elseif($row['building_booking_type']=='both'){ ?>
                              <option value="sale">For Sale</option>
                              <option value="rent">For Rent</option>
                      <?php } ?>
                      
                      
                  
                  </select></td>
                <td width="54">&nbsp;</td>
                <td width="74"></td>
                <td width="148"></td>
              </tr>
            
          </table>
          </div>
          <br>
          <div style="border-top-width: 1px;border-top-style: dotted;border-left-width: 1px;border-left-style: dotted;border-bottom-width: 1px;border-bottom-style: dotted;border-right-width: 1px;border-right-style: dotted;">
        <table width="671" class="table table-striped tablcss ">
            <thead>
              <tr>
                <td width="126"><b>Complex Name </b></td>
                <td width="171"><?php echo $row['name']; ?></td>
                <td width="13">&nbsp;</td>
                <td width="197"><b>Owner Name </b></td>
                <td width="140"><?php echo $row['o_name'];?></td>
              </tr>
              <tr>
                <td><b>Total Sqft</b></td>
                <td><?php echo $row['totalsqft']; ?></td>
                <td>&nbsp;</td>
                <td><b>Owner contact </b></td>
                <td><?php echo $row['o_contact']; ?></td>
              </tr>
              <tr>
                <td><b>Total Subdivision</b></td>
                <td><?php echo $row['totalfloor']; ?></td>
                <td>&nbsp;</td>
                <td><b>Owner Email </b></td>
                <td><?php echo $row['o_email']; ?></td>
              </tr>
               
                <tr>
                <td><b>Specification</b></td>
                <td><?php echo $row['specification']; ?></td>
                <td>&nbsp;</td>
                 

          
           
              </tr>
                <tr>
                  <?php if($row['building_booking_type']=='rent'){ ?>
                              <td><b>Rental Price</b></td>
                  <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['building_price']; ?>"/><?php echo $row['building_price']; ?></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                      <?php }elseif($row['building_booking_type']=='sale'){ ?>
                              <td><b>Sale Price</b></td>
                  <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['building_sale_price']; ?>"/><?php echo $row['building_sale_price']; ?></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                      <?php }elseif($row['building_booking_type']=='both'){ ?>

                              <td><b>Rental Price</b></td>
                              <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['building_price']; ?>"/><?php echo $row['building_price']; ?></td>
                               <td>&nbsp;</td>
                              <td><b>Sale Price</b></td>
                              <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['building_sale_price']; ?>"/><?php echo $row['building_sale_price']; ?></td>
                      <?php } ?>
                  
                  
                  
                </tr>

         <tr  >
                <td><b>Name</b></td>
                <td> <input type="text" name="txtpersonname" value="" id="txtpersonname" required="" /></td>
                <td>&nbsp;</td>
                <td><b>Mobile</b></td>
                <td><input type="number" name="txtmobile" value="" id="txtmobile" required="" /></td>
              </tr>
               <tr   >
                <td><b>Alternate No</b></td>
                <td><input type="number" name="txtaltermobile" value="" id="txtaltermobile" required="" /></td>
                <td>&nbsp;</td>
                <td><b>Email</b></td>
                <td><input type="email" name="txtemail" value="" id="txtemail" required="" /></td>
              </tr>


         <tr>

          <tr  >
                <td><b>Source</b></td>
                <td><select name="txtsource" id="txtsource" required=""><option value="Website">Website</option><option value="Tele Calling">Tele Calling</option><option value="Email">Email</option><option value="Social">Social</option><option value="Others">Others</option></select></td>
                <td>&nbsp;</td>
                <td><b>Notes</b></td>
                <td><textarea name="txt_booking_notes"></textarea></td>
              </tr>
               


         <tr>

                <td><b>Book Visit</b></td>
                <td> <input type="text" name="txtappointment" id="datetimepicker"/></td>
                <td>&nbsp;</td>
                <?php if($_SESSION['login_type']!='3'){ 

                  $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC"); ?>
        
                    

                      <td>Employee</td>
                      <td>
                        <select name="txtempid" >
                       <?php while($emp = mysql_fetch_array($employees)){ ?>
                          <option value="<?php echo $emp['eid']; ?>">
                            <?php echo $emp['e_name']; ?>
                          </option>
                        <?php } ?>

                        </select>
                      </td>
                   
                  ?>
                
              <?php }else{ ?>
                <td>
                </td>
                <td>
                </td>
              <?php } ?>
              </tr>
              

            
               
              <tr>
                <td></td>
                <td> <input type="submit" name="submitschedule" class="btn btn-primary ouis ppp" value="Schedule"/></td>
                <td></td>
                <td><b></b></td>
                <td></td>
              </tr>
            </thead></table>
        </div>
          </form>

           <?php
        }
      }elseif($blockstatus=='floor'){
          $sql = mysql_query("SELECT tbl_add_building_info.*,tbl_add_floor.*,tbl_building_floor.* FROM tbl_building_floor INNER JOIN tbl_add_building_info ON tbl_building_floor.building_id = tbl_add_building_info.bldid INNER JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_floor_id = '".$userid."' and $_g_cmplx_qry");
          

        //$sql = "select * from employee where id=".$userid;
        while($row = mysql_fetch_array($sql)){
           
        ?>
          <form name="form1" method="post" id="leadformsubmit">
          <div id="errobookingmessage"></div>
          <input type="hidden" name="blockid" value="<?php echo $userid; ?>" id="blockid"/>
          <input type="hidden" name="blockstatus" value="<?php echo $blockstatus; ?>" id="blockstatus"/>
           <input type="hidden" name="txtownerid" value="0" id="txtownerid"/>

          <div style="border-top-width: 1px;border-top-style: dotted;border-left-width: 1px;border-left-style: dotted;border-bottom-width: 1px;border-bottom-style: dotted;border-right-width: 1px;border-right-style: dotted;">
            <table width="593" class="table table-striped tablcss ">
            
              <tr>
                <td width="152"><b>Select Booking Type : </b></td>
                <td width="141"><select name="txtBType" id="txtBType"  required=required>
                      <option value="">---Booking Type---</option>
                      <?php if($row['building_booking_type']=='sale'){ ?>
                              <option value="sale">For Sale</option>
                      <?php }elseif($row['building_booking_type']=='rent'){ ?>
                              <option value="rent">For Rent</option>
                      <?php }elseif($row['building_booking_type']=='both'){ ?>
                              <option value="sale">For Sale</option>
                              <option value="rent">For Rent</option>
                      <?php } ?>
                      
                      
                  
                  </select></td>
                <td width="54">&nbsp;</td>
                <td width="74"></td>
                <td width="148"></td>
              </tr>
            
          </table>
          </div>
          <br>
          <div style="border-top-width: 1px;border-top-style: dotted;border-left-width: 1px;border-left-style: dotted;border-bottom-width: 1px;border-bottom-style: dotted;border-right-width: 1px;border-right-style: dotted;">
        <table width="671" class="table table-striped tablcss ">
            <thead>
              <tr>
                <td width="126"><b>Complex Name </b></td>
                <td width="171"><?php echo $row['name']; ?></td>
                <td width="13">&nbsp;</td>
                <td width="197"><b>Sub division</b></td>
                <td width="140"><?php echo $row['floor_no'];?></td>
              </tr>
              <tr>
                <td><b>Total Sqft</b></td>
                <td><?php echo $row['sqft']; ?></td>
                <td>&nbsp;</td>
                
              </tr>
              <tr>
                <td><b>Total units</b></td>
                <td><?php echo ''; ?></td>
                <td>&nbsp;</td>
                
              </tr>
               
                <tr>
                <td><b>Specification</b></td>
                <td><?php echo $row['specification']; ?></td>
                <td>&nbsp;</td>
                 

          
           
              </tr>
                <tr>
                  <?php if($row['building_booking_type']=='rent'){ ?>
                              <td><b>Rental Price</b></td>
                  <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['price']; ?>"/><?php echo $row['price']; ?></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                      <?php }elseif($row['building_booking_type']=='sale'){ ?>
                              <td><b>Sale Price</b></td>
                  <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['floor_sale_price']; ?>"/><?php echo $row['floor_sale_price']; ?></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                      <?php }elseif($row['building_booking_type']=='both'){ ?>

                              <td><b>Rental Price</b></td>
                              <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['price']; ?>"/><?php echo $row['price']; ?></td>
                               <td>&nbsp;</td>
                              <td><b>Sale Price</b></td>
                              <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['floor_sale_price']; ?>"/><?php echo $row['floor_sale_price']; ?></td>
                      <?php } ?>
                  
                  
                  
                </tr>

         <tr  >
                <td><b>Name</b></td>
                <td> <input type="text" name="txtpersonname" value="" id="txtpersonname" required="" /></td>
                <td>&nbsp;</td>
                <td><b>Mobile</b></td>
                <td><input type="number" name="txtmobile" value="" id="txtmobile" required="" /></td>
              </tr>
               <tr   >
                <td><b>Alternate No</b></td>
                <td><input type="number" name="txtaltermobile" value="" id="txtaltermobile" required="" /></td>
                <td>&nbsp;</td>
                <td><b>Email</b></td>
                <td><input type="email" name="txtemail" value="" id="txtemail" required="" /></td>
              </tr>


         <tr>

          <tr  >
                <td><b>Source</b></td>
                <td><select name="txtsource" id="txtsource" required=""><option value="Website">Website</option><option value="Tele Calling">Tele Calling</option><option value="Email">Email</option><option value="Social">Social</option><option value="Others">Others</option></select></td>
                <td>&nbsp;</td>
                <td><b>Notes</b></td>
                <td><textarea name="txt_booking_notes"></textarea></td>
              </tr>
               


          <tr>

                <td><b>Book Visit</b></td>
                <td> <input type="text" name="txtappointment" id="datetimepicker"/></td>
                <td>&nbsp;</td>
                <?php if($_SESSION['login_type']!='3'){ 

                  $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC"); ?>
        
                    

                      <td>Employee</td>
                      <td>
                        <select name="txtempid" >
                       <?php while($emp = mysql_fetch_array($employees)){ ?>
                          <option value="<?php echo $emp['eid']; ?>">
                            <?php echo $emp['e_name']; ?>
                          </option>
                        <?php } ?>

                        </select>
                      </td>
                   
                  ?>
                
              <?php }else{ ?>
                <td>
                </td>
                <td>
                </td>
              <?php } ?>
              </tr>
              

            
               
              <tr>
                <td></td>
                <td> <input type="submit" name="submitschedule" class="btn btn-primary ouis ppp" value="Schedule"/></td>
                <td></td>
                <td><b></b></td>
                <td></td>
              </tr>
            </thead></table>
        </div>
          </form>
 <?php    } } elseif($blockstatus=='unit'){
          $sql =  mysql_query("SELECT tbl_add_unit.*,tbl_add_unit.price as unitprice, tbl_add_building_info.*,tbl_add_floor.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.uid = '".$userid."' and $_g_cmplx_qry");
          

        //$sql = "select * from employee where id=".$userid;
        while($row = mysql_fetch_array($sql)){

        ?>
        <form name="form1" method="post" id="leadformsubmit">
          <div id="errobookingmessage"></div>
          <input type="hidden" name="blockid" value="<?php echo $userid; ?>" id="blockid"/>
          <input type="hidden" name="blockstatus" value="<?php echo $blockstatus; ?>" id="blockstatus"/>
           <input type="hidden" name="txtownerid" value="0" id="txtownerid"/>

          <div style="border-top-width: 1px;border-top-style: dotted;border-left-width: 1px;border-left-style: dotted;border-bottom-width: 1px;border-bottom-style: dotted;border-right-width: 1px;border-right-style: dotted;">
            <table width="593" class="table table-striped tablcss ">
            
              <tr>
                <td width="152"><b>Select Booking Type : </b></td>
                <td width="141"><select name="txtBType" id="txtBType"  required=required>
                      <option value="">---Booking Type---</option>
                      <?php if($row['unit_booking_type']=='sale'){ ?>
                              <option value="sale">For Sale</option>
                      <?php }elseif($row['unit_booking_type']=='rent'){ ?>
                              <option value="rent">For Rent</option>
                      <?php }elseif($row['unit_booking_type']=='both'){ ?>
                              <option value="sale">For Sale</option>
                              <option value="rent">For Rent</option>
                      <?php } ?>
                      
                      
                  
                  </select></td>
                <td width="54">&nbsp;</td>
                <td width="74"></td>
                <td width="148"></td>
              </tr>
            
          </table>
          </div>
          <br>
          <div style="border-top-width: 1px;border-top-style: dotted;border-left-width: 1px;border-left-style: dotted;border-bottom-width: 1px;border-bottom-style: dotted;border-right-width: 1px;border-right-style: dotted;">
        <table width="671" class="table table-striped tablcss ">
            <thead>
              <tr>
                <td width="126"><b>Complex Name </b></td>
                <td width="171"><?php echo $row['name']; ?></td>
                <td width="13">&nbsp;</td>
                <td width="197"><b>Sub division</b></td>
                <td width="140"><?php echo $row['floor_no'];?></td>
              </tr>
              <tr>
                <td><b>Unit Name</b></td>
                <td><?php echo $row['unit_no']; ?></td>
                <td>&nbsp;</td>
                <td><b>Total Sqft</b></td>
                <td><?php echo $row['ssq']; ?></td>
                
                
              </tr>
              <tr>
                <td><b>Total units</b></td>
                <td><?php echo ''; ?></td>
                <td>&nbsp;</td>
                
              </tr>
               
                <tr>
                <td><b>Specification</b></td>
                <td><?php echo $row['sd']; ?></td>
                <td>&nbsp;</td>
                 

          
           
              </tr>
                <tr>
                  <?php if($row['unit_booking_type']=='rent'){ ?>
                              <td><b>Rental Price</b></td>
                  <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['unitprice']; ?>"/><?php echo $row['unitprice']; ?></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                      <?php }elseif($row['unit_booking_type']=='sale'){ ?>
                              <td><b>Sale Price</b></td>
                  <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['unit_sale_price']; ?>"/><?php echo $row['unit_sale_price']; ?></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                      <?php }elseif($row['unit_booking_type']=='both'){ ?>

                              <td><b>Rental Price</b></td>
                              <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['unitprice']; ?>"/><?php echo $row['unitprice']; ?></td>
                               <td>&nbsp;</td>
                              <td><b>Sale Price</b></td>
                              <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['unit_sale_price']; ?>"/><?php echo $row['unit_sale_price']; ?></td>
                      <?php } ?>
                  
                  
                  
                </tr>

         <tr  >
                <td><b>Name</b></td>
                <td> <input type="text" name="txtpersonname" value="" id="txtpersonname" required="" /></td>
                <td>&nbsp;</td>
                <td><b>Mobile</b></td>
                <td><input type="number" name="txtmobile" value="" id="txtmobile" required="" /></td>
              </tr>
               <tr   >
                <td><b>Alternate No</b></td>
                <td><input type="number" name="txtaltermobile" value="" id="txtaltermobile" required="" /></td>
                <td>&nbsp;</td>
                <td><b>Email</b></td>
                <td><input type="email" name="txtemail" value="" id="txtemail" required="" /></td>
              </tr>


         <tr>

          <tr  >
                <td><b>Source</b></td>
                <td><select name="txtsource" id="txtsource" required=""><option value="Website">Website</option><option value="Tele Calling">Tele Calling</option><option value="Email">Email</option><option value="Social">Social</option><option value="Others">Others</option></select></td>
                <td>&nbsp;</td>
                <td><b>Notes</b></td>
                <td><textarea name="txt_booking_notes"></textarea></td>
              </tr>
               


          <tr>

                <td><b>Book Visit</b></td>
                <td> <input type="text" name="txtappointment" id="datetimepicker"/></td>
                <td>&nbsp;</td>
                <?php if($_SESSION['login_type']!='3'){ 

                  $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC"); ?>
        
                    

                      <td>Employee</td>
                      <td>
                        <select name="txtempid" >
                       <?php while($emp = mysql_fetch_array($employees)){ ?>
                          <option value="<?php echo $emp['eid']; ?>">
                            <?php echo $emp['e_name']; ?>
                          </option>
                        <?php } ?>

                        </select>
                      </td>
                   
                  ?>
                
              <?php }else{ ?>
                <td>
                </td>
                <td>
                </td>
              <?php } ?>
              </tr>
              

            
               
              <tr>
                <td></td>
                <td> <input type="submit" name="submitschedule" class="btn btn-primary ouis ppp" value="Schedule"/></td>
                <td></td>
                <td><b></b></td>
                <td></td>
              </tr>
            </thead></table>
        </div>
          </form>
 <?php    } } ?>




