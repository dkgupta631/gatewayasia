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
                         
                         
                          $resulting = mysql_query("SELECT * FROM documents WHERE doc_id='$id'",$link);
                          $rowcheck = mysql_fetch_array($resulting);
                          $rowcheck['img'] = WEB_URL . 'img/upload/' . $rowcheck['att_doc'];
                         if($rowcheck){
                          echo api_json($rowcheck);
                          die();
                        }else{
                        echo api_json("","No data found");
                        }