<?php
// include($_SERVER["DOCUMENT_ROOT"] . ''.url_config.'helper/statusCode.php' ;
// include(url_config.'includes/header.php' ;
// echo json_encode('Authorization 1');
// require url_config.'helper/helper.php' ;
// echo json_encode('Authorization 2');

class Auth
{
    function __construct()
    {
    }

    
    public function _isEndPointAccessibleFor($Methods, $AuthArray)
    {
        
        $endPoint = $Methods[count($Methods) - 1];
        $methodType = $AuthArray["requestMethod"];
        $headers = $AuthArray["headers"];
        
        // echo json_encode($headers);
        
        $arrPublicAPis = [
            'POST' => ['forgot-password','login','register','send-mail','verify-otp']
        ];
        
        // echo json_encode(in_array($endPoint, $arrPublicAPis[$methodType]));die;
        
        $arrAdminAPis = [
            'GET' => ['get-technician-list','get-complaint-list','current-complaint-list','get-company-list',"get-all-users-list"],
            'POST' => ['add-technician','add-complaint','get-excel-sheet','get-complaint-by-id','get-report-filter','get-technician-by-id','delete-complaint','delete-user','delete-technician','get-leads-by-technician-id'],
            'DELETE' => [],
            'PUT' => ['update-technician','update-complaint','change-security','update-complaint-status','add-solution','update-user-role']
        ];

        $arrTechnicianAPis = [
            'GET' => [],
            'POST' => [],
            'DELETE' => [],
            'PUT' => []
        ];
        $arrUser = [
            'GET' => ['get-user-by-id','get-profile','is_verified'],
            'POST' => [],
            'DELETE' => [],
            'PUT' => ['update-profile','change-password']
        ];
        $arrCustomerAPis =[
                'GET' => [],
                'POST' => [],
                'DELETE' => [],
                'PUT' => []
        ];
    // echo json_encode([array_key_exists($methodType, $arrPublicAPis),$Methods,$Methods[count($Methods) - 1], $endPoint, $arrPublicAPis[$methodType]]);die;

    if (array_key_exists($methodType, $arrAdminAPis) && in_array($endPoint, $arrAdminAPis[$methodType])) {
        //check admin apis need admin authentication
        return (object) ["status" => $this->headerAuth($headers) ? TRUE:FALSE ,"message" => "Invalid Authorization Key" ,"apiAccess" => $endPoint, "methodAccess" => "admin"];
    } 
    else if (array_key_exists($methodType, $arrUser) && in_array($endPoint, $arrUser[$methodType])) {
        //check user apis need user authentication
        return (object) ["status" => $this->headerAuth($headers) ? TRUE:FALSE ,"message" => "Invalid Authorization Key" , "apiAccess" => $endPoint, "methodAccess" => "user"];
    } 
    else if(array_key_exists($methodType, $arrPublicAPis) && in_array($endPoint, $arrPublicAPis[$methodType])) {
        // check public apis not need authorization
        return (object) ["status" => TRUE, "apiAccess" => $endPoint, "methodAccess" => "common"];
    }
     else{
        return (object) ["status" => FALSE, "message" => "Invalid request uri type"];
    }
}

private function headerAuth($headers)
{
    //     echo json_encode($headers);
    // die;
     $helperObj = new helper();
    //  $key = $headers["authkey"];//local
     $key = $headers["Authkey"];//live
     
        
     $r = $helperObj->validateToken($key);
     return  $r ? TRUE : FALSE;
         
    //  if(isset($headers["authkey"]))
    //  {  
    //  $key = $headers["authkey"];
    //  $r = $helperObj->validateToken($key);
    //  return  $r ? TRUE : FALSE;
    //      }
    //   else{
    //       return false;
    //     }
}

}

?>