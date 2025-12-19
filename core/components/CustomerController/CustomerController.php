<?php 


class CustomerController {

    protected $db;
    protected $view;

    public function __construct($db) {
        $this->db = $db;
        $this->view = "CustomerController";
    }


    public function index() {

        $data = getRequestAll();
        extract($data);
        $data = [];

        $page = isset($page) && $page != '' ? $page : "custom";

        $data['purok'] = $this->db->Select("select id, name from puroks  ", array() );
        $data['announcement'] = $this->db->Select("select * from posts where  post_type = 'Announcement' ", array() );
        $data['general'] = $this->db->Select("select * from posts where  post_type = 'Memorandum' ", array() );
        $data['officials'] = $this->db->Select("select * from officials where   position NOT LIKE '%SK%'  order by position asc ", array() );
        $data['skofficials'] = $this->db->Select("select * from officials where   position  LIKE '%CORPS%'  order by position asc ", array() );


        $data["course"] = $this->db->Select("select d.id, d.name, c.code as college_code from department d left join college c on c.id = d.college_id  where d.deleted = 0", array() );


        $data["sy_id"] = $this->db->Select("select id FROM sy where deleted = 0 and active = 1", array() )[0];
        $data["section"] = $this->db->Select("select id, name FROM section where deleted = 0 ", array() );


        $data["view"] = isset($_SESSION["user_id"]) && (isset($view) && $view !='' && (method_exists($this, $view))) ? $this->{$view}() : [];

        $data["custome"] = (method_exists($this, $page)) ? $this->{$page}() : [];
        
        return ["content" => loadView('components/'.$this->view.'/views/'.$page, $data)];
    }

    public function announcement(){
        $data = getRequestAll();

        extract($data);
        $res['announcement'] = $this->db->Select("select * from posts where  id = ? ", array($id) )[0];

        return $res;

    }

    public function shop() {

        $brand = $this->db->Select("select * from brand where deleted = 0", array() );
        $price = $this->db->Select("select min(price) min, max(price) max FROM items where deleted = 0 ", array() )[0];
        $res["brand"] = $brand; 
        $res["price"] = $price; 
        return $res;
    }

