<?php include 'views/layout/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-6 offset-md-3">
        <form action="index.php" method="get" class="d-flex">
            <input type="text" name="q" class="form-control me-2" placeholder="Пошук..." value="<?= htmlspecialchars($search ?? '') ?>">
            <button type="submit" class="btn btn-primary">Знайти</button>
            <?php if(!empty($search)): ?>
                <a href="index.php" class="btn btn-outline-secondary ms-2">Скинути</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="row">
    <?php if (empty($posts)): ?>
        <p class="text-center text-muted">Нічого не знайдено 😢</p>
    <?php else: ?>
        <?php foreach ($posts as $post): ?>
            <div class="col-md-4 mb-4"> <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title text-primary"><?= htmlspecialchars($post->title) ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted" style="font-size: 0.8rem;">
                            📅 <?= htmlspecialchars($post->created_at) ?>
                        </h6>
                        <div class="card-text">
                            <?= $Parsedown->text($post->content) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php if ($totalPages > 1): ?>
<nav aria-label="Page navigation" class="mt-4">
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?><?= !empty($search) ? '&q='.urlencode($search) : '' ?>">
                    <?= $i ?>
                </a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>

<?php include 'views/layout/footer.php'; ?>