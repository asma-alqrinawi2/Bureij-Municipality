<?php $__env->startSection('title', 'خدمات البلدية'); ?>

<?php $__env->startSection('content'); ?>

<section class="bg-white" dir="rtl">
  <div class="container-page py-8">
    <div class="flex items-center gap-2 text-sm text-slate-500">
      <a href="<?php echo e(url('/')); ?>" class="hover:underline">الرئيسية</a>
      <span>/</span>
      <span class="text-slate-700">خدمات البلدية</span>
    </div>

  </div>
</section>


<section class="bg-slate-50" dir="rtl">
  <div class="container-page py-10">

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>

        <?php
    $name = $cat->name;

    $icon = match(true) {
        str_contains($name, 'قانون') => '⚖️',
        str_contains($name, 'شكاوى') => '📨',
        str_contains($name, 'هندسة') => '🏗️',
        str_contains($name, 'تنظيم') => '📐',
        str_contains($name, 'حرف') => '🧰',
        str_contains($name, 'مهن') => '🛠️',
        str_contains($name, 'فنية') => '⚙️',
        str_contains($name, 'صحة') || str_contains($name, 'بيئة') => '🌱',

        default => '🏛️',
    };

    $count = (int)($cat->templates_count ?? 0);
?>



        <article class="group relative overflow-hidden rounded-3xl bg-white ring-1 ring-slate-200 shadow-md transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:ring-amber-300">


          <div class="absolute inset-x-0 top-0 h-1 bg-amber-400"></div>

          <div class="p-6">
            <div class="flex items-start gap-4">

              
              <div class="h-14 w-14 shrink-0 rounded-2xl bg-amber-50 ring-1 ring-amber-200 flex items-center justify-center text-2xl transition-all duration-300 group-hover:bg-amber-100 group-hover:ring-amber-300">
                <?php echo e($icon); ?>

              </div>

              <div class="min-w-0 flex-1">
                <h3 class="text-lg font-extrabold text-slate-900">
                  <?php echo e($cat->name); ?>

                </h3>


                <div class="mt-5 flex items-center justify-between gap-3">

                  <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600 ring-1 ring-slate-200 whitespace-nowrap">
                    <span class="h-2 w-2 rounded-full bg-amber-400"></span>
                    <?php echo e($count); ?> خدمة
                  </span>

                  <a
                    href="<?php echo e(route('services.category', $cat->slug)); ?>"
                    class="inline-flex items-center gap-2 rounded-2xl bg-blue-600 px-4 py-2 text-sm font-bold text-white transition-all duration-300 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300 whitespace-nowrap"
                  >
                    عرض الخدمات
                    <span class="transition-transform duration-300 group-hover:-translate-x-1">←</span>
                  </a>

                </div>
              </div>

            </div>
          </div>
        </article>

      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <div class="rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200 sm:col-span-2 lg:col-span-3">
          لا توجد تصنيفات خدمات حالياً.
        </div>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>

  </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\dev\municipality\resources\views/services/index.blade.php ENDPATH**/ ?>