<?php

// echo json_encode(__DIR__);

require __DIR__.'/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require url_config.'helper/statusCode.php';


require url_config.'framework/InterceptSwitch.php';
require url_config.'includes/Authorization.php';

function getHeaderCaseInsensitive($headers, $name) {
    if (!is_array($headers)) return null;
    $name = strtolower($name);
    foreach ($headers as $k => $v) {
        if (strtolower($k) === $name) return $v;
    }
    return null;
}
// echo json_encode('index 2');
// 
// sleep(15);
// echo json_encode($_SERVER);die;
// echo json_encode('index');

class main
{
    private $response;

    function __construct()
    {
        $this->api();
    }

    private function api()
    {
        $headers = getallheaders();
        if (!is_array($headers)) $headers = [];
        $commtextVal = getHeaderCaseInsensitive($headers, 'Commtext');

        if ($commtextVal !== null && $commtextVal == commtext) {
            try {
                
                // local server (fallback to REQUEST_URI when PATH_INFO not set, e.g. some Docker/Apache)
                $requested_url = isset($_SERVER['PATH_INFO']) && $_SERVER['PATH_INFO'] !== ''
                    ? $_SERVER['PATH_INFO']
                    : (isset($_SERVER['REQUEST_URI']) ? parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) : '');
                if (preg_match('#^/api/v1(.*)$#', $requested_url, $m)) {
                    $requested_url = $m[1] === '' ? '/' : $m[1];
                }
                if (preg_match('#/index\.php(.*)$#', $requested_url, $m)) {
                    $requested_url = $m[1] === '' ? '/' : $m[1];
                }
                $requested_url = preg_replace('#^/#', '', $requested_url);
                if ($requested_url !== '') {
                    $requested_url = '/' . $requested_url;
                } else {
                    $requested_url = '/';
                }
                
                // tcdsservieces.com
                // $requested_url = $_SERVER['REDIRECT_SCRIPT_URI'];
                
                //cms.tcdsservieces.com
                // $requested_url = $_SERVER['ORIG_PATH_INFO'];
        
                $requested_method = $_SERVER['REQUEST_METHOD'];
            
                $json = file_get_contents('php://input');
                $data = json_decode($json);
                
// echo json_encode($requested_url);
                // die;

                $URL_Method_configs = explode('/', $requested_url);
                $AuthArray = ["headers" => $headers, "requestMethod" => $requested_method];

                $this->working($AuthArray, $URL_Method_configs, $data, true);
            } catch (Exception $e) {
                echo json_encode(getResponseStatusMessages(403, "Something went wrong request could not process",$e));
            }
        } else {
            
            echo json_encode(getResponseStatusMessages(405));
        }
    }

    private function working($AuthArray, $URL_Method_configs, $data, $checkAuth)
    {   
        
        if ($checkAuth) {
            $authObj = new Auth();
            $authResp = $authObj->_isEndPointAccessibleFor($URL_Method_configs, $AuthArray);
            
            if ($authResp->status) {
                $IObj = new Interceptor();
                $methodName = $authResp->methodAccess;
                // all methods call from here
                 
                $this->response = $IObj->$methodName($authResp->apiAccess, $data); 

            } else {
                // authorization error 
                $this->response = getResponseStatusMessages(405, $authResp->message);
            }
        } else {
            $this->response = getResponseStatusMessages(406);
        }
        echo json_encode($this->response);
    }
}

$obj = new main();
