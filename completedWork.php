<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/js-cookie@3.0.5/dist/js.cookie.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .view-btn {
            transition: transform 0.5s ease;
        }
        .view-btn:hover {
            transform: scale(1.1);
        }
        div.hover-bounce {
            transition: transform 0.3s ease;
        }
        div.hover-bounce:hover {
            transform: translateY(-10px);
        }
        .container {
            font-family: Arial, sans-serif;
            padding: 20px;
            max-width: 600px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <div id="main-content">
        <?php include 'navBar.php'; ?>
        <div class="max-w-7xl px-4 w-75 py-10 mt-[100px] ml-[200px] me-4 bg-light rounded-1">
            <div id="create-work">
                <h2 class="text-3xl font-bold text-center text-gray-900 mb-4">Completed Works</h2><br>
                <div id="questionPoolContainer" class="d-flex flex-column justify-content-between p-2 ml-4">
                    <?php
                        $connect = new mysqli("localhost", "root", "", "qgen1");
                        if ($connect->connect_error) {
                            die("Connection failed: " . $connect->connect_error);
                        }

                        $query = "SELECT qpool_id, section, name, completed FROM qpool WHERE user_id = '" . $_COOKIE['user_id'] . "' AND `show` = 1 AND `completed` = 1 ORDER BY `time` DESC";
                        $Result = $connect->query($query);
                        
                        if ($Result->num_rows > 0): 
                    ?>
                    <?php while ($row = $Result->fetch_assoc()): ?>
                        <div style="border: 1px solid #ddd; padding: 10px; margin: 10px 0;" class="d-flex justify-content-between align-items-center">
                            <p><?php echo $row['name']; ?></p>
                            <div class="d-flex float-end"> 
                                <a href="createP/select_pattern.php?section=<?php echo $row['section']; ?>&qpool_id=<?php echo $row['qpool_id']; ?>" class="btn btn-sm btn-info text-white view-btn">View</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                    <?php else: ?>
                        <p>No finished works available.</p>
                    <?php 
                        endif;
                        $connect->close();
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>