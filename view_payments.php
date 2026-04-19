<?php
include('header.php');
include('connection.php');
session_start();
?>

    <!-- Start Cart  -->
    <div class="cart-box-main">
        <div class="container">
            <br><br>
			<div class="row justify-content-center">
                <div class="col-lg-6 col-md-8 col text-center mb-4">
                    <h1 class="text-primary font-weight-normal text-uppercase mb-3">Payment History</h1>
                </div>
            </div>
			<div class="row">
                <div class="col-lg-12">
                    <div class="table-main table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
									<th>ID</th>
									<th>Book Name</th>
									<th>Amount</th>
									<th>Card Type</th>
									<th>Card Name</th>
									<th>Card Number</th>
									<th>Payment Date</th>
									<th>Payment Status</th>
									<th>Book Status</th>
								</tr>
                            </thead>
						
							
							
							
                            <tbody>
							
						   <?php
                            try {
                                $stmt2 = $con->prepare("SELECT * FROM payment WHERE user_id = ?");
                                $stmt2->execute([$_SESSION['uid']]);
                                $rows2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
                                
                                $i=1;
                                if(count($rows2) == 0)
                                {
                                    echo "<tr><td colspan='9'><h3>No payments!!!.</h3></td></tr>";
                                }
                                else 
                                {
                                    foreach($rows2 as $row2)
                                    {
                                        $stmt_book = $con->prepare("SELECT * FROM books WHERE id = ?");
                                        $stmt_book->execute([$row2['book_id']]);
                                        $row = $stmt_book->fetch(PDO::FETCH_ASSOC);
						   ?>	
                                <tr>
									<td><?php echo $i; ?></td>
								    <td><?php echo htmlspecialchars($row['title'] ?? 'Unknown Book'); ?></td>
								    <td><?php echo htmlspecialchars($row2['amount']); ?></td>
									<td><?php echo htmlspecialchars($row2['card_type']); ?></td>
									<td><?php echo htmlspecialchars($row2['card_name']); ?></td>
									<td><?php echo htmlspecialchars($row2['card_no']); ?></td>
									<td><?php echo htmlspecialchars($row2['payment_date']); ?></td>
									<td><?php echo htmlspecialchars($row2['payment_status']); ?></td>
									<td><?php echo htmlspecialchars($row2['book_status']); ?></td>
									<td><a href="review.php?id=<?php echo htmlspecialchars($row2['book_id']); ?>">review</a></td>
								</tr>
							<?php
							$i++;
							}
							}
                            } catch (PDOException $e) {
                                echo "Error fetching payment history: " . $e->getMessage();
                            }
							?>	

                        </table>
                    </div>
                </div>
            </div>


        </div>
    </div>
    <!-- End Cart -->
	


	
	
  <?php
include('footer.php');
?>