<?php 


class MeetingController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->view = "MeetingController";
    }


    public function index() {

        $data = [];


        $data["list"] = $this->db->Select("select *, 
        CASE 
            WHEN `status` IN ('Completed', 'Cancelled') THEN `status` 
            WHEN DATE(`meeting_datetime`) > CURDATE() THEN 'Upcoming'
            WHEN DATE(`meeting_datetime`) = CURDATE() THEN 'Today'
            ELSE 'Cancelled'
        END AS val_status
        from meeting_appointments where deleted = 0", array() );
        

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
            $result = $this->db->Select("select * from meeting_appointments where id = ?", array($id) )[0];
            $d["details"] = $result;
        }



        $res = [
            'header'=> (isset($action) && $action == "add") ? "🗓️ Add Meeting Appointments" : '🗓️ Edit Meeting Appointments',
            "html" => loadView('components/'.$this->view.'/views/modal_details', $d),
            'button' => '<button class="btn btn-primary" type="submit">Submit form</button>',
            'action' => 'afterSubmit'
        ];

        echo json_encode($res);
    }

    public function afterSubmit(){
        $data = getRequestAll();

        extract($data);

        if(isset($id)) {
            $this->db->Update("update meeting_appointments 
            SET meeting_datetime = ?, meeting_with = ?, purpose = ?, location = ?, status = ?, details = ? WHERE id = ? ",
            array($meeting_datetime,  $meeting_with, $purpose, $location, $status, $details, $id ));

            header('Location: index?type=success&message=Successfully Updated!');
            exit();
        } else {

            $this->db->insertRequestBatchRquest($data,'meeting_appointments', false);
            header('Location: index?type=success&message=Successfully Updated!');
            exit();
                
        }
        
    }

    public function delete(){
        $data = getRequestAll();

        extract($data);

        $this->db->Update("update meeting_appointments SET deleted = 1 WHERE id = ? ", array( $id) );


        $res = [
            'status'=> true,
            'msg' => 'Successfully deleted!'
        ];

        echo json_encode($res);
    }






}
