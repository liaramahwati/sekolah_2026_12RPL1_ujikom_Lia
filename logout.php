<?php

// 1. Mulai session
session_start();

// 2. Hapus semua data session
session_destroy();

// 3. Redirect ke halaman login
header("Location: indexhalaman1.php?pesan=logout");
exit();

?>