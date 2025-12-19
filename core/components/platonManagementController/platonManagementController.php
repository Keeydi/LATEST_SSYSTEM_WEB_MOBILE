<?php 


class platonManagementController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->view = "platonManagementController";
    }


    public function index() {
        $data = [];

        $data["list"] = $this->db->Select("select p.id, p.name, s.name as sy_name, sec.name as sec_name, 
            CONCAT(u.account_first_name, ' ', u.account_middle_name ,' ', u.account_last_name)  off_name,
            u.username  

            FROM platon p
            left join sy  s ON  s.id = p.sy_id 
            left join section sec ON sec.id = p.section_id
            left join users u ON u.user_id = p.user_id where p.deleted = 0", array() );
        
        return ["content" => loadView('components/'.$this->view.'/views/custom', $data)];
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

        $r = $this->db->Select("select id, name, active from sy where deleted = 0 and active = 1 ", array() )[0];

       $join = ' left join platoon_student ps ON  ps.user_id = u.user_id and ps.platoon_id = 0  '; 
       $where = ' and u.user_id not in (select user_id from platoon_student where deleted = 0) ';
        if($action == "edit" && ($id != '' || $id != 'undefined') ) {
            $result = $this->db->Select("select * from platon where id = ?", array($id) )[0];
            $d["details"] = $result;
            
            // Get current student count for this platoon
            $currentCount = $this->db->Select("SELECT COUNT(*) as count FROM platoon_student WHERE platoon_id = ? AND deleted = 0", array($id));
            $d["current_student_count"] = isset($currentCount[0]) ? $currentCount[0]['count'] : 0;
            $d["remaining_slots"] = 37 - $d["current_student_count"];
            
            $join = ' left join platoon_student ps ON  ps.user_id = u.user_id and ps.platoon_id = '.$id.' and ps.deleted = 0 '; 
            $where = '';
        } else {
            $d["current_student_count"] = 0;
            $d["remaining_slots"] = 37;
        }


        $d['sy'] = $this->db->Select("select id, name, active from sy where deleted = 0 ", array() );
        $d['section'] = $this->db->Select("select id, name from section where deleted = 0 ", array() );
        $d['users'] = $this->db->Select("select user_id id, username  name from users where deleted = 0 and user_type = 2 ", array() );


        $d["list"] = $this->db->Select("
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
        se.name section_name,
        ps.id ps_id,
        IFNULL(ps.deleted,0) deleted
        from users u 
        left join department d on d.id = u.department_id 
        left join college c ON c.id = d.college_id 
        left join sy s ON s.id = u.sy_id
        left join section se ON se.id = u.section_id
        
        $join 
        where u.deleted = 0 and u.user_type = 5  $where ", array() );


        $res = [
            'header'=> (isset($action) && $action == "add") ? "Add" : 'Edit',
            "html" => loadView('components/'.$this->view.'/views/modal_details', $d),
            'button' => '<button class="btn btn-primary" type="submit">Submit form</button>',
            'action' => 'afterSubmit',
            'size' => 'modal-xl'
        ];

        echo json_encode($res);
    }

    public function afterSubmit(){
        $data = getRequestAll();

        extract($data);

        // Count selected students (where deleted = 0)
        $selectedCount = 0;
        $studentData = isset($data['data']) ? $data['data'] : [];
        
        foreach ($studentData as $key => $value) {
            if(isset($value['deleted']) && $value['deleted'] == '0') {
                $selectedCount++;
            }
        }

        // Check 37 student limit
        if($selectedCount > 37) {
            header('Location: index?type=warning&message=Platoon limit exceeded! Maximum 37 students per platoon. You selected '.$selectedCount.' students.');
            exit();
        }

        if(isset($id)) {
            //edit 

            $this->db->Update("update platon SET name = ?, sy_id = ? ,  user_id = ?  WHERE id = ? ",
            array($name, $sy_id,  $user_id, $id  ));

            // Get current students in this platoon
            $currentStudents = $this->db->Select("SELECT user_id, id FROM platoon_student WHERE platoon_id = ? AND deleted = 0", array($id));
            $currentUserIds = [];
            foreach($currentStudents as $cs) {
                $currentUserIds[$cs['user_id']] = $cs['id'];
            }

            // Process student assignments
            if(isset($data['data']) && count($data['data']) > 0) {
                $newUserIds = [];
                
                foreach ($data['data'] as $key => $value) {
                    $userId = $key;
                    $isSelected = isset($value['deleted']) && $value['deleted'] == '0';
                    $newUserIds[] = $userId;
                    
                    if($isSelected) {
                        // Student is selected - add or keep in platoon
                        if(isset($currentUserIds[$userId])) {
                            // Already in platoon, ensure not deleted
                            $this->db->Update("UPDATE platoon_student SET deleted = 0 WHERE id = ?", array($currentUserIds[$userId]));
                        } else {
                            // New student, add to platoon
                            $this->db->Insert("INSERT INTO platoon_student (user_id, platoon_id, deleted) VALUES (?, ?, 0)", 
                                array($userId, $id));
                        }
                    } else {
                        // Student is unselected - remove from platoon
                        if(isset($currentUserIds[$userId])) {
                            $this->db->Update("UPDATE platoon_student SET deleted = 1 WHERE id = ?", array($currentUserIds[$userId]));
                        }
                    }
                }
                
                // Remove any students that were removed from the list entirely
                foreach($currentUserIds as $userId => $psId) {
                    if(!in_array($userId, $newUserIds)) {
                        $this->db->Update("UPDATE platoon_student SET deleted = 1 WHERE id = ?", array($psId));
                    }
                }
            }

            header('Location: index?type=success&message=Successfully Updated!');
            exit();
        } else {
            // Check if platoon name already exists
            $existing = $this->db->Select("SELECT id FROM platon WHERE name = ? AND deleted = 0", array($name));
            if(count($existing) > 0) {
                header('Location: index?type=warning&message=Platoon name already exists! Please choose a different platoon.');
                exit();
            }

            $id = $this->db->Insert("INSERT INTO platon (`name`, `sy_id`,  `user_id`) VALUES (?,?,?)", [
                $name, $sy_id, $user_id
            ]);

            if(isset($data['data']) && count($data['data']) > 0 ) {
                foreach ($data['data'] as $key => $value) {
                    if(isset($value['deleted']) && $value['deleted'] == '0') {
                        $rows = [];
                        $rows["user_id"] = $key;
                        $rows["platoon_id"] = $id;
                        $rows["deleted"] = 0;
                        $this->db->insertRequestBatchRquest($rows,'platoon_student', false);
                    }
                }
            }
            
            header('Location: index?type=success&message=Successfully Registered!');
            exit();
        }
        
    }

    public function delete(){
        $data = getRequestAll();

        extract($data);

        $this->db->Update("update platon SET deleted = 1 WHERE id = ? ", array( $id) );


        $res = [
            'status'=> true,
            'msg' => 'Successfully deleted!'
        ];

        echo json_encode($res);
    }


  

}
