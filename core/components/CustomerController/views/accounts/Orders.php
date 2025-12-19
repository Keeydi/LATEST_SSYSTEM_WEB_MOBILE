<div class="page-content my-account__orders-list">
    <table class="orders-table">
        <thead>
        <tr>
            <th>Order</th>
            <th>Date</th>
            <th>Item Name</th>
            <th>Status</th>
            <th>Amount</th>
            <th>Payment URL</th>
            <th>Proof of Payment</th>
        </tr>
        </thead>
        <tbody>
        <?php 
        if(count($list) > 0 ) {
            foreach ($list as $key => $value) {
                ?>
                <tr>
                    <td><?=$value["order_no"]?></td>
                    <td><?=date('Y/m/d',strtotime($value["created_at"]))?></td>
                    <td><?=$value["item_name"]?></td>
                    <td><?=$value["val_status"]?></td>
                    <td><?=number_format($value["price"],2)?></td>
                    <td>
                    <?php 
                        if(isset($value["checkoutURL"]) && $value["val_status"] != "DECLINED" ) {
                        ?>
                            <button class="btn btn-primary" ><a href="<?=$value["checkoutURL"]?>" target="_blank" style="color:white">PAYMENT</a></button>
                        <?php
                        }
                     ?>
                    </td>

                    <td>
                    <?php 
                        if(isset($value["checkoutURL"]) && $value["val_status"] != "DECLINED") {
                        ?>
                            <button class="btn btn-primary modalPayment" data-type="generatepayment"  data-id="<?=$value["payment_id"]?>">VIEW</button>
                        <?php
                        }
                     ?>
                    </td>
                </tr>
                <?php
            }
        }
            
        ?>
        </tbody>
    </table>
</div>