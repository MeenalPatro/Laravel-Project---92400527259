<?php
    $isAdmin = $isAdmin ?? false;
    $isLocalOnly = $isLocalOnly ?? true;
    $prefix = $isAdmin ? 'admin' : 'user';
    $record = $record ?? new \App\Models\DnsRecord(['ttl' => 3600, 'type' => 'A']);
    $selectedDomainId = $selectedDomainId ?? null;
    $currentDomainId = (string) old('domain_id', $record->domain_id ?? $selectedDomainId ?? '');
    $currentType = strtoupper((string) old('type', $record->type ?? 'A'));
    $submitLabel = $submitLabel ?? 'Save DNS record';
    $cancelRoute = $currentDomainId !== ''
        ? route($prefix.'.dns-records.index', ['domain_id' => $currentDomainId])
        : route($prefix.'.dns-records.index');
?>
<form action="<?php echo e($action); ?>" method="post" class="form-card domain-form" data-dns-form>
    <?php echo csrf_field(); ?>
    <?php if($method ?? null): ?> <?php echo method_field($method); ?> <?php endif; ?>

    <div class="field">
        <label for="domain_id">Select Domain <span>*</span></label>
        <select id="domain_id" name="domain_id" required>
            <option value="">Choose a domain</option>
            <?php $__currentLoopData = $domains; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $domain): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($domain->id); ?>" <?php if($currentDomainId === (string) $domain->id): echo 'selected'; endif; ?>>
                    <?php echo e($domain->domain_name); ?><?php echo e($domain->domain_extension); ?><?php if($isAdmin && $domain->user): ?> · <?php echo e($domain->user->name); ?><?php endif; ?>
                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php if($domains->isEmpty()): ?>
            <small class="field-help">No registered domains available yet. <a class="text-link" href="<?php echo e(route($prefix.'.domains.create')); ?>">Add a domain first →</a></small>
        <?php endif; ?>
        <?php $__errorArgs = ['domain_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="field">
        <label for="type">Record Type <span>*</span></label>
        <select id="type" name="type" required data-dns-type>
            <?php $__currentLoopData = \App\Models\DnsRecord::TYPE_LABELS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($value); ?>" <?php if($currentType === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="field">
        <label for="name">Name / Host <span>*</span></label>
        <input id="name" name="name" value="<?php echo e(old('name', $record->name)); ?>" placeholder="@, www, mail, or _dmarc" maxlength="255" required>
        <small class="field-help">Use @ for the root domain, * for wildcard, or a subdomain host.</small>
        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="field">
        <label for="content">Content / Value <span>*</span></label>
        <input id="content" name="content" value="<?php echo e(old('content', $record->content)); ?>" placeholder="93.184.216.34" maxlength="2000" required data-dns-content>
        <small class="field-help" data-dns-content-help>Enter the IP address, target domain, or text value for this record.</small>
        <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="field">
        <label for="ttl">TTL (seconds) <span>*</span></label>
        <input type="number" id="ttl" name="ttl" min="60" max="86400" value="<?php echo e(old('ttl', $record->ttl ?? 3600)); ?>" required>
        <small class="field-help">Default is 3600 seconds (1 hour). Allowed range: 60 – 86400.</small>
        <?php $__errorArgs = ['ttl'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <div class="field">
        <label for="priority">
            Priority
            <span data-dns-priority-required <?php if($currentType !== 'MX'): ?> hidden <?php endif; ?>>*</span>
            <small data-dns-priority-hint><?php echo e($currentType === 'MX' ? '(required for MX)' : '(required for MX only)'); ?></small>
        </label>
        <input type="number" id="priority" name="priority" min="0" max="65535" value="<?php echo e(old('priority', $record->priority)); ?>" placeholder="10" data-dns-priority <?php if($currentType === 'MX'): ?> required <?php endif; ?>>
        <small class="field-help">Lower values indicate higher mail server priority (e.g. 10).</small>
        <?php $__errorArgs = ['priority'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><small class="field-error"><?php echo e($message); ?></small><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    </div>

    <?php if($isLocalOnly): ?>
        <div class="detail-footnote field-full" style="margin-top: 0;">
            <span>✧</span> DNS records are stored locally in the DomainBloom database and are not automatically published to public DNS.
        </div>
    <?php endif; ?>

    <div class="form-actions field-full">
        <a class="button button-quiet" href="<?php echo e($cancelRoute); ?>">Cancel</a>
        <button class="button" type="submit"><?php echo e($submitLabel); ?> <span>→</span></button>
    </div>
</form>

<script>
    (function () {
        var form = document.querySelector('[data-dns-form]');
        if (!form) return;

        var typeSelect = form.querySelector('[data-dns-type]');
        var contentInput = form.querySelector('[data-dns-content]');
        var contentHelp = form.querySelector('[data-dns-content-help]');
        var priorityInput = form.querySelector('[data-dns-priority]');
        var priorityStar = form.querySelector('[data-dns-priority-required]');
        var priorityHint = form.querySelector('[data-dns-priority-hint]');

        var hints = {
            A: { placeholder: '93.184.216.34', help: 'Enter a valid IPv4 address (e.g. 93.184.216.34).' },
            AAAA: { placeholder: '2001:db8::1', help: 'Enter a valid IPv6 address (e.g. 2001:db8::1).' },
            CNAME: { placeholder: 'target.example.com', help: 'Enter a valid target domain hostname (e.g. target.example.com).' },
            MX: { placeholder: 'mail.example.com', help: 'Enter a valid mail server hostname and set a Priority.' },
            TXT: { placeholder: 'v=spf1 include:_spf.example.com ~all', help: 'Enter verification or SPF/DKIM/DMARC text content.' },
            NS: { placeholder: 'ns1.example.com', help: 'Enter a valid nameserver hostname (e.g. ns1.example.com).' }
        };

        var syncType = function () {
            var type = (typeSelect.value || 'A').toUpperCase();
            var info = hints[type] || hints.A;
            if (contentInput) contentInput.placeholder = info.placeholder;
            if (contentHelp) contentHelp.textContent = info.help;

            var isMx = type === 'MX';
            if (priorityInput) priorityInput.required = isMx;
            if (priorityStar) priorityStar.hidden = !isMx;
            if (priorityHint) priorityHint.textContent = isMx ? '(required for MX)' : '(required for MX only)';
        };

        typeSelect?.addEventListener('change', syncType);
        syncType();
    })();
</script>
<?php /**PATH A:\laragon\www\DomainManagementSystem\resources\views/components/dns-record-form.blade.php ENDPATH**/ ?>