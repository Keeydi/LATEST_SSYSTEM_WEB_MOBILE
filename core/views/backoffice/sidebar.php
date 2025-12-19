<?php



$const_display_component_SEGMENT = isset(getSegment()[2]) ? getSegment()[2] : 'dashboard';

function sidebar($value, $parent = false , $const_display_component_SEGMENT)  {
    // $sidebar = ($parent) ?'<ul class="pcoded-item pcoded-left-item">' : '<ul class="pcoded-submenu">';
    $sidebar = '';
    $active = "";
    foreach ($value as $key => $value) {
        
        if($key == $const_display_component_SEGMENT) {
            $active = "active";

      
        } else {
            $active = "";

        }

           $sidebar .= '<li>';
        

             if(isset($value["child"]) && count($value["child"]) > 0) {
                   
                    $sidebar .= '<a   class="nav-link d-flex justify-content-between align-items-center "  
                        data-bs-toggle="collapse" 
                        href="#'.$key.'" 
                        role="button" 
                        aria-expanded="false" 
                        aria-controls="'.$key.'">';
                        $sidebar .= '<span><i class="bi '.$value["icon"].'"></i>'.$value["Title"].'</span>';
                        $sidebar .= '<i class="bi bi-chevron-down toggle-arrow"></i>';
                    $sidebar .= '</a>';
             } else {
                    $sidebar .= '<a href="/component/'.$key.'/index" class="nav-link '.$active.' ">';
                        $sidebar .= '<i class="bi '.$value["icon"].'"></i>'.$value["Title"];
                    $sidebar .= '</a>';
             }

            if(isset($value["child"]) && count($value["child"]) > 0) {

                $sidebar .= '<div class="collapse" id="'.$key.'">';
                    $sidebar .= '<ul class="nav flex-column ms-3">';
                    
                        $sidebar .= sidebar($value["child"], false ,$const_display_component_SEGMENT);

                    $sidebar .= '</ul>';
                $sidebar .= '</div>';

            } 

        $sidebar .= '</li>';
                    
      
    }
    return $sidebar;
}

$componentPages = sideBarDetails();
$sidebar = '';
foreach ($componentPages as $key => $value) {
    $sidebar .=  sidebar($value, true, $const_display_component_SEGMENT);


}

?>


<!-- Sidebar -->
<div class="sidebar">
    <a href="#" class="logo">
        <span>ISUCC</span>
    </a>
    <div class="logo-img">
        <img src="<?=$_ENV['URL_HOST']?>src/images/logos/logos.png" alt="Logo" />
        <p class="welcome-text" style="color:white;">Welcome <?=$_SESSION['account_first_name']?>!</p>
    </div>
    <hr>
    <ul class="nav flex-column mb-0">
        <?=$sidebar?>
    </ul>
    <!-- Logout button at bottom -->
    <div class="logout-container mt-auto p-3">
        <a href="<?=$_ENV['URL_HOST']?>userLogout" class="btn btn-logout w-100">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>
