<?php 
    foreach ($majors ?? [] as $row){
        echo $row['id'];
        echo $row['majorname'];
    }
?>
//php -S localhost:8000 -t src