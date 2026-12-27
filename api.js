const taskList = document.getElementById("taskList");
const taskForm = document.getElementById("taskForm");
const editForm = document.getElementById("editForm");

// kirim request ke api
async function sendRequest(url, method, data) {
    // put dan delete dikirim lewat post
    if (method === "PUT" || method === "DELETE") {
        url = url + "&method=" + method;
        method = "POST";
    }

    const options = { method: method };

    if (data) {
        options.headers = { "Content-Type": "application/json" };
        options.body = JSON.stringify(data);
    }

    const response = await fetch(url, options);

    // hapus berhasil, tidak ada isi
    if (response.status === 204) {
        return null;
    }

    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.message);
    }

    return result;
}

function getFormData(form) {
    return {
        title: form.elements["title"].value,
        description: form.elements["description"].value,
        deadline: form.elements["deadline"].value,
        category: form.elements["category"].value
    };
}

function goToPage(category) {
    window.location.href = "index.php?page=" + category;
}

// buat satu kartu tugas
function showTask(task) {
    const card = document.getElementById("taskCard").content.cloneNode(true);

    card.querySelector(".task-title").textContent = task.title;
    card.querySelector(".task-description").textContent = task.description || "";
    card.querySelector(".task-deadline").textContent = task.deadline || "-";
    card.querySelector(".task-status").textContent =
        Number(task.is_completed) ? "Selesai" : "Belum selesai";
    card.querySelector(".edit-link").href = "edit.php?id=" + task.id;

    card.querySelector(".delete-button").addEventListener("click", function() {
        deleteTask(task.id);
    });

    taskList.appendChild(card);
}

async function loadTasks() {
    const category = taskList.dataset.category;

    try {
        const tasks = await sendRequest("api.php?category=" + category, "GET");

        taskList.innerHTML = "";

        if (tasks.length === 0) {
            taskList.innerHTML = "<p>Empty task.</p>";
            return;
        }

        tasks.forEach(showTask);
    } catch (error) {
        taskList.textContent = "Gagal mengambil tugas: " + error.message;
    }
}

async function addTask(event) {
    event.preventDefault();

    const data = getFormData(taskForm);

    try {
        await sendRequest("api.php", "POST", data);
        goToPage(data.category);
    } catch (error) {
        alert(error.message);
    }
}

// isi form edit dengan data lama
async function loadEditForm(url) {
    try {
        const task = await sendRequest(url, "GET");

        editForm.elements["title"].value = task.title;
        editForm.elements["description"].value = task.description || "";
        editForm.elements["deadline"].value = task.deadline || "";
        editForm.elements["category"].value = task.category;
        document.getElementById("cancelLink").href = "index.php?page=" + task.category;
    } catch (error) {
        alert(error.message);
        window.location.href = "index.php";
    }
}

async function updateTask(event, url) {
    event.preventDefault();

    const data = getFormData(editForm);

    try {
        await sendRequest(url, "PUT", data);
        goToPage(data.category);
    } catch (error) {
        alert(error.message);
    }
}

async function deleteTask(id) {
    if (!confirm("Yakin ingin menghapus tugas ini?")) {
        return;
    }

    try {
        await sendRequest("api.php?id=" + id, "DELETE");
        loadTasks();
    } catch (error) {
        alert(error.message);
    }
}

// halaman utama
if (taskList) {
    loadTasks();
    taskForm.addEventListener("submit", addTask);
}

// halaman edit
if (editForm) {
    const id = new URLSearchParams(window.location.search).get("id");
    const url = "api.php?id=" + encodeURIComponent(id || "");

    loadEditForm(url);
    editForm.addEventListener("submit", function(event) {
        updateTask(event, url);
    });
}
