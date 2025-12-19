 <div id="printableContent" class="print-section" style="background: #f9f9f9; color: #000; padding: 25px; border-radius: 10px;">

    
    <div style="display: flex; gap: 10px; margin-bottom: 12px;">
      <!-- User Info -->
        <div style="flex: 2;">
        <label><strong>Control Number:</strong></label>
        <div id="modalName"><?=$details['or_no']?></div>
        </div>
        <div style="flex: 1;">
            <label><strong>Request Type:</strong></label>
            <div id="modalAge"><?=$details['category_type']?></div>
        </div>
        <div style="flex: 1;">
            <label><strong>Payment Amount</strong></label>
            <div id="modalAge">PHP <?=number_format($details['amount_prrice'],2)?></div>
        </div>
    </div>

    
    

    <div style="display: flex; gap: 10px; margin-bottom: 12px;">
      <!-- User Info -->
        <div style="flex: 2;">
        <label><strong>Resident Name:</strong></label>
        <div id="modalName"><?=$details['full_name']?></div>
        </div>
        <div style="flex: 1;">
            <label><strong>Birthdate:</strong></label>
            <div id="modalAge"><?=$details['birthdate']?></div>
        </div>
        <div style="flex: 1;">
            <label><strong>Gender:</strong></label>
        <div id="modalGender"><?=$details['gender']?></div>
        </div>
    </div>


    

    <div style="margin-bottom: 12px;">
      <label><strong>Subject:</strong></label>
      <div id="modalSubject">N/A</div>
    </div>

    <div style="margin-bottom: 12px;">
      <label><strong>Description/Reason:</strong></label>
      <div id="modalDescription" style="white-space: pre-wrap;"><?=$details['description']?></div>
    </div>


</div>


<div id="printGenerateDocument" class="print-section" style="display:none">
<?=$content?>
</div>



