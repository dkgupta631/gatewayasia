<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
?>

<div id="content">
<br>
<div align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
<?php 

$ridd = $_GET['id'];




$result = mysql_query("SELECT * FROM tbl_add_contract AS a INNER JOIN tbl_booking AS b ON a.booking_id   = b.booking_id INNER JOIN tbl_add_rent AS c ON b.renter_id   = c.rid   where a.rid='".$ridd."'");

//$result = mysql_query("SELECT a.* FROM tbl_add_building_info a where a.bldid=$ridd");
  //print_r($result);  
  
while($row = mysql_fetch_array($result)){
?>


  
<div align="center"><img src="../img/upload/logo.png"/> </div>
<h2 style="text-align: center;"><strong>VENTANAAPARTMENT LEASE AGREEMENT</strong></h2>

<div style="margin-left: 47px;">
<?php 
if($row['block_status']=="complex")
{
  //echo $row['owner_id'];
    $sql= mysql_query("SELECT a.*,b.*,c.*,d.*,b.name as rentpart FROM tbl_add_owner a left join tbl_add_building_info b on b.ownername = a.ownid left join tbl_building_floor c on c.building_id = b.bldid left join tbl_add_unit d on d.building_floor_id = c.building_floor_id 
      WHERE b.bldid='".$row['booking_block_id']."' and a.ownid='".$row['owner_id']."' ",$link);
}
else if($row['block_status']=="floor")
{
   $sql= mysql_query("SELECT a.*,b.*,c.*,d.*,e.floor_no as rentpart FROM tbl_add_owner a left join tbl_add_building_info b on b.ownername = a.ownid left join tbl_building_floor c on c.building_id = b.bldid left join tbl_add_unit d on d.building_floor_id = c.building_floor_id left join tbl_add_floor e on e.fid = c.floor_id  
      WHERE c.building_floor_id='".$row['booking_block_id']."' and a.ownid='".$row['owner_id']."' ",$link);
}
else if($row['block_status']=="unit")
{
   $sql= mysql_query("SELECT a.*,b.*,c.*,d.*,e.unit_no as rentpart FROM tbl_add_owner a left join tbl_add_building_info b on b.ownername = a.ownid left join tbl_building_floor c on c.building_id = b.bldid left join tbl_add_unit d on d.building_floor_id = c.building_floor_id 
      WHERE d.uid='".$row['booking_block_id']."' and a.ownid='".$row['owner_id']."' ",$link);
}
//$ors = mysql_query("SELECT * FROM tbl_add_owner  where ownid='".$row['owner_id'].
//  "'",$link);
          $orows = mysql_fetch_array($sql);?>
<table width="100%"  border="0">
  <tr>
    <td width="9%">Owner :</td>
    <td width="3%">&nbsp;</td>
    <td width="88%"></td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td><?php echo $orows['o_name'].'.Is the owner of apartment'.$orows['o_per_address'].', here bt referred as party (A) agrees to lease out the apartment (Room No :'.$orows['rentpart'].'),'.$orows['name'].','.$orows['address'].','.$orows['city'].','.$orows['state'].','.$orows['country'].',here by as the "Premise" to';?></td>
    </tr>
  </table>
<table width="100%"  border="0">
  <tr>
    <td width="9%">Lessee :-</td>
    <td width="3%">&nbsp;</td>
    <td width="88%"></td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td><?php echo $row['r_full_name'].' .Nationality : '.$row['r_nationality'].', holding Passport No : '.$row['r_passport'].', Date of Birth : '.$row['r_date'].', Company : '.$row['r_emp'].', Phone : '.$row['r_contact'].', Motor / Car Plate,................Email : '.$row['r_email'].', Fax : '.$row['r_fax'].', here in called the Tenant.';?></td>
    </tr>
	<?php 
	$renterid=$row['renter_id'];
	$result1 = mysql_query("SELECT * FROM tbl_add_rent_dependencies  where rid='".$renterid."'");
	$rowCount = mysql_num_rows($result1);
	 if(gw_num($rowCount) > 0){
 while($row1 = mysql_fetch_array($result1)){
 ?>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td><?php echo $row1['d_name'].' .Nationality : '.$row1['d_nationality'].', holding Passport No : '.$row1['d_pass'].', Date of Birth : '.$row1['d_dob'].', Company : '.$row1['d_company'].', Phone : '.$row1['d_contact'].', Motor / Car Plate,................  Email : '.$row1['d_email'].', Fax : '.$row1['d_fax'].', here in called the Tenant.';?></td>
    </tr>
	<?php } } ?>
  </table>



<h4 style="text-align: left;"><strong><span style="text-decoration: underline;">The two parties agreed with the following Articles:</span></strong></h4>


<table width="100%"  border="0">
  <tr>
    <td width="9%">Article 1 :-</td>
    <td width="3%">&nbsp;</td>
    <td width="88%"></td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>Period of this lease is made for 12 months (<?php echo $row['r_contract_from'].' to '.$row['r_contract_to']; ?>)</td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>The Tenant has the first option to renew this lease agreement for the following year at the negotiated condition and terms.</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>The agreement upon monthly rents is USD <?php echo $row['r_rent_pm']; ?> (USD Seven Hundred Fifty Only).</td>
    </tr>
  </table>
<br>
<table width="100%"  border="0">
  <tr>
    <td width="9%">Article 2 :- </td>
    <td width="3%">&nbsp;</td>
    <td width="88%">Tenant pays to Owner (A) as below:</td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>* USD <?php echo $row['r_rent_pm']; ?>(Seven Hundred Fifty US dollor only) as security 02month deposit.It will berefunded when bothparties finished the contract on date<?php echo $row['r_contract_to']; ?></td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>* To pay the rental in advance on the 29th of every one month USD <?php echo $row['r_rent_pm']; ?>(USD Seven Hundred Fifty Only) to the owner before the day that the Tenant moves into this Apartment.If Party (B) late for the payment after 03 days,Party (A) will chargeone day US$ 10 (Except holiday and day off).</td>
    </tr>
  </table>
  <br>
<table width="100%"  border="0">
  <tr>
    <td width="9%">Article 3 :-</td>
    <td width="3%">&nbsp;</td>
    <td width="88%" colspan="6" rowspan="2">Tenant must be responsible for the payment of utility bills during the lease period.Such As for Electricity, Water and other utilities.All bills shall be after one week of invoice's receiving from Owner management.</td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    </tr>
  </table>
  <br>
</div>

<div style="margin-left: 47px;">
<table width="100%"  border="0">
  <tr>
    <td width="12%">&nbsp;</td>
    <td width="21%">* Electricity</td>
    <td width="3%">:</td>
    <td width="21%">USD <?php echo $row['r_ecn']; ?> per kwh</td>
    <td width="21%">Index Meter</td>
    <td width="8%"><?php echo $row['electric_indexmeter']; ?></td>
    <td width="8%">&nbsp;</td>
    <td width="6%">&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>* Water</td>
    <td>:</td>
    <td>USD <?php echo $row['r_nid']; ?> /Km<sup>3</sup></td>
    <td>Index Meter </td>
    <td><?php echo $row['water_indexmeter']; ?> </td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>* Internet</td>
    <td>:</td>
    <td><?php echo $row['r_rent_pm']; ?></td>
    <td>20Mbps access holding building </td>
    <td>&nbsp; </td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td height="21">* Clean</td>
    <td>:</td>
    <td><?php echo $row['clean_charge']; ?>$ 2time/week </td>
    <td>&nbsp;</td>
    <td>&nbsp; </td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>* Garbage Collection </td>
    <td>:</td>
    <td>No</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>* Cable TV </td>
    <td>:</td>
    <td><?php echo $row['cable_tv']; ?></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>* Car Parking </td>
    <td>:</td>
    <td><?php echo $row['carpark_charge']; ?></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>* Gym</td>
    <td>:</td>
    <td><?php echo $row['gym_charge']; ?></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>* Security 24 hours </td>
    <td>:</td>
    <td><?php echo $row['security_charge']; ?></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>* Maintenance</td>
    <td>:</td>
    <td><?php echo $row['carpark_charge']; ?></td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
<br>
<br>
<br>
<div align="justify">
<p><strong>VENTANA apartment : #20,Street302,Sangkat BoeungKengKangl,Khan,Chamkarmorn,PhnomPenh,Cambodia</strong></p>
<p><strong>FRONT OFFICE : + (855) 17 678 872 / 16 955 266 E-mail : ventanaapartment1615@gmail.com</strong></p>
</div>
</p>
<table width="100%"  border="0">
  <tr>
    <td width="9%">Article 4 :-</td>
    <td width="3%">&nbsp;</td>
    <td width="88%">Termination</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>a) The contract will be automatically terminated on {31th-January-2019}</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>b) Before the expiration of this agreement both parties may terminate the contract by giving 01 month notice, in case of &lt;strong&gt;Party (B) giving &lt;/strong&gt;less then one month notice Part (A) will be charge one month of rental fee&lt;/strong&gt;.If Party (A) terminates the rent before contract, the security 02 months deposit and the rest of money must be refunded to party (B) terminates the rental before the contract the deposit and the rest of money will not be refunded by party (B).</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>c) Party (B) shall have the option following discussion to extended the lease provided that such extension shall be made by giving notice to party (A) at least 1 month to the expiration of the lease.</td>
  </tr>
</table>
<table width="100%"  border="0">
  <tr>
    <td width="9%">Article 5 :-</td>
    <td width="3%">&nbsp;</td>
    <td width="88%"></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>a) Party (A) will furnish the house as agreed and according to the attached inventory.</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>b) The changes to its decoration or the construction of the house shall carry out by party (B) with the approval of party (A) . Party (B) cannot use the premise for illegal activities or political party.</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td> c) Party (B) will control and maintain the property as well as all the equipment and furniture provided. Any damages caused by the negligence of the Party (B), has to be responsible.</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>d) At the termination of the lease, Party (B) will return all the equipment and furniture listed in the inventory in good condition,except normal wear  and tear.</td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>e) <strong>Party (A) does not guarantee cash, securities (stock),jewelry and all documents ...etc belong to Party (B) in the apartment.</strong></td>
  </tr>
