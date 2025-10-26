<?= $this->extend('layouts/default') ?>

<?= $this->section('content') ?>
<div class="container">
    <h1>Ver Tarea</h1>
   
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Tarea #<?= $task['id'] ?></h5>
            <p class="card-text"><?= $task['description'] ?></p>
            <p class="text-muted"><small>Creada: <?= $task['created_at'] ?></small></p>
            <p class="text-muted"><small>Actualizada: <?= $task['updated_at'] ?></small></p>
        </div>
    </div>
   
    <a href="<?= site_url('tasks') ?>" class="btn btn-secondary mt-3">Volver</a>
</div>
<?= $this->endSection() ?>