<?php
session_start();


if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    if (isset($data['id'])) {
        $foodId = $data['id'];

        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "food_ordering";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        if (!isset($_SESSION['user'])) {
            echo json_encode(['success' => false, 'message' => 'You need to log in first.']);
            exit();
        }

        $user_id = $_SESSION['user']['id'];

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$foodId])) {
            $_SESSION['cart'][$foodId]['quantity'] += 1;
        } else {
            $sql = "SELECT * FROM food_items WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $foodId);
            $stmt->execute();
            $result = $stmt->get_result();
            $foodItem = $result->fetch_assoc();

            $_SESSION['cart'][$foodId] = [
                'id' => $foodId,
                'name' => $foodItem['name'],
                'price' => $foodItem['price'],
                'image' => $foodItem['image'], 
                'quantity' => 1
            ];
        }

        $response = [
            'success' => true,
            'message' => 'Item added to cart',
            'cart' => $_SESSION['cart']
        ];

        $conn->close();

        echo json_encode($response);

    } else {
        echo json_encode(['success' => false, 'message' => 'No food item ID provided']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
