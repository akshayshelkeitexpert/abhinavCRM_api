<?php
require url_config.'includes/header.php' ;
require url_config.'includes/db/db_connect.php' ;
require url_config.'helper/helper.php' ;
require url_config.'helper/MessagesGatewayHelper.php' ;
// require url_config.'helper/statusCode.php' ;
// session_start();

class UserModelApplication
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

    public function bookProduct($data)
    {
        $product_id = $data->product_id;
        $user_quantity = $data->quantity;
        $sql = "select * from users_product where is_deliverd = 0 and product_id = $product_id and user_id = $this->user_id";
        $result = $this->con->prepare($sql);
        if ($result->execute() && $result->rowCount() > 0) {
            $quantity = $result->fetch()["quantity"] + $user_quantity;
            $sql = "update users_product up , products p set p.quantity= p.quantity - $user_quantity , up.quantity = '$quantity' where up.is_deliverd = 0 and up.product_id = $product_id and up.user_id = $this->user_id and p.id=$product_id";
        } else {
            $sql  = "INSERT INTO `users_product`(`user_id`, `product_id`, `quantity`, `is_deliverd`, `updated_date`, `created_date`)
                VALUES (
                    $this->user_id,$product_id,$user_quantity,0,now(),now()
                    );update products p set p.quantity= p.quantity - $user_quantity where p.id=$product_id";
        }

        $result = $this->con->prepare($sql);
        $result->execute();
        if ($result->rowCount() > 0) {
            $this->res->status = true;
            $this->res->message = "Product booked Success";
        } else {
            $this->res->status = false;
            $this->res->message = "Can't Booked, please try again";
        }
        return $this->res;
    }

    public function getCartItemsByUserId()
    {
        $sql  = "select p.*,up.quantity from products p left join users_product up on p.id = up.product_id where up.user_id=$this->user_id";
        // echo $sql;    die;        
        $result = $this->con->prepare($sql);
        if ($result->execute()) {
            if ($result->rowCount() > 0) {
                $this->res->status = true;
                $this->res->message = "Your booked products";
                $this->res->cart_list = $result->fetchAll();
            } else {
                $this->res->status = true;
                $this->res->message = "Cart is empty";
                $this->res->cart_list = [];
            }
        } else {
            $this->res->status = false;
            $this->res->message = "Could not get cart items";
        }
        return $this->res;
    }
}
