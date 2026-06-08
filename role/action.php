<?php

include '../connection.php';

if (isset($_GET['aksi'])) {
    $aksi = $_GET['aksi'];

    if ($aksi == 'insert') {
        $name_role = $_POST['name_role'];
        insertRole($conn, $name_role);
    } else if ($aksi == 'edit') {
        $id = $_GET['id'];
        $data = showDataEditRole($conn, $id);
    } else if ($aksi == 'update') {
        $name = $_POST['name'];
        $id = $_POST['id'];
        updateRole($conn, $name, $id);
    } else if ($aksi == 'delete') {
        $id = $_GET['id'];
        deleteRole($conn, $id);
    }
}


function readRole($con)
{
    $query = 'select * from role';
    $result = $con->execute_query($query);
    return $result;
}

function showDataRole($con)
{
    $query = "select * from role";
    $result = $con->execute_query($query);
    return $result;
}

function insertRole($con, $name)
{
    $query = "insert into role (name) values ('$name')";
    $result = $con->execute_query($query);

    if ($result) {
        header("Location: index.php");
        exit;
    }
}
function showDataEditRole($con, $id)
{
    $query = "select * from role where id='$id'";
    $result = $con->execute_query($query);
    return $result;
}

function updateRole($con, $name, $id)
{
    $stmt = $con->prepare("UPDATE role SET name = ? WHERE id = ?");
    $stmt->bind_param("si", $name, $id);
    $result = $stmt->execute();

    if ($result) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal update";
    }
}

function deleteRole($con, $id)
{
    $query = "delete from role where id='$id'";
    $result = $con->execute_query($query);
    if ($result) {
        header("Location: index.php");
    } else {
        echo "Gagal hapus";
    }
}
