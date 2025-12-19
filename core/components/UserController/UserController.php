<?php 

require_once __DIR__ . '../../ComponentHelper/ComponentHelper.php';

class UserController {

    protected $db;
    protected $componentHelper;

    public function __construct($db) {
        $this->db = $db;
        $this->componentHelper = new ComponentHelper($db);
    }


    public function index() {


        $data =  $this->db->Select("SELECT * FROM `system_info` limit 1");

        $data = [
            'title' => $data[0]["title"],
            'content' => 'This is the homepage.',
        ];
        

        // Load the view with data

        if(getSegment()[1] == "") {
            header('Location: /customer/customer/index');
            exit();
        } else {
            echo loadView('components/UserController/pages/login_form', $data);

        }

    }

 

    public function forgot_password(){

        $data = getRequestAll();

        extract($data);

        if(isset($email)) {
            $data = $this->db->Select("select * from users where email = ? OR contact_no LIKE '%".$email."%'  ", array($email) );
            if(count($data) > 0){
    
                $token =  $this->componentHelper->generateRandomString(6);
                $this->db->Update("update users SET code = ? WHERE user_id = ? ", array($token,$data[0]["user_id"]));


                $Body = ' Code : ' .$token;
                $res = $this->componentHelper->sentSMS($data[0]["contact_no"], $Body) ;

				$Body = '<a href="'.$_ENv["URL_HOST"].'otp?email='.$data[0]["email"].'"><button style="padding:12px; background-color:blue;color:white;border:none;">CLICK TO CHANGE PASSWORD</button></a><br><h2>CODE: '.$token.'</h2>';
                $this->componentHelper->sentToEmail($data[0]["email"], "Forgot Password", $Body) ;
				
            


                header('Location: /otp?email='.$data[0]["email"]);
                exit();

            }
    
    
        }
       

        $data =  $this->db->Select("SELECT * FROM `system_info` limit 1");

        $data = [
            'title' => $data[0]["title"],
            'content' => 'This is the homepage.',
        ];

        // Load the view with data
        echo loadView('components/UserController/pages/forgot_password', $data);
    }

    public function otp(){
        $data = getRequestAll();

        extract($data);
        $checkemail = $this->db->Select("select * from users where email = ? ", array($email) );
        

        $time = '';
        if(count($checkemail) < 0 ){
            header('Location: /');
            exit();
        }
        
        
        if(isset($pin)) {
            $code = implode('', $pin);
            $data = $this->db->Select("select * , TIMESTAMPDIFF(MINUTE, created_at, NOW()) expired_veri from users where email = ? and code = ? ", array($email, $code) );
           
            if(count($data) > 0){
                if(isset($type) && $type == "verify") {
                    if($data[0]["expired_veri"] < 5 ){
                        $this->db->Update("update users SET verify = 1 WHERE user_id = ? ", array($data[0]["user_id"]));
                        header('Location: /customer/customer/index?type=success&message=Successfully Registered!');
                    } else {
                        header('Location: /otp?type=verify&email='.$email);
                    }
                } else {
                    header('Location: /changepassword?email='.$email);
                }
            } else {
                 header('Location: /otp?type=verify&email='.$email);
            }

            exit();

        }

        $data =  $this->db->Select("SELECT * FROM `system_info` limit 1");

        $time = $checkemail[0]["created_at"];
        

        $data = [
            'title' => $data[0]["title"],
            'email' => $email,
            'time' => $time,
            'content' => 'This is the homepage.',
        ];

        // Load the view with data
        echo loadView('components/UserController/pages/otp', $data);
    }

    public function changepassword(){
        $data = getRequestAll();

        extract($data);
        
        if(isset($password)) {
            $data = $this->db->Select("select * from users where email = ? ", array($email) );
            if(count($data) > 0){

                $this->db->Update("update users SET password = ? WHERE user_id = ? ", array($password,$data[0]["user_id"]));

                if($data[0]["user_type"] ==5 ) {
                    header('Location: /customer/customer/index?type=success&message=Change Password Successfully!');
                } else {
                    header('Location: /auth');
                }
                exit();
            }
        }

        $data =  $this->db->Select("SELECT * FROM `system_info` limit 1");

        $data = [
            'title' => $data[0]["title"],
            'email' => $email,
            'content' => 'This is the homepage.',
        ];

        // Load the view with data
        echo loadView('components/UserController/pages/changepassword', $data);
    }

