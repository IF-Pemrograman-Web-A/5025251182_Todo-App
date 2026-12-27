<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="edit-container">
    <h2>Update Task</h2>

    <form id="editForm">
        <label for="title">Task Name</label>
        <input type="text" id="title" name="title" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" required></textarea>

        <label for="deadline">Deadline</label>
        <input type="date" id="deadline" name="deadline">

        <label for="category">Category</label>
        <select id="category" name="category" required>
            <option value="personal">Personal</option>
            <option value="shared">Shared</option>
        </select>

        <button type="submit">Save Changes</button>
    </form>

    <p><a href="index.php" id="cancelLink">Cancel</a></p>

    </div>
    <script src="api.js"></script>
</body>
</html>