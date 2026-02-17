<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/Deal.php';
require_once __DIR__ . '/../../models/Contact.php';
require_once __DIR__ . '/../../models/Company.php';
requireLogin(); requirePermission('edit_deals');
$id=(int)($_GET['id']??0); if(!$id) redirect(BASE_URL.'/views/deals/list.php','Invalid ID','error');
$model=new Deal(); $record=$model->getById($id);
if(!$record||!canEditRecord($record['owner_id'],'deals')) redirect(BASE_URL.'/views/deals/list.php','Not found','error');
$contactModel=new Contact(); $companyModel=new Company();
$contacts=$contactModel->getAll(); $companies=$companyModel->getAll(); $errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $data=['title'=>sanitize($_POST['title']??''),'amount'=>(float)($_POST['amount']??0),'stage'=>sanitize($_POST['stage']??'lead'),'probability'=>(int)($_POST['probability']??0),'expected_close_date'=>$_POST['expected_close_date']??null,'contact_id'=>!empty($_POST['contact_id'])?(int)$_POST['contact_id']:null,'company_id'=>!empty($_POST['company_id'])?(int)$_POST['company_id']:null,'description'=>sanitize($_POST['description']??''),'notes'=>sanitize($_POST['notes']??''),'owner_id'=>$record['owner_id']];
    if(empty($data['title'])) $errors[]='Title is required';
    if(empty($errors)){$model->update($id,$data); redirect(BASE_URL.'/views/deals/view.php?id='.$id,'Deal updated successfully');}
    $record=array_merge($record,$data);
}
$pageTitle='Edit Deal'; include __DIR__.'/../layouts/header.php';
?>
<div class="page-header"><h2>Edit Deal: <?php echo htmlspecialchars($record['title']); ?></h2></div>
<?php if(!empty($errors)): ?><div class="alert alert-error"><ul style="margin:0;padding-left:20px"><?php foreach($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="card"><div class="card-body"><form method="POST">
    <div class="form-group"><label>Deal Title *</label><input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars($record['title']); ?>"></div>
    <div class="form-grid-2">
        <div class="form-group"><label>Amount ($)</label><input type="number" step="0.01" name="amount" class="form-control" value="<?php echo htmlspecialchars($record['amount']); ?>"></div>
        <div class="form-group"><label>Stage</label>
            <select name="stage" class="form-control"><?php foreach(['lead','qualified','proposal','negotiation','won','lost'] as $s): ?><option value="<?php echo $s; ?>" <?php echo ($record['stage']==$s)?'selected':''; ?>><?php echo ucfirst($s); ?></option><?php endforeach; ?></select>
        </div>
        <div class="form-group"><label>Probability (%)</label><input type="number" min="0" max="100" name="probability" class="form-control" value="<?php echo htmlspecialchars($record['probability']); ?>"></div>
        <div class="form-group"><label>Expected Close Date</label><input type="date" name="expected_close_date" class="form-control" value="<?php echo htmlspecialchars($record['expected_close_date']??''); ?>"></div>
        <div class="form-group"><label>Contact</label>
            <select name="contact_id" class="form-control"><option value="">-- Select Contact --</option>
            <?php foreach($contacts as $c): ?><option value="<?php echo $c['id']; ?>" <?php echo ($record['contact_id']==$c['id'])?'selected':''; ?>><?php echo htmlspecialchars($c['first_name'].' '.$c['last_name']); ?></option><?php endforeach; ?></select>
        </div>
        <div class="form-group"><label>Company</label>
            <select name="company_id" class="form-control"><option value="">-- Select Company --</option>
            <?php foreach($companies as $c): ?><option value="<?php echo $c['id']; ?>" <?php echo ($record['company_id']==$c['id'])?'selected':''; ?>><?php echo htmlspecialchars($c['name']); ?></option><?php endforeach; ?></select>
        </div>
    </div>
    <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($record['description']??''); ?></textarea></div>
    <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control" rows="3"><?php echo htmlspecialchars($record['notes']??''); ?></textarea></div>
    <div class="form-actions"><button type="submit" class="btn btn-primary">Update Deal</button><a href="<?php echo BASE_URL; ?>/views/deals/view.php?id=<?php echo $id; ?>" class="btn btn-outline">Cancel</a></div>
</form></div></div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
