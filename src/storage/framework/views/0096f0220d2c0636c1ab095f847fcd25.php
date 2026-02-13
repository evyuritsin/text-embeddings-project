<?php $__env->startSection('title', 'Редактировать текст'); ?>

<?php $__env->startSection('content'); ?>
    <div class="card">
        <h2 class="card-title">Редактировать текст</h2>
        
        <div style="margin-bottom: 16px; padding: 12px; background: #f8fafc; border-radius: 8px;">
            <span style="font-size: 12px; color: #64748b;">ID:</span>
            <code style="margin-left: 8px;"><?php echo e($text['id']); ?></code>
        </div>
        
        <form action="<?php echo e(route('texts.update', $text['id'])); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            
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
                ><?php echo e(old('text', $text['text'])); ?></textarea>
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
                <button type="submit" class="btn btn-primary">Сохранить</button>
                <a href="<?php echo e(route('texts.index')); ?>" class="btn btn-secondary">Отмена</a>
            </div>
        </form>
    </div>

    <div class="card">
        <h2 class="card-title">Информация</h2>
        <table style="width: 100%;">
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Создано:</td>
                <td style="padding: 8px 0;"><?php echo e($text['created_at'] ? \Carbon\Carbon::parse($text['created_at'])->format('d.m.Y H:i:s') : '-'); ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Обновлено:</td>
                <td style="padding: 8px 0;"><?php echo e($text['updated_at'] ? \Carbon\Carbon::parse($text['updated_at'])->format('d.m.Y H:i:s') : '-'); ?></td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Длина текста:</td>
                <td style="padding: 8px 0;"><?php echo e(strlen($text['text'])); ?> символов</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h2 class="card-title">Что происходит при сохранении</h2>
        <ol style="padding-left: 20px; line-height: 1.8;">
            <li>Текст отправляется в Ollama для получения нового эмбеддинга</li>
            <li>Векторное представление пересчитывается</li>
            <li>Данные обновляются в Qdrant (вектор + payload)</li>
            <li>Поле <code>updated_at</code> обновляется</li>
        </ol>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/texts/edit.blade.php ENDPATH**/ ?>