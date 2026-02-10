<!doctype html>
<html lang="en" class="h-full bg-gray-200">
<head>
    <meta charset="utf-8">
    <meta name="viewport"
          content="width=device-width, user scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full">
<div class="min-h-full">
    <nav class="bg-gray-800 shadow-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                <div class="flex items-center">
                    <div class="shrink-0">
                        <img class="h-8 w-8" src="data:image/png;base64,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" alt="Your Company"/>
                    </div>
                    <div class="hidden md:block">
                        <div class="ml-10 flex items-baseline space-x-4">
                            <?php if (isset($component)) { $__componentOriginalc295f12dca9d42f28a259237a5724830 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc295f12dca9d42f28a259237a5724830 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.nav-link','data' => ['href' => '/','active' => request()->is('/')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => '/','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->is('/'))]); ?>Home <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc295f12dca9d42f28a259237a5724830)): ?>
<?php $attributes = $__attributesOriginalc295f12dca9d42f28a259237a5724830; ?>
<?php unset($__attributesOriginalc295f12dca9d42f28a259237a5724830); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc295f12dca9d42f28a259237a5724830)): ?>
<?php $component = $__componentOriginalc295f12dca9d42f28a259237a5724830; ?>
<?php unset($__componentOriginalc295f12dca9d42f28a259237a5724830); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginalc295f12dca9d42f28a259237a5724830 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc295f12dca9d42f28a259237a5724830 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.nav-link','data' => ['href' => '/jobs','active' => request()->is('jobs')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => '/jobs','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->is('jobs'))]); ?>Jobs <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc295f12dca9d42f28a259237a5724830)): ?>
<?php $attributes = $__attributesOriginalc295f12dca9d42f28a259237a5724830; ?>
<?php unset($__attributesOriginalc295f12dca9d42f28a259237a5724830); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc295f12dca9d42f28a259237a5724830)): ?>
<?php $component = $__componentOriginalc295f12dca9d42f28a259237a5724830; ?>
<?php unset($__componentOriginalc295f12dca9d42f28a259237a5724830); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginalc295f12dca9d42f28a259237a5724830 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc295f12dca9d42f28a259237a5724830 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.nav-link','data' => ['href' => '/quitjobs','active' => request()->is('quitjobs')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => '/quitjobs','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->is('quitjobs'))]); ?>Quit Jobs <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc295f12dca9d42f28a259237a5724830)): ?>
<?php $attributes = $__attributesOriginalc295f12dca9d42f28a259237a5724830; ?>
<?php unset($__attributesOriginalc295f12dca9d42f28a259237a5724830); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc295f12dca9d42f28a259237a5724830)): ?>
<?php $component = $__componentOriginalc295f12dca9d42f28a259237a5724830; ?>
<?php unset($__componentOriginalc295f12dca9d42f28a259237a5724830); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginalc295f12dca9d42f28a259237a5724830 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc295f12dca9d42f28a259237a5724830 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.nav-link','data' => ['href' => '/contact','active' => request()->is('contact'),'type' => 'button']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('nav-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => '/contact','active' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(request()->is('contact')),'type' => 'button']); ?>Contact <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc295f12dca9d42f28a259237a5724830)): ?>
<?php $attributes = $__attributesOriginalc295f12dca9d42f28a259237a5724830; ?>
<?php unset($__attributesOriginalc295f12dca9d42f28a259237a5724830); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc295f12dca9d42f28a259237a5724830)): ?>
<?php $component = $__componentOriginalc295f12dca9d42f28a259237a5724830; ?>
<?php unset($__componentOriginalc295f12dca9d42f28a259237a5724830); ?>
<?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="ml-4 flex items-center md:ml-6">
                        <button type="button" class="relative rounded-full p-1 text-gray-900 hover:text-white focus:outline-2 focus:outline-offset-2 focus:outline-indigo-500">
                            <span class="absolute -inset-1.5"></span>
                            <span class="sr-only">View notifications</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                                <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>

                        <!-- Profile dropdown -->
                        <el-dropdown class="relative ml-3">
                            <button class="relative flex max-w-xs items-center rounded-full focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                                <span class="absolute -inset-1.5"></span>
                                <span class="sr-only">Open user menu</span>
                                <img src="https://images.unsplash.com/photo-1623689278873-6981e40013ec?q=80&w=880&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="" class="size-8 rounded-full outline -outline-offset-1 outline-white/10" />
                            </button>
                        </el-dropdown>
                    </div>
                </div>
                <div class="-mr-2 flex md:hidden">
                    <!-- Mobile menu button -->
                    <button type="button" command="--toggle" commandfor="mobile-menu" class="relative inline-flex items-center justify-center rounded-md p-2 text-gray-400 hover:bg-white/5 hover:text-white focus:outline-2 focus:outline-offset-2 focus:outline-indigo-500">
                        <span class="absolute -inset-0.5"></span>
                        <span class="sr-only">Open main menu</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 in-aria-expanded:hidden">
                            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 not-in-aria-expanded:hidden">
                            <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <el-disclosure id="mobile-menu" hidden class="block md:hidden">
            <div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
                <!-- Current: "bg-gray-950/50 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
                <a href="/" aria-current="page" class="block rounded-md bg-gray-950/50 px-3 py-2 text-base font-medium text-white">Home</a>
                <a href="/jobs" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">Jobs</a>
                <a href="/quitjobs" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">Quit Jobs</a>
                <a href="/contact" class="block rounded-md px-3 py-2 text-base font-medium text-gray-300 hover:bg-white/5 hover:text-white">Contact</a>
            </div>
            <div class="border-t border-white/10 pt-4 pb-3">
                <div class="flex items-center px-5">
                    <div class="shrink-0">
                        <img class="h-10 w-10 rounded-full" src="https://images.unsplash.com/photo-1623689278873-6981e40013ec?q=80&w=880&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="" />
                    </div>
                    <div class="ml-3">
                        <div class="text-base/5 font-medium text-white">Larry Robot</div>
                        <div class="text-sm font-medium text-gray-400">larry@robot.com</div>
                    </div>
                    <button type="button" class="relative ml-auto shrink-0 rounded-full p-1 text-gray-400 hover:text-white focus:outline-2 focus:outline-offset-2 focus:outline-indigo-500">
                        <span class="absolute -inset-1.5"></span>
                        <span class="sr-only">View notifications</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                            <path d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
            </div>
        </el-disclosure>
    </nav>

    <header class="relative bg-gray-200 shadow-md after:pointer-events-none after:absolute after:inset-x-0 after:inset-y-0 after:border-y after:border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold tracking-tight text-gray-800"><?php echo e($heading); ?></h1>
        </div>
    </header>

    <main>
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <?php echo e($slot); ?>

        </div>
    </main>
</div>
</body>
</html>
<?php /**PATH C:\Users\kbug0\Herd\IntroLaravel\resources\views/components/layout.blade.php ENDPATH**/ ?>