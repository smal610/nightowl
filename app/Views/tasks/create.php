<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="/tasks" class="text-xs font-semibold text-slate-500 hover:text-slate-900 transition">← Back to Overview Matrix</a>
        <h1 class="text-xl font-bold tracking-tight text-slate-900 mt-2">Allocate New Task Resource</h1>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-lg p-4 mb-4">
                <ul class="list-disc pl-4 space-y-1">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/tasks/store" method="post" enctype="multipart/form-data" class="space-y-5">
            
            <?= csrf_field() ?>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Task Title / Label</label>
                <input type="text" name="title" value="<?= old('title') ?>" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 transition bg-slate-50" placeholder="e.g. Core Infrastructure Deployment Framework">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Resource Target Node (Assignee Email)</label>
                <input type="email" name="assignee_email" value="<?= old('assignee_email') ?>" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 transition bg-slate-50" placeholder="corporate_user@nightowl.internal">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Descriptive Context Documentation</label>
                <textarea name="description" rows="4" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900 transition bg-slate-50" placeholder="Detail standard operating constraints and implementation guidelines..."><?= old('description') ?></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Verification Attachment (Image/PDF)</label>
                <input type="file" name="attachment" class="w-full border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-500 file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-900 file:text-white hover:file:bg-slate-800 file:cursor-pointer transition bg-slate-50">
            </div>

            <div class="pt-2 border-t border-slate-100 flex justify-end">
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold px-5 py-2 rounded-lg transition">
                    Commit Task Package
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>