<?php 


class PostingController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->Name = "posting";
        $this->view = "PostingController";
    }


    public function index() {

        $req = getRequestAll();

        extract($req);

        $result = $this->db->select('select post_type, count(id) as total FROM posts group by post_type', array());

        $G = [];
        foreach ($result as $key => $value) {
            $G[$value["post_type"]] = $value["total"];
        }

        $data["total"] = $G;


        $data["list"] = $this->db->Select("select * FROM posts", array() );
        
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


    public function afterSubmit(){
        $data = getRequestAll();

        extract($data);
   

        if(isset($id)) {
     
            //edit 
            $table = "posts";

            $where = [
                'id' => $id,
            ];


            $update = $data;
            unset($update["id"]);
            unset($update["attachment"]);

            $folder = 'src/images/posting/uploads/'.time().'/';
            $file = $this->db->handleMultipleFileUpload($data["attachment"], $folder);
            if(count($file) > 0) {
                $update["attachment"] = implode('|', $file);
            }

            $this->db->updateTransaction($table, $update, $where);
      

        } else {
            $this->db->insertRequestBatchRquest($data,'posts','src/images/posting/uploads/');

        }

        
        header('Location: index?type=success&message=Successfully Updated!');
        exit();
    }


    public function getPost(){
        
        $data["list"] = $this->db->Select("select 
            id,
            author AS postedBy,
            post_type AS type,
            post_category,
            title AS subject,
            content,
            attachment,
            created_at AS date,
            post_category AS postedInFull,
            SUBSTRING(post_category, 1, 15) AS postedInAbbr,
            history
        FROM posts
        ORDER BY created_at DESC", array() );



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

        echo json_encode($viewslist);  

       
    }
    public function source() {
        $data = getRequestAll();

        extract($data);

        $d["details"] = false;

        if($action == "edit" && ($id != '' || $id != 'undefined') ) {
            $result = $this->db->Select("select * from posts where id = ?", array($id) )[0];
            $d["details"] = $result;
        }



        $res = [
            'header'=> '📢 Barangay Posting Center',
            "html" => loadView('components/'.$this->view.'/views/modal_details', $d),
            'button' => '<button class="btn btn-primary" type="submit"  onclick="document.getElementById(postContentHidden).value = document.getElementById(postContent).innerHTML;">Update</button>',
            'action' => 'afterSubmit'
        ];

        echo json_encode($res);
    }
  

}
