<?php 

function dd($data){
    echo "<pre>";
        var_dump($data);
    echo "</pre>";
}

function getSegment(){
    $uri = $_SERVER['REQUEST_URI'];

    if (false !== $pos = strpos($uri, '?')) {
        $uri = substr($uri, 0, $pos);
    }

    $uri = rawurldecode($uri);

    // Strip the base path from URI
    $basePath = '/LATEST_SSYSTEM_WEB_MOBILE/core';
    if (strpos($uri, $basePath) === 0) {
        $uri = substr($uri, strlen($basePath));
    }
    // Ensure URI starts with /
    if (empty($uri) || $uri[0] !== '/') {
        $uri = '/' . $uri;
    }

    $uri = explode('/',$uri);

    return $uri;

}

function getRequestAll(){
    // Check request method
    $method = $_SERVER['REQUEST_METHOD'];
    $data = [];
    switch ($method) {
        case 'GET':
            $data = $_GET; // Handle GET requests
            break;
            
        case 'POST':
            $data = $_POST; // Handle POST requests
            $data = array_merge($data, $_FILES);
            break;

        case 'PUT':
            $input_data = file_get_contents('php://input'); // Handle PUT requests
            $data = json_decode($input_data, true); // Assuming JSON payload
            break;
            
        case 'DELETE':
            $input_data = file_get_contents('php://input'); // Handle DELETE requests
            $data = json_decode($input_data, true); // Assuming JSON payload
            break;
    }
   
    return $data;

}


function generateToken($length = 32) {
    // Generate random bytes
    $token = bin2hex(random_bytes($length / 2)); // Convert to hexadecimal format
    return $token;
}

function formatControllerName($string) {
    // Replace hyphens with spaces to create separate words
    $string = str_replace('-', ' ', $string);

    // Capitalize the first letter of each word
    $string = ucwords($string);

    // Remove spaces to merge the words back together
    $string = str_replace(' ', '', $string);

    return $string;
}

