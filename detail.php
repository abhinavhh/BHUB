<?php
include('header.php');
include('connection.php');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = $_REQUEST['id'];
try {
    $stmt = $con->prepare("SELECT * FROM books WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        echo "Book not found.";
        exit();
    }

    $author_stmt = $con->prepare("SELECT * FROM author WHERE id = ?");
    $author_stmt->execute([$row['author']]);
    $cc = $author_stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching book details: " . $e->getMessage());
}
?>




<?php

		if(isset($_POST['submit']))
			{
				//error_reporting(0);
				session_start();
				//$date=date("Y-m-d");

				if ($_SESSION['uid']=='')
				{
					echo "<script >alert(\"Please Signin first\");
					window.location.replace(\"../login/index.php\");</script>";
				}
				else
				{
					try {
						$stmt6 = $con->prepare("SELECT * FROM sales_master WHERE c_id=? and status='cart'");
						$stmt6->execute([$_SESSION['uid']]);
						$row6 = $stmt6->fetch(PDO::FETCH_ASSOC);
						$count = $stmt6->rowCount();

						if($count == 1)
						{
							$stmt7 = $con->prepare("INSERT INTO sales_child(item_id,om_id,order_qty,price,user_id) VALUES(?, ?, ?, ?, ?)");
							$stmt7->execute([$_REQUEST['id'], $row6['id'], $_POST['quantity'], $row['price'], $_SESSION['uid']]);
							
							$stmt_upd = $con->prepare("UPDATE books SET quantity=quantity-? WHERE id=?");
							$stmt_upd->execute([$_POST['quantity'], $_REQUEST['id']]);
							
							header("location:cart.php");
							exit();
						}
						else
						{
							$ddate = date('Y-m-d');
							$stmt8 = $con->prepare("INSERT INTO sales_master(c_id,date,status) VALUES(?, ?, 'cart')");
							if($stmt8->execute([$_SESSION['uid'], $ddate]))
							{
								$oid = $con->lastInsertId();
								$stmt9 = $con->prepare("INSERT INTO sales_child(item_id,om_id,order_qty,price,user_id) VALUES(?, ?, ?, ?, ?)");
								$stmt9->execute([$_REQUEST['id'], $oid, $_POST['quantity'], $row['price'], $_SESSION['uid']]);
								
								$stmt_upd2 = $con->prepare("UPDATE books SET quantity=quantity-? WHERE id=?");
								$stmt_upd2->execute([$_POST['quantity'], $_REQUEST['id']]);
								
								echo "<script>window.location.replace(\"cart.php\");</script>";
								exit();
							}
						}
					} catch (PDOException $e) {
						echo "Error: " . $e->getMessage();
					}
				}


			}
?>



	    <!-- Blog Start -->
    <div class="container-fluid bg-light pt-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col text-center mb-4">
                    <h1 class="text-primary font-weight-normal text-uppercase mb-3">Book Details</h1>
                </div>
            </div>
            <div class="row pb-3">
                <div class="col-xl-5 col-lg-5 col-md-6">
                    <div id="carousel-example-1" class="single-product-slider carousel slide" data-ride="carousel">
                        <div class="carousel-inner" role="listbox">
                            <div class="carousel-item active"> <img class="d-block w-100" src="admin/books/uploads/<?php echo $row['photo'];?>" alt="First slide"> </div>
                            <div class="carousel-item"> <img class="d-block w-100" src="admin/books/uploads/<?php echo $row['photo'];?>" alt="Second slide"> </div>
                            <div class="carousel-item"> <img class="d-block w-100" src="admin/books/uploads/<?php echo $row['photo'];?>" alt="Third slide"> </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-7 col-md-6">
                    <div class="single-product-details">
                        <h2><?php echo htmlspecialchars($row['title']);?></h2>
                        <h4>Author:  <?php echo htmlspecialchars($cc['name']);?></h4>
                        <h4>Price: ₹ <?php echo htmlspecialchars($row['price']);?></h4>
						<h4>Available Quantity: <?php echo htmlspecialchars($row['quantity']);?></h4>
						<h4>Short Description:</h4>
						<p><?php echo htmlspecialchars($row['description']);?></p>

						<?php

						if ($row['category'] == 'paid') {
							
							$book_id = $row['id'];
							$user_id = $_SESSION['uid']; 

							$stmt_pay = $con->prepare("SELECT * FROM payment WHERE user_id = ? AND book_id = ?");
							$stmt_pay->execute([$user_id, $book_id]);

							if ($stmt_pay->rowCount() > 0) {
							?>
							<a href="view_pdf.php?id=<?php echo $row['id'];?>" target="_blank" class="btn btn-success">Read Book</a>
							<?php
							} else {
							?>
							<a href="payment.php?id=<?php echo $row['id'];?>&amt=<?php echo $row['price'];?>" class="btn btn-danger">Purchase Book</a>
							<?php
							}
						} else {
							?>
							<a href="view_pdf.php?id=<?php echo $row['id'];?>" target="_blank" class="btn btn-success">Read Book</a>
							<?php
						}
						?>
						<br><br>
						<h3 class="mb-4 section-title">Recommended Books</h3>

						
                    </div>
                </div>
				<br>
				<br>
				<div class="mb-5" style="    margin-top: 50px;">
                    <h3 class="mb-4 section-title">User Reviews</h3>
                    <?php
					try {
						$stmt_rev = $con->prepare("SELECT * FROM reviews WHERE book_id = ?");
						$stmt_rev->execute([$id]);
						while($rew = $stmt_rev->fetch(PDO::FETCH_ASSOC))
						{
							$stmt_u = $con->prepare("SELECT * FROM \"user\" WHERE id = ?");
							$stmt_u->execute([$rew['user_id']]);
							$aaa = $stmt_u->fetch(PDO::FETCH_ASSOC);
						?>
						
						<div class="media mb-4">
							<div class="media-body">
								<h6><?php echo htmlspecialchars($aaa['name'] ?? 'Guest'); ?><small> | <i><?php echo htmlspecialchars($rew['date']); ?></i></small></h6>
								<p><?php echo htmlspecialchars($rew['review']); ?></p>
								
							</div>
						</div>
						<?php
						}
					} catch (PDOException $e) {
						echo "Error fetching reviews: " . $e->getMessage();
					}
					?>


					
                </div>
				
				
				
				
				
            </div>
        </div>
    </div>
    <!-- Blog End -->
	
	
	    <!-- Detail Start 
    <div class="container py-5">
        <div class="row pt-5">
            <div class="col-lg-12">
                
              
                
				
				<br>
				<div class="mb-5">
                    <h3 class="mb-4 section-title">User Reviews</h3>
                    <?php
					$select="select * from reviews where product_id='$_REQUEST[id]'";
					$abc=mysqli_query($con,$select);
					while($rew=mysqli_fetch_array($abc))
					{
						$a="select * from user where id='$rew[user_id]'";
						$aa=mysqli_query($con,$a);
						$aaa=mysqli_fetch_array($aa);
						
					
					?>
					
					<div class="media mb-4">
                        <div class="media-body">
                            <h6><?php echo $aaa['name']; ?><small> | <i><?php echo $rew['date']; ?></i></small></h6>
                            <p><?php echo $rew['review']; ?></p>
                            
                        </div>
                    </div>
					<?php
					}
					?>
					
                </div>
				
				
            </div>

        </div>
    </div>
    Detail End -->

    

    <?php
include('footer.php');
?>