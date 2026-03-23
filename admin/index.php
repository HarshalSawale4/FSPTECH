<?php
// Optional: add simple authentication (you can extend later)
session_start();
if (!isset($_SESSION['admin_logged'])) {
    // For demo, we'll allow access without login; but you can add basic auth or a login form
    // You can also use .htaccess for basic protection
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>FSPTech Admin Dashboard | PHP + MySQL</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        /* Copy all CSS from your provided example exactly */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: "Inter", sans-serif; background: #f0f4fc; color: #1e2a44; overflow-x: hidden; }
        .admin-wrapper { display: flex; min-height: 100vh; }
        .sidebar { width: 280px; background: #0f1e2f; backdrop-filter: blur(4px); color: #e0edff; transition: all 0.3s; position: fixed; height: 100vh; overflow-y: auto; z-index: 20; box-shadow: 4px 0 20px rgba(0,0,0,0.08); }
        .sidebar-header { padding: 28px 24px; border-bottom: 1px solid #253f60; }
        .sidebar-header h2 { font-size: 1.8rem; font-weight: 700; background: linear-gradient(135deg, #ffffff, #9bc0ff); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .sidebar-header p { font-size: 0.75rem; opacity: 0.7; margin-top: 6px; }
        .sidebar-nav { padding: 24px 0; }
        .nav-item { display: flex; align-items: center; gap: 14px; padding: 14px 24px; margin: 6px 12px; border-radius: 16px; cursor: pointer; transition: 0.2s; color: #cbdff5; font-weight: 500; }
        .nav-item i { width: 26px; font-size: 1.2rem; }
        .nav-item.active { background: #2b6ef0; color: white; box-shadow: 0 8px 18px -6px #1f4fbf; }
        .nav-item:hover:not(.active) { background: #1e3857; color: white; }
        .main-content { flex: 1; margin-left: 280px; padding: 28px 32px; transition: all 0.3s; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; flex-wrap: wrap; gap: 16px; }
        .page-title { font-size: 1.9rem; font-weight: 700; color: #102b44; }
        .admin-badge { background: white; padding: 8px 24px; border-radius: 60px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); border: 1px solid #dce5f2; font-weight: 500; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 24px; margin-bottom: 40px; }
        .stat-card { background: white; border-radius: 28px; padding: 20px 24px; box-shadow: 0 8px 20px rgba(0,0,0,0.02); border: 1px solid #eef2fa; }
        .stat-card h4 { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: #5a7192; }
        .stat-number { font-size: 2.6rem; font-weight: 800; color: #0f2c48; margin: 8px 0; }
        .management-panel { background: white; border-radius: 32px; padding: 28px; box-shadow: 0 12px 30px rgba(0,0,0,0.04); border: 1px solid #eef2fc; }
        .panel-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 28px; }
        .btn-primary-sm { background: #0a1b30; color: white; border: none; padding: 10px 20px; border-radius: 40px; font-weight: 600; cursor: pointer; transition: 0.2s; display: flex; align-items: center; gap: 8px; }
        .btn-primary-sm:hover { background: #2b6ef0; transform: translateY(-2px); }
        .btn-outline-sm { background: transparent; border: 1px solid #c7d6f0; padding: 8px 16px; border-radius: 40px; cursor: pointer; }
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th, .data-table td { text-align: left; padding: 14px 8px; border-bottom: 1px solid #ecf1f8; }
        .data-table th { font-weight: 600; color: #3f5780; }
        .action-icons i { margin: 0 8px; cursor: pointer; color: #61799e; transition: 0.2s; }
        .action-icons i:hover { color: #2b6ef0; }
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); backdrop-filter: blur(5px); display: flex; align-items: center; justify-content: center; z-index: 1000; visibility: hidden; opacity: 0; transition: 0.2s; }
        .modal-overlay.active { visibility: visible; opacity: 1; }
        .modal-container { background: white; width: 90%; max-width: 550px; border-radius: 40px; padding: 28px 32px; box-shadow: 0 40px 50px rgba(0,0,0,0.2); }
        .modal-container input, .modal-container textarea, .modal-container select { width: 100%; padding: 14px 18px; border: 1px solid #cfdef5; border-radius: 28px; margin: 10px 0; font-family: inherit; }
        .form-actions { display: flex; justify-content: flex-end; gap: 14px; margin-top: 24px; }
        @media (max-width: 800px) { .sidebar { transform: translateX(-100%); position: fixed; } .sidebar.mobile-open { transform: translateX(0); } .main-content { margin-left: 0; padding: 20px; } .menu-toggle { display: block; background: #0f1e2f; color: white; border: none; padding: 10px 16px; border-radius: 40px; } }
        .menu-toggle { display: none; }
        .toast-msg { position: fixed; bottom: 24px; right: 24px; background: #1e2f44; color: white; padding: 12px 24px; border-radius: 60px; z-index: 1100; font-weight: 500; box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>FSP<span style="color:#2b6ef0;">Tech</span> Admin</h2>
            <p>Content management system</p>
        </div>
        <div class="sidebar-nav">
            <div class="nav-item active" data-section="dashboard"><i class="fas fa-chart-line"></i> Dashboard</div>
            <div class="nav-item" data-section="blogs"><i class="fas fa-newspaper"></i> Blogs</div>
            <div class="nav-item" data-section="services"><i class="fas fa-cogs"></i> Services</div>
            <div class="nav-item" data-section="testimonials"><i class="fas fa-comment-dots"></i> Testimonials</div>
            <div class="nav-item" data-section="contacts"><i class="fas fa-envelope"></i> Contact messages</div>
            <div class="nav-item" data-section="view-site"><i class="fas fa-globe"></i> View Website</div>
            <div class="nav-item" data-section="consultations"><i class="fas fa-handshake"></i> Consultation Requests</div>
        </div>
    </aside>

    <main class="main-content">
        <div class="top-bar">
            <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i> Menu</button>
            <h1 class="page-title" id="mainTitle">Dashboard</h1>
            <div class="admin-badge"><i class="fas fa-user-shield"></i> Admin · FSPTech</div>
        </div>

        <div id="dashboardSection" class="admin-section">
            <div class="stats-grid" id="statsGrid"></div>
            <div class="management-panel">
                <div class="panel-header"><h3>Recent activity</h3><i class="fas fa-clock"></i></div>
                <canvas id="contentChart" width="400" height="180" style="max-height: 220px; width:100%"></canvas>
                <p style="margin-top: 20px; color:#3f5780;">Quick actions: Use sidebar to manage blogs, services and testimonials dynamically.</p>
            </div>
        </div>

        <div id="blogsSection" class="admin-section" style="display:none;">
            <div class="management-panel">
                <div class="panel-header"><h3>Manage Blog Posts</h3><button class="btn-primary-sm" id="addBlogBtn"><i class="fas fa-plus"></i> New blog</button></div>
                <table class="data-table" id="blogsTable">
                    <thead><tr><th>Title</th><th>Date</th><th>Image</th><th style="width:80px">Actions</th></tr></thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <div id="servicesSection" class="admin-section" style="display:none;">
            <div class="management-panel">
                <div class="panel-header"><h3>Manage Services</h3><button class="btn-primary-sm" id="addServiceBtn"><i class="fas fa-plus"></i> New service</button></div>
                <table class="data-table" id="servicesTable"><thead><tr><th>Icon</th><th>Title</th><th>Description</th><th>Actions</th></tr></thead><tbody></tbody></table>
            </div>
        </div>

        <div id="consultationsSection" class="admin-section" style="display:none;">
    <div class="management-panel">
        <div class="panel-header"><h3>Consultation Requests</h3></div>
        <table class="data-table" id="consultationsTable">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Service</th><th>Message</th><th>Date</th><th>Action</th></tr></thead>
            <tbody></tbody>
        </table>
    </div>
</div>

<div id="testimonialsSection" class="admin-section" style="display:none;">
    <div class="management-panel">
        <div class="panel-header">
            <h3>Manage Testimonials</h3>
            <button class="btn-primary-sm" id="addTestimonialBtn"><i class="fas fa-plus"></i> New testimonial</button>
        </div>
        <table class="data-table" id="testimonialsTable">
            <thead>
                <tr><th>Name</th><th>Role</th><th>Quote</th><th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
</div>

        <div id="contactsSection" class="admin-section" style="display:none;">
            <div class="management-panel">
                <div class="panel-header"><h3>Contact Submissions</h3></div>
                <table class="data-table" id="contactsTable"><thead><tr><th>Name</th><th>Email</th><th>Message</th><th>Date</th><th>Action</th></tr></thead><tbody></tbody></table>
            </div>
        </div>
    </main>
</div>

<div id="dynamicModal" class="modal-overlay">
    <div class="modal-container">
        <h3 id="modalTitle">Add Item</h3>
        <div id="modalBody"></div>
        <div class="form-actions">
            <button class="btn-outline-sm" id="modalCancel">Cancel</button>
            <button class="btn-primary-sm" id="modalConfirm">Save</button>
        </div>
    </div>
</div>

<script>
    // Helper functions
    function showToast(msg) {
        let toast = document.createElement('div');
        toast.className = 'toast-msg';
        toast.innerHTML = `<i class="fas fa-check-circle"></i> ${msg}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2500);
    }

    function escapeHtml(str) {
        if (!str) return '';
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    // Global variables for current edit data
    let currentEditId = null;
    let currentEditType = null;

    // ----- Dashboard -----
function loadDashboardStats() {
    fetch('api/dashboard_data.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('statsGrid').innerHTML = `
                <div class="stat-card"><h4>Total Blogs</h4><div class="stat-number">${data.blogs}</div></div>
                <div class="stat-card"><h4>Services</h4><div class="stat-number">${data.services}</div></div>
                <div class="stat-card"><h4>Testimonials</h4><div class="stat-number">${data.testimonials}</div></div>
                <div class="stat-card"><h4>Contact Messages</h4><div class="stat-number">${data.contacts}</div></div>
                <div class="stat-card"><h4>Consultation Req.</h4><div class="stat-number">${data.consultations}</div></div>
            `;
            
            // Chart: add consultations to the data
            const ctx = document.getElementById('contentChart').getContext('2d');
            if (window.contentChartInstance) window.contentChartInstance.destroy();
            window.contentChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Blogs', 'Services', 'Testimonials', 'Messages', 'Consultations'],
                    datasets: [{ 
                        label: 'Content count', 
                        data: [data.blogs, data.services, data.testimonials, data.contacts, data.consultations], 
                        backgroundColor: '#2b6ef0', 
                        borderRadius: 12 
                    }]
                },
                options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'top' } } }
            });
        });
}

    // ----- Blogs -----
    function loadBlogs() {
        fetch('api/blogs.php?action=list')
            .then(res => res.json())
            .then(data => {
                let html = '';
                data.forEach(blog => {
                    html += `<tr>
                        <td><strong>${escapeHtml(blog.title)}</strong><br><small>${escapeHtml(blog.description.substring(0,60))}...</small></td>
                        <td>${escapeHtml(blog.date)}</td>
                        <td><img src="${escapeHtml(blog.image_url)}" style="width:50px;height:40px;object-fit:cover;border-radius:8px;"></td>
                        <td class="action-icons">
                            <i class="fas fa-edit" data-id="${blog.id}" data-type="blog"></i>
                            <i class="fas fa-trash-alt" data-id="${blog.id}" data-type="blog"></i>
                        </td>
                    </tr>`;
                });
                document.querySelector('#blogsTable tbody').innerHTML = html;
                attachActionEvents();
            });
    }

    // ----- Services -----
    function loadServices() {
        fetch('api/services.php?action=list')
            .then(res => res.json())
            .then(data => {
                let html = '';
                data.forEach(service => {
                    html += `<tr>
                        <td><i class="fas ${service.icon_class}" style="font-size:1.3rem; color:#2b6ef0;"></i></td>
                        <td><strong>${escapeHtml(service.title)}</strong></td>
                        <td>${escapeHtml(service.description.substring(0,60))}</td>
                        <td class="action-icons">
                            <i class="fas fa-edit" data-id="${service.id}" data-type="service"></i>
                            <i class="fas fa-trash-alt" data-id="${service.id}" data-type="service"></i>
                        </td>
                    </tr>`;
                });
                document.querySelector('#servicesTable tbody').innerHTML = html;
                attachActionEvents();
            });
    }

    // ----- Testimonials -----
    function loadTestimonials() {
        fetch('api/testimonials.php?action=list')
            .then(res => res.json())
            .then(data => {
                let html = '';
                data.forEach(t => {
                    html += `<tr>
                        <td><strong>${escapeHtml(t.name)}</strong></td>
                        <td>${escapeHtml(t.role)}</td>
                        <td>${escapeHtml(t.text.substring(0,70))}...</td>
                        <td class="action-icons">
                            <i class="fas fa-edit" data-id="${t.id}" data-type="testimonial"></i>
                            <i class="fas fa-trash-alt" data-id="${t.id}" data-type="testimonial"></i>
                        </td>
                    </tr>`;
                });
                document.querySelector('#testimonialsTable tbody').innerHTML = html;
                attachActionEvents();
            });
    }

    // ----- Contacts -----
    function loadContacts() {
        fetch('api/contacts.php?action=list')
            .then(res => res.json())
            .then(data => {
                let html = '';
                data.forEach(c => {
                    html += `<tr>
                        <td>${escapeHtml(c.name)}</td>
                        <td>${escapeHtml(c.email)}</td>
                        <td>${escapeHtml(c.message.substring(0,50))}</td>
                        <td>${c.submitted_at}</td>
                        <td class="action-icons">
                            <i class="fas fa-trash-alt" data-id="${c.id}" data-type="contact"></i>
                        </td>
                    </tr>`;
                });
                document.querySelector('#contactsTable tbody').innerHTML = html;
                attachActionEvents();
            });
    }

    // Attach edit/delete events to dynamic elements
    function attachActionEvents() {
        document.querySelectorAll('.action-icons i.fa-edit').forEach(btn => {
            btn.onclick = (e) => {
                const id = btn.getAttribute('data-id');
                const type = btn.getAttribute('data-type');
                openEditModal(type, id);
            };
        });
        document.querySelectorAll('.action-icons i.fa-trash-alt').forEach(btn => {
            btn.onclick = (e) => {
                const id = btn.getAttribute('data-id');
                const type = btn.getAttribute('data-type');
                if (confirm(`Delete this ${type}?`)) {
                    deleteItem(type, id);
                }
            };
        });
    }

    // Delete via API
    function deleteItem(type, id) {
        fetch(`api/${type}s.php?action=delete&id=${id}`, { method: 'DELETE' })
            .then(() => {
                showToast(`${type} deleted`);
                refreshCurrentSection();
            });
    }

    // Open modal for editing
    function openEditModal(type, id) {
        currentEditType = type;
        currentEditId = id;
        fetch(`api/${type}s.php?action=get&id=${id}`)
            .then(res => res.json())
            .then(item => {
                const modal = document.getElementById('dynamicModal');
                document.getElementById('modalTitle').innerText = `Edit ${type}`;
                let fields = '';
                if (type === 'blog') {
                    fields = `<input id="modal_title" value="${escapeHtml(item.title)}" placeholder="Title">
                             <textarea id="modal_desc" placeholder="Description">${escapeHtml(item.description)}</textarea>
                             <input id="modal_date" value="${escapeHtml(item.date)}" placeholder="Date">
                             <input id="modal_img" value="${escapeHtml(item.image_url)}" placeholder="Image URL">`;
                } else if (type === 'service') {
                    fields = `<input id="modal_title" value="${escapeHtml(item.title)}" placeholder="Title">
                             <textarea id="modal_desc" placeholder="Description">${escapeHtml(item.description)}</textarea>
                             <input id="modal_icon" value="${escapeHtml(item.icon_class)}" placeholder="Icon class (ex: fa-microchip)">`;
                } else if (type === 'testimonial') {
                    fields = `<input id="modal_name" value="${escapeHtml(item.name)}" placeholder="Name">
                             <input id="modal_role" value="${escapeHtml(item.role)}" placeholder="Role">
                             <textarea id="modal_text" placeholder="Quote">${escapeHtml(item.text)}</textarea>`;
                }
                document.getElementById('modalBody').innerHTML = fields;
                modal.classList.add('active');
            });
    }

    // Add new item
    function openAddModal(type) {
        currentEditType = type;
        currentEditId = null;
        const modal = document.getElementById('dynamicModal');
        document.getElementById('modalTitle').innerText = `Add New ${type}`;
        let fields = '';
        if (type === 'blog') {
            fields = `<input id="modal_title" placeholder="Title">
                     <textarea id="modal_desc" placeholder="Description"></textarea>
                     <input id="modal_date" placeholder="Date (e.g., Mar 20, 2025)">
                     <input id="modal_img" placeholder="Image URL" value="https://picsum.photos/360/200?random=99">`;
        } else if (type === 'service') {
            fields = `<input id="modal_title" placeholder="Service title">
                     <textarea id="modal_desc" placeholder="Description"></textarea>
                     <input id="modal_icon" placeholder="Icon class (fa-microchip)" value="fa-microchip">`;
        } else if (type === 'testimonial') {
            fields = `<input id="modal_name" placeholder="Full name">
                     <input id="modal_role" placeholder="Role">
                     <textarea id="modal_text" placeholder="Testimonial text"></textarea>`;
        }
        document.getElementById('modalBody').innerHTML = fields;
        modal.classList.add('active');
    }

    // Save item (create or update)
    function saveItem() {
        const type = currentEditType;
        const id = currentEditId;
        let data = {};
        if (type === 'blog') {
            data = {
                title: document.getElementById('modal_title').value,
                description: document.getElementById('modal_desc').value,
                date: document.getElementById('modal_date').value,
                image_url: document.getElementById('modal_img').value
            };
        } else if (type === 'service') {
            data = {
                title: document.getElementById('modal_title').value,
                description: document.getElementById('modal_desc').value,
                icon_class: document.getElementById('modal_icon').value
            };
        } else if (type === 'testimonial') {
            data = {
                name: document.getElementById('modal_name').value,
                role: document.getElementById('modal_role').value,
                text: document.getElementById('modal_text').value,
                avatar: document.getElementById('modal_name').value.substring(0,2).toUpperCase()
            };
        }

        let url = `api/${type}s.php`;
        let method = 'POST';
        if (id) {
            url += `?action=update&id=${id}`;
        } else {
            url += `?action=create`;
        }

        fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(res => res.json())
        .then(() => {
            showToast(`${type} saved`);
            closeModal();
            refreshCurrentSection();
        });
    }

    function closeModal() {
        document.getElementById('dynamicModal').classList.remove('active');
        currentEditId = null;
        currentEditType = null;
    }

    function refreshCurrentSection() {
        const active = document.querySelector('.nav-item.active')?.getAttribute('data-section');
        if (active === 'dashboard') loadDashboardStats();
        else if (active === 'blogs') loadBlogs();
        else if (active === 'services') loadServices();
        else if (active === 'testimonials') loadTestimonials();
        else if (active === 'contacts') loadContacts();
        else if (active === 'consultations') loadConsultations();
    }

    function switchSection(section) {
        document.querySelectorAll('.admin-section').forEach(sec => sec.style.display = 'none');
        document.getElementById(`${section}Section`).style.display = 'block';
        document.getElementById('mainTitle').innerText = section.charAt(0).toUpperCase() + section.slice(1);
        if (section === 'dashboard') loadDashboardStats();
        if (section === 'blogs') loadBlogs();
        if (section === 'services') loadServices();
        if (section === 'testimonials') loadTestimonials();
        if (section === 'contacts') loadContacts();
        if (section === 'consultations') loadConsultations();
        if (section === 'view-site') window.open('../public/', '_blank');
    }

    // Event listeners
    document.querySelectorAll('.nav-item').forEach(item => {
        item.addEventListener('click', () => {
            document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
            item.classList.add('active');
            const section = item.getAttribute('data-section');
            if (section === 'view-site') { switchSection('view-site'); return; }
            switchSection(section);
            if (window.innerWidth <= 800) document.getElementById('sidebar').classList.remove('mobile-open');
        });
    });

    document.getElementById('addBlogBtn')?.addEventListener('click', () => openAddModal('blog'));
    document.getElementById('addServiceBtn')?.addEventListener('click', () => openAddModal('service'));
    document.getElementById('addTestimonialBtn')?.addEventListener('click', () => openAddModal('testimonial'));
    document.getElementById('modalConfirm')?.addEventListener('click', saveItem);
    document.getElementById('modalCancel')?.addEventListener('click', closeModal);
    document.getElementById('menuToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('mobile-open');
    });
function loadConsultations() {
    fetch('api/consultations.php?action=list')
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(c => {
                html += `<tr>
                    <td>${escapeHtml(c.name)}</td>
                    <td>${escapeHtml(c.email)}</td>
                    <td>${escapeHtml(c.phone)}</td>
                    <td>${escapeHtml(c.service_interest)}</td>
                    <td>${escapeHtml(c.message.substring(0, 60))}...</td>
                    <td>${c.submitted_at}</td>
                    <td class="action-icons"><i class="fas fa-trash-alt" data-id="${c.id}" data-type="consultation"></i></td>
                </tr>`;
            });
            document.querySelector('#consultationsTable tbody').innerHTML = html;
            attachActionEvents(); // need to extend attachActionEvents to handle consultation delete
        });

        // Inside attachActionEvents, after existing delete handlers
document.querySelectorAll('.action-icons i.fa-trash-alt').forEach(btn => {
    btn.onclick = (e) => {
        const id = btn.getAttribute('data-id');
        const type = btn.getAttribute('data-type');
        if (type === 'consultation' && confirm('Delete this consultation request?')) {
            fetch(`api/consultations.php?action=delete&id=${id}`, { method: 'DELETE' })
                .then(() => {
                    showToast('Consultation deleted');
                    loadConsultations(); // refresh the list
                })
                .catch(err => showToast('Delete failed', false));
        }
    };
});
}
    // Initial load
    switchSection('dashboard');
</script>
</body>
</html>