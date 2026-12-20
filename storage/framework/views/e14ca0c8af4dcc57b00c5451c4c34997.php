<?php $__env->startSection('title', 'Create an account'); ?>
<?php $__env->startSection('content'); ?>
<section class="auth-section auth-register"><div class="auth-art"><span class="auth-art-flower">✿</span><div class="auth-orbit-stage" data-auth-3d><div class="auth-orbit"><span>✧</span><span>♡</span><span>✿</span><div class="auth-globe">•ᴗ•</div></div></div><p>Your digital world,<br><strong>ready to bloom.</strong></p><small>A little organization goes a long way.</small></div><div class="auth-card-wrap"><span class="auth-sticker auth-sticker-star" aria-hidden="true">✦</span><span class="auth-sticker auth-sticker-heart" aria-hidden="true">♡</span><form class="auth-card" method="post" action="<?php echo e(route('register.store')); ?>"><?php echo csrf_field(); ?><span class="eyebrow">Your fresh start</span><h1>Create your account</h1><p class="auth-intro">Make a cozy home for your domain details.</p><div class="field"><label for="name">Full name <span>*</span></label><input id="name" name="name" value="<?php echo e(old('name')); ?>" autocomplete="name" maxlength="120" required><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div><div class="field"><label for="email">Email address <span>*</span></label><input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="email" required><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div><div class="field"><label for="password">Password <span>*</span></label><input type="password" id="password" name="password" autocomplete="new-password" required><small class="field-help">Use at least 8 characters with letters and numbers.</small><?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div><div class="field"><label for="password_confirmation">Confirm password <span>*</span></label><input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required></div><button class="button button-wide" type="submit">Create my account <span>→</span></button><p class="auth-switch">Already have an account? <a href="<?php echo e(route('login')); ?>">Log in</a></p><div class="auth-secure">✿ Public sign-up creates a personal user account.</div></form></div></section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/auth/register.blade.php ENDPATH**/ ?>