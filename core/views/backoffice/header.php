
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title><?=$_ENV['APP_NAME']?></title>
    <link rel="stylesheet" href="<?=$_ENV['URL_HOST']?>public/admin_second_template/css/style.css" />
    <link rel="stylesheet" href="<?=$_ENV['URL_HOST']?>public/admin_second_template/css/dashboard-title.css"/>
    <link rel="stylesheet" href="<?=$_ENV['URL_HOST']?>public/admin_second_template/css/sidebar-style.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- <link href="<?=$_ENV['URL_HOST']?>public/admin_second_template/css/vendors/simplebar.css" rel="stylesheet" /> -->
    <!-- <link href="<?=$_ENV['URL_HOST']?>public/admin_second_template/css/examples.css" rel="stylesheet" /> -->
    <!-- <link href="<?=$_ENV['URL_HOST']?>public/admin_second_template/vendors/coreui-chartjs/coreui-chartjs.css" rel="stylesheet" /> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">




    <link href="<?=$_ENV['URL_HOST']?>public/kartik-v-bootstrap-fileinput-0731fae/css/fileinput.css" media="all" rel="stylesheet"
        type="text/css" />
    <link href="<?=$_ENV['URL_HOST']?>public/kartik-v-bootstrap-fileinput-0731fae/themes/explorer-fa5/theme.css" media="all"
        rel="stylesheet" type="text/css" />






    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

    <link href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.18/index.global.min.js'></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js" crossorigin="anonymous">
    </script>
    <script src="<?=$_ENV['URL_HOST']?>public/kartik-v-bootstrap-fileinput-0731fae/js/plugins/buffer.min.js" type="text/javascript">
    </script>
    <script src="<?=$_ENV['URL_HOST']?>public/kartik-v-bootstrap-fileinput-0731fae/js/plugins/filetype.min.js" type="text/javascript">
    </script>
    <script src="<?=$_ENV['URL_HOST']?>public/kartik-v-bootstrap-fileinput-0731fae/js/plugins/piexif.js" type="text/javascript"></script>
    <script src="<?=$_ENV['URL_HOST']?>public/kartik-v-bootstrap-fileinput-0731fae/js/plugins/sortable.js" type="text/javascript"></script>
    <script src="<?=$_ENV['URL_HOST']?>public/kartik-v-bootstrap-fileinput-0731fae/js/fileinput.js" type="text/javascript"></script>
    <script src="<?=$_ENV['URL_HOST']?>public/kartik-v-bootstrap-fileinput-0731fae/js/locales/fr.js" type="text/javascript"></script>
    <script src="<?=$_ENV['URL_HOST']?>public/kartik-v-bootstrap-fileinput-0731fae/js/locales/es.js" type="text/javascript"></script>
    <script src="<?=$_ENV['URL_HOST']?>public/kartik-v-bootstrap-fileinput-0731fae/themes/gly/theme.js" type="text/javascript"></script>
    <script src="<?=$_ENV['URL_HOST']?>public/kartik-v-bootstrap-fileinput-0731fae/themes/fa5/theme.js" type="text/javascript"></script>
    <script src="<?=$_ENV['URL_HOST']?>public/kartik-v-bootstrap-fileinput-0731fae/themes/explorer-fa5/theme.js" type="text/javascript">
    </script>



    <style>
        body{
            background-color:rgb(24, 19, 41);   
        }

        .main-content {
            margin-top:80px;
            margin-left: 280px;
            padding: 2rem;
            flex: 1;
            
        }

         .custome-warning{
            padding: 20px;
            margin: 20px;
            background-color: #FF4B2B;
            color: white;
            width: 100%;
            animation: fadeOut 2s forwards 2s;
            position: sticky;
            z-index: 1000;
            top: 80px;
            width: auto;
        }

        .custome-success{
            padding:20px;
            margin: 20px;
            background-color: #0fb90d;
            color: white;
            width: 100%;
            animation: fadeOut 2s forwards 2s; /* Fade out after 3 seconds */
            position: sticky;
            z-index: 10000;
            top: 80px;
            width: auto;
        }
        /* Fade-out animation */
        @keyframes fadeOut {
            to {
                opacity: 0;
            }
        }


      

    </style>
</head>
<body class="URL_HOST" data-url="<?=$_ENV['URL_HOST']?>">