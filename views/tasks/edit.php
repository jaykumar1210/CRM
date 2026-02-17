<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/permissions.php';
require_once __DIR__ . '/../../models/Task.php';
require_once __DIR__ . '/../../models/User.php';
requireLogin(); requirePermission('edit_tasks');
$id=(int)($_GET['id']??0); if(!$id) redirect(BASE_URL.'/views/tasks/list.php','Invalid ID','error');
$model=new Task(); $userModel=new User(); $record=$model->getById($id);
if(!$record) redirect(BASE_URL.'/views/tasks/list.php','Task not found','error');
$users=$userModel->getAll(); $errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    $data=['title'=>sanitize($_POST['title']??''),'description'=>sanitize($_POST['description']??''),'due_date'=>$_POST['due_date']??null,'priority'=>sanitize($_POST['priority']??'medium'),'status'=>sanitize($_POST['status']??'pending'),'related_type'=>sanitize($_POST['related_type']??''),'related_id'=>!empty($_POST['related_id'])?(int)$_POST['related_id']:null,'assigned_to'=>!empty($_POST['assigned_to'])?(int)$_POST['assigned_to']:$record['assigned_to']];
    if(empty($data['title'])) $errors[]='Title is required';
    if(empty($errors)){$model->update($id,$data); redirect(BASE_URL.'/views/tasks/view.php?id='.$id,'Task updated successfully');}
    $record=array_merge($record,$data);
}
$pageTitle='Edit Task'; include __DIR__.'/../layouts/header.php';
?>
<div class="page-header"><h2>Edit Task</h2></div>
<?php if(!empty($errors)): ?><div class="alert alert-error"><ul style="margin:0;padding-left:20px"><?php foreach($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<div class="card"><div class="card-body"><form method="POST">
    <div class="form-group"><label>Task Title *</label><input type="text" name="title" class="form-control" required value="<?php echo htmlspecialchars($record['title']); ?>"></div>
    <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($record['description']??''); ?></textarea></div>
    <div class="form-grid-2">
        <div class="form-group"><label>Due Date</label><input type="datetime-local" name="due_date" class="form-control" value="<?php echo $record['due_date']?date('Y-m-d\TH:i',strtotime($record['due_date'])):''; ?>"></div>
        <div class="form-group"><label>Priority</label>
            <select name="priority" class="form-control"><?php foreach(['low','medium','high','urgent'] as $p): ?><option value="<?php echo $p; ?>" <?php echo ($record['priority']==$p)?'selected':''; ?>><?php echo ucfirst($p); ?></option><?php endforeach; ?></select>
        </div>
        <div class="form-group"><label>Status</label>
            <select name="status" class="form-control"><?php foreach(['pending','in_progress','completed','cancelled'] as $s): ?><option value="<?php echo $s; ?>" <?php echo ($record['status']==$s)?'selected':''; ?>><?php echo ucwords(str_replace('_',' ',$s)); ?></option><?php endforeach; ?></select>
        </div>
        <div class="form-group"><label>Assign To</label>
            <select name="assigned_to" class="form-control"><?php foreach($users as $u): ?><option value="<?php echo $u['id']; ?>" <?php echo ($record['assigned_to']==$u['id'])?'selected':''; ?>><?php echo htmlspecialchars($u['first_name'].' '.$u['last_name']); ?></option><?php endforeach; ?></select>
        </div>
    </div>
    <div class="form-actions"><button type="submit" class="btn btn-primary">Update Task</button><a href="<?php echo BASE_URL; ?>/views/tasks/view.php?id=<?php echo $id; ?>" class="btn btn-outline">Cancel</a></div>
</form></div></div>
<?php include __DIR__.'/../layouts/footer.php'; ?>
