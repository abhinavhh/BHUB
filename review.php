<?php
include('header.php');
include('connection.php');
session_start();



?>



	    <!-- Blog Start -->
    
	
	    <!-- Detail Start -->s
    <div class="container py-5">
        <div class="row pt-5">
            <div class="col-lg-12">
                
              
                <div class="bg-light p-5">
                    <h3 class="mb-4 section-title">add review</h3>
                    <form method="POST">

                        <div class="form-group">
                            <label for="message">review *</label>
                            <textarea id="message" cols="30" rows="5" name="review" class="form-control"></textarea>
                        </div>
                        <div class="form-group mb-0">
                            <input type="submit" value="add review" name="addreview" class="btn btn-primary px-3">
                        </div>
                    </form>
                </div>
				<br>
				<br>
				
				
				
            </div>

        </div>
    </div>
    <!-- Detail End -->
<?php
if(isset($_POST['addreview']))
{
    if (!isset($_SESSION['uid'])) {
        echo '<script>alert("Please login first!"); window.location="login.php";</script>';
        exit();
    }
	$review = $_POST['review'];
	$date = date('Y-m-d');
    $book_id = $_REQUEST['id'];
    $user_id = $_SESSION['uid'];

    try {
        $stmt = $con->prepare("INSERT INTO reviews (user_id, book_id, review, date) VALUES (?, ?, ?, ?)");
        if($stmt->execute([$user_id, $book_id, $review, $date]))
        {
             echo '<script>alert("Review added successfully!");
          window.location="view_payments.php";
          </script>';
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}	
?>


	
	
    

    <?php
include('footer.php');
?>