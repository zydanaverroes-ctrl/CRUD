<?php
include("active_sidebar.php");
?>

<aside class="hidden md:flex flex-col p-4 space-y-2 h-screen w-64 border-r border-[#E8D8C3] bg-[#FFFCF8] shadow-lg">    <div class="flex items-center space-x-3 px-2 mb-8">
        <div class="w-10 h-10 rounded-xl bg-primary flex items-center justify-center text-white shadow-lg">
            <span class="material-symbols-outlined" data-icon="coffee   ">coffee</span>
        </div>
        <div>
            <h1 class="text-lg font-black text-slate-900 dark:text-white leading-tight">KAWAN KORAN</h1>
            <p class="text-[10px] uppercase tracking-wider text-slate-500 font-bold">Admin Terminal</p>
        </div>
    </div>
    <nav class="flex-1 space-y-1">
        
        <a class="<?= active_sidebar("role") ?>" href="../role/index.php">
            <span class="material-symbols-outlined" data-icon="groups">groups</span>
            <span>Role</span>
        </a>
        <a class="<?= active_sidebar("product") ?>" href="../product/index.php">
            <span class="material-symbols-outlined" data-icon="inventory_2" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
            <span>Product</span>
        </a>
        <a class="<?= active_sidebar("user") ?>" href="../user/index.php">
            <span class="material-symbols-outlined" data-icon="person">person</span>
            <span>User</span>
        </a>
        <a class="<?= active_sidebar("category") ?>" href="../category/index.php">
            <span class="material-symbols-outlined" data-icon="analytics">analytics</span>
            <span>Category</span>
        </a>
        <a class="<?= active_sidebar("transaksi") ?>" href="../transaksi/index.php">
            <span class="material-symbols-outlined" data-icon="money">money</span>
            <span>Transaksi</span>
        </a>
        <a class="<?= active_sidebar("detail_transaksi") ?>" href="../detail_transaksi/index.php">
            <span class="material-symbols-outlined" data-icon="receipt">receipt</span>
            <span>Detail Transaksi</span>
        </a>
        <a class="<?= active_logout("login") ?>" href="../authentication/login.php">
            <span class="material-symbols-outlined" data-icon="logout">logout</span>
            <span>Logout</span>
        </a>
        
</aside>