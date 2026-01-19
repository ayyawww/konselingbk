            </div>
        </div>
        <!-- /#page-content-wrapper -->
    </div>
    <!-- /#wrapper -->

    <footer class="footer no-print">
        <div class="container">
            <span>&copy; <?php echo date('Y'); ?> Bimbingan Konseling. All rights reserved.</span>
            <button id="enable-notifications" class="btn btn-sm btn-info ml-3">Aktifkan Notifikasi</button>
            <button id="test-notification" class="btn btn-sm btn-secondary ml-1">Tes Notifikasi</button>
        </div>
    </footer>

    <audio id="notification-sound" src="../img/notification.mp3" preload="auto"></audio>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $("#menu-toggle").click(function(e) {
            e.preventDefault();
            $("#wrapper").toggleClass("toggled");
        });

        // Notification Logic
        $(document).ready(function() {
            const notificationButton = document.getElementById('enable-notifications');
            const testNotificationButton = document.getElementById('test-notification');
            const notificationSound = document.getElementById('notification-sound');

            if ('Notification' in window) {
                if (Notification.permission === 'granted') {
                    notificationButton.style.display = 'none';
                }

                notificationButton.addEventListener('click', () => {
                    Notification.requestPermission().then(permission => {
                        if (permission === 'granted') {
                            notificationButton.style.display = 'none';
                            new Notification('Notifikasi diaktifkan!', {
                                body: 'Anda akan menerima notifikasi untuk pendaftaran baru.',
                                icon: '../img/logo.png'
                            });
                        }
                    });
                });

                testNotificationButton.addEventListener('click', () => {
                    if (Notification.permission === 'granted') {
                        new Notification('Tes Notifikasi', {
                            body: 'Jika Anda melihat ini, notifikasi berfungsi!',
                            icon: '../img/logo.png'
                        });
                    } else {
                        alert('Izin notifikasi belum diberikan. Silakan klik "Aktifkan Notifikasi" terlebih dahulu.');
                    }
                });

                function checkNewRegistrations() {
                    fetch('check_new_registrations.php?t=' + new Date().getTime())
                        .then(response => response.json())
                        .then(data => {
                            console.log('Cek pendaftar baru:', data); // Log untuk debugging
                            if (data.new_registrations > 0) {
                                const notification = new Notification('Pendaftaran Baru!', {
                                    body: `Ada ${data.new_registrations} pendaftaran baru yang perlu ditinjau.`,
                                    icon: '../img/logo.png'
                                });
                                notificationSound.play();
                                notification.onclick = function() {
                                    window.location.href = 'view_registrations.php';
                                };
                            }
                        })
                        .catch(error => console.log('Galat saat memeriksa pendaftar baru:', error)); // Log untuk debugging
                }

                // Check every 10 seconds
                setInterval(checkNewRegistrations, 10000);

            } else {
                notificationButton.style.display = 'none';
                testNotificationButton.style.display = 'none';
            }
        });
    </script>
</body>
</html>
<?php
$conn->close();
?>