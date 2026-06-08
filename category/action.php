<?php

include '../connection.php';

if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];

    if ($aksi == 'insert') {
        $nama_category = $_POST['nama_category'];
        insertCategory($conn, $nama_category);
    } else if ($aksi == 'edit') {
        $id = $_GET['id'];
        $data = showDataEditCategory($conn, $id);
    } else if ($aksi == 'update') {
        $nama = $_POST['nama'];
        $id = $_POST['id'];
        updateCategory($conn, $nama, $id);
    } else if ($aksi == 'delete') {
        $id = $_GET['id'];
        deleteCategory($conn, $id);
    }
}


function readCategory($con)
{
    $query = 'select * from category';
    $result = $con->execute_query($query);
    return $result;
}

function showDataCategory($con)
{
    $query = "select * from category";
    $result = $con->execute_query($query);
    return $result;
}

function insertCategory($con, $nama)
{
    $query = "insert into category (nama) values ('$nama')";
    $result = $con->execute_query($query);

    if ($result) {
        header("Location: index.php");
        exit;
    }
}
function showDataEditCategory($con, $id)
{
    $query = "select * from category where id='$id'";
    $result = $con->execute_query($query);
    return $result;
}

function updateCategory($con, $nama, $id)
{
    $stmt = $con->prepare("UPDATE category SET nama = ? WHERE id = ?");
    $stmt->bind_param("si", $nama, $id);
    $result = $stmt->execute();

    if ($result) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal update";
    }
}

function deleteCategory($con, $id)
{
    $query = "delete from category where id=$id";
    $result = $con->execute_query($query);

    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal hapus";
    }
}
