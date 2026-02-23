<?php $__env->startSection('title', $category->name . ' - خدمات البلدية'); ?>

<?php $__env->startSection('content'); ?>
<section class="bg-white" dir="rtl">
  <div class="container-page py-8">
    <div class="flex items-center gap-2 text-sm text-slate-500">
      <a href="<?php echo e(url('/')); ?>" class="hover:underline">الرئيسية</a>
      <span>/</span>
      <a href="<?php echo e(route('services.index')); ?>" class="hover:underline">خدمات البلدية</a>
      <span>/</span>
      <span class="text-slate-700"><?php echo e($category->name); ?></span>
    </div>

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
      <h1 class="text-2xl font-extrabold text-slate-900"><?php echo e($category->name); ?></h1>

      <a href="<?php echo e(route('services.index')); ?>" class="btn-accent">
        رجوع للتصنيفات
      </a>
    </div>

    <form method="GET" action="<?php echo e(route('services.category', $category->slug)); ?>" class="mt-5">
      <div class="flex items-center gap-2">
        <input name="q" value="<?php echo e(request('q')); ?>"
               class="w-full rounded-2xl bg-slate-100 px-4 py-3 text-sm outline-none ring-1 ring-slate-200 focus:ring-2 focus:ring-slate-300"
               placeholder="ابحث داخل خدمات هذا التصنيف..." />
        <button class="btn-accent btn-accent--yellow shrink-0" type="submit">بحث</button>
      </div>
    </form>
  </div>
</section>

<section class="bg-slate-50" dir="rtl">
  <div class="container-page py-10">

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <?php
          $serviceSlug = (string) ($service->slug ?? '');
          $hasSlug = trim($serviceSlug) !== '';
        ?>

        <article class="rounded-2xl bg-white p-5 ring-1 ring-slate-200 shadow-soft">
          <h3 class="text-base font-extrabold text-slate-900 line-clamp-2">
            <?php echo e($service->name); ?>

          </h3>

          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($service->description)): ?>
            <p class="mt-2 text-sm text-slate-600 line-clamp-3">
              <?php echo e(\Illuminate\Support\Str::limit(strip_tags((string)$service->description), 150)); ?>

            </p>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

          <div class="mt-4 flex items-center justify-between text-xs text-slate-500">
            <span>مدة التنفيذ: <?php echo e((int)($service->work_days ?? 0)); ?> يوم</span>
            <span>الرسوم: <?php echo e($service->service_fees ?? 0); ?></span>
          </div>

          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hasSlug): ?>
            <a href="<?php echo e(route('services.show', ['category' => $category->slug, 'serviceSlug' => $serviceSlug])); ?>"
               class="btn-accent mt-4 inline-flex w-full justify-center">
              تفاصيل الخدمة
            </a>
          <?php else: ?>
            <button type="button"
                    class="mt-4 inline-flex w-full justify-center rounded-xl bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-500 cursor-not-allowed">
              تفاصيل الخدمة غير متاحة
            </button>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </article>
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <div class="rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200 sm:col-span-2 lg:col-span-3">
          لا توجد خدمات داخل هذا التصنيف حالياً.
        </div>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($services instanceof \Illuminate\Contracts\Pagination\Paginator || $services instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator): ?>
      <div class="mt-8">
        <?php echo e($services->links()); ?>

      </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\municipality\resources\views/services/show.blade.php ENDPATH**/ ?>