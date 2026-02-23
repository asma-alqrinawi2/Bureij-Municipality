<?php $__env->startSection('title', $service->name . ' - ' . $category->name); ?>

<?php $__env->startSection('content'); ?>
<section class="bg-white" dir="rtl">
  <div class="container-page py-8">
    <div class="flex items-center gap-2 text-sm text-slate-500">
      <a href="<?php echo e(url('/')); ?>" class="hover:underline">الرئيسية</a>
      <span>/</span>
      <a href="<?php echo e(route('services.index')); ?>" class="hover:underline">خدمات البلدية</a>
      <span>/</span>
      <a href="<?php echo e(route('services.category', $category->slug)); ?>" class="hover:underline"><?php echo e($category->name); ?></a>
      <span>/</span>
      <span class="text-slate-700"><?php echo e($service->name); ?></span>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
      <h1 class="text-2xl font-extrabold text-slate-900"><?php echo e($service->name); ?></h1>

      <a href="<?php echo e(route('services.category', $category->slug)); ?>" class="btn-accent">
        رجوع للخدمات
      </a>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($service->description)): ?>
      <p class="mt-3 text-sm leading-7 text-slate-600">
        <?php echo e($service->description); ?>

      </p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
  </div>
</section>

<section class="bg-slate-50" dir="rtl">
  <div class="container-page py-10">

    <div class="grid gap-6 lg:grid-cols-12">
      
      <aside class="lg:col-span-4">
        <div class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 shadow-soft">
          <div class="space-y-3 text-sm">
            <div class="flex items-center justify-between">
              <span class="text-slate-500">مدة التنفيذ</span>
              <span class="font-semibold text-slate-900"><?php echo e((int)($service->work_days ?? 0)); ?> يوم</span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-slate-500">رسوم الخدمة</span>
              <span class="font-semibold text-slate-900"><?php echo e($service->service_fees ?? 0); ?></span>
            </div>

            <div class="flex items-center justify-between">
              <span class="text-slate-500">الحالة</span>

              <?php
                $statusLabel = match ($service->status) {
                    'enabled'  => 'مفعل',
                    'disabled' => 'غير مفعل',
                    default    => $service->status ?? '-',
                };

                $statusColor = match ($service->status) {
                    'enabled'  => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
                    'disabled' => 'bg-red-100 text-red-700 ring-red-200',
                    default    => 'bg-slate-100 text-slate-700 ring-slate-200',
                };
              ?>

              <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 <?php echo e($statusColor); ?>">
                <?php echo e($statusLabel); ?>

              </span>
            </div>

            
            <div class="pt-3">
              <a href="https://citizens.burije.com/login"
                 target="_blank"
                 rel="noopener noreferrer"
                 class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-yellow-400 px-4 py-3 text-sm font-extrabold text-slate-900 ring-1 ring-yellow-300 transition hover:bg-yellow-500 hover:ring-yellow-400">
                اطلب الخدمة
              </a>

              <div class="mt-2 text-[12px] text-slate-500 leading-5">
                سيتم تحويلك إلى بوابة المواطنين لتقديم الطلب.
              </div>
            </div>

          </div>
        </div>
      </aside>

      
      <div class="lg:col-span-8">
        <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200 shadow-soft">
          <h2 class="text-base font-extrabold text-slate-900">تفاصيل الخدمة</h2>

          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($service->details)): ?>
            <div class="prose prose-slate mt-4 max-w-none leading-8">
              <?php echo $service->details; ?>

            </div>
          <?php else: ?>
            <div class="mt-4 text-sm text-slate-600">
              لا توجد تفاصيل إضافية لهذه الخدمة حالياً.
            </div>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($service->additional_data_form)): ?>
            <hr class="my-6" />
            <h3 class="text-base font-extrabold text-slate-900">بيانات إضافية</h3>
            <div class="prose prose-slate mt-4 max-w-none leading-8">
              <?php echo $service->additional_data_form; ?>

            </div>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

          <hr class="my-6" />
          <?php
            $items = ($service->pathSteps ?? collect())->sortBy('step_no')->values();

            $steps = $items->map(function ($s) {
              $place = $s->jobPlace?->name ?? $s->job_place_name ?? null;
              $place = $place ? trim($place) : null;

              $title = isset($s->name) && trim((string)$s->name) !== '' ? trim((string)$s->name) : null;

              return [
                'no'    => (int)($s->step_no ?? 0),
                'place' => $place,
                'title' => $title,
              ];
            })->filter(fn ($x) => ! empty($x['place']))->values();

            $arrowLine = $steps->pluck('place')->implode(' ← ');
          ?>

          <div class="flex items-center justify-between gap-3">
            <h3 class="text-base font-extrabold text-slate-900">مسار الخدمة</h3>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($steps->isNotEmpty()): ?>
              <span class="hidden sm:inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-700 ring-1 ring-slate-200">
                <?php echo e($steps->count()); ?> خطوة
              </span>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
          </div>

          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($steps->isEmpty()): ?>
            <div class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-600 ring-1 ring-slate-200">
              لا يوجد مسار لهذه الخدمة حالياً.
            </div>
          <?php else: ?>
            <div class="mt-4 rounded-2xl bg-white p-5 ring-1 ring-slate-200 shadow-soft">

              <div class="relative overflow-x-auto">
                <div class="min-w-max px-2 py-3">
                  <ol class="flex items-stretch gap-7">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                      <li class="relative flex items-start gap-3 shrink-0">
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$loop->first): ?>
                          <span class="absolute -right-7 top-6 h-1 w-7 rounded-full bg-slate-200"></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        
                        <div class="mt-1 flex h-11 w-11 items-center justify-center rounded-full bg-[var(--accent)] text-slate-900 text-sm font-extrabold shadow ring-1 ring-black/5">
                          <?php echo e($s['no'] > 0 ? $s['no'] : ($i + 1)); ?>

                        </div>

                        
                        <div class="min-w-[200px]">
                          <div class="text-sm font-extrabold text-slate-900 leading-6">
                            <?php echo e($s['place']); ?>

                          </div>

                          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($s['title'])): ?>
                            <div class="mt-1 text-xs text-slate-600 leading-5">
                              <?php echo e($s['title']); ?>

                            </div>
                          <?php else: ?>
                            <div class="mt-1 text-xs text-slate-400">
                              —
                            </div>
                          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                      </li>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                  </ol>
                </div>
              </div>

              
              <div class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-700 ring-1 ring-slate-200">
                <span class="font-semibold">المسار:</span>
                <span class="mx-2">—</span>
                <?php echo e($arrowLine); ?>

              </div>

            </div>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </div>
      </div>
    </div>

  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\municipality\resources\views/services/template.blade.php ENDPATH**/ ?>