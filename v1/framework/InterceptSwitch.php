<?php



require url_config . 'framework/controller/adminController.php';

// echo json_encode("Intercept switch");

// require url_config.'framework/controller/TechnicianController.php' ;


class Interceptor
{

    public function __construct()
    {
    }



    public function common($endPoint, $data = NULL)
    {


        $adminController = new AdminController();
        switch ($endPoint) {
            case 'login': {
                    $response = $adminController->login($data);
                    break;
                }
            case 'forgot-password': {
                    $response = $adminController->forgotPassword($data);
                    break;
                }
            case 'register': {
                    $response = $adminController->registerNewUser($data);
                    break;
                }

            case 'send-mail': {
                    $response = $adminController->sendMail($data);
                    break;
                }

            case 'verify-otp': {
                    $response = $adminController->verifyOtp($data);
                    break;
                }

            default: {
                    $response = getResponseStatusMessages(203);
                    break;
                }
        }
        return $response;
    }


    public function user($endPoint, $data = NULL)
    {
        //var_dump(($data));die;
        // echo json_encode($endPoint);die;
        $admController = new AdminController();
        // echo json_encode($admController);die;
        // $userController = new UserController();
        // echo json_encode($admController);die;

        switch ($endPoint) {
            case 'get-user-by-id': {
                    $response = $admController->getUserById();
                    break;
                }
            case 'update-profile': {
                    $response = $admController->updateProfile($data);
                    break;
                }

            case 'get-profile': {
                    $response = $admController->getUserProfile($data);
                    break;
                }

            case 'is_verified': {
                    // echo json_encode('dsdsds');die;
                    $response = $admController->isUserVerified($data);
                    break;
                }


            case 'change-password': {
                    $response = $admController->Changepassword($data);
                    break;
                }

                // case 'book-product': {
                //         $response = $userController->bookProduct($data);
                //         break;
                //     }

                // case 'get-cart-items': {
                //         $response = $userController->getCartItemsByUserId();
                //         break;
                //     }

            default: {
                    $response = getResponseStatusMessages(203);
                    break;
                }
        }
        return $response;
    }



    public function Technician($endPoint, $data = NULL)
    {
        switch ($endPoint) {
            case '': {
                }
        }
    }


    public function admin($endPoint, $data = NULL)
    {
        $admController = new AdminController();
        $response = null;
        switch ($endPoint) {

            case 'add-technician': {
                    $response = $admController->addTechnician($data);
                    break;
                }
            case 'get-technician-list': {
                    $response = $admController->getTechnicianList();
                    break;
                }
            case 'delete-technician': {
                    // echo json_encode($data);die;
                    $response = $admController->DeleteTechnician($data);
                    break;
                }

            case 'delete-user': {
                    // echo json_encode($data);die;
                    $response = $admController->deleteUser($data);
                    break;
                }

            case 'add-complaint': {
                    // echo json_encode();die;
                    $response = $admController->addComplaint($data);
                    break;
                }
            case 'update-technician': {
                    $response = $admController->UpdateTechnician($data);
                    break;
                }
            case 'change-security': {
                    $response = $admController->changeSecurity($data);
                    break;
                }



            case 'get-all-users-list': {
                    $response = $admController->getAllUsersList($data);
                    break;
                }

            case 'update-user-role': {
                    $response = $admController->updateUserRole($data);
                    break;
                }


            case 'get-complaint-list': {
                    $response = $admController->getComplaintList($data);
                    break;
                }
            case 'current-complaint-list': {
                    $response = $admController->getCurrentcomplaintList($data);
                    break;
                }

            case 'get-report-filter': {
                    $response = $admController->getReportFilter($data);
                    break;
                }

            case 'get-complaint-by-id': {
                    $response = $admController->getCurrentcomplaintList($data);
                    break;
                }

            case 'get-leads-by-technician-id': {
                    $response = $admController->getComplaintListByTechnicianIdApplication($data);
                    break;
                }

            case 'get-technician-by-id': {
                    $response = $admController->getTechicianById($data);
                    break;
                }

            case 'delete-complaint': {
                    $response = $admController->DeleteComplaint($data);
                    break;
                }
            case 'update-complaint': {
                    $response = $admController->UpdateComplaint($data);
                    break;
                }

            case 'update-complaint-status': {
                    $response = $admController->UpdateComplaintStatus($data);
                    break;
                }

            case 'add-solution': {
                    $response = $admController->AddSolution($data);
                    break;
                }
            case 'get-excel-sheet': {
                    $response = $admController->getExcelData($data);
                    break;
                }
            case 'get-company-list': {
                    $response = $admController->getCompanyList($data);
                    break;
                }

            default: {
                }
        }

        return $response;
    }

    function __destruct()
    {
        session_unset();
    }
}
