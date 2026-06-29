<style>
.admin-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
.admin-table th, .admin-table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; font-family: "Montserrat", sans-serif; }
.admin-table th { background-color: #050c33; color: white; font-weight: 600; }
.admin-table tr:hover { background-color: #f5f5f5; }
.admin-header { padding: 20px; background: linear-gradient(to left, #32CD32, #0d153d); color: white; font-family: "Montserrat", sans-serif; }
.admin-header h1 { margin: 0; font-size: 32px; }
.admin-header p { margin: 10px 0 0; opacity: 0.9; }
.admin-container { padding: 40px; max-width: 1200px; margin: 0 auto; }
.delete-btn { background: #F14D34; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; font-family: "Montserrat", sans-serif; }
.delete-btn:hover { background: #d43d2a; }
.empty-msg { text-align: center; padding: 40px; color: #666; font-family: "Montserrat", sans-serif; }
</style>

<div class="admin-header">
    <h1>Админ-панель</h1>
    <p>Заявки с формы обратной связи | Пользователь: <?= isset($c['#user']['login']) ? sanitize($c['#user']['login']) : 'admin' ?></p>
</div>

<div class="admin-container">
    <?php if (!empty($c['#contacts'])): ?>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Телефон</th>
                <th>Email</th>
                <th>Сообщение</th>
                <th>IP</th>
                <th>Дата</th>
                <th>Действие</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($c['#contacts'] as $contact): ?>
            <tr>
                <td><?= sanitize($contact['id']) ?></td>
                <td><?= sanitize($contact['name']) ?></td>
                <td><?= sanitize($contact['phone']) ?></td>
                <td><?= sanitize($contact['email']) ?></td>
                <td><?= sanitize(substr($contact['comment'], 0, 100)) ?><?= strlen($contact['comment']) > 100 ? '...' : '' ?></td>
                <td><?= sanitize($contact['ip']) ?></td>
                <td><?= sanitize($contact['created_at']) ?></td>
                <td>
                    <form action="admin/<?= $contact['id'] ?>" method="POST" style="display:inline;" onsubmit="return confirm('Удалить эту заявку?');">
                        <input type="hidden" name="_token" value="<?= csrf_token() ?>">
                        <button type="submit" class="delete-btn">Удалить</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="empty-msg">
        <h2>Заявок пока нет</h2>
        <p>Здесь будут отображаться заявки, отправленные через форму обратной связи на сайте.</p>
    </div>
    <?php endif; ?>
</div>