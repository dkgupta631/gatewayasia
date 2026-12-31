<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Banners'",$link);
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

 $m_id='';
  $heading ='';
  $m_amount = '';
  $s_amount='';
  $description='';
  $b_name='';
  $b_url='';
  $button_text = "Save Information";
  $form_url = WEB_URL . "membership_settings/manage_membership.php";
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $hval = 0;
  if(isset($_POST['heading'])){
    if($_POST['m_id'] == ''){   
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Banners'",$link);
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
      $description=json_encode($_POST['description']);
    //$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
      $sql="INSERT INTO `manage_memberships`(`heading`,`m_amount`,`s_amount`,`description`,`b_name`,`b_url`) VALUES ('$_POST[heading]','$_POST[m_amount]','$_POST[s_amount]','$description','$_POST[b_name]','$_POST[b_url]')";
    //   echo $sql;die();
     $query= mysql_query($sql, $link) or die(mysql_error($link));
      mysql_close($link);
      if($query){
        $msg="Added successfully";
        $url = WEB_URL . 'membership_settings/manage_membership.php';
        header("Location: $url");
    }else{
      $msg="Cannot add";
      $url = WEB_URL . 'membership_settings/manage_membership.php';
      header("Location: $url");
    }
    } else{  
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Banners'",$link);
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
      $description=json_encode($_POST['description']);
      $sqlupdate="UPDATE manage_memberships SET heading='$_POST[heading]', m_amount='$_POST[m_amount]', s_amount='$_POST[s_amount]', b_name='$_POST[b_name]', b_url ='$_POST[b_url]',description='$description' WHERE id='$_POST[m_id]'";
      // echo $sqlupdate;die();
      
      $query= mysql_query($sqlupdate,$link) or die(mysql_error($link)) ;

      mysql_close($link);
      if($query){
          $msg="Updated successfully";
          $url = WEB_URL . 'membership_settings/manage_membership.php';
          header("Location: $url");
      }else{
        $msg="Cannot update";
        $url = WEB_URL . 'membership_settings/manage_membership.php';
        header("Location: $url");
      }
     
      /*echo "<script>alert('Update Successfully');</script>";*/
    }
  }
  
  if(isset($_GET['m_id']) && $_GET['m_id'] != ''){
    $result = mysql_query("SELECT * from manage_memberships where id='$_GET[m_id]'",$link);
    
    if($row = mysql_fetch_array($result)){
        $m_id=$row['id'];
      $heading = $row['heading'];
      $m_amount=$row['m_amount'];
      $s_amount=$row['s_amount'];
        $b_name=$row['b_name'];
        $description=json_decode($row['description']);
        $b_url=$row['b_url'];
      $is_active=$row['is_active'];
      if($row['banner_image'] != ''){
        $image_emp = WEB_URL . 'img/upload/' . $row['banner_image'];
        $img_track = $row['banner_image'];
      }

      $button_text = "Update Information";
      $form_url = WEB_URL . "membership_settings/manage_membership.php?m_id=".$_GET['m_id'];
     
    }
      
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
  if(isset($_GET['delid'])){
    $sqlupdate="UPDATE manage_memberships SET status='inactive' Where id='$_GET[delid]'";
    // echo $sqlupdate;die();
    
    $query= mysql_query($sqlupdate,$link) or die(mysql_error($link)) ;

    mysql_close($link);
    if($query){
        $msg='Deleted successfully';
    $url = WEB_URL . 'membership_settings/manage_membership.php';
    header("Location: $url");
    }else{
        $msg='Deleted successfully';
        $url = WEB_URL . 'membership_settings/manage_membership.php';
        header("Location: $url");
    }
    
  } 
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1> Membership Setup </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Membership Setup</li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
      <span style="color: red;">
                    <?php echo $msg; ?>
                </span>
        <h3 class="box-title">Membership Management Form</h3>
      </div>
      <form  action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
      <input type="hidden" value='<?php echo $m_id; ?>' name="m_id">
        <div class="box-body">

          <div class="form-group">
            <label for="banner_caption">Heading :</label>
            <input type="text" name="heading" id="banner_caption" value="<?php echo $heading; ?>" class="form-control" required/>
          </div>

          <div class="form-group">
            <label for="banner_caption">Main Amount :</label>
            <input type="text" name="m_amount" id="banner_caption" value="<?php echo $m_amount; ?>" class="form-control" required />
          </div>

          <div class="form-group">
            <label for="banner_caption">Sub AMount :</label>
            <input type="text" name="s_amount" id="banner_caption" value="<?php echo $s_amount; ?>" class="form-control" required />
          </div>

          <div class="form-group">
            <label for="banner_caption">Button Name :</label>
            <input type="text" name="b_name" id="banner_caption" value="<?php echo $b_name; ?>" class="form-control" required />
          </div>

          <div class="form-group">
            <label for="banner_caption">Button Url :</label>
            <input type="text" name="b_url" id="banner_caption" value="<?php echo $b_url; ?>" class="form-control" required/>
          </div>

          <div class="form-group" id='description_div'>
            <label for="banner_caption">Description :</label><button type="button" class="btn btn-primary" id='row_adder'>Add Row</button>
            <?php if(($description!='')){
                for($k=0; gw_num($k)<gw_count($description); $k++){
                    echo ' <input type="text" name="description[]" id="banner_caption" value="'.$description[$k].'" class="form-control"/>';
                }
            }
            else{
                    echo '<input type="text" name="description[]" id="banner_caption" class="form-control" required/>';
                }
            ?>
            
          </div>

          <div class="form-group buttonrightclass">
            <input type="submit" name="submit" class="btn btn-primary  ouis ppp" value="<?php echo $button_text; ?>"/>
          </div>
        </div>
        <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
      </form>
      
      <!-- /.box-body -->
      <!-- Main content -->
      <section class="content">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Manage Membership</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                  <tr>
                      <th>Sl No</th>
                    <th>Heading</th>
                    <th>Amount</th>
                    <th>Details</th>
                    <th>Button Name</th>
                    <th>Button Link</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                <?php 
                    $data=mysql_query('SELECT * FROM manage_memberships WHERE status="active"', $link);
                    $k=1;
                    while($result=mysql_fetch_array($data)){
                  ?>
                  <tr>
                      <td><?php echo $k++; ?></td>
                      <td><?php echo $result['heading']; ?></td>
                      <td><?php echo $result['m_amount'].".".$result['s_amount']; ?></td>
                      <td><?php  $des= json_decode($result['description']); 
                        for($i=0; gw_num($i)<gw_count($des); $i++){
                            echo $des[$i]. ",";
                        }
                      ?></td>
                      <td><?php echo $result['b_name']; ?></td>
                      <td><?php echo $result['b_url']; ?></td>
                      <td><a href="<?php echo WEB_URL.'membership_settings/manage_membership.php?m_id='.$result['id']; ?>" class="btn btn-warning" data-original-title="Edit"><i class="fa fa-pencil"></i></a>  
                          <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteBanner(<?php echo $result['id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                        </td>
                  </tr>
                  <?php }?>
                   
                </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
<script type="text/javascript">
  function deleteBanner(Id){
    var iAnswer = confirm("Are you sure you want to delete this Banner?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL;?>membership_settings/manage_membership.php?delid=' + Id;
    }
  }
  </script>

  <script>
      $(document).ready(function () {
          $(document).on("click", "#row_adder", function () {
              $("#description_div").append('<input type="text" name="description[]" class="form-control">');
          });
      });
  </script>
<?php include('../footer.php'); ?>