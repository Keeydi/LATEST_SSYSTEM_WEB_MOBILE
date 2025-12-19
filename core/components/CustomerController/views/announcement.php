   <!-- Home Section Start -->
    <section class="home" id="home">
        <div class="social">            
            <a href="https://www.facebook.com/barangaypalao67"><i class='bx bxl-facebook'></i></a>
            <a href="https://www.facebook.com/barangay.palao.2025"><i class='bx bxl-facebook'></i></a>
            <a href="https://www.facebook.com/skbibopalao"><i class='bx bxl-facebook'></i></a>
        </div>
        <div class="home-img">
            <img src="<?=$_ENV['URL_HOST']?>src/images/logos/logos.png"alt="">
        </div>
        <div class="home-text">
            <span></span>
            <img src="<?=$_ENV['URL_HOST']?><?=$custome["announcement"]["attachment"]?>" alt="BANNER HERE" style="width: 100%; height: 30vh;">
            <h1><?=$custome["announcement"]["title"]?></h1>
            <h2>Category: <?=$custome["announcement"]["post_category"]?></h2>
            <p>Description: <?=$custome["announcement"]["content"]?></p>

            <p>Where: <?=$custome["announcement"]["location"]?></p>
            <p>When: <?=date('jS \d\a\y \o\f F Y', strtotime($custome["announcement"]["event_date"]) )?></p>

           <a href="/" class="btn" onclick="document.getElementById('services').scrollIntoView({ behavior: 'smooth' }); return false;">HOME PAGE</a>


        </div>
    </section>