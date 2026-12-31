<?php
/**
 * One-button form, used for delete, remove and promote.
 */
function act(string $action, int $id, string $label, bool $confirm = false): void {
    echo '<form method="post"' . ($confirm ? ' data-confirm="Are you sure?"' : '') . '>' . token()
       . '<input type="hidden" name="action" value="' . $action . '"><input type="hidden" name="id" value="' . $id . '"><button>' . $label . '</button></form>';
}
