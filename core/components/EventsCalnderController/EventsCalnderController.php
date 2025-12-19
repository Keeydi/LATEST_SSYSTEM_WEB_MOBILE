<?php 


class EventsCalnderController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->Name = "eventsCalnder";
        $this->view = "EventsCalnderController";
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


    public function getListofEvent(){


        $result = $this->db->select("
            select id, title, 
            DATE_FORMAT(event_date, '%Y-%m-%d') AS `date`, 
            DATE_FORMAT(event_date, '%h:%i %p') AS `time`, 
            location,  content as `description`
            FROM posts where post_type = 'Event'
            ORDER BY event_date ASC ", array());

        $G = [];
        foreach ($result as $key => $value) {
            foreach ($value as $K => $V) {
                  $D[$K] = $V;
            }
            $G[] = $D;
        }


        echo json_encode($G);
    }

  

}
