<?php 


class ReportandchartsController {

    protected $db;

    public function __construct($db) {
        $this->db = $db;
        $this->Name = "reportandcharts";
        $this->view = "ReportandchartsController";
    }


    public function index() {

        $req = getRequestAll();

        extract($req);


        $data["populationresident_year"] = $this->db->Select("select  YEAR(attended_date) AS `year`, COUNT(*) AS total_users FROM attendance u where   u.student_id = ?  group by YEAR(attended_date)", array($_SESSION["user_id"]));


        $data["populationresident_month"] = $this->db->Select("select  MONTH(attended_date) AS `year`, COUNT(*) AS total_users FROM attendance u where   u.student_id = ?  group by MONTH(attended_date)", array($_SESSION["user_id"]));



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




    public function exportFunctionData() {
        $req = getRequestAll();

        extract($req);

        $data = [];
        if(isset($table)) {

            $data = $this->{$table}();
        
        }


        $filename = $name.'.csv';

        // Set CSV file headers
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename='.$filename.'');

        // Open PHP output stream
        $output = fopen('php://output', 'w');

        // Write rows to CSV
        foreach ($data as $row) {
            fputcsv($output, $row);
        }

        // Close the stream (optional here since script ends)
        fclose($output);
        exit;

    }


    public function users(){

         $data = $this->db->Select("select
                u.created_at,
                YEAR(created_at) year_created,
                MONTH(created_at) month_created,
                u.purok,
                u.account_first_name,
                u.account_middle_name,
                u.account_last_name,
                u.gender,
                u.citizenship,
                u.address,
                u.birthplace,
                u.phone,
                u.religion,
                u.occupation,
                u.monthly_income,
                u.birthdate,
                u.age,
                (CASE 
                    WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) BETWEEN 0 AND 14 THEN 'Children'
                    WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) BETWEEN 15 AND 30 THEN 'Young Adults'
                    WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) BETWEEN 31 AND 59 THEN 'Adults'
                    WHEN TIMESTAMPDIFF(YEAR, u.birthdate, CURDATE()) >= 60 THEN 'Senior Citizens'
                    ELSE null
                END) AS category,
                u.civil_status,
                case when u.is_4ps = 1 then 'YES' else 'NO' END  as is_4ps,
                case when u.is_pwd = 1 then 'YES' else 'NO' END  as is_pwd,
                case when u.is_indigent = 1 then 'YES' else 'NO' END  as is_indigent,
                case when u.occupation is null THEN 'Underemployed' else 'Employeed' end as Underemployed,
                u.household_size,
                u.housing_type,
                u.education,
                u.s_firstname,
                u.s_middlename,
                u.s_lastname,
                u.s_date,
                u.s_placebirth,
                u.s_age,
                u.s_gender
            FROM users u
            WHERE 
                u.user_type = 5 
                AND u.deleted = 0 
                AND u.status = 1
            ORDER BY u.purok , u.birthdate asc
            ", array());

        $row = [
            ['Datetime Created', 'Year Created', 'Month Created', 'Purok', 'First Name', 'Middle Name', 'Last Name', 'Gender', 'Citizenship','Address','Birtplace','Phone NO#','Religion', 'Occupation', 'Monthly Income', 'Birthdate', 'Age','Category Age', 'Civil Status','4ps','PWD','Indigent','Underemployed','Household Size', 'Housing Type', 'Education','Spouse Fisrt Name', 'Spouse Middle Name', 'Spouse Last Name','Spouse Birth Date', 'Place of Birth', 'Age', 'Gender']
        ];

        foreach ($data as $key => $value) {
            $r = [];
            foreach ($value as  $value) {
               $r[] = $value;
            }

            $row[] = $r;
        }

        return $row;

    }

    public function resident_request(){
        $req = getRequestAll();

        extract($req);

        $data = $this->db->Select("
        select   rr.id as transaction_id,   cs.`name`,  u.* 
        FROM resident_request rr 
        INNER JOIN category_form_sub cs ON cs.sub_id = rr.request_type_id
        INNER JOIN category_form c ON c.id = cs.category_id
        inner join v_resident_list_details u ON u.user_id = rr.added_by  
        where c.id = ? and u.purok is not null  ", array($id));

        $row = [
            ['Transaction ID','Type','Datetime Created', 'Year Created', 'Month Created', 'Purok', 'First Name', 'Middle Name', 'Last Name', 'Gender', 'Citizenship','Address','Birtplace','Phone NO#','Religion', 'Occupation', 'Monthly Income', 'Birthdate', 'Age','Category Age', 'Civil Status','4ps','PWD','Indigent','Underemployed','Household Size', 'Housing Type', 'Education','Spouse Fisrt Name', 'Spouse Middle Name', 'Spouse Last Name','Spouse Birth Date', 'Place of Birth', 'Age', 'Gender']
        ];

        foreach ($data as $key => $value) {
            $r = [];
            foreach ($value as  $value) {
               $r[] = $value;
            }

            $row[] = $r;
        }

        return $row;
    }

       public function resident_rate(){
        $req = getRequestAll();

        extract($req);

        $data = $this->db->Select("
        select   rr.id as transaction_id,   cs.`name`, rr.rate,  u.* 
        FROM resident_request rr 
        INNER JOIN category_form_sub cs ON cs.sub_id = rr.request_type_id
        INNER JOIN category_form c ON c.id = cs.category_id
        inner join v_resident_list_details u ON u.user_id = rr.added_by  
        where c.id = ? and u.purok is not null  ", array($id));

        $row = [
            ['Transaction ID','Type','Rate','Datetime Created', 'Year Created', 'Month Created', 'Purok', 'First Name', 'Middle Name', 'Last Name', 'Gender', 'Citizenship','Address','Birtplace','Phone NO#','Religion', 'Occupation', 'Monthly Income', 'Birthdate', 'Age','Category Age', 'Civil Status','4ps','PWD','Indigent','Underemployed','Household Size', 'Housing Type', 'Education','Spouse Fisrt Name', 'Spouse Middle Name', 'Spouse Last Name','Spouse Birth Date', 'Place of Birth', 'Age', 'Gender']
        ];

        foreach ($data as $key => $value) {
            $r = [];
            foreach ($value as  $value) {
               $r[] = $value;
            }

            $row[] = $r;
        }

        return $row;
    }





  

}