</table>

<table width="100%"  border="0">
  <tr>
    <td width="9%">Article 6 :-</td>
    <td width="3%">&nbsp;</td>
    <td width="88%"></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>Party (A) has the right to enter to the house during the period of the lease to inspect&nbsp; the house by giving one day notice.</td>
  </tr>
</table>
<table width="100%"  border="0">
  <tr>
    <td width="9%">Article 7 :-</td>
    <td width="3%">&nbsp;</td>
    <td width="88%"></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>The Both Parties must abide by the condition for this agreement is all articles, if either Breach the contract, that party shall be responsible in front Cambodia law</td>
  </tr>
</table>
<br>
<table width="100%"  border="0">
  <tr>
    <td width="9%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="88%">This contract has been made 3 copies, each copy made in English,Both equally valid in law.</td>
  </tr>
</table>
<br>
<table width="100%"  border="0">
  <tr>
    <td width="9%">&nbsp;</td>
    <td width="64%">&nbsp;</td>
    <td width="27%">Phnom Penh,Date : {31th January 2018}</td>
  </tr>
</table>
<br>
<br>
<br>
<table width="100%"  border="0">
  <tr>
    <td width="35%">Party (B) = Lesse</td>
    <td width="43%">Witness</td>
    <td width="22%">Party (A) = Owner</td>
  </tr>
