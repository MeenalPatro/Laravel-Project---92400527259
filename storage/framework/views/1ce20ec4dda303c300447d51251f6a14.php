<?php
    $isAdmin = $isAdmin ?? false;
    $record = $record ?? new \App\Models\DomainRecord();
    $submitLabel = $submitLabel ?? 'Save domain';
?>
<form action="<?php echo e($action); ?>" method="post" class="form-card domain-form">
    <?php echo csrf_field(); ?>
    <?php if($method ?? null): ?> <?php echo method_field($method); ?> <?php endif; ?>
    <?php if($isAdmin): ?>
        <div class="field field-full"><label for="user_id">Owner <span>*</span></label><select id="user_id" name="user_id" required><option value="">Choose an account</option><?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $owner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($owner->id); ?>" <?php if((string) old('user_id', $record->user_id) === (string) $owner->id): echo 'selected'; endif; ?>><?php echo e($owner->name); ?> · <?php echo e($owner->email); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><?php $__errorArgs = ['user_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <?php endif; ?>
    <div class="field"><label for="domain_name">Domain name <span>*</span></label><div class="input-affix"><input id="domain_name" name="domain_name" value="<?php echo e(old('domain_name', $record->domain_name)); ?>" placeholder="mycreativecorner" maxlength="63" required><input aria-label="Domain extension" id="domain_extension" name="domain_extension" value="<?php echo e(old('domain_extension', $record->domain_extension)); ?>" placeholder=".com" maxlength="64" required></div><?php $__errorArgs = ['domain_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php $__errorArgs = ['domain_extension'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field"><label for="registrar">Registrar <span>*</span></label><input id="registrar" name="registrar" value="<?php echo e(old('registrar', $record->registrar)); ?>" placeholder="Namecheap, Cloudflare…" maxlength="120" required><?php $__errorArgs = ['registrar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field"><label for="registration_date">Registration date <span>*</span></label><input type="date" id="registration_date" name="registration_date" value="<?php echo e(old('registration_date', $record->registration_date?->format('Y-m-d'))); ?>" required><?php $__errorArgs = ['registration_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field"><label for="expiry_date">Expiry date <span>*</span></label><input type="date" id="expiry_date" name="expiry_date" value="<?php echo e(old('expiry_date', $record->expiry_date?->format('Y-m-d'))); ?>" required><?php $__errorArgs = ['expiry_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field"><label for="status">Record status <span>*</span></label><select id="status" name="status" required><?php $__currentLoopData = ['active' => 'Active', 'pending' => 'Pending', 'inactive' => 'Inactive']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($value); ?>" <?php if(old('status', $record->status ?? 'active') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select><?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field"><label for="auto_renewal">Auto-renewal <span>*</span></label><select id="auto_renewal" name="auto_renewal" required><option value="0" <?php if((string) old('auto_renewal', $record->auto_renewal ? '1' : '0') === '0'): echo 'selected'; endif; ?>>Off</option><option value="1" <?php if((string) old('auto_renewal', $record->auto_renewal ? '1' : '0') === '1'): echo 'selected'; endif; ?>>On</option></select><?php $__errorArgs = ['auto_renewal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field"><label for="price">Annual cost <small>(optional)</small></label><div class="money-input"><span>$</span><input type="number" id="price" name="price" min="0" step="0.01" value="<?php echo e(old('price', $record->price)); ?>" placeholder="0.00"></div><?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="field field-full"><label for="notes">Notes <small>(optional)</small></label><textarea id="notes" name="notes" rows="4" maxlength="3000" placeholder="Add a little context for future you…"><?php echo e(old('notes', $record->notes)); ?></textarea><?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
    <div class="form-actions field-full"><a class="button button-quiet" href="<?php echo e($isAdmin ? route('admin.domains.index') : route('user.domains.index')); ?>">Cancel</a><button class="button" type="submit"><?php echo e($submitLabel); ?> <span>→</span></button></div>
</form>
<?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/components/domain-form.blade.php ENDPATH**/ ?>