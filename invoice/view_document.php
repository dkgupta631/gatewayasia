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

if(isset($_GET['lead_id']) && $_GET['lead_id'] != '' && gw_num($_GET['lead_id']) > 0){
    $lead_id = $_GET['lead_id'];
}

$doc_id='';
$doc_type='';
$doc_no='';
$country='';
$issue_date=gw_date("Y-m-d");
$expiry_date='';
$description='';
$att_doc='';
$status='';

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
?>
<section class="content-header">
  <h1>View Documents</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">View Documents</li>
    
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> 
</div>
</section>

<section class="content gj_doc_vw_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <div class="box-body gj_vwdoc_sec" id="gj_vwdoc_sec">
            <div class="row">
                <div class="col-md-4">
                    <p class="gj_vwdoc_typ">Document Type : <span><?php echo $doc_type; ?></span></p>   
                </div>

                <div class="col-md-4">
                    <p class="gj_vwdoc_no">Document Number : <span><?php echo $doc_no; ?></span></p>   
                </div>

                <div class="col-md-4">
                    <p class="gj_vwdoc_typ">Country of Issue : <span><?php echo $country; ?></span></p>   
                </div>

                <div class="col-md-4">
                    <p class="gj_vwdoc_issue">Date of Issue : <span><?php echo gw_date('d-m-Y', gw_strtotime($issue_date)); ?></span></p>   
                </div>

                <div class="col-md-4">
                    <p class="gj_vwdoc_exp">Date of Expiry : <span><?php echo gw_date('d-m-Y', gw_strtotime($expiry_date)); ?></span></p>   
                </div>

                <div class="col-md-4">
                    <p class="gj_vwdoc_desc">Description : <span><?php echo $description; ?></span></p>   
                </div>

                <?php if($att_doc) { 
                    $image = '';  
                    if(file_exists(ROOT_PATH . '/img/upload/' . $att_doc) && $att_doc != ''){
                        $image = WEB_URL . 'img/upload/' . $att_doc;
                    }

                    if($image) {
                ?>
                        <div class="col-md-4">
                            <a href="<?php echo $image; ?>" target="_blank">View Document</a>

                            <embed src="<?php echo $image; ?>"></embed>   
                        </div>                        
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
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
    /*$('body').on('click', '.gj_vwinv_print', function(event){
        
    });*/
</script>

<?php include('../footer.php'); ?>
