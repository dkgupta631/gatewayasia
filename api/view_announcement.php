<?php require_once __DIR__ . '/../php_compat.php';

include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");


                            $id = $_POST['id'];
                             
                                if(empty($id)){
                                    $msg = "ID is required ";
                                    echo api_json([],$msg);
                                    die();
                                 }
                                 
                                 
                    $data=mysql_query("SELECT * FROM announcements WHERE id='$id'", $link);
                    $i=1;
                    while($result=mysql_fetch_array($data)){
                      $group=$result['group_name'];
                      $user= $result['user'];
                      $dat = $result;
                      if($user=='all'){
                        $row= mysql_query("SELECT * FROM tbl_call_checklist WHERE checklist__email IS NOT NULL ", $link);
                        $i=1;
                        while($results=mysql_fetch_array($row)){
                            $dc[] = $results;
                        }
                      }else if($user=='staff'){
                   $row= mysql_query("SELECT * FROM staff WHERE s_email IS NOT NULL ", $link);
                   $i=1;
                   while($results=mysql_fetch_array($row)){
                      $dc[] = $results;
                   }
                   
                }else if($user=='group'){ 
                    $row= mysql_query("SELECT * FROM tbl_call_checklist WHERE group_name='$group' ", $link);
                    $i=1;
                    while($results=mysql_fetch_array($row)){
                       $dc[] = $results; 
                    }
                    }
          
                    }
                    
                    $dac = [
                        'first' => $dat,
                        'second' => $dc
                        
                        ];
                    
                    if($dat){
                        echo api_json($dac);
                        die();
                    }else{
                        echo api_json("","No data found");
                    }
                    
                    
                    
                    
                    