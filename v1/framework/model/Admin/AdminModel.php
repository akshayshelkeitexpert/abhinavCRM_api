<?php

// echo json_encode("admin model 1");
// require url_config.'includes/header.php' ;
// echo json_encode("admin model 2");
require url_config . 'includes/db/db_connect.php';
require url_config . 'helper/helper.php';
// echo json_encode('admin model 3');

require url_config . 'helper/MessagesGatewayHelper.php';
// require url_config.'helper/statusCode.php' ;
// session_start();


class AdminModelApplication
{

    private $con;
    private  $res;
    private $db;
    private $user_id;
    function __construct($methodAccess = NULL)
    {
        $this->db = new DB_CONNECT();
        $this->con = $this->db->connect();
        $this->res = (object) [];

        if ($methodAccess != "common") {
            $this->user_id = $_SESSION["USER_ID"];
        }
        // 
    }

    /** Return false if DB connection failed; sets $this->res and returns true otherwise */
    private function ensureConnection()
    {
        if (!$this->con instanceof \PDO) {
            $this->res->status = false;
            $this->res->message = 'Database connection failed';
            return false;
        }
        return true;
    }

    public function getUserById($id = null)
    {
        // echo json_encode($_SESSION["USER_ID"]);die;



        $sql = "select * from users where ";
        if ($id !== null) {
            $sql .= "user_id=$id";
        } else {
            $sql .= "user_id=$this->user_id";
            // echo json_encode($sql);
        }

        // echo json_encode($sql);die;

        $result = $this->con->prepare($sql);
        if ($result->execute()) {
            // $number_of_rows = $result->rowCount();
            // var_dump($number_of_rows);die;
            if ($result->rowCount() > 0) {

                $obj = (object) [];
                $row = $result->fetch();
                $obj->user_id = $row['user_id'];
                $obj->user_name = $row['user_name'];
                $obj->user_email = $row['user_email'];
                $obj->user_phone = $row['user_phone'];
                $obj->user_address = $row['user_address'];
                $obj->user_username = $row['user_username'];
                $obj->user_company_name = $row['user_company_name'];
                $obj->role = getUserRole($row['user_role']);
                $_SESSION["user_data"] = $obj;

                $this->res->status = true;
                $this->res->respData = $obj;
            } else {
                $this->res->status = false;
            }
        } else { //invalid username or password
            $this->res->status = false;
        }


        return $this->res;
    }

    public function registerNewUser($data)
    {

        if (isset($data->user_role, $data->user_name, $data->user_company_name, $data->user_email, $data->user_phone, $data->user_address, $data->user_username, $data->user_password)) {


            $user_role  = $this->con->quote($data->user_role);
            $user_name   = $this->con->quote($data->user_name);
            $user_company_name   = $this->con->quote($data->user_company_name);
            $user_email   = $this->con->quote($data->user_email);
            $user_phone = $this->con->quote($data->user_phone);
            $user_address   = $this->con->quote($data->user_address);
            $user_username   = $this->con->quote($data->user_username);
            $user_password   = $this->con->quote($data->user_password);


            $sql = "select * from users where `user_email`=$user_email or `user_phone`=$user_phone";
            $result = $this->con->prepare($sql);
            if ($result->execute()) {

                $row = $result->fetch();

                // echo json_encode($row["user_email"]);
                // if($row)
                if ($result->rowCount() > 0) {
                    $mailExistance = $row["user_email"];
                    $mailToCheck = $data->user_email;

                    if ($mailToCheck == $mailExistance) {
                        $this->res->status = false;
                        $this->res->message = 'Email is already registered, try to forgot your password';
                        goto end;
                    }

                    if ($data->user_phone == $row["user_phone"]) {
                        $this->res->status = false;
                        $this->res->message = 'Phone  number is already registered, try to forgot your password';
                        goto end;
                    }
                }
                // die;

                // $user_role  = $this->con->quote($data->user_role);
                // $user_name   = $this->con->quote($data->user_name);
                // $user_company_name   = $this->con->quote($data->user_company_name);
                // $user_email   = $this->con->quote($data->user_email);
                // $user_phone = $this->con->quote($data->user_phone);
                // $user_address   = $this->con->quote($data->user_address);
                // $user_username   = $this->con->quote($data->user_username);
                // $user_password   = $this->con->quote($data->user_password);

                // $send_to =  "email"; // where to send OTP ( email,phone,both)
                // $configObject = (object) [
                //     "otp" => 9898,
                //     "to_email" => $user_email
                // ];
                // $msgObj =  new MessagesGatewayHelper();
                // $otpResp = $msgObj->messageHelper($send_to, 'register-otp', $configObject);


                // register user
                $sql = "INSERT INTO `users`
                (`user_name`, `user_company_name`, `user_email`, `user_phone`, `user_username`, `user_password`, `user_address`, `status`, `user_role`,`created_date`,`updated_date`) VALUES (
                $user_name,$user_company_name,$user_email,$user_phone,$user_username,$user_password,$user_address,1,$user_role,now(),now())"; // user role 4 for customer default

                $result = $this->con->prepare($sql);
                if ($result->execute()) {

                    $user_id = $this->con->lastInsertId();

                    $this->res->status = true;
                    $this->res->message = 'Registration Success';
                    $this->res->respData =  (object)["user_id" => $user_id];
                    $msgGatewaHelpr = new MessagesGatewayHelper();
                    // $messageResponse = $msgGatewaHelpr->messageHelper('email', 'new-customer-register', $data);

                } else {
                    $this->res->status = false;
                    $this->res->message = 'Fail to Registration Please try again later !';
                }
            }
        } else {
            $this->res->status = false;
            $this->res->message = 'Please fill all the fields';
        }
        // var_dump($this->res);die;
        end:
        $res = $this->res;
        $this->res = (object) [];
        return $res;
    }


