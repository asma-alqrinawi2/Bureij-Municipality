<section class="bg-slate-50" dir="rtl">
  <div class="container-page py-10">

    <div class="text-center">
      <h2 class="text-2xl font-extrabold text-slate-900">خدمات البلدية</h2>
      <div class="mx-auto mt-3 h-1 w-20 rounded-full bg-amber-400"></div>
    </div>

    <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
        <?php
          $name = $cat->name ?? '';

          $emoji = match(true) {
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

          $desc = trim((string)($cat->description ?? ''));
        ?>

        <a href="<?php echo e(route('services.category', $cat->slug)); ?>"
           class="group block relative rounded-3xl bg-white px-6 pt-10 pb-7 text-center
                  shadow-soft ring-1 ring-slate-200 transition
                  hover:-translate-y-1 hover:shadow-md hover:ring-amber-300
                  focus:outline-none focus:ring-2 focus:ring-blue-300">

          
          <div class="absolute left-1/2 -top-6 -translate-x-1/2">
            <div class="h-12 w-12 rounded-full bg-blue-600 text-white flex items-center justify-center shadow-md">
              <span class="text-xl leading-none"><?php echo e($emoji); ?></span>
            </div>
          </div>

          <h3 class="text-lg font-extrabold text-slate-900">
            <?php echo e($cat->name); ?>

          </h3>

          <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($desc !== ''): ?>
            <p class="mt-2 text-sm leading-7 text-slate-600">
              <?php echo e($desc); ?>

            </p>
          <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </a>

      <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <div class="rounded-2xl bg-white p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200 sm:col-span-2 lg:col-span-3">
          لا توجد تصنيفات خدمات حالياً.
        </div>
      <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

  </div>
</section>
<?php /**PATH C:\dev\municipality\resources\views/partials/home-services-categories.blade.php ENDPATH**/ ?>