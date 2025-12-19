<?php 


class userLogsController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->Name = "userLogs";
        $this->view = "userLogsController";
    }


    public function index() {

        $req = getRequestAll();

        extract($req);


        $data["list"] = $this->db->Select("select l.*, u.username FROM `logs` l inner join users u ON u.user_id = l.user_id ", array() );
        
        return ["content" => loadView('components/'.$this->view.'/views/custom', $data)];
        
    }

  

}
