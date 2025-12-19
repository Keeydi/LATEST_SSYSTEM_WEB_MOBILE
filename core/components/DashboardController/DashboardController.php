<?php 


class DashboardController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->Name = "dashboard";
        $this->view = "DashboardController";
    }


    public function index() {

        $req = getRequestAll();

        extract($req);

        $data = [];


        $data["group1"] = $this->db->Select("select * from category_form where deleted = 0 and `group` =1 order by id asc", array() );
        $data["group2"] = $this->db->Select("select * from category_form where deleted = 0 and `group` =2 order by id asc", array() );


        $data["pending_services"] = $this->db->Select("select c.id, c.`name`, IFNULL(tr.total,0) as total_pending 	 from category_form  c 
            left join (
            select  count(rr.id) as total, c.id
            FROM resident_request rr 
            INNER JOIN category_form_sub cs ON cs.sub_id = rr.request_type_id
            INNER JOIN category_form c ON c.id = cs.category_id
            inner join users u ON u.user_id = rr.added_by  
            LEFT JOIN puroks p on p.id = u.purok
            where rr.`status` = 'PENDING' group by c.id
            ) tr ON tr.id = c.id", array());


        $data["total_resident"] = $this->db->Select("select
            count(CASE 
                WHEN u.civil_status = 'PWD' THEN 5
                WHEN u.civil_status IN ('Separated', 'Divorced') THEN 6
                WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) BETWEEN 0 AND 14 THEN 1
                WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) BETWEEN 15 AND 30 THEN 2
                WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) BETWEEN 31 AND 59 THEN 3
                WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) >= 60 THEN 4
                ELSE 0
            END) AS total,
            (CASE 
                WHEN u.civil_status = 'PWD' THEN 5
                WHEN u.civil_status IN ('Separated', 'Divorced') THEN 6
                WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) BETWEEN 0 AND 14 THEN 1
                WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) BETWEEN 15 AND 30 THEN 2
                WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) BETWEEN 31 AND 59 THEN 3
                WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) >= 60 THEN 4
                ELSE 0
            END) AS category

        FROM users u
        WHERE 
            u.user_type = 5 
            AND u.deleted = 0 
            AND u.status = 1
        GROUP BY  CASE 
                WHEN u.civil_status = 'PWD' THEN 5
                WHEN u.civil_status IN ('Separated', 'Divorced') THEN 6
                WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) BETWEEN 0 AND 14 THEN 1
                WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) BETWEEN 15 AND 30 THEN 2
                WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) BETWEEN 31 AND 59 THEN 3
                WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) >= 60 THEN 4
                ELSE 0
            END", array());

        $data["genderlist"] = $this->db->Select("select count(gender) as total, gender FROM users where  user_type = 5 and deleted = 0 and `status` = 1 and gender is not null group by gender order by gender asc", array() );
 

        $data["puroklist"] = $this->db->Select("select count(user_id) as total,  purok FROM users where  user_type = 5 and deleted = 0 and `status` = 1 and purok is not null  group by purok order by purok asc", array() );


        $data["indigency"] = $this->db->Select("select YEAR(date_requested) AS year_total, count(rr.id) as total
            FROM resident_request rr 
            INNER JOIN category_form_sub cs ON cs.sub_id = rr.request_type_id
            INNER JOIN category_form c ON c.id = cs.category_id
            inner join users u ON u.user_id = rr.added_by  
            LEFT JOIN puroks p on p.id = u.purok
            where cs.document_name = 'indigency'
            group by YEAR(date_requested) ", array() );

        $data["userrlist"] = $this->db->Select("select count(user_id) as total,  user_type FROM users where  deleted = 0 and `status` = 1 and user_type is not null  group by user_type order by user_type asc", array() );    


        $data["activeusers"] = $this->db->Select("select  count(user_id) as total,
            CASE 
                WHEN `status` = 0 THEN  4
                WHEN DATE(created_at) = CURDATE() THEN 3
                WHEN DATE(updated_at) = CURDATE() THEN 1
                ELSE 2
            END AS user_status 
            FROM users 
            where deleted = 0 
            group by 
            CASE 
                WHEN  `status` = 0  THEN  4
                WHEN DATE(created_at) = CURDATE() THEN 3
                WHEN DATE(updated_at) = CURDATE() THEN 1
                ELSE 2
            END", array() ); 

        $data["growhtuser"] = $this->db->Select("select 
                MONTH(created_at) AS `month`,
                COUNT(*) AS total_users
            FROM users
            WHERE YEAR(created_at) = YEAR(CURDATE())
            GROUP BY MONTH(created_at)
            ORDER BY MONTH(created_at)
            ", array() ); 


            return ["content" => loadView('components/'.$this->view.'/views/custom_admin', $data)];


        if($_SESSION["user_type"] == 1) {
            return ["content" => loadView('components/'.$this->view.'/views/custom_admin', $data)];
        } elseif ($_SESSION["user_type"] == 2) {



            $where = '';

            if($_SESSION["user_type"] == '2'){
                $where = ' and u.purok =  '.$_SESSION["purok"].' ';
            }



            $data["list"] = $this->db->Select("select rr.*,  cs.`name` as category_type, p.`name` purok_name , 
            CONCAT(u.account_first_name, ' ', u.account_last_name) as full_name
            FROM resident_request rr 
            INNER JOIN category_form_sub cs ON cs.sub_id = rr.request_type_id
            inner join users u ON u.user_id = rr.added_by  
            LEFT JOIN puroks p on p.id = u.purok
            where rr.deleted = 0 and cs.category_id in (1) $where order by rr.id desc ", array() );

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
            
            

            
            $result = $this->db->Select("select rr.*,  cs.`name` as category_type, p.`name` purok_name , 
            CONCAT(u.account_first_name, ' ', u.account_last_name) as full_name
            FROM resident_request rr 
            INNER JOIN category_form_sub cs ON cs.sub_id = rr.request_type_id
            inner join users u ON u.user_id = rr.added_by  
            LEFT JOIN puroks p on p.id = u.purok
            where rr.deleted = 0 and cs.category_id in (2) $where order by rr.id desc ", array() );

            $viewslist = [];
            if($result) {
                foreach ($result  as $key => $value) {
                    $D = [];
                    foreach ($value as $K => $V) {
                        $D[$K] = $V;
                    }
                    $viewslist[] = $D;
                }
            }

            $data["list2"] = $viewslist;  


            $result = $this->db->Select("select rr.*,  cs.`name` as category_type, p.`name` purok_name , 
            CONCAT(u.account_first_name, ' ', u.account_last_name) as full_name
            FROM resident_request rr 
            INNER JOIN category_form_sub cs ON cs.sub_id = rr.request_type_id
            inner join users u ON u.user_id = rr.added_by  
            LEFT JOIN puroks p on p.id = u.purok
            where rr.deleted = 0 and cs.category_id in (3) $where order by rr.id desc ", array() );

            $viewslist = [];
            if($result) {
                foreach ($result  as $key => $value) {
                    $D = [];
                    foreach ($value as $K => $V) {
                        $D[$K] = $V;
                    }
                    $viewslist[] = $D;
                }
            }

            $data["list3"] = $viewslist;  

            return ["content" => loadView('components/'.$this->view.'/views/custom_presedent', $data)];
        } else {
            return ["content" => loadView('components/'.$this->view.'/views/custom', $data)];
        }
        
    }
    public function js(){
        return [
            $this->view.'/js/custom.js',
        ];
    }

    public function css(){
        return [];
    }




    public function text() {


        echo json_encode(["test"]);

    }

     public function requestform() {
        $data = getRequestAll();

        extract($data);

        $d["details"] = false;

        $result = $this->db->Select("select *, REPLACE( `name`, 'Barangay ', '') AS select_type   from category_form where id = ?", array($id) )[0];
        $d["details"] = $result;


        $d["type"] = $this->db->Select("select * from category_form_sub where category_id = ? and deleted = 0", array($result["id"]) );

        $d["puroks"] = $this->db->Select("select * from puroks ", [] );
        

        $res = [
            'header'=> $result["description"],
            "html" => loadView('components/'.$this->view.'/views/request_form', $d),
            'button' => '<button class="btn btn-'.$result["color_button"].'" type="submit">'.$result["button_name"].'</button>  <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>',
            'action' => 'afterSubmit',
            'size' => 'modal-lg'
        ];

        echo json_encode($res);
    }


    public function afterSubmit(){
        $data = getRequestAll();
        

        extract($data);

        $folder = 'src/images/request_form_document_support/'.time().'/';

        $data["added_by"] = $_SESSION["user_id"];
        $data["date_requested"] = date('Y-m-d');


        $this->db->insertRequestBatchRquest($data,'resident_request',$folder);


        header('Location: index?type=success&message=Successfully Added!');
        exit();
        
        
    }


  

}
