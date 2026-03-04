<?php

//  require url_config.'includes/header.php' ;
// require url_config.'helper/statusCode.php' ;
// var_dump('helper');
class helper
{

    function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function setUser($user_data, $user_id)
    {
        // echo json_encode($user_data);die;
        $token = $this->generateToken($user_id);
        $user_data->user_data->user_token = $token;
        $_SESSION["user_data"] = $user_data;
        // echo json_encode($_SESSION);die;
        return $token;
    }

    public function getUser()
    {
        $response = $_SESSION["user_data"];
        return $response;
    }

    public function destroyUser()
    {
        unset($_SESSION["user_data"]);
    }

    public function generateToken($user_id)
    {
        $date = date('Y-m-d');
        $time = date('H:i:s');
        $obj = (object) ['user_id' => $user_id, 'date' => $date, 'time' => $time];
        $json_obj = json_encode($obj);
        $encryptObj = $this->encrypt($json_obj);
        return $encryptObj;
    }

    public function validateToken($apiToken)
    {

        // var_dump($apiToken);
        // var_dump("hii");
        // die;

        $resp = $this->decrypt($apiToken);

// var_dump($resp);
//         die;
        $applObj = new AdminModelApplication("common");


        $dbresp = $applObj->getUserById($resp->user_id);

        if (($resp != null && $dbresp->status)) {
            $_SESSION["USER_ID"] = $resp->user_id;
            // echo json_encode($_SESSION["USER_ID"]);die;
            return TRUE;
        } else {
            return FALSE;
        }
    }

    public function makeDirectoryToImageUpload($image, $imagefor)
    {

        $mydate = getdate(date("U"));
        $year = $mydate['year'];

        $imagesUrl = FILE_STORE_PATH . 'images/';

        $image_type = 'png';
        $res = (object) [];
        $image_name = "";
        $imgFor = '';
        switch ($imagefor) {
            case 'blog':
                $imgFor = 'blog';
                $image_name = "blog_";
                break;
            case 'author':
                $imgFor = 'author';
                $image_name = "author_";
                break;
            case 'event':
                $imgFor = 'event';
                $image_name = "event_";
                break;
            case 'sponsor':
                $imgFor = 'sponsor';
                $image_name = "sponsor_";
                break;
            case 'speaker':
                $imgFor = 'speaker';
                $image_name = "speaker_";
                break;
            case 'sponsorship':
                $imgFor = 'sponsorship';
                $image_name = "sponsorship_";
                break;
        }

        $uploadImageDir = $imagesUrl . '' . $imgFor  . '/' . $year . '/';

        try {
            $image_parts = explode(";base64,", $image);
            // $image_type = $image_type_aux[1];
            $image_base64 = base64_decode($image_parts[1]);
            if (!file_exists($uploadImageDir)) {
                mkdir($uploadImageDir, 0755, true);
            }
            $image_name = $image_name . '' . date("His") . '' . rand(1,100) . '_img.' . $image_type;
            $file = $uploadImageDir . '' . $image_name;

            file_put_contents($file, $image_base64);
            $res->statusCode = true;
            $res->message = "Image uploaded success";
            $res->imageUri = $imgFor . '/' . $year . '/' . $image_name;
        } catch (Exception $e) {

            $res->statusCode = false;
            $res->message = "image can't upload";
        }

        return $res;
    }

    private function encrypt($param)
    {
        $str = base64_encode($param);
        return $str;
    }

    private function decrypt($param)
    {
        $str = base64_decode($param);
        return json_decode($str);
    }

    public function generateRandomOtp()
    {
        $iDigits = "135792468";
        $iOtp = "";
        for ($i = 1; $i <= 4; $i++) {
            $iOtp .= substr($iDigits, (rand() % (strlen($iDigits))), 1);
        }
        return $iOtp;
    }
}
