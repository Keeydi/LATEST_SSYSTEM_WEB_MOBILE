<?php 


class OfficalsROTCController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->Name = "OfficalsROTC";
        $this->view = "OfficalsROTCController";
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


    public function addContact(){
        $data = getRequestAll();
        $this->db->insertRequestBatchRquest($data,'contacts',false);

    
        header('Location: index?type=success&message=Successfully Updated!');
        exit();
    }

    public function updateOfficials(){

        // Read raw input
        $json = file_get_contents('php://input');

        // Decode JSON to PHP array or object
        $data = json_decode($json, true); // `true` makes it an associative array


        $check = $this->db->select("
        SELECT position, name, contact, email, photo FROM officials where position = ? ", array($data["position"]));

        if(count($check) > 0) {

            $this->db->Update("update officials SET name = ?, contact = ?, photo = ? WHERE position = ? ",
            array($data["name"],  $data["contact"], $data["photo"], $data["position"] ));

        } else {
            $this->db->insertRequestBatchRquest($data,'officials',false);

        }

        echo json_encode(["success" => true]);
    }
    public function getListofOffical() {


        $result = $this->db->select("
            SELECT position, name, contact, email, photo FROM officials", array());

        $G = [];
        foreach ($result as $key => $value) {
            foreach ($value as $K => $V) {
                  $D[$K] = $V;
            }
            $G[] = $D;
        }


        echo json_encode($G);

    }

    public function get_contacts(){
        $result = $this->db->select("
            SELECT * FROM contacts ORDER BY id DESC", array());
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
