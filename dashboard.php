<?php
require_once 'check_session.php';

if (!isset($_SESSION['contacts'])) {
    $_SESSION['contacts'] = [];
}


$time_remaining = SESSION_TIMEOUT - (time() - $_SESSION['last_activity']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard </title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard">
        <div class="session-timer">
            <i class="fas fa-clock"></i> Session: <span id="sessionTimer"><?= $time_remaining ?></span>s
        </div>

        <div class="container-fluid">
            <div class="dashboard-header">
                <h1><i class="fas fa-address-book"></i> Kontak HADI</h1>
                <div class="header-buttons">
                    <span style="margin-right: 15px; font-weight: bold;">
                        <i class="fas fa-user"></i> <?= htmlspecialchars($_SESSION['username']) ?>
                    </span>
                    <a href="logout.php" class="btn btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
                <div style="clear: both;"></div>
            </div>

            <div id="contactsContainer" class="contacts-grid">
                <?php if (empty($_SESSION['contacts'])): ?>
                    <div class="empty-state">
                        <i class="fas fa-address-book"></i>
                        <h3>Belum Ada Kontak</h3>
                        <p style="margin-top: 15px;">Klik tombol + untuk menambah kontak baru</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($_SESSION['contacts'] as $id => $contact): ?>
                        <div class="contact-card">
                            <div class="contact-name">
                                <i class="fas fa-user"></i> <?= htmlspecialchars($contact['name']) ?>
                            </div>
                            <div class="contact-info">
                                <i class="fas fa-phone"></i> <?= htmlspecialchars($contact['phone']) ?>
                            </div>
                            <div class="contact-info">
                                <i class="fas fa-envelope"></i> <?= htmlspecialchars($contact['email']) ?>
                            </div>
                            <?php if (!empty($contact['address'])): ?>
                                <div class="contact-info">
                                    <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($contact['address']) ?>
                                </div>
                            <?php endif; ?>
                            <div class="contact-actions">
                                <button class="btn btn-edit" onclick="editContact(<?= $id ?>)">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="delete_contact.php?id=<?= $id ?>" class="btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus kontak ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <button class="btn btn-add" onclick="showAddModal()">
            <i class="fas fa-plus"></i>
        </button>
    </div>


    <div class="modal fade" id="contactModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">
                        <i class="fas fa-user-plus"></i> Tambah Kontak
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="contactForm" method="POST" action="save_contact.php">
                    <div class="modal-body">
                        <input type="hidden" name="contact_id" id="contactId">
                        <div class="mb-3">
                            <label class="form-label">NAMA LENGKAP</label>
                            <input type="text" class="form-control" name="name" id="contactName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">NOMOR TELEPON</label>
                            <input type="text" class="form-control" name="phone" id="contactPhone" required pattern="[0-9]+">
                           
                        </div>
                        <div class="mb-3">
                            <label class="form-label">EMAIL</label>
                            <input type="email" class="form-control" name="email" id="contactEmail" required>
                       
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ALAMAT</label>
                            <textarea class="form-control" name="address" id="contactAddress" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-save">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        const contactModal = new bootstrap.Modal(document.getElementById('contactModal'));
        const contacts = <?= json_encode($_SESSION['contacts']) ?>;


        let timeLeft = <?= $time_remaining ?>;
        
        function updateTimer() {
            timeLeft--;
            document.getElementById('sessionTimer').textContent = timeLeft;
            
            if (timeLeft <= 10) {
                document.getElementById('sessionTimer').style.color = '#ff0000';
            }
            
            if (timeLeft <= 0) {
                alert('Session berakhir! Anda akan dialihkan ke halaman login.');
                window.location.href = 'logout.php';
            }
        }

        setInterval(updateTimer, 1000);


        let activityTimeout;
        function resetActivity() {
            clearTimeout(activityTimeout);
            activityTimeout = setTimeout(() => {
                fetch('keep_alive.php');
                timeLeft = <?= SESSION_TIMEOUT ?>;
            }, 1000);
        }

        document.addEventListener('mousemove', resetActivity);
        document.addEventListener('keypress', resetActivity);
        document.addEventListener('click', resetActivity);

        function showAddModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus"></i> Tambah Kontak';
            document.getElementById('contactForm').reset();
            document.getElementById('contactId').value = '';
            contactModal.show();
        }

        function editContact(id) {
            const contact = contacts[id];
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-edit"></i> Edit Kontak';
            document.getElementById('contactId').value = id;
            document.getElementById('contactName').value = contact.name;
            document.getElementById('contactPhone').value = contact.phone;
            document.getElementById('contactEmail').value = contact.email;
            document.getElementById('contactAddress').value = contact.address || '';
            contactModal.show();
        }

        document.getElementById('contactForm').addEventListener('submit', function(e) {
            const phone = document.getElementById('contactPhone').value;
            const email = document.getElementById('contactEmail').value;
            
            if (!/^[0-9]+$/.test(phone)) {
                e.preventDefault();
                alert('Nomor telepon harus berisi angka saja!');
                return false;
            }
            
            if (!email.includes('@')) {
                e.preventDefault();
                alert('Email harus menggunakan @!');
                return false;
            }
        });
    </script>
</body>
</html>