    public function userLogin() {
        $data = getRequestAll();
        extract($data);


        // $user_type = (isset($login_type) && $login_type == "customer") ? ' and user_type = 5' : '';

        $data = $this->db->Select("select * from users where status = 1 and deleted = 0 and (email = ? or student_id = ? ) and password = ?  ", array($email, $email,$password) );
        if(count($data) > 0){

            $token = generateToken();
            $this->db->Update("update users SET token = ? WHERE user_id = ? ", array($token,$data[0]["user_id"]));


            $data = $this->db->Select("select *, case 
                when verify is null and TIMESTAMPDIFF(MINUTE, created_at, NOW()) > 5 then 'FAILED'  
                when verify is null and TIMESTAMPDIFF(MINUTE, created_at, NOW()) < 5 then 'TO VERIFY EMAIL' 
                WHEN verify IS NOT NULL AND val_status is null then 'TO VERIFY PUROK PRESIDENT' 
                WHEN verify IS NOT NULL AND val_status = 'CHECKED' then 'TO VERIFY ADMIN' 
                ELSE val_status 
                end as my_status from users where user_id = ? ", array($data[0]["user_id"]) );


            foreach ($data[0] as $key => $value) {
                $_SESSION[$key] = $value;
            }


            $_SESSION["user_active"] = true;
            // if(in_array($_SESSION["user_type"], [5])) {
            //     header('Location: /customer/customer/index');
            // } else {
            //     if($_SESSION["user_type"] ==2 ) {
            //         header('Location: /component/messages/index');
            //     } else {
            //         header('Location: /component/dashboard/index');
            //     }
            // }
            if($_SESSION["verify"] != 1) {
                    session_destroy();
                    $token =  $this->componentHelper->generateRandomString(6);
                    $this->db->Update("update users SET code = ? WHERE email = ? ", array($token,$email));

                    $Body = '<a href="'.$_ENv["URL_HOST"].'otp?email='.$email.'"><button style="padding:12px; background-color:blue;color:white;border:none;">CLICK TO CHANGE PASSWORD</button></a><br><h2>CODE: '.$token.'</h2>';


                    $this->componentHelper->sentToEmail($email, "USER VERIFICATION", $Body) ;

                    header('Location: /otp?type=verify&email='.$email);
            } else {

                $logs = [
                    "user_id" => $_SESSION["user_id"],
                    "description" => "Login At ". Date('Y-m-d H:m a'),
                ];

                $this->db->insertRequestBatchRquest($logs,'logs',false);

            



                header('Location: /component/announcements/index');
            }

          

            // exit();

        } else {
            session_destroy();
            if($login_type != 'customer') {
                header('Location: /auth?type=warning&message=Invalid Credentials!. Please try it agian.');
            } else {
                header('Location: /customer/customer/index?type=warning&message=Invalid Credentials!. Please try it agian.');
            }
            exit();
        }


    }

    public function authRegister(){
        $req = getRequestAll();
        extract($req);


        $data = $this->db->Select("select * from users where student_id = ? and deleted = 0", array($email) );
        if(count($data) > 0){


            session_destroy();

            
            if(isset($user_type) && $user_type == 5) {
                header('Location: /customer/customer/index?page=register&type=warning&message=Student already exist!');
            } else {
                header('Location: /auth?type=warning&message=Student already exist!');
            }
            exit();

        } else {

            
            $token = generateToken();
          
            
            if(isset($user_type) && $user_type == 5) {


                $req["token"] = $token;

                $this->db->insertRequestBatchRquest($req,'users', false);
            
            } else {
                $this->db->Insert("INSERT INTO users (`email`,`username`,`password`, `token`, `user_type`) VALUES (?,?,?,?,?)", [
                    $email,
                    $username,
                    $password,
                    $token,
                    $user_type,
                ]);
            }
            
            session_destroy();


            if(isset($user_type) && $user_type == 5) {

                $token =  $this->componentHelper->generateRandomString(6);
                $this->db->Update("update users SET code = ? WHERE email = ? ", array($token,$email));

				$Body = '<a href="'.$_ENv["URL_HOST"].'otp?email='.$email.'"><button style="padding:12px; background-color:blue;color:white;border:none;">CLICK TO CHANGE PASSWORD</button></a><br><h2>CODE: '.$token.'</h2>';


                $this->componentHelper->sentToEmail($email, "USER VERIFICATION", $Body) ;

                header('Location: /otp?type=verify&email='.$email);

            } else {

           
                header('Location: /auth?type=success&message=Successfully Registered!');
            }

            exit();
        }
    }

    public function userLogout() {
        $getype =isset($_SESSION["user_type"]) ? $_SESSION["user_type"] : 5;



        $logs = [
            "user_id" => $_SESSION["user_id"],
            "description" => "Logout At ". Date('Y-m-d H:m a'),
        ];

        $this->db->insertRequestBatchRquest($logs,'logs',false);

        session_destroy();
        
        // if($getype == 5) {
        //     header('Location: /customer/customer/index');
        // } else {
        //     header('Location: /auth');

        // }
        
        header('Location: /customer/customer/index');

        exit();

    }

    
    public function apiLogin() {
        echo "dafdasfafa";

        $data = getRequestAll();
        extract($data);


        echo json_encode($data);

        // $data = $this->db->Select("select * from users where status = 1 and deleted = 0 and email = ? and password = ?  ", array($email,$password) );
        // if(count($data) > 0){

        //     $token = generateToken();
        //     $this->db->Update("update users SET token = ? WHERE user_id = ? ", array($token,$data[0]["user_id"]));


        //     $data = $this->db->Select("select *, case 
        //         when verify is null and TIMESTAMPDIFF(MINUTE, created_at, NOW()) > 5 then 'FAILED'  
        //         when verify is null and TIMESTAMPDIFF(MINUTE, created_at, NOW()) < 5 then 'TO VERIFY EMAIL' 
        //         WHEN verify IS NOT NULL AND val_status is null then 'TO VERIFY PUROK PRESIDENT' 
        //         WHEN verify IS NOT NULL AND val_status = 'CHECKED' then 'TO VERIFY ADMIN' 
        //         ELSE val_status 
        //         end as my_status from users where user_id = ? ", array($data[0]["user_id"]) );


        //     foreach ($data[0] as $key => $value) {
        //         $_SESSION[$key] = $value;
        //     }


        //     $_SESSION["user_active"] = true;
  
        //     if($_SESSION["verify"] != 1) {
        //             session_destroy();
        //             $token =  $this->componentHelper->generateRandomString(6);
        //             $this->db->Update("update users SET code = ? WHERE email = ? ", array($token,$email));

        //             $Body = '<a href="'.$_ENv["URL_HOST"].'otp?email='.$email.'"><button style="padding:12px; background-color:blue;color:white;border:none;">CLICK TO CHANGE PASSWORD</button></a><br><h2>CODE: '.$token.'</h2>';


        //             $this->componentHelper->sentToEmail($email, "USER VERIFICATION", $Body) ;

        //             header('Location: /otp?type=verify&email='.$email);
        //     } else {

        //         $logs = [
        //             "user_id" => $_SESSION["user_id"],
        //             "description" => "Login At ". Date('Y-m-d H:m a'),
        //         ];

        //         $this->db->insertRequestBatchRquest($logs,'logs',false);

            



        //         // header('Location: /component/dashboard/index');
        //     }

          

        //     // exit();

        // } else {
        //     session_destroy();
        //     if($login_type != 'customer') {
        //         header('Location: /auth?type=warning&message=Invalid Credentials!. Please try it agian.');
        //     } else {
        //         header('Location: /customer/customer/index?type=warning&message=Invalid Credentials!. Please try it agian.');
        //     }
        //     exit();
        // }

    }

}
