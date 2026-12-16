<?php
$data_tabel = "";

for ($i = 1; $i <= 10; $i++) {
    $faktorial = 1;

    for ($j = 1; $j <= $i; $j++) {
        $faktorial *= $j;
    }

    $data_tabel .= "        <tr>\n";
    $data_tabel .= "            <td>$i</td>\n";
    $data_tabel .= "            <td>$faktorial</td>\n";
    $data_tabel .= "        </tr>\n";
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Tabel Faktorial</title>
    <style>
        table {
            border-collapse: separate;
            margin: auto;
            width: 540px;
            border-spacing: 5px;
            border-left: 3px solid black;
            border-top: 3px solid black;
            border-right: 3px solid black;
            border-bottom: 3px solid black;
        }
        th, td {
            padding: 4px;
            text-align: center;
        }
        th {
            background-color: #f00;
            color: white;
        }
        
        tr:nth-child(even) td {
            background-color: #fbf6cc;
        }
        tr:nth-child(odd) td {
            background-color: #cce8fb;
        }
        h2 {
            text-align: center;
        }
        p {
            text-align: center;
        }
    </style>
</head>

<body>
    <h2 style="font-size: 25px;">Tabel Faktorial</h2>
    <table>
        <tr>
        <th width="120px" style="font-size: 18px;">Faktorial</th> 
        <th width="450px" style="font-size: 18px;">Hasil</th> 
        </tr>
        
        <?php echo $data_tabel; ?>
        
    </table>
</body>

</html>