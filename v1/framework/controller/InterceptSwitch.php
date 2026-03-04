<?php

echo "hello";

class Interceptor
{

    public function __construct()
    {
    }

    function __destruct()
    {
        session_unset();
    }
}
