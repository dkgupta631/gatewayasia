<?php //include('../header.php');
include( "../config.php");
session_start();
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>

<link href="<?php echo WEB_URL; ?>contract/contract.css" rel="stylesheet" type="text/css" />
<script src="https://code.jquery.com/jquery-3.3.1.js"></script>

<script src="<?php echo WEB_URL; ?>dist/js/jspdf/html2canvas.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.debug.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.plugin.autotable.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/from_html.js"></script>
<?php
if(isset($_GET['eid']) && $_GET['eid']!=''){
      $contractid = $_GET['eid'];
       $result = mysql_query("SELECT tbl_contract.*,tbl_contract_template.* FROM tbl_contract LEFT JOIN tbl_contract_template ON tbl_contract_template.template_id=tbl_contract.contract_template_id WHERE tbl_contract.contract_id='".$contractid."'");
        
      while($row = mysql_fetch_array($result)){
            
            $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.*, tbl_add_unit.price as rentprice, tbl_add_floor.floor_no as floornonew,tbl_add_owner.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE tbl_add_unit.uid = '".$row['contract_entity_id']."'");
            while($unit = mysql_fetch_array($result_all_unit_array)){
                  $header = $row['template_header'];
                  $body = $row['template_body'];
                  $footer = $row['template_footer'];
                  $utility = '<table class="centerutiltab">
                                      <tbody>';
                   $utiliticontract = mysql_query("SELECT tbl_utility_contract.*,tbl_utility_master.* FROM tbl_utility_contract LEFT JOIN tbl_utility_master ON tbl_utility_contract.utility_contract_master_id=tbl_utility_master.utility_master_id WHERE tbl_utility_contract.utility_contract_ids='".$contractid."'");
        
                  while($utilityss = mysql_fetch_array($utiliticontract)){ 
                    if($utilityss['utility_contract_amount_per_unit']==0 || $utilityss['utility_contract_amount_per_unit']==null){
                          $amountutil = '';
                          $unitutil = '';
                          $indexreadutil = '';
                          $secondtr = '';
                          $third = '';
                    }else{
                        $amountutil = $utilityss['utility_contract_amount_per_unit'];
                        $unitutil = $utilityss['utility_unit'];
                        $indexreadutil = $utilityss['utility_contract_index_meter_reading'];
                        $secondtr =  'USD '.$amountutil.'/'.$unitutil;
                        $third = $indexreadutil;
                    }
                    $utility.= '<tr>
                                    <td>'.$utilityss['utility_master_name'].'</td>
                                    <td>: '.$secondtr.'</td>
                                    
                                  </tr>';
                  }

                  $dependancies = mysql_query("SELECT tbl_add_rent_dependencies.* FROM tbl_add_rent_dependencies WHERE tbl_add_rent_dependencies.rid='".$row['contract_current_renter_or_owner']."'");
                  $dependht='';
                  if($row['contract_current_o_or_r_type']=='4'){
                      $resulrenter = mysql_query("SELECT * FROM tbl_add_rent WHERE rid='".$row['contract_current_renter_or_owner']."'");
  
                    $rowrent = mysql_fetch_array($resulrenter);
                    $dobrent = dateconvert($rowrent['r_dob']);
                     $dependht.=$rowrent['r_full_name'].' Nationality: '.$rowrent['r_nationality'].'holding Passsport No '.$rowrent['r_passport'].' Date of Birth '.$dobrent.', Company : '.$rowrent['r_company'].' Phone : '.$rowrent['r_tel'].', Email : '.$rowrent['r_email'].' Fax : '.$rowrent['r_fax'].', here in called the Tenent.<br>';
                    
                  }elseif($row['contract_current_o_or_r_type']=='2'){
                       $resulowner = mysql_query("SELECT * FROM tbl_add_rent WHERE rid='".$row['contract_current_renter_or_owner']."'");
                       
                       $rowown = mysql_fetch_array($resulowner);
                       //$dobown = dateconvert($rowown['r_dob']);
                        $dependht.=$rowown['o_name'].'holding Passsport No '.$depends['o_passport'].', Company : '.$rowown['o_cmp'].' Phone : '.$rowown['o_contact'].', Email : '.$rowown['o_email'].', here in called the Tenent.<br>';
                       
                       
                  }
                  
                  while($depends = mysql_fetch_array($dependancies)){
                    $dobdep = dateconvert($depends['d_dob']);
                    $dependht.=$depends['d_name'].' Nationality: '.$depends['d_nationality'].'holding Passsport No '.$depends['d_pass'].' Date of Birth '.$dobdep.', Company : '.$depends['d_company'].' Phone : '.$depends['d_tel'].', Email : '.$depends['d_email'].' Fax : '.$depends['d_fax'].', here in called the Tenent.<br>';

                   }

                  $utility .= '</tbody>
                              </table>';

                  $logo = WEB_URL.'img/upload/'.$row['template_logo'];
                  
                 
                 if($row['contract_previous_owner_type']=='1'){
                     // $resultdeveloper = mysql_query("SELECT * FROM tbl_add_admin WHERE aid='".$row['contract_previous_owner']."'");
                     $resultdeveloper = mysql_query("SELECT * FROM tbl_add_owner WHERE ownid='".$row['unit_owner_id']."'");
  
                    $rowdev = mysql_fetch_array($resultdeveloper);
                     $ownername = $rowdev['o_name'];
                     $owneraddress = $rowdev['o_per_address'];
                 }elseif($row['contract_previous_owner_type']=='2'){
                     $ownername = $unit['o_name'];
                     $owneraddress = $unit['o_per_address'];
                 }
                  
                  
                  
                  
                  $roomno=$unit['unit_no'];
                  $complexaddress=$unit['name'].', '.$unit['address'].', '.$unit['city'].', '.$unit['state'].', '.$unit['country'].', '.$unit['pincode'];
                 
                  
                  $checkin=dateconvert($row['contract_checkin']);
                  $checkout=dateconvert($row['contract_check_out']);
                   $monthlyrentinnumber=$row['contract_sale_amount_or_rent_per'];
                   $monthlyrentinwords = number_to_words ($row['contract_sale_amount_or_rent_per']);
                   $allutility = $utility; 

                   $contract_clause = $row['contract_clause'];

                   $place = $row['contract_place'];
                   $date = dateconvert($row['contract_date']);
                   $lessee =  $dependht;
                  $html=  $header.$body.$footer;


                  $beforeStr= $html;

                  preg_match_all('/{(\w+)}/', $beforeStr, $matches);
                  $afterStr = $beforeStr;
                  foreach ($matches[0] as $index => $var_name) {
                    if (isset(${$matches[1][$index]})) {
                      $afterStr = str_replace($var_name, ${$matches[1][$index]}, $afterStr);
                    }
                  }

                }

            //echo $afterStr;

            $printbutton='<button type="button" onclick="window.print();">Print</button>';
            // echo $printbutton.$afterStr;
            echo $printbutton.'<section class="gj_vw_contract" id="gj_vw_contract">'.$afterStr.'</section>';

      }

    }