    public function productBidding(){

        $data = getRequestAll();

        extract($data);

        $r = $this->db->Select("
            WITH getBiddAmount AS (
                SELECT bidding_id, MAX(quantity) AS max_quantity
                FROM customer_bidding
                GROUP BY bidding_id
            )
            select b.*, i.* ,
            CONCAT(
            GREATEST(TIMESTAMPDIFF(DAY, NOW(), b.end_date), 0), ' days, ',
            GREATEST(MOD(TIMESTAMPDIFF(HOUR, NOW(), b.end_date), 24), 0), ' hours, ',
            GREATEST(MOD(TIMESTAMPDIFF(MINUTE, NOW(), b.end_date), 60), 0), ' minutes'
            ) AS remaining_time,
            cb.max_quantity
            from bidding b 
            inner join items i 
            ON i.item_id = b.item_id 
            left join getBiddAmount cb ON cb.bidding_id = b.bidding_id
            where b.deleted = 0 and b.bidding_id = ? ", array($id) )[0];

        return $r;
    }

    public function productItem(){

        $data = getRequestAll();

        extract($data);

        $r = $this->db->Select("select t.* , b.`name` as brand_name
            FROM items t
            inner join brand b ON t.brand_id = b.id where t.deleted = 0 and t.item_id = ?", array($id) )[0];

        return $r;
    }

    public function js(){
        return [
            $this->view.'/js/custom.js',
            $this->view.'/js/message.js',

        ];
    }

    public function css(){
        return [];
    }

    public function source() {
        $data = getRequestAll();

        extract($data);

        $d["details"] = false;

        if($action == "edit" && ($id != '' || $id != 'undefined') ) {
            $result = $this->db->Select("select * from items where item_id = ?", array($id) )[0];
            $d["details"] = $result;
        }

        $brand = $this->db->Select("select id,  `name` from brand where deleted = ?", array(0) );
        $colors = $this->db->Select("select id,`name`  from color where deleted = ?", array(0) );
        $category = $this->db->Select("select service_id id ,description as `name`  from service_type where deleted = ?", array(0) );
        $size = $this->db->Select("select id , `name`  from size where deleted = ?", array(0) );

        $d["brand"] = $brand;
        $d["colors"] = $colors;
        $d["category"] = $category;
        $d["size"] = $size;

        $res = [
            'header'=> (isset($action) && $action == "add") ? "Add items" : 'Edit items',
            "html" => loadView('components/'.$this->view.'/views/modal_details', $d),
            'button' => '<button class="btn btn-primary" type="submit">Submit form</button>',
            'action' => 'afterSubmit',
            'size' => 'modal-lg'
        ];

        echo json_encode($res);
    }

    public function afterSubmit(){
        $data = getRequestAll();
        extract($data);

     
     
        $exit = (method_exists($this, $method)) ? $this->{$method}() : [];

       
        header('Location: '. $exit );
        exit();
        
    }

    public function processProductBidding(){
        $data = getRequestAll();

        extract($data);


        unset($data["method"]);


        if(isset($_SESSION["user_id"])) {

            if($_SESSION["no_of_block"] == 3 ) {
                return '../../customer/customer/index?type=warning&message=Failed to Bid! User has been blocked!';
            }

            $checkExist =  $this->db->Select("select * from customer_bidding where bidding_id = ? and user_id = ?", array($bidding_id, $user_id) );


            if($amount_greter >= $quantity ) {
                return '../../customer/customer/index?type=warning&message=Failed to Bid! Bid should be greater than min bid!';
            }


            if(count($checkExist) > 0 ) {

                $this->db->Update("update customer_bidding SET quantity = ? WHERE c_bid_id = ? ", array( $quantity , $checkExist[0]["c_bid_id"]) );
                return '../../customer/customer/index?page=myorders&view=Bidding&type=success&message=Successfully Updated!';


            } else {

                unset($data["amount_greter"]);

                $this->db->insertRequestBatchRquest($data,'customer_bidding');
                return '../../customer/customer/index?page=myorders&view=Bidding&type=success&message=Successfully Registered!';
            }

           

        }

        return '../../customer/customer/index?type=warning&message=Failed to Bid! Please try it to login!';
     
    }

    public function processProductItem(){
        $data = getRequestAll();

        unset($data["method"]);



        if(isset($_SESSION["user_id"])) {

            if($data["name_submit"] == "I") {
                $sms = [
                    "user_id" => $_SESSION["user_id"],
                    "bussiness_owner_id" => 1,
                    "description" => "You’re inquiring about this item <a href='". $_ENV['URL_HOST'].'customer/customer/index?page=productItem&id='.$data["item_id"]."' target='_blank' style='color:white'>". $_ENV['URL_HOST'].'customer/customer/index?page=productItem&id='.$data["item_id"]."</a>",
                ];
                $this->db->insertRequestBatchRquest($sms,'message');

                return 'index?page=myorders&view=Messages&type=success&message=Successfully Added!';

            } else {
                unset($data["name_submit"]);

                $checkExist =  $this->db->Select("select * from cart where item_id = ? and user_id = ? and deleted = 0", array($data["item_id"], $_SESSION["user_id"]) );

                if(count($checkExist) <= 0) {
                    $this->db->insertRequestBatchRquest($data,'cart');
                    return 'index?page=myorders&view=Cart&type=success&message=Successfully Added!';
                }
                return 'index?page=myorders&view=Cart&type=warning&message=Failed! Already add the item!';
                

            }
        }

        return 'index?type=warning&message=Failed! Please try to login!';
     
    }

    public function delete(){
        $data = getRequestAll();

        extract($data);

        $this->db->Update("update items SET deleted = 1 WHERE item_id = ? ", array( $id) );


        $res = [
            'status'=> true,
            'msg' => 'Successfully deleted!'
        ];

        echo json_encode($res);
    }


    public function Messages(){

        $data = $this->db->Select("select u.user_id, u.email, m.description,  m.datetime, m.is_seen  , 
        CASE 
            WHEN TIMESTAMPDIFF(SECOND, m.datetime, NOW()) < 60 THEN 'Just now'
            WHEN TIMESTAMPDIFF(MINUTE, m.datetime, NOW()) < 60 THEN CONCAT(TIMESTAMPDIFF(MINUTE, m.datetime, NOW()), ' minutes ago')
            WHEN TIMESTAMPDIFF(HOUR, m.datetime, NOW()) < 24 THEN CONCAT(TIMESTAMPDIFF(HOUR, m.datetime, NOW()), ' hours ago')
            ELSE DATE_FORMAT(m.datetime, '%Y-%m-%d %H:%i:%s')
        END AS time_ago
        
        from users u
        inner join  (
                select sent_id, max(id) id from (
                    SELECT bussiness_owner_id sent_id, max(message_id) id FROM message where user_id = ? group by bussiness_owner_id
                    union 
                    SELECT user_id sent_id , max(message_id) id FROM message where bussiness_owner_id = ? and user_id not in (?) group by user_id
                ) tb group by sent_id 
        ) ct on ct.sent_id = u.user_id
        inner join message m ON m.message_id = ct.id where u.user_id != ? and u.user_id = 1
        ", array($_SESSION["user_id"], $_SESSION["user_id"], $_SESSION["user_id"], $_SESSION["user_id"]) );
 
        $d["list"] = $data;
        $res = [
            "html" => loadView('components/'.$this->view.'/views/accounts/Messages', $d)
        ];

        return  $res;
    }


    public function getmessage(){

        $data = getRequestAll();
        
        extract($data);

        $user_id = $_SESSION["user_type"] != 5 ?  1 : $_SESSION["user_id"];

        if(isset($action) && $action == "add") {
            $this->db->Insert("
            INSERT INTO `message`
            (
            `user_id`, `bussiness_owner_id`, `description`)
            VALUES (?,?,?)", 
            [
               $user_id, $id, $val
            ]);

        }


        $data = $this->db->Select("select *,
        CASE 
            WHEN TIMESTAMPDIFF(SECOND, datetime, NOW()) < 60 THEN 'Just now'
            WHEN TIMESTAMPDIFF(MINUTE, datetime, NOW()) < 60 THEN CONCAT(TIMESTAMPDIFF(MINUTE, datetime, NOW()), ' minutes ago')
            WHEN TIMESTAMPDIFF(HOUR, datetime, NOW()) < 24 THEN CONCAT(TIMESTAMPDIFF(HOUR, datetime, NOW()), ' hours ago')
            ELSE DATE_FORMAT(datetime, '%Y-%m-%d %H:%i:%s')
        END AS time_ago
        FROM (
        SELECT * FROM message where user_id = ? and bussiness_owner_id = ?
        union 
        SELECT * FROM message where user_id = ? and bussiness_owner_id = ?
        ) TB order by datetime asc", array($user_id,$id, $id, $user_id) );
        

        $d["list"] = $data;


        // Load the view with data
       
        $res = [
            'html' =>   loadView('components/'.$this->view.'/views/accounts/getMessage', $d)
        ];
        echo json_encode($res);
    }

    public function notification(){


        if(isset($_SESSION["user_id"])) {
            $d["list"] = $this->db->Select("
                SELECT 
                u.username,
                n.*
                FROM notification n
                left join users u ON u.user_id = n.sent_by 
                where n.user_id = ? order by n.id desc
            ", array($_SESSION["user_id"]) );
    
            $res = [
                "html" => loadView('components/'.$this->view.'/views/accounts/notification', $d)
            ];
        } else {
            $res = [
                "html" =>''
            ];
        }

        
     
        return  $res;
    }

    public function Orders(){


        if(isset($_SESSION["user_id"])) {
            $d["list"] = $this->db->Select("
                SELECT o.val_status, o.id, o.order_no, o.created_at,o.type_order , t.item_name,  p.checkoutURL, p.payment_id,
                case when o.type_order = 'SELL' THEN ifnull(dp.dp_amount, t.price) ELSE o.total_payment end price
                FROM orders o
                inner join items t on t.item_id = o.item_id
                left join payment p ON p.order_id = o.id 
                inner join cart c ON c.order_no = o.order_no
                left join details_financing dp ON dp.id = c.item_finance where o.user_id = ?
            ", array($_SESSION["user_id"]) );
    
            $res = [
                "html" => loadView('components/'.$this->view.'/views/accounts/Orders', $d)
            ];
        } else {
            $res = [
                "html" =>''
            ];
        }

        
     
        return  $res;
    }

    

    public function Bidding(){

        $d["list"] = $this->db->Select("
        WITH getBiddAmount AS (
            SELECT bidding_id, MAX(quantity) AS max_quantity
            FROM customer_bidding
            GROUP BY bidding_id
        )
        select b.*, i.* ,
        CONCAT(
        GREATEST(TIMESTAMPDIFF(DAY, NOW(), b.end_date), 0), ' days, ',
        GREATEST(MOD(TIMESTAMPDIFF(HOUR, NOW(), b.end_date), 24), 0), ' hours, ',
        GREATEST(MOD(TIMESTAMPDIFF(MINUTE, NOW(), b.end_date), 60), 0), ' minutes'
        ) AS remaining_time,
        cb.max_quantity,
        mb.*
        from bidding b 
        inner join items i 
        ON i.item_id = b.item_id 
        left join getBiddAmount cb ON cb.bidding_id = b.bidding_id
        left join customer_bidding mb ON mb.bidding_id  = b.bidding_id
        where mb.user_id = ?
        ", array($_SESSION["user_id"]) );

        $res = [
            "html" => loadView('components/'.$this->view.'/views/accounts/Bidding', $d)
        ];

        return  $res;
    }

    public function Cart(){

        $d["list"] = $this->db->Select("
        SELECT o.val_status, o.id, o.order_no, o.created_at,o.type_order , t.item_name, t.price
        FROM cart o
        inner join items t on t.item_id = o.item_id where o.user_id = ? and o.deleted =0
        ", array($_SESSION["user_id"]) );

        $res = [
            "html" => loadView('components/'.$this->view.'/views/accounts/Cart', $d)
        ];

        return  $res;
    }

    public function checkout(){
        $data = getRequestAll();
        
        extract($data);

        $r = $this->db->Select("
        SELECT 
        `cart`.`user_id`,
        `cart`.`total_payment`,
        `cart`.`val_status`,
        `cart`.`deleted`,
        `cart`.`order_no`,
        `cart`.`type_order`,
        `cart`.`item_id`
        FROM cart  where id = ?
        ", array($id) )[0];

        $val = [];
        foreach ($r as $key => $value) {
             $val[] = $value;
        }

        $this->db->Update("update cart SET deleted = 1 WHERE id = ? ", array($id) );
        $this->db->Update("update items SET status = 0 WHERE item_id = ? ", array($r["item_id"]) );


        if(!isset($deleted)) {
            $this->db->Insert("
            INSERT INTO `orders`
            (
            `user_id`,
            `total_payment`,
            `val_status`,
            `deleted`,
            `order_no`,
            `type_order`,
            `item_id`
            )
            VALUES (?,?,?,?,?,?,?)",  $val ) ;
            header('Location: index?page=myorders&view=Orders&type=success&message=Successfully Added!' );

        } else {
            $this->db->Update("update items SET status = 1 WHERE item_id = ? ", array($r["item_id"]) );
            header('Location: index?page=myorders&view=Cart&type=success&message=Successfully Deleted the Order!' );
        }
       


        // Load the view with data
        exit();
    }

    public function AKCNOWLEDGE(){
        $data = getRequestAll();
        
        extract($data);



        $r = $this->db->Select("
        SELECT 
        `bidding`.`item_id`,
        `customer_bidding`.`bidding_id`,
        `customer_bidding`.`quantity`,
        `customer_bidding`.`user_id`,
        'BIDDING' as bid_type
        
        FROM customer_bidding 
        inner join bidding on bidding.bidding_id =    `customer_bidding`.`bidding_id`
        where `customer_bidding`.c_bid_id = ?
        ", array($id) )[0];

        $this->db->Update("update bidding SET val_status = 'ACKNOWLEDGED', awarded_user_id = ?  WHERE bidding_id = ? ", array( $_SESSION["user_id"] ,$r["bidding_id"]) );
        $this->db->Update("update customer_bidding SET val_status = 'ACKNOWLEDGED' WHERE c_bid_id = ? ", array($id) );


        $val = [];
        foreach ($r as $key => $value) {
             $val[] = $value;
        }
        $val[] = rand(1, 999999);

        
        $this->db->Insert("
        INSERT INTO `orders`
        (
        `item_id`,
        `bidding_id`,
        `total_payment`,
        `user_id`,
        `type_order`,
        `order_no`
        )
        VALUES (?,?,?,?,?,?)",  $val ) ;

        // Load the view with data
        header('Location: index?page=myorders&view=Orders&type=success&message=Successfully Added!' );
        exit();
    }

    public function Addresses(){

        $d = [];
        $res = [
            "html" => loadView('components/'.$this->view.'/views/accounts/Addresses', $d)
        ];

        return  $res;
    }

    public function Account(){

        $d = [];

        $res = [
            "html" => loadView('components/'.$this->view.'/views/accounts/Account', $d)
        ];

        return  $res;
    }

    public function paymentAction(){
        $data = getRequestAll();

        extract($data);
        $d["id"] = $id;

        
        $d["details"] = $this->db->Select("select * from payment where payment_id = ?", array($id) )[0];

        $res = [
            'header'=> 'Upload Proof Of Payment',
            "html" => loadView('components/'.$this->view.'/views/accounts/uploadpayments', $d),
            'button' => '<button class="btn btn-primary" type="submit">Upload</button>',
            'action' => 'paymentUploadReference',
            'size' => 'modal-lg'
        ];

        echo json_encode($res);
    }

    public function paymentUploadReference() {
        $data = getRequestAll();

        extract($data);



        // Directory where uploaded images will be stored
        $targetDir = "src/images/payments/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // Create the directory if it doesn't exist
        }

        // File upload path
        $targetFile = $targetDir . basename($_FILES["file"]["name"]);

        // Allowed file types
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        // Check if the uploaded file is an image
        if (isset($_POST) && isset($_FILES["file"])) {
            $check = getimagesize($_FILES["file"]["tmp_name"]);
            if ($check === false) {
                // Load the view with data
                header('Location: ../../customer/customer/index?page=myorders&view=Orders&type=warning&message=File Not Image!');
                exit();
            }

            // Check file type
            if (!in_array($fileType, $allowedTypes)) {
                 // Load the view with data
                 header('Location: ../../customer/customer/index?page=myorders&view=Orders&type=warning&message=Error: Only JPG, JPEG, PNG & GIF files are allowed.!');
                 exit();
            }

            // Check file size (limit: 5MB)
            if ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
                 // Load the view with data
                 header('Location: ../../customer/customer/index?page=myorders&view=Orders&type=warning&message=Error: File size exceeds 5MB.');
                 exit();
            }

            // Attempt to upload file
            if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {

                $proof_of_payment = $targetFile;


                $this->db->Update("update payment SET proof_of_payment = ?, reference_no = ? WHERE payment_id = ? ", array($proof_of_payment, $reference_no, $payment_id) );
         
                // Load the view with data
                header('Location: ../../customer/customer/index?page=myorders&view=Orders&type=success&message=Successfully Added!');
                exit();
                

            } else {
                 
                // Load the view with data
                header('Location: ../../customer/customer/index?page=myorders&view=Orders&type=warning&message=Failed to uplaod!');
                exit();
            }
        } else {
                
            // Load the view with data
            header('Location: ../../customer/customer/index?page=myorders&view=Orders&type=warning&message=Failed to uplaod!');
            exit();
        }

    
    }


    public function terms_and_condition() {
        $data = getRequestAll();

        extract($data);

        $d = $data;

        $res = [
            'header'=> '',
            "html" => loadView('components/'.$this->view.'/views/place_bid_terms', $d),
            'button' => '<button class="btn btn-primary" type="submit">PLACE BID</button>',
            'action' => 'afterSubmit',
            'size' => 'modal-lg'
        ];

        echo json_encode($res);
    }
    public function terms_and_condition_acknowleedge() {
        $data = getRequestAll();

        extract($data);

        $d = $data;

        $res = [
            'header'=> '',
            "html" => loadView('components/'.$this->view.'/views/AKCNOWLEDGE_bid_terms', $d),
            'button' => '<button class="btn btn-primary"  ><a  href="'.$link.'" style="color:white">AKCNOWLEDGE</a></button>',
            'action' => '',
            'size' => 'modal-lg'
        ];

        echo json_encode($res);
    }



}
