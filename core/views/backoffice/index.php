<?php  include('header.php') ?>
<?php  include('sidebar.php') ?>
 
<?php  include('top.php') ?>


    <div class="boxings custome-<?=isset($_GET["type"])?$_GET["type"]:''?>">
        <?=isset($_GET["message"])?$_GET["message"]:''?>
    </div>

    <section class="main-content" >
        <?=$content?>
    </section>





    <div class="modal fade modalOpenCustom" id="modalOpenCustom" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="" method="POST" id="general-form"  enctype="multipart/form-data" class="modal-content text-white" style="background:#2a2a4a;">
            <div class="modal-header">
                <h5 class="modal-title" id="myModalLabel"></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                
            </div>
            
            <div class="modal-footer">

            </div>
            </form>
        </div>
    </div>



        <?php  include('footer.php') ?>

        
        <?php
            if(isset($js)) {
                for ($i=0; $i < count($js) ; $i++) { 
                    echo '<script src="'.$_ENV['URL_HOST'].'components/'.$js[$i].'"></script>';
                }
            }
        ?>
    </body>
</html>