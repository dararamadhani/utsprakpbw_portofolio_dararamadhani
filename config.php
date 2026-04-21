<?php
$conn = new mysqli(
    "sql100.infinityfree.com",
    "if0_41719222",
    "MsKkh1yn64FDIT",
    "if0_41719222_portfolio_pesan"
);
if ($conn->connect_error) {
    die(json_encode(["error" => $conn->connect_error]));
}
?>