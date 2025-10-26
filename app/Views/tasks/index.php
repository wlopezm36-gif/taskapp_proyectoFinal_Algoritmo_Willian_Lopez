<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<div class="container">
    <h1>Mis Tareas</h1>
   
    <a href="<?= site_url('tasks/new') ?>" class="btn btn-primary">Nueva Tarea</a>
   
    <div class="mt-4">
        <?php foreach ($tasks as $task): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tarea #<?= $task['id'] ?></h5>
                    <p class="card-text"><?= $task['description'] ?></p>
                    <small class="text-muted">Creada: <?= $task['created_at'] ?></small>
                    <a href="<?= site_url('tasks/' . $task['id']) ?>" class="btn btn-sm btn-info">Ver</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>
	
