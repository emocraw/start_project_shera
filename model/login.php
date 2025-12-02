<?php
include_once('config.php');
include_once('action.php');
$requestMethod = $_SERVER["REQUEST_METHOD"];
//อ่านข้อมูลที่ส่งมาแล้วเก็บไว้ที่ตัวแปร data
$data = file_get_contents("php://input");
//แปลงข้อมูลที่อ่านได้ เป็น array แล้วเก็บไว้ที่ตัวแปร result
$Post = json_decode($data, true);

if ($requestMethod == "GET") {
}
if ($requestMethod == "POST") {
    if (empty($Post['username']) && empty($Post['password'])) {
        http_response_code(400);
        echo json_encode(['message' => 'ข้อมูลผิดพลาด']);
        return;
    }
    $username = $Post['username'];
    $password = $Post['password'];
    $user = findUser($connUsermanagement, $username, $password);
    if ($user) {
        http_response_code(200);
        echo json_encode($user[0]);
        return;
    }
    http_response_code(400);
    echo json_encode(['message' => 'Login fail']);
    return;
}
if ($requestMethod == "PUT") {
}
function findUser($conn, $username, $password)
{
    if (!$conn) {
        http_response_code(500);
        echo json_encode(['message' => 'Connection filed']);
    }
    $data = [];
    $sql = "SELECT TOP (1) [EmployeeCode] AS [user_ID]
            ,[LocalName] AS [Name_Surname]
            ,[user_type] AS [Type]
            FROM [dbo].[UserLogin]
            WHERE CONVERT(VARCHAR, DECRYPTBYPASSPHRASE('KEY', [user_passowrd])) = ?
            AND EmployeeCode = ?";
    $result = sqlsrv_query($conn, $sql, array($password, $username), array("Scrollable" => SQLSRV_CURSOR_KEYSET));
    if ($result) {
        $answer = sqlsrv_num_rows($result);
        if ($answer) {
            while ($show = sqlsrv_fetch_array($result, SQLSRV_FETCH_ASSOC)) {
                array_push($data, $show);
            }
        }
    }
    return $data;
}
