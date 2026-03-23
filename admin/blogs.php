<?php
require_once '../config/db.php';
?>
<div class="card">
    <div style="display: flex; justify-content: space-between;">
        <h2>Manage Blogs</h2>
        <button class="btn" onclick="openModal()">Add New Blog</button>
    </div>
    <table id="blogs-table">
        <thead>
            <tr><th>Title</th><th>Description</th><th>Date</th><th>Actions</th></tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<!-- Modal for Add/Edit -->
<div id="blogModal" class="modal">
    <div class="modal-content">
        <h3 id="modalTitle">Add Blog</h3>
        <input type="hidden" id="blogId">
        <input type="text" id="title" placeholder="Title">
        <textarea id="description" placeholder="Description"></textarea>
        <input type="text" id="date" placeholder="Date (e.g., Mar 20, 2025)">
        <input type="text" id="image_url" placeholder="Image URL">
        <div style="margin-top: 20px;">
            <button class="btn" onclick="saveBlog()">Save</button>
            <button class="btn btn-danger" onclick="closeModal()">Cancel</button>
        </div>
    </div>
</div>

<script>
    function loadBlogs() {
        fetch('api/blog_crud.php?action=list')
            .then(res => res.json())
            .then(data => {
                let html = '';
                data.forEach(blog => {
                    html += `<tr>
                                <td>${blog.title}</td>
                                <td>${blog.description.substring(0, 60)}...</td>
                                <td>${blog.date}</td>
                                <td>
                                    <button onclick="editBlog(${blog.id})">Edit</button>
                                    <button onclick="deleteBlog(${blog.id})">Delete</button>
                                </td>
                            </tr>`;
                });
                document.querySelector('#blogs-table tbody').innerHTML = html;
            });
    }

    function openModal(id = null) {
        document.getElementById('blogModal').style.display = 'flex';
        if (id) {
            // fetch blog by id and populate
            fetch(`api/blog_crud.php?action=get&id=${id}`)
                .then(res => res.json())
                .then(blog => {
                    document.getElementById('blogId').value = blog.id;
                    document.getElementById('title').value = blog.title;
                    document.getElementById('description').value = blog.description;
                    document.getElementById('date').value = blog.date;
                    document.getElementById('image_url').value = blog.image_url;
                    document.getElementById('modalTitle').innerText = 'Edit Blog';
                });
        } else {
            document.getElementById('blogId').value = '';
            document.getElementById('title').value = '';
            document.getElementById('description').value = '';
            document.getElementById('date').value = '';
            document.getElementById('image_url').value = '';
            document.getElementById('modalTitle').innerText = 'Add Blog';
        }
    }

    function saveBlog() {
        const id = document.getElementById('blogId').value;
        const data = {
            title: document.getElementById('title').value,
            description: document.getElementById('description').value,
            date: document.getElementById('date').value,
            image_url: document.getElementById('image_url').value
        };
        const url = id ? `api/blog_crud.php?action=update&id=${id}` : 'api/blog_crud.php?action=create';
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(() => {
            closeModal();
            loadBlogs();
        });
    }

    function deleteBlog(id) {
        if (confirm('Delete this blog?')) {
            fetch(`api/blog_crud.php?action=delete&id=${id}`, { method: 'DELETE' })
                .then(() => loadBlogs());
        }
    }

    function closeModal() {
        document.getElementById('blogModal').style.display = 'none';
    }

    loadBlogs();
</script>