<input type="hidden" name="id" value="<?=$details["id"]?>">
    <p style="margin-bottom: 2rem; color: #ccc;">
      Create, manage, and publish barangay announcements, memos, and other important communications.
    </p>

      
      <!-- Grouped Fields -->
      <div style="display: flex; gap: 20px; margin-bottom: 1rem; flex-wrap: wrap;">
        
        <!-- Author -->
        <div style="flex: 1; min-width: 250px;color:white">
          <label for="author" style="font-weight: bold;">Posted By</label><br />
          <input type="text" name="author" id="author" required value="<?=$details["author"]?>"
            placeholder="Enter your name or position (e.g., Admin Juan)"
            style="width: 100%; padding: 10px; border-radius: 8px; border: none; color: white; background-color: #414167;" />
        </div>


        <div style="flex: 1; min-width: 250px;color:white">
          <label for="event_date" style="font-weight: bold;">Date</label><br />
          <input type="datetime-local" name="event_date" id="event_date" required value="<?=$details["event_date"]?>"
            style="width: 100%;border-radius: 8px; border: none; color: white; background-color: #414167;" />
        </div>
        

        

        <!-- Post Type -->
        <div style="flex: 1; min-width: 250px;">
          <label for="post_type" style="font-weight: bold;">Post Type</label><br />
          <select name="post_type" id="post_type"
            style="width: 100%; padding: 10px; border-radius: 8px; border: none; background-color: #414167; color: #fff;">
            <option value="Normal Post" <?=($details["post_type"]=="Normal Post"?'selected':'')?>   >Just a Post (General Update)</option>
            <option value="Announcement" <?=($details["post_type"]=="Announcement"?'selected':'')?>   >Announcement</option>
            <option value="Memorandum" <?=($details["post_type"]=="Memorandum"?'selected':'')?>   >Memorandum</option>
            <option value="Event" <?=($details["post_type"]=="Event"?'selected':'')?>   >Event</option>
          </select>
        </div>

        <!-- Post Category -->
        <div style="flex: 1; min-width: 250px;">
          <label for="post_category" style="font-weight: bold;">Where to Post?</label><br />
          <select name="post_category" id="post_category"
            style="width: 100%; padding: 10px; border-radius: 8px; border: none; background-color: #414167; color: #fff;">
            <option value="Announcements & Memorandums" <?=($details["post_category"]=="Announcements & Memorandums"?'selected':'')?>  >📌 Announcements & Memorandums</option>
            <option value="Environmental Services" <?=($details["post_category"]=="Environmental Services"?'selected':'')?>  >🌱 Environmental Services</option>
            <option value="Assistance Programs" <?=($details["post_category"]=="Assistance Programs"?'selected':'')?>  >🤝 Assistance Programs</option>
            <option value="Community Services" <?=($details["post_category"]=="Community Services"?'selected':'')?>  >🏘️ Community Services</option>
          </select>
        </div>
      </div>

      <!-- Subject -->
      <div style="margin-bottom: 1rem;">
        <label for="title" style="font-weight: bold;">Subject</label>
        <input type="text" name="title" id="title" required value="<?=$details["title"]?>"
          style="width: 100%; padding: 10px; border-radius: 8px; border: none; color: white; background-color: #414167;" />
      </div>


       <!-- Subject -->
      <div style="margin-bottom: 1rem;">
        <label for="location" style="font-weight: bold;">Location</label>
        <input type="text" name="location" id="location" required value="<?=$details["location"]?>"
          style="width: 100%; padding: 10px; border-radius: 8px; border: none; color: white; background-color: #414167;" />
      </div>

      <!-- 📄 Content -->
      <div style="margin-bottom: 1rem;">
        <label for="postContent" style="font-weight: bold; display: block; margin-bottom: 0.5rem;">Content</label>

        <!-- Toolbar -->
        <div style="margin-bottom: 10px; background-color: #32325d; padding: 8px; border-radius: 6px; display: flex; gap: 10px;">
          <button type="button" onclick="execCmd('bold')" title="Bold"
            style="padding: 5px 10px; border-radius: 5px; border: none; background-color: #6c5ce7; color: white;">B</button>
          <button type="button" onclick="execCmd('italic')" title="Italic"
            style="padding: 5px 10px; border-radius: 5px; border: none; background-color: #6c5ce7; color: white;"><i>I</i></button>
          <button type="button" onclick="execCmd('insertUnorderedList')" title="Bullet List"
            style="padding: 5px 10px; border-radius: 5px; border: none; background-color: #6c5ce7; color: white;">• List</button>
        </div>

        <!-- Rich Text Editor -->
        <div id="postContent" contenteditable="true"
          style="width: 100%; min-height: 348px; padding: 15px; border-radius: 10px; border: none; color: white; background-color: #414167; resize: vertical; overflow-y: auto;">
          <?=$details["content"]?>
        </div>

        <!-- Hidden input to carry contenteditable content -->
        <input type="hidden" name="content"   id="postContentHidden">
      </div>

      <!-- 📎 Attachment -->
      <div style="margin-bottom: 1rem;">
        <label for="attachment" style="font-weight: bold;">Attach File (optional)</label><br />
        <input type="file" name="attachment[]" id="attachment"  
          accept=".jpg,.jpeg,.png,.gif,.pdf"
          style="width: 100%; padding: 10px; border-radius: 8px; border: none; background-color: #414167; color: #fff;" />
        <small style="color: #ccc;">Accepted formats: JPG, PNG, GIF, PDF</small>
        <div style="width: 100%;">
             <img src="../../<?=$details["attachment"]?>" style="width: 70%;" alt="">
        </div>
      </div>

