<section class="section testimoni decor-host">
    <?php if (isset($component)) { $__componentOriginal9421227097db871dac59767ba633005d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9421227097db871dac59767ba633005d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.wave','data' => ['color' => 'gold','pos' => 'left:0;top:110px;width:34%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('wave'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'gold','pos' => 'left:0;top:110px;width:34%']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9421227097db871dac59767ba633005d)): ?>
<?php $attributes = $__attributesOriginal9421227097db871dac59767ba633005d; ?>
<?php unset($__attributesOriginal9421227097db871dac59767ba633005d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9421227097db871dac59767ba633005d)): ?>
<?php $component = $__componentOriginal9421227097db871dac59767ba633005d; ?>
<?php unset($__componentOriginal9421227097db871dac59767ba633005d); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginal9421227097db871dac59767ba633005d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9421227097db871dac59767ba633005d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.wave','data' => ['color' => 'blue','pos' => 'right:0;top:70px;width:34%']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('wave'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['color' => 'blue','pos' => 'right:0;top:70px;width:34%']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9421227097db871dac59767ba633005d)): ?>
<?php $attributes = $__attributesOriginal9421227097db871dac59767ba633005d; ?>
<?php unset($__attributesOriginal9421227097db871dac59767ba633005d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9421227097db871dac59767ba633005d)): ?>
<?php $component = $__componentOriginal9421227097db871dac59767ba633005d; ?>
<?php unset($__componentOriginal9421227097db871dac59767ba633005d); ?>
<?php endif; ?>

    <div class="container">
        <header class="section-head section-head--center">
            <p class="eyebrow eyebrow--light">Cerita Peserta</p>
            <h2 class="section-title section-title--stack">
                <span class="text-blue">Pengalaman belajar</span>
                <span class="text-gold">yang berarti.</span>
            </h2>
        </header>

        <div class="testi-grid">
            <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="testi-card">
                    <span class="quote-mark" aria-hidden="true">”</span>
                    <p class="testi-quote"><?php echo e($t['quote']); ?></p>
                    <footer>
                        <span class="avatar"><?php echo e($t['initial']); ?></span>
                        <div>
                            <strong><?php echo e($t['name']); ?></strong>
                            <small><?php echo e($t['program']); ?></small>
                        </div>
                    </footer>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php /**PATH C:\Users\HP\Downloads\Leo-Swimming-Backend-Perbaikan (4)\Project-Based-Learning-Leo-Swimming\resources\views/sections/testimoni.blade.php ENDPATH**/ ?>