function dateconvert($dateval){
  return date("d F Y", strtotime($dateval));
}



function number_to_words($num)
{ 
$ones = array( 
1 => "one", 
2 => "two", 
3 => "three", 
4 => "four", 
5 => "five", 
6 => "six", 
7 => "seven", 
8 => "eight", 
9 => "nine", 
10 => "ten", 
11 => "eleven", 
12 => "twelve", 
13 => "thirteen", 
14 => "fourteen", 
15 => "fifteen", 
16 => "sixteen", 
17 => "seventeen", 
18 => "eighteen", 
19 => "nineteen" 
); 
$tens = array( 
1 => "ten",
2 => "twenty", 
3 => "thirty", 
4 => "forty", 
5 => "fifty", 
6 => "sixty", 
7 => "seventy", 
8 => "eighty", 
9 => "ninety" 
); 
$hundreds = array( 
"hundred", 
"thousand", 
"million", 
"billion", 
"trillion", 
"quadrillion" 
); //limit t quadrillion 
$num = number_format($num,2,".",","); 
$num_arr = explode(".",$num); 
$wholenum = $num_arr[0]; 
$decnum = $num_arr[1]; 
$whole_arr = array_reverse(explode(",",$wholenum)); 
krsort($whole_arr); 
$rettxt = ""; 
foreach($whole_arr as $key => $i){ 
if($i < 20){ 
$rettxt .= $ones[$i]; 
}elseif($i < 100){ 
$rettxt .= $tens[substr($i,0,1)]; 
$rettxt .= " ".$ones[substr($i,1,1)]; 
}else{ 
$rettxt .= $ones[substr($i,0,1)]." ".$hundreds[0]; 
$rettxt .= " ".$tens[substr($i,1,1)]; 
$rettxt .= " ".$ones[substr($i,2,1)]; 
} 
if($key > 0){ 
$rettxt .= " ".$hundreds[$key]." "; 
} 
} 
if($decnum > 0){ 
$rettxt .= " and "; 
if($decnum < 20){ 
$rettxt .= $ones[$decnum]; 
}elseif($decnum < 100){ 
$rettxt .= $tens[substr($decnum,0,1)]; 
$rettxt .= " ".$ones[substr($decnum,1,1)]; 
} 
} 
return $rettxt; 
} 








?>
<?php if(isset($_GET['pdf'])){ ?>
<script>
  $( document ).ready(function() {
    pdfgenerates();
  });
</script>
<?php } ?>

<?php if(isset($_GET['doc'])){ ?>
<script>
  $( document ).ready(function() {
    exportHTML();
  });
</script>
<?php } ?>


<script>
  
   function pdfgenerates() {




          
const doc = new jsPDF('p', 'mm', [297, 210]);

doc.addHTML( document.body,function() {
    doc.save('contract.pdf');
});

            
                


}

function exportHTML(){
   var header = "<html xmlns:o='urn:schemas-microsoft-com:office:office' "+
        "xmlns:w='urn:schemas-microsoft-com:office:word' "+
        "xmlns='http://www.w3.org/TR/REC-html40'>"+
        "<head><meta charset='utf-8'><title>Contract</title></head><body>";
   var footer = "</body></html>";
   var sourceHTML = header+document.getElementById("gj_vw_contract").innerHTML+footer;
   
   var source = 'data:application/vnd.ms-word;charset=utf-8,' + encodeURIComponent(sourceHTML);
   var fileDownload = document.createElement("a");
   document.body.appendChild(fileDownload);
   fileDownload.href = source;
   fileDownload.download = 'contract.doc';
   fileDownload.click();
   document.body.removeChild(fileDownload);
}
</script>

<?php //include('../footer.php'); ?>
