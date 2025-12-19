<?php

class AuthMiddleware {
    protected $db;
    protected $json_data;

    protected $allow = ["auth","authRegister","forgot_password","otp","changepassword","","/","customer" ];
    protected $config = ["changepassword" ];

    protected $template = ["component", "customer" ];


    public function __construct($db) {
        $this->db = $db;
    }

    public function handle() {
        $this->json_data =  getRequestAll();


        $this->viewpage();



        $segment1 = isset(getSegment()[1]) ? getSegment()[1] : '';
        
        if (in_array($segment1, $this->allow)) {
            if($this->loginUserAuth()) {     
                
                if(!in_array($segment1, $this->template) && !in_array($segment1, $this->allow)) {
                    header('Location: /LATEST_SSYSTEM_WEB_MOBILE/core/component/dashboard/index');
                    exit;
                } 
            } 
        }  else {
            if(!$this->loginUserAuth()) {   
                // Prevent redirect loop - if already on customer page, don't redirect
                $currentPath = isset(getSegment()[1]) ? getSegment()[1] : '';
                $currentController = isset(getSegment()[2]) ? getSegment()[2] : '';
                
                if ($currentPath === 'customer' && $currentController === 'customer') {
                    // Already on customer page, allow access
                    return;
                }
                
                $token = "";
                if(isset($_SESSION["viewpapgeauth"])) { 
                    $token = $_SESSION["viewpapgeauth"];
                }
                session_destroy();

                $_SESSION["viewpapgeauth"] = $token;

                header('Location: /LATEST_SSYSTEM_WEB_MOBILE/core/customer/customer/index');
                exit();
            }
        }
        
    }

    public function viewpage(){
        $token = generateToken();

        if(!isset($_SESSION["viewpapgeauth"])) { 
            $_SESSION["viewpapgeauth"] = $token;

            $view_page = [
                "token" => $token
            ];

            $this->db->insertRequestBatchRquest($view_page,'view_page');
        }
    }

    private function loginUserAuth(){

        if(isset($_SESSION["token"])) {

            $data = $this->db->Select("select * from users where token = ? and verify = 1 ", array($_SESSION["token"]) );
            if(count($data) > 0){
                return true;
            } else {
                return false;
            }



        }

        return false;


    }

}
