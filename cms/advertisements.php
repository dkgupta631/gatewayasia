<?php require_once __DIR__ . '/../php_compat.php'; 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../header.php');
include('config.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Leads'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}
$page_name = "manage_ads";
?>

<section class="content">
    <div class="box-body">
        <div class="sr_ad_flex">
            
                <div class="row">
                    <?php
                    $data = mysql_query('SELECT * FROM ads WHERE  status="active" order by "id" DESC', $link);
                    while($result = mysql_fetch_array($data)){?>
                    <div class="col-md-3">
                        <div class="card">
                            <img class="card-img-top sr_card_img" src="<?php echo WEB_URL.'img/upload/'.$result['image']; ?>" alt="Card image cap">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $result['category'];?></h5>
                                <p class="card-text"><?php echo $result['title'];?></p>
                                 <a href="<?php echo $result['url'] ?>" class="btn btn-primary" target='_blank'>View</a>
                            </div>
                        </div>
                    </div>
                    <?php }?>
                </div>
            
        </div>
    </div>
</section>

<?php include('../footer.php'); ?>