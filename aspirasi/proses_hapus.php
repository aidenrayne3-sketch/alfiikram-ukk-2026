<?php
    include 'db.php';

    // Hapus siswa
    if(isset($_GET['idd'])){
        $delete = mysqli_query($conn, "DELETE FROM siswa WHERE nis = '".$_GET['idd']."'");
        echo '<script>window.location="kelola_siswa.php"</script>';
    }

    // Hapus kategori
    if(isset($_GET['idk'])){
        $delete = mysqli_query($conn, "DELETE FROM kategori WHERE id_kategori = '".$_GET['idk']."'");
        echo '<script>window.location="kelola_kategori.php"</script>';
    }

    // hapus aspirasi
     if(isset($_GET['idt'])){
        $delete = mysqli_query($conn, "DELETE FROM aspirasi WHERE id_aspirasi = '".$_GET['idt']."'");
        echo '<script>window.location=".php"</script>';
    }


 
?>