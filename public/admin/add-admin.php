<?php
/** Super admin: form to add an admin. */
require __DIR__ . '/../../includes/admin/start.php';
if (!$super) go('admin/');
head('Add admin', $u); ?>
<section class="narrow"><form method="post" class="stack"><?= token() ?><input type="hidden" name="action" value="admin">
<input name="name" placeholder="Full name" required><input type="email" name="email" placeholder="Gmail address" required>
<input type="password" name="password" placeholder="Password (6 or more characters)" minlength="6" required autocomplete="new-password"><button>Add admin</button></form></section>
<?php foot();
