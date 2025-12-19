<?php 


class ResidentManagementController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->view = "ResidentManagementController";
    }


    public function index() {

        $data = [];

        $data['purok'] = $this->db->Select("select id, name from puroks  ", array() );



        $where = '';

        // if($_SESSION["user_type"] == '2'){
        //     $where = ' and purok =  '.$_SESSION["purok"].' ';
        // }

        $data["list"] = $this->db->Select("
        select 
       u.user_id as id, 
        u.username,
        u.email ,
        u.purok,
        'Resident' `role`,
        u.created_at dateCreated,
        case when  u.`status` = 1 then 'Active' else 'Inactive' end as `status`,
        CONCAT(u.account_first_name, ' ', u.account_middle_name ,' ', u.account_last_name) as full_name,
        u.birthplace,
        u.gender,
        u.civil_status,
        u.phone,
         u.platoon_id,
        'VERIFIED' val_status,
        u.student_id,
        d.name as depatment_name,
         c.name as college_name ,
         s.name sy_name,
         se.name section_name
        from users u 
        left join department d on d.id = u.department_id 
        left join college c ON c.id = d.college_id 
        left join sy s ON s.id = u.sy_id
        left join section se ON se.id = u.section_id
        where u.deleted = 0 and u.user_type = 5  $where ", array() );
        

        $viewslist = [];
        if($data["list"]) {
            foreach ($data["list"]  as $key => $value) {
                $D = [];
                foreach ($value as $K => $V) {
                    $D[$K] = $V;
                }
                $D["button"] = '';
                if($value["val_status"] == "TO VERIFY PUROK PRESIDENT" && $_SESSION["user_type"] == '2') {
                    $D["button"] = '<button class="btn   btn-primary btn-sm delete" data-status="CHECKED" data-id="'.$value["id"].'">CHECKED</button> | <button class="btn   btn-danger btn-sm delete" data-status="DECLINE" data-id="'.$value["id"].'">DECLINE</button>';
                }

                if($value["val_status"] == "TO VERIFY ADMIN" && $_SESSION["user_type"] == '1') {
                    $D["button"] = '<button class="btn   btn-primary btn-sm delete" data-status="APPROVED" data-id="'.$value["id"].'">APPROVED</button> | <button class="btn   btn-danger btn-sm delete" data-status="DISAPPROVED" data-id="'.$value["id"].'">DISAPPROVED</button>';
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
        $d['department'] = $this->db->Select("select id, CONCAT(code, '-',name) as name from department where deleted = 0  ", array() );


        
        $d["purok"] = $this->db->Select("select
            p.id, 
            CONCAT(s.name, ' - ',  sec.name , ' - ', p.name )  name,
            COALESCE(ps_count.student_count, 0) as student_count
            FROM platon p
            left join sy  s ON  s.id = p.sy_id 
            left join section sec ON sec.id = p.section_id
            left join users u ON u.user_id = p.user_id 
            left join (
                SELECT platoon_id, COUNT(*) as student_count 
                FROM platoon_student 
                WHERE deleted = 0 
                GROUP BY platoon_id
            ) ps_count ON ps_count.platoon_id = p.id
            where p.deleted = 0", array() );

        $res = [
            'header'=> (isset($action) && $action == "add") ? "Add Student" : 'Edit Student',
            "html" => loadView('components/'.$this->view.'/views/modal_details', $d),
            'button' => '<button class="btn btn-primary" type="submit">Submit form</button>',
            'action' => 'afterSubmit'
        ];

        echo json_encode($res);
    }

    public function afterSubmit(){
        $data = getRequestAll();

        extract($data);


        $r = $this->db->Select("select email from users where email = ? and deleted = 0", array($email) );
        if(count($r) > 0){

            header('Location: index?type=warning&message=Email already exist!.Please user another email!');
            exit();

        } else {
            // Check if student_id already exists
            if(isset($student_id) && $student_id != '') {
                $checkStudent = $this->db->Select("select user_id from users where student_id = ? and deleted = 0", array($student_id) );
                if(count($checkStudent) > 0){
                    header('Location: index?type=warning&message=Student ID already exists!');
                    exit();
                }
            }

            $token = generateToken();
            
            $data["token"] = $token;
            $data["verify"] = 1;
            
            // If username/password not provided, generate default ones
            if(!isset($username) || $username == '') {
                $data["username"] = isset($student_id) ? $student_id : 'student_' . time();
            }
            if(!isset($password) || $password == '') {
                $data["password"] = isset($student_id) ? $student_id : 'password123'; // Default password, officer should change this
            }

            $this->db->insertRequestBatchRquest($data,'users', '');
            header('Location: index?type=success&message=Successfully Registered! Username and password can be updated by officer.');
            exit();
        }
        
    }

    public function delete(){
        $data = getRequestAll();

        extract($data);

        $this->db->Update("update users SET val_status = ? WHERE user_id = ? ", array( $status, $id) );


        $res = [
            'status'=> true,
            'msg' => 'Successfully Updated!'
        ];

        echo json_encode($res);
    }


    public function exportData() {
        // Filename
        $filename = "Resident`s List Date:" . date('Ymd_His') . ".csv";

        // Set headers to force download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="' . $filename . '"');

        // Output buffer
        $output = fopen("php://output", "w");

        // Optional: Add column headers
        fputcsv($output, ['ID', 'Username', 'Email', 'Purok', 'Role','Date Created','User Status','Full Name','Birthplace','Gender','Civil Status','Phone',
    'Status']); // Change as needed

        // Query data
        
        $where = '';

        if($_SESSION["user_type"] == '2'){
            $where = ' and purok =  '.$_SESSION["purok"].' ';
        }

        $result = $this->db->Select("
            select 
            user_id as id, 
            username,
            email ,
            purok,
            'Resident' `role`,
            created_at dateCreated,
            case when  `status` = 1 then 'Active' else 'Inactive' end as `status`,
            CONCAT(account_first_name, ' ', account_middle_name ,' ', account_last_name) as full_name,
            birthplace,
            gender,
            civil_status,
            phone,

            case 
            when verify is null and TIMESTAMPDIFF(MINUTE, created_at, NOW()) > 5 then 'FAILED'  
            when verify is null and TIMESTAMPDIFF(MINUTE, created_at, NOW()) < 5 then 'TO VERIFY EMAIL' 
            WHEN verify IS NOT NULL AND val_status is null then 'TO VERIFY PUROK PRESIDENT' 
            WHEN verify IS NOT NULL AND val_status = 'CHECKED' then 'TO VERIFY ADMIN' 
            ELSE val_status 
            end as val_status
            from users 
            where deleted = 0 and user_type = 5  $where ", array() );

 
        foreach ($result as $key => $value) {
            fputcsv($output, $value);
        }

        fclose($output);
        exit;
    }




}
