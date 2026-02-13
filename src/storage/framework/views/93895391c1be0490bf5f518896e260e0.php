<?php $__env->startSection('title', 'Список текстов'); ?>

<?php $__env->startSection('content'); ?>
    
    <div class="card">
        <h2 class="card-title">Статус сервисов</h2>
        <div class="status-grid">
            <div class="status-item <?php echo e($health['qdrant']['healthy'] ? 'healthy' : 'unhealthy'); ?>">
                <div class="status-label">Qdrant</div>
                <div class="status-value">
                    <?php echo e($health['qdrant']['healthy'] ? 'Доступен' : 'Недоступен'); ?>

                </div>
            </div>
            <div class="status-item <?php echo e($health['qdrant']['collection_exists'] ? 'healthy' : 'unhealthy'); ?>">
                <div class="status-label">Коллекция</div>
                <div class="status-value">
                    <?php echo e($health['qdrant']['collection_exists'] ? 'Существует' : 'Не создана'); ?>

                </div>
            </div>
            <div class="status-item <?php echo e($health['ollama']['healthy'] ? 'healthy' : 'unhealthy'); ?>">
                <div class="status-label">Ollama</div>
                <div class="status-value">
                    <?php echo e($health['ollama']['healthy'] ? 'Доступен' : 'Недоступен'); ?>

                </div>
            </div>
            <div class="status-item <?php echo e($health['ollama']['model_available'] ? 'healthy' : 'unhealthy'); ?>">
                <div class="status-label">Модель</div>
                <div class="status-value">
                    <?php echo e($health['ollama']['model_available'] ? $health['ollama']['model'] : 'Не установлена'); ?>

                </div>
            </div>
        </div>
    </div>

    
    <div class="card">
        <h2 class="card-title">Список текстов (<?php echo e(count($texts)); ?>)</h2>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-error">
                <span>X</span>
                <span><?php echo e($error); ?></span>
            </div>
        <?php endif; ?>

        <?php if(count($texts) > 0): ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Текст</th>
                            <th>Обновлено</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $texts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $text): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <span class="id-badge" title="<?php echo e($text['id']); ?>">
                                        <?php echo e(substr($text['id'], 0, 8)); ?>...
                                    </span>
                                </td>
                                <td>
                                    <span class="text-preview" title="<?php echo e($text['text']); ?>">
                                        <?php echo e(Str::limit($text['text'], 70)); ?>

                                        
                                    </span>
                                </td>
                                <td>
                                    <span class="datetime">
                                        <?php echo e($text['updated_at'] ? \Carbon\Carbon::parse($text['updated_at'])->format('d.m.Y H:i') : '-'); ?>

                                    </span>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="<?php echo e(route('texts.edit', $text['id'])); ?>" class="btn btn-secondary btn-sm">
                                            Редактировать
                                        </a>
                                        <form action="<?php echo e(route('texts.destroy', $text['id'])); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Удалить этот текст?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Удалить
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>Нет текстов</h3>
                <p>Добавьте первый текст, чтобы начать работу</p>
                <br>
                <a href="<?php echo e(route('texts.create')); ?>" class="btn btn-primary">Добавить текст</a>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/resources/views/texts/index.blade.php ENDPATH**/ ?>