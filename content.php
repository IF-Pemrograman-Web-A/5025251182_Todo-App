<?php
$page = $_GET['page'] ?? 'personal';

if ($page !== 'personal' && $page !== 'shared') {
    $page = 'personal';
}
?>

<section class="task-list">
    <h2>
        <?php echo $page === 'personal' ? 'Personal Tasks' : 'Shared Tasks'; ?>
    </h2>

    <!-- daftar tugas diisi api.js -->
    <div id="taskList" data-category="<?php echo $page; ?>"></div>

    <!-- contoh satu kartu tugas -->
    <template id="taskCard">
        <article class="task">
            <h3 class="task-title"></h3>

            <p class="task-description"></p>

            <p>
                Deadline:
                <span class="task-deadline"></span>
            </p>

            <p>
                Status:
                <span class="task-status"></span>
            </p>

            <div class="task-actions">
                <a class="edit-link">Edit</a>
                <button type="button" class="delete-button">Delete</button>
            </div>
        </article>
    </template>
</section>
