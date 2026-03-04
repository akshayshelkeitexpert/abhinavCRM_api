<?php
// var_dump();die;
// echo json_encode("admin controller 1");

require url_config.'framework/model/Admin/AdminModel.php' ;
// require url_config.'helper/statusCode.php' ;
// echo json_encode("admin controller 2");
class AdminController
{

    public function login($data)
    {
        
        
        $db = new AdminModelApplication("common");

        $DBresponse = $db->getUserData($data);

        // echo json_encode($DBresponse);die;
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "User logged in success", $DBresponse->user_data);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Invalid Username or Password");
        }
        return $this->response;
    }


    
    public function registerNewUser($data)
    {
        // var_dump($data);die;    
        $db = new AdminModelApplication("common");
        $DBresponse = $db->registerNewUser($data);
        // echo json_encode($DBresponse);die;
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200,"User Registration success", $DBresponse->respData);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, $DBresponse->message);
        }
        return $this->response;
    }

    
    
    public function sendMail($data)
    {
        // var_dump($data);die;    
        $db = new AdminModelApplication("common");
        $DBresponse = $db->sendMail($data);
        // echo json_encode($DBresponse);die;
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200,$DBresponse->message, null);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, $DBresponse->message);
        }
        return $this->response;
    }
    
    
    public function verifyOtp($data)
    {
        // var_dump($data);die;    
        $db = new AdminModelApplication("common");
        $DBresponse = $db->verifyOtp($data);
        // echo json_encode($DBresponse);die;
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200,"OTP verification success");
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, $DBresponse->message);
        }
        return $this->response;
    }



    public function forgotPassword($data)
    {
        // var_dump($data);die;    
        $db = new AdminModelApplication("common");
        $DBresponse = $db->forgotPassword($data);
        // echo json_encode($DBresponse);die;
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, $DBresponse->message, $DBresponse->data);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, $DBresponse->message);
        }
        return $this->response;
    }

    public function  getUserById()
    {
        // echo json_encode($_SESSION["USER_ID"]);die;
        $db = new AdminModelApplication();
        $DBresponse = $db->getUserById();
        // var_dump($DBresponse->respData);die;
        // echo json_encode($_SESSION["USER_ID"]);die;
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Profile data got  Sucessfully...", $DBresponse->respData);
            // var_dump($this->response);die;
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while Updating Profile , try again");
        }
        return $this->response;
    }
    public function updateProfile($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->updateProfileApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "User Profile Updated Sucessfully..!");
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(304, $DBresponse->message);
        }
        return $this->response;
    }
    
    public function getUserProfile($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->getUserProfile($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "User Profile got Sucessfully..!",$DBresponse->respData);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(304, $DBresponse->message);
        }
        return $this->response;
    }
    
    public function isUserVerified($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->isUserVerified($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "User Profile got Sucessfully..!",$DBresponse->respData);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(304, $DBresponse->message);
        }
        return $this->response;
    }
    
    

    public function addTechnician($data)
    {

        $db = new AdminModelApplication();

        $DBresponse = $db->addTechnicianApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Technician Added Success");
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while adding technician , try again");
        }
        return $this->response;
    }

    public function getTechnicianList()
    {
        $db = new AdminModelApplication();
        // var_dump("hello");die;
        $DBresponse = $db->getTechnicianListApplication();
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "technician list got success", $DBresponse->respData);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while adding technician , try again");
        }
        return $this->response;
    }

    public function getAllUsersList()
    {
        $db = new AdminModelApplication();
        // var_dump("hello");die;
        $DBresponse = $db->getAllUsersList();
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Users list got success", $DBresponse->respData);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while adding technician , try again");
        }
        return $this->response;
    }

    

    public function DeleteTechnician($data)
    {
        $db = new AdminModelApplication();
        // var_dump("hello");die;

        $DBresponse = $db->deleteTechnicianApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "technician Sucessfully Deleted..!");
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while Deleting technician , try again");
        }
        return $this->response;
    }
    
    public function deleteUser($data)
    {
        $db = new AdminModelApplication();

        $DBresponse = $db->deleteUser($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "User Sucessfully Deleted..!");
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while Deleting user , try again");
        }
        return $this->response;
    }
    

    public function DeleteComplaint($data)
    {
        $db = new AdminModelApplication();
        //var_dump("hello");die;

        $DBresponse = $db->DeleteComplaintApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Complaint Sucessfully Deleted..!");
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while Deleting Complaint , try again");
        }
        return $this->response;
    }

    public function UpdateTechnician($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->updateTechnicianApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, $DBresponse->message);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(304, $DBresponse->message);
        }
        return $this->response;
    }

    public function changeSecurity($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->changeSecurity($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "settings updated Sucessfully..!");
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(304, $DBresponse->message);
        }
        return $this->response;
    }
    
    

    public function updateUserRole($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->updateUserRole($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Role Updated Success");
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(304, $DBresponse->message);
        }
        return $this->response;
    }

    

    public function AddSolution($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->addSolutionApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Add Solution Sucessfully..!");
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(304, $DBresponse->message);
        }
        return $this->response;
    }


    public function getCompanyList()
    {
        $db = new AdminModelApplication();
        // var_dump("hello");die;
        $DBresponse = $db->getCompanyListApplication();
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, " list got success", $DBresponse->respData);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while Showing , try again");
        }
        return $this->response;
    }

    public function getExcelData($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->getExcelDataApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, $DBresponse->respData);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(304, $DBresponse->message);
        }
        return $this->response;
    }


    public function addComplaint($data)
    {
        $db = new AdminModelApplication();

        $DBresponse = $db->addComplaintApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Lead Added Successfull");
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while adding technician , try again");
        }
        return $this->response;
    }
    public function UpdateComplaint($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->updateComplaintApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Lead Updated Sucessfully..!");
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(304, $DBresponse->message);
        }
        return $this->response;
    }
    
    public function UpdateComplaintStatus($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->addSolutionApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Status Updated Sucessfully..!");
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(304, $DBresponse->message);
        }
        return $this->response;
    }

    

    public function Changepassword($data)
    {
        $db = new AdminModelApplication();

        $DBresponse = $db->ChangepasswordApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, $DBresponse->message);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(304, "Please check Old Password mistmatch ! Try Again");
        }
        return $this->response;
    }

    public function getComplaintList()
    {
        $db = new AdminModelApplication();
        //var_dump("hello");die;
        $DBresponse = $db->getComplaintListApplication();
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Complaint list got success", $DBresponse->respData);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while showing List , try again");
        }
        return $this->response;
    }

    public function getCurrentcomplaintList($data=null)
    {
        $db = new AdminModelApplication();
        //var_dump("hello");die;
        $DBresponse = $db->getCurrentComplaintListApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Current Complaint list got success", $DBresponse->respData);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while showing List , try again");
        }
        return $this->response;
    }

    
    public function getReportFilter($data=null)
    {
        $db = new AdminModelApplication();
        //var_dump("hello");die;
        $DBresponse = $db->getReportFilter($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Current report list got success", $DBresponse->respData);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while showing List , try again");
        }
        return $this->response;
    }
    
    
    
    public function getComplaintListByTechnicianIdApplication($data=null)
    {
        $db = new AdminModelApplication();
        //var_dump("hello");die;
        $DBresponse = $db->getComplaintListByTechnicianIdApplication($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Current Complaint list got success", $DBresponse->respData);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while showing List , try again");
        }
        return $this->response;
    }
    
    
    public function getTechicianById($data=null)
    {
        $db = new AdminModelApplication();
        //var_dump("hello");die;
        $DBresponse = $db->getTechicianById($data);
        if ($DBresponse->status) {
            $this->response = getResponseStatusMessages(200, "Current Technician got success", $DBresponse->respData);
            return $this->response;
        } else {
            $this->response = getResponseStatusMessages(404, "Error while showing data , try again");
        }
        return $this->response;
    }
    
}
