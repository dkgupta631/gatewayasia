<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');



?>
 
            <?php
            $data=gw_explode('-', $_POST['checklistdate']);
           echo  $date=$data[2].'-'.$data[1].'-'.$data[0];
      $result = mysql_query("SELECT a.*,b.* FROM tbl_call_checklist as a left join   tbl_add_agency as b on b.fid=a.agency where a.agency='".$_POST['agentid']."' or a.checklist_contact_no='".$_POST['contact']."' or a.added_date='".$date."' ",$link);

        while($row = mysql_fetch_array($result)){
        
          
        ?>
            <tr>
              <!---<td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>-->
              <td>
                <?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?>
              </td>
             <td>
                <?php echo $row['floor_no']; ?>
               </td>
             <!--  <td>
                <?php echo $row['checklist_position']; ?>
               </td> -->
        
        <td><?php echo $row['checklist_contact_no']; ?></td>
              
         <td><?php echo $row['checklist__email']; ?></td>     

              

               <td  ><?php echo gw_date("d-m-Y", gw_strtotime($row['added_date'])); ?></td>
              
             
              <td>

                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/add_checklist.php?id='.$row['call_checklist_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
               
               

                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['call_checklist_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>

                      
               
              </td>  
             
            </tr>
            <?php }?>
         