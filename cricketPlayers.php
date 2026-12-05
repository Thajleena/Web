
<!DOCTYPE html>
<html>
<head>
    <title>Indian Cricket Players</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff8e7;
            margin: 0;
            padding: 50px 20px;
        }
        .container {
            width: 60%;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            text-align: center;
        }
        h2 {
            color: #138808;
            font-size: 28px;
            margin-bottom: 25px;
            text-transform: uppercase;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background-color: #138808;
            color: white;
            padding: 15px;
            font-size: 17px;
        }
        td {
            padding: 14px;
            font-size: 16px;
            color: #333;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        tr:nth-child(even) {
            background-color: #f2f9f2;
        }
        tr:hover {
            background-color: #d9f2d9;
            transition: 0.3s;
        }
        td:first-child {
            font-weight: bold;
            color: #138808;
        }
        .footer {
            margin-top: 20px;
            color: #777;
            font-size: 13px;
        }
        @media (max-width: 600px) {
            .container {
                width: 90%;
                padding: 15px;
            }
            h2 {
                font-size: 21px;
            }
        }
    </style>
</head>
<body>

<?php
$players = array(
    "Rohit Sharma" => "₹7 Crore",
    "Virat Kohli" => "₹7 Crore",
    "KL Rahul" => "₹3 Crore",
    "Hardik Pandya" => "₹5 Crore",
    "Jasprit Bumrah" => "₹7 Crore"
);
?>

<div class="container">
    <h2>Indian Cricket Players</h2>

    <table>
        <tr>
            <th>Sl.No</th>
            <th>Player Name</th>
            <th>Salary</th>
        </tr>

        <?php
        $i = 1;
        foreach($players as $name => $salary)
        {
            echo "<tr>";
            echo "<td>".$i."</td>";
            echo "<td>".$name."</td>";
            echo "<td>".$salary."</td>";
            echo "</tr>";
            $i++;
        }
        ?>
    </table>

    <div class="footer">
        Proud of Team India 🇮🇳
    </div>
</div>

</body>
</html>

