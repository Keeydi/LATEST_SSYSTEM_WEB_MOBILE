<?php 


class MyprofileController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->Name = "myprofile";
        $this->view = "MyprofileController";
    }


    public function index() {

        $req = getRequestAll();

        extract($req);


        $data["child"] = $this->db->Select("select * from children where parent_id = ? order by age asc", array($_SESSION["user_id"]) );


        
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




    public function afterSubmit() {


        $data = getRequestAll();

        extract($data);

         //edit 
        $table = "users";
        $table_children = "children";

        $where = [
            'user_id' => $_SESSION["user_id"],
        ];


        $update = $data;

        unset($update["barang_file"]);
        unset($update["valid_id_file"]);
        unset($update["upload_income_file"]);
        unset($update["childrennew"]);
        unset($update["updatechild"]);




        if(isset($data["childrennew"]) && count($data["childrennew"]) > 0 ) {

            foreach ($data["childrennew"] as $key => $value) {
                $value["parent_id"] = $_SESSION["user_id"];

                $this->db->insertRequestBatchRquest($value,'children',false);
            }
        }


        if(isset($data["updatechild"]) && count($data["updatechild"]) > 0 ) {

            foreach ($data["updatechild"] as $key => $value) {

                $childwhere = [
                    'id' => $value["id"]
                ];

                unset($value["id"]);

                $this->db->updateTransaction($table_children, $value, $childwhere);
            }
        }

        $folder = 'src/images/barangayid/'.time().'/';
        $file = $this->db->handleMultipleFileUpload($data["barang_file"], $folder);
        if(count($file) > 0) {
            $update["barang_file"] = implode('|', $file);
        }


        $folder = 'src/images/validid/'.time().'/';
        $file = $this->db->handleMultipleFileUpload($data["valid_id_file"], $folder);
        if(count($file) > 0) {
            $update["valid_id_file"] = implode('|', $file);
        }

        $folder = 'src/images/uploadincome/'.time().'/';
        $file = $this->db->handleMultipleFileUpload($data["upload_income_file"], $folder);
        if(count($file) > 0) {
            $update["upload_income_file"] = implode('|', $file);
        }

        $this->db->updateTransaction($table, $update, $where);



        header('Location: index?type=success&message=Successfully Updated!');
        exit();

    }


    public function source(){
        $data = getRequestAll();

        extract($data);


        $result = $this->db->Select("select * from users where user_id = ?", array($_SESSION["user_id"]) )[0];

        $d["details"] = $result;

        $d['purok'] = $this->db->Select("select id, name from puroks  ", array() );
        $d["child"] = $this->db->Select("select * from children where parent_id = ? order by age asc", array($_SESSION["user_id"]) );

        $res = [
            'header'=> "My Personal Information",
            "html" => loadView('components/'.$this->view.'/views/view_modal', $d),
            'button' => '<button class="btn btn-primary" type="submit">Submit form</button>',
            'action' => 'afterSubmit',
            'size' => 'modal-xl'
        ];

        echo json_encode($res);
    }

  

}