</table>
<br>
<br>
<br>
<table width="100%"  border="0">
  <tr>
    <td width="35%">.............................</td>
    <td width="43%">...............................</td>
    <td width="22%">...............................</td>
  </tr>
    <tr>
    <td width="35%">&nbsp;</td>
    <td width="43%">&nbsp;</td>
    <td width="22%">LEE TAE HO</td>
  </tr>
</table>
<br>
<br>
<br>
<div align="justify">
<p><strong>VENTANA apartment : #20,Street302,Sangkat BoeungKengKangl,Khan,Chamkarmorn,PhnomPenh,Cambodia</strong></p>
<p><strong>FRONT OFFICE : + (855) 17 678 872 / 16 955 266 E-mail : ventanaapartment1615@gmail.com</strong></p>
</div>
</div>




  <!--<div class="col-xs-12 thew" style="background: white;">
 <h4 style="font-weight:600;">Download Documents:</h4></br>


  </div>  -->
       <?php } ?>   
</div>
         
                   <div class="col-sm-12 " style="background: white;">
   <div class="col-sm-6" style="background: white;margin-bottom:15px;margin-top:10px"> <button onclick="myFunction()">Print this page</button></div>
    <div class="col-sm-6" style="background: white;margin-bottom:15px;margin-top:10px">
<div id="editor"></div>
<button id="cmd">Generate PDF</button>
</div></div>
<div class="clearfix"></div>
<script>
function myFunction() {
    window.print();
}
</script>
   

<script src="https://code.jquery.com/jquery-1.12.3.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/0.9.0rc1/jspdf.min.js"></script>
    <script type="text/javascript">
     var doc = new jsPDF();
var specialElementHandlers = {
    '#editor': function (element, renderer) {
        return true;
    }
};

$('#cmd').click(function () {   
    doc.fromHTML($('#content').html(), 15, 15, {
        'width': 170,
            'elementHandlers': specialElementHandlers
    });
    doc.save('sample-file.pdf');
});

// This code is collected but useful, click below to jsfiddle link.

    </script>



<?php include('../footer.php'); ?>
