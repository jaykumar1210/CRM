<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/User.php';
requireLogin(); requirePermission('manage_users');
$model=new User(); $roles=$model->getRoles(); $errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $data=['username'=>sanitize($_POST['username']??''),'email'=>sanitize($_POST['email']??''),'first_name'=>sanitize($_POST['first_name']??''),'last_name'=>sanitize($_POST['last_name']??''),'role_id'=>(int)($_POST['role_id']??3),'is_active'=>isset($_POST['is_active'])?1:0,'password'=>$_POST['password']??''];
    if(empty($data['username']))  $errors[]='Username required';
    if(empty($data['email']))     $errors[]='Email required';
    if(!validateEmail($data['email'])) $errors[]='Invalid email';
    if(empty($data['first_name'])) $errors[]='First name required';
    if(empty($data['last_name']))  $errors[]='Last name required';
    if(empty($data['password']))   $errors[]='Password required';
    if(strlen($data['password'])<8) $errors[]='Password must be at least 8 characters';
    if($model->usernameExists($data['username'])) $errors[]='Username already taken';
    if($model->emailExists($data['email'])) $errors[]='Email already in use';
    if(empty($errors)){$id=$model->create($data); redirect(BASE_URL.'/views/users/list.php','User created successfully');}
}
$pageTitle='Create User'; include __DIR__.'/../layouts/header.php';
?>
<div class="page-header"><h2>Create New User</h2></div>
<?php if(!empty($errors)): ?><div class="alert alert-error"><ul style="margin:0;padding-left:20px"><?php foreach($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="card"><div class="card-body"><form method="POST">
    <div class="form-grid-2">
        <div class="form-group"><label>First Name *</label><input type="text" name="first_name" class="form-control" required value="<?php echo htmlspecialchars($_POST['first_name']??''); ?>"></div>
        <div class="form-group"><label>Last Name *</label><input type="text" name="last_name" class="form-control" required value="<?php echo htmlspecialchars($_POST['last_name']??''); ?>"></div>
        <div class="form-group"><label>Username *</label><input type="text" name="username" class="form-control" required value="<?php echo htmlspecialchars($_POST['username']??''); ?>"></div>
        <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($_POST['email']??''); ?>"></div>
        <div class="form-group"><label>Password *</label><input type="password" name="password" class="form-control" required placeholder="Min 8 characters"></div>
        <div class="form-group"><label>Role</label>
            <select name="role_id" class="form-control"><?php foreach($roles as $r): ?><option value="<?php echo $r['id']; ?>" <?php echo (isset($_POST['role_id'])&&$_POST['role_id']==$r['id'])?'selected':''; ?>><?php echo htmlspecialchars(ucfirst($r['name'])); ?></option><?php endforeach; ?></select>
        </div>
    </div>
    <div class="form-group"><label><input type="checkbox" name="is_active" value="1" <?php echo (!isset($_POST['is_active'])||$_POST['is_active'])?'checked':''; ?>> Active Account</label></div>
    <div class="form-actions"><button type="submit" class="btn btn-primary">Create User</button><a href="<?php echo BASE_URL; ?>/views/users/list.php" class="btn btn-outline">Cancel</a></div>
</form></div></div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
