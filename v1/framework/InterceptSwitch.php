<?php
require url_config . 'framework/controller/adminController.php';
require url_config . 'framework/controller/ContactController.php';
require url_config . 'framework/controller/QuoteController.php';
require url_config . 'framework/controller/DashboardController.php';

class Interceptor
{
    public function __construct()
    {
    }

    public function common($endPoint, $data = null)
    {
        $adminController = new AdminController();
        switch ($endPoint) {
            case 'login':
                return $adminController->login($data);
            case 'register':
                return $adminController->registerNewUser($data);
            case 'forgot-password':
                return $adminController->forgotPassword($data);
            case 'verify-otp':
                return $adminController->verifyOtp($data);
            case 'send-mail':
                return $adminController->sendMail($data);
            case 'contact-create':
                return (new ContactController())->create($data);
            case 'quote-create':
                return (new QuoteController())->create($data);
            default:
                return getResponseStatusMessages(203);
        }
    }

    public function user($endPoint, $data = null)
    {
        $admController = new AdminController();
        switch ($endPoint) {
            case 'get-user-by-id':
                return $admController->getUserById();
            case 'update-profile':
                return $admController->updateProfile($data);
            case 'get-profile':
                return $admController->getUserProfile($data);
            case 'is_verified':
                return $admController->isUserVerified($data);
            case 'change-password':
                return $admController->Changepassword($data);
            default:
                return getResponseStatusMessages(203);
        }
    }

    public function contact($endPoint, $data = null)
    {
        $ctrl = new ContactController();
        switch ($endPoint) {
            case 'contact-list':
                return $ctrl->list($data);
            case 'contact-get':
                return $ctrl->getById($data);
            case 'contact-update':
                return $ctrl->update($data);
            case 'contact-delete':
                return $ctrl->delete($data);
            default:
                return getResponseStatusMessages(203);
        }
    }

    public function quote($endPoint, $data = null)
    {
        $ctrl = new QuoteController();
        switch ($endPoint) {
            case 'quote-list':
                return $ctrl->list($data);
            case 'quote-get':
                return $ctrl->getById($data);
            case 'quote-update':
                return $ctrl->update($data);
            case 'quote-delete':
                return $ctrl->delete($data);
            default:
                return getResponseStatusMessages(203);
        }
    }

    public function Technician($endPoint, $data = null)
    {
        return getResponseStatusMessages(203);
    }

    public function admin($endPoint, $data = null)
    {
        if ($endPoint === 'get-dashboard-analytics') {
            return (new DashboardController())->getAnalytics($data);
        }
        if (strpos($endPoint, 'contact-') === 0) {
            return $this->contact($endPoint, $data);
        }
        if (strpos($endPoint, 'quote-') === 0) {
            return $this->quote($endPoint, $data);
        }
        return getResponseStatusMessages(203);
    }

    function __destruct()
    {
        session_unset();
    }
}
