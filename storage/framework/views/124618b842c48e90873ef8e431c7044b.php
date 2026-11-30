
<?php
    $title = $candidate->full_name;
   
    $tel = Office::international($candidate->phone);
    $wa = $candidate->whatsapp !== '' ? Office::international($candidate->whatsapp) : null;
    $age = Office::age($candidate->dob?->toDateString());
?>
<?php $__env->startSection('content'); ?>
<p class="back"><a href="<?php echo e(route('candidates.index')); ?>">All candidates</a></p>
<div class="page-head">
    <h1><?php echo e($candidate->full_name); ?></h1>
    <a class="btn btn-primary" href="<?php echo e(route('candidates.edit', $candidate)); ?>">Edit</a>
</div>
<div class="panel">
    <dl class="facts">
        <dt>Father</dt><dd><?php echo e($candidate->father_name); ?></dd>
        <dt>Phone</dt><dd><?php if($tel): ?><a href="tel:+<?php echo e($tel); ?>"><?php echo e(Office::phone($candidate->phone)); ?></a><?php else: ?> <?php echo e(Office::phone($candidate->phone)); ?> <?php endif; ?></dd>
        <dt>WhatsApp</dt><dd><?php if($wa): ?><a href="https://wa.me/<?php echo e($wa); ?>" target="_blank" rel="noopener"><?php echo e(Office::phone($candidate->whatsapp)); ?></a><?php else: ?> — <?php endif; ?></dd>
        <dt>Date of birth</dt><dd><?php echo e(Office::date($candidate->dob?->toDateString())); ?><?php echo e($age !== null ? ' ('.$age.')' : ''); ?></dd>
        <dt>Address</dt><dd><?php echo e(trim($candidate->address.', '.$candidate->district.', '.$candidate->state, ', ')); ?></dd>
        <dt>Trade</dt><dd><?php echo e($candidate->trade); ?> · <?php echo e(Office::years($candidate->experience_years)); ?></dd>
        <dt>Driving licence</dt><dd><?php echo e($candidate->licence_type !== '' ? $candidate->licence_type : '—'); ?></dd>
        <dt>Languages</dt><dd><?php echo e($candidate->languages !== '' ? $candidate->languages : '—'); ?></dd>
        <dt>Passport</dt><dd><?php echo e($candidate->passport_no !== '' ? $candidate->passport_no : '—'); ?><?php if($candidate->passport_type !== ''): ?> · <?php echo e($candidate->passport_type); ?><?php endif; ?></dd>
        <dt>Passport expiry</dt><dd class="<?php echo e(Office::dateClass($candidate->passport_expiry?->toDateString())); ?>"><?php echo e(Office::date($candidate->passport_expiry?->toDateString())); ?></dd>
        <dt>Registered</dt><dd><?php echo e(Office::when($candidate->created_at?->format('Y-m-d H:i:s'))); ?></dd>
        <?php if($candidate->notes): ?>
            <dt>Notes</dt><dd><?php echo nl2br(e($candidate->notes)); ?></dd>
        <?php endif; ?>
    </dl>
</div>
<?php if($checks !== []): ?>
    <div class="checks">
        <h2>Checks</h2>
        <ul>
            <?php $__currentLoopData = $checks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $check): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($check); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>
