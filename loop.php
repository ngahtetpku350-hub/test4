<!-- loop that have 4 type of loop that are for loop, foreach loop, while loop and do while loop -->
 <?php 
//  array to sotry the many data in juse one variable 
//    $fruites = array("mango","apple","banana") that is old version wirte style 
// foreach loop is use only on below (for array)
$fruites = ["apple","mango","orange","banana"];  

        foreach ($fruites as $f) {
            echo $f. "<br>";
        }
 ?>

 <!-- for loop -->
<!-- that have start mark, end mark and $i++ -->
 <?php  
 
        for ($i = 0; $i < 5; $i++) {
            echo $i;
        }
 ?>
 <?php 
    $number = 0;
    while($number <= 5) {
        echo $number. "<br>";
        $number++;
    }
?>


<?php 
 $number = 0;
do{
     echo $number."<br>";
    $number++;
} while ($number<5);
   
?>