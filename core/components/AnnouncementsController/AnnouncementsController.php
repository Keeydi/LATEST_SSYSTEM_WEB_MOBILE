<?php 


class AnnouncementsController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->Name = "announcements";
        $this->view = "AnnouncementsController";
    }


    public function index() {

        $req = getRequestAll();

        extract($req);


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

  

}