<div class="block">
    <h2>Placement</h2>
    <?php if($active): ?>
        <div class="panel">
            <p>
                <a href="<?php echo e(route('demands.show', $active->demand)); ?>"><?php echo e($active->demand->employer->company_name); ?></a>
                · <?php echo e($active->demand->trade); ?> · <?php echo e($active->demand->country); ?>

                · <?php echo e(Office::money($active->demand->salary_amount, $active->demand->salary_currency)); ?> / month
            </p>
            <p><span class="badge text-bg-secondary"><?php echo e(Office::stageLabel($active->stage)); ?></span></p>
            <?php echo $__env->make('partials.stage-form', ['placement' => $active], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php if($active->events->isNotEmpty()): ?>
                <div class="table-card" style="margin-top:12px">
                    <table class="table table-sm crm-table">
                        <thead><tr><th>When</th><th>Stage</th><th>Note</th><th>By</th></tr></thead>
                        <tbody>
                        <?php $__currentLoopData = $active->events->sortByDesc('id'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="nowrap"><?php echo e(Office::when($event->created_at?->format('Y-m-d H:i:s'))); ?></td>
                                <td><?php echo e(Office::stageLabel($event->stage)); ?></td>
                                <td><?php echo e($event->note); ?></td>
                                <td><?php echo e($event->user->name ?? '—'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php elseif($openDemands->isNotEmpty()): ?>
        <form method="post" action="<?php echo e(route('candidates.assign', $candidate)); ?>" class="panel form-grid">
            <?php echo csrf_field(); ?>
            <label class="wide">Open demand
                <select class="form-select" name="demand_id" required>
                    <option value="">Select a demand</option>
                    <?php $__currentLoopData = $openDemands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $demand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($demand->id); ?>"><?php echo e($demand->employer->company_name); ?> · <?php echo e($demand->trade); ?> · <?php echo e($demand->country); ?> · <?php echo e((int) $demand->seats - $demand->seatsTaken()); ?> seats left</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </label>
            <label>Note <input class="form-control" name="note" maxlength="500"></label>
            <button class="btn btn-primary" type="submit">Assign</button>
        </form>
    <?php else: ?>
        <p class="muted">No open demand has a free seat.</p>
    <?php endif; ?>
</div>
<div class="block">
    <h2 id="documents">Documents</h2>
    <div class="doc-grid">
        <?php $__currentLoopData = Office::documentTypes(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $doc = $docs[$type] ?? null; $hasFile = $doc && $doc->file_path; ?>
            <article class="doc-card">
                <h3><?php echo e($label); ?></h3>
                <?php if($type === 'passport'): ?>
                    <p class="muted">The expiry used on the dashboard is the passport expiry on the candidate form.</p>
                <?php endif; ?>
                <?php if($hasFile): ?>
                    <?php $ext = strtolower(pathinfo($doc->file_path, PATHINFO_EXTENSION)); $fileUrl = route('documents.show', $doc); ?>
                    <div class="doc-saved">
                        <?php if(in_array($ext, ['jpg', 'png'], true)): ?>
                            <a href="<?php echo e($fileUrl); ?>" target="_blank" rel="noopener"><img class="doc-thumb" src="<?php echo e($fileUrl); ?>" alt="<?php echo e($label); ?>"></a>
                        <?php endif; ?>
                        <p class="doc-filename">Saved file: <strong><?php echo e($doc->original_name ?: $label.'.'.$ext); ?></strong></p>
                        <a class="btn btn-sm btn-outline-secondary" href="<?php echo e($fileUrl); ?>" target="_blank" rel="noopener">Open file</a>
                    </div>
                <?php else: ?>
                    <p class="muted">No file saved yet. Choose a PDF, JPG, or PNG, then press Save.</p>
                <?php endif; ?>
                <form method="post" action="<?php echo e(route('candidates.document', $candidate)); ?>" enctype="multipart/form-data" class="form-grid">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="doc_type" value="<?php echo e($type); ?>">
                    <label>Status
                        <select class="form-select" name="status">
                            <?php $__currentLoopData = Office::documentStatuses(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $statusLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($value); ?>" <?php if(($doc->status ?? 'missing') === $value): echo 'selected'; endif; ?>><?php echo e($statusLabel); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </label>
                    <label>Expiry <input class="form-control" type="date" name="expiry_date" value="<?php echo e($doc?->expiry_date?->toDateString()); ?>"></label>
                    <label><?php echo e($hasFile ? 'Replace file' : 'Upload file'); ?>

                        <input class="form-control" type="file" name="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" <?php if (! ($hasFile)): ?> required <?php endif; ?>>
                    </label>
                    <label>Note <input class="form-control" name="doc_notes" maxlength="255" value="<?php echo e($doc->notes ?? ''); ?>"></label>
                    <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Save <?php echo e($label); ?></button> <span class="muted">PDF, JPG, or PNG. 5 MB.</span></div>
                </form>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<div class="block">
    <h2>Follow-ups</h2>
    <form method="post" action="<?php echo e(route('candidates.followup', $candidate)); ?>" class="panel form-grid">
        <?php echo csrf_field(); ?>
        <label class="wide">Title <input class="form-control" name="title" required maxlength="180" placeholder="Call about the GAMCA medical"></label>
        <label>Due <input class="form-control" type="date" name="due_at" required value="<?php echo e(today()->toDateString()); ?>"></label>
        <label>Demand
            <select class="form-select" name="demand_id">
                <option value="">No demand</option>
                <?php $__currentLoopData = $demands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $demand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($demand->id); ?>"><?php echo e($demand->employer->company_name); ?> · <?php echo e($demand->trade); ?> · <?php echo e($demand->country); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <label class="wide">Notes <input class="form-control" name="followup_notes" maxlength="500"></label>
        <div class="wide"><button class="btn btn-primary btn-sm" type="submit">Add follow-up</button></div>
    </form>
    <?php $__currentLoopData = $followups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <p><?php echo e(Office::date($item->due_at?->toDateString())); ?> · <?php echo e($item->title); ?> <?php if($item->done_at): ?><span class="muted">done</span><?php else: ?>
            <form method="post" action="<?php echo e(route('followups.done', $item)); ?>" style="display:inline"><?php echo csrf_field(); ?><button class="btn btn-outline-secondary btn-sm" type="submit">Done</button></form>
        <?php endif; ?></p>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.office', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ajitgarh-laravel\resources\views/candidates/show.blade.php ENDPATH**/ ?>