<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/Company.php';
requireLogin(); requirePermission('edit_companies');
$id=(int)($_GET['id']??0); if(!$id) redirect(BASE_URL.'/views/companies/list.php','Invalid ID','error');
$model=new Company(); $record=$model->getById($id);
if(!$record||!canEditRecord($record['owner_id'],'companies')) redirect(BASE_URL.'/views/companies/list.php','Not found or permission denied','error');
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $data=['name'=>sanitize($_POST['name']??''),'email'=>sanitize($_POST['email']??''),'phone'=>sanitize($_POST['phone']??''),'website'=>sanitize($_POST['website']??''),'industry'=>sanitize($_POST['industry']??''),'address'=>sanitize($_POST['address']??''),'city'=>sanitize($_POST['city']??''),'state'=>sanitize($_POST['state']??''),'zip'=>sanitize($_POST['zip']??''),'country'=>sanitize($_POST['country']??''),'notes'=>sanitize($_POST['notes']??''),'owner_id'=>$record['owner_id']];
    if(empty($data['name'])) $errors[]='Company name is required';
    if(!empty($data['email'])&&!validateEmail($data['email'])) $errors[]='Invalid email';
    if(empty($errors)){$model->update($id,$data); redirect(BASE_URL.'/views/companies/view.php?id='.$id,'Company updated successfully');}
    $record=array_merge($record,$data);
}
$pageTitle='Edit Company'; include __DIR__.'/../layouts/header.php';
?>
<div class="page-header"><h2>Edit Company: <?php echo htmlspecialchars($record['name']); ?></h2></div>
<?php if(!empty($errors)): ?><div class="alert alert-error"><ul style="margin:0;padding-left:20px"><?php foreach($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="card"><div class="card-body"><form method="POST">
    <div class="form-grid-2">
        <div class="form-group"><label>Company Name *</label><input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($record['name']); ?>"></div>
        <div class="form-group"><label>Industry</label><input type="text" name="industry" class="form-control" value="<?php echo htmlspecialchars($record['industry']??''); ?>"></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($record['email']??''); ?>"></div>
        <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($record['phone']??''); ?>"></div>
        <div class="form-group"><label>Website</label><input type="text" name="website" class="form-control" value="<?php echo htmlspecialchars($record['website']??''); ?>"></div>
    </div>
    <div class="form-group"><label>Address</label><input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($record['address']??''); ?>"></div>
    <div class="form-grid-3">
        <div class="form-group"><label>City</label><input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($record['city']??''); ?>"></div>
        <div class="form-group"><label>State</label><input type="text" name="state" class="form-control" value="<?php echo htmlspecialchars($record['state']??''); ?>"></div>
        <div class="form-group"><label>ZIP</label><input type="text" name="zip" class="form-control" value="<?php echo htmlspecialchars($record['zip']??''); ?>"></div>
    </div>
    <div class="form-group"><label>Country</label><input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($record['country']??''); ?>"></div>
    <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control" rows="4"><?php echo htmlspecialchars($record['notes']??''); ?></textarea></div>
    <div class="form-actions"><button type="submit" class="btn btn-primary">Update Company</button><a href="<?php echo BASE_URL; ?>/views/companies/view.php?id=<?php echo $id; ?>" class="btn btn-outline">Cancel</a></div>
</form></div></div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