function sideBarDetails() {

    if($_SESSION["user_type"] == 1 ) {
        $componentPages = [
            'System Module' => [

                "posting" =>    [
                        "Title" => 'Posting',
                        "Description" => "Posting",
                        "icon" => 'bi-megaphone',
                        'child' => []
                ],


                "residentManagement" =>    [
                        "Title" => 'Students',
                        "Description" => "Students",
                        "icon" => 'bi-people',
                        'child' => []
                ],
               

                "meeting" =>    [
                        "Title" => 'Meeting Appt.',
                        "Description" => "Meeting Appt.",
                        "icon" => 'bi-calendar-check',
                        'child' => []
                ],
            

                "announcements" =>    [
                        "Title" => 'Announcements ',   
                        "Description" => "Announcements ",
                        "icon" => 'bi-bell',
                        'child' => []
                ],

             
                "report" =>    [
                        "Title" => 'Report ',   
                        "Description" => "Report ",
                        "icon" => 'bi-database',
                        'child' => [
                                "attendanceRecord" =>    [
                                        "Title" => 'Attendance Record',
                                        "Description" => "Attendance Record ",
                                        "icon" => 'bi-database',
                                        'child' => []
                                ],

                                "residentManagement" =>    [
                                        "Title" => 'List Of Cadets',
                                        "Description" => "List Of Cadets ",
                                        "icon" => 'bi-list',
                                        'child' => []
                                ],

                                "listOfOfficers" =>    [
                                        "Title" => 'List Of Officers',
                                        "Description" => "List Of Officers ",
                                        "icon" => 'bi-list',
                                        'child' => []
                                ],
                        ]
                ],

                // "barangayrequestAssitance" =>    [
                //         "Title" => 'Attendance Record',
                //         "Description" => "Attendance Record ",
                //         "icon" => 'bi-database',
                //         'child' => []
                // ],
                // "taskmnagement" =>    [
                //         "Title" => 'Task Management ',   
                //         "Description" => "Task Management ",
                //         "icon" => 'bi-list-task',
                //         'child' => []
                // ],

                // "reportandcharts" =>    [
                //         "Title" => 'Reports & Charts ',   
                //         "Description" => "Reports & Charts ",
                //         "icon" => 'bi-bar-chart-line',
                //         'child' => []
                // ],

                "eventsCalnder" =>    [
                        "Title" => 'Events Calendar ',   
                        "Description" => "Events Calendar ",
                        "icon" => 'bi-calendar-event',
                        'child' => []
                ],

                
                // "docrepository" =>    [
                //         "Title" => 'Docs. Repository ',   
                //         "Description" => "Docs. Repository ",
                //         "icon" => 'bi-folder2-open',
                //         'child' => []
                // ],
                
                "OfficalsROTC" =>    [
                        "Title" => 'Officials & Contacts ',   
                        "Description" => "Officials & Contacts ",
                        "icon" => 'bi-person-vcard',
                        'child' => []
                ],

                 "userManagement" =>    [
                        "Title" => 'Users',   
                        "Description" => "Users",
                        "icon" => 'bi-person-gear',
                        'child' => []
                ],


                
               
                "platonManagement" =>    [
                        "Title" => 'Platoon  ',   
                        "Description" => "Platoon  ",
                        "icon" => 'bi-person-gear',
                        'child' => []
                ],

               

             

                 
                "setup" =>    [
                        "Title" => 'Setup',   
                        "Description" => "Setup",
                        "icon" => 'bi-wrench',
                        'child' => [
                                "collegeManagement" =>    [
                                        "Title" => 'College ',   
                                        "Description" => "College ",
                                        "icon" => '',
                                        'child' => []
                                ],
                                "departmentManagement" =>    [
                                        "Title" => 'Course ',   
                                        "Description" => "Course ",
                                        "icon" => '',
                                        'child' => []
                                ],

                                "collegeManagement" =>    [
                                        "Title" => 'College ',   
                                        "Description" => "College ",
                                        "icon" => '',
                                        'child' => []
                                ],

                                "sectionManagement" =>    [
                                        "Title" => 'Section',   
                                        "Description" => "Section",
                                        "icon" => '',
                                        'child' => []
                                ],

                                "schoolyearManagement" =>    [
                                        "Title" => 'School Year  ',   
                                        "Description" => "School Year  ",
                                        "icon" => '',
                                        'child' => []
                                ],

                        ]
                ],
             

               
              

                
                 "userLogs" =>    [
                        "Title" => 'Logs',   
                        "Description" => "Logs",
                        "icon" => 'bi-database',
                        'child' => []
                ],



            ]
        
        ];

    } elseif ($_SESSION["user_type"] == 2) {
        $componentPages = [
        'System Module' => [
               
                

                "residentManagement" =>    [
                        "Title" => 'Students',
                        "Description" => "Students",
                        "icon" => 'bi-people',
                        'child' => []
                ],

                "announcements" =>    [
                        "Title" => 'Announcements ',   
                        "Description" => "Announcements ",
                        "icon" => 'bi-bell',
                        'child' => []
                ],

                "eventsCalnder" =>    [
                        "Title" => 'Events Calendar ',   
                        "Description" => "Events Calendar ",
                        "icon" => 'bi-calendar-event',
                        'child' => []
                ],

        
        ]
    
        ];   
    } 
    else { 
        $componentPages = [
        'System Module' => [
                

                 "reportandcharts" =>    [
                    "Title" => 'Dashboard',
                    "Description" => "Welcome to Dashboard",
                    "icon" => 'bi-speedometer2',
                    'child' => []
                ],

                "myprofile" =>    [
                        "Title" => 'My Profile',
                        "Description" => "My Profile",
                        "icon" => 'bi-person-circle',
                        'child' => []
                ],
                
                "attendanceRecord" =>    [
                        "Title" => 'Attendance Record',
                        "Description" => "Attendance Record ",
                        "icon" => 'bi-database',
                        'child' => []
                ],
                "announcements" =>    [
                        "Title" => 'Announcements ',   
                        "Description" => "Announcements ",
                        "icon" => 'bi-bell',
                        'child' => []
                ],

                "eventsCalnder" =>    [
                        "Title" => 'Events Calendar ',   
                        "Description" => "Events Calendar ",
                        "icon" => 'bi-calendar-event',
                        'child' => []
                ],

               

        
        ]
    
        ];

    }


    
    return $componentPages;
}


function getDetailsSideBarActive() {
    $const_display_component_SEGMENT = isset(getSegment()[2]) ? getSegment()[2] : 'dashboard';

    $componentPages = sideBarDetails();

    // Access 'dashboard' details
    $dashboardDetails = isset($componentPages['System Module'][$const_display_component_SEGMENT])? $componentPages['System Module'][$const_display_component_SEGMENT] : [];

    return $dashboardDetails;


}



