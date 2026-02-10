<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('heading', null, []); ?> 
        Help Me Quit My Job
     <?php $__env->endSlot(); ?>

    <h2 class="font-bold text-lg"><?php echo e($quitJob->title); ?></h2>

    <p>
        Help me quit my job as a <?php echo e($quitJob->title); ?>

    </p>

    <p>&nbsp;</p>

    <p class="mt-2 text-black">
        My Reason for Quitting: <?php echo e($quitJob->description); ?>

    </p>

    <p class="mt-2 text-black">
        Your Job: <?php echo e($quitJob->job_description); ?>

    </p>

    <p class="mt-2 text-black">
        Your Pay:
        $<?php echo e(number_format($quitJob->salary)); ?> USD
    </p>

    <p>&nbsp;</p>

    <p class="mt-2 font-bold text-black">
        Thanks in advance,
    </p>

    <p class="mt-2 font-bold text-blue-500">
        <?php echo e($quitJob->user->first_name ?? $quitJob->user->name ?? 'Anonymous'); ?>

    </p>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php /**PATH C:\Users\kbug0\Herd\IntroLaravel\resources\views/quitjob.blade.php ENDPATH**/ ?>