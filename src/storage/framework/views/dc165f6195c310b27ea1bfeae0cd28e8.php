<?php $__env->startSection('title', 'Добавить текст'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <h2 class="card-title">Добавить новый текст</h2>
        
        <form action="<?php echo e(route('texts.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            
            <div class="form-group">
                <label class="form-label" for="text">Текст</label>
                <textarea 
                    name="text" 
                    id="text" 
                    class="form-control" 
                    placeholder="Введите текст (минимум 10 символов)..."
                    required
                    minlength="10"
                    maxlength="10000"
                ><?php echo e(old('text')); ?></textarea>
                <?php $__errorArgs = ['text'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="form-error"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">Добавить</button>
                <a href="<?php echo e(route('texts.index')); ?>" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/texts/create.blade.php ENDPATH**/ ?>