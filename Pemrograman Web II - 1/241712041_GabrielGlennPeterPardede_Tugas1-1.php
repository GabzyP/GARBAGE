<?php
$data_tabel = "";

for ($i = 1; $i <= 10; $i++) {
    $faktorial = 1;

    for ($j = 1; $j <= $i; $j++) {
        $faktorial *= $j;
    }
    
    $data_tabel .= "    <tr>\n";
    $data_tabel .= "        <td>$i</td>\n";
    $data_tabel .= "        <td>$faktorial</td>\n";
    $data_tabel .= "    </tr>\n";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tabel Faktorial.</title>
    <style>
        table {
            border-collapse: separate;
            margin: auto;
            width: 540px;
            border-spacing: 2px;
            border-top:    2px solid #fa9494;
            border-left:   2px solid #fa9494;
            border-right:  2px solid #d30f0f;
            border-bottom: 2px solid #d30f0f;
        }
        th, td {
            padding: 6px;
            text-align: center;
            text-indent: 6px;
            font-weight: bold;
            font-size: 15px;
            border-top:    2px solid #d30f0f;
            border-left:   2px solid #d30f0f;
            border-right:  2px solid #fa9494;
            border-bottom: 2px solid #fa9494;
        }
        th {
            background-color: #bdbdbd;
        }
        h2 {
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