<!DOCTYPE html>
<html>
<head>
  <title>Simple Quiz Form</title>
  <style>
    body{
        background-color:grey;
        font-size:30px;
    }

    h1{
        text-align:center;
        color:yellow;
    }
    p{
        color:darkblue;
    
    }
    .submit{
        background-color:green;
        width:110px ;
        height: 80px;
    }


  </style>
</head>
<body>

	<h1>Simple Quiz</h1>

     <?php
    if($_SERVER['REQUEST_METHOD']=="POST"){
       //Capture User input
       $answer1=$_POST["q1"] ?? "";
       $answer2=$_POST["q2"] ?? "";
       $answer3=$_POST["q3"] ?? "";
       $answer4=$_POST["q4"] ?? "";
       $answer5=$_POST["q5"] ?? "";
       

        //Answer Key
        $correct1="Paris";
        $correct2="4";
        $correct3="3";
        $correct4="5";
        $correct5="7";

        //Calculate Scheme
        $score=0;
          if ($answer1 == $correct1) {
            $score++;
        }
        if ($answer2 == $correct2) {
            $score++;
        }
        if ($answer3 == $correct3) {
            $score++;
        }
        if ($answer4 == $correct4) {
            $score++;
        }
        if ($answer5 == $correct5) {
            $score++;
        }

        //Display the results

        echo"Correct answers: ".$score. " out of 5.<br><br>";

        echo "1. What is the capital of France<br>";
        echo "Your answer: ".$answer1. "<br>";
        echo "correct answer: ".$correct1. "<br><br>";

        echo "2. What is 2 + 2?<br>";
        echo "Your answer: " . $answer2 . "<br>";
        echo "Correct answer: " . $correct2 . "<br><br>";

        echo "3. What is 1 + 2?<br>";
        echo "Your answer: " . $answer3 . "<br>";
        echo "Correct answer: " . $correct3 . "<br><br>";

        echo "4. What is 2 + 3?<br>";
        echo "Your answer: " . $answer4 . "<br>";
        echo "Correct answer: " . $correct4 . "<br><br>";

        echo "5. What is 2 + 5?<br>";
        echo "Your answer: " . $answer5 . "<br>";
        echo "Correct answer: " . $correct5 . "<br><br>";


    }



    ?>


	<form method="post">
	  <p>1. What is the capital of France?</p>
	  <input type="radio" name="q1" value="London">
	  <label>London</label><br>
	  <input type="radio" name="q1" value="Paris">
	  <label>Paris</label><br>
	  <input type="radio" name="q1" value="Rome">
	  <label>Rome</label><br>
	
	  <p>2. What is 2 + 2?</p>
	  <input type="radio"name="q2" value="3">
	  <label>3</label><br>
	  <input type="radio"name="q2" value="4">
	  <label>4</label><br>
	  <input type="radio"name="q2" value="5">
	  <label>5</label><br>

      <p>3. What is 1 + 2?</p>
	  <input type="radio"name="q3" value="3">
	  <label>3</label><br>
	  <input type="radio"name="q3" value="4">
	  <label>4</label><br>
	  <input type="radio"name="q3" value="5">
	  <label>5</label><br>

      <p>4. What is 2 + 3?</p>
	  <input type="radio"name="q4" value="3">
	  <label>3</label><br>
	  <input type="radio"name="q4" value="4">
	  <label>4</label><br>
	  <input type="radio"name="q4" value="5">
	  <label>5</label><br>

      <p>5. What is 2 + 5?</p>
	  <input type="radio"name="q5" value="3">
	  <label>3</label><br>
	  <input type="radio"name="q5" value="7">
	  <label>7</label><br>
	  <input type="radio"name="q5" value="5">
	  <label>5</label><br>
	
	  <input type="submit" value="Submit" class="submit">
	</form>

</body>
</html>