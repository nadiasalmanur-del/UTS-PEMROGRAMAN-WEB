
<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../config/database.php";

$method = $_SERVER["REQUEST_METHOD"];

if ($method == "OPTIONS") {
    http_response_code(200);
    exit;
}

// READ: Mengambil semua data
if ($method == "GET") {
    $sql = mysqli_query($conn, "SELECT * FROM pengiriman");

    $data = [];
    while ($row = mysqli_fetch_assoc($sql)) {
        $data[] = $row;
    }

    echo json_encode([
        "status" => true,
        "data" => $data
    ]);
}

// CREATE: Menambah data
elseif ($method == "POST") {
    $input = json_decode(file_get_contents("php://input"), true);

    $kode = $input["kode_pengiriman"] ?? "";
    $nama = $input["nama_barang"] ?? "";
    $tujuan = $input["tujuan"] ?? "";
    $jenis = $input["jenis_pengiriman"] ?? "";
    $status = $input["status"] ?? "";

    $stmt = mysqli_prepare($conn,
        "INSERT INTO pengiriman
        (kode_pengiriman, nama_barang, tujuan, jenis_pengiriman, status)
        VALUES (?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "sssss",
        $kode, $nama, $tujuan, $jenis, $status);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(["status" => true, "message" => "Data berhasil ditambahkan"]);
    } else {
        http_response_code(400);
        echo json_encode(["status" => false, "message" => "Gagal menambahkan data"]);
    }
}

// UPDATE: Mengubah data
elseif ($method == "PUT") {
    $input = json_decode(file_get_contents("php://input"), true);

    $id = (int)($input["id"] ?? 0);
    $kode = $input["kode_pengiriman"] ?? "";
    $nama = $input["nama_barang"] ?? "";
    $tujuan = $input["tujuan"] ?? "";
    $jenis = $input["jenis_pengiriman"] ?? "";
    $status = $input["status"] ?? "";

    $stmt = mysqli_prepare($conn,
        "UPDATE pengiriman SET
        kode_pengiriman=?, nama_barang=?, tujuan=?,
        jenis_pengiriman=?, status=?
        WHERE id=?");

    mysqli_stmt_bind_param($stmt, "sssssi",
        $kode, $nama, $tujuan, $jenis, $status, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(["status" => true, "message" => "Data berhasil diperbarui"]);
    } else {
        http_response_code(400);
        echo json_encode(["status" => false, "message" => "Gagal memperbarui data"]);
    }
}

// DELETE: Menghapus data
elseif ($method == "DELETE") {
    $input = json_decode(file_get_contents("php://input"), true);
    $id = (int)($input["id"] ?? 0);

    $stmt = mysqli_prepare($conn,
        "DELETE FROM pengiriman WHERE id=?");

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(["status" => true, "message" => "Data berhasil dihapus"]);
    } else {
        http_response_code(400);
        echo json_encode(["status" => false, "message" => "Gagal menghapus data"]);
    }
}

else {
    http_response_code(405);
    echo json_encode(["status" => false, "message" => "Method tidak diizinkan"]);
}
?>
