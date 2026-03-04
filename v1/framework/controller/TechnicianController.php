<?php
// var_dump();die;


require url_config.'framework/model/User/UserModel.php' ;
require url_config.'helper/statusCode.php' ;

class UserController
{

    public function bookProduct($data)
    {
        $db = new UserModelApplication();
        $DBresponse = $db->bookProduct($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, $DBresponse->message);
        } else {
            $this->response = getResponseStatusMessages(304, "Please check Old Password mistmatch ! Try Again");
        }
        return $this->response;
    }

    
    public function getCartItemsByUserId()
    {
        $db = new UserModelApplication();
        $DBresponse = $db->getCartItemsByUserId();
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, $DBresponse->message,$DBresponse->cart_list);
        } else {
            $this->response = getResponseStatusMessages(304, "Please check Old Password mistmatch ! Try Again");
        }
        return $this->response;
    }


    
    
}
