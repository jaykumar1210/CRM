<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/Contact.php';
require_once __DIR__ . '/../../models/Company.php';
requireLogin(); requirePermission('edit_contacts');
$id = (int)($_GET['id']??0);
if (!$id) redirect(BASE_URL.'/views/contacts/list.php','Invalid ID','error');
$model = new Contact(); $companyModel = new Company();
$contact = $model->getById($id);
if (!$contact||!canEditRecord($contact['owner_id'],'contacts')) redirect(BASE_URL.'/views/contacts/list.php','Not found or permission denied','error');
$companies = $companyModel->getAll(); $errors = [];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data = ['first_name'=>sanitize($_POST['first_name']??''),'last_name'=>sanitize($_POST['last_name']??''),'email'=>sanitize($_POST['email']??''),'phone'=>sanitize($_POST['phone']??''),'mobile'=>sanitize($_POST['mobile']??''),'position'=>sanitize($_POST['position']??''),'company_id'=>!empty($_POST['company_id'])?(int)$_POST['company_id']:null,'address'=>sanitize($_POST['address']??''),'city'=>sanitize($_POST['city']??''),'state'=>sanitize($_POST['state']??''),'zip'=>sanitize($_POST['zip']??''),'country'=>sanitize($_POST['country']??''),'notes'=>sanitize($_POST['notes']??''),'owner_id'=>$contact['owner_id']];
    if (empty($data['first_name'])) $errors[]='First name required';
    if (empty($data['last_name']))  $errors[]='Last name required';
    if (!empty($data['email'])&&!validateEmail($data['email'])) $errors[]='Invalid email';
    if (empty($errors)) { $model->update($id,$data); redirect(BASE_URL.'/views/contacts/view.php?id='.$id,'Contact updated successfully'); }
    $contact = array_merge($contact,$data);
}
$pageTitle='Edit Contact'; include __DIR__.'/../layouts/header.php';
?>
<div class="page-header"><h2>Edit Contact: <?php echo htmlspecialchars($contact['first_name'].' '.$contact['last_name']); ?></h2></div>
<?php if (!empty($errors)): ?><div class="alert alert-error"><ul style="margin:0;padding-left:20px"><?php foreach($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="card"><div class="card-body">
<form method="POST">
    <div class="form-grid-2">
        <div class="form-group"><label>First Name *</label><input type="text" name="first_name" class="form-control" required value="<?php echo htmlspecialchars($contact['first_name']); ?>"></div>
        <div class="form-group"><label>Last Name *</label><input type="text" name="last_name" class="form-control" required value="<?php echo htmlspecialchars($contact['last_name']); ?>"></div>
        <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($contact['email']??''); ?>"></div>
        <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($contact['phone']??''); ?>"></div>
        <div class="form-group"><label>Mobile</label><input type="text" name="mobile" class="form-control" value="<?php echo htmlspecialchars($contact['mobile']??''); ?>"></div>
        <div class="form-group"><label>Position</label><input type="text" name="position" class="form-control" value="<?php echo htmlspecialchars($contact['position']??''); ?>"></div>
    </div>
    <div class="form-group"><label>Company</label>
        <select name="company_id" class="form-control"><option value="">-- Select Company --</option>
        <?php foreach($companies as $c): ?><option value="<?php echo $c['id']; ?>" <?php echo ($contact['company_id']==$c['id'])?'selected':''; ?>><?php echo htmlspecialchars($c['name']); ?></option><?php endforeach; ?>
        </select>
    </div>
    <div class="form-group"><label>Address</label><input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($contact['address']??''); ?>"></div>
    <div class="form-grid-3">
        <div class="form-group"><label>City</label><input type="text" name="city" class="form-control" value="<?php echo htmlspecialchars($contact['city']??''); ?>"></div>
        <div class="form-group"><label>State</label><input type="text" name="state" class="form-control" value="<?php echo htmlspecialchars($contact['state']??''); ?>"></div>
        <div class="form-group"><label>ZIP</label><input type="text" name="zip" class="form-control" value="<?php echo htmlspecialchars($contact['zip']??''); ?>"></div>
    </div>
    <div class="form-group"><label>Country</label><input type="text" name="country" class="form-control" value="<?php echo htmlspecialchars($contact['country']??''); ?>"></div>
    <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control" rows="4"><?php echo htmlspecialchars($contact['notes']??''); ?></textarea></div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Update Contact</button>
        <a href="<?php echo BASE_URL; ?>/views/contacts/view.php?id=<?php echo $id; ?>" class="btn btn-outline">Cancel</a>
    </div>
</form>
</div></div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
