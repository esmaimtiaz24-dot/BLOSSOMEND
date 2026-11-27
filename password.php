<?php
require_once __DIR__ . '/../includes/functions.php'; require_admin();
$adminPage='password'; $adminTitle='Change password'; $errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $current=(string)($_POST['current_password']??'');
    $new=(string)($_POST['new_password']??'');
    $confirm=(string)($_POST['confirm_password']??'');
    $stmt=db()->prepare('SELECT password_hash FROM admins WHERE id=?'); $stmt->execute([(int)$_SESSION['admin_id']]); $row=$stmt->fetch();
    if (!$row || !password_verify($current,$row['password_hash'])) $errors[]='Your current password is incorrect.';
    if (strlen($new)<10) $errors[]='Choose a new password with at least 10 characters.';
    if ($new!==$confirm) $errors[]='The new password confirmation does not match.';
    if (!$errors) { $update=db()->prepare('UPDATE admins SET password_hash=? WHERE id=?'); $update->execute([password_hash($new,PASSWORD_DEFAULT),(int)$_SESSION['admin_id']]); flash('success','Your admin password has been changed.'); redirect('admin/password.php'); }
}
include __DIR__.'/_header.php';
?>
<section class="admin-panel password-panel"><span class="eyebrow">KEEP YOUR STUDIO SECURE</span><h3>Update admin password</h3><p class="text-muted small mb-4">Use a unique password that is difficult to guess.</p><?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div><?php endif; ?><form method="post"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><div class="mb-3"><label class="form-label">Current password</label><input class="form-control" type="password" name="current_password" required autocomplete="current-password"></div><div class="mb-3"><label class="form-label">New password</label><input class="form-control" type="password" name="new_password" required minlength="10" autocomplete="new-password"><div class="form-text">At least 10 characters.</div></div><div class="mb-4"><label class="form-label">Confirm new password</label><input class="form-control" type="password" name="confirm_password" required minlength="10" autocomplete="new-password"></div><button class="btn btn-plum" type="submit"><i class="bi bi-shield-check me-2"></i> Save new password</button></form></section>
<?php include __DIR__.'/_footer.php'; ?>
