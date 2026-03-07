<?php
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

        $arrPublicAPis = [
            'POST' => ['forgot-password', 'login', 'register', 'send-mail', 'verify-otp', 'contact-create', 'quote-create']
        ];

        $arrAdminAPis = [
            'GET'  => ['contact-list', 'quote-list', 'get-dashboard-analytics'],
            'POST' => ['contact-get', 'contact-delete', 'quote-get', 'quote-delete'],
            'PUT'  => ['contact-update', 'quote-update'],
            'DELETE' => []
        ];

        $arrUser = [
            'GET'  => ['get-user-by-id', 'get-profile', 'is_verified'],
            'POST' => [],
            'PUT'  => ['update-profile', 'change-password'],
            'DELETE' => []
        ];

        if (array_key_exists($methodType, $arrAdminAPis) && in_array($endPoint, $arrAdminAPis[$methodType])) {
            return (object) ["status" => $this->headerAuth($headers) ? true : false, "message" => "Invalid Authorization Key", "apiAccess" => $endPoint, "methodAccess" => "admin"];
        }
        if (array_key_exists($methodType, $arrUser) && in_array($endPoint, $arrUser[$methodType])) {
            return (object) ["status" => $this->headerAuth($headers) ? true : false, "message" => "Invalid Authorization Key", "apiAccess" => $endPoint, "methodAccess" => "user"];
        }
        if (array_key_exists($methodType, $arrPublicAPis) && in_array($endPoint, $arrPublicAPis[$methodType])) {
            return (object) ["status" => true, "apiAccess" => $endPoint, "methodAccess" => "common"];
        }
        return (object) ["status" => false, "message" => "Invalid request uri type"];
    }

    private function headerAuth($headers)
    {
        $helperObj = new helper();
        $key = $headers["Authkey"] ?? $headers["authkey"] ?? null;
        if (!$key) return false;
        return $helperObj->validateToken($key) ? true : false;
    }
}
