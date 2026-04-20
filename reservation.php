<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        .table-layout {
            display: none;
            margin-top: 20px;
        }
        .table {
            border: 2px solid #ccc;
            padding: 20px;
            text-align: center;
            cursor: pointer;
        }
        .table.selected {
            background-color:rgb(10, 15, 10);
            color: white;
        }
    </style>
</head>
<body>
    <header>
    <a href="index.php" class="logo"><i class='bx bxs-home'></i>La Casa Del Papel</a>
        <ul class="navlist">
        <li><a href="index.php">Home</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="reservation.php">Reservation</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="cart.php"><i class="fas fa-shopping-cart"></i></a></li>
        </ul>
        <div class="login-sec">
            <?php
            session_start();
            if (isset($_SESSION['user'])) {
                echo '<div class="user-info">';
                echo '<i class="bx bxs-user"></i> ' . $_SESSION['user']['username'];
                echo '<form action="adlogout.php" method="POST" style="display:inline;">';
                echo '<button type="submit" name="logout">Logout</button>';
                echo '</form>';
                echo '</div>';
            } else {
                echo '<a href="adminlogin.html" class="btn">Login</a>';
                echo '<a href="adminsignup.html" class="btn">Sign Up</a>';
            }
            ?>
        </div>
    </header>

    <div class="containerr">
    <h1>Make a Reservation</h1>
    <form action="reserveprocess.php" method="POST">
        <br><br>
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br>

        <label for="phone">Phone:</label>
<input type="text" id="phone" name="phone" required><br>
<span id="phoneError" style="color:red;"></span>

<script>
    document.getElementById("phone").addEventListener("input", function() {
        var phoneInput = document.getElementById("phone").value;
        var phoneError = document.getElementById("phoneError");

        var phonePattern = /^[0-9]{10}$/;  

        if (!phonePattern.test(phoneInput)) {
            phoneError.textContent = "Please enter a valid 10-digit phone number.";
        } else {
            phoneError.textContent = "";
        }
    });
</script>


        <label for="date">Date:</label>
<input type="date" id="date" name="date" required><br>
<script>
  document.getElementById('date').setAttribute('min', new Date().toISOString().split('T')[0]);

  document.getElementById('date').addEventListener('input', function () {
    const inputDate = new Date(this.value);
    const currentDate = new Date();

    inputDate.setHours(0, 0, 0, 0);
    currentDate.setHours(0, 0, 0, 0);

    if (inputDate < currentDate) {
      alert('The selected date cannot be in the past.');
      this.value = '';
    }
  });
</script>

<label for="time">Reservation Time:</label>
<input type="time" id="time" name="time" required><br>

<label for="duration">Duration (in hours):</label>
<input type="number" id="duration" name="duration" min="1" required><br>

<label for="end_time">End Time:</label>
<input type="time" id="end_time" name="end_time" readonly><br>

<script>
  document.getElementById('time').addEventListener('input', function () {
    const inputTime = this.value;
    const currentTime = new Date().toTimeString().split(' ')[0].substr(0, 5);

    if (inputTime < currentTime) {
      alert('Selected time cannot be in the past.');
      this.value = '';
    }
  });

  document.getElementById('duration').addEventListener('input', function () {
    const startTime = document.getElementById('time').value;
    const duration = parseInt(this.value);

    if (startTime && duration > 0) {
   
      const [startHour, startMinute] = startTime.split(':').map(Number);

    
      let endHour = startHour + duration;
      let endMinute = startMinute;

  
      if (endHour >= 24) {
        endHour -= 24;
      }

    
      const formattedEndHour = endHour.toString().padStart(2, '0');
      const formattedEndMinute = endMinute.toString().padStart(2, '0');

     
      document.getElementById('end_time').value = `${formattedEndHour}:${formattedEndMinute}`;
    }
  });
</script>



<label for="guests">Number of Guests:</label>
<input type="number" id="guests" name="guests" required min="0"><br>
<script>
  document.getElementById('guests').addEventListener('input', function () {
    if (this.value < 0) {
      alert('umber of guests cannot be negative.');
      this.value = 0;
    }
  });
</script>


        <label for="table">Table Number:</label>
        <input type="hidden" id="table" name="table" required>
        <button type="button" id="showTables">Choose a Table</button>
        <div class="table-layout" id="tableLayout">
        </div>

        <div class="options" id="options">
            <label for="specialRequests">Special Requests:</label>
            <input type="text" id="specialRequests" name="specialRequests" required><br>

            <input type="submit" value="Submit">
        </div>
    </form>

     <script>
        document.addEventListener('DOMContentLoaded', function() {
    const tableLayout = document.getElementById('tableLayout');
    const tableInput = document.getElementById('table');
    const showTablesButton = document.getElementById('showTables');

    showTablesButton.addEventListener('click', function() {
        tableLayout.style.display = 'grid';
    });

    for (let i = 1; i <= 5; i++) {
        const tableDiv = document.createElement('div');
        tableDiv.classList.add('table');
        tableDiv.textContent = 'Table ' + i;
        tableDiv.dataset.tableNumber = i;

        tableDiv.addEventListener('click', function() {
            if (tableDiv.classList.contains('selected')) {
                tableDiv.classList.remove('selected');
                tableInput.value = '';
            } else {
                document.querySelectorAll('.table').forEach(table => {
                    table.classList.remove('selected');
                });
                tableDiv.classList.add('selected');
                tableInput.value = tableDiv.dataset.tableNumber;
            }
        });

        tableLayout.appendChild(tableDiv);
    }
});
     </script>
</body>
</html>
