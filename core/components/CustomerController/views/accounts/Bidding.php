<div class="page-content my-account__orders-list">
    <table class="orders-table">
        <thead>
        <tr>
            <th>Date</th>
            <th>Name</th>
            <th>Amount</th>
            <th>Highest Bid</th>
            <th>My Bid Amount</th>
            <th>RM</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php 
        if(count($list) > 0 ) {
            foreach ($list as $key => $value) {
                ?>
                <tr>
                    <td><?=date('Y/m/d',strtotime($value["created_at"]))?></td>
                    <td><a href="<?=$_ENV['URL_HOST'].'customer/customer/index?page=productBidding&id='.$value["bidding_id"]?>" style="text-decoration:underline;"><?=$value["item_name"]?></a></td>
                    <td><?=number_format($value["start_amount"],2)?></td>
                    <td><?=number_format($value["max_quantity"],2)?></td>
                    <td><?=number_format($value["quantity"],2)?></td>
                    <td><?=$value["remaining_time"]?></td>
                    <td><?=($value["val_status"]=="ON-GOING") ? "PENDING" : $value["val_status"];  ?></td>
                    <td>
                        <?php 
                            if($value["val_status"]=="ON-GOING") {
                                ?>
                                <button class="btn btn-primary btn-acknowledgebid" data-href="<?=$_ENV['URL_HOST'].'customer/customer/AKCNOWLEDGE?id='.$value["c_bid_id"]?>">VIEW</button>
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