    public function sendMail($data)
    {
        // $data -> otp / special message / new lead / cancel lead / complete lead

        $messageResponse = null;

        if (isset($data->is_for)) {
            $msgGatewaHelpr = new MessagesGatewayHelper();

            switch ($data->is_for) {
                case  "register_otp":

                    $username = $this->con->quote($data->user_email);
                    $userid = $this->con->quote($data->user_id);

                    $sql = "update users set `user_email` = $username where user_id=$userid";
                    $result = $this->con->prepare($sql);
                    $result->execute();


                    $sql = "select * from users where `user_email` = $username or `user_phone`=$username";
                    $result = $this->con->prepare($sql);
                    if ($result->execute() && $result->rowCount() > 0) {
                        $row = $result->fetch();
                        $db = new helper();
                        $user_id = $row["user_id"];
                        $otp = $db->generateRandomOtp();
                        if ($this->saveOtp($otp, $user_id)) {

                            $requestObj = (object)[
                                "otp" => $otp,
                                "email" => $data->user_email
                            ];

                            $messageResponse = $msgGatewaHelpr->messageHelper('email', 'register-otp', $requestObj);
                            if ($messageResponse) {
                                $this->res->status = true;
                                $this->res->message = "OTP send success to your Email id";
                            } else {
                                $this->res->status = false;
                                $this->res->message = "Could Not delivers Email";
                            }
                        } else {
                            $this->res->status = false;
                            $this->res->message = "Could Not delivera Email";
                        }
                    } else {
                        $this->res->status = false;
                        $this->res->message = "Could Not deliverb Email";
                    }
                    break;
                case 'forgot-pass':
                    // echo "fdfd";die;
                    $username = $this->con->quote($data->user_email);
                    $sql = "select * from users where `user_email` = $username or `user_phone`=$username";
                    $result = $this->con->prepare($sql);
                    if ($result->execute() && $result->rowCount() > 0) {
                        $row = $result->fetch();
                        $db = new helper();
                        $user_id = $row["user_id"];
                        $otp = $db->generateRandomOtp();
                        if ($this->saveOtp($otp, $user_id)) {

                            $requestObj = (object)[
                                "otp" => $otp,
                                "email" => $data->user_email
                            ];

                            $messageResponse = $msgGatewaHelpr->messageHelper('email', 'forgot-password-otp', $requestObj);
                            if ($messageResponse) {
                                $this->res->status = true;
                                $this->res->message = "OTP send success to your Email id";
                            } else {
                                $this->res->status = false;
                                $this->res->message = "Could Not deliver Email";
                            }
                        } else {
                            $this->res->status = false;
                            $this->res->message = "Could Not deliver Email";
                        }
                    } else {
                        $this->res->status = false;
                        $this->res->message = "Email id does not exists";
                    }
                    break;
                default:
                    $this->res->status = false;
                    $this->res->message = "Email couldn't deliver for the current action";
            }
        } else {
            $this->res->status = false;
            $this->res->message = "Email could not delivered for the requested process";
        }
        return $this->res;
    }

    public function forgotPassword($data)
    {

        $username = $data->username;
        $stepAction  = $data->step;
        $resend = false;

        $sql = "select * from users where user_email = '$username' or user_phone='$username'";
        $result = $this->con->prepare($sql);

        if ($result->execute() && $result->rowCount() > 0) {

            $row = $result->fetch();
            $db = new helper();

            switch ($stepAction) {
                case "1":


                    $user_id = $row["user_id"];
                    $otp = $db->generateRandomOtp();
                    // if (isset($data->resend)) {
                    //     $resend = true;
                    // }

                    if ($this->saveOtp($otp, $user_id)) {
                        // send otp to email / phone

                        // $this->res->data = (object) ["otp" => $otp];
                        $msgGatewaHelpr = new MessagesGatewayHelper();
                        $messageResponse =  $msgGatewaHelpr->messageHelper($username, 'forgot-password-otp');
                        if ($messageResponse) {

                            $this->res->status = true;
                            $this->res->message = "OTP send to your provided Email Please check !!";
                        } else {
                            $this->res->status = false;
                            $this->res->message = "OTP couldn't send to provided email, try again";
                        }
                    } else {
                        $this->res->status = false;
                        $this->res->message = "Cant process your request please try again later";
                    };
                    break;
                case "2":
                    $recievedOtp = $data->otp;
                    $otp = $row["user_otp"];
                    $otp_expiry = $row["otp_expiry"];
                    $this->checkOtp($otp, $recievedOtp, $otp_expiry);
                    if ($this->res->status) {
                        $sql = "update users set `is_user_verified`=1 where user_email = '$username' or user_phone='$username'";
                        $result = $this->con->prepare($sql);
                        $result->execute();
                    }
                    $this->res->data = [];
                    break;
                case "3":
                    $this->user_id = $row["user_id"];
                    $newPassword = $this->con->quote($data->newPassword);
                    $this->ChangepasswordApplication($newPassword, 1);
                    $this->res->data = [];
                    break;
            }
        } else {
            $this->res->status = false;
            $this->res->message = "Username / Email / Phone  Not Exists";
        }
        return $this->res;
    }


