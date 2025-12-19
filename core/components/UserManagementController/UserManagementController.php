<?php 


class UserManagementController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->view = "UserManagementController";
    }


    public function index() {

        $data = [];

        $data['purok'] = $this->db->Select("select id, name from puroks  ", array() );

        $data["list"] = $this->db->Select("
        select 
        user_id as id, 
        username,
        email `name`,
        purok,
        case when user_type = 1 then 'Admin' when user_type = 2 then 'Officer'  else  'Cadet' end as `role`,
        created_at dateCreated,
        case when  `status` = 1 then 'Active' else 'Inactive' end as `status`
        from users 
        where deleted = 0 and user_id != 1 ", array() );
        

        $viewslist = [];
        if($data["list"]) {
            foreach ($data["list"]  as $key => $value) {
                $D = [];
                foreach ($value as $K => $V) {
                    $D[$K] = $V;
                }
                $viewslist[] = $D;
            }
        }

        $data["list"] = $viewslist;


        return ["content" => loadView('components/'.$this->view.'/views/custom', $data)];

    }

    public function viewlist(){

    }

    public function js(){
        return [
            $this->view.'/js/custom.js',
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
            $result = $this->db->Select("select * from users where user_id = ?", array($id) )[0];
            $d["details"] = $result;
        }


        $d['purok'] = $this->db->Select("select id, name from puroks  ", array() );

        $res = [
            'header'=> (isset($action) && $action == "add") ? "Add New Officer" : 'Edit Officer',
            "html" => loadView('components/'.$this->view.'/views/modal_details', $d),
            'button' => '<button class="btn btn-primary" type="submit">Submit form</button>',
            'action' => 'afterSubmit'
        ];

        echo json_encode($res);
    }

    public function afterSubmit(){
        $data = getRequestAll();

        extract($data);

        if(isset($user_id)) {
            //edit 

            $this->db->Update("update users SET username = ?, email = ?, password = ?, user_type = ?, status = ?, contact_no = ?, account_first_name = ? , account_last_name = ? WHERE user_id = ? ",
             array($username,  $email, $password, $user_type, $status, $contact_no, $account_first_name , $account_last_name, $user_id ));
  
            header('Location: index?type=success&message=Successfully Updated!');
            exit();
        } else {
            $data = $this->db->Select("select email from users where email = ? and deleted = 0", array($email) );
            if(count($data) > 0){

                header('Location: index?type=warning&message=Email already exist!.Please user another email!');
                exit();

            } else {

                $token = generateToken();
                $this->db->Insert("INSERT INTO users (`email`,`username`,`password`, `token`, `user_type`, `contact_no`, `account_first_name` ,`account_last_name`) VALUES (?,?,?,?,?,?,?,?)", [
                    $email,
                    $username,
                    $password,
                    $token,
                    $user_type,
                    $contact_no,
                    $account_first_name,
                    $account_last_name
                ]);
                
                header('Location: index?type=success&message=Successfully Registered!');
                exit();
            }
        }
        
    }

    public function delete(){
        $data = getRequestAll();

        extract($data);

        $this->db->Update("update users SET deleted = 1 WHERE user_id = ? ", array( $id) );


        $res = [
            'status'=> true,
            'msg' => 'Successfully deleted!'
        ];

        echo json_encode($res);
    }






}
