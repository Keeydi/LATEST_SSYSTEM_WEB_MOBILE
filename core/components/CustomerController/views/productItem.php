<main>
    <div class="mb-md-1 pb-md-3"></div>
    <section class="product-single container">
      <div class="row">
        <div class="col-lg-7">
          <div class="product-single__media" data-media-type="vertical-thumbnail">
            <div class="product-single__image">
              <div class="swiper-container">
                <div class="swiper-wrapper">
                  
                  <?php 
                    $img = explode('|',$custome["img_700x700_product_details"]);

                    for ($i=0; $i < 4; $i++) { 
                      if(isset($img[$i])) {

                      ?>
                      <div class="swiper-slide product-single__image-item">
                        <img loading="lazy" class="h-auto" src="<?=$_ENV['URL_HOST'].(isset($img[$i]) ? $img[$i] : '')?>" width="674" height="674" alt="">
                      </div>
                      <?php
                      }

                    }
                  ?>
           
                </div>
                <div class="swiper-button-prev"><svg width="7" height="11" viewBox="0 0 7 11" xmlns="http://www.w3.org/2000/svg"><use href="#icon_prev_sm" /></svg></div>
                <div class="swiper-button-next"><svg width="7" height="11" viewBox="0 0 7 11" xmlns="http://www.w3.org/2000/svg"><use href="#icon_next_sm" /></svg></div>
              </div>
            </div>
            <div class="product-single__thumbnail">
              <div class="swiper-container">
                <div class="swiper-wrapper">
                  <?php 

                  for ($i=0; $i < 4; $i++) { 
                    if(isset($img[$i])) {

                    ?>
                    <div class="swiper-slide product-single__image-item"><img loading="lazy" class="h-auto" src="<?=$_ENV['URL_HOST'].$img[$i]?>" width="104" height="104" alt=""></div>
                    <?php
                    }

                  }
                  ?>
                
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="d-flex justify-content-between mb-4 pb-md-2">
          
          </div>
          <h1 class="product-single__name"><?=$custome["item_name"]?></h1>
         
          <div class="product-single__price">
            <span class="current-price">Unit Price: &#8369;<?=number_format($custome["price"],2)?></span><br>
          </div>
          
          <div class="product-single__short-desc">
            <p><?=$custome["item_description"]?></p>
          </div>
          <form action="afterSubmit" method="post">
            <input type="hidden" name="method" value="processProductItem">
            <input type="hidden" name="item_id" value="<?=$custome["item_id"]?>">
            <input type="hidden" name="user_id" value="<?=isset($_SESSION["user_id"])?$_SESSION["user_id"]:''?>">
            <input type="hidden" name="order_no" value="<?=rand(1, 999999);?>">
            <input type="hidden" name="type_order" value="SELL" >
          
            <div class="product-single__addtocart">
              <button type="submit" class="btn btn-success btn-addtocart " name="name_submit" value="I" >INQUIRE NOW!</button>
              <button type="submit" class="btn btn-primary btn-addtocart "name="name_submit"  value="A">ADD TO CART</button>
            </div>
        
          <div class="product-single__meta-info">
            <div class="meta-item">
              <label>Brand:</label>
              <span><?=$custome["brand_name"]?></span>
            </div>
        
          </div>


            <table class="table table-hover">
                <thead>
                    <tr>
                        <th></th>
                        <th>No. of Months</th>
                        <th>Interest %</th>
                        <th>Per Month</th>
                        <th>Monthly/Interest</th>
                        <th>Total</th>
                        <th>DP</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    if(isset($list) && count($list) > 0){
                        foreach ($list as $key => $value) {
                            ?>
                            <tr>
                                <td><input type="checkbox" value="<?=$value["id"]?>" name="item_finance" class="financing_check"  ></td>
                                <td><?=$value["months"]?></td>
                                <td><?=$value["interest"].'%'?></td>
                                <td><?=number_format($value["amount"],2)?></td>
                                <td><?=number_format($value["total_with_interest"],2)?></td>
                                <td><?=number_format($value["total_amount"],2)?></td>
                                <td><?=number_format($value["dp_amount"],2)?></td>
                            </tr>
                            <?php
                        }
                    } 
                ?>
                
                </tbody>
            </table>
            </form>
            
           </div>   

        </div>

      </div>
      <div class="mb-md-5 pb-md-3"></div>
   
      <div class="mb-md-5 pb-md-3"></div>

      <div class="mb-md-5 pb-md-3"></div>

    </section>
   
  </main>