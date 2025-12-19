<?php 



class commonFunctionController {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }


    public function viewdoucment(){
        $data = getRequestAll();

        extract($data);

        $where = "where id = ? ";
        if($column!="false") {
            $where = "where ".$column . ' = ? ';
        }
        $sql = "select $folder, $file from $table   ". $where ;
        $result = $this->db->Select($sql, array($id) )[0];


        $d = [];
        $res = [
            'header'=> 'View Documents',
            "html" =>  loadView('components/commonFunctionController/views/view_document', $d),
            'button' => '<button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>',
            'action' => '',
            'size' => 'modal-lg',
            'images' => [
                $_ENV["URL_HOST"].$result[$folder].'/'.$result[$file]
            ]
        ];

        echo json_encode($res);
    }


    public function viewuserprofile(){
         $data = getRequestAll();

        extract($data);

        $sql = "select u.*, d.name as depatment_name, c.name as college_name from users u left join department d on d.id = u.department_id left join college c ON c.id = d.college_id where user_id = $id  ";

        $d["details"] = $this->db->Select($sql, array() )[0];

        $d["child"] = $this->db->Select("select * from children where parent_id = ? order by age asc", array($id) );

        $res = [
            'header'=> 'Student Information',
            "html" =>  loadView('components/commonFunctionController/views/view_resident_details', $d),
            'button' => '<button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>',
            'action' => '',
            'size' => 'modal-xl'
        ];

        echo json_encode($res);
    }

    public function viewMyORNO(){
        $data = getRequestAll();

        extract($data);

        $sql = "select rr.*,  cs.`name` as category_type, p.`name` purok_name , cs.amount_prrice,
            CONCAT(u.account_first_name, ' ', u.account_last_name) as full_name, u.gender, u.birthdate, 
            al.or_no, al.date_scheduled, cs.generated_document, cs.document_name, u.contact_no, p.id purok_id
            FROM resident_request rr 
            INNER JOIN category_form_sub cs ON cs.sub_id = rr.request_type_id
            inner join users u ON u.user_id = rr.added_by  
            left join approval_logs al ON al.request_id = rr.id and al.`status` = 'APPROVED'
            LEFT JOIN puroks p on p.id = u.purok where rr.id = $id  ";

        $d["details"] = $this->db->Select($sql, array() )[0];

        $button = '';
        $d["content"] = '';


        if($_SESSION["user_type"] == 1 && $d["details"]["generated_document"] && $d["details"]["document_name"])  {
            $button = '<button type="button" class="btn  btn-info" onclick="printDiv(\'printGenerateDocument\')"> 🖨️ Generate Document</button>';
            $d["content"] = loadView('components/commonFunctionController/views/'. $d["details"]["document_name"], $d);
        }




        $res = [
            'header'=> 'Requestion Slip ',
            "html" =>  loadView('components/commonFunctionController/views/view_slip', $d),
            'button' => $button.'<button type="button" class="btn  btn-success" onclick="printDiv(\'printableContent\')">🖨️ Print OR NO.</button><button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>',
            'action' => '',
            'size' => 'modal-lg'
        ];

        echo json_encode($res);
    }

    public function updateTransactionToApproval(){
        $data = getRequestAll();

        extract($data);




        
        if(isset($updatestatus)) {
            //edit 



            $this->db->Update("update resident_request SET status = ?, remarks = ?, lastest_edit_by = ? WHERE id = ? ",
            array($status,  $remarks, $_SESSION["user_id"], $id ));
  

            $approval_logs["request_id"] = $id;
            $approval_logs["status"] = $status;
            $approval_logs["remarks"] = $remarks;
            $approval_logs["date_scheduled"] = isset($date_scheduled) ? $date_scheduled : '';
            $approval_logs["or_no"] =isset($or_no) ?  $or_no : '';
            $approval_logs["added_by"] = $_SESSION["user_id"];

            $this->db->insertRequestBatchRquest($approval_logs,'approval_logs',false);

            header('Location: ../../component/dashboard/index?type=success&message=Successfully Updated!');
            exit();
        }



        $sql = "select rr.* , c.approval_status, c.is_approval from resident_request  rr
        INNER JOIN category_form_sub cs ON cs.sub_id = rr.request_type_id
        INNER JOIN category_form c ON c.id = cs.category_id
        where rr.id = $id  ";

        $d["details"] = $this->db->Select($sql, array() )[0];

        $res = [
            'header'=> 'Approval Stage',
            "html" =>  loadView('components/commonFunctionController/views/view_approval_stage', $d),
            'button' => '<button class="btn btn-primary" type="submit">Submit form</button><button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal">Close</button>',
            'action' => 'component/common-function/updateTransactionToApproval',
            'size' => 'modal-lg'
        ];

        echo json_encode($res); 
    }

}
