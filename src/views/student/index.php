<?php 
    foreach ($students ?? [] as $row){
        echo $row['id'];
        echo $row['stdname'];
        echo $row['major'];
        echo $row['tel'];
    }
?>
//php -S localhost:8000 -t src