<?php
/** Form to add an employee. */
require __DIR__ . '/../../includes/admin/start.php';
head('Add employee', $u); ?>
<section class="narrow"><?php if ($depts): ?><form method="post" class="stack"><?= token() ?><input type="hidden" name="action" value="employee">
<label for="place">Department and project</label><select id="place" name="place"><?php foreach ($depts as $d) {
  echo '<option value="' . $d['id'] . ':0">' . e($d['name']) . ' (no project)</option>';
  foreach ($projects as $p) if ($p['dept_id'] == $d['id']) echo '<option value="' . $d['id'] . ':' . $p['id'] . '">' . e($d['name'] . ' / ' . $p['name']) . '</option>';
} ?></select>
<input name="name" placeholder="Full name" required><input type="email" name="email" placeholder="Gmail address" required>
<input type="password" name="password" placeholder="Password (6 or more characters)" minlength="6" required autocomplete="new-password"><button>Add employee</button></form>
<?php else: ?><p><a href="departments.php">Add a department first.</a></p><?php endif ?></section>
<?php foot();
