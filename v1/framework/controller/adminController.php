<?php
require url_config . 'framework/model/Admin/AdminModel.php';

class AdminController
{
    public function login($data)
    {
        if ($data === null || !is_object($data)) {
            return getResponseStatusMessages(400, "Invalid request body");
        }
        $db = new AdminModelApplication("common");
        $DBresponse = $db->getUserData($data);
        if ($DBresponse->status) {
            return getResponseStatusMessages(200, "User logged in success", $DBresponse->user_data);
        }
        return getResponseStatusMessages(404, $DBresponse->message ?? "Invalid Username or Password");
    }

    public function registerNewUser($data)
    {
        $db = new AdminModelApplication("common");
        $DBresponse = $db->registerNewUser($data);
        if ($DBresponse->status) {
            return getResponseStatusMessages(200, "User Registration success", $DBresponse->respData);
        }
        return getResponseStatusMessages(404, $DBresponse->message ?? "Registration failed");
    }

    public function sendMail($data)
    {
        $db = new AdminModelApplication("common");
        $DBresponse = $db->sendMail($data);
        if ($DBresponse->status) {
            return getResponseStatusMessages(200, $DBresponse->message, null);
        }
        return getResponseStatusMessages(404, $DBresponse->message ?? "Failed");
    }

    public function verifyOtp($data)
    {
        $db = new AdminModelApplication("common");
        $DBresponse = $db->verifyOtp($data);
        if ($DBresponse->status) {
            return getResponseStatusMessages(200, "OTP verification success");
        }
        return getResponseStatusMessages(404, $DBresponse->message ?? "Failed");
    }

    public function forgotPassword($data)
    {
        $db = new AdminModelApplication("common");
        $DBresponse = $db->forgotPassword($data);
        if ($DBresponse->status) {
            return getResponseStatusMessages(200, $DBresponse->message, $DBresponse->data ?? null);
        }
        return getResponseStatusMessages(404, $DBresponse->message ?? "Failed");
    }

    public function getUserById()
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->getUserById();
        if ($DBresponse->status) {
            return getResponseStatusMessages(200, "Profile data got successfully", $DBresponse->respData);
        }
        return getResponseStatusMessages(404, "Error while fetching profile");
    }

    public function updateProfile($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->updateProfileApplication($data);
        if ($DBresponse->status) {
            return getResponseStatusMessages(200, "User Profile Updated successfully");
        }
        return getResponseStatusMessages(304, $DBresponse->message ?? "Update failed");
    }

    public function getUserProfile($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->getUserProfile($data);
        if ($DBresponse->status) {
            return getResponseStatusMessages(200, "User Profile got successfully", $DBresponse->respData);
        }
        return getResponseStatusMessages(304, $DBresponse->message ?? "Failed");
    }

    public function isUserVerified($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->isUserVerified($data);
        if ($DBresponse->status) {
            return getResponseStatusMessages(200, "User verified", $DBresponse->respData);
        }
        return getResponseStatusMessages(304, $DBresponse->message ?? "Failed");
    }

    public function Changepassword($data)
    {
        $db = new AdminModelApplication();
        $DBresponse = $db->ChangepasswordApplication($data);
        if ($DBresponse->status) {
            return getResponseStatusMessages(200, $DBresponse->message);
        }
        return getResponseStatusMessages(304, "Please check old password. Try again");
    }
}
