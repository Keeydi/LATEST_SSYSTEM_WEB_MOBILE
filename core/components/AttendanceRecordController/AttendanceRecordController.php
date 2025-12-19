<?php 


class AttendanceRecordController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->Name = "attendanceRecord";
        $this->view = "AttendanceRecordController";
    }


    public function index() {

        $req = getRequestAll();

        extract($req);
        $where = '';
        if($_SESSION["user_type"] == '5'){
            $where = ' where  a.student_id =  '.$_SESSION["user_id"].' ';
        }


        // if($_SESSION["user_type"] == '2'){
        //     $where = ' and u.purok =  '.$_SESSION["purok"].' ';
        // }


  

        $data["list"] = $this->db->Select("select a.*, 
            CONCAT(oic.account_first_name, oic.account_last_name ) oic_name,
            CONCAT(s.account_first_name, s.account_last_name ) s_name,
            p.name  as p_name,
            sy.name as sy_name,
            d.name as depatment_name,
            c.name as college_name ,
            se.name section_name
            FROM attendance a
            inner join users oic ON a.added_by = oic.user_id
            inner join users s ON s.user_id = a.student_id
            inner join platon p ON p.id = a.platoon_id
            inner join sy ON sy.id = p.sy_id
            left join department d on d.id = s.department_id 
            left join college c ON c.id = d.college_id 
            left join section se ON se.id = s.section_id $where ", array() );

        $viewslist = [];
        if($data["list"]) {
            $i = 1;
            foreach ($data["list"]  as $key => $value) {
                $D = [];
                foreach ($value as $K => $V) {
                    $D[$K] = $V;
                }

             

                $status = $value['status'] ?? 'PENDING';
               

                switch ($status) {
                    case 'Present': $badgeClass = 'success'; break;
                    case 'Absent': $badgeClass = 'danger'; break;
                    case 'PENDING': $badgeClass = 'primary'; break;
                    case 'Late': $badgeClass = 'info'; break;
                }
                
                $D["status_html"] = '<span class="badge bg-'.$badgeClass.'">'.$status.'</span>';
                $D["iteration"] = $i;
                
                $viewslist[] = $D;
                $i++;
            }
        }

        $data["list"] = $viewslist;        



        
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




    public function text() {


        echo json_encode(["test"]);

    }

  

}
