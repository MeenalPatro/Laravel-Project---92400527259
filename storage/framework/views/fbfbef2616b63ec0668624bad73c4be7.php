<?php $__env->startSection('title', $record->type.' · '.$record->name); ?>
<?php $__env->startSection('crumb', 'DNS record details'); ?>
<?php $__env->startSection('content'); ?>
<?php ($domainLabel = $record->domain->domain_name.$record->domain->domain_extension); ?>
<div class="page-heading">
    <div>
        <span class="eyebrow">DNS RECORD</span>
        <h1><?php echo e($record->name); ?> <span class="domain-title-extension"><?php echo e($record->type); ?></span></h1>
        <p>
            Configured for <a class="text-link" href="<?php echo e(route('admin.domains.show', $record->domain)); ?>"><?php echo e($domainLabel); ?></a>
            <?php if($record->domain->user): ?>
                · Owned by <a class="text-link" href="<?php echo e(route('admin.users.show', $record->domain->user)); ?>"><?php echo e($record->domain->user->name); ?></a>
            <?php endif; ?>
        </p>
    </div>
    <div class="heading-actions">
        <a class="button button-outline" href="<?php echo e(route('admin.dns-records.index', ['domain_id' => $record->domain_id])); ?>">← Back to DNS</a>
        <a class="button" href="<?php echo e(route('admin.dns-records.edit', $record)); ?>">Edit record <span>✎</span></a>
        <form method="post" action="<?php echo e(route('admin.dns-records.destroy', $record)); ?>" data-confirm="Delete <?php echo e($record->type); ?> record '<?php echo e($record->name); ?>' for <?php echo e($domainLabel); ?>? This cannot be undone.">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="button button-danger">Delete</button>
        </form>
    </div>
</div>
<section class="detail-card">
    <div class="detail-top">
        <span class="detail-domain-icon">⇄</span>
        <div>
            <span class="eyebrow"><?php echo e($record->type); ?> RECORD</span>
            <h2><?php echo e($record->name); ?></h2>
            <span class="detail-registrar"><?php echo e($domainLabel); ?></span>
        </div>
        <span class="role-pill <?php echo e(in_array($record->type, ['A', 'AAAA'], true) ? 'role-admin' : ''); ?>"><?php echo e($record->type); ?></span>
    </div>
    <div class="detail-grid">
        <div class="detail-item">
            <span>Domain</span>
            <strong><?php echo e($domainLabel); ?></strong>
            <?php if($record->domain->user): ?>
                <small><?php echo e($record->domain->user->name); ?> · <?php echo e($record->domain->user->email); ?></small>
            <?php endif; ?>
        </div>
        <div class="detail-item">
            <span>Record Type</span>
            <strong><?php echo e($record->type); ?></strong>
        </div>
        <div class="detail-item">
            <span>Name / Host</span>
            <strong><?php echo e($record->name); ?></strong>
        </div>
        <div class="detail-item">
            <span>TTL</span>
            <strong><?php echo e($record->ttl); ?> seconds</strong>
        </div>
        <div class="detail-item">
            <span>Priority</span>
            <strong><?php echo e($record->type === 'MX' && $record->priority !== null ? $record->priority : 'Not applicable'); ?></strong>
        </div>
        <div class="detail-item">
            <span>Last updated</span>
            <strong><?php echo e($record->updated_at->format('F j, Y · g:i A')); ?></strong>
        </div>
    </div>
    <div class="detail-notes">
        <span>Content / Value</span>
        <p><?php echo e($record->content); ?></p>
    </div>
    <?php if($isLocalOnly): ?>
        <div class="detail-footnote">
            <span>✧</span> DNS records are stored locally in the DomainBloom database and are not automatically published to public DNS.
        </div>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/admin/dns_records/show.blade.php ENDPATH**/ ?>