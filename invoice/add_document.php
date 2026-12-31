<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
$form_url = WEB_URL . "invoice/add_document.php";

$lead_id = 0;
$doc_id='';

if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && gw_num($_GET['lead_id']) > 0){
    $lead_id = $_GET['lead_id'];
}

$doc_type='';
$doc_no='';
$country='';
$issue_date=gw_date("Y-m-d");
$expiry_date='';
$description='';
$att_doc='';
$status='';

if(isset($_POST['lead_id'])){
    // print_r($_POST);
    // die();
    if(isset($_POST['issue_date']) && $_POST['issue_date']) {
      $_POST['issue_date'] = gw_date('Y-m-d', gw_strtotime($_POST['issue_date']));
    } else {
      $_POST['issue_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['expiry_date']) && $_POST['expiry_date']) {
      $_POST['expiry_date'] = gw_date('Y-m-d', gw_strtotime($_POST['expiry_date']));
    } else {
      $_POST['expiry_date'] = gw_date('Y-m-d');
    }

    $image_url = uploadImage();

    if($_POST['doc_id']==''){
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Documents'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
          if($accs_row = mysql_fetch_array($accs_qry)){
            // print_r($accs_row);die();
            if(gw_num($accs_row['add']) == 1) {      
            } else {
              header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        }

        $sqlquery= "INSERT INTO documents(lead_id,doc_type,doc_no,country,issue_date,expiry_date,description,att_doc) values('$_POST[lead_id]','$_POST[doc_type]','$_POST[doc_no]','$_POST[country]','$_POST[issue_date]','$_POST[expiry_date]','$_POST[description]','$image_url')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
            $last_id = mysql_insert_id();  
            $msg="Added Successfully";
            $a_url = WEB_URL . 'invoice/document_list.php?m=add&lead_id='.$_POST['lead_id'];
            header("Location: $a_url");
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Documents'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['edit']) == 1) {      
                } else {
                    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
        }

        if($image_url == ''){
            $image_url = $_POST['att_doc_exist'];
        }

        $sqlupdate="UPDATE documents SET lead_id = '$_POST[lead_id]', doc_type = '$_POST[doc_type]',doc_no='$_POST[doc_no]',country='$_POST[country]',issue_date='$_POST[issue_date]',expiry_date='$_POST[expiry_date]',description='$_POST[description]',att_doc='$image_url' WHERE doc_id='$_POST[doc_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $msg="Updated Successfully";
            $a_url = WEB_URL . 'invoice/document_list.php?m=up&lead_id='.$_POST['lead_id'];
            header("Location: $a_url");
        } else {
            $msg="Error in Adding";
        }
    }
}

$row_ids = array();

if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM documents WHERE doc_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $doc_id=$rowcheck['doc_id'];
  $lead_id=$rowcheck['lead_id'];
  $doc_type=$rowcheck['doc_type'];
  $country=$rowcheck['country'];
  $doc_no=$rowcheck['doc_no'];
  $issue_date=$rowcheck['issue_date'];
  $expiry_date=$rowcheck['expiry_date'];
  $description=$rowcheck['description'];
  $att_doc=$rowcheck['att_doc'];
  $status=$rowcheck['status'];

    $form_url = WEB_URL . "invoice/add_document.php?id=".$_GET['id'];
}

//for image upload
function uploadImage(){
    if((!empty($_FILES["att_doc"])) && (gw_num($_FILES['att_doc']['error']) == 0)) {
      $filename = basename($_FILES['att_doc']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
        $temp = gw_explode(".",$_FILES["att_doc"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["att_doc"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
        return $newfilename;
      /*if(($ext == "jpg" && $_FILES["att_doc"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["att_doc"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["att_doc"]["type"] == 'image/gif')){   
      } else{
        return '';
      }*/
    }
    return '';
}

function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        gw_substr($s,0,8) . '-' . 
        gw_substr($s,8,4) . '-' . 
        gw_substr($s,12,4). '-' . 
        gw_substr($s,16,4). '-' . 
        gw_substr($s,20); 
    return $guidText;
}
?>
<section class="content-header">
  <h1>Document</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Add Document</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content gj_doc_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info input-main">
        <div class="box-header">
        </div>
        
        <form id="doc_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="lead_id" value="<?php echo $lead_id; ?>">
            <input type="hidden" name="doc_id" value="<?php echo $doc_id; ?>">
        
            <div class="">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="doc_type">Document Type :</label>

                            <?php $d_types = array('Passport','Visa','ID','Others','Overseas Address Proof','Photo'); ?>
                            <select name="doc_type" id="doc_type" required="">
                                <option value=""> Select Type</option>
                                <?php foreach($d_types as $dc_type) { ?>
                                    <option value="<?php echo $dc_type ?>" <?php if(gw_eq($doc_type,$dc_type)){echo 'selected';}?> > <?php echo $dc_type; ?> </option>
                                <?php } ?>
                            </select> 
                        </div>                            
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="doc_no">Document Number :</label>

                            <input type="text" name="doc_no" id="doc_no" value="<?php echo $doc_no; ?>" required>                      
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="country">Country of Issue :</label>

                            <input type="text" name="country" id="country" value="<?php echo $country; ?>">                      
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="issue_date">Date of Issue :</label>

                            <input type="date" name="issue_date" id="issue_date" value="<?php echo $issue_date; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="expiry_date">Date of Expiry :</label>

                            <input type="date" name="expiry_date" id="expiry_date" value="<?php echo $expiry_date; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="description">Description :</label>

                            <input type="text" name="description" id="description" value="<?php echo $description; ?>">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group gj_att_doc_div">
                            <label for="att_doc">Attach Document :</label>

                            <?php if($att_doc) { 
                                // $image = WEB_URL . 'img/no_image.jpg';  
                                $image = '';  
                                if(file_exists(ROOT_PATH . '/img/upload/' . $att_doc) && $att_doc != ''){
                                    $image = WEB_URL . 'img/upload/' . $att_doc;
                                }
                                ?>
                                <a href="<?php echo $image; ?>" target="_blank">View Document</a>

                                <embed src="<?php echo $image; ?>"></embed>

                                <input type="hidden" name="att_doc_exist" value="<?php echo $att_doc; ?>" id="att_doc_exist">
                            <?php } ?>

                            <input type="file" name="att_doc" id="att_doc" value="">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_doc_submit_but btn btn-success">Save</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->        
        </form>
    </div>
    <!-- /.box -->
  </div>
</div>
</section>
<style>
  input,select,textarea{
    width: 100%;
  }

</style>

<script type="text/javascript">
    $('body').on('change', '#expiry_date', function(event){
        if($(this).val() && $(this).val() < $('#issue_date').val()) {
            alert('Expiry Date Greater than of Issue Date');
            $(this).val($('#issue_date').val());
        }
    });

    /*$('body').on('click', '.gj_inv_submit_but', function(event){
        var iAnswer = confirm("Please confirm and verify all the data before submission");
        if(iAnswer){
            $('#doc_form').submit();
        }
    });*/
</script>


<?php include('../footer.php'); ?>