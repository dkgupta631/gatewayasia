<?php require_once __DIR__ . '/../../php_compat.php';
class Admin {
    // database connection and table name
    private $conn;
    private $table_name = "tblsuper_admin";
 
    // object properties
    // public $id;
    // public $first_name;
    // public $last_name;
    // public $mobile;
    // public $email;
    // public $password;
    // public $reset_code;
    // public $profile_img;
    // public $document;
    // public $address;
    // public $birth_date;
    // public $gender;
    // public $confirm;
    // public $created_at;
    // public $updated_at;
    // public $fcm_token;
 
    // constructor with $db as database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // View All Customers
    // function view_all() {
    //     $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
    //     $stmt = $this->conn->prepare($query);
    //     $stmt->execute();
     
    //     return $stmt;
    // }
    
    function authenticationcheck($userid,$authentcode){
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = ? AND authentication_code = ? ";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $userid);
        $stmt->bindParam(2, $authentcode);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row){
            return TRUE;
        } else{
            return FALSE;
        }
    }
    
     function usernamecheck($username) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = ? ";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $username);
        
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row){
            return TRUE;
        } else{
            return FALSE;
        }
    }

    function signinadmin($username,$password) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = ? AND password = ? ";
        $stmt = $this->conn->prepare( $query );
        $stmt->bindParam(1, $username);
        $stmt->bindParam(2, $password);
        
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row;
    }
    
    function updateauthenticationcode($userid){
        $this->authenicationcode= $this->generateauthenticationcode();
        $query = "UPDATE " . $this->table_name . " SET authentication_code=:authcode WHERE user_id = :userid";
         $stmt = $this->conn->prepare($query);
         $stmt->bindParam(":authcode", $this->authenicationcode);
        $stmt->bindParam(":userid", $userid);
       
        $stmt->execute();
        return $this->authenicationcode;
    }
    
    function get_all_leads($leadname,$mobile,$agentname) {
        
        if($leadname!="" || $mobile!="" || $agentname!=""){
            $likequery=" WHERE ";    
           if($leadname!=""){
               $likequery.= "a.checklist_name LIKE '%".$leadname."%'";
           } 
           if($leadname!="" && $mobile!=""){
               $likequery.= " OR a.checklist_contact_no LIKE '%".$mobile."%'";
           }else if($mobile!=""){
                $likequery.= "a.checklist_contact_no LIKE '%".$mobile."%'";
           }
           
           if(($leadname!="" || $mobile!="") && $agentname!=""){
               $likequery.= " OR b.floor_no LIKE '%".$agentname."%'";
           }else if($agentname!=""){
               $likequery.= "b.floor_no LIKE '%".$agentname."%'";
           }
           
        }else{
            $likequery="";
        }
      
       $query = "SELECT a.*,b.floor_no as agentname FROM tbl_call_checklist as a LEFT JOIN tbl_add_agency as b ON a.agency=b.fid ".$likequery." order by a.call_checklist_id desc";
        $stmt = $this->conn->prepare($query);
       
       
       
        $stmt->execute();
        //$row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $stmt;
    }
    
    function getleaddetails($leadid) {
        $query = "SELECT a.*,b.floor_no as agentname,c.e_name as employeename FROM tbl_call_checklist as a LEFT JOIN tbl_add_agency as b ON a.agency=b.fid LEFT JOIN tbl_add_employee as c ON a.employee=c.eid WHERE a.call_checklist_id= ?";
        $stmt = $this->conn->prepare($query);
       $stmt->bindParam(1, $leadid);
        
        
        
        $stmt->execute();
        //$row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $stmt;
    }
    
    function getleadhistorydetails($leadhisid) {
        $query = "SELECT a.*,b.*,c.floor_no as agentname,d.e_name,e.unit_no FROM tbl_checklist_history as a LEFT JOIN tbl_call_checklist as b ON b.call_checklist_id=a.checklist_forin_id LEFT JOIN tbl_add_agency as c ON b.agency=c.fid LEFT JOIN tbl_add_employee as d ON b.employee=d.eid LEFT JOIN tbl_add_unit as e ON a.history_unit=e.uid  WHERE a.checlist_his_id= ?";
        $stmt = $this->conn->prepare($query);
       $stmt->bindParam(1, $leadhisid);
        
        
        
        $stmt->execute();
        //$row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $stmt;
    }
    
    function get_all_leadhistory($leadid) {
        
        
      
       $query = "SELECT a.* FROM tbl_checklist_history a where a.checklist_forin_id= ? ";
        $stmt = $this->conn->prepare($query);
       $stmt->bindParam(1, $leadid);
       
       
        $stmt->execute();
        //$row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $stmt;
    }
    
    function get_all_stagelist($leadhisid) {
        
        
      
       $query = "SELECT a.*,b.his_cat_code,b.his_cat_name,c.l_cat_name FROM tb_stage_detail_custom a LEFT JOIN tbl_main_category_lead_history b ON b.his_cat_id=a.main_stage_id LEFT JOIN tbl_lowerlevel_lead_category c ON c.l_cat_id=a.substage_id where a.history_id= ? ";
        $stmt = $this->conn->prepare($query);
       $stmt->bindParam(1, $leadhisid);
       
       
        $stmt->execute();
        //$row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $stmt;
    }
    
    function get_single_stage_details($stage_id) {
        
        
      
       $query = "SELECT a.*,b.his_cat_code,b.his_cat_name,c.l_cat_name FROM tb_stage_detail_custom a LEFT JOIN tbl_main_category_lead_history b ON b.his_cat_id=a.main_stage_id LEFT JOIN tbl_lowerlevel_lead_category c ON c.l_cat_id=a.substage_id where a.detail_table_id= ? ";
        $stmt = $this->conn->prepare($query);
       $stmt->bindParam(1, $stage_id);
       
       
        $stmt->execute();
        //$row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $stmt;
    }
    
    function get_callplan_with_type_id($module_type,$module_id) {
        
        
      
       $query = "SELECT a.*,b.type_name FROM tbl_call_plan a LEFT JOIN tbl_call_plan_type b ON b.type_id = a.call_plan_type where a.call_plan_flag_choose= ? AND a.call_plan_checklist_id = ? ORDER BY a.call_plan_id DESC";
        $stmt = $this->conn->prepare($query);
       $stmt->bindParam(1, $module_type);
       $stmt->bindParam(2, $module_id);
       
       
        $stmt->execute();
        //$row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $stmt;
    }
    
    function generateauthenticationcode(){
        
        
        $digits_needed=8;

        $random_number=''; // set up a blank string
        
        $count=0;
        
        while ( gw_rel($count , '<',  $digits_needed) ) {
            $random_digit = mt_rand(0, 9);
            
            $random_number .= $random_digit;
            $count++;
        }
        
        return $random_number;
        
        
    }
 
   
        
        function apply_funding() {


$this->created_at=gw_date("Y-m-d H:i:s");

       $query = "SELECT finance_id FROM tbl_apply_fund ORDER BY finance_id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
             $count = $stmt->rowCount();
        if(gw_num($count)==0)
        {
           $this->loan_code='#TKAF001';  
        }
        else
        {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){

         extract($row);
    $this->lastid=gw_num($finance_id)+1;
     $this->loan_code='#TKAF00'.$this->lastid;
                }
        }
        
       // $row = $stmt->fetch(PDO::FETCH_ASSOC);
       

    $insquery = "INSERT INTO tbl_apply_fund SET loan_code=:loan_code,customer_id=:user_id, loan_type=:loan_type, loan_amount=:loan_amount,email=:email_detail,country_code=:country_code,contactno=:contact_detail,loan_status=:invest_status,loan_document=:document_attach,created_date=:created_at";
        $insstmt = $this->conn->prepare($insquery);
        // bind values
    $insstmt->bindParam(":loan_code", $this->loan_code);
    $insstmt->bindParam(":user_id", $this->user_id);
    $insstmt->bindParam(":loan_type", $this->loan_type);
    $insstmt->bindParam(":loan_amount", $this->loan_amount);

    $insstmt->bindParam(":email_detail", $this->email_id);
    $insstmt->bindParam(":country_code", $this->country_code);
     $insstmt->bindParam(":contact_detail", $this->mobile);
    $insstmt->bindParam(":invest_status", $this->invest_status);
    $insstmt->bindParam(":document_attach", $this->document_attach);   
    $insstmt->bindParam(":created_at", $this->created_at);
        // $insstmt->execute();

         if($insstmt->execute()){
        $last_id = $this->conn->lastInsertId();
         return $last_id;
        }
      
 
    }
    
    
    
     function get_all_complaint_list( $date ) {
        
        if($date!=""){
            $likequery=" WHERE ";    
           
               $likequery.= "a.c_date ='".$date."'";
          
           
        }else{
            $likequery="";
        }
      
       $query = "SELECT a.*,b.unit_no as unitname,d.floor_no as floorname,e.name as builldingname FROM tbl_add_complain as a LEFT JOIN tbl_add_unit as b ON a.c_un=b.uid LEFT JOIN tbl_building_floor as c ON a.c_floor_id=c.building_floor_id LEFT JOIN tbl_add_floor as d ON c.floor_id=d.fid LEFT JOIN tbl_add_building_info as e ON a.complex_id=e.bldid ".$likequery." order by a.complain_id desc";
        $stmt = $this->conn->prepare($query);
       
       
       
        $stmt->execute();
        //$row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $stmt;
    }
    
    function get_single_complaint_details( $complaintid ) {
        
       $query = "SELECT a.*,b.unit_no as unitname,d.floor_no as floorname,e.name as builldingname FROM tbl_add_complain as a LEFT JOIN tbl_add_unit as b ON a.c_un=b.uid LEFT JOIN tbl_building_floor as c ON a.c_floor_id=c.building_floor_id LEFT JOIN tbl_add_floor as d ON c.floor_id=d.fid LEFT JOIN tbl_add_building_info as e ON a.complex_id=e.bldid WHERE a.complain_id='".$complaintid."'";
        $stmt = $this->conn->prepare($query);
       
       
       
        $stmt->execute();
        //$row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $stmt;
    }
    
}