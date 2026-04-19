<?php
include('header.php');
include("connection.php");
?>




    <!-- Blog Start -->
    <div class="container-fluid bg-light pt-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col text-center mb-4">
                    <h1 class="text-primary font-weight-normal text-uppercase mb-3">Books</h1>
                </div>
            </div>
			
			<form class="form-inline" method="POST" enctype="multipart/form-data">
			  <div class="form-group mx-sm-3 mb-2">
				<label for="inputPassword2" class="sr-only">Password</label>
				<input type="text" class="form-control" name="product" placeholder="search books" style="width: 949px;">
			  </div>
			  <button type="submit" name="search" class="btn btn-primary mb-2">Submit</button>
			</form>
			<br><br>
            <div class="row pb-3">
                <?php
				$stmt = null;
				if(isset($_POST['search']))
				{
					$product = $_POST['product'];
					$stmt = $con->prepare("SELECT * FROM books WHERE title LIKE ?");
					$stmt->execute(["%$product%"]);
				}
				else
				{
				    $stmt = $con->prepare("SELECT * FROM books");
                    $stmt->execute();
				}
                
				while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) 
				 {
				?>
				<div class="col-md-3 mb-4">
                    <div class="card border-0 mb-2">
                        <img class="card-img-top" style="width:253px; height:233px;" src="admin/books/uploads/<?php echo htmlspecialchars($row['photo']); ?>" alt="">
                        <div class="card-body bg-white p-4">
                            <div class="d-flex align-items-center mb-3">
								<a class="btn btn-primary" href="detail.php?id=<?php echo htmlspecialchars($row['id'])?>"><i class="fa fa-eye"></i></a> &nbsp;
								
								<?php
								if ($row['category'] == 'paid') {
									$book_id = $row['id'];
									$user_id = $_SESSION['uid']; 

                                    $stmt_pay = $con->prepare("SELECT * FROM payment WHERE user_id = ? AND book_id = ?");
                                    $stmt_pay->execute([$user_id, $book_id]);

									if ($stmt_pay->rowCount() > 0) {
									?>
									<a class="btn btn-success" href=""><i class="fa fa-unlock-alt" aria-hidden="true"></i></a>
									<?php
									} else {
									?>
									<a class="btn btn-danger" href=""><i class="fa fa-lock" aria-hidden="true"></i></a>
									<?php
									}
								} else {
									?>
									<a class="btn btn-success" href=""><i class="fa fa-unlock-alt" aria-hidden="true"></i></a>
									<?php
								}
								?>
                            </div>
							<h6 class="m-0 ml-3 text-truncate"><?php echo htmlspecialchars($row['title']); ?></h6>
                            <p><b>Category :</b>  <?php echo htmlspecialchars($row['category']); ?></p>
                        </div>
                    </div>
                </div>
				<?php } ?>

            </div>
        </div>
    </div>
    <!-- Blog End -->


<?php
include('footer.php');
?>