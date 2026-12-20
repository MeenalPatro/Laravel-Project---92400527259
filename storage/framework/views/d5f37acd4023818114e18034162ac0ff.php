<?php $__env->startSection('title', 'DNS Management'); ?>
<?php $__env->startSection('crumb', 'DNS Management'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <div>
        <span class="eyebrow">DNS RECORDS</span>
        <h1>DNS Management <span class="heading-flower">✿</span></h1>
        <p>Manage A, AAAA, CNAME, MX, TXT, and NS records across all registered domains.</p>
    </div>
    <a class="button" href="<?php echo e(route('admin.dns-records.create', request('domain_id') ? ['domain_id' => request('domain_id')] : [])); ?>">＋ Add DNS record</a>
</div>
<section class="panel-card list-card">
    <form class="filter-bar admin-filter-bar" method="get">
        <div class="search-field">
            <span>⌕</span>
            <input name="q" value="<?php echo e(request('q')); ?>" placeholder="Search host, value, domain, or owner…" aria-label="Search DNS records">
        </div>
        <select name="domain_id" aria-label="Select domain">
            <option value="">All domains</option>
            <?php $__currentLoopData = $domains; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $domain): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($domain->id); ?>" <?php if((string) request('domain_id') === (string) $domain->id): echo 'selected'; endif; ?>>
                    <?php echo e($domain->domain_name); ?><?php echo e($domain->domain_extension); ?> · <?php echo e($domain->user->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <select name="type" aria-label="Filter by record type">
            <option value="">All types</option>
            <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $typeOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($typeOption); ?>" <?php if($selectedType === $typeOption): echo 'selected'; endif; ?>><?php echo e($typeOption); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <button class="button button-filter" type="submit">Apply</button>
    </form>

    <div class="list-summary">
        <span>
            <?php echo e($records->total()); ?> <?php echo e(\Illuminate\Support\Str::plural('DNS record', $records->total())); ?>

            <?php if($selectedDomain): ?>
                for <strong><?php echo e($selectedDomain->domain_name); ?><?php echo e($selectedDomain->domain_extension); ?></strong>
            <?php endif; ?>
        </span>
        <?php if($hasFilters): ?>
            <a href="<?php echo e(route('admin.dns-records.index')); ?>">Clear filters</a>
        <?php endif; ?>
    </div>

    <?php if (isset($component)) { $__componentOriginalad2d5d4f76e1c8b5c456e64b2bb237ab = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalad2d5d4f76e1c8b5c456e64b2bb237ab = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dns-record-table','data' => ['records' => $records,'hasFilters' => $hasFilters,'selectedDomainId' => request('domain_id'),'admin' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dns-record-table'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['records' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($records),'has-filters' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($hasFilters),'selected-domain-id' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request('domain_id')),'admin' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalad2d5d4f76e1c8b5c456e64b2bb237ab)): ?>
<?php $attributes = $__attributesOriginalad2d5d4f76e1c8b5c456e64b2bb237ab; ?>
<?php unset($__attributesOriginalad2d5d4f76e1c8b5c456e64b2bb237ab); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalad2d5d4f76e1c8b5c456e64b2bb237ab)): ?>
<?php $component = $__componentOriginalad2d5d4f76e1c8b5c456e64b2bb237ab; ?>
<?php unset($__componentOriginalad2d5d4f76e1c8b5c456e64b2bb237ab); ?>
<?php endif; ?>

    <?php if($records->hasPages()): ?>
        <div class="pagination-wrap"><?php echo e($records->links()); ?></div>
    <?php endif; ?>

    <?php if($isLocalOnly): ?>
        <div class="detail-footnote">
            <span>✧</span> DNS records are stored locally in the DomainBloom database and are not automatically published to public DNS.
        </div>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.panel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/admin/dns_records/index.blade.php ENDPATH**/ ?>