<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Form</title>
</head>
<body>
    <h1>Quiz</h1>

    <?php
    if($_SERVER['REQUEST_METHOD']=="POST"){
       //Capture User input
       $answer1=$_POST["question1"];
       $answer2=$_POST["question2"];

        //Answer Key
        $correct1="Paris";
        $correct2="4";

        //Calculate Scheme
        $score=0;
          if ($answer1 == $correct1) {
            $score++;
        }
        if ($answer2 == $correct2) {
            $score++;
        }

        //Display the results

        echo"Correct answers: ".$score. "out of 2.<br><br>";

        echo "1. What is the capital of France<br>";
        echo "Your answer: ".$answer1. "<br>";
        echo "correct answer: ".$correct1. "<br><br>";

        echo "2. What is 2 + 2?<br>";
        echo "Your answer: " . $answer2 . "<br>";
        echo "Correct answer: " . $correct2 . "<br><br>";



    }



    ?>

    <!-- HTML Section -->
    <form method="POST" action="">
        <p>1. What is the capital of France?</p>
        <input type="radio" name="question1" value="Paris" required> Paris<br>
        <input type="radio" name="question1" value="London"> London<br>
        <input type="radio" name="question1" value="Berlin"> Berlin<br><br>

        <p>2. What is 2 + 2?</p>
        <input type="radio" name="question2" value="3" required> 3<br>
        <input type="radio" name="question2" value="4"> 4<br>
        <input type="radio" name="question2" value="5"> 5<br><br>

        <input type="submit" value="Submit Quiz">
    </form>
</body>
</html>