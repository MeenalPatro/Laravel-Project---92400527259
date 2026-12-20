<?php $__env->startSection('title', 'Edit user'); ?>
<?php $__env->startSection('crumb', 'Edit account'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading"><div><span class="eyebrow">ACCOUNT SETTINGS</span><h1>Edit account</h1><p>Update <?php echo e($person->name); ?>’s name, email, and access status.</p></div></div><form method="post" action="<?php echo e(route('admin.users.update', $person)); ?>" class="form-card user-edit-form"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?><div class="field"><label for="name">Full name <span>*</span></label><input id="name" name="name" value="<?php echo e(old('name', $person->name)); ?>" required><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div><div class="field"><label for="email">Email address <span>*</span></label><input type="email" id="email" name="email" value="<?php echo e(old('email', $person->email)); ?>" required><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div><div class="field"><label for="is_active">Account access <span>*</span></label><select id="is_active" name="is_active"><option value="1" <?php if((string)old('is_active', $person->is_active ? '1' : '0')==='1'): echo 'selected'; endif; ?>>Active</option><option value="0" <?php if((string)old('is_active', $person->is_active ? '1' : '0')==='0'): echo 'selected'; endif; ?>>Inactive</option></select><?php $__errorArgs = ['is_active'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div><div class="field"><label>Role</label><input value="<?php echo e(ucfirst($person->role)); ?>" disabled><small class="field-help">Role changes are managed outside this form to prevent accidental privilege escalation.</small></div><div class="form-actions field-full"><a class="button button-quiet" href="<?php echo e(route('admin.users.show', $person)); ?>">Cancel</a><button class="button" type="submit">Save account</button></div></form><section class="danger-zone"><div><h3>Delete this account</h3><p>This also removes the account’s saved domain records.</p></div><form method="post" action="<?php echo e(route('admin.users.destroy', $person)); ?>" data-confirm="Delete <?php echo e($person->name); ?> and all their domain records? This cannot be undone."><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="button button-danger" type="submit" <?php if(auth()->user()->is($person)): echo 'disabled'; endif; ?>>Delete account</button></form></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/admin/users/edit.blade.php ENDPATH**/ ?>