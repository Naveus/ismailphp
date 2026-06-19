<?php
$aktifSayfa = @$_GET["sayfa"];
if (is_null($aktifSayfa)) $aktifSayfa = "main";
?>
<div class="admin-sidebar d-flex flex-column position-relative">
    <div class="admin-sidebar-header">
        <h5 class="text-white mb-0"><i class="bi bi-gear-fill text-danger"></i> Portal Yönetimi</h5>
    </div>
    <ul class="nav flex-column mt-3">
        <li class="nav-item">
            <a class="nav-link <?php if ($aktifSayfa == 'main') echo 'active'; ?>" href="?sayfa=main">
                <i class="bi bi-speedometer2"></i> Gösterge Paneli
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php if ($aktifSayfa == 'ilanlar' || $aktifSayfa == 'ilanEkle') echo 'active'; ?>" href="?sayfa=ilanlar">
                <i class="bi bi-newspaper"></i> Haber Yönetimi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php if ($aktifSayfa == 'kategoriler' || $aktifSayfa == 'kategoriEkle') echo 'active'; ?>" href="?sayfa=kategoriler">
                <i class="bi bi-folder-fill"></i> Kategori Yönetimi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php if ($aktifSayfa == 'mesajlar' || $aktifSayfa == 'mesajdetay') echo 'active'; ?>" href="?sayfa=mesajlar">
                <i class="bi bi-chat-left-text-fill"></i> Yorum Yönetimi
            </a>
        </li>
    </ul>
    <div class="p-3 mt-auto w-100" style="position: absolute; bottom: 0; left: 0;">
        <a href="../" class="btn btn-outline-light btn-sm w-100 py-2">
            <i class="bi bi-box-arrow-left"></i> Arayüze Git
        </a>
    </div>
</div>