    public function saveOtp($otp, $user_id)
    {
        // send OTP
        // if (!$resendOtp)
        //     $sql1 = "insert into users (user_otp,otp_expiry) values('$otp','now()') where user_id = '$user_id'";
        // else
        $sql1 = "update users set user_otp='$otp',otp_expiry=now() where user_id = '$user_id'";

        $result = $this->con->prepare($sql1);
        if ($result->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function checkOtp($otp, $recievedOtp, $validTime)
    {
        $now = (date('Y-m-d H:i:s'));
        $diff = strtotime($now) - strtotime($validTime);
        $minutes = $diff / 60;

        if ($otp == $recievedOtp) {
            if ($minutes <= 1) {
                $this->res->status = true;
                $this->res->message = 'Verify OTP successfully';
            } else {
                $this->res->status = false;
                $this->res->message = 'OTP is expired';
            }
        } else {
            $this->res->status = false;
            $this->res->message = "Invalid OTP that you have entered";
        }
        return;
    }

    public function updateProfileApplication($data)
    {


        $user_name = $this->con->quote($data->user_name);
        $user_email = $this->con->quote($data->user_email);
        $user_phone = $this->con->quote($data->user_phone);
        $user_address = $this->con->quote($data->user_address);
        $user_company_name = $this->con->quote($data->user_company_name);

        $sql1 = "update users set `user_name`=$user_name, `user_email`=$user_email,`user_phone`=$user_phone,`user_address`=$user_address,`user_company_name`=$user_company_name where user_id='$this->user_id'";

        $result = $this->con->prepare($sql1);

        //var_dump($result->execute());die;
        if ($result->execute()) {
            //echo json_encode($result->rowCount());die;
            if ($result->rowCount()) {
                $this->res->status = true;
            } else {
                $this->res->status = false;
                $this->res->message = "No change in data";
            }
        } else {
            $this->res->status = false;
            $this->res->message = "Error While Updating data , please try again";
        }
        return $this->res;
    }



    public function getUserProfile($data)
    {


        $this->res->status = true;
        $this->res->message = "got profile success";
        $this->res->respData = $_SESSION["user_data"];

        // echo json_encode([$this->res]);die;
        return $this->res;
    }



    public function isUserVerified($data)
    {

        $sql = "select is_user_verified from users where user_id=$this->user_id";
        // echo json_encode($this->user_id);die;
        $result = $this->con->prepare($sql);
        if ($result->execute()) {
            $number_of_rows = $result->rowCount();

            // var_dump($number_of_rows);die;
            $row = $result->fetch();
            if ($number_of_rows > 0) {
                $this->res->status = true;
                $this->res->message = "data got success";
                $this->res->respData = $row;
            } else {
                $this->res->status = false;
                $this->res->message = "could not found user";
            }
        } else {
            $this->res->status = false;
            $this->res->message = "could not get user";
        }
        // echo json_encode([$this->res]);die;
        return $this->res;
    }


    public function getUserData($data)
    {
        if (!$this->ensureConnection()) {
            return $this->res;
        }

        if ($data === null || !is_object($data)) {
            $this->res->status = false;
            $this->res->message = 'Invalid request body';
            return $this->res;
        }

        // Accept both "username" and "email" as login identifier
        $username = '';
        if (!empty($data->username)) {
            $username = trim((string) $data->username);
        } elseif (!empty($data->email)) {
            $username = trim((string) $data->email);
        }
        $password = isset($data->password) ? trim((string) $data->password) : '';
        if ($username === '' || $password === '') {
            $this->res->status = false;
            $this->res->message = 'Username and password are required';
            return $this->res;
        }

        // Find user by username/email/phone; trim DB values so trailing spaces don't break match
        $sql = "SELECT * FROM users WHERE status = 1 AND (TRIM(user_username) = ? OR TRIM(user_email) = ? OR TRIM(user_phone) = ?) LIMIT 1";
        $result = $this->con->prepare($sql);

        if (!$result->execute([$username, $username, $username])) {
            $this->res->status = false;
            $this->res->message = 'Database error';
            return $this->res;
        }

        $row = $result->fetch(\PDO::FETCH_ASSOC);
        if (!$row) {
            $this->res->status = false;
            $this->res->message = 'Invalid Username or Password';
            return $this->res;
        }

        $storedPassword = isset($row['user_password']) ? trim((string) $row['user_password']) : '';
        $passwordValid = false;
        if (strlen($storedPassword) >= 60 && (strpos($storedPassword, '$2y$') === 0 || strpos($storedPassword, '$2a$') === 0)) {
            $passwordValid = password_verify($password, $storedPassword);
        } else {
            $passwordValid = ($password === $storedPassword);
        }

        if (!$passwordValid) {
            $this->res->status = false;
            $this->res->message = 'Invalid Username or Password';
            return $this->res;
        }

        $user_id = $row['user_id'];
        $obj = (object) [];
        $obj->user_id = $row['user_id'];
        $obj->user_name = $row['user_name'];
        $obj->user_email = $row['user_email'];
        $obj->user_phone = $row['user_phone'];
        $obj->user_address = $row['user_address'];
        $obj->user_company_name = $row['user_company_name'];
        $obj->status = $row['status'];
        $obj->user_role = getUserRole($row['user_role']);

        $this->res->user_data = $obj;

        $helperObj = new helper();
        $this->res->user_data->user_token = $helperObj->setUser($this->res, $user_id);
        $this->res->status = true;

        return $this->res;
    }

    public function addTechnicianApplication($data)
    {

        $user_name = $data->user_name;
        $user_email = $data->user_email;
        $user_phone = $data->user_phone;
        $user_address = $data->user_address;
        $user_username = $data->user_username;
        $user_password = $data->user_password;
        $user_status = 1;
        $user_isAdmin = 3;

        $sql = "INSERT INTO `users`(`user_name`, `user_email`, `user_phone`, `user_username`, `user_password`, `user_address`, `status`, `user_role`)
                VALUES ('$user_name','$user_email','$user_phone','$user_username','$user_password','$user_address',$user_status,$user_isAdmin)";

        $result = $this->con->prepare($sql);
        // var_dump($result->execute());die;
        if ($result->execute()) {
            $this->res->status = true;
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }

    public function verifyOtp($data)
    {
        // var_dump($data);die;
        $data->step = 2;
        return $this->forgotPassword($data);
    }

    public function getTechnicianListApplication()
    {

        $sql = "select * from users where user_role=3";

        if ($_SESSION["user_data"]->role->role_code != 1) {
            $sql .= " and status=1 ";
        }

        if ($_SESSION["user_data"]->role->role_code == 1) {
            $sql .= " and (status=1 or status=0)";
        }


        // echo json_encode($sql);die;
        $result = $this->con->prepare($sql);

        if ($result->execute()) {
            $respData = $result->fetchAll();
            $data = (object) [];
            $array = array();

            foreach ($respData as $row) {
                $data = (object) [];
                $data->user_id = $row["user_id"];
                $data->user_name = $row["user_name"];
                $data->user_phone = $row["user_phone"];
                $data->user_email = $row["user_email"];
                $data->user_address = $row["user_address"];
                $data->user_username = $row["user_username"];
                $data->user_password = $row["user_password"];
                $data->status = $row["status"];

                array_push($array, $data);
            }

            $this->res->status = true;
            $this->res->respData = $array;
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }


    public function getAllUsersList()
    {
        $sql = "select * from users where user_role <> 1 and `user_id` <> '$this->user_id'";

        // // if is simple admin do not get the status zero users, if admin is super get all data
        // if (isset($data->isAdmin)) { //simple admin
        //     $sql .= " and status <> 0";
        // } else {
        //     // super admin

        // }

        $result = $this->con->prepare($sql);

        if ($result->execute()) {
            $respData = $result->fetchAll();
            $data = (object) [];
            $array = array();

            foreach ($respData as $row) {
                $data = (object) [];
                $data->user_id = $row["user_id"];
                $data->user_company_name = $row["user_company_name"];
                $data->user_role = $row["user_role"];
                $data->is_user_verified = $row["is_user_verified"];
                $data->created_date = $row["created_date"];
                $data->user_name = $row["user_name"];
                $data->user_phone = $row["user_phone"];
                $data->user_email = $row["user_email"];
                $data->user_address = $row["user_address"];
                $data->status = $row["status"];

                array_push($array, $data);
            }

            $this->res->status = true;
            $this->res->respData = $array;
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }





    public function deleteTechnicianApplication($data)
    {
        $user_id = $data->user_id;
        $status = $data->status;
        if ($status) {
            $status = 1;
        } else {
            $status = 0;
        }

        if (isset($data->permanant_delete)) {
            $status = -1;
        }
        // $sql = "update users us 
        // left join solutions_master sm on us.user_id=sm.technician_id 
        // set us.status=0,sm.complaint_status=0 
        // where us.user_id='$user_id'";

        $sql = "update users us set us.status=$status where us.user_id='$user_id'";

        $result = $this->con->prepare($sql);
        // var_dump($sql);die;
        if ($result->execute()) {
            if ($result->rowCount() == 1) {
                $this->res->status = true;
            } else
                $this->res->status = false;
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }



    public function deleteUser($data)
    {
        $user_id = $data->user_id;
        $status = $data->status;


        if ($status == -1) {
            $sql = "DELETE FROM `users` WHERE user_id='$user_id'";
        } else if ($status == 0) {
            $sql = "update users us set us.status=$status where us.user_id='$user_id'";
        } else {
            $this->res->status = false;
            goto end;
        }

        $result = $this->con->prepare($sql);
        //var_dump($result->execute());die;
        if ($result->execute()) {
            if ($result->rowCount() == 1) {
                $this->res->status = true;
            } else
                $this->res->status = false;
        } else {
            $this->res->status = false;
        }

        end:
        return $this->res;
    }





    public function updateTechnicianApplication($data)
    {
        // echo json_encode($data);die;
        $user_id = $data->user_id;
        $user_name = $this->con->quote($data->user_name);
        $user_email = $this->con->quote($data->user_email);
        $user_phone = $this->con->quote($data->user_phone);
        $user_address = $this->con->quote($data->user_address);
        $user_username = $this->con->quote($data->user_username);
        $user_password = $this->con->quote($data->user_password);

        $sql = "update users set user_name=$user_name, user_email=$user_email,user_phone=$user_phone,user_address=$user_address,user_username=$user_username,user_password=$user_password where user_id='$user_id'";

        $result = $this->con->prepare($sql);

        //var_dump($result->execute());die;
        if ($result->execute()) {
            //echo json_encode($result->rowCount());die;
            if ($result->rowCount()) {
                $this->res->status = true;
            } else {
                $this->res->status = false;
                $this->res->message = "No change in data";
            }
        } else {
            $this->res->status = false;
            $this->res->message = "Error While Updating data , please try again";
        }
        return $this->res;
    }


    public function changeSecurity($data)
    {
        // echo json_encode($data);die;
        $user_id = $data->user_id;
        $user_password = $this->con->quote($data->user_password);

        $sql = "update users set user_password=$user_password where user_id='$user_id'";

        $result = $this->con->prepare($sql);

        //var_dump($result->execute());die;
        if ($result->execute()) {
            //echo json_encode($result->rowCount());die;
            if ($result->rowCount()) {
                $this->res->status = true;
            } else {
                $this->res->status = true;
                $this->res->message = "No change in data";
            }
        } else {
            $this->res->status = false;
            $this->res->message = "Error While Updating data , please try again";
        }
        return $this->res;
    }



    public function updateUserRole($data)
    {
        // echo json_encode($data);die;
        $user_id = $data->user_id;
        $role = $this->con->quote($data->role);

        $sql = "update users set user_role=$role where user_id='$user_id'";

        $result = $this->con->prepare($sql);

        // var_dump($sql);die;
        if ($result->execute()) {
            //echo json_encode($result->rowCount());die;
            if ($result->rowCount()) {
                $this->res->status = true;
            } else {
                $this->res->status = false;
                $this->res->message = "No change in data";
            }
        } else {
            $this->res->status = false;
            $this->res->message = "Error While Updating role , please try again";
        }
        return $this->res;
    }



    public function addSolutionApplication($data)
    {
        // echo json_encode($data);die;
        $complaint_id = $data->complaint_id;
        $solution = $data->solution;
        $complaint_status = $data->complaint_status;

        $sql = "update solutions_master set solution='$solution',complaint_status='$complaint_status' where complaint_id='$complaint_id'";

        $result = $this->con->prepare($sql);

        //var_dump($result->execute());die;
        if ($result->execute()) {
            //echo json_encode($result->rowCount());die;
            if ($result->rowCount()) {
                $this->res->status = true;
            } else {
                $this->res->status = false;
                $this->res->message = "No change in data";
            }
        } else {
            $this->res->status = false;
            $this->res->message = "Error While Updating data , please try again";
        }
        return $this->res;
    }



    public function getCompanyListApplication()
    {

        $sql = "SELECT `user_id`, `user_name`, `user_company_name`, `user_email`, `user_phone`,  `user_address` FROM `users` WHERE 
            `status`=1 and `user_role` =4 ";

        $result = $this->con->prepare($sql);
        if ($result->execute()) {
            $respData = $result->fetchAll();
            $data = (object) [];
            $array = array();

            foreach ($respData as $row) {
                $data = (object) [];
                $data->user_id = $row["user_id"];
                $data->user_name = $row["user_name"];
                $data->user_company_name = $row["user_company_name"];
                $data->user_email = $row["user_email"];
                $data->user_phone = $row["user_phone"];
                $data->user_address = $row["user_address"];

                array_push($array, $data);
            }

            $this->res->status = true;
            $this->res->respData = $array;
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }

    public function getExcelDataApplication($data)
    {
        $complaint_status = $data->complaint_status;


        $sql = "select cm.complaint_date,co.company_name,cm.customer_name,cm.customer_mobile,co.company_address,sm.technician_id,sm.assined_date,sm.solution_date,sm.solution from company_master co
        inner join complaint_master cm on cm.company_id=co.company_id
        inner join solutions_master sm on sm.complaint_id=co.company_id
        inner join users us on us.user_id=sm.technician_id where sm.complaint_status='$complaint_status'";
        $result = $this->con->prepare($sql);
        if ($result->execute()) {

            $respData = $result->fetchAll();
            $data = (object) [];
            $array = array();

            foreach ($respData as $row) {
                $data = (object) [];
                $data->complaint_date = $row["complaint_date"];
                $data->company_name = $row["company_name"];
                $data->customer_name = $row["customer_name"];
                $data->customer_mobile = $row["customer_mobile"];
                $data->company_address = $row["company_address"];
                $data->technician_id = $row["technician_id"];
                $data->assined_date = $row["assined_date"];
                $data->solution_date = $row["solution_date"];
                $data->solution = $row["solution"];
                array_push($array, $data);
            }

            $this->res->status = true;
            $this->res->respData = $array;
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }


    public function ChangepasswordApplication($data, $forgotPassword = 0)
    {
        if ($forgotPassword == 0) {
            $old_password = $this->con->quote($data->user_old_password);
            $new_password = $this->con->quote($data->user_password);
            $sql = "update users set `user_password`=$new_password where user_id=$this->user_id and `user_password`=$old_password";
        } elseif ($forgotPassword == 1) {
            $sql = "update users set `user_password`=$data where user_id=$this->user_id";
        }


        $result = $this->con->prepare($sql);

        //var_dump($result->execute());die;
        if ($result->execute()) {
            //echo json_encode($result->rowCount());die;
            if ($result->rowCount() || $forgotPassword == 0) {
                $this->res->status = true;
                $this->res->message = "Password changed Success";
            } else {
                if ($forgotPassword == 1)
                    $this->res->status = true;
                else
                    $this->res->status = false;

                $this->res->message = "Password Updated Success";
            }
        } else {
            $this->res->status = false;
            $this->res->message = "Error While Updating data , please try again";
        }
        return $this->res;
    }

    public function getComplaintListApplication()
    {
        // $_GLOBALS["user_id"] = ""; 
        $sql = "select sm.technician_id , cd.complaint_id,us.user_name,cm.company_name,cd.customer_name,
             cd.complaint_desc,cd.customer_mobile,cm.company_address,sm.complaint_status,sm.solution
              from complaint_master cd
              inner join company_master cm on cd.company_id=cm.company_id
              inner join solutions_master sm on sm.complaint_id=cd.complaint_id
              left join users us on us.user_id=sm.technician_id
               where sm.status=1 and cd.status=1 ";

        if ($this->user_id != 1) {
            $sql .= "and us.user_id='$this->user_id'";
        }

        //echo json_encode($sql);die;
        $result = $this->con->prepare($sql);
        if ($result->execute()) {
            $respData = $result->fetchAll();
            $data = (object) [];
            $array = array();

            foreach ($respData as $row) {
                $data = (object) [];
                $data->complaint_id = $row['complaint_id'];
                $data->user_name = $row["user_name"];
                $data->company_name = $row["company_name"];
                $data->customer_name = $row["customer_name"];
                $data->complaint_desc = $row["complaint_desc"];
                $data->customer_mobile = $row["customer_mobile"];
                $data->company_address = $row["company_address"];
                $data->complaint_status = $row["complaint_status"];
                $data->solution = $row["solution"];
                $data->technician_id = $row["technician_id"];

                if ($this->user_id == 1) {
                    $data->status = getComplaintStatus($row["complaint_status"]);
                }
                array_push($array, $data);
            }

            $this->res->status = true;
            $this->res->respData = $array;
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }



    public function getCurrentComplaintListApplication($data = null)
    {

        // $_GLOBALS["user_id"] = ""; 
        $sql = "select sm.technician_id ,CASE WHEN sm.technician_id <> 0 THEN (SELECT user_name FROM users WHERE user_id = sm.technician_id) END as technician_name, CASE WHEN sm.technician_id <> 0 THEN (SELECT user_phone FROM users WHERE user_id = sm.technician_id) END as technician_phone,cd.complaint_date,cd.complaint_id,cd.customer_name,cd.customer_email,cd.customer_phone,cd.customer_address,users.user_company_name as company_name, cd.complaint_desc, sm.complaint_status,sm.solution,sm.material from complaint_master cd inner join solutions_master sm on sm.complaint_id=cd.complaint_id inner join users on  users.user_id= cd.company_id where cd.status=1";

        //   echo json_encode($_SESSION['user_data']);die;
        $user = $_SESSION['user_data'];

        //if role is company or personal show only their complaints
        if ($user->role->role_code == 4 || $user->role->role_code == 5) {
            $sql .= " and users.user_id=" . $this->user_id . " and users.user_role = " . $user->role->role_code;
        }

        //if user is technician get lead which r only the assined to him  
        if ($user->role->role_code == 3) {
            $sql .= " and sm.technician_id = $this->user_id";
        }

        if (isset($data->complaint_id) && $data->complaint_id == true) {
            $sql .= " and sm.complaint_id = $data->complaint_id";
        }

        $sql .= " order by sm.assined_date DESC";

        // echo json_encode($sql);die;
        $result = $this->con->prepare($sql);
        if ($result->execute()) {
            $respData = $result->fetchAll();
            $data = (object) [];
            $array = array();

            foreach ($respData as $row) {
                $data = (object) [];
                $data->complaint_id = $row['complaint_id'];
                $data->company_name = $row["company_name"];
                $data->customer_name = $row["customer_name"];
                $data->customer_email = $row["customer_email"];
                $data->customer_mobile = $row["customer_phone"];
                $data->complaint_desc = $row["complaint_desc"];
                $data->company_address = $row["customer_address"];
                $data->complaint_status = $row["complaint_status"];
                $data->complaint_date = $row["complaint_date"];
                $data->solution = $row["solution"];
                $data->material = $row["material"];
                $data->technician_id = $row["technician_id"];
                $data->technician_phone = $row["technician_phone"];
                $data->technician_name = $row["technician_name"];

                if ($this->user_id != 0) {
                    $data->status = getComplaintStatus($row["complaint_status"]);
                }
                array_push($array, $data);
            }
            $this->res->status = true;
            $this->res->respData = $array;
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }


    public function getReportFilter($data)
    {

        // $_GLOBALS["user_id"] = ""; 

        $sql = "select sm.technician_id ,
                CASE WHEN sm.technician_id <> 0 THEN 
                (SELECT user_name FROM users WHERE user_id = sm.technician_id) 
                END 
                as technician_name, 
                CASE WHEN sm.technician_id <> 0 THEN 
                (SELECT user_phone FROM users WHERE user_id = sm.technician_id) 
                END 
                as technician_phone,
                cd.complaint_date,
                cd.complaint_id,
                cd.customer_name,
                cd.customer_email,
                cd.customer_phone,
                cd.customer_address,
                users.user_company_name as company_name, 
                cd.complaint_desc, 
                sm.complaint_status,
                sm.solution,sm.material from 
                complaint_master cd inner join solutions_master sm 
                on sm.complaint_id=cd.complaint_id inner join users on  users.user_id= cd.company_id 
                where cd.status =1 ";

        // if(isset($data->technician_name)){
        //     $sql .= " and users.user_name='Akshay Shelke'";
        // }

        //   echo json_encode($sql);die;

        $user = $_SESSION['user_data'];

        //if role is company or personal show only their complaints
        if ($user->role->role_code == 4 || $user->role->role_code == 5) {
            $sql .= " and users.user_id=" . $this->user_id . " and users.user_role = " . $user->role->role_code;
        }

        //if user is technician get lead which r only the assined to him  
        if ($user->role->role_code == 3) {
            $sql .= " and sm.technician_id = $this->user_id";
        }

        if (isset($data->complaint_id) && $data->complaint_id == true) {
            $sql .= " and sm.complaint_id = $data->complaint_id";
        }

        // logic to apply filters which are selected from frontend
        // echo json_encode($data);

        if (isset($data->company_name)) {
            $sql .= " and users.user_company_name LIKE '%" . $data->company_name . "%' and users.user_role=4";
        }

        
        if (isset($data->customer_name)) {
            $sql .= " and users.user_name LIKE '%" . $data->customer_name . "%'";
        }

        
        if (isset($data->technician_name)) {
            $sql .= " and users.user_name LIKE '%" . $data->technician_name . "%'";
        }

        
        if (isset($data->status) && $data->status != -1) {
            $sql .= " and sm.complaint_status = '" . $data->status . "'";
        }

        
        if (isset($data->fromDate) && isset($data->toDate)) {
            $sql .= " and DATE(cd.complaint_date) >= '" . $data-> fromDate. "' and DATE(cd.complaint_date) <= '" . $data-> toDate. "'";
        }

        // $sql .= $data->company_name != null ? " and users.user_company_name = '" . $data->company_name . "' and users.user_role=4"  : "";
        // $sql .= $data->status != -1 ? " and sm.complaint_status=" . $data->status  : "";

        // $sql .= $data->customer_name != null ? " and users.user_name = '" . $data->customer_name . "' and users.user_role=5"  : "";
        // $sql .= $data->technician_name != null ? " and users.user_name = '" . $data->technician_name . "' and users.user_role=3"  : "";

        // $sql .= $data->toDate != null ? " or users.user_company_name LIKE %". $data->company_name ."%"  : "";

        $sql .= " order by sm.assined_date DESC";

        // company_name: null
        // customer_name: null
        // fromDate: null
        // status: "2"
        // technician_name: null
        // toDate: null

        // echo json_encode([$data, $sql]);
        // die;

        // echo json_encode($sql);die;
        $result = $this->con->prepare($sql);
        if ($result->execute()) {
            $respData = $result->fetchAll();
            $data = (object) [];
            $array = array();

            foreach ($respData as $row) {
                $data = (object) [];
                $data->complaint_id = $row['complaint_id'];
                $data->company_name = $row["company_name"];
                $data->customer_name = $row["customer_name"];
                $data->customer_email = $row["customer_email"];
                $data->customer_mobile = $row["customer_phone"];
                $data->complaint_desc = $row["complaint_desc"];
                $data->company_address = $row["customer_address"];
                $data->complaint_status = $row["complaint_status"];
                $data->complaint_date = $row["complaint_date"];
                $data->solution = $row["solution"];
                $data->material = $row["material"];
                $data->technician_id = $row["technician_id"];
                $data->technician_phone = $row["technician_phone"];
                $data->technician_name = $row["technician_name"];

                if ($this->user_id != 0) {
                    $data->status = getComplaintStatus($row["complaint_status"]);
                }
                array_push($array, $data);
            }
            $this->res->status = true;
            $this->res->respData = $array;
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }



    public function getComplaintListByTechnicianIdApplication($data = null)
    {

        // $_GLOBALS["user_id"] = ""; 
        $sql = "select sm.technician_id ,CASE WHEN sm.technician_id <> 0 THEN (SELECT user_name FROM users WHERE user_id = sm.technician_id) END as technician_name,CASE WHEN sm.technician_id <> 0 THEN (SELECT user_phone FROM users WHERE user_id = sm.technician_id) END as technician_phone ,cd.complaint_date,cd.complaint_id,cd.customer_name,cd.customer_email,cd.customer_phone,cd.customer_address,users.user_company_name as company_name, cd.complaint_desc, sm.complaint_status,sm.solution,sm.material from complaint_master cd inner join solutions_master sm on sm.complaint_id=cd.complaint_id inner join users on  users.user_id= cd.company_id where cd.status=1";


        //if user is technician get lead which r only the assined to him  
        if (isset($data->technician_id)) {
            $sql .= " and sm.technician_id = $data->technician_id";
        }

        $sql .= " order by sm.assined_date DESC";

        // echo json_encode($sql);die;
        $result = $this->con->prepare($sql);
        if ($result->execute()) {
            $respData = $result->fetchAll();
            $data = (object) [];
            $array = array();

            foreach ($respData as $row) {
                $data = (object) [];
                $data->complaint_id = $row['complaint_id'];
                $data->company_name = $row["company_name"];
                $data->customer_name = $row["customer_name"];
                $data->customer_email = $row["customer_email"];
                $data->customer_mobile = $row["customer_phone"];
                $data->complaint_desc = $row["complaint_desc"];
                $data->company_address = $row["customer_address"];
                $data->complaint_status = $row["complaint_status"];
                $data->complaint_date = $row["complaint_date"];
                $data->solution = $row["solution"];
                $data->material = $row["material"];
                $data->technician_id = $row["technician_id"];
                $data->technician_name = $row["technician_name"];
                $data->technician_phone = $row["technician_phone"];

                if ($this->user_id != 0) {
                    $data->status = getComplaintStatus($row["complaint_status"]);
                }
                array_push($array, $data);
            }
            $this->res->status = true;
            $this->res->respData = $array;
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }



    public function getTechicianById($data)
    {

        $sql = "SELECT `user_id`, `user_name`,`user_username`,`user_password`,`user_email`, `user_phone`,  `user_address` FROM `users` WHERE 
          `user_role` = 3 and `user_id`=$data->technician_id";

        $result = $this->con->prepare($sql);
        if ($result->execute()) {
            $respData = $result->fetchAll();
            $data = (object) [];
            $array = array();

            foreach ($respData as $row) {
                $data = (object) [];
                $data->user_id = $row["user_id"];
                $data->user_name = $row["user_name"];
                $data->user_email = $row["user_email"];
                $data->user_phone = $row["user_phone"];
                $data->user_address = $row["user_address"];
                $data->user_username = $row["user_username"];
                $data->user_password = $row["user_password"];

                array_push($array, $data);
            }

            $this->res->status = true;
            $this->res->respData = $array;
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }


    public function DeleteComplaintApplication($data)
    {
        $complaint_id = $data->complaint_id;

        $sql = "update complaint_master set status=0 where complaint_id='$complaint_id'";

        $result = $this->con->prepare($sql);
        //var_dump($result->execute());die;
        if ($result->execute()) {

            if ($result->rowCount() == 1) {
                $this->res->status = true;
            } else
                $this->res->status = false;
        } else {
            $this->res->status = false;
        }
        return $this->res;
    }

    public function addComplaintApplication($data)
    {

        // if(isset($data->))
        //company master

        // company master
        $user_company_name = $this->con->quote($data->user_company_name);
        $user_address = $this->con->quote($data->user_address);


        //users
        $user_name = $this->con->quote($data->user_name);
        $user_phone = $this->con->quote($data->user_phone);
        $user_email = $this->con->quote($data->user_email);

        //complaint_master
        $user_complaint = $this->con->quote($data->user_complaint);


        //solution_master
        $technician_id = $data->technician_id;
        $complaint_status = 0;

        // echo json_encode($data);die;

        if (!isset($data->user_id) && $data->user_id == null) {

            $user_role = $data->role_type;

            $companySql = "INSERT INTO `users`(`user_name`,";
            if ($user_role == 4)
                $companySql .= "`user_company_name`,";

            $companySql .= "`user_email`,`user_phone`,`user_address`,`user_role`,`status`)  
            VALUES ($user_name,";
            if ($user_role == 4)
                $companySql .= "$user_company_name,";

            $companySql .= "$user_email,$user_phone,$user_address,$user_role,1)";
            // echo json_encode($companySql);die;
            $result = $this->con->prepare($companySql);

            if ($result->execute()) {
                $user_id = $this->con->lastInsertId();
            } else {
                $this->res->status = false;
                $this->res->message = "Please try again !";
                return $this->res;
            }
        } else {
            $user_id  = $data->user_id;
        }

        // echo json_encode($company_id);die;
        date_default_timezone_set('Asia/Kolkata');

        $d = date('y-m-d h:i:s a');

        $complaintSql = "INSERT INTO `complaint_master`(`complaint_date`, `complaint_desc`, `company_id`, `customer_name`,`customer_email`,`customer_phone`,`customer_address`,`status`) 
                        VALUES ('$d',$user_complaint,'$user_id',$user_name,$user_email,$user_phone,$user_address,1)";
        // echo json_encode($complaintSql);die;
        $complaintResult = $this->con->prepare($complaintSql);
        if ($complaintResult->execute()) {
            $complaint_id = $this->con->lastInsertId();
            $solutionSql = "INSERT INTO `solutions_master`(`complaint_id`, `complaint_status`, `solution`, `status`";
            if (isset($data->isAssined) && $data->isAssined) {
                $solutionSql .= ", `technician_id`, `assined_date`)";
                $solutionSql .= " VALUES ('$complaint_id','$complaint_status','',1,$technician_id,now())";
            } else {
                $solutionSql .= ") VALUES ('$complaint_id','$complaint_status','',1)";
            }
            // echo json_encode($solutionSql);die;
        } else {
            $this->res->status = false;
            $this->res->message = "Cant update the record of Complaint";
            return $this->res;
        }

        $result = $this->con->prepare($solutionSql);
        if ($result->execute()) {
            $this->res->status = true;
            return $this->res;
        } else {
            $this->res->status = false;
            $this->res->message = "Cant update the record of Solution";
            return $this->res;
        }
        return $this->res;
    }

    public function updateComplaintApplication($data)
    {
        //  echo json_encode($data);die;
        $complaint_id = $data->user_id;
        $company_address = $this->con->quote($data->user_address);
        $complaint_desc = $this->con->quote($data->user_complaint);
        $customer_name = $this->con->quote($data->user_name);
        $customer_mobile = $this->con->quote($data->user_phone);
        $customer_email = $this->con->quote($data->user_email);
        $technician_id = $data->technician_id;
        $isAssigned = $data->isAssined;


        $sql = "update complaint_master cm 
        left join solutions_master sm on cm.complaint_id=sm.complaint_id
        set 
        cm.complaint_desc=$complaint_desc,
        cm.customer_name=$customer_name,
        cm.customer_phone=$customer_mobile,
        cm.customer_email=$customer_email,
        cm.customer_address=$company_address,
        cm.updated_date=now(),
        cm.updated_by=$this->user_id,
        sm.assined_date=now(), ";


        if ($isAssigned == 1) {
            $sql .= " sm.technician_id='$technician_id'";
        } else {
            $sql .= " sm.technician_id='0'";
        }
        $sql .= " where sm.complaint_id=$complaint_id";

        $result = $this->con->prepare($sql);

        //var_dump($result->execute());die;
        if ($result->execute()) {
            //echo json_encode($result->rowCount());die;
            if ($result->rowCount()) {
                $this->res->status = true;
            } else {
                $this->res->status = false;
                $this->res->message = "No change in data";
            }
        } else {
            $this->res->status = false;
            $this->res->message = "Error While Updating data , please try again";
        }
        return $this->res;
    }



    function __destruct()
    {
        $this->con = NULL;
        $this->db->close();
    }
}
