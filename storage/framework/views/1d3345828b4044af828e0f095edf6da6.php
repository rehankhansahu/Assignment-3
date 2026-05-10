

<?php $__env->startSection('content'); ?>
<div class="container mt-5">
    <div class="card shadow">
        <!-- PeakList Header -->
        <div class="card-header text-white" style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
            <h3 class="mb-0">🌟 PeakList</h3>
            <p class="mb-0 opacity-75">Your To-Do Tasks</p>
        </div>

        <div class="card-body">

            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-center bg-light">
                        <div class="card-body">
                            <h5>Total Tasks</h5>
                            <h3><?php echo e($total ?? 0); ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center bg-warning">
                        <div class="card-body">
                            <h5>Pending</h5>
                            <h3><?php echo e($pending ?? 0); ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center bg-primary text-white">
                        <div class="card-body">
                            <h5>In Progress</h5>
                            <h3><?php echo e($inProgress ?? 0); ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center bg-success text-white">
                        <div class="card-body">
                            <h5>Completed</h5>
                            <h3><?php echo e($completed ?? 0); ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search & Filter -->
            <div class="row mb-3">
                <div class="col-md-8">
                    <form method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" 
                               placeholder="Search tasks..." value="<?php echo e(request('search')); ?>">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </form>
                </div>
                <div class="col-md-4">
                    <form method="GET">
                        <select name="status" class="form-control" onchange="this.form.submit()">
                            <option value="">All Tasks</option>
                            <option value="Pending" <?php echo e(request('status') == 'Pending' ? 'selected' : ''); ?>>Pending</option>
                            <option value="In Progress" <?php echo e(request('status') == 'In Progress' ? 'selected' : ''); ?>>In Progress</option>
                            <option value="Completed" <?php echo e(request('status') == 'Completed' ? 'selected' : ''); ?>>Completed</option>
                        </select>
                    </form>
                </div>
            </div>

            <div class="row">
                <!-- Add New Task -->
                <div class="col-md-4 mb-4">
                    <h5>Add New Task</h5>
                    <form action="<?php echo e(route('tasks.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <input type="text" name="title" class="form-control" placeholder="Task Title" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="description" class="form-control" rows="3" placeholder="Description (optional)"></textarea>
                        </div>
                        <div class="mb-3">
                            <input type="date" name="due_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <select name="priority" class="form-control" required>
                                <option value="Low">Low</option>
                                <option value="Medium" selected>Medium</option>
                                <option value="High">High</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Add Task</button>
                    </form>
                </div>

                <!-- Tasks List -->
                <div class="col-md-8">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Due Date</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="<?php echo e($task->due_date < now()->format('Y-m-d') && $task->status != 'Completed' ? 'table-danger' : ''); ?>">
                                <td><strong><?php echo e($task->title); ?></strong></td>
                                <td><?php echo e(Str::limit($task->description, 60)); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($task->due_date)->format('d M Y')); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($task->priority == 'High' ? 'danger' : ($task->priority == 'Medium' ? 'warning' : 'info')); ?>">
                                        <?php echo e($task->priority); ?>

                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($task->status == 'Completed' ? 'success' : ($task->status == 'In Progress' ? 'primary' : 'secondary')); ?>">
                                        <?php echo e($task->status); ?>

                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo e(route('tasks.edit', $task)); ?>" class="btn btn-sm btn-warning mb-1">Edit</a>
                                    
                                    <?php if($task->status != 'Completed'): ?>
                                        <form action="<?php echo e(route('tasks.update', $task)); ?>" method="POST" style="display:inline;">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PUT'); ?>
                                            <input type="hidden" name="title" value="<?php echo e($task->title); ?>">
                                            <input type="hidden" name="description" value="<?php echo e($task->description); ?>">
                                            <input type="hidden" name="due_date" value="<?php echo e($task->due_date); ?>">
                                            <input type="hidden" name="priority" value="<?php echo e($task->priority); ?>">
                                            <input type="hidden" name="status" value="Completed">
                                            <button type="submit" class="btn btn-sm btn-success mb-1"
                                                    onclick="return confirm('Mark as Completed?')">
                                                ✓ Done
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <form action="<?php echo e(route('tasks.destroy', $task)); ?>" method="POST" style="display:inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Delete this task?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center">No tasks found. Add a new one!</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Study\Web Development\projects\todo-app\resources\views/tasks/index.blade.php ENDPATH**/ ?>