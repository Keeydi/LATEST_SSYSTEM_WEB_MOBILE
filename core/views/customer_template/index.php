<?php  include('header.php') ?>


    <?php  include('top.php') ?>
    <!-- Navbar  Section Start -->
    

    <main >
 
        <div class="boxings custome-<?=isset($_GET["type"])?$_GET["type"]:''?>">
            <?=isset($_GET["message"])?$_GET["message"]:''?>
        </div>

        <?=$content?>

        
    </main>

 


 
    <?php include('footer.php'); ?>



    <?php
        if(isset($js)) {
            for ($i=0; $i < count($js) ; $i++) { 
                echo '<script src="'.($_ENV['URL_HOST'] ?? 'http://localhost/LATEST_SSYSTEM_WEB_MOBILE/core/').'components/'.$js[$i].'"></script>';
            }
        }
    ?>
    </body>

</html>
