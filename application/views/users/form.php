  <div class="form-group">
    <label for="name">Enter Name</label>
    <input type="name" class="form-control" name="name" value="<?= isset($userData) ? $userData->name : ''; ?>" id="name" required>
  </div>
  <input type="hidden" name="user_id" value="<?= isset($userData) ? $userData->user_id : ''; ?>">
  <div class="form-group">
    <label for="email">Email address:</label>
    <input type="email" class="form-control" name="email" value="<?= isset($userData) ? $userData->email : ''; ?>" id="email" required>
  </div>
  <?php if($mode == 'edit'){ ?>
  <div class="form-group">
    <label for="pwd">Password:</label>
    <input type="password" class="form-control" name="password" id="pwd" required>
  </div>
  <?php } ?>
  <div class="checkbox">
    <label><input type="checkbox"> Remember me</label>
  </